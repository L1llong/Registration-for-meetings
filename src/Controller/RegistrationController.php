<?php

namespace App\Controller;

use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Session\SessionInterface;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Attribute\Route;
use App\Repository\UserRepository;

class RegistrationController extends AbstractController
{
    #[Route('/admin/register', name: 'app_register_form', methods: 'GET')]
    public function login(Request $request): Response
    {
        $user = $this->getUser();
        if (!$user) {
            $username = false;
            $isAdmin = false;
        } else {
            $isAdmin = in_array("ROLE_ADMIN", $user->getRoles());
            $username = $user->getUsername();
        }
        return $this->render('registration/register.html.twig', [
            'username' => $username,
            'isAdmin' => $isAdmin
        ]);
    }

    //#[Route('/admin/register', name: 'app_register')]
    #[Route('/register', name: 'app_register', methods: 'POST')]
    public function register(Request $request, UserPasswordHasherInterface $userPasswordHasher, EntityManagerInterface $entityManager, UserRepository $userRepository, SessionInterface $session): Response
    {
        $data = json_decode($request->getContent(), true);

//        $data = [
//            'login' => 'qwerty',
//            'password' => 'qwerty',
//            'username' => 'QWERTY'
//        ];

        $user = new User();
        if ($userRepository->isExistUserByLogin($data['login'])){
            return new JsonResponse([
                'status' => 'error',
                'message' => 'User with this login already exist'
            ], 400);
        }
        $user->setLogin($data['login']);
        $user->setUsername($data['username']);
        $user->setPassword(
            $userPasswordHasher->hashPassword(
                $user,
                $data['password']
            ));
        if(isset($data['isAdmin']) && $data['isAdmin']) {
            $user->addRole('ROLE_ADMIN');
        }
        $user->addRole('ROLE_USER');
        $entityManager->persist($user);
        $entityManager->flush();

        //$session->set('userId', $user->getId());


        return new JsonResponse([
            'status' => 'success',
            'message' => 'Data received successfully'
        ], 201);
    }
}
