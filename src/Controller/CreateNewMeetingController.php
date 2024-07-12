<?php

namespace App\Controller;

use App\Entity\Meeting;
use App\Entity\MeetingWorkGroup;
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

    #[Route('/new_meeting/new_work_group', name: 'new_work_group', methods: ['POST'])]
    public function NewWorkGroup(MeetingWorkGroupRepository $meetingWorkGroupRepository, Request $request): JsonResponse
    {
        //$data = json_decode($request->getContent(), true);
        $data = [
            [
                'name' => 'Группа 1',
                'meeting_id' => 10,
                'position' => 1,
                'participants' => [1, 2, 3, 4]
            ],
            [
                'name' => 'Группа 2',
                'meeting_id' => 10,
                'position' => 1,
                'participants' => [1, 2, 3, 4]
            ]
        ];
        $workGroup = new WorkGroup();
        $workGroup->setName($data['name']);
        return $this->json($data, 200);
    }

}
