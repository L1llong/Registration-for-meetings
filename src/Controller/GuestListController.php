<?php

namespace App\Controller;

use App\Repository\AssistanceRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

use Doctrine\ORM\EntityManagerInterface;

use App\Repository\PersonRepository;
use App\Entity\Person;
use App\Entity\Assistance;
use App\Service\AssistanceServ;
use App\Service\PersonServ;

class GuestListController extends AbstractController
{
    #[Route('/guestlist', name: 'app_guest_list')]
    public function index(PersonServ $personServ): Response
    {
        $data = $personServ->getAllPerson();

        $user = $this->getUser();
        if (!$user) {
            $username = false;
            $isAdmin = false;
        }
        else{
            $isAdmin = in_array("ROLE_ADMIN", $user->getRoles());
            $username = $user->getUsername();
        }
        return $this->render('guest_list/index.html.twig', [
            'guest_list' => $data,
            'username' => $username,
            'isAdmin' => $isAdmin
        ]);
    }

    #[Route('/guestlist/newguest', name: 'new_guest', methods: ['POST', 'GET'])]
    public function newguest(Request $request, EntityManagerInterface $entityManager, PersonRepository $personRepository, PersonServ $personServ): Response
    {
        if($request->isMethod('GET')){
            $data = $personServ->getAllPerson();
            return new JsonResponse($data);
        }
        elseif($request->isMethod('POST')) {
            $data = json_decode($request->getContent(), true);

//        $data = [
//            'fullname' => 'Голубова Игорина Дмитриевна',
//            'post' => 'ВКАНПГ',
//            'assistance' => [
//                [
//                  'id'=> 0,
//                  'fullname' => 'Минато',
//                  'post' => 'Хокаге'
//                ],
//                [
//                  'id'=> 17,
//                ]
//            ],
//            ];
            $existPerson = $personRepository->getRowsByColumn('name', $data['fullname']);
            if ($existPerson) {
                if ($existPerson[0]->isDeleted()){
                    $existPerson[0]->setDeleted(false);
                    $entityManager->flush();

                    return new JsonResponse([
                        'status' => 'success',
                        'message' => 'Восстановлен'
                    ], 201);
                }
                return new JsonResponse([
                    'status' => 'error',
                    'message' => 'This person already exist',
                ], 200);
            }
            $boss = new Person();
            $boss->setName($data['fullname']);
            $boss->setPost($data['post']);
            $boss->setDeleted(false);

            $entityManager->persist($boss);
            $entityManager->flush();

            foreach ($data['assistance'] as $assistant) {
                if ($assistant['id'] == 0){
                    $ass = new Person();
                    $ass->setName($assistant['fullname']);
                    $ass->setPost($assistant['post']);
                    $ass->setDeleted(false);

                    $entityManager->persist($ass);
                    $entityManager->flush();
                }
                else{
                    $ass = $personRepository->find($assistant['id']);
                }
                $relation = new Assistance();
                $relation->setBoss($boss);
                $relation->setAssistant($ass);

                $entityManager->persist($relation);
                $entityManager->flush();
            }

            return new JsonResponse([
                'status' => 'success',
                'message' => 'Data received successfully'
            ], 201);
        }

        return new JsonResponse([
            'status' => 'error',
            'message' => 'Wrong method'
        ], 200);
    }



    #[Route('/guestlist/edit_{id}', name: 'edit_guest', methods: ['GET', 'POST'])]
    public function editguest(Request $request, EntityManagerInterface $entityManager, int $id, PersonRepository $personRepository, AssistanceServ $assistanceServ, PersonServ $personServ): Response
    {
        if ($request->isMethod('POST')) {
            $data = json_decode($request->getContent(), true);

//            $data = [
//                'id' => 24,
//                'fullname' => 'Цунаде',
//                'post' => '5 хокаге',
//                'assistance' => [
//                    [
//                        'id' => 17,
//                        'fullname' => 'Валерьев Федор Петрович',
//                        'post' => '	Помощник министров 1',
//                        'isdeleted' => true
//                    ],
//                    [
//                        'id' => 25,
//                        'fullname' => 'Минато',
//                        'post' => '4 хокаге',
//                        'isdeleted' => false
//                    ],
//                    [
//                        'id' => 0,
//                        'fullname' => 'Хирузен',
//                        'post' => '3 хокаге',
//                        'isdeleted' => false
//                    ]
//                ],
//            ];

            $boss = $personRepository->find($data['id']);

            $boss->setName($data['fullname']);
            $boss->setPost($data['post']);
            //$boss->setDeleted(false);
            //$entityManager->flush();


            foreach ($data['assistance'] as $assistant) {
                $ass = $personRepository->find($assistant['id']);
                if (!$assistant['isdeleted']) {
                    if (!$ass) {
                        $ass = new Person();

                        $ass->setName($assistant['fullname']);
                        $ass->setPost($assistant['post']);
                        $ass->setDeleted(false);

                        $entityManager->persist($ass);
                        $entityManager->flush();

                        $relation = new Assistance();
                        $relation->setBoss($boss);
                        $relation->setAssistant($ass);

                        $entityManager->persist($relation);
                        $entityManager->flush();
                    } else {
                        $ass->setName($assistant['fullname']);
                        $ass->setPost($assistant['post']);
                        //$ass->setDeleted(false);

                        $entityManager->flush();
                    }
                } else {
                    $relationId = $assistanceServ->getRelationId($boss, $ass);
                    $relation = $entityManager->getRepository(Assistance::class)->find($relationId);
                    $entityManager->remove($relation);
                    $entityManager->flush();
                }
            }
            $entityManager->flush();

            return new JsonResponse([
                'status' => 'success',
                'message' => 'Data received successfully',
            ], 201);
        }

        elseif ($request->isMethod('GET')){
            $responce = $personServ->getPersonInfo($id);

            return new JsonResponse($responce, 200);
        }

        return new JsonResponse([
            'status' => 'error',
            'message' => 'Wrong method',
        ], 200);
    }


    #[Route('/guestlist/delete/{id}', name: 'delete_guest', methods: ['POST'])]
    public function deletePerson(Request $request, PersonRepository $personRepository, int $id, EntityManagerInterface $entityManager, AssistanceRepository $assistanceRepository): Response
    {
        $person = $personRepository->find($id);
        if (!$person) {
            return new JsonResponse([
                'status' => 'error',
                'message' => 'Person not found',
            ], 404);
        }
        $person->setDeleted(true);

        $relations = $assistanceRepository->getRowsByColumn('boss', $person->getId());
        if (!empty($relations)) {
            foreach ($relations as $relation) {
                $entityManager->remove($relation);
            }
        }

        $relations = $assistanceRepository->getRowsByColumn('assistant', $person->getId());
        if (!empty($relations)) {
            foreach ($relations as $relation) {
                $entityManager->remove($relation);
            }
        }

        $entityManager->flush();

        return new JsonResponse([
            'status' => 'success',
            'message' => 'Data received successfully',
        ], 201);
    }
}
