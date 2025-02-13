<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Entity\Formation;
use App\Form\FormationType;
use Doctrine\ORM\EntityManagerInterface;
use App\Repository\FormationRepository; 

final class FormationController extends AbstractController
{
    #[Route('/back', name: 'app_back')]
    public function index(): Response
    {
        return $this->render('base.html.twig', [
            'controller_name' => 'FormationController',
        ]);
    }

    #[Route('/front', name: 'app_front')]
    public function indexfronte(): Response
    {
        return $this->render('basefront.html.twig', [
            'controller_name' => 'FormationController',
        ]);
    }
// Ajouter une formation
    #[Route('/ajouterFormation', name: 'app_ajouter_formation')]
    public function ajouterFormation(Request $request, EntityManagerInterface $entityManager): Response
    {
        $formation = new Formation();
        $form = $this->createForm(FormationType::class, $formation);

        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            if ($formation->getDateDebut() === null) {
                $formation->setDateDebut(new \DateTime());
            }
            if ($formation->getDateFin() === null) {
                $formation->setDateFin(new \DateTime());
            }
            $entityManager->persist($formation);
            $entityManager->flush();

            return $this->redirectToRoute('app_formation_liste');
        }

        return $this->render('formation/ajouterFormation.html.twig', [
            'form' => $form->createView(),
        ]);
    }
// lister une formation
    #[Route('/listeformations', name: 'app_formation_liste')]
    public function listeFormations(FormationRepository $formationRepository): Response
    {
        $formations = $formationRepository->findAll();

        return $this->render('formation/listeFormation.html.twig', [
            'formations' => $formations,
        ]);
    }

    //lister les formations front
    #[Route('/listeformationsfront', name: 'app_formation_liste_front')]
    public function listeFormationsFront(FormationRepository $formationRepository): Response
    {
        $formations = $formationRepository->findAll();

        return $this->render('formation/listeFormationFront.html.twig', [
            'formations' => $formations,
        ]);
    }

    // Modifier une formation
    #[Route('/modifierFormation/{id}', name: 'app_formation_modifier')]
    public function modifierFormation(Formation $formation, Request $request, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(FormationType::class, $formation);

        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            return $this->redirectToRoute('app_formation_liste');
        }

        return $this->render('formation/modifierFormation.html.twig', [
            'form' => $form->createView(),
            'formation' => $formation,
        ]);
    }

    // Supprimer une formation
    #[Route('/supprimerFormation/{id}', name: 'app_formation_supprimer')]
    public function supprimerFormation(Formation $formation, EntityManagerInterface $entityManager): Response
    {
        $entityManager->remove($formation);
        $entityManager->flush();

        return $this->redirectToRoute('app_formation_liste');
    }
    
}

