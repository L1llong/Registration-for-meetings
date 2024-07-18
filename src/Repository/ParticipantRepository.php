<?php

namespace App\Repository;

use App\Entity\Meeting;
use App\Entity\Participant;
use App\Entity\WorkGroup;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\Persistence\ManagerRegistry;
use Symfony\Flex\Response;

/**
 * @extends ServiceEntityRepository<Participant>
 */
class ParticipantRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Participant::class);
    }

    public function getParticipantsFromMeeting($id)
    {
        return $this->createQueryBuilder('p')
            ->innerJoin('p.person', 'pers')
            ->innerJoin('p.meeting', 'm')
            ->innerJoin('p.workGroup', 'wg')
            ->innerJoin('wg.meetingWorkGroups', 'mwg')
            ->where('m.id = :meetingId')
            ->setParameter('meetingId', $id)
            ->orderBy('mwg.position', 'ASC')
            ->addOrderBy('p.position', 'ASC')
            ->getQuery()
            ->getResult();
    }

    public function getRowsByColumn($column,$value)
    {
        return $this->createQueryBuilder('par')
            ->andWhere('par.'.$column.' = :value')
            ->setParameter('value', $value)
            ->getQuery()
            ->getResult();
    }

    public function getParticipants(Meeting $meeting, WorkGroup $workGroup)
    {
        return $this->createQueryBuilder('p')
            ->where('p.meeting = :meeting')
            ->andWhere('p.workGroup = :workGroup')
            ->setParameter('meeting', $meeting)
            ->setParameter('workGroup', $workGroup)
            ->orderBy('p.position', 'ASC')
            ->getQuery()
            ->getResult();
    }


    //    /**
    //     * @return Participant[] Returns an array of Participant objects
    //     */
    //    public function findByExampleField($value): array
    //    {
    //        return $this->createQueryBuilder('p')
    //            ->andWhere('p.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->orderBy('p.id', 'ASC')
    //            ->setMaxResults(10)
    //            ->getQuery()
    //            ->getResult()
    //        ;
    //    }

    //    public function findOneBySomeField($value): ?Participant
    //    {
    //        return $this->createQueryBuilder('p')
    //            ->andWhere('p.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->getQuery()
    //            ->getOneOrNullResult()
    //        ;
    //    }
}
