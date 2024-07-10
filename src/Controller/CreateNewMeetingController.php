<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class CreateNewMeetingController extends AbstractController
{
    #[Route('/create/new/meeting', name: 'app_create_new_meeting')]
    public function index(): Response
    {
        return $this->render('create_new_meeting/index.html.twig', [
            'controller_name' => 'CreateNewMeetingController',
        ]);
    }
}
