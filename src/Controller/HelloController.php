<?php

declare(strict_types=1);

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class HelloController extends AbstractController
{
    #[Route('/test')]
    public function hello(): Response
    {
        $number = random_int(0, 100);

        return $this->render('pages/mainPage.html.twig', ['number' => $number]);
    }
}
