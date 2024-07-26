<?php

namespace App\Controller;


use App\Service\UserServ;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Attribute\Route;
use App\Repository\UserRepository;

class AdminProfileController extends AbstractController
{
    #[Route('/admin/profile', name: 'app_admin_profile')]
    public function index(UserServ $userServ): Response
    {
        $data = $userServ->getUsersInfo();

        $user = $this->getUser();
        if (!$user) {
            $username = false;
            $isAdmin = false;
        }
        else{
            $username = $user->getUsername();
            $isAdmin = in_array("ROLE_ADMIN", $user->getRoles());
        }

//        return new JsonResponse([
//            'username' => $username,
//            'isAdmin' => $isAdmin
//        ], 201);

        return $this->render('admin_profile/index.html.twig', [
            'users' => $data,
            'username' => $username,
            'isAdmin' => $isAdmin
        ]);
    }

    #[Route('/admin/edit/{id}', name: 'admin_edit', methods: ['POST'])]
    public function editUser(int $id, Request $request,  EntityManagerInterface $entityManager, UserRepository $userRepository, UserPasswordHasherInterface $userPasswordHasher): Response
    {
        $data = json_decode($request->getContent(), true);
        $user = $userRepository->find($data['id']);

        $user->setLogin($data['login']);
        $user->setUsername($data['username']);
        if ($data['admin']){
            $user->addRole('ROLE_ADMIN');
        }
        $entityManager->flush();

        return new JsonResponse([
            'status' => 'success',
            'message' => 'Data received successfully',
        ], 201);
    }

    #[Route('/admin/edit_password/{id}', name: 'admin_edit_password', methods: ['POST'])]
    public function editPasswordUser(int $id, Request $request,  EntityManagerInterface $entityManager, UserRepository $userRepository, UserPasswordHasherInterface $userPasswordHasher): Response
    {
        $data = json_decode($request->getContent(), true);
        $user = $userRepository->find($data['id']);


        if($userPasswordHasher->isPasswordValid($user, $data['password'])){
            return new JsonResponse([
                'status' => 'error',
                'message' => 'New password must be different from old',
            ], 200);
        }

        $hashedPassword = $userPasswordHasher->hashPassword(
            $user,
            $data['password']
        );
        
        $user->setPassword($hashedPassword);
        $entityManager->flush();

        return new JsonResponse([
            'status' => 'success',
            'message' => 'Data received successfully',
        ], 201);
    }

    #[Route('/admin/delete/{id}', name: 'admin_delete', methods: ['DELETE'])]
    public function deleteUser(Request $request,  EntityManagerInterface $entityManager, UserRepository $userRepository, int $id): Response
    {
        $user = $userRepository->find($id);
        if (!$user) {
            return new JsonResponse([
                'status' => 'error',
                'message' => 'User not found',
            ], 404);
        }
        $entityManager->remove($user);
        $entityManager->flush();

        return new JsonResponse([
            'status' => 'success',
            'message' => 'Data received successfully',
        ], 201);
    }
}
