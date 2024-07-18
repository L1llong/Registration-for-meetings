<?php

namespace App\Controller;

use AllowDynamicProperties;
use App\Entity\Participant;
use App\Entity\Replacement;
use App\Repository\AssistanceRepository;
use App\Repository\ParticipantRepository;
use App\Repository\PersonRepository;
use Doctrine\ORM\EntityManager;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\Tests\Models\Cache\Person;
use http\Client\Request;
use phpDocumentor\Reflection\Types\This;
use phpDocumentor\Reflection\Types\True_;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Doctrine\Persistence\ManagerRegistry as PersistenceManagerRegistry;
use Symfony\Component\Serializer\SerializerInterface;
use SymfonyBundleFrameworkBundleControllerAbstractController;
use SymfonyComponentHttpFoundationResponse;
use SymfonyComponentRoutingAnnotationRoute;
use DoctrineORMEntityManagerInterface;
use AppEntityPerson;
use Symfony\Component\Form\Extension\HttpFoundation\HttpFoundationExtension;
use Symfony\Component\Form\Forms;
use App\Entity\Category;
use App\Entity\Limit;
use App\Entity\MoneyOperation;
use App\Repository\UserRepository;
use App\Service\CategoryService;
use App\Service\MoneyOperationService;
use DateTime;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\NumberType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormInterface;
use App\Service\LimitService;




class MarkController extends AbstractController
{
    private function giveMeAssistans($person_id,$assistanceRepository,$personRepository){
        $assists = $assistanceRepository->getRowsByColumn('boss',$person_id);
        $data = [];
        foreach ($assists as $assist){
            $data[] = [
                $assist->getAssistant()->getName() => $assist->getAssistant()
            ];
        }

        return $data;
    }
//    private function createNotHereForm($assists) : FormInterface {
//
//        return $this->createFormBuilder()
//            ->add('reason', ChoiceType::class, [
//                'choices' => ['Отпуск' => 'Отпуск', 'Командировка' => 'Командировка', 'Болен' => 'Болен', 'Другое' => 'Другое'],
//                'required' => false
//            ])
//            ->add('date', DateType::class, [
//                'widget' => 'single_text',
//                'required' => false
//            ])
//            ->add('cityChoice',ChoiceType::class, [
//                'choices' => ['Москва' => 'Москва','Санкт-Петербург' => 'Санкт-Петербург','Альметьевск' => 'Альметьевск','Другое' => 'Другое'],
//                'required' => false
//            ])
//            ->add('cityText',TextType::class, [
//                'required' => false
//            ])
//            ->add('anotherReason',ChoiceType::class, [
//                'choices' => ['Согласовано' => 'Согласовано','Согласовано с руководством' => 'Согласовано с руководством', 'Нет варианта' => 'Нет варианта'],
//                'required' => false
//            ])
//            ->add('assistant', ChoiceType::class, [
//                'choices' => $assists,
//                'required' => false
//            ])
//            ->add('comment',TextType::class,[
//                'required' => false
//            ])
//            ->getForm();
//    }
    #[Route('/mark/{meeting_id}', name: 'app_mark', methods: ['GET','POST'])]
    public function ParticipantList(int $meeting_id, ParticipantRepository $participantRepository, PersonRepository $personRepository,\Symfony\Component\HttpFoundation\Request $request):Response
    {

        $here_id = $request->query->get('here_id');
        if($request->isMethod('GET')) {
            $participants = $participantRepository->getRowsByColumn('meeting', $meeting_id);
            $data = [];
            if ($here_id == null) { //если null - то всех гостей; если 1 - то тех, кто пришёл; если 0 - то тех, кто НЕ пришёл
                foreach ($participants as $part) {
                    $data[] = [
                        'position' => $part->getPosition(),
                        'id' => $part->getId(),
                        'name' => $personRepository->findBy(["id" => $part->getPerson()])[0]->getName(),
                        'isPresent' => $part->isPresent(),
                        'isMarked' => $part->isMarked(),//МЕНЯТЬ
                    ];
                }
            } elseif ($here_id == 1) {
                foreach ($participants as $part) {
                    if ($part->isPresent()) {
                        $data[] = [
                            'position' => $part->getPosition(),
                            'id' => $part->getId(),
                            'name' => $personRepository->findBy(["id" => $part->getPerson()])[0]->getName(),
                            'isPresent' => $part->isPresent(),
                        ];
                    }
                }
            } else {
                foreach ($participants as $part) {
                    if (!$part->isPresent())
                        $data[] = [
                            'position' => $part->getPosition(),
                            'id' => $part->getId(),
                            'name' => $part->getPerson()->getName(),
                            'isPresent' => $part->isPresent(),
                        ];
                }
            }

            usort($data, function ($a, $b) {
                return $a['position'] <=> $b['position'];
            });//Сортировка по position - месту в группе

            return $this->json($data);
        }
        else{
            $data = json_decode($request->getContent(), true);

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
                $participant->setComment($data['comment']);
            }
            elseif ($data['reason'] == 'Другое'){
                if ($data['anotherReason'] == 'Нет варианта')
                    $participant->setComment($data['comment']);
                else
                    $participant->setComment($data['anotherReason'].'\n'.$data['comment']);
            }
            $participant->setPresent(true);}

    }
    #[Route('/mark', name: 'ap_mark', methods: ['GET'])]
    public function EditParticipant(ParticipantRepository $participantRepository, PersonRepository $personRepository, AssistanceRepository $assistanceRepository,\Symfony\Component\HttpFoundation\Request $request, EntityManagerInterface $entityManager, SerializerInterface $serializerInterface):JsonResponse{

        $participant_id = $request->query->get('participant_id');
        $participant = $participantRepository->getRowsByColumn('id',$participant_id)[0];

        $person_id = $participant->getPerson()->getId();

        $assists = $this->giveMeAssistans($person_id, $assistanceRepository, $personRepository);

        $data = json_decode($request->getContent(), true);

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
            $participant->setComment($data['comment']);
        }
        elseif ($data['reason'] == 'Другое'){
            if ($data['anotherReason'] == 'Нет варианта')
                $participant->setComment($data['comment']);
            else
                $participant->setComment($data['anotherReason'].'\n'.$data['comment']);
        }
        $participant->setPresent(true);


        return new JsonResponse();
//        return $this->json(var_dump($participant));

    }

}
