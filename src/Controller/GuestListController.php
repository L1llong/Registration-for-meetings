<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Repository\PersonRepository;

class GuestListController extends AbstractController
{
    #[Route('/guestlist', name: 'app_guest_list')]
    public function index(PersonRepository $personRepository): Response
    {
        $guests = $personRepository->findAll();
        $data = [];
        foreach ($guests as $guest) {
            $data[] = [
                'id' => $guest->getId(),
                'name' => $guest->getName(),
                'post' => $guest->getPost(),
            ];
        }
        usort($data, function($a, $b) {
            return strcmp($a['name'], $b['name']);
        });

        return $this->render('guest_list/index.html.twig', [
            'guest_list' => $data,
        ]);

    }
}
