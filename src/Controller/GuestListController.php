<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

use Doctrine\ORM\EntityManagerInterface;

use App\Repository\PersonRepository;
use App\Entity\Person;
use App\Entity\Assistance;
use Symfony\Component\Serializer\Normalizer\AbstractNormalizer;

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
                'fullname' => $guest->getName(),
                'post' => $guest->getPost(),
                'assistance' => [$guest->getAssistances()]
            ];
        }
        usort($data, function ($a, $b) {
            return strcmp($a['name'], $b['name']);
        });

        return $this->render('guest_list/index.html.twig', [
            'guest_list' => $data,
        ]);

    }

    #[Route('/guestlist/newguest', name: 'new_guest', methods: ['POST'])]
    public function newguest(Request $request, EntityManagerInterface $entityManager, PersonRepository $personRepository): Response
    {
        $data = json_decode($request->getContent(), true);

//        $data = [
//            'fullname' => 'Голубев Игорь Дмитриевич',
//            'post' => 'Министр водных ресурсов',
//            'assistance' => [
//                [
//                'fullname' => 'Прохорова Валерия Ивановна',
//                'post' => 'Начальник управления документационного сопровождения'
//                ],
//                [
//                'fullname' => 'Глушкова Василиса Романовна',
//                'post' => ''
//                ]
//            ],
//            ];
        if ($personRepository->getRowsByColumn('name', $data['fullname'])){
            return new JsonResponse([
                'status' => 'error',
                'message' => 'This person already exist',
            ], 200);
        }
        $boss = new Person();
        $boss->setName($data['fullname']);
        $boss->setPost($data['post']);

        $entityManager->persist($boss);
        $entityManager->flush();

        foreach ($data['assistance'] as $assistant) {
            $ass = new Person();
            $ass->setName($assistant['fullname']);
            $ass->setPost($assistant['post']);

            $entityManager->persist($ass);
            $entityManager->flush();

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

//        $json = $serializer->serialize($responseData, 'json', [
//            AbstractNormalizer::IGNORED_ATTRIBUTES => ['person', 'workGroup', 'meeting']
//        ]);
//        return new JsonResponse($json, 201, [], true);
        //return $this->redirectToRoute('/guestlist');
    }
//TODO GET на получение инфы о госте тут же
    #[Route('/guestlist/edit_{id}', name: 'edit_guest')]
    public function editguest(Request $request, EntityManagerInterface $entityManager, int $id, PersonRepository $personRepository): Response
    {
        //$data = json_decode($request->getContent(), true);

        $data = [
            'id' => 18,
            'fullname' => 'Голубев Игорёк` Дмитриевич',
            'post' => 'Министр водных ресурсов',
            'assistance' => [
                [
                'id' => 19,
                'fullname' => 'Прохорова Варя Ивановна',
                'post' => 'Начальница управления документационного сопровождения'
                ],
                [
                'id' => 20,
                'fullname' => 'Глушкова Василиса Романовна',
                'post' => ''
                ]
            ],
        ];

        $boss = $personRepository->find($data['id']);

        $boss->setName($data['fullname']);
        $boss->setPost($data['post']);


        foreach ($data['assistance'] as $assistant) {
            $ass = $personRepository->findBy(['id' => $assistant['id']])[0];
            if (!$ass){
                $ass = new Person();

                $ass->setName($assistant['fullname']);
                $ass->setPost($assistant['post']);

                $entityManager->persist($ass);
                $entityManager->flush();

                $relation = new Assistance();
                $relation->setBoss($boss);
                $relation->setAssistant($ass);

                $entityManager->persist($relation);
                $entityManager->flush();
            }
            else{
                $ass->setName($assistant['fullname']);
                $ass->setPost($assistant['post']);
            }
        }

//        return new JsonResponse([
//            'status' => 'success',
//            'message' => 'Data received successfully'
//        ], 201);

//        $json = $serializer->serialize($responseData, 'json', [
//            AbstractNormalizer::IGNORED_ATTRIBUTES => ['person', 'workGroup', 'meeting']
//        ]);
//        return new JsonResponse($json, 201, [], true);

        //return $this->redirectToRoute('/guestlist');
        return new JsonResponse([
            'status' => 'success',
            'message' => 'Data received successfully',
        ], 201);

    }
}
