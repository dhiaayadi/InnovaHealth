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
use Symfony\Component\String\Slugger\SluggerInterface; // Pour générer des noms de fichiers uniques
use Symfony\Component\HttpFoundation\File\Exception\FileException; // Pour gérer les erreurs de téléchargement

final class OffreController extends AbstractController
{
    #[Route('/offre', name: 'app_offre')]
    public function index(): Response
    {
        return $this->render('offre/index.html.twig', [
            'controller_name' => 'OffreController',
        ]);
    }

    #[Route('/offre/ajouter', name: 'app_offre_ajouter')]
    public function ajouter(Request $request, EntityManagerInterface $entityManager, SluggerInterface $slugger): Response
    {
        $offre = new Offre();
        $form = $this->createForm(OffreType::class, $offre);

        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            // Gestion du téléchargement de l'image
            $imageFile = $form->get('image')->getData();
            if ($imageFile) {
                $originalFilename = pathinfo($imageFile->getClientOriginalName(), PATHINFO_FILENAME);
                $safeFilename = $slugger->slug($originalFilename);
                $newFilename = $safeFilename . '-' . uniqid() . '.' . $imageFile->guessExtension();

                try {
                    // Déplacez le fichier dans le répertoire où les images sont stockées
                    $imageFile->move(
                        $this->getParameter('offres_directory'), // Configurez ce paramètre dans services.yaml
                        $newFilename
                    );
                } catch (FileException $e) {
                    $this->addFlash('error', 'Une erreur s\'est produite lors du téléchargement de l\'image.');
                    return $this->redirectToRoute('app_offre_ajouter');
                }

                // Mettez à jour l'entité pour stocker le nom du fichier
                $offre->setImage($newFilename);
            }

            // Enregistrez l'offre dans la base de données
            $entityManager->persist($offre);
            $entityManager->flush();

            $this->addFlash('success', 'Offre ajoutée avec succès !');

            return $this->redirectToRoute('app_offre_liste'); // Rediriger vers la liste des offres
        }

        return $this->render('offre/ajouterOffre.html.twig', [
            'form' => $form->createView(),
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

    #[Route('/offre/modifier/{id}', name: 'app_offre_modifier')]
    public function modifier(Request $request, EntityManagerInterface $entityManager, SluggerInterface $slugger, int $id): Response
    {
        // Récupérer l'offre à modifier
        $offre = $entityManager->getRepository(Offre::class)->find($id);

        if (!$offre) {
            throw $this->createNotFoundException('Offre non trouvée');
        }

        // Créer le formulaire de modification
        $form = $this->createForm(OffreType::class, $offre);

        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            // Gestion du téléchargement de l'image
            $imageFile = $form->get('image')->getData();
            if ($imageFile) {
                $originalFilename = pathinfo($imageFile->getClientOriginalName(), PATHINFO_FILENAME);
                $safeFilename = $slugger->slug($originalFilename);
                $newFilename = $safeFilename . '-' . uniqid() . '.' . $imageFile->guessExtension();

                try {
                    // Déplacez le fichier dans le répertoire où les images sont stockées
                    $imageFile->move(
                        $this->getParameter('offres_directory'), // Configurez ce paramètre dans services.yaml
                        $newFilename
                    );
                } catch (FileException $e) {
                    $this->addFlash('error', 'Une erreur s\'est produite lors du téléchargement de l\'image.');
                    return $this->redirectToRoute('app_offre_modifier', ['id' => $id]);
                }

                // Supprimez l'ancienne image si elle existe
                if ($offre->getImage()) {
                    $oldImagePath = $this->getParameter('offres_directory') . '/' . $offre->getImage();
                    if (file_exists($oldImagePath)) {
                        unlink($oldImagePath);
                    }
                }

                // Mettez à jour l'entité pour stocker le nom du fichier
                $offre->setImage($newFilename);
            }

            // Enregistrez les modifications dans la base de données
            $entityManager->flush();

            $this->addFlash('success', 'Offre modifiée avec succès !');

            return $this->redirectToRoute('app_offre_liste'); // Rediriger vers la liste des offres
        }

        return $this->render('offre/modifierOffre.html.twig', [
            'form' => $form->createView(),
            'offre' => $offre,
        ]);
    }

    #[Route('/offre/supprimer/{id}', name: 'app_offre_supprimer')]
    public function supprimer(EntityManagerInterface $entityManager, int $id): RedirectResponse
    {
        // Récupérer l'offre à supprimer
        $offre = $entityManager->getRepository(Offre::class)->find($id);

        if (!$offre) {
            throw $this->createNotFoundException('Offre non trouvée');
        }

        // Supprimez l'image associée si elle existe
        if ($offre->getImage()) {
            $imagePath = $this->getParameter('offres_directory') . '/' . $offre->getImage();
            if (file_exists($imagePath)) {
                unlink($imagePath);
            }
        }

        // Supprimer l'offre
        $entityManager->remove($offre);
        $entityManager->flush();

        $this->addFlash('success', 'Offre supprimée avec succès !');

        return $this->redirectToRoute('app_offre_liste'); // Rediriger vers la liste des offres
    }
}