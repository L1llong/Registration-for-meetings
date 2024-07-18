<?php

namespace App\Service;


use App\Entity\Assistance;
use App\Entity\Participant;
use App\Entity\Person;
use App\Entity\WorkGroup;
use App\Repository\AssistanceRepository;
use App\Repository\MeetingRepository;
use App\Repository\MeetingWorkGroupRepository;
use App\Repository\ParticipantRepository;
use App\Repository\PersonRepository;
use Doctrine\ORM\EntityManagerInterface;

class DocumentServ
{
    private $assistanceRepository;
    private $meetingRepository;
    private $meetingWorkGroupRepository;


    public function __construct(EntityManagerInterface $entityManager,PersonRepository $personRepository,ParticipantRepository $participantRepository,AssistanceRepository $assistanceRepository,MeetingRepository $meetingRepository, MeetingWorkGroupRepository $meetingWorkGroupRepository)
    {
        $this->meetingRepository = $meetingRepository;
        $this->assistanceRepository = $assistanceRepository;
        $this->meetingWorkGroupRepository = $meetingWorkGroupRepository;
    }

    public function MeetingInfo(EntityManagerInterface $em, $meeting_id){
        $participantRepository = $em -> getRepository(Participant::class);

        $participants = $participantRepository->getRowsByColumn('meeting',$meeting_id);
        $meeting = $participants[0] -> getMeeting();

        $data[] = [
            'meeting_name' => $meeting -> getName(),
            'meeting_place' => $meeting -> getPlace(),
            'meeting_datetime' => $meeting -> getDatetime(),
        ];
        return $data;

    }
    public function ParticipantsInfo(EntityManagerInterface $em, $meeting_id){
        $participantRepository = $em -> getRepository(Participant::class);
        $personRepository = $em -> getRepository(Person::class);
        $assistanceRepository = $em -> getRepository(Assistance::class);

        $participants = $participantRepository->getRowsByColumn('meeting',$meeting_id);

        $data = [];
        foreach ($participants as $part) {
            $firstName = explode(" ",$part->getName())[0];
            $secondName = explode(" ",$part->getName())[1]." ".explode(" ",$part->getName())[2];
            $post = $part -> getPerson() -> getPost();
            if($part->isPresent()){
                $data[]=[
                    'firstName' => $firstName,
                    'secondName' => $secondName,
                    'post' => $post,

                    'fileReason' => "Присутствует",
                ];
            }
            elseif($part->getReason() == 'Болен'){
                $data[]=[
                    'firstName' => $firstName,
                    'secondName' => $secondName,
                    'post' => $post,

                    'fileReason' => "Болен",
                    'assists' => $part->getReplacements(),
                    'comment' => $part->getComment(),
                ];
            }
            elseif($part->getReason() == 'Отпуск'){
                $data[]=[
                    'firstName' => $firstName,
                    'secondName' => $secondName,
                    'post' => $post,

                    'fileReason' => "Отпуск",
                    'date' => $part -> getDate(),
                    'assists' => $part->getReplacements(),
                    'comment' => $part->getComment(),
                ];
            }
            elseif($part->getReason() == 'Командировка'){
                $data[]=[
                    'firstName' => $firstName,
                    'secondName' => $secondName,
                    'post' => $post,

                    'fileReason' => "Командировка",
                    'city' => $part -> getCity(),
                    'assists' => $part->getReplacements(),
                    'comment' => $part->getComment(),
                ];
            }
            elseif($part->getReason() == 'Другое'){
                $data[]=[
                    'firstName' => $firstName,
                    'secondName' => $secondName,
                    'post' => $post,
                    'group' => $part->getWorkGroup()->getName(),


                    'comment' => $part->getComment(),
                ];
            }
        }

        return $data;
    }


}
