<?php
// src/Controller/StatisticController.php
namespace App\Controller;

use App\Repository\FormationRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class StatisticController extends AbstractController
{
    #[Route('/statistiques/bundle', name: 'statistiques_bundle')]
    public function statistiquesbundle(FormationRepository $formationRepository, EntityManagerInterface $entityManager): Response
    {
        // 🔹 1️⃣ Nombre de formations par mois
        $formations = $formationRepository->findAll();
        $formationsParMois = [];

        foreach ($formations as $formation) {
            $mois = $formation->getDateDebut()->format('Y-m'); // Format "2024-02"
            if (!isset($formationsParMois[$mois])) {
                $formationsParMois[$mois] = 0;
            }
            $formationsParMois[$mois]++;
        }

        // 🔹 2️⃣ Durée moyenne des formations
        $totalJours = 0;
        $nbFormations = count($formations);

        foreach ($formations as $formation) {
            if ($formation->getDateDebut() && $formation->getDateFin()) {
                $diff = $formation->getDateDebut()->diff($formation->getDateFin())->days;
                $totalJours += $diff;
            }
        }

        $dureeMoyenne = $nbFormations > 0 ? $totalJours / $nbFormations : 0;

        // 🔹 3️⃣ Répartition des formations par catégorie
        $query3 = $entityManager->createQuery(
            'SELECT c.nom as categorie, COUNT(f.id) as total
             FROM App\Entity\Formation f 
             JOIN f.categorie c
             GROUP BY c.id'
        );
        $repartitionParCategorie = $query3->getResult();

       // 🔹 4️⃣ Nombre de participants par formation (basé sur les inscriptions)
$query4 = $entityManager->createQuery(
    'SELECT f.Titre as formation, COUNT(i.id) as totalParticipants
     FROM App\Entity\Formation f 
     LEFT JOIN App\Entity\InscriptionFormation i WITH i.formation = f.id
     GROUP BY f.id'
);
$participantsParFormation = $query4->getResult();

        // 🔹 5️⃣ Prix moyen des formations
        $query5 = $entityManager->createQuery(
            'SELECT AVG(f.prix) as prixMoyen
             FROM App\Entity\Formation f'
        );
        $prixMoyen = $query5->getSingleScalarResult();

        // 🔹 6️⃣ Retourner les données à la vue
        return $this->render('Statistics/statistics.html.twig', [
            'formationsParMois' => $formationsParMois,
            'dureeMoyenne' => $dureeMoyenne,
            'repartitionParCategorie' => $repartitionParCategorie,
            'participantsParFormation' => $participantsParFormation,
            'prixMoyen' => $prixMoyen,
        ]);
    }
}