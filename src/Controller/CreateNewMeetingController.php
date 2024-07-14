<?php

namespace App\Controller;

use App\Entity\Meeting;
use App\Entity\MeetingWorkGroup;
use App\Entity\Participant;
use App\Entity\Person;
use App\Entity\Status;
use App\Entity\WorkGroup;
use App\Repository\MeetingWorkGroupRepository;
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
    public function GetForm(): Response
    {
        return $this->render('create_new_meeting/index.html.twig', [
            'controller_name' => 'CreateNewMeetingController',
        ]);
    }
    #[Route('/new_meeting', name: 'app_create_new_meeting', methods: ['POST'])]
    public function CreateMeeting(Request $request, EntityManagerInterface $entityManager, SerializerInterface $serializer): JsonResponse
    {
        $data = json_decode($request->getContent(), true);

        $meeting = new Meeting();
        $meeting->setName($data['name']);
        $meeting->setPlace($data['place']);
        $status = $entityManager->getRepository(Status::class)->find(2);
        $meeting->setStatus($status);
        $meeting->setDatetime(new \DateTime($data['datetime']));
        $entityManager->persist($meeting);
        $entityManager->flush();

        $workGroups = $entityManager->getRepository(WorkGroup::class)->findAll();

        $responseData = [
            'meeting' => $meeting,
            'workGroups' => $workGroups,
        ];
        $json = $serializer->serialize($responseData, 'json', [
            AbstractNormalizer::IGNORED_ATTRIBUTES => ['workGroup', 'meetingWorkGroups', 'participants']
        ]);
        return new JsonResponse($json, 201, [], true);
    }

    #[Route('/new_meeting/get_variations_work_group_{id}', name: 'get_variations_work_group', methods: ['GET'])]
    public function GetVariationsWorkGroup(int $id, MeetingWorkGroupRepository $meetingWorkGroupRepository): JsonResponse
    {
        $meetingsWithGroup = $meetingWorkGroupRepository->getMeetingsWithGroup($id);

        $responseData = [];

        foreach ($meetingsWithGroup as $meetingWithGroup){
            $meeting = $meetingWithGroup->getMeeting();
            $participants = [];
            foreach ($meeting->getParticipants() as $participant){
                if ($participant->getWorkGroup()->getId() == $id){
                    $participants[] = [
                        'id' => $participant->getId(),
                        'name' => $participant->getPerson()->getName(),
                        'post' => $participant->getPerson()->getPost(),
                        'person_id' => $participant->getPerson()->getId(),
                        'work_group_id' => $participant->getWorkGroup()->getId(),
                        'meeting_id' => $participant->getMeeting()->getId(),
                        'position_in_group' => $participant->getPosition(),
                    ];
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
//            [
//                'name' => 'Президенты государств',
//                'meeting_id' => 12,
//                'work_group_id' => 1,
//                'position' => 1,
//                'participants' => [
//                    [
//                        'person_id' => 11,
//                        'position' => 2,
//                    ],
//                    [
//                        'person_id' => 10,
//                        'position' => 4,
//                    ],
//                    [
//                        'person_id' => 8,
//                        'position' => 1,
//                    ],
//                    [
//                        'person_id' => 9,
//                        'position' => 3,
//                    ]
//                ]
//            ],
//            [
//                'name' => 'Члены правительства',
//                'meeting_id' => 12,
//                'position' => 4,
//                'participants' => [
//                    [
//                        'person_id' => 12,
//                        'position' => 2,
//                    ],
//                    [
//                        'person_id' => 13,
//                        'position' => 1,
//                    ],
//                    [
//                        'person_id' => 14,
//                        'position' => 3,
//                    ]
//                ]
//            ],
//            [
//                'name' => 'Министры иностранных дел',
//                'meeting_id' => 12,
//                'position' => 3,
//                'participants' => [
//                    [
//                        'person_id' => 16,
//                        'position' => 3,
//                    ],
//                    [
//                        'person_id' => 17,
//                        'position' => 2,
//                    ],
//                    [
//                        'person_id' => 15,
//                        'position' => 1,
//                    ]
//                ]
//            ],
//            [
//                'name' => 'Министры',
//                'work_group_id' => 1,
//                'meeting_id' => 12,
//                'position' => 2,
//                'participants' => [
//                    [
//                        'person_id' => 5,
//                        'position' => 2,
//                    ],
//                    [
//                        'person_id' => 4,
//                        'position' => 1,
//                    ],
//                    [
//                        'person_id' => 2,
//                        'position' => 3,
//                    ]
//                ]
//            ]
//        ];
        $responseData = [];
        foreach ($data as $group)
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
            $meeting = $entityManager->getRepository(Meeting::class)->find($group['meeting_id']);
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

                $responseData[] = $participant;
            }
        }

        $json = $serializer->serialize($responseData, 'json', [
            AbstractNormalizer::IGNORED_ATTRIBUTES => ['person', 'workGroup', 'meeting']
        ]);
        return new JsonResponse($json, 201, [], true);
    }
}
