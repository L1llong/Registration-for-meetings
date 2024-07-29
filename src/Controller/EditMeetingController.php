<?php

namespace App\Controller;

use App\Entity\Meeting;
use App\Entity\MeetingWorkGroup;
use App\Entity\Participant;
use App\Entity\Person;
use App\Entity\Status;
use App\Entity\WorkGroup;
use App\Repository\PersonRepository;
use App\Service\MeetingsServ;
use Doctrine\ORM\EntityManagerInterface;
use App\Service\ParticipantServ;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Serializer\SerializerInterface;
use Symfony\Component\Serializer\Normalizer\AbstractNormalizer;

class EditMeetingController extends AbstractController
{
    #[Route('/edit_meeting_{id}', name: 'get_edit_meeting', methods: ['GET'])]
    public function get_edit_meeting($id, ParticipantServ $participantServ, EntityManagerInterface $entityManager, MeetingsServ $meetingsServ, PersonRepository $personRepository, SerializerInterface $serializer): Response
    {
        $meeting_info = $meetingsServ->getMeetingInfo($id);
        if (!$meeting_info) {
            return $this->json(['message' => 'Meeting not found'], 404);
        }
        $persons = $personRepository->getAllPersons();

        $user = $this->getUser();
        if (!$user) {
            $username = false;
            $isAdmin = false;
        }
        else{
            $isAdmin = in_array("ROLE_ADMIN", $user->getRoles());
            $username = $user->getUsername();
        }
        $responseData = [
            'controller_name' => 'EditMeetingController',
            'meeting' => $meeting_info,
            'username' => $username,
            'isAdmin' => $isAdmin,
            'persons' => $persons,
        ];
        $json = $serializer->serialize($responseData, 'json', [
            AbstractNormalizer::IGNORED_ATTRIBUTES => ['participants', 'assistances', 'replacements']
        ]);
        //return new JsonResponse($json, 201, [], true);
        $parameters = json_decode($json, true);
        return $this->render('edit_meeting/index.html.twig', $parameters);
    }

    #[Route('/edit_meeting_{id}', name: 'post_edit_meeting', methods: ['POST'])]
    public function post_edit_meeting($id, Request $request, ParticipantServ $participantServ, EntityManagerInterface $entityManager, MeetingsServ $meetingsServ): Response
    {
//        $meeting_info = $meetingsServ->getMeetingInfo($id);
//        if (!$meeting_info) {
//            return $this->json(['message' => 'Meeting not found'], 404);
//        }
        $data = json_decode($request->getContent(), true);
        $meetingsServ->editMeetingInfo($data);
        return new JsonResponse(['message' => 'Operation completed successfully'], 201);
    }

    #[Route('/mwg_{meeting_id}_{work_group_id}', name: 'mwg', methods: ['GET'])]
    public function mwg($meeting_id, $work_group_id, EntityManagerInterface $entityManager, SerializerInterface $serializer)
    {
        $meeting = $entityManager->getRepository(Meeting::class)->find($meeting_id);
        $workGroup = $entityManager->getRepository(WorkGroup::class)->find($work_group_id);
        $mwg = $entityManager->getRepository(MeetingWorkGroup::class)->getMeetingWorkGroupsByMeetingAndWorkGroup($meeting, $workGroup);
        //return $this->json(count($mwg), 200);
        $data = [
            'id' => $mwg->getId(),
            'meeting_id' => $mwg->getMeeting()->getId(),
            'work_group_id' => $mwg->getWorkGroup()->getId(),
            'position' => $mwg->getPosition(),
        ];
        return $this->json($data, 200);
    }

    #[Route('/create_new_meeting', name: 'post_create_new_meeting', methods: ['POST'])]
    public function post_create_new_meeting(EntityManagerInterface $entityManager): JsonResponse
    {
        $meeting = new Meeting();
        $entityManager->persist($meeting);
        $entityManager->flush();
        return new JsonResponse(['id' => $meeting->getId()], 200);
    }
}
