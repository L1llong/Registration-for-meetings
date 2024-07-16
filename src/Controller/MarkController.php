<?php

namespace App\Controller;

use App\Service\MarkServ;
use App\Service\MeetingsServ;
use App\Service\ParticipantServ;
use App\Entity\Assistance;
use App\Entity\Participant;
use App\Entity\Replacement;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\Tests\Models\Cache\Person;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Serializer\SerializerInterface;
use SymfonyBundleFrameworkBundleControllerAbstractController;
use SymfonyComponentHttpFoundationResponse;
use SymfonyComponentRoutingAnnotationRoute;
use DoctrineORMEntityManagerInterface;
use AppEntityPerson;
use App\Entity\Category;
use App\Entity\Limit;
use App\Entity\MoneyOperation;
use App\Service\CategoryService;
use App\Service\MoneyOperationService;
use App\Service\LimitService;




class MarkController extends AbstractController
{

    #[Route('/mark/{meeting_id}', name: 'app_mark', methods: ['GET','POST'])]
    public function ParticipantList(MarkServ $markServ,int $meeting_id, \Symfony\Component\HttpFoundation\Request $request, EntityManagerInterface $entityManager, SerializerInterface $serializerInterface):Response
    {
        $participantRepository = $entityManager -> getRepository(Participant::class);
        $personRepository = $entityManager -> getRepository(\App\Entity\Person::class);
        $assistanceRepository = $entityManager -> getRepository(Assistance::class);

        $here_id = $request->query->get('here_id');

        if($request->isMethod('POST')){
            $data = json_decode($request->getContent(), true);
            $participant_id = $data['participant_id'];
            $participant = $participantRepository->getRowsByColumn('id',$participant_id)[0];
            $participant->setReason($data['reason']);

            if ($data['reason'] == 'Отпуск'){
                $participant->setDate($data['date']);
                $participant->setComment($data['comment']);
                $repl = new Replacement();
                $repl -> setParticipant($participant);
                $repl -> setAssistant($data['assistant']);
                $entityManager->persist($repl);
                $entityManager->flush();
                $participant->setReplaced(true);
            }
            elseif($data['reason']  == 'Командировка'){
                if($data['cityChoice'] != 'Другое')
                    $participant->setCity($data['cityChoice']);
                else
                    $participant->setCity($data['cityText']);
                $participant->setComment($data['comment']);
                $repl = new Replacement();
                $repl -> setParticipant($participant);
                $repl -> setAssistant($data['assistant']);
                $entityManager->persist($repl);
                $entityManager->flush();
                $participant->setReplaced(true);
            }
            elseif($data['reason'] == 'Болен'){
                $repl = new Replacement();
                $repl -> setParticipant($participant);
                $repl -> setAssistant($data['assistant']);
                $entityManager->persist($repl);
                $entityManager->flush();
                $participant->setReplaced(true);
                $participant->setComment($data['comment']);}
            elseif ($data['reason'] == 'Другое'){
                if ($data['anotherReason'] == 'Нет варианта')
                    $participant->setComment($data['comment']);
                else
                    $participant->setComment($data['anotherReason'].'\n'.$data['comment']);
            }
            $participant->setPresent($data['isPresent']);
        }
        $data = $markServ -> getParticipantList($here_id, $meeting_id, $entityManager);
        usort($data, function ($a, $b) {
            return $a['position'] <=> $b['position'];
        });//Сортировка по position - месту в группе


        return $this->json($data);

    }
    #[Route('/mark/{meeting_id}/{participant_id}', name: 'ap_mark', methods: ['GET'])]
    public function EditParticipant($meeting_id, $participant_id, \Symfony\Component\HttpFoundation\Request $request, EntityManagerInterface $entityManager, SerializerInterface $serializerInterface):JsonResponse{

        $data = [
            'reason' => ['Болен','Отпуск','Командировка','']
        ];
        




        return $this->json($data);
//        return $this->json(var_dump($participant));

    }

}
