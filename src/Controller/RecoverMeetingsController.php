<?php

namespace App\Controller;

use App\Entity\Meeting;
use App\Entity\Status;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\JsonResponse;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Doctrine\ORM\EntityManagerInterface;

class RecoverMeetingsController extends AbstractController
{
    #[Route('/recover_meetings', name: 'app_recover_meetings', methods: ['POST'])]
    public function index(EntityManagerInterface $entityManager, Request $request): JsonResponse
    {
        $recoverMeetingsId = json_decode($request->getContent(), true);

        foreach ($recoverMeetingsId as $recoverMeetingId) {
            $meeting = $entityManager->getRepository(Meeting::class)->find($recoverMeetingId);
            if (!$meeting) {
                return new JsonResponse(['message' => 'Meeting not found'], 404);
            }
            $status = $entityManager->getRepository(Status::class)->find(2);
            if ($meeting->getStatus()->getId() == 3) {
                $meeting->setStatus($status);
                $entityManager->flush();
            }
        }
        return new JsonResponse(['message' => 'Meetings recovered successfully'], 200);

//        return $this->render('recover_meetings/index.html.twig', [
//            'controller_name' => 'RecoverMeetingsController',
//        ]);
    }
}
