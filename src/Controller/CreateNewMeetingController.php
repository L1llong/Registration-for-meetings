<?php

namespace App\Controller;

use App\Entity\Meeting;
use App\Entity\MeetingWorkGroup;
use App\Entity\Participant;
use App\Entity\Person;
use App\Entity\Status;
use App\Entity\WorkGroup;
use App\Repository\MeetingRepository;
use App\Repository\MeetingWorkGroupRepository;

use App\Repository\PersonRepository;
use App\Service\MeetingsServ;
use App\Service\ParticipantServ;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\JsonResponse;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Serializer\SerializerInterface;
use Symfony\Component\Serializer\Normalizer\AbstractNormalizer;

class CreateNewMeetingController extends AbstractController
{
    #[Route('/new_meeting', name: 'create_new_meeting_form', methods: ['GET'])]
    public function GetForm(MeetingRepository $meetingRepository, SerializerInterface $serializer, MeetingsServ $meetingsServ): Response
    {
        $templs = $meetingsServ->getAllMeetings('templates');
        return $this->json($templs);
//        return $this->render('create_new_meeting/index.html.twig', [
//            'controller_name' => 'CreateNewMeetingController',
//            'templs' => $templs,
//        ]);
    }
    #[Route('/new_meeting/get_templ_{id}', name: 'get_templ_id', methods: ['GET'])]
    public function Temple(int $id, MeetingRepository $meetingRepository, SerializerInterface $serializer, MeetingsServ $meetingsServ, ParticipantServ $participantServ): Response
    {
        $participants = $participantServ->getParticipantsFromMeeting($id);
        return $this->json($participants, 200);
    }
    #[Route('/new_meeting', name: 'app_create_new_meeting', methods: ['POST'])]
    public function CreateMeeting(Request $request, EntityManagerInterface $entityManager, SerializerInterface $serializer, PersonRepository $personRepository): JsonResponse
    {

//        $data = [
//            'name' => '.....',
//            'place' => '.....',
//            'date => '....',
//            'time' => '......',
//        ];

        $data = json_decode($request->getContent(), true);

        $active_type = $request->query->get('type');

        switch ($active_type)
        {
            case 'templ':
                $status_id = 5;
                break;
            default:
                $status_id = 2;
                break;
        }


        $meeting = new Meeting();
        $meeting->setName($data['name']);
        $meeting->setPlace($data['place']);
        $status = $entityManager->getRepository(Status::class)->find($status_id);
        $meeting->setStatus($status);
        $dateTime = new \DateTime($data['date'] . ' ' . $data['time']);
        $meeting->setDatetime($dateTime);
        $entityManager->persist($meeting);
        $entityManager->flush();

        $persons = $personRepository->findAll();

        $workGroups = $entityManager->getRepository(WorkGroup::class)->findAll();

        $responseData = [
            'meeting' => $meeting,
            'workGroups' => $workGroups,
            'persons' => $persons
        ];
        $json = $serializer->serialize($responseData, 'json', [
            AbstractNormalizer::IGNORED_ATTRIBUTES => ['workGroup', 'meetingWorkGroups', 'participants']
        ]);
        return new JsonResponse($json, 201, [], true);
    }

    #[Route('/new_meeting/get_variations_work_group_{id}', name: 'get_variations_work_group', methods: ['GET'])]
    public function GetVariationsWorkGroup(int $id, MeetingWorkGroupRepository $meetingWorkGroupRepository, ParticipantServ $participantServ): JsonResponse
    {
        $meetingsWithGroup = $meetingWorkGroupRepository->getMeetingsWithGroup($id);

        $responseData = [];

        foreach ($meetingsWithGroup as $meetingWithGroup){
            $meeting = $meetingWithGroup->getMeeting();
            $participants = [];
            foreach ($participantServ->getParticipantsFromMeeting($meeting->getId()) as $workGroup){
                if ($workGroup['group_id'] == $id){
                    foreach ($workGroup['participants'] as $participant)
                    {
                        $participants[] = $participant;
                    }
//                    $participants[] = [
//                        'id' => $participant->getId(),
//                        'name' => $participant->getPerson()->getName(),
//                        'post' => $participant->getPerson()->getPost(),
//                        'person_id' => $participant->getPerson()->getId(),
//                        'work_group_id' => $participant->getWorkGroup()->getId(),
//                        'meeting_id' => $participant->getMeeting()->getId(),
//                        'position_in_group' => $participant->getPosition(),
//                    ];
                }

            }
            $responseData[] = [
                'meeting_id' => $meeting->getId(),
                'participants' => $participants,
            ];
        }
        return $this->json($responseData, 200);
    }

    #[Route('/new_meeting/add_work_groups', name: 'add_work_groups', methods: ['POST'])]
    public function NewWorkGroup(MeetingWorkGroupRepository $meetingWorkGroupRepository, Request $request, EntityManagerInterface $entityManager, SerializerInterface $serializer): JsonResponse
    {
        $data = json_decode($request->getContent(), true);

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

        $meeting = $entityManager->getRepository(Meeting::class)->find($data['meeting_id']);
        $active_type = $data['meeting_type'];
        switch ($active_type)
        {
            case 'templ':
                $status_id = 5;
                break;
            case 'draft':
                $status_id = 2;
                break;
            default:
                $status_id = 1;
                break;
        }
        $status = $entityManager->getRepository(Status::class)->find($status_id);
        $meeting->setStatus($status);

        //$responseData = [];
        foreach ($data['details'] as $group)
        {
            if (isset($group['work_group_id'])){
                $workGroup = $entityManager->getRepository(WorkGroup::class)->find($group['work_group_id']);
                if ($group['name'] != $workGroup->getName())
                {
                    $workGroup = new WorkGroup();
                    $workGroup->setName($group['name']);
                    $entityManager->persist($workGroup);
                    $entityManager->flush();
                }
            }
            else {
                $workGroup = new WorkGroup();
                $workGroup->setName($group['name']);
                $entityManager->persist($workGroup);
                $entityManager->flush();
            }

            $meetingWorkGroup = new MeetingWorkGroup();
            $meetingWorkGroup->setWorkGroup($workGroup);
            $meetingWorkGroup->setMeeting($meeting);
            $meetingWorkGroup->setPosition($group['position']);
            $entityManager->persist($meetingWorkGroup);
            $entityManager->flush();

            foreach ($group['participants'] as $participantInGroup)
            {
                $participant = new Participant();
                $person = $entityManager->getRepository(Person::class)->find($participantInGroup['person_id']);
                $participant->setPerson($person);
                $participant->setWorkGroup($workGroup);
                $participant->setMeeting($meeting);
                $participant->setPosition($participantInGroup['position']);
                $entityManager->persist($participant);
                $entityManager->flush();

                //$responseData[] = $participant;
            }
        }

//        $json = $serializer->serialize($responseData, 'json', [
//            AbstractNormalizer::IGNORED_ATTRIBUTES => ['person', 'workGroup', 'meeting']
//        ]);
        //return new JsonResponse($json, 201, [], true);
        return new JsonResponse(['message' => 'Operation completed successfully'], 201);
    }
}
