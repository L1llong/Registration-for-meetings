<?php

namespace App\Controller;


use App\Service\MeetingsServ;
use App\Service\ParticipantServ;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class MainPageController extends AbstractController
{
    #[Route('/main_page', name: 'app_all_meetings')]
    public function index(MeetingsServ $meetingsServ, Request $request): Response
    {
        $user = $this->getUser();
        if (!$user) {
            $username = 'You are not logged in.';
            //throw $this->createAccessDeniedException('You are not logged in.');
        }
        else{
            $username = $user->getUsername();
        }

        $active_tab = $request->query->get('tab');
        if ($active_tab !== null) {
            $data = $meetingsServ->getAllMeetings($active_tab);
        } else {
            $data = $meetingsServ->getAllMeetings('planned');
        }
        return $this->render('main_page/index.html.twig', [
            'meetings' => $data,
            'tab' => $active_tab,
            'username' => $username
        ]);
    }
    #[Route('/main_page/meeting_{id}', name: 'meeting_details')]
    public function meetingDetails(int $id, ParticipantServ $participantServ): Response
    {
        $data = $participantServ->getParticipantsFromMeeting($id);
/*        $participants = $participantRepository->getParticipantFromMeeting($id);
        $data = [];
        foreach ($participants as $participant) {
            $data[] = [
                'id' => $participant->getId(),
                'name' => $participant->getPerson()->getName(),
                'post' => $participant->getPerson()->getPost(),
                'workGroup' => $participant->getWorkGroup()->getName(),
            ];
        }*/
        return $this->render('main_page/meeting_details.html.twig', [
            'meeting_id' => $id,
            'participants' => $data,
        ]);
    }
}
