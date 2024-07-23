<?php

namespace App\Controller;


use App\Entity\Meeting;
use App\Entity\Status;
use App\Service\MeetingsServ;
use App\Service\ParticipantServ;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\JsonResponse;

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

    #[Route('/complete/{id}', name: 'complete_meeting', methods: ['POST'])]
    public function completeMeeting(int $id, MeetingsServ $meetingsServ, EntityManagerInterface $entityManager): Response
    {
        $meeting = $entityManager->getRepository(Meeting::class)->find($id);
        $status = $entityManager->getRepository(Status::class)->find(4);
        $meeting->setStatus($status);
        $entityManager->persist($meeting);
        $entityManager->flush();
        return new JsonResponse(['message' => 'Operation completed successfully'], 201);
    }
}
