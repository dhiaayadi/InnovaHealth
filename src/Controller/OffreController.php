<?php

namespace App\Controller;

use App\Entity\Offre;
use App\Form\OffreType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\HttpFoundation\RedirectResponse;

final class OffreController extends AbstractController
{
    #[Route('/offre', name: 'app_offre')]
    public function index(EntityManagerInterface $em): Response
    {
        // Récupérer toutes les offres
        $offres = $em->getRepository(Offre::class)->findAll();
        
        return $this->render('offre/index.html.twig', [
            'offres' => $offres,
        ]);
    }

    #[Route('/offre2', name: 'app_offre2')]
    public function index2(EntityManagerInterface $em): Response
    {
        $offres = $em->getRepository(Offre::class)->findAll();
        
        return $this->render('offre/index2.html.twig', [
            'offres' => $offres,
        ]);
    }

    #[Route('/offre/ajouter', name: 'app_offre_ajouter')]
    public function ajouter(Request $request, EntityManagerInterface $entityManager): Response
    {
        $offre = new Offre();
        $form = $this->createForm(OffreType::class, $offre);

        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($offre);
            $entityManager->flush();

            $this->addFlash('success', 'Offre ajoutée avec succès !');

            return $this->redirectToRoute('app_offre');
        }

        return $this->render('offre/ajout.html.twig', [
            'form' => $form->createView(),
        ]);
    }

    #[Route('/offre/modifier/{id}', name: 'offre_modifier')]
    public function modifier(int $id, EntityManagerInterface $em, Request $request): Response
    {
        $offre = $em->getRepository(Offre::class)->find($id);
        
        if (!$offre) {
            throw $this->createNotFoundException('Offre non trouvée');
        }

        $form = $this->createForm(OffreType::class, $offre);

        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $em->flush();
            $this->addFlash('success', 'Offre modifiée avec succès !');
            return $this->redirectToRoute('app_offre');
        }

        return $this->render('offre/modifier.html.twig', [
            'form' => $form->createView(),
            'offre' => $offre,
        ]);
    }

    #[Route('/offre/liste', name: 'app_offre_liste')]
    public function liste(EntityManagerInterface $em): Response
    {
        // Récupérer toutes les offres
        $offres = $em->getRepository(Offre::class)->findAll();
        
        return $this->render('offre/liste.html.twig', [
            'offres' => $offres,
        ]);
    }

    #[Route('/offre/supprimer/{id}', name: 'offre_supprimer')]
    public function supprimer(int $id, EntityManagerInterface $em): Response
    {
        $offre = $em->getRepository(Offre::class)->find($id);
        
        if (!$offre) {
            throw $this->createNotFoundException('Offre non trouvée');
        }

        // Suppression de l'offre
        $em->remove($offre);
        $em->flush();

        // Ajout d'un message flash de succès
        $this->addFlash('success', 'Offre supprimée avec succès !');

        // Redirection vers la liste des offres
        return $this->redirectToRoute('app_offre_liste');
    }
}
