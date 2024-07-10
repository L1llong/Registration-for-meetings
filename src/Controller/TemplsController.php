<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class TemplsController extends AbstractController
{
    #[Route('/templs', name: 'app_templs')]
    public function index(): Response
    {
        return $this->render('templs/index.html.twig', [
            'controller_name' => 'TemplsController',
        ]);
    }
}
