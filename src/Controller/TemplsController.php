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
            $username = false;
            $isAdmin = false;
        }
        else{
            $username = $user->getUsername();
            $isAdmin = in_array("ROLE_ADMIN", $user->getRoles());
        }

        return $this->render('templs/index.html.twig', [
            'meetings' => $data,
            'username' => $username,
            'isAdmin' => $isAdmin,
        ]);
    }
    #[Route('/templs/meeting_{id}', name: 'templs_meeting_details')]
    public function meetingDetails(int $id, ParticipantServ $participantServ): Response
    {
        $user = $this->getUser();
        if (!$user) {
            $username = false;
            $isAdmin = false;
        }
        else{
            $username = $user->getUsername();
            $isAdmin = in_array("ROLE_ADMIN", $user->getRoles());
        }
        $data = $participantServ->getParticipantsFromMeeting($id);
        return $this->render('main_page/meeting_details.html.twig', [
            'meeting_id' => $id,
            'participants' => $data,
            'username' => $username,
            'isAdmin' => $isAdmin
        ]);
    }
}
