<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class GuestListController extends AbstractController
{
    #[Route('/guestlist', name: 'app_guest_list')]
    public function index(): Response
    {
        return $this->render('guest_list/index.html.twig', [
            'controller_name' => 'GuestListController',
        ]);
    }
}
