<?php

namespace App\Repository;

use App\Entity\Meeting;
use App\Entity\Status;
use App\Entity\WorkGroup;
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

    public function getPlannedWeekMeeting()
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

    public function getPastWeekMeetings()
    {
        $now = (new \DateTime())->setTime(23, 59, 59);
        $datetime = (new \DateTime())->setTime(0, 0, 0)->modify('-7 days');

        return $this->createQueryBuilder('m')
            ->innerJoin('m.status', 's')
            ->where('m.datetime >= :datetime')
            ->andWhere('m.datetime < :now')
            ->andWhere('s.id = :statusId')
            ->setParameter('datetime', $datetime)
            ->setParameter('now', $now)
            ->setParameter('statusId', 4)
            ->orderBy('m.datetime', 'DESC')
            ->getQuery()
            ->getResult();
    }

    public function getMeetings(int $status)
    {
        return $this->createQueryBuilder('m')
            ->innerJoin('m.status', 's')
            ->where('s.id = :statusId')
            ->setParameter('statusId', $status)
            ->orderBy('m.datetime', 'DESC')
            ->getQuery()
            ->getResult();
    }

    public function getMeetingsForPeriod(int $status, \DateTime $start, \DateTime $finish)
    {
        if ($status == 1){
            $orderBy = 'ASC';
        }
        else {
            $orderBy = 'DESC';
        }
        return $this->createQueryBuilder('m')
            ->innerJoin('m.status', 's')
            ->where('s.id = :statusId')
            ->andWhere('m.datetime BETWEEN :start AND :finish')
            ->setParameter('statusId', $status)
            ->setParameter('start', $start)
            ->setParameter('finish', $finish)
            ->orderBy('m.datetime', $orderBy)
            ->getQuery()
            ->getResult();
    }

    public function getMeetingsCount(int $status, \DateTime $start=null, \DateTime $finish=null)
    {
        if (!$start)
        {
            return $this->createQueryBuilder('m')
                ->innerJoin('m.status', 's')
                ->where('s.id = :statusId')
                ->setParameter('statusId', $status)
                ->select('COUNT(m.id)')
                ->getQuery()
                ->getSingleScalarResult();
        }
        return $this->createQueryBuilder('m')
            ->innerJoin('m.status', 's')
            ->where('s.id = :statusId')
            ->andWhere('m.datetime BETWEEN :start AND :finish')
            ->setParameter('statusId', $status)
            ->setParameter('start', $start)
            ->setParameter('finish', $finish)
            ->select('COUNT(m.id)')
            ->getQuery()
            ->getSingleScalarResult();
    }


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
