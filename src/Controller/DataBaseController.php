<?php

namespace App\Controller;

use App\Repository\AssistanceRepository;
use App\Repository\MeetingRepository;
use App\Repository\MeetingWorkGroupRepository;
use App\Repository\ParticipantRepository;
use App\Repository\PersonRepository;
use App\Repository\ReplacementRepository;
use App\Repository\StatusRepository;
use App\Repository\UserRepository;
use App\Repository\WorkGroupRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\HttpFoundation\Session\SessionInterface;


class DataBaseController extends AbstractController
{
    #[Route('/database/{base}', name: 'app_data_base')]
    public function DataBase(SessionInterface $session, $base,AssistanceRepository $assistanceRepository, MeetingRepository $meetingRepository, MeetingWorkGroupRepository $meetingWorkGroupRepository, ParticipantRepository $participantRepository, PersonRepository $personRepository, ReplacementRepository $replacementRepository, StatusRepository $statusRepository, UserRepository $userRepository, WorkGroupRepository $workGroupRepository, \Symfony\Component\HttpFoundation\Request $request): Response
    {
        $user = $this->getUser();
        if (!$user) {
            $username = 'You are not logged in.';
            //throw $this->createAccessDeniedException('You are not logged in.');
        }
        else{
            $username = $user->getUsername();
        }

        $dataBase = [];
        switch ($base) {
            case 'assistance':{
                $tempBase = $assistanceRepository->findAll();
                foreach ($tempBase as $dat) {
                    $dataBase[] = [
                        'id' => $dat->getId(),
                        'assistant_id' => $dat->getAssistant()->getId(),
                        'boss_id' => $dat->getBoss()->getId()
                    ];
                }
                break;
            }
            case 'meeting':{
                $tempBase = $meetingRepository->findAll();
                foreach ($tempBase as $dat) {
                    $dataBase[] = [
                        'id' => $dat->getId(),
                        'name' => $dat->getName(),
                        'datetime' => $dat->getDatetime()? $dat->getDatetime()->format('Y-m-d H:i:s') : null,
                        'place' => $dat->getPlace(),
                        'status_id' => $dat->getStatus()->getId()
                    ];
                }
                break;
            }
            case 'meetingworkgroup':{
                $tempBase = $meetingWorkGroupRepository->findAll();
                foreach ($tempBase as $dat) {
                    $dataBase[] = [
                        'id' => $dat->getId(),
                        'meeting_id' => $dat->getMeeting()->getId(),
                        'workgroup_id' => $dat->getWorkGroup()->getId(),
                        'position' => $dat->getPosition(),
                    ];
                }
                break;
            }
            case 'participant':{
                $tempBase = $participantRepository->findAll();
                foreach ($tempBase as $dat) {
                    $dataBase[] = [
                        'id' => $dat->getId(),
                        'person_id' => $dat->getPerson()->getId(),
                        'workgroup_id' => $dat->getWorkGroup()->getId(),
                        'meeting_id' => $dat->getMeeting()->getId(),
                        'position' => $dat->getPosition(),
                        'is_present' => $dat->IsPresent(),
                        'is_replaced' => $dat->IsReplaced(),
                        'reason' => $dat->getReason(),
                        'city' => $dat->getCity(),
                        'date' => $dat->getDate() ? $dat->getDate()->format('Y-m-d') : null,
                        'comment' => $dat->getComment(),
                    ];
                }
                break;
            }
            case 'replacement':{
                $tempBase = $replacementRepository->findAll();
                foreach ($tempBase as $dat) {
                    $dataBase[] = [
                        'id' => $dat->getId(),
                        'participant_id' => $dat->getParticipant()->getId(),
                        'assistant_id' => $dat->getAssistant()->getId(),
                    ];
                }
                break;
            }
            case 'status':{
                $tempBase = $statusRepository->findAll();
                foreach ($tempBase as $dat) {
                    $dataBase[] = [
                        'id' => $dat->getId(),
                        'name' => $dat->getName(),
                    ];
                }
                break;
            }
            case 'user':{
                $tempBase = $userRepository->findAll();
                foreach ($tempBase as $dat) {
                    $dataBase[] = [
                        'id' => $dat->getId(),
                        'login' => $dat->getLogin(),
                        'password' => $dat->getPassword(),
                        'username' => $dat->getUsername(),
                    ];
                }
                break;
            }
            case 'workgroup':{
                $tempBase = $workGroupRepository->findAll();
                foreach ($tempBase as $dat) {
                    $dataBase[] = [
                        'id' => $dat->getId(),
                        'name' => $dat->getName(),
                    ];
                }
                break;
            }
            case 'person':{
                $tempBase = $personRepository->findAll();
                foreach ($tempBase as $dat) {
                    $dataBase[] = [
                        'id' => $dat->getId(),
                        'name' => $dat->getName(),
                        'post' => $dat->getPost(),
                    ];
                }
                break;
            }

        }
        if($base == 'user'){
            return $this->render('data_base/'.$base.'.html.twig',
                ['data' => $dataBase,
                    'username' => $username]);
        }

        return $this->render('data_base/'.$base.'.html.twig',
            ['data' => $dataBase]);
//        return $this->json($base);
    }

}
