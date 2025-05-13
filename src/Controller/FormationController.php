<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\HttpFoundation\File\Exception\FileException;
use Symfony\Component\HttpFoundation\File\UploadedFile;
use App\Entity\Formation;
use App\Form\FormationType;
use App\Form\FormationUpdateType;
use Doctrine\ORM\EntityManagerInterface;
use App\Repository\FormationRepository; 
use App\Repository\InscriptionFormationRepository;
use App\Entity\Notification;
use App\Repository\NotificationRepository;
final class FormationController extends AbstractController
{
    #[Route('/back', name: 'app_back')]
    public function index(): Response
    {
        return $this->render('base.html.twig', [
            'controller_name' => 'FormationController',
        ]);
    }

    #[Route('app_front', name: 'app_front')]
    public function indexfronte(NotificationRepository $nr): Response
    {
        $notifications = $nr->findAll();

        return $this->render('basefront.html.twig', [
            'notifications' => $notifications,
        ]);
    }
    // Ajouter une formation
    #[Route('/ajouterFormation', name: 'app_ajouter_formation')]
    public function ajouterFormation(Request $request, EntityManagerInterface $entityManager): Response
    {
        $formation = new Formation();
        $notification = new Notification();
        $form = $this->createForm(FormationType::class, $formation);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            /** @var UploadedFile $imageFile */
            $imageFile = $form->get('image')->getData();

            if ($imageFile) {
                $newFilename = uniqid().'.'.$imageFile->guessExtension();
                try {
                    $imageFile->move(
                        $this->getParameter('uploads_directory'),
                        $newFilename
                    );
                    $formation->setImage($newFilename);
                } catch (FileException $e) {
                    $this->addFlash('error', "Erreur lors de l'upload de l'image.");
                    return $this->redirectToRoute('app_ajouter_formation');
                }
            }

            if ($formation->getDateDebut() === null) {
                $formation->setDateDebut(new \DateTime());
            }
            if ($formation->getDateFin() === null) {
                $formation->setDateFin(new \DateTime());
            }
            $notification->setMessage("nouvelle formation est ajoutee");
            $notification->setDate(new \DateTime());
            $entityManager->persist($notification);
            $entityManager->persist($formation);
            $entityManager->flush();

            return $this->redirectToRoute('app_formation_liste');
        }

        return $this->render('formation/ajouterFormation.html.twig', [
            'form' => $form->createView(),
        ]);
    }
    // Lister les formations
    #[Route('/listeformations', name: 'app_formation_liste')]
    public function listeFormations(FormationRepository $formationRepository): Response
    {
        $formations = $formationRepository->findAll();

        return $this->render('formation/listeFormation.html.twig', [
            'formations' => $formations,
        ]);
    }

    // Lister les formations pour le front
    #[Route('/app_formation_liste_front', name: 'app_formation_liste_front')]
    public function listeFormationsFront(FormationRepository $formationRepository): Response
    {
        $formations = $formationRepository->findAll();

        return $this->render('formation/listeFormationFront.html.twig', [
            'formations' => $formations,
        ]);
    }
    #[Route('/search_formations', name: 'search_formations', methods: ['GET'])]
    public function searchFormations(Request $request, FormationRepository $formationRepository): JsonResponse
    {
        $titre = $request->query->get('titre', ''); // Récupérer la valeur du titre
        $categorie = $request->query->get('categorie', ''); // Récupérer la valeur de la catégorie
    
        $qb = $formationRepository->createQueryBuilder('f');
    
        if (!empty($titre)) {
            $qb->andWhere('f.Titre LIKE :titre')
               ->setParameter('titre', '%' . $titre . '%');
        }
    
        if (!empty($categorie)) {
            $qb->andWhere('f.Categorie LIKE :categorie')
               ->setParameter('categorie', '%' . $categorie . '%');
        }
    
        $formations = $qb->getQuery()->getResult();
    
        // Transformer les résultats en JSON
        $data = array_map(function ($formation) {
            return [
                'id' => $formation->getId(),
                'titre' => $formation->getTitre(),
                'description' => $formation->getDescription(),
                'dateDebut' => $formation->getDateDebut()->format('d/m/Y'),
                'dateFin' => $formation->getDateFin()->format('d/m/Y'),
                'lieu' => $formation->getLieu(),
                'prix' => $formation->getPrix(),
                'categorie' => $formation->getCategorie(),
                'image' => $formation->getImage(),
            ];
        }, $formations);
    
        return new JsonResponse($data);
    }
    

    


    // Modifier une formation
    #[Route('/modifierFormation/{id}', name: 'app_formation_modifier')]
    public function modifierFormation(Formation $formation, Request $request, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(FormationUpdateType::class, $formation);

        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {

            /** @var UploadedFile $imageFile */
            $imageFile = $form->get('image')->getData();

            // Check if a new image is uploaded
            if ($imageFile) {
                // If new image is uploaded, generate a new filename and move the file
                $newFilename = uniqid() . '.' . $imageFile->guessExtension();
                try {
                    $imageFile->move(
                        $this->getParameter('uploads_directory'),
                        $newFilename
                    );

                    // Set the new image filename in the entity
                    $formation->setImage($newFilename);
                } catch (FileException $e) {
                    $this->addFlash('error', "Erreur lors de l'upload de l'image.");
                    return $this->redirectToRoute('app_ajouter_formation');
                }
            }
            // If no new image is uploaded, do nothing and keep the current value
            // The existing image remains unchanged in the entity
            
            // Persist the entity and flush to the database
            $entityManager->persist($formation);
            $entityManager->flush();

            // Redirect to the formation list page
            return $this->redirectToRoute('app_formation_liste');
        }

        return $this->render('formation/modifierFormation.html.twig', [
            'form' => $form->createView(),
            'formation' => $formation,
        ]);
    }


    // Supprimer une formation
    #[Route('/supprimerFormation/{id}', name: 'app_formation_supprimer')]
public function supprimerFormation(Formation $formation, EntityManagerInterface $entityManager, InscriptionFormationRepository $inscriptionFormationRepository): Response
{
    // Récupérer et supprimer les inscriptions associées à cette formation
    $inscriptions = $inscriptionFormationRepository->findBy(['formation' => $formation]);

    foreach ($inscriptions as $inscription) {
        $entityManager->remove($inscription);
    }

    $entityManager->flush(); // Supprimer d'abord les inscriptions

    // Supprimer la formation après avoir supprimé ses inscriptions
    $entityManager->remove($formation);
    $entityManager->flush();

    return $this->redirectToRoute('app_formation_liste');
}




}
