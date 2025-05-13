<?php

namespace App\Controller;
use App\Entity\Utilisateur;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Repository\UtilisateurRepository;
use CMEN\GoogleChartsBundle\GoogleCharts\Charts\PieChart;
use CMEN\GoogleChartsBundle\GoogleCharts\Charts\BarChart;
use CMEN\GoogleChartsBundle\GoogleCharts\Charts\LineChart;
use DoctrineExtensions\Query\Mysql\Month;
use phpDocumentor\Reflection\PseudoTypes\True_;
use App\Repository\NotificationRepository;
final class UtilisateurController extends AbstractController
{
    #[Route('/index', name: 'app_index')]
    public function index(UtilisateurRepository $userRepository,NotificationRepository $nr): Response
    {
        $this->denyAccessUnlessGranted("IS_AUTHENTICATED_FULLY");
        /** @var Utilisateur $user */
		$user = $this->getUser();
        $totalUsers = $userRepository->count([]);
        $activeUsers = $userRepository->count(['isActive' => true]);
        $inactiveUsers = $userRepository->count(['isActive' => false]);
        $newUsers = $userRepository->countNewUsersThisMonth();
        $userGrowthData = $userRepository->getUserGrowthData();
        $adminCount = $userRepository->count(['type' => 'admin']);
        $patientCount= $userRepository->count(['type' => 'patient']);
        $medecinCount= $userRepository->count(['type' => 'medecin']);
        $bar = new BarChart();
    $bar->getData()->setArrayToDataTable([
        ['Statistiques', 'Valeur'],  // Titre des colonnes
        ['Nouveaux utilisateurs', $newUsers],
        ['Utilisateurs totaux', $totalUsers],
        ['Utilisateurs actifs', $activeUsers],
        ['Utilisateurs inactifs', $inactiveUsers],
    ]);

    // Configurer les options du graphique
    $bar->getOptions()->setTitle('Statistiques des utilisateurs');
    $bar->getOptions()->getHAxis()->setTitle('Nombre d\'utilisateurs');
    $bar->getOptions()->getHAxis()->setMinValue(0); // Minimum à 0 sur l'axe X
    $bar->getOptions()->getVAxis()->setTitle('Type d\'utilisateurs');
    $bar->getOptions()->setWidth(900);
    $bar->getOptions()->setHeight(500);
        $userTypesChart = new PieChart();

        // Définir les données
        $userTypesChart->getData()->setArrayToDataTable([
            ['Type', 'Nombre'],
            ['Admin', $adminCount],
            ['Patient', $patientCount],
            ['Médecin', $medecinCount],
        ]);

        // Configurer les options du graphique
        $userTypesChart->getOptions()->setTitle('Répartition des types d\'utilisateurs');
        $userTypesChart->getOptions()->setColors(['#4c84ff', '#80e1c1', '#8061ef']); // Couleurs personnalisées
        $userTypesChart->getOptions()->setPieHole(0.4); // Optionnel : pour un graphique en donut
        $chartData = [];
        $chartData[] = ['Mois', 'Nombre d\'utilisateurs'];  
        foreach ($userGrowthData as $month => $userCount) {
            $chartData[] = [$month, $userCount];
        }
        $line=new LineChart(); 
        $line->getData()->setArrayToDataTable($chartData);
        $line->getOptions()->setTitle('Croissance des utilisateurs par mois');
        $line->getOptions()->setCurveType('function');
        $line->getOptions()->setLineWidth(4);
        $line->getOptions()->getLegend()->setPosition('none');


        if ($user->getRoles()===['ROLE_ADMIN']){ 
            return $this->render("Back office/index.html.twig", [
                'user' => $user,
                'total_users' => $totalUsers,
                'active_users' => $activeUsers,
                'inactive_users' => $inactiveUsers,
                'new_users' => $newUsers,
                'user_growth_data' => $userGrowthData,
                'admin_count' => $adminCount,
                'patient_count' => $patientCount,
                'medecin_count' => $medecinCount,
                'piechart' => $userTypesChart,
                'userGrowthData' => $line,
                'barchart' => $bar
    
            ]);}
            $notifications = $nr->findAll();
            if($user->getType()=='medecin'){return $this->render("basefront.html.twig", [
                'notifications' => $notifications,
            ]);}
            if ($user->isBlocked()) {
                $this->addFlash('erreur', "Votre compte est bloqué. Veuillez contacter l'administrateur.");
                return $this->redirectToRoute('app_login'); // Redirection vers la page de connexion
            }
           

		return match ($user->isVerified()) {
			true => $this->render("Front office/index.html.twig"),
			false => $this->render("Front office/verify_email.html.twig"),
		};
    }

    
}