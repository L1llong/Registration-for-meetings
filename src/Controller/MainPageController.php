<?php

namespace App\Controller;

use App\Repository\MeetingRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class MainPageController extends AbstractController
{
    #[Route('/all_meetings', name: 'app_all_meetings')]
    public function index(MeetingRepository $meetingRepository): Response
    {
        $meetings = $meetingRepository->getPlannedWeekWeeting();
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
//        return $this->render('all_meetings/index.html.twig', [
//            'controller_name' => 'MainPageController',
//        ]);
        return $this->render('all_meetings/index.html.twig', [
            'meetings' => $data,
        ]);
    }
}
