<?php

declare(strict_types=1);

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class HelloController extends AbstractController
{
    #[Route('/test/{name}', name: 'test', defaults: ['name' => null], methods: ['GET', 'HEAD'])]
    public function hello($name): Response
    {
        $persons = ["Иванов", "Петров", "Сидоров"];
        return $this->render('pages/mainPage.html.twig', [
            'title' => 'MainPage',
            'titlePage' => 'Main',
            'persons' => $persons,
        ]);
//        return $this->json([
//            'message' => $name,
//            'path' => 'src/Controller/HelloController.php',
//        ]);
    }
    #[Route('/LogIn')]
    public function registration(): Response
    {
        return $this->render('pages/registration.html.twig');
    }

}
