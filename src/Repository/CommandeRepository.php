<?php

// src/Repository/CommandeRepository.php

namespace App\Repository;

use App\Entity\Commande;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class CommandeRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Commande::class);
    }

    /**
     * Calcule le revenu total de toutes les commandes.
     *
     * @return float
     */
    public function getTotalRevenue(): float
    {
        return $this->createQueryBuilder('c')
            ->select('SUM(c.montantTotal) as total')
            ->getQuery()
            ->getSingleScalarResult() ?? 0;
    }

    /**
     * Récupère les ventes mensuelles sous forme d'un tableau associatif.
     * Exemple de retour : [['mois' => 1, 'total' => 1000], ['mois' => 2, 'total' => 1500], ...]
     *
     * @return array
     */
    public function getVentesMensuelles(): array
    {
        return $this->createQueryBuilder('c')
            ->select('MONTH(c.dateCommande) as mois, SUM(c.montantTotal) as total')
            ->groupBy('mois')
            ->orderBy('mois', 'ASC')
            ->getQuery()
            ->getResult();
    }
}