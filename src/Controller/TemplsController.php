<?php

namespace App\Controller;


use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Service\MeetingsServ;
use App\Service\ParticipantServ;

class TemplsController extends AbstractController
{
    #[Route('/templs', name: 'app_templs')]
    public function index(MeetingsServ $meetingsServ): Response
    {
        $data = $meetingsServ->getAllMeetings('templates');

        $user = $this->getUser();
        if (!$user) {
            $username = 'You are not logged in.';
            //throw $this->createAccessDeniedException('You are not logged in.');
        }
        else{
            $username = $user->getUsername();
        }

        return $this->render('templs/index.html.twig', [
            'meetings' => $data,
            'username' => $username
        ]);
    }
    #[Route('/templs/meeting_{id}', name: 'templs_meeting_details')]
    public function meetingDetails(int $id, ParticipantServ $participantServ): Response
    {
        $data = $participantServ->getParticipantsFromMeeting($id);
        return $this->render('main_page/meeting_details.html.twig', [
            'meeting_id' => $id,
            'participants' => $data,
        ]);
    }
}
