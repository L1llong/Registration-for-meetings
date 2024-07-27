<?php

namespace App\Controller;

use App\Entity\Meeting;
use App\Entity\MeetingWorkGroup;
use App\Entity\Participant;
use App\Entity\Person;
use App\Entity\Status;
use App\Entity\WorkGroup;
use App\Repository\MeetingRepository;
use App\Repository\MeetingWorkGroupRepository;

use App\Repository\PersonRepository;
use App\Service\MeetingsServ;
use App\Service\ParticipantServ;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\JsonResponse;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Serializer\SerializerInterface;
use Symfony\Component\Serializer\Normalizer\AbstractNormalizer;

use Symfony\Component\Security\Csrf\CsrfToken;
use Symfony\Component\Security\Csrf\CsrfTokenManagerInterface;

class CreateNewMeetingController extends AbstractController
{
    private $csrfTokenManager;

    public function __construct(CsrfTokenManagerInterface $csrfTokenManager)
    {
        $this->csrfTokenManager = $csrfTokenManager;
    }

    #[Route('/new_meeting', name: 'create_new_meeting_form', methods: ['GET'])]
    public function GetForm(MeetingRepository $meetingRepository, SerializerInterface $serializer, MeetingsServ $meetingsServ): Response
    {
        $user = $this->getUser();
        if (!$user) {
            $username = false;
            $isAdmin = false;
        }
        else{
            $isAdmin = in_array("ROLE_ADMIN", $user->getRoles());
            $username = $user->getUsername();
        }
        $templs = $meetingsServ->getAllMeetings('templates');
        //return $this->json($templs);

        $csrfToken = $this->container->get('security.csrf.token_manager')->getToken('create_new_meeting_form')->getValue();

        return $this->render('create_new_meeting/index.html.twig', [
            'controller_name' => 'CreateNewMeetingController',
            'templs' => $templs,
            'username' => $username,
            'isAdmin' => $isAdmin,
            'csrf_token' => $csrfToken,
        ]);
    }
    #[Route('/new_meeting/get_templ_{id}', name: 'get_templ_id', methods: ['GET'])]
    public function Temple(int $id, MeetingRepository $meetingRepository, SerializerInterface $serializer, MeetingsServ $meetingsServ, ParticipantServ $participantServ): Response
    {
        $participants = $participantServ->getParticipantsFromMeeting($id);
        return $this->json($participants, 200);
    }
    #[Route('/new_meeting', name: 'app_create_new_meeting', methods: ['POST'])]
    public function CreateMeeting(Request $request, EntityManagerInterface $entityManager, SerializerInterface $serializer, PersonRepository $personRepository): JsonResponse
    {

//        $data = [
//            'name' => '.....',
//            'place' => '.....',
//            'date => '....',
//            'time' => '......',
//        ];

        $data = json_decode($request->getContent(), true);

        //$csrfToken = $data['csrf_token'];

//        if (!isset($data['csrf_token']))
//        {
//            return new JsonResponse(['error' => 'Нет доступа...'], 403);
//        }
//        elseif (!$this->csrfTokenManager->isTokenValid(new CsrfToken('create_new_meeting_form', $data['csrf_token']))) {
//            return new JsonResponse(['error' => 'Нет доступа...'], 403);
//        }

        $active_type = $request->query->get('type');

        switch ($active_type)
        {
            case 'templ':
                $status_id = 5;
                break;
            default:
                $status_id = 2;
                break;
        }


        $meeting = new Meeting();
        $meeting->setName($data['name']);
        $meeting->setPlace($data['place']);
        $status = $entityManager->getRepository(Status::class)->find($status_id);
        $meeting->setStatus($status);
        if ($data['date'] != null or $data['time'] != null)
        {
            $dateTime = new \DateTime($data['date'] . ' ' . $data['time']);
            $meeting->setDatetime($dateTime);
        }
        $entityManager->persist($meeting);
        $entityManager->flush();

        $persons = $personRepository->getAllPersons();

        $workGroups = $entityManager->getRepository(WorkGroup::class)->findAll();

        $responseData = [
            'meeting' => $meeting,
            'workGroups' => $workGroups,
            'persons' => $persons
        ];
        $json = $serializer->serialize($responseData, 'json', [
            AbstractNormalizer::IGNORED_ATTRIBUTES => ['workGroup', 'meetingWorkGroups', 'participants', 'assistances', 'replacements']
        ]);
        return new JsonResponse($json, 201, [], true);
    }

    #[Route('/new_meeting/get_variations_work_group_{id}', name: 'get_variations_work_group', methods: ['GET'])]
    public function GetVariationsWorkGroup(int $id, MeetingWorkGroupRepository $meetingWorkGroupRepository, ParticipantServ $participantServ): JsonResponse
    {
        $meetingsWithGroup = $meetingWorkGroupRepository->getMeetingsWithGroup($id);

        $responseData = [];

        foreach ($meetingsWithGroup as $meetingWithGroup){
            $meeting = $meetingWithGroup->getMeeting();
            $participants = [];
            foreach ($participantServ->getParticipantsFromMeeting($meeting->getId()) as $workGroup){
                if ($workGroup['group_id'] == $id){
                    foreach ($workGroup['participants'] as $participant)
                    {
                        $participants[] = $participant;
                    }
//                    $participants[] = [
//                        'id' => $participant->getId(),
//                        'name' => $participant->getPerson()->getName(),
//                        'post' => $participant->getPerson()->getPost(),
//                        'person_id' => $participant->getPerson()->getId(),
//                        'work_group_id' => $participant->getWorkGroup()->getId(),
//                        'meeting_id' => $participant->getMeeting()->getId(),
//                        'position_in_group' => $participant->getPosition(),
//                    ];
                }

            }
            $responseData[] = [
                'meeting_id' => $meeting->getId(),
                'date' => $meeting->getDatetime()->format('d-m-y'),
                'time' => $meeting->getDatetime()->format('H:i'),
                'participants' => $participants,
            ];
        }
        return $this->json($responseData, 200);
    }

    #[Route('/new_meeting/add_work_groups', name: 'add_work_groups', methods: ['POST'])]
    public function NewWorkGroup(MeetingWorkGroupRepository $meetingWorkGroupRepository, Request $request, EntityManagerInterface $entityManager, SerializerInterface $serializer, MeetingsServ $meetingsServ): JsonResponse
    {
        $data = json_decode($request->getContent(), true);
        $meetingsServ->updateMeeting($data);
        return new JsonResponse(['message' => 'Operation completed successfully'], 201);
    }
}
