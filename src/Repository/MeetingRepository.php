<?php

namespace App\Repository;

use App\Entity\Meeting;
use App\Entity\Status;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Meeting>
 */
class MeetingRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Meeting::class);
    }

    public function getPlannedWeekWeeting()
    {
        $now = (new \DateTime())->setTime(0, 0, 0);
        $datetime = new \DateTime('+7 days');
        return $this->createQueryBuilder('m')
            ->innerJoin('m.status', 's')
            ->where('m.datetime < :datetime')
            ->andWhere('m.datetime >= :now')
            ->andWhere('s.id = :statusId')
            ->setParameter('datetime', $datetime)
            ->setParameter('now', $now->format('Y-m-d'))
            ->setParameter('statusId', 1)
            ->orderBy('m.datetime', 'ASC')
            ->getQuery()
            ->getResult();
    }


//    public function findLastWeekMeetings()
//    {
//        $date = new \DateTime('-7 days');
//        return $this->createQueryBuilder('m')
//            ->where('m.date >= :date')
//            ->setParameter('date', $date)
//            ->orderBy('m.date', 'ASC')
//            ->getQuery()
//            ->getResult();
//    }


    //    /**
    //     * @return Meeting[] Returns an array of Meeting objects
    //     */
    //    public function findByExampleField($value): array
    //    {
    //        return $this->createQueryBuilder('m')
    //            ->andWhere('m.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->orderBy('m.id', 'ASC')
    //            ->setMaxResults(10)
    //            ->getQuery()
    //            ->getResult()
    //        ;
    //    }

    //    public function findOneBySomeField($value): ?Meeting
    //    {
    //        return $this->createQueryBuilder('m')
    //            ->andWhere('m.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->getQuery()
    //            ->getOneOrNullResult()
    //        ;
    //    }
}
