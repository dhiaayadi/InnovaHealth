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
    public function index(): Response
    {
        $this->denyAccessUnlessGranted("IS_AUTHENTICATED_FULLY");
        /** @var Utilisateur $user */
		$user = $this->getUser();

        if ($user->getRoles()===['ROLE_ADMIN']){ 
            return $this->render("Back office/index.html.twig");
        }

		return match ($user->isVerified()) {
			true => $this->render("Front office/index.html.twig"),
			false => $this->render("Front office/verify_email.html.twig"),
		};
    }
/*#[Route('/register', name: 'register_page')]
public function register(): Response
    {
        return $this->render('Front office/sign_up.html.twig', [
            'controller_name' => 'IndexCController',
        ]);
    }
    #[Route('/login', name: 'login_page')]
public function login(): Response
    {
        return $this->render('Front office/login.html.twig', [
            'controller_name' => 'IndexCController',
        ]);
    }*/
    #[Route('/departement', name: 'department_page')]
    public function departement(): Response
    {
        return $this->render('Front office/department.html.twig', [
            'controller_name' => 'IndexCController',
        ]);
    }
    #[Route('/departement', name: 'doctor_page')]
    public function doctor(): Response
    {
        return $this->render('Front office/doctor.html.twig', [
            'controller_name' => 'IndexCController',
        ]);
    }
    #[Route('/departement', name: 'term_conditions_page')]
    public function term(): Response
    {
        return $this->render('Front office/term_conditions.html.twig', [
            'controller_name' => 'IndexCController',
        ]);
    }
    
}