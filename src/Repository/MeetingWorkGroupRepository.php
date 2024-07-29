<?php

namespace App\Repository;

use App\Entity\MeetingWorkGroup;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<MeetingWorkGroup>
 */
class MeetingWorkGroupRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, MeetingWorkGroup::class);
    }

    public function getMeetingsWithGroup($id)
    {
        return $this->createQueryBuilder('mg')
            ->innerJoin('mg.workGroup', 'wg')
            ->where('wg.id = :id')
            ->setParameter('id', $id)
            ->getQuery()
            ->getResult();
    }

    public function getMeetingWorkGroupsByMeeting($meeting)
    {
        return $this->createQueryBuilder('mwg')
            ->where('mwg.meeting = :meeting')
            ->setParameter('meeting', $meeting)
            ->orderBy('mwg.position', 'ASC')
            ->getQuery()
            ->getResult();
    }

    public function getMeetingWorkGroupsByMeetingAndWorkGroup($meeting, $workGroup)
    {
        return $this->createQueryBuilder('mwg')
            ->where('mwg.meeting = :meeting')
            ->andWhere('mwg.workGroup = :workGroup')
            ->setParameter('meeting', $meeting)
            ->setParameter('workGroup', $workGroup)
            ->getQuery()
            ->getOneOrNullResult();
    }



    //    /**
    //     * @return MeetingWorkGroup[] Returns an array of MeetingWorkGroup objects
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

    //    public function findOneBySomeField($value): ?MeetingWorkGroup
    //    {
    //        return $this->createQueryBuilder('m')
    //            ->andWhere('m.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->getQuery()
    //            ->getOneOrNullResult()
    //        ;
    //    }
}
