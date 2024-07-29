<?php

namespace App\Controller;

use App\Entity\Meeting;
use App\Service\MarkServ;
use App\Entity\Assistance;
use App\Entity\Participant;
use App\Entity\Replacement;
use DateTime;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\Tests\Models\Cache\Person;
use phpDocumentor\Reflection\Types\This;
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
use Symfony\Component\HttpFoundation\Request;

class MarkController extends AbstractController
{

    #[Route('/mark/{meeting_id}', name: 'app_mark', methods: ['GET','POST'])]
    public function ParticipantList(MarkServ $markServ,int $meeting_id, \Symfony\Component\HttpFoundation\Request $request, EntityManagerInterface $entityManager, SerializerInterface $serializerInterface):Response
    {
        $participantRepository = $entityManager -> getRepository(Participant::class);
        $personRepository = $entityManager -> getRepository(\App\Entity\Person::class);
        $assistanceRepository = $entityManager -> getRepository(Assistance::class);
        $replacementRepository = $entityManager -> getRepository(Replacement::class);
        $here_id = $request->query->get('here_id');

        if ($request->isMethod('POST')) {
            $data = json_decode($request->getContent(), true);
            $participant_id = $data['participant_id'];
            $participant = $participantRepository->getRowsByColumn('id',$participant_id)[0];

            $participant->setPresent(false);
            $participant->setReplaced(false);
            $participant->setReason('');
            $participant->setCity('');
            $participant->setDate(null);
            $participant->setComment('');
            $participant->setReason($data['reason']);

            foreach ($participant->getReplacements() as $repl){
                $replacementRepository->delete($repl);
            }

            if ($data['reason'] == 'Отпуск') {
                $dateString = $data['date']; // Предположим, что $data['date'] содержит строку даты в формате 'd-m-Y'
                $date = \DateTime::createFromFormat('d\/m\/Y', $dateString);
                //$date = new \DateTime($data['date']);
                $participant->setDate($date);
                $participant->setComment($data['comment']);

                foreach ($data['assistant'] as $assistant_id) {
                    $markServ->AddNewReplacement($participant_id, $assistant_id, $entityManager);
                    $participant->setReplaced(true);
                }
            }
            elseif($data['reason']  == 'Командировка') {
                $participant->setCity($data['city']);
                $participant->setComment($data['comment']);

                foreach ($data['assistant'] as $assistant_id) {
                    $markServ->AddNewReplacement($participant_id, $assistant_id, $entityManager);
                    $participant->setReplaced(true);
                }
            }
            elseif($data['reason'] == 'Болен') {
                $participant->setComment($data['comment']);

                foreach ($data['assistant'] as $assistant_id) {
                    $markServ->AddNewReplacement($participant_id, $assistant_id, $entityManager);
                    $participant->setReplaced(true);
                }
            }
            elseif ($data['reason'] == 'Другое') {
                $participant->setComment($data['anotherReason']."<w:br/>".$data['comment']);
                foreach ($data['assistant'] as $assistant_id) {
                    $markServ->AddNewReplacement($participant_id, $assistant_id, $entityManager);
                    $participant->setReplaced(true);
                }
            }
            elseif ($data['isPresent']) {
                $participant->setPresent(true);
            }

            $entityManager->persist($participant);
            $entityManager->flush();
            return new JsonResponse(['message' => 'Operation completed successfully'], 200);
        }

        $data = $markServ -> getParticipantList($here_id, $meeting_id, $entityManager);
        usort($data, function ($a, $b) {
            return $a['position'] <=> $b['position'];
        });//Сортировка по position - месту в группе

        $user = $this->getUser();
        if (!$user) {
            $username = false;
            $isAdmin = false;
        } else {
            $isAdmin = in_array("ROLE_ADMIN", $user->getRoles());
            $username = $user->getUsername();
        }

        $meeting = $entityManager->getRepository(Meeting::class)->find($meeting_id);
        $basicInfo = [
            'id' => $meeting_id,
            'name' => $meeting->getName(),
            'date' => $meeting->getDatetime()->format('d-m-Y'),
            'time' => $meeting->getDatetime()->format('H:i'),
            'place' => $meeting->getPlace()
        ];

        return $this->render('mark/ParticipantList.html.twig', [
            'data' => $data,
            'basicInfo' => $basicInfo,
            'username' => $username,
            'isAdmin' => $isAdmin
        ]);

    }

}
