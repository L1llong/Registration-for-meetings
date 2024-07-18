<?php

namespace App\Controller;

use phpDocumentor\Reflection\Types\This;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Security\Http\Authentication\AuthenticationUtils;
use Symfony\Bundle\SecurityBundle\Security;

class LoginController extends AbstractController
{
    #[Route('/login', name: 'app_login_form', methods: 'GET')]
    public function index(Request $request, AuthenticationUtils $authUtils)
    {
//        $error = $authUtils->getLastAuthenticationError();
//        $lastUsername = $authUtils->getLastUsername();
//        if($error) {
//            $status = $error->getMessage();
//        }
//        else{
//            $status = 'success';
//        }
//        return $this->render('login/index.html.twig', [
//            'last_username' => $lastUsername,
//            'status' => $status,
//        ]);
        return $this->render('login/index.html.twig');
    }
    #[Route('/login', name: 'app_login', methods: 'POST')]
    public function login(Request $request, AuthenticationUtils $authUtils)
    {
        $error = $authUtils->getLastAuthenticationError();
        $lastUsername = $authUtils->getLastUsername();

        if($error) {
            //$status = $error->getMessage();
            return new JsonResponse([
                'last_username' => $lastUsername,
                'status' => $error->getMessage(),
            ], 200);
        }
        else{
            //$status = 'success';
            return new JsonResponse([
                'last_username' => $lastUsername,
                'status' => 'success',
            ], 201);
        }
    }

    #[Route(path: '/logout', name: 'app_logout')]
    public function logout(Security $security): Response
    {
        $response = $security->logout(false);
        return $this->redirectToRoute('app_login');
    }
}
