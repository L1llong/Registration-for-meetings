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
    private function createNotHereForm($assists) : FormInterface {

        return $this->createFormBuilder()
            ->add('reason', ChoiceType::class, [
                'choices' => ['Отпуск' => 'Отпуск', 'Командировка' => 'Командировка', 'Болен' => 'Болен', 'Другое' => 'Другое'],
                'required' => false
            ])
            ->add('date', DateType::class, [
                'widget' => 'single_text',
                'required' => false
            ])
            ->add('cityChoice',ChoiceType::class, [
                'choices' => ['Москва' => 'Москва','Санкт-Петербург' => 'Санкт-Петербург','Альметьевск' => 'Альметьевск','Другое' => 'Другое'],
                'required' => false
            ])
            ->add('cityText',TextType::class, [
                'required' => false
            ])
            ->add('anotherReason',ChoiceType::class, [
                'choices' => ['Согласовано' => 'Согласовано','Согласовано с руководством' => 'Согласовано с руководством', 'Нет варианта' => 'Нет варианта'],
                'required' => false
            ])
            ->add('assistant', ChoiceType::class, [
                'choices' => $assists,
                'required' => false
            ])
            ->add('comment',TextType::class,[
                'required' => false
            ])
            ->getForm();
    }
    #[Route('/bulat', name: 'app_mark')]
    public function ParticipantList(ParticipantRepository $participantRepository, PersonRepository $personRepository,\Symfony\Component\HttpFoundation\Request $request):Response
    {
        $meeting_id = $request->query->get('meeting_id');
        $here_id = $request->query->get('here_id');
        $participants = $participantRepository->getRowsByColumn('meeting',  $meeting_id);
        $data = [];
        if ($here_id == null){
            foreach ($participants as $part){
                $data[] = [
                    'position' => $part->getPosition(),
                    'id' => $part->getId(),
                    'name' => $personRepository->findBy(["id"=>$part->getPerson()])[0]->getName(),
                    'post' => $personRepository->findBy(["id"=>$part->getPerson()])[0]->getPost(),
                    'isPresent'=>$part->isPresent(),
                ];
            }
        }
        elseif ($here_id == 1){
            foreach ($participants as $part) {
                if ($part->isPresent()) {
                    $data[] = [
                        'position' => $part->getPosition(),
                        'id' => $part->getId(),
                        'name' => $personRepository->findBy(["id"=>$part->getPerson()])[0]->getName(),
                        'post' => $personRepository->findBy(["id"=>$part->getPerson()])[0]->getPost(),
                        'isPresent'=>$part->isPresent(),
                    ];
                }
            }
        }
        else {
            foreach ($participants as $part) {
                if (!$part->isPresent())
                    $data[] = [
                        'position' => $part->getPosition(),
                        'id' => $part->getId(),
                        'name' => $part->getPerson()->getName(),
                        'post' => $part->getPerson()->getPost(),
                        'isPresent'=>$part->isPresent(),
                    ];
            }
        }
        return $this->render('mark/ParticipantList.html.twig',[
            'data' => $data,
        ]);
    }
    #[Route('/mark', name: 'ap_mark')]
    public function EditParticipant(ParticipantRepository $participantRepository, PersonRepository $personRepository, AssistanceRepository $assistanceRepository,\Symfony\Component\HttpFoundation\Request $request, EntityManagerInterface $entityManager):Response{
        $participant_id = $request->query->get('participant_id');
        $participant = $participantRepository->getRowsByColumn('id',$participant_id)[0];

        $person_id = $participant->getPerson()->getId();

        $assists = $this->giveMeAssistans($person_id, $assistanceRepository, $personRepository);


        $markForm = $this->createNotHereForm($assists);
        $markForm->handleRequest($request);

        if($markForm->isSubmitted() and $markForm->isValid()){
            $data = $markForm->getData();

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
        }

        return $this->render('mark/EditParticipant.html.twig',[
            'mark_form' =>$markForm->createView()
            ]);
//        return $this->json(var_dump($participant));

    }

}
