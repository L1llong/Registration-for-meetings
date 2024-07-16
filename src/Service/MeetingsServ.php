<?php

namespace App\Service;


use App\Repository\MeetingRepository;
class MeetingsServ
{
    private $meetingRepository;

    public function __construct(MeetingRepository $meetingRepository)
    {
        $this->meetingRepository = $meetingRepository;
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
}
