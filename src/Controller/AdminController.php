<?php
// src/Controller/AdminController.php
namespace App\Controller;

use App\Entity\Utilisateur;
use App\Form\AdminType;
use App\Form\AddUserType;
use App\Form\EditUserType;
use CMEN\GoogleChartsBundle\GoogleCharts\Charts\LineChart;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Core\Encoder\UserPasswordEncoderInterface;
use Symfony\Component\Security\Http\Authentication\AuthenticationUtils;
use App\Repository\UtilisateurRepository;
use App\Form\RegistrationFormType;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use App\Entity\ResetPasswordRequest;
use CMEN\GoogleChartsBundle\GoogleCharts\Charts\BarChart;
use Symfony\Component\HttpFoundation\JsonResponse;
use CMEN\GoogleChartsBundle\GoogleCharts\Charts\PieChart;
use Sensio\Bundle\FrameworkExtraBundle\Configuration\IsGranted;
use app\Controller\SecurityController;


class AdminController extends AbstractController
{
    
    #[Route('/admin/login', name: 'app_admin_login')]
    public function login(AuthenticationUtils $authenticationUtils): Response
    {
        if ($this->isGranted('ROLE_ADMIN')) {
            return $this->redirectToRoute('app_admin_dashboard');
        }

        // Get the login error if there is one
        $error = $authenticationUtils->getLastAuthenticationError();

        // Get the last username entered
        $lastUsername = $authenticationUtils->getLastUsername();

        return $this->render('admin/login.html.twig', [
            'last_username' => $lastUsername,
            'error' => $error,
        ]);
    }

    #[Route('/admin/logout', name: 'app_admin_logout')]
    public function logout()
    {
        throw new \LogicException('This method can be blank - it will be intercepted by the logout key on your firewall.');
    }
    
    #[Route('/admin/dashboard', name: 'app_admin_dashboard')]
    public function dashboard(UtilisateurRepository $userRepository): Response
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

            
        ]);
    }
    #[Route('/admin/users/ajax', name: 'app_get_users_ajax')]
    public function getUsersAjax(Request $request,UtilisateurRepository $userRepository): JsonResponse
    {
        $search = $request->query->get('search', '');
    $sortField = $request->query->get('sortField', 'id');
    $sortDirection = $request->query->get('sortDirection', 'asc');


        // Récupérer les utilisateurs filtrés et triés
        $users = $userRepository->findFilteredAndSorted($search, $sortField, $sortDirection);

        // Convertir les résultats en format JSON
        $data = [];
        foreach ($users as $user) {
            $data[] = [
                'id' => $user->getId(),
                'nom' => $user->getNom(),
                'prenom' => $user->getPrenom(),
                'age' => $user->getAge(),
                'numerotelephone' => $user->getNumerotelephone(),
                'email' => $user->getEmail(),
                'type' => $user->getType(),
                'editLink' => $this->generateUrl('app_admin_edit_user', ['id' => $user->getId()]),
                'deleteLink' => $this->generateUrl('app_admin_delete_user', ['id' => $user->getId()]),
                'isActive' => $user->isActive(),
                'isBlocked' => $user->isBlocked(),
                'isApproved' => $user->isApproved(),
            ];
        }
    
        return new JsonResponse($data);
    }
    #[Route('/admin/users/{id}/toggle-activate', name: 'app_admin_toggle_activate')]
public function toggleActivate(Utilisateur $user, EntityManagerInterface $entityManager): JsonResponse
{
    $user->setIsActive(!$user->isActive());
    $entityManager->flush();
    return new JsonResponse(['success' => true]);
}

#[Route('/admin/users/{id}/toggle-block', name: 'app_admin_toggle_block')]
public function toggleBlock(Utilisateur $user, EntityManagerInterface $entityManager,SecurityController $s): JsonResponse
{
    $user->setIsBlocked(!$user->isBlocked());
    $entityManager->flush();
    if ($user->isBlocked() && $this->getUser() === $user) {
        $s->logout($user);
       
    }
    return new JsonResponse(['success' => true]);
}

#[Route('/admin/users/{id}/toggle-approve', name: 'app_admin_toggle_approve')]
public function toggleApprove(Utilisateur $user, EntityManagerInterface $entityManager): JsonResponse
{
    $user->setIsApproved(!$user->isApproved());
    $entityManager->flush();
    return new JsonResponse(['success' => true]);
}
    #[Route('/admin/add-user', name: 'app_admin_add_user')]
    public function addUser(Request $request, EntityManagerInterface $entityManager, UserPasswordHasherInterface $userPasswordHasher): Response
    {
        $user = new Utilisateur();
        $form = $this->createForm(AddUserType::class, $user);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            // Hasher le mot de passe
            $plainPassword = $form->get('plainPassword')->getData();
            $user->setPassword(
                $userPasswordHasher->hashPassword(
                    $user,
                    $form->get('plainPassword')->getData()
                )
            );
            $token = bin2hex(random_bytes(32));
            $user->setConfirmationToken($token);
            
            $entityManager->persist($user);
            $entityManager->flush();
            $this->addFlash('success', 'L\'utilisateur a été ajouté avec succès.');
            return $this->redirectToRoute('app_admin_users');
        }

        return $this->render('Back office/add_user.html.twig', [
            'addUserForm' => $form->createView(),
        ]);
    }

    #[Route('/admin/users', name: 'app_admin_users')]

    
    public function listUsers(UtilisateurRepository $userRepository): Response
    {
        $this->denyAccessUnlessGranted('ROLE_ADMIN');

        $users = $userRepository->findAll();
       

        return $this->render('Back office/user_list.html.twig', [
            'users' => $users,
        ]);
    }
    #[Route('/admin/users/{id}/edit', name: 'app_admin_edit_user')]
    public function editUser(Request $request, Utilisateur $user, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(EditUserType::class, $user);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();
            $this->addFlash('success', 'L\'utilisateur a été modifié avec succès.');
            return $this->redirectToRoute('app_admin_users');
        }

        return $this->render('Back office/user_edit.html.twig', [
            'editUserForm' => $form->createView(),
            'user' => $user,
        ]);
    }
    #[Route('/admin/users/{id}/delete', name: 'app_admin_delete_user')]
    public function deleteUser(Utilisateur $user, EntityManagerInterface $entityManager): Response
    {
        // Supprimer toutes les entrées liées à cet utilisateur dans la table reset_password_request
        $resetRequests = $entityManager->getRepository(ResetPasswordRequest::class)->findBy(['user' => $user]);
        foreach ($resetRequests as $resetRequest) {
        $entityManager->remove($resetRequest);
    }
        $entityManager->remove($user);
        $entityManager->flush();
        $this->addFlash('success', 'L\'utilisateur a été supprimé avec succès.');
        return $this->redirectToRoute('app_admin_users');
    }
}
