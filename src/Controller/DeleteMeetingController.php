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
use Symfony\Component\Serializer\SerializerInterface;
use Symfony\Component\Serializer\Normalizer\AbstractNormalizer;

class DeleteMeetingController extends AbstractController
{
    #[Route('/delete_meeting_{id}', name: 'app_delete_meeting', methods: ['POST'])]
    public function index($id, EntityManagerInterface $entityManager, Request $request): JsonResponse
    {
        $active_tab = $request->query->get('tab');
        $meeting = $entityManager->getRepository(Meeting::class)->find($id);
        if (!$meeting) {
            return new JsonResponse(['message' => 'Meeting not found'], 404);
        }
        $status = $entityManager->getRepository(Status::class)->find(3);
        if ($meeting->getStatus() == $status)
        {
            foreach ($meeting->getParticipants() as $participant) {
                $entityManager->remove($participant);
            }
            foreach ($meeting->getMeetingWorkGroups() as $meetingWorkGroup) {
                $entityManager->remove($meetingWorkGroup);
            }
            $entityManager->remove($meeting);
        }
        else
        {
            $meeting->setStatus($status);
        }
        $entityManager->flush();
        return new JsonResponse(['message' => 'Meeting deleted successfully'], 200);
    }
}
