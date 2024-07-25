<?php

namespace App\Service;


use App\Repository\MeetingRepository;
class MeetingsGetter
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
                break;
        }
        $meetings = $this->meetingRepository->getMeetings($num);
        $data = [];
        foreach ($meetings as $meeting) {
            $data[] = [
                'id' => $meeting->getId(),
                'name' => $meeting->getName(),
                'date' => $meeting->getDatetime()->format('Y-m-d H:i:s'),
                'place' => $meeting->getPlace(),
                'status' => $meeting->getStatus()->getName(),
            ];
        }
        return $data;

    }
}
