<?php

namespace App\Repository;

use App\Entity\Assistance;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Assistance>
 */
class AssistanceRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Assistance::class);
    }
    public function getRowsByColumn($column,$value)
    {
        return $this->createQueryBuilder('a')
            ->andWhere('a.'.$column.' = :value')
            ->setParameter('value', $value)
            ->getQuery()
            ->getResult();
    }
    public function getRelation($boss,$ass)
    {
        return $this->createQueryBuilder('a')
            ->andWhere('a.boss = :curboss')
            ->andWhere('a.assistant = :curass')
            ->setParameter('curboss', $boss)
            ->setParameter('curass', $ass)
            ->getQuery()
            ->getResult();
    }

    //    /**
    //     * @return Assistance[] Returns an array of Assistance objects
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

    //    public function findOneBySomeField($value): ?Assistance
    //    {
    //        return $this->createQueryBuilder('a')
    //            ->andWhere('a.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->getQuery()
    //            ->getOneOrNullResult()
    //        ;
    //    }
}
