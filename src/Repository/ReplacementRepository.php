<?php

namespace App\Repository;

use App\Entity\Replacement;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use Doctrine\ORM\EntityManagerInterface;

/**
 * @extends ServiceEntityRepository<Replacement>
 */
class ReplacementRepository extends ServiceEntityRepository
{
    private EntityManagerInterface $entityManager;
    public function __construct(ManagerRegistry $registry, EntityManagerInterface $entityManager)
    {
        parent::__construct($registry, Replacement::class);
        $this->entityManager = $entityManager;
    }
    public function getRowsByColumn($column,$value)
    {
        return $this->createQueryBuilder('repl')
            ->andWhere('repl.'.$column.' = :value')
            ->setParameter('value', $value)
            ->getQuery()
            ->getResult();
    }

    public function delete(Replacement $replacement): void
    {
        $this->entityManager->remove($replacement);
        $this->entityManager->flush();
    }
    //    /**
    //     * @return Replacement[] Returns an array of Replacement objects
    //     */
    //    public function findByExampleField($value): array
    //    {
    //        return $this->createQueryBuilder('r')
    //            ->andWhere('r.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->orderBy('r.id', 'ASC')
    //            ->setMaxResults(10)
    //            ->getQuery()
    //            ->getResult()
    //        ;
    //    }

    //    public function findOneBySomeField($value): ?Replacement
    //    {
    //        return $this->createQueryBuilder('r')
    //            ->andWhere('r.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->getQuery()
    //            ->getOneOrNullResult()
    //        ;
    //    }
}
