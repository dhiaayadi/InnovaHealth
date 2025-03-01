<?php

namespace App\Controller;
use App\Entity\Utilisateur;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Repository\UtilisateurRepository;

final class UtilisateurController extends AbstractController
{
    #[Route('/index', name: 'app_index')]
    public function index(UtilisateurRepository $userRepository): Response
    {
        $this->denyAccessUnlessGranted("IS_AUTHENTICATED_FULLY");
        /** @var Utilisateur $user */
		$user = $this->getUser();
        $totalUsers = $userRepository->count([]);
        $activeUsers = $userRepository->count(['isActive' => true]);
        $inactiveUsers = $userRepository->count(['isActive' => false]);
        $newUsers = $userRepository->countNewUsersThisMonth();
        $userGrowthData = $userRepository->getUserGrowthData();
        $adminCount = $userRepository->countAdmins();
        $patientCount= $userRepository->countPatiens();
        $medecinCount= $userRepository->countMedecins();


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
            ]);}

		return match ($user->isVerified()) {
			true => $this->render("Front office/index.html.twig"),
			false => $this->render("Front office/verify_email.html.twig"),
		};
    }

    
}