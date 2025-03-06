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
            return $this->render("Back office/index.html.twig", [
                'user' => $user,
            ]);}

		return match ($user->isVerified()) {
			true => $this->render("Front office/index.html.twig"),
			false => $this->render("Front office/verify_email.html.twig"),
		};
    }

    
}