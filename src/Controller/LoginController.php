<?php

namespace App\Controller;

use App\Entity\User;
use phpDocumentor\Reflection\Types\This;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Security\Http\Authentication\AuthenticationUtils;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\HttpFoundation\Session\SessionInterface;

use App\Repository\UserRepository;

class LoginController extends AbstractController
{
//    #[Route('/login', name: 'app_login_form', methods: 'GET')]
//    public function index(Request $request)
//    {
//////        $error = $authUtils->getLastAuthenticationError();
//////        $lastUsername = $authUtils->getLastUsername();
//////        if($error) {
//////            $status = $error->getMessage();
//////        }
//////        else{
//////            $status = 'success';
//////        }
//////        return $this->render('login/index.html.twig', [
//////            'last_username' => $lastUsername,
//////            'status' => $status,
//////        ]);
//        return $this->render('login/index.html.twig');
//    }
//
//
//    #[Route('/login', name: 'app_login')]
//    public function login(AuthenticationUtils $authUtils, Request $request, UserRepository $userRepository, UserPasswordHasherInterface $userPasswordHasher, SessionInterface $session)
//    {
//        $error = $authUtils->getLastAuthenticationError();
//        $lastUsername = $authUtils->getLastUsername();
////        $data = json_decode($request->getContent(), true);
////
//////        $data = [
//////            'login' => 'iopiop',
//////            'password' => 'iopiop',
//////            //'remember_me' => true
//////        ];
////
////        if(!$userRepository->isExistUserByLogin($data['login'])){
////            return new JsonResponse([
////                'status' => 'error',
////                'message' => 'User with this login does not exist'
////            ], 200);
////        }
////
////        $userId = $userRepository->getIdByLogin($data['login']);
////        $user = $userRepository->find($userId);
////
////        //$hashedPassword = $userPasswordHasher->hashPassword($user, $data['password']);
////
////        if(!$userPasswordHasher->isPasswordValid($user, $data['password'])){
////            return new JsonResponse([
////                'status' => 'error',
////                'message' => 'Wrong password'
////            ], 200);
////        }
////
////        $session->set('userId', $userId);
////
////        return new JsonResponse([
////            'status' => 'success',
////            'message' => 'Data received successfully',
////            'username' => $user->getUsername()
////        ], 201);
//
////        if($error) {
////            //$status = $error->getMessage();
////            return new JsonResponse([
////                'last_username' => $lastUsername,
////                'status' => $error->getMessage(),
////            ], 200);
////        }
////        else{
////            //$status = 'success';
////            return new JsonResponse([
////                'last_username' => $lastUsername,
////                'status' => 'success',
////            ], 201);
////        }
//    }
//
//    #[Route(path: '/logout', name: 'app_logout')]
//    public function logout(SessionInterface $session): Response
//    {
//        $session->remove('userId');
//        return new JsonResponse([
//            'status' => 'success',
//            'message' => 'Logged out'
//        ], 201);
//    }
}
