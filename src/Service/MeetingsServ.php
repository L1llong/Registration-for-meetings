<?php

namespace App\Service;


use App\Entity\Meeting;
use App\Repository\MeetingRepository;
use Doctrine\ORM\EntityManagerInterface;
class MeetingsServ
{
    private $meetingRepository;
    private $participantServ;
    private $entityManager;

    public function __construct(MeetingRepository $meetingRepository, ParticipantServ $participantServ, EntityManagerInterface $entityManager)
    {
        $this->meetingRepository = $meetingRepository;
        $this->participantServ = $participantServ;
        $this->entityManager = $entityManager;
    }

    public function getAllMeetings(string $status){
        switch ($status){
            case "drafts":
                $num = 2;
                break;
            case "basket":
                $num = 3;
                break;
            case "completed":
                $num = 4;
                break;
            case "templates":
                $num = 5;
                break;
            default:
                $num = 1;
                $meetings = $this->meetingRepository->getPlannedWeekMeeting();
                break;
        }
        if ($num != 1)
            $meetings = $this->meetingRepository->getMeetings($num);
        $data = [];
        foreach ($meetings as $meeting) {
            $datetime = $meeting->getDatetime();
            $data[] = [
                'id' => $meeting->getId(),
                'name' => $meeting->getName(),
                'date' => $datetime->format('d-m-y'),
                'time' => $datetime->format('H:i'),
                'place' => $meeting->getPlace(),
                'status' => $meeting->getStatus()->getName(),
                'guest_count' => count($meeting->getParticipants())
            ];
        }
        return $data;

    }

    public function getMeetingInfo($id)
    {
        $meeting = $this->entityManager->getRepository(Meeting::class)->find($id);
        $participants_info = $this->participantServ->getParticipantsFromMeeting($id);
        $meeting_info = [
            'id' => $meeting->getId(),
            'name'=> $meeting->getName(),
            'date' => $meeting->getDatetime()->format('d-m-Y'),
            'time' => $meeting->getDatetime()->format('H:i'),
            'place' => $meeting->getPlace(),
            'status' => $meeting->getStatus()->getName(),
            'guest_count' => count($meeting->getParticipants()),
            'participants' => $participants_info,
        ];
        return $meeting_info;
    }


}
