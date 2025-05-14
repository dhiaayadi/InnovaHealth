<?php

namespace App\Repository;

use App\Entity\Utilisateur;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use DoctrineExtensions\Query\Mysql\Month;


/**
 * @extends ServiceEntityRepository<Utilisateur>
 */
class UtilisateurRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Utilisateur::class);
    }
    public function countNewUsersThisMonth(): int
    {
        $date = new \DateTime('first day of this month'); // Début du mois en cours
        $endDate = new \DateTime('last day of this month'); // Fin du mois en cours

        return $this->createQueryBuilder('u')
            ->select('COUNT(u.id)')
            ->where('u.createdAt >= :startDate')
            ->andWhere('u.createdAt <= :endDate')
            ->setParameter('startDate', $date->setTime(0, 0, 0))
            ->setParameter('endDate',$endDate->setTime(23, 59, 59))
            ->getQuery()
            ->getSingleScalarResult();
    }
    public function getUserGrowthData(): array
    {
        // Récupère la date actuelle
        $now = new \DateTime();
        $year = $now->format('Y'); // Année en cours

        // Crée une requête pour compter les utilisateurs par mois
        $query = $this->createQueryBuilder('u')
            ->select('MONTH(u.createdAt) as month, COUNT(u.id) as user_count')
            ->where('YEAR(u.createdAt) = :year')
            ->setParameter('year', $year)
            ->groupBy('month')
            ->orderBy('month')
            ->getQuery();

        // Exécute la requête et récupère les résultats
        $results = $query->getResult();

        // Formate les résultats pour avoir un tableau indexé par mois
        $userGrowthData = array_fill(1, 12, 0); // Initialise un tableau avec 12 mois (valeurs à 0)
        foreach ($results as $result) {
            $month = (int)$result['month']; // Mois (1 à 12)
            $userGrowthData[$month] = (int)$result['user_count']; // Nombre d'utilisateurs
        }

        return $userGrowthData;
    }
    public function countAdmins(): int
    {
        return $this->createQueryBuilder('u')
            ->select('COUNT(u.id)')
            ->where('u.roles = :role')
            ->setParameter('role', 'ROLE_ADMIN') // Supposons que 'ROLE_ADMIN' est le rôle des administrateurs
            ->getQuery()
            ->getSingleScalarResult();
    }
    public function countPatiens(): int
    {
        return $this->createQueryBuilder('u')
            ->select('COUNT(u.id)')
            ->where('u.roles = :role')
            ->andWhere('u.type = :type') 
            ->setParameter('role', 'ROLE_USER')
            ->setParameter('type', 'patient') // Supposons que 'ROLE_ADMIN' est le rôle des administrateurs
            ->getQuery()
            ->getSingleScalarResult();
    }
    public function countMedecins(): int
    {
        return $this->createQueryBuilder('u')
            ->select('COUNT(u.id)')
            ->where('u.roles = :role')
            ->andWhere('u.type = :type')
            ->setParameter('role', 'ROLE_USER')
            ->setParameter('type', 'medecin') // Supposons que 'ROLE_ADMIN' est le rôle des administrateurs
            ->getQuery()
            ->getSingleScalarResult();
    }
    public function findFilteredAndSorted(string $search, string $sortField, string $sortDirection): array
    {
        $qb = $this->createQueryBuilder('u');
    
        // Recherche sur plusieurs champs
        if (!empty($search)) {
            $qb->andWhere('u.id LIKE :search OR u.nom LIKE :search OR u.prenom LIKE :search OR u.age LIKE :search OR u.numerotelephone LIKE :search OR u.email LIKE :search OR u.type LIKE :search')
               ->setParameter('search', '%' . $search . '%');
        }
    
        // Gestion du tri
        $allowedFields = ['id', 'nom', 'prenom','age','numerotelephone', 'email', 'type'];
        if (in_array($sortField, $allowedFields)) {
            $qb->orderBy('u.' . $sortField, $sortDirection === 'desc' ? 'DESC' : 'ASC');
        }
    
        return $qb->getQuery()->getResult();
    }
    

    //    /**
    //     * @return Utilisateur[] Returns an array of Utilisateur objects
    //     */
    //    public function findByExampleField($value): array
    //    {
    //        return $this->createQueryBuilder('u')
    //            ->andWhere('u.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->orderBy('u.id', 'ASC')
    //            ->setMaxResults(10)
    //            ->getQuery()
    //            ->getResult()
    //        ;
    //    }

    //    public function findOneBySomeField($value): ?Utilisateur
    //    {
    //        return $this->createQueryBuilder('u')
    //            ->andWhere('u.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->getQuery()
    //            ->getOneOrNullResult()
    //        ;
    //    }
}
