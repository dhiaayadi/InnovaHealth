<?php

namespace App\Repository;

use App\Entity\RapportMedicale;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<RapportMedicale>
 *
 * @method RapportMedicale|null find($id, $lockMode = null, $lockVersion = null)
 * @method RapportMedicale|null findOneBy(array $criteria, array $orderBy = null)
 * @method RapportMedicale[]    findAll()
 * @method RapportMedicale[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class RapportMedicaleRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, RapportMedicale::class);
    }

    public function save(RapportMedicale $entity, bool $flush = false): void
    {
        $this->getEntityManager()->persist($entity);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    public function remove(RapportMedicale $entity, bool $flush = false): void
    {
        $this->getEntityManager()->remove($entity);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }
    
    public function findByDossierMedicaleId($dossierMedicaleId): array
    {
        return $this->createQueryBuilder('c')
            ->andWhere('c.dossierMedicale = :dossierMedicaleId')
            ->setParameter('dossierMedicaleId', $dossierMedicaleId)
            ->orderBy('c.dateCreation', 'DESC') // Trie les rapportMedicales par date de création, du plus récent au plus ancien
            ->getQuery()
            ->getResult();
    }
    
   

//    /**
//     * @return RapportMedicale[] Returns an array of RapportMedicale objects
//     */
//    public function findByExampleField($value): array
//    {
//        return $this->createQueryBuilder('a')
//            ->andWhere('a.exampleField = :val')
//            ->setParameter('val', $value)
//            ->orderBy('a.id', 'ASC')
//            ->setMaxResults(10)
//            ->getQuery()
//            ->getResult()
//        ;
//    }

//    public function findOneBySomeField($value): ?RapportMedicale
//    {
//        return $this->createQueryBuilder('a')
//            ->andWhere('a.exampleField = :val')
//            ->setParameter('val', $value)
//            ->getQuery()
//            ->getOneOrNullResult()
//        ;
//    }
}
