<?php

namespace App\Controller;

use App\Entity\Person;
use App\Entity\Participant;
use App\Repository\MeetingRepository;
use App\Repository\ParticipantRepository;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class MainPageController extends AbstractController
{
    #[Route('/main_page', name: 'app_all_meetings')]
    public function index(MeetingRepository $meetingRepository, Request $request): Response
    {
        $active_tab = $request->query->get('tab');
        switch ($active_tab){
            case "drafts":
                $meetings = $meetingRepository->getDraftMeeting();
                break;
            case "basket":
                $meetings = $meetingRepository->getBasketMeeting();
                break;
            case "completed":
                $meetings = $meetingRepository->getCompletedMeeting();
                break;
            default:
                $meetings = $meetingRepository->getPlannedWeekMeeting();
                $active_tab = "planned";
                break;
        }
        $data = [];
        foreach ($meetings as $meeting) {
            $data[] = [
                'id' => $meeting->getId(),
                'name' => $meeting->getName(),
                'date' => $meeting->getDatetime()->format('Y-m-d H:i:s'),
                'place' => $meeting->getPlace(),
                'status' => $meeting->getStatus()->getName(),
            ];
        }
//        return $this->render('main_page/index.html.twig', [
//            'controller_name' => 'MainPageController',
//        ]);
        return $this->render('main_page/index.html.twig', [
            'meetings' => $data,
            'tab' => $active_tab,
        ]);
    }
    #[Route('/main_page/meeting_{id}', name: 'meeting_details.html.twig')]
    public function meetingDetails(int $id, ParticipantRepository $participantRepository): Response
    {
        $participants = $participantRepository->getParticipantFromMeeting($id);
        $data = [];
        foreach ($participants as $participant) {
            $data[] = [
                'id' => $participant->getId(),
                'name' => $participant->getPerson()->getName(),
                'post' => $participant->getPerson()->getPost(),
                'workGroup' => $participant->getWorkGroup()->getName(),
            ];
        }
        return $this->render('main_page/meeting_details.html.twig', [
            'meeting_id' => $id,
            'participants' => $data,
        ]);
    }
}
