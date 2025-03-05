<?php

namespace App\Controller;
use App\Entity\Commande;
use App\Entity\Offre;
use App\Entity\Sponsor;
use App\Form\OffreType;
use App\Form\CommandeType;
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
use App\Repository\CommandeRepository;
use Symfony\Component\Serializer\SerializerInterface;
use Symfony\Component\Serializer\Normalizer\ObjectNormalizer;
use Symfony\Component\Serializer\Encoder\JsonEncoder;
use App\Controller\JsonResponse;
use Psr\Log\LoggerInterface;
use App\Service\MailService;
use Symfony\Component\HttpFoundation\Session\SessionInterface;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Mime\Email;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Stripe\Stripe;
use Stripe\PaymentIntent;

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
        // Créer une nouvelle offre
        $offre = new Offre();
        $sponsor = new Sponsor();
    
        // Définir la date de début à la date actuelle
        $offre->setDateDebut(new \DateTime());
    
        // Définir la date de fin à la date actuelle + 7 jours
        $dateFin = new \DateTime();
        $dateFin->modify('+7 days');
        $offre->setDateFin($dateFin);
    
        // Créer le formulaire
        $offreForm = $this->createForm(OffreType::class, $offre);
        $sponsorForm = $this->createForm(SponsorType::class, $sponsor);
    
        // Gérer la soumission du formulaire
        $offreForm->handleRequest($request);
        $sponsorForm->handleRequest($request);
    
        if ($offreForm->isSubmitted() && $offreForm->isValid()) {
            // Vérifier si le titre de l'offre existe déjà dans la base de données
            $existingOffre = $entityManager->getRepository(Offre::class)->findOneBy(['titre' => $offre->getTitre()]);
            if ($existingOffre) {
                $this->addFlash('error', 'Le titre de l\'offre existe déjà. Veuillez en choisir un autre.');
                return $this->redirectToRoute('app_offre_ajouter');
            }
    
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
        $panier = $session->get('panier', []); // Initialise le panier à un tableau vide s'il n'existe pas
    
        // Récupérer les offres correspondantes et calculer le total
        $panierItems = [];
        $totalPanier = 0;
    
        foreach ($panier as $id => $details) {
            $offre = $offreRepository->find($id);
            if ($offre) {
                // Générer l'URL de l'image
                $imageUrl = $this->getParameter('offres_directory_public') . '/' . $offre->getImage();
                
                // Calculer le prix total de l'article (prix avec remise * quantité)
                $quantite = $details['quantite'] ?? 1;
                $sousTotal = $offre->getPrixAvecRemise() * $quantite;
                $totalPanier += $sousTotal;
    
                $panierItems[] = [
                    'offre' => $offre,
                    'quantite' => $quantite,
                    'imageUrl' => $imageUrl,
                    'sousTotal' => $sousTotal, // Ajout du sous-total par article
                ];
            }
        }
    
        // Passer les offres et le total au template
        return $this->render('offre/panier.html.twig', [
            'panierItems' => $panierItems, 
            'panier_count' => count($panier), // Nombre d'articles dans le panier
            'totalPanier' => $totalPanier, // Total du panier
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
#[Route('/commande/new', name: 'app_commande_new')]
public function new(
    Request $request,
    EntityManagerInterface $entityManager,
    SessionInterface $session,
    MailerInterface $mailer,
    LoggerInterface $logger
): Response {
    // Récupérer le panier depuis la session
    $panier = $session->get('panier', []);
    $totalPanier = 0;

    if (empty($panier)) {
        $this->addFlash('warning', 'Votre panier est vide. Veuillez ajouter des articles avant de commander.');
        return $this->redirectToRoute('app_panier');
    }

    // Calculer le montant total du panier
    foreach ($panier as $id => $details) {
        $offre = $entityManager->getRepository(Offre::class)->find($id);
        if ($offre) {
            $quantite = $details['quantite'] ?? 1;
            $totalPanier += $offre->getPrixAvecRemise() * $quantite;
        }
    }

    // Créer une nouvelle commande
    $commande = new Commande();
    $commande->setMontantTotal($totalPanier);

    // Créer le formulaire
    $form = $this->createForm(CommandeType::class, $commande);
    $form->handleRequest($request);

    if ($form->isSubmitted() && $form->isValid()) {
        try {
            // Récupérer le token Stripe
            $stripeToken = $request->request->get('stripeToken');

            // Configurer Stripe
            \Stripe\Stripe::setApiKey($_ENV['STRIPE_SECRET_KEY']);

            // Créer une charge Stripe
            $charge = \Stripe\Charge::create([
                'amount' => $totalPanier * 100, // Montant en cents
                'currency' => 'eur',
                'source' => $stripeToken,
                'description' => 'Paiement pour la commande',
            ]);

            // Enregistrer la commande dans la base de données
            $entityManager->persist($commande);
            $entityManager->flush();

            // Vider le panier
            $session->remove('panier');

            // Envoyer un email de confirmation
            $email = (new Email())
                ->from('dhiaayadi25@gmail.com')
                ->to($commande->getAdresseMail())
                ->subject('Confirmation de votre commande')
                ->html(
                    $this->renderView(
                        'offre/confirmation_commande.html.twig',
                        ['commande' => $commande]
                    )
                );

            $mailer->send($email);

            $this->addFlash('success', 'Votre commande a été passée avec succès ! Un email de confirmation a été envoyé.');
            return $this->redirectToRoute('app_offres');
        } catch (\Exception $e) {
            $logger->error('Erreur lors de l\'enregistrement de la commande : ' . $e->getMessage());
            $this->addFlash('error', 'Une erreur est survenue lors du traitement de votre commande. Veuillez réessayer.');
        }
    } elseif ($form->isSubmitted()) {
        $this->addFlash('warning', 'Veuillez vérifier les informations saisies.');
    }

    return $this->render('offre/commande.html.twig', [
        'form' => $form->createView(),
        'totalPanier' => $totalPanier,
        'stripe_public_key' => $_ENV['STRIPE_PUBLIC_KEY'],
    ]);
}
#[Route('/offre/listes', name: 'app_offre_listes')]
public function listePatient(CommandeRepository $commandeRepository): Response
{
    // Récupérer la liste des commandes
    $commandes = $commandeRepository->findAll();

    // Passer les variables au template
    return $this->render('offre/listepatient.html.twig', [
        'commandes' => $commandes,  // Nom de la variable passé à Twig
    ]);
}
// src/Controller/CommandeController.php


    #[Route('/commande/supprimer/{id}', name: 'app_commande_supprimer')]
    public function supprimerCommande(EntityManagerInterface $entityManager, int $id): RedirectResponse
    {
        // Récupérer la commande à supprimer
        $commande = $entityManager->getRepository(Commande::class)->find($id);

        if (!$commande) {
            throw $this->createNotFoundException('Commande non trouvée.');
        }

        // Supprimer la commande
        $entityManager->remove($commande);
        $entityManager->flush();

        // Ajouter un message de confirmation
        $this->addFlash('success', 'Commande supprimée avec succès !');

        // Redirection vers la liste des commandes
        return $this->redirectToRoute('app_offre_listes');
    }
    #[Route('/statistique', name: 'app_offre_statistiques')]
    public function statistique(OffreRepository $offreRepository): Response
    {
        // Récupérer le nombre total d'offres
        $totalOffres = $offreRepository->count([]);

        // Récupérer le nombre d'offres actives
        $offresActives = $offreRepository->count(['active' => true]);
    
        // Récupérer le nombre d'offres expirées
        $offresExpirees = $offreRepository->createQueryBuilder('o')
            ->select('COUNT(o.id)')
            ->where('o.dateFin < :now')
            ->setParameter('now', new \DateTime())
            ->getQuery()
            ->getSingleScalarResult();
    
        // Récupérer le nombre d'offres par mois
        $offresParMois = $offreRepository->createQueryBuilder('o')
            ->select('MONTH(o.dateDebut) as mois, COUNT(o.id) as total')
            ->groupBy('mois')
            ->getQuery()
            ->getResult();
    
        // Formater les données pour Chart.js
        $dataMois = array_fill(0, 12, 0); // Initialiser un tableau de 12 mois avec 0
        foreach ($offresParMois as $offre) {
            $mois = (int)$offre['mois'] - 1; // Les mois commencent à 1, on ajuste pour l'index du tableau
            $dataMois[$mois] = $offre['total'];
        }
    
        return $this->render('offre/statistique.html.twig', [
            'totalOffres' => $totalOffres,
            'offresActives' => $offresActives,
            'offresExpirees' => $offresExpirees,
            'offresParMois' => $dataMois, // Données mensuelles formatées
            
        ]);
    }
}   