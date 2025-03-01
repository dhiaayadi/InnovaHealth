<?php
// src/Controller/AdminController.php
namespace App\Controller;

use App\Entity\Utilisateur;
use App\Form\AdminType;
use App\Form\AddUserType;
use App\Form\EditUserType;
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
use Symfony\Component\HttpFoundation\JsonResponse;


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
            ];
        }
    
        return new JsonResponse($data);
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
