<?php

namespace App\Service;


use App\Entity\Meeting;
use App\Entity\MeetingWorkGroup;
use App\Entity\Participant;
use App\Entity\Person;
use App\Entity\Status;
use App\Entity\WorkGroup;
use App\Repository\MeetingRepository;
use App\Repository\ParticipantRepository;
use Doctrine\ORM\EntityManagerInterface;
class MeetingsServ
{
    private $meetingRepository;
    private $participantRepository;
    private $participantServ;
    private $entityManager;

    public function __construct(MeetingRepository $meetingRepository, ParticipantServ $participantServ, EntityManagerInterface $entityManager, ParticipantRepository $participantRepository)
    {
        $this->meetingRepository = $meetingRepository;
        $this->participantServ = $participantServ;
        $this->entityManager = $entityManager;
        $this->participantRepository = $participantRepository;
    }

    public function getAllMeetings(string $status, $period = null){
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
                //$meetings = $this->meetingRepository->getPlannedWeekMeeting();
                break;
        }
        if ($period)
        {
            $start = \DateTime::createFromFormat('d-m-Y H:i:s', $period['start'] . ' 00:00:00');
            if (!$start) {
                throw new \InvalidArgumentException('Invalid start date format');
            }

            $finish = \DateTime::createFromFormat('d-m-Y H:i:s', $period['finish'] . ' 23:59:59');
            if (!$finish) {
                throw new \InvalidArgumentException('Invalid finish date format');
            }
            $meetings = $this->meetingRepository->getMeetingsForPeriod($num, $start, $finish);
        }
        else
        {
            if ($num == 1)
                $meetings = $this->meetingRepository->getPlannedWeekMeeting();
            elseif ($num == 4)
                $meetings = $this->meetingRepository->getPastWeekMeetings();
            else
                $meetings = $this->meetingRepository->getMeetings($num);
        }

        $data = [];
        foreach ($meetings as $meeting) {
            $datetime = $meeting->getDatetime();
            $date = $datetime ? $datetime->format('d-m-y') : null;
            $time = $datetime ? $datetime->format('H:i') : null;
            $data[] = [
                'id' => $meeting->getId(),
                'name' => $meeting->getName(),
                'date' => $date,
                'time' => $time,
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
        $datetime = $meeting->getDatetime();
        $date = $datetime ? $datetime->format('d-m-Y') : null;
        $time = $datetime ? $datetime->format('H:i') : null;
        $meeting_info = [
            'id' => $meeting->getId(),
            'name'=> $meeting->getName(),
            'date' => $date,
            'time' => $time,
            'place' => $meeting->getPlace(),
            'status' => $meeting->getStatus()->getName(),
            'status_id' => $meeting->getStatus()->getId(),
            'guest_count' => count($meeting->getParticipants()),
            'participants' => $participants_info,
        ];
        return $meeting_info;
    }

    public function updateMeeting($data)
    {
        //        $data = [
//            'meeting_id' => 61,
//            'name' => 'Name',
//            'place' => 'Place',
//            'date' => 'Date',
//            'time' => 'Time',
//            'meeting_type' => 'templ',
//            'details' => [
//                [
//                    'name' => 'Президенты государств',
//                    'work_group_id' => 1,
//                    'position' => 1,
//                    'participants' => [
//                        [
//                            'person_id' => 11,
//                            'position' => 2,
//                        ],
//                        [
//                            'person_id' => 10,
//                            'position' => 4,
//                        ],
//                        [
//                            'person_id' => 8,
//                            'position' => 1,
//                        ],
//                        [
//                            'person_id' => 9,
//                            'position' => 3,
//                        ]
//                    ]
//                ],
//                [
//                    'name' => 'Члены правительства',
//                    'position' => 4,
//                    'participants' => [
//                        [
//                            'person_id' => 12,
//                            'position' => 2,
//                        ],
//                        [
//                            'person_id' => 13,
//                            'position' => 1,
//                        ],
//                        [
//                            'person_id' => 14,
//                            'position' => 3,
//                        ]
//                    ]
//                ],
//                [
//                    'name' => 'Министры иностранных дел',
//                    'position' => 3,
//                    'participants' => [
//                        [
//                            'person_id' => 16,
//                            'position' => 3,
//                        ],
//                        [
//                            'person_id' => 17,
//                            'position' => 2,
//                        ],
//                        [
//                            'person_id' => 15,
//                            'position' => 1,
//                        ]
//                    ]
//                ],
//                [
//                    'name' => 'Министры',
//                    'work_group_id' => 1,
//                    'position' => 2,
//                    'participants' => [
//                        [
//                            'person_id' => 5,
//                            'position' => 2,
//                        ],
//                        [
//                            'person_id' => 4,
//                            'position' => 1,
//                        ],
//                        [
//                            'person_id' => 2,
//                            'position' => 3,
//                        ]
//                    ]
//                ]
//            ]
//
//        ];

        if ($data['meeting_id'] == 0)
        {
            $meeting = new Meeting();
        }
        else
        {
            $meeting = $this->entityManager->getRepository(Meeting::class)->find($data['meeting_id']);
        }
        $active_type = $data['meeting_type'];
        switch ($active_type)
        {
            case 'template':
                $status_id = 5;
                break;
            case 'draft':
                $status_id = 2;
                break;
            default:
                $status_id = 1;
                break;
        }
        $meeting->setName($data['name']);
        $meeting->setPlace($data['place']);
        $status = $this->entityManager->getRepository(Status::class)->find($status_id);
        $meeting->setStatus($status);
        if ($data['date'] != null or $data['time'] != null)
        {
            $dateTime = new \DateTime($data['date'] . ' ' . $data['time']);
            $meeting->setDatetime($dateTime);
        }
        $this->entityManager->persist($meeting);
        $this->entityManager->flush();

        //$responseData = [];
        foreach ($data['details'] as $group)
        {
            if ($group['work_group_id'] != 0){
                $workGroup = $this->entityManager->getRepository(WorkGroup::class)->find($group['work_group_id']);
                if ($group['name'] != $workGroup->getName())
                {
                    $workGroup = new WorkGroup();
                    $workGroup->setName($group['name']);
                    $this->entityManager->persist($workGroup);
                    $this->entityManager->flush();
                }
            }
            else {
                $workGroup = new WorkGroup();
                $workGroup->setName($group['name']);
                $this->entityManager->persist($workGroup);
                $this->entityManager->flush();
            }

            $meetingWorkGroup = new MeetingWorkGroup();
            $meetingWorkGroup->setWorkGroup($workGroup);
            $meetingWorkGroup->setMeeting($meeting);
            $meetingWorkGroup->setPosition($group['position']);
            $this->entityManager->persist($meetingWorkGroup);
            $this->entityManager->flush();

            foreach ($group['participants'] as $participantInGroup)
            {
                $participant = new Participant();
                $person = $this->entityManager->getRepository(Person::class)->find($participantInGroup['person_id']);
                $participant->setPerson($person);
                $participant->setWorkGroup($workGroup);
                $participant->setMeeting($meeting);
                $participant->setPosition($participantInGroup['position']);
                $this->entityManager->persist($participant);
                $this->entityManager->flush();

                //$responseData[] = $participant;
            }
        }
    }

    public function getCountsMeeting($period=null, $active_tab)
    {

        if ($period)
        {
            $start = \DateTime::createFromFormat('d-m-Y H:i:s', $period['start'] . ' 00:00:00');
            if (!$start) {
                throw new \InvalidArgumentException('Invalid start date format');
            }

            $finish = \DateTime::createFromFormat('d-m-Y H:i:s', $period['finish'] . ' 23:59:59');
            if (!$finish) {
                throw new \InvalidArgumentException('Invalid finish date format');
            }
        }
        else
        {
            $start = null;
            $finish = null;
        }
        $counts = [];
        for ($id = 1; $id <= 5; $id++)
        {
            if ($id == 1){
                if ($start and $active_tab == "planned")
                    $counts[] = $this->meetingRepository->getMeetingsCount($id, $start, $finish);
                else {
                    $s = (new \DateTime())->setTime(0, 0, 0);
                    $f = new \DateTime('+7 days');
                    $counts[] = $this->meetingRepository->getMeetingsCount($id, $s, $f);
                }
            }
            elseif ($id == 4)
            {
                if ($start and $active_tab == "completed")
                    $counts[] = $this->meetingRepository->getMeetingsCount($id, $start, $finish);
                else
                {
                    $s = (new \DateTime())->setTime(0, 0, 0)->modify('-7 days');
                    $f = (new \DateTime())->setTime(23, 59, 59);
                    $counts[] = $this->meetingRepository->getMeetingsCount($id, $s, $f);
                }
            }
            else
            {
                $counts[] = $this->meetingRepository->getMeetingsCount($id, null, null);
            }
        }
        return $counts;
    }

    public function editMeetingInfo($data)
    {
        $meeting = $this->entityManager->getRepository(Meeting::class)->find($data['meeting_id']);
        $active_type = $data['meeting_type'];
        switch ($active_type)
        {
            case 'template':
                $status_id = 5;
                break;
            case 'draft':
                $status_id = 2;
                break;
            default:
                $status_id = 1;
                break;
        }
        $meeting->setName($data['name']);
        $meeting->setPlace($data['place']);
        $status = $this->entityManager->getRepository(Status::class)->find($status_id);
        $meeting->setStatus($status);
        if ($data['date'] != null or $data['time'] != null)
        {
            $dateTime = new \DateTime($data['date'] . ' ' . $data['time']);
            $meeting->setDatetime($dateTime);
        }
        $this->entityManager->persist($meeting);
        $this->entityManager->flush();

        $newMeetingWorkGroups = [];

        //$responseData = [];
        foreach ($data['details'] as $group)
        {
            if ($group['work_group_id'] != 0){
                $workGroup = $this->entityManager->getRepository(WorkGroup::class)->find($group['work_group_id']);

                //получаем участников
                $participants = $this->participantRepository->getParticipants($meeting, $workGroup);

                if ($group['name'] != $workGroup->getName())
                {
                    //удаляем предыдущую связь
                    $this->entityManager->remove($this->entityManager->getRepository(MeetingWorkGroup::class)->getMeetingWorkGroupsByMeetingAndWorkGroup($meeting, $workGroup));
                    $this->entityManager->flush();

                    $workGroup = new WorkGroup();
                    $workGroup->setName($group['name']);
                    $this->entityManager->persist($workGroup);
                    $this->entityManager->flush();

                    //создаем новую связь
                    $meetingWorkGroup = new MeetingWorkGroup();
                    $meetingWorkGroup->setWorkGroup($workGroup);
                    $meetingWorkGroup->setMeeting($meeting);
                    $meetingWorkGroup->setPosition($group['position']);
                    $this->entityManager->persist($meetingWorkGroup);
                    $this->entityManager->flush();
                    $newMeetingWorkGroups[] = $meetingWorkGroup->getId();

                    //обновляем группу у участников
                    foreach ($participants as $participant)
                    {
                        $participant->setWorkGroup($workGroup);
                    }
                }
                else
                {
                    $meetingWorkGroup = $this->entityManager->getRepository(MeetingWorkGroup::class)->getMeetingWorkGroupsByMeetingAndWorkGroup($meeting, $workGroup);
                    $meetingWorkGroup->setPosition($group['position']);
                    $this->entityManager->persist($meetingWorkGroup);
                    $this->entityManager->flush();
                }

                foreach ($group['participants'] as $json_participant)
                {
                    $isExist = false;
                    foreach ($participants as $participant)
                    {
                        if ($participant->getPerson()->getId() == $json_participant['person_id'])
                        {
                            $participant->setPosition($json_participant['position']);
                            $this->entityManager->persist($participant);
                            $this->entityManager->flush();
                            $isExist = true;
                            break;
                        }
                    }
                    if (!$isExist)
                    {
                        $newParticipant = new Participant();
                        $person = $this->entityManager->getRepository(Person::class)->find($json_participant['person_id']);
                        $newParticipant->setPerson($person);
                        $newParticipant->setWorkGroup($workGroup);
                        $newParticipant->setMeeting($meeting);
                        $newParticipant->setPosition($json_participant['position']);
                        $this->entityManager->persist($newParticipant);
                        $this->entityManager->flush();
                    }
                }

                //Проверка, не удалили ли какого-либо участника
                foreach ($participants as $participant)
                {
                    $isInJson = false;
                    foreach ($group['participants'] as $json_participant)
                    {
                        if ($participant->getPerson()->getId() == $json_participant['person_id'])
                        {
                            $isInJson = true;
                            break;
                        }
                    }
                    if (!$isInJson)
                    {
                        $this->entityManager->remove($participant);
                        $this->entityManager->flush();
                    }
                }

            }
            else {
                $workGroup = new WorkGroup();
                $workGroup->setName($group['name']);
                $this->entityManager->persist($workGroup);
                $this->entityManager->flush();

                $meetingWorkGroup = new MeetingWorkGroup();
                $meetingWorkGroup->setWorkGroup($workGroup);
                $meetingWorkGroup->setMeeting($meeting);
                $meetingWorkGroup->setPosition($group['position']);
                $this->entityManager->persist($meetingWorkGroup);
                $this->entityManager->flush();
                $newMeetingWorkGroups[] = $meetingWorkGroup->getId();

                foreach ($group['participants'] as $participantInGroup)
                {
                    $participant = new Participant();
                    $person = $this->entityManager->getRepository(Person::class)->find($participantInGroup['person_id']);
                    $participant->setPerson($person);
                    $participant->setWorkGroup($workGroup);
                    $participant->setMeeting($meeting);
                    $participant->setPosition($participantInGroup['position']);
                    $this->entityManager->persist($participant);
                    $this->entityManager->flush();
                }
            }
        }

//        //проверка, не удалили ли группу
        foreach ($this->entityManager->getRepository(MeetingWorkGroup::class)->getMeetingWorkGroupsByMeeting($meeting) as $meetingWg)
        {
            $isInJson = false;
            foreach ($data['details'] as $group)
            {
                if ($meetingWg->getWorkGroup()->getId() == $group['work_group_id'])
                {
                    $isInJson = true;
                    break;
                }
            }
            if (!$isInJson and !in_array($meetingWg->getId(), $newMeetingWorkGroups))
            {
                $this->entityManager->remove($meetingWg);
                $this->entityManager->flush();

                $participantsDeletedWorkGroup = $this->participantRepository->getParticipants($meeting, $meetingWg->getWorkGroup());
                foreach ($participantsDeletedWorkGroup as $deletedParticipant)
                {
                    $this->entityManager->remove($deletedParticipant);
                    $this->entityManager->flush();
                }
            }
        }
    }
}

