<?php

namespace App\Controller;

use AllowDynamicProperties;
use App\Entity\Participant;
use App\Repository\AssistanceRepository;
use App\Repository\ParticipantRepository;
use App\Repository\PersonRepository;
use Doctrine\ORM\EntityManager;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\Tests\Models\Cache\Person;
use http\Client\Request;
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
//                $personRepository->getRowsByColumn('id',$assist->getAssistant())[0]->getName() => $assist->getAssistant()
                $assist->getAssistant()->getName() => $assist->getAssistant()
            ];
        }
        return $data;
    }



    private function createNotHereForm($assists) : FormInterface {
        return $this->createFormBuilder()
            ->add('reason', ChoiceType::class, [
                'choices' => ['Отпуск' => 'Отпуск','Командировка' => 'Командировка','Болен' => 'Болен','Другое' => 'Другое']
            ])
            ->add('date', DateType::class, [
                'widget' => 'single_text'
            ])
            ->add('cityChoice',ChoiceType::class, [
                'choices' => ['Москва' => 'Москва','Санкт-Петербург' => 'Санкт-Петербург','Альметьевск' => 'Альметьевск']
            ])
            ->add('cityText',TextType::class)
            ->add('anotherReason',ChoiceType::class, [
                'choices' => ['Согласовано' => 'Согласовано','Согласовано с руководством' => 'Согласовано с руководством','Нет варианта' => null]
            ])
            ->add('assistant', ChoiceType::class, [
                'choices'=>$assists
            ])
            ->add('comment',TextType::class)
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
                    'isHere'=>$here_id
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
                        'isHere'=>$here_id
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
                        'isHere'=>$here_id
                    ];
            }
        }
        return $this->render('mark/ParticipantList.html.twig',[
            'data' => $data,
        ]);
    }




    #[Route('/mark', name: 'ap_mark')]
    public function EditParticipant(ParticipantRepository $participantRepository, PersonRepository $personRepository, AssistanceRepository $assistanceRepository,\Symfony\Component\HttpFoundation\Request $request):Response{
        $participant_id = $request->query->get('participant_id');
        $participant = $participantRepository->getRowsByColumn('id',$participant_id);

        $person_id = $participant[0]->getPerson()->getId();

        $assists = $this->giveMeAssistans($person_id, $assistanceRepository, $personRepository);


        $markForm = $this->createNotHereForm($assists);
        $markForm->handleRequest($request);

        if($markForm->isSubmitted() and $markForm->isValid()){
            $data = $markForm->getData();
            $participant->setReason($data['anotherReason']);
            $participant->setDate($data['date']);
            $participant->setCity($data['cityChoice']);
            $participant->setCity($data['cityText']);
            $participant->isPresent(true);
            $participant->setAssistant($data['assists']);
            if ($data['anotherReason'] == null)
                $participant->setComment($data['comment']);
            else
                $participant->setComment($data['anotherReason'].'\n'.$data['comment']);

        }

        return $this->render('mark/EditParticipant.html.twig',[
            'mark_form' =>$markForm->createView()
            ]);

    }

}
