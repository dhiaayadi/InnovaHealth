<?php

namespace App\Controller;

use App\Entity\Offre;
use App\Entity\Sponsor;
use App\Form\OffreType;
use App\Form\SponsorType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\String\Slugger\SluggerInterface;
use Symfony\Component\HttpFoundation\File\Exception\FileException;
use App\Repository\OffreRepository;
use App\Repository\SponsorRepository;
use Symfony\Component\Serializer\SerializerInterface;
use Symfony\Component\Serializer\Normalizer\ObjectNormalizer;
use Symfony\Component\Serializer\Encoder\JsonEncoder;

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
        // Créer une nouvelle offre et un nouveau sponsor
        $offre = new Offre();
        $sponsor = new Sponsor();

        // Créer les formulaires
        $offreForm = $this->createForm(OffreType::class, $offre);
        $sponsorForm = $this->createForm(SponsorType::class, $sponsor);

        // Gérer la soumission des formulaires
        $offreForm->handleRequest($request);
        $sponsorForm->handleRequest($request);

        if ($offreForm->isSubmitted() && $offreForm->isValid()) {
            // Gestion du téléchargement de l'image pour l'offre
            $imageFile = $offreForm->get('image')->getData();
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

        if ($sponsorForm->isSubmitted() && $sponsorForm->isValid()) {
            // Gestion du téléchargement du logo pour le sponsor
            $logoFile = $sponsorForm->get('logo')->getData();
            if ($logoFile) {
                // Vérifier que le fichier est une image valide
                $mimeType = $logoFile->getMimeType();
                if (!in_array($mimeType, ['image/jpeg', 'image/png', 'image/gif'])) {
                    $this->addFlash('error', 'Le fichier doit être une image (JPEG, PNG, GIF).');
                    return $this->redirectToRoute('app_offre_ajouter');
                }

                $originalFilename = pathinfo($logoFile->getClientOriginalName(), PATHINFO_FILENAME);
                $safeFilename = $slugger->slug($originalFilename);
                $newFilename = $safeFilename . '-' . uniqid() . '.' . $logoFile->guessExtension();

                try {
                    // Déplacez le fichier dans le répertoire où les logos sont stockés
                    $logoFile->move(
                        $this->getParameter('logos_directory'), // Configurez ce paramètre dans services.yaml
                        $newFilename
                    );
                } catch (FileException $e) {
                    $this->addFlash('error', 'Une erreur s\'est produite lors du téléchargement du logo.');
                    return $this->redirectToRoute('app_offre_ajouter');
                }

                // Mettez à jour l'entité pour stocker le nom du fichier
                $sponsor->setLogo($newFilename);
            }

            // Enregistrez le sponsor dans la base de données
            $entityManager->persist($sponsor);
            $entityManager->flush();

            $this->addFlash('success', 'Sponsor ajouté avec succès !');

            return $this->redirectToRoute('app_offre_liste'); // Rediriger vers la liste des offres
        }

        return $this->render('offre/ajouterOffre.html.twig', [
            'offreForm' => $offreForm->createView(),
            'sponsorForm' => $sponsorForm->createView(),
        ]);
    }

    #[Route('/offre/liste', name: 'app_offre_liste')]
    public function liste(OffreRepository $offreRepository, SponsorRepository $sponsorRepository): Response
    {
        // Récupérer la liste des offres
        $offres = $offreRepository->findAll();

        // Récupérer la liste des sponsors
        $sponsors = $sponsorRepository->findAll();

        // Passer les variables au template
        return $this->render('offre/liste.html.twig', [
            'offres' => $offres,
            'sponsors' => $sponsors,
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

    #[Route('/sponsor/modifier/{id}', name: 'app_sponsor_modifier')]
    public function modifierSponsor(Request $request, EntityManagerInterface $entityManager, SluggerInterface $slugger, int $id): Response
    {
        // Récupérer le sponsor à modifier
        $sponsor = $entityManager->getRepository(Sponsor::class)->find($id);

        if (!$sponsor) {
            throw $this->createNotFoundException('Sponsor non trouvé');
        }

        // Créer le formulaire de modification
        $form = $this->createForm(SponsorType::class, $sponsor);

        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            // Gestion du téléchargement du logo
            $logoFile = $form->get('logo')->getData();
            if ($logoFile) {
                // Vérifier que le fichier est une image valide
                $mimeType = $logoFile->getMimeType();
                if (!in_array($mimeType, ['image/jpeg', 'image/png', 'image/gif'])) {
                    $this->addFlash('error', 'Le fichier doit être une image (JPEG, PNG, GIF).');
                    return $this->redirectToRoute('app_sponsor_modifier', ['id' => $id]);
                }

                $originalFilename = pathinfo($logoFile->getClientOriginalName(), PATHINFO_FILENAME);
                $safeFilename = $slugger->slug($originalFilename);
                $newFilename = $safeFilename . '-' . uniqid() . '.' . $logoFile->guessExtension();

                try {
                    // Déplacez le fichier dans le répertoire où les logos sont stockés
                    $logoFile->move(
                        $this->getParameter('logos_directory'), // Configurez ce paramètre dans services.yaml
                        $newFilename
                    );
                } catch (FileException $e) {
                    $this->addFlash('error', 'Une erreur s\'est produite lors du téléchargement du logo.');
                    return $this->redirectToRoute('app_sponsor_modifier', ['id' => $id]);
                }

                // Supprimez l'ancien logo si il existe
                if ($sponsor->getLogo()) {
                    $oldLogoPath = $this->getParameter('logos_directory') . '/' . $sponsor->getLogo();
                    if (file_exists($oldLogoPath)) {
                        unlink($oldLogoPath);
                    }
                }

                // Mettez à jour l'entité pour stocker le nom du fichier
                $sponsor->setLogo($newFilename);
            }

            // Enregistrez les modifications dans la base de données
            $entityManager->flush();

            $this->addFlash('success', 'Sponsor modifié avec succès !');

            return $this->redirectToRoute('app_offre_liste'); // Rediriger vers la liste des sponsors
        }

        return $this->render('offre/modifierSponsor.html.twig', [
            'form' => $form->createView(),
            'sponsor' => $sponsor,
        ]);
    }

    #[Route('/sponsor/supprimer/{id}', name: 'app_sponsor_supprimer')]
    public function supprimerSponsor(EntityManagerInterface $entityManager, int $id): RedirectResponse
    {
        // Récupérer le sponsor à supprimer
        $sponsor = $entityManager->getRepository(Sponsor::class)->find($id);

        if (!$sponsor) {
            throw $this->createNotFoundException('Sponsor non trouvé');
        }

        // Supprimez le logo associé si il existe
        if ($sponsor->getLogo()) {
            $logoPath = $this->getParameter('logos_directory') . '/' . $sponsor->getLogo();
            if (file_exists($logoPath)) {
                unlink($logoPath);
            }
        }

        // Supprimer le sponsor
        $entityManager->remove($sponsor);
        $entityManager->flush();

        $this->addFlash('success', 'Sponsor supprimé avec succès !');

        return $this->redirectToRoute('app_offre_liste'); // Rediriger vers la liste des sponsors
    }

    #[Route('/fronte', name: 'app_fronte')]
    public function index2(): Response
    {
        return $this->render('offre/index2.html.twig', [
            'controller_name' => 'OffreController',
        ]);
    }
    #[Route('/offres', name: 'app_offres')]
    public function offres(OffreRepository $offreRepository): Response
    {
        // Récupérer toutes les offres depuis la base de données
        $offres = $offreRepository->findAll();
    
        // Passer les offres au template Twig
        return $this->render('offre/offres.html.twig', [
            'offres' => $offres,
        ]);
    }
   
    #[Route('/panier', name: 'app_panier')]
public function panier(Request $request, OffreRepository $offreRepository): Response
{
    // Récupérer les articles du panier depuis la session
    $session = $request->getSession();
    $panier = $session->get('panier', []);

    // Récupérer les offres correspondantes
    $panierItems = [];
    foreach ($panier as $id => $details) {
        $offre = $offreRepository->find($id);
        if ($offre) {
            // Générer l'URL de l'image
            $imageUrl = $this->getParameter('offres_directory_public') . '/' . $offre->getImage();
            $panierItems[] = [
                'offre' => $offre,
                'quantite' => $details['quantite'] ?? 1, // Quantité par défaut à 1
                'imageUrl' => $imageUrl, // Ajouter l'URL de l'image
            ];
        }
    }

    // Passer les offres au template
    return $this->render('offre/panier.html.twig', [
        'panierItems' => $panierItems, // Assurez-vous que cette ligne est présente
    ]);
}
    #[Route('/offre/ajouter-au-panier/{id}', name: 'app_offre_ajouter_panier', methods: ['POST'])]
    public function ajouterAuPanier(Request $request, EntityManagerInterface $entityManager, int $id): JsonResponse
    {
        // Récupérer l'offre depuis la base de données
        $offre = $entityManager->getRepository(Offre::class)->find($id);
    
        if (!$offre) {
            return $this->json(['message' => 'Offre non trouvée'], 404);
        }
    
        // Récupérer le panier depuis la session
        $session = $request->getSession();
        $panier = $session->get('panier', []);
    
        // Ajouter l'offre au panier ou augmenter la quantité
           // Ajouter l'offre au panier ou mettre à jour sa quantité
           if (isset($panier[$id])) {
            $panier[$id]['quantite']++; // Incrémenter la quantité
        } else {
            $panier[$id] = ['quantite' => 1]; // Ajouter l'offre avec une quantité de 1
        }
    
        // Mettre à jour le panier dans la session
        $session->set('panier', $panier);
    
        return $this->json([
            'message' => 'Offre ajoutée au panier',
            'panier' => $panier
        ]);
    }  
    #[Route('/panier/supprimer/{id}', name: 'app_panier_supprimer', methods: ['POST'])]
public function supprimerDuPanier(Request $request, int $id): JsonResponse
{
    // Récupérer la session
    $session = $request->getSession();
    $panier = $session->get('panier', []);

    // Vérifier si l'offre existe dans le panier
    if (isset($panier[$id])) {
        // Supprimer l'offre du panier
        unset($panier[$id]);
        $session->set('panier', $panier);

        return $this->json([
            'message' => 'Offre supprimée du panier',
            'panier_count' => count($panier), // Nombre d'articles restants dans le panier
        ]);
    }

    return $this->json([
        'message' => 'Offre non trouvée dans le panier',
    ], 404);
}
#[Route('/panier/diminuer-quantite/{id}', name: 'app_panier_diminuer_quantite', methods: ['POST'])]
public function diminuerQuantite(Request $request, int $id): JsonResponse
{
    // Récupérer la session
    $session = $request->getSession();
    $panier = $session->get('panier', []);

    // Vérifier si l'offre existe dans le panier
    if (isset($panier[$id])) {
        // Diminuer la quantité de 1
        if ($panier[$id]['quantite'] > 1) {
            $panier[$id]['quantite']--;
        } else {
            // Si la quantité est déjà à 1, supprimer l'offre du panier
            unset($panier[$id]);
        }

        // Mettre à jour le panier dans la session
        $session->set('panier', $panier);

        return $this->json([
            'message' => 'Quantité diminuée',
            'panier_count' => count($panier), // Nombre d'articles restants dans le panier
        ]);
    }

    return $this->json([
        'message' => 'Offre non trouvée dans le panier',
    ], 404);
}
#[Route('/panier/augmenter-quantite/{id}', name: 'app_panier_augmenter_quantite', methods: ['POST'])]
public function augmenterQuantite(Request $request, int $id): JsonResponse
{
    // Récupérer la session
    $session = $request->getSession();
    $panier = $session->get('panier', []);

    // Vérifier si l'offre existe dans le panier
    if (isset($panier[$id])) {
        // Augmenter la quantité de 1
        $panier[$id]['quantite']++;

        // Mettre à jour le panier dans la session
        $session->set('panier', $panier);

        return $this->json([
            'message' => 'Quantité augmentée',
            'panier_count' => count($panier), // Nombre d'articles dans le panier
        ]);
    }

    return $this->json([
        'message' => 'Offre non trouvée dans le panier',
    ], 404);
}
}