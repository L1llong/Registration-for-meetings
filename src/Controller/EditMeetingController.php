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

class EditMeetingController extends AbstractController
{
    #[Route('/edit_meeting_{id}', name: 'get_edit_meeting', methods: ['GET'])]
    public function get_edit_meeting($id, ParticipantServ $participantServ, EntityManagerInterface $entityManager, MeetingsServ $meetingsServ, PersonRepository $personRepository): Response
    {
        $meeting_info = $meetingsServ->getMeetingInfo($id);
        if (!$meeting_info) {
            return $this->json(['message' => 'Meeting not found'], 404);
        }
        $persons = $personRepository->findAll();

        $user = $this->getUser();
        if (!$user) {
            $username = false;
            $isAdmin = false;
        }
        else{
            $isAdmin = in_array("ROLE_ADMIN", $user->getRoles());
            $username = $user->getUsername();
        }

        return $this->render('edit_meeting/index.html.twig', [
            'controller_name' => 'EditMeetingController',
            'meeting' => $meeting_info,
            'username' => $username,
            'isAdmin' => $isAdmin,
            'persons' => $persons,
        ]);
        //return $this->json($meeting_info, 200);
    }

    #[Route('/edit_meeting_{id}', name: 'post_edit_meeting', methods: ['POST'])]
    public function post_edit_meeting($id, Request $request, ParticipantServ $participantServ, EntityManagerInterface $entityManager, MeetingsServ $meetingsServ): Response
    {
//        $meeting_info = $meetingsServ->getMeetingInfo($id);
//        if (!$meeting_info) {
//            return $this->json(['message' => 'Meeting not found'], 404);
//        }
        $data = json_decode($request->getContent(), true);

        $meeting = $entityManager->getRepository(Meeting::class)->find($id);
        foreach ($meeting->getParticipants() as $participant) {
            $entityManager->remove($participant);
        }
        foreach ($meeting->getMeetingWorkGroups() as $meetingWorkGroup) {
            $entityManager->remove($meetingWorkGroup);
        }
        $entityManager->flush();
        $meetingsServ->updateMeeting($data);
        return new JsonResponse(['message' => 'Operation completed successfully'], 201);
    }
}
