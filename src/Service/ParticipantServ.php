<?php

namespace App\Service;

use App\Entity\Meeting;
use App\Repository\MeetingRepository;
use App\Repository\MeetingWorkGroupRepository;
use App\Repository\ParticipantRepository;
use Doctrine\ORM\EntityManagerInterface;

class ParticipantServ
{
    private $participantRepository;
    private $meetingWorkGroupRepository;
    private $entityManager;

    public function __construct(ParticipantRepository $participantRepository, MeetingWorkGroupRepository $meetingWorkGroupRepository, EntityManagerInterface $entityManager)
    {
        $this->participantRepository = $participantRepository;
        $this->meetingWorkGroupRepository = $meetingWorkGroupRepository;
        $this->entityManager = $entityManager;
    }

    public function getParticipantsFromMeeting(int $id){
        $meeting = $this->entityManager->getRepository(Meeting::class)->find($id);
        $meetingWorkGroups = $this->meetingWorkGroupRepository->getMeetingWorkGroupsByMeeting($meeting);
        //$participants = $this->participantRepository->getParticipantsFromMeeting($id);
        $data = [];
//        foreach ($participants as $participant) {
//            $workGroup = $participant->getWorkGroup();
//            $data[] = [
//                'id' => $participant->getId(),
//                'name' => $participant->getPerson()->getName(),
//                'post' => $participant->getPerson()->getPost(),
//                'workGroup_id' => $workGroup->getId(),
//            ];
//        }
        $index = 0;
        foreach ($meetingWorkGroups as $meetingWorkGroup)
        {
            $data[] = [
                'meeting_group_id' => $meetingWorkGroup->getId(),
                'group_id' => $meetingWorkGroup->getWorkGroup()->getId(),
                'name' => $meetingWorkGroup->getWorkGroup()->getName(),
                'group_position' => $meetingWorkGroup->getPosition(),
                'participants' => [],
            ];
            $workGroup = $meetingWorkGroup->getWorkGroup();
            $participants = $this->participantRepository->getParticipants($meeting, $workGroup);
            $participantIndex = 0;
            foreach ($participants as $participant)
            {
                $data[$index]['participants'][] = [
                    'id'=> $participant->getId(),
                    'person_id' => $participant->getPerson()->getId(),
                    'name' => $participant->getPerson()->getName(),
                    'post' => $participant->getPerson()->getPost(),
                    'position' => $participant->getPosition(),
                    'isPresent'=> $participant->isPresent(),
                    'isReplaced'=> $participant->isReplaced(),
                    'reason' => $participant->getReason(),
                    'city' => $participant->getCity(),
                    'date' => $participant->getDate() ? $participant->getDate()->format('m-d-Y') : null,
                    'comment' => $participant->getComment(),
                    'replacements' => [],
                ];
                if ($participant->isReplaced())
                {
                    $replacements = $participant->getReplacements();
                    foreach ($replacements as $replacement)
                    {
                        $data[$index]['participants'][$participantIndex]['replacements'][] = [
                            'id' => $replacement->getId(),
                            'participant_id' => $replacement->getParticipant()->getId(),
                            'participant_name' => $replacement->getParticipant()->getPerson()->getName(),
                            'assistant_id' => $replacement->getAssistant()->getId(),
                            'assistant_name' => $replacement->getAssistant()->getName(),
                        ];
                    }
                }
                $participantIndex++;
            }
            $index++;
        }
        return $data;
    }
}
