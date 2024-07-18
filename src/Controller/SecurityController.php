<?php

namespace App\Controller;

use Symfony\Component\HttpFoundation\Request;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Attribute\CurrentUser;
class SecurityController extends AbstractController
{

    #[Route('/login', name: 'app_login_form', methods: ['GET'])]
    public function GetForm(): Response
    {
        return $this->render('login/index.html.twig');
    }
    #[Route('/login', name: 'app_login', methods: ['POST'])]
    public function login(Request $request, #[CurrentUser] $user = null): JsonResponse
    {
        //$data = json_decode($request->getContent(), true);
        if (!$user) {
            return $this->json([
                'error' => 'Invalid login request: check that the Content-Type header is "application/json".',
            ], 401);
        }

        return new JsonResponse([
            'status' => 'success',
            'message' => 'Data received successfully',
            'username' => $user->getUsername(),
        ], 201);
    }
    #[Route('/logout', name: 'app_logout')]
    public function logout(): void
    {
    }
}
