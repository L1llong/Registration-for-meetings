<?php

namespace App\Controller;

use App\Entity\Meeting;
use App\Service\MeetingsServ;
use Doctrine\ORM\EntityManagerInterface;
use App\Service\ParticipantServ;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class EditMeetingController extends AbstractController
{
    #[Route('/edit_meeting_{id}', name: 'get_edit_meeting', methods: ['GET'])]
    public function get_edit_meeting($id, ParticipantServ $participantServ, EntityManagerInterface $entityManager, MeetingsServ $meetingsServ): Response
    {
        $meeting_info = $meetingsServ->getMeetingInfo($id);
        return $this->render('edit_meeting/index.html.twig', [
            'controller_name' => 'EditMeetingController',
            'meeting' => $meeting_info,
        ]);
        //return $this->json($meeting_info, 200);
    }

    #[Route('/edit_meeting_{id}', name: 'post_edit_meeting', methods: ['POST'])]
    public function post_edit_meeting($id, Request $request, ParticipantServ $participantServ, EntityManagerInterface $entityManager, MeetingsServ $meetingsServ): Response
    {
        $meeting_info = $meetingsServ->getMeetingInfo($id);
        if (!$meeting_info) {
            return $this->json(['message' => 'Meeting not found'], 404);
        }
        return $this->json($meeting_info, 200);
    }
}
