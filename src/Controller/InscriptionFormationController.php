<?php

namespace App\Controller;

use App\Entity\InscriptionFormation;
use App\Form\InscriptionFormationType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class InscriptionFormationController extends AbstractController
{
    #[Route('/inscription-formation', name: 'app_inscription_formation')]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        // Créer une nouvelle instance de l'entité
        $inscriptionFormation = new InscriptionFormation();

        // Créer le formulaire
        $form = $this->createForm(InscriptionFormationType::class, $inscriptionFormation);

        // Traiter la requête (si le formulaire a été soumis)
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            // Sauvegarder l'entité dans la base de données
            $entityManager->persist($inscriptionFormation);
            $entityManager->flush();

            // Rediriger après la soumission
            $this->addFlash('success', 'Inscription à la formation réussie!');
            return $this->redirectToRoute('app_formation_liste_front'); 
        }

       
        return $this->render('inscription_formation/InscritFormationFronte.html.twig', [
            'form' => $form->createView(),
        ]);
    }
}
