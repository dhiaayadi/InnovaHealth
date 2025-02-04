<?php

namespace App\Controller;

use App\Entity\Offre;
use App\Form\OffreType; // Assure-toi que cette ligne est bien là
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
    
        // Passer la liste des offres au template
        return $this->render('offre/index.html.twig', [
            'offres' => $offres,
        ]);
    }
    #[Route('/offre2', name: 'app_offre2')]
    public function index2(EntityManagerInterface $em): Response
    {
        // Récupérer toutes les offres
        $offres = $em->getRepository(Offre::class)->findAll();
    
        // Passer la liste des offres au template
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

            // Message flash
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
    
    // Si l'offre n'existe pas, on lance une exception
    if (!$offre) {
        throw $this->createNotFoundException('Offre non trouvée');
    }

    // Créer le formulaire pré-rempli avec les données de l'offre
    $form = $this->createForm(OffreType::class, $offre);

    // Gérer la soumission du formulaire
    $form->handleRequest($request);
    if ($form->isSubmitted() && $form->isValid()) {
        $em->flush(); // Appliquer les changements à l'offre
        $this->addFlash('success', 'Offre modifiée avec succès !');
        return $this->redirectToRoute('app_offre');
    }

    return $this->render('offre/modifier.html.twig', [
        'form' => $form->createView(),
        'offre' => $offre,  // Passer l'offre à la vue
    ]);
}

    #[Route('/offre/supprimer/{id}', name: 'offre_supprimer')]
    public function supprimer(int $id, EntityManagerInterface $em): RedirectResponse
    {
        // Récupérer l'offre à supprimer par son ID
        $offre = $em->getRepository(Offre::class)->find($id);

        // Vérifier si l'offre existe
        if (!$offre) {
            throw $this->createNotFoundException('Offre non trouvée');
        }

        // Supprimer l'offre de la base de données
        $em->remove($offre);
        $em->flush();

        // Ajouter un message flash
        $this->addFlash('success', 'Offre supprimée avec succès');

        // Rediriger vers la liste des offres
        return $this->redirectToRoute('app_offre');
    }
    }
