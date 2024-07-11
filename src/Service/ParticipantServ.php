<?php

namespace App\Service;

use App\Repository\ParticipantRepository;

class ParticipantServ
{
    private $participantRepository;

    public function __construct(ParticipantRepository $participantRepository)
    {
        $this->participantRepository = $participantRepository;
    }

    public function getParticipantsFromMeeting(int $id){
        $participants = $this->participantRepository->getParticipantsFromMeeting($id);
        $data = [];
        foreach ($participants as $participant) {
            $data[] = [
                'id' => $participant->getId(),
                'name' => $participant->getPerson()->getName(),
                'post' => $participant->getPerson()->getPost(),
                'workGroup' => $participant->getWorkGroup()->getName(),
            ];
        }
        return $data;
    }
}
