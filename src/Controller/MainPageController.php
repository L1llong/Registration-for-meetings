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
            $username = 'No name';
            //throw $this->createAccessDeniedException('You are not logged in.');
        }
        else{
            $username = $user->getUsername();
        }

        $active_tab = $request->query->get('tab');
        $period = json_decode($request->getContent(), true);
        if ($active_tab !== null) {
            $data = $meetingsServ->getAllMeetings($active_tab, $period);
        } else {
            $data = $meetingsServ->getAllMeetings('planned', $period);
        }
        $counts = $meetingsServ->getCountsMeeting();
        return $this->render('main_page/index.html.twig', [
            'meetings' => $data,
            'tab' => $active_tab,
            'username' => $username,
            'counts' => $counts
        ]);
//        return $this->json([
//            'meetings' => $data,
//            'tab' => $active_tab,
//            'username' => $username,
//            'counts' => $counts
//        ]);
    }
    #[Route('/main_page/meeting_{id}', name: 'meeting_details')]
    public function meetingDetails(int $id, MeetingsServ $meetingsServ): Response
    {
        $data = $meetingsServ->getMeetingInfo($id);
        $user = $this->getUser();
        if (!$user) {
            $username = 'No name';
            //throw $this->createAccessDeniedException('You are not logged in.');
        } else {
            $username = $user->getUsername();
        }
        return $this->render('main_page/meeting_details.html.twig', [
            'data' => $data,
            'username' => $username,
        ]);
    }
}
