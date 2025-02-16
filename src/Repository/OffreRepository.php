<?php

namespace App\Repository;

use App\Entity\Offre;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Offre>
 */
class OffreRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Offre::class);
    }

    /**
     * Récupère toutes les offres triées par date de début (du plus récent au plus ancien).
     *
     * @return Offre[] Returns an array of Offre objects
     */
    public function findAllOrderedByDateDebut(): array
    {
        return $this->createQueryBuilder('o')
            ->orderBy('o.dateDebut', 'DESC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Recherche des offres par titre ou description.
     *
     * @param string $searchTerm Le terme de recherche.
     * @return Offre[] Returns an array of Offre objects
     */
    public function searchByTitreOrDescription(string $searchTerm): array
    {
        return $this->createQueryBuilder('o')
            ->where('o.Titre LIKE :searchTerm OR o.Description LIKE :searchTerm')
            ->setParameter('searchTerm', '%' . $searchTerm . '%')
            ->orderBy('o.dateDebut', 'DESC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Récupère les offres actives (celles dont la date de début est passée et la date de fin est future).
     *
     * @return Offre[] Returns an array of Offre objects
     */
    public function findActiveOffres(): array
    {
        $now = new \DateTime();

        return $this->createQueryBuilder('o')
            ->where('o.dateDebut <= :now')
            ->andWhere('o.dateFin >= :now')
            ->setParameter('now', $now)
            ->orderBy('o.dateDebut', 'DESC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Récupère une offre par son ID.
     *
     * @param int $id L'ID de l'offre.
     * @return Offre|null Returns the Offre or null if not found.
     */
    public function findOneById(int $id): ?Offre
    {
        return $this->createQueryBuilder('o')
            ->andWhere('o.id = :id')
            ->setParameter('id', $id)
            ->getQuery()
            ->getOneOrNullResult();
    }
}