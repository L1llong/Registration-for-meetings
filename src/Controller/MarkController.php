<?php

namespace App\Controller;

use AllowDynamicProperties;
use App\Entity\Participant;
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
class MarkController extends AbstractController
{

    #[Route('/mark', name: 'app_mark')]
    public function ParticipantList(ParticipantRepository $participantRepository, PersonRepository $personRepository, \Symfony\Component\HttpFoundation\Request $request):Response
    {
        $meeting_id = $request->query->get('meeting_id');
        $here_id = $request->query->get('here_id');


        $participants = $participantRepository->getRowsByColumn($meeting_id);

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
                        'name' => $personRepository->findBy(["id"=>$part->getPerson()])[0]->getName(),
                        'post' => $personRepository->findBy(["id"=>$part->getPerson()])[0]->getPost(),
                        'isPresent'=>$part->isPresent(),
                        'isHere'=>$here_id
                    ];
            }
        }
//        return $this->json($data);
        return $this->render('mark/ParticipantList.html.twig',[
            'data' => $data,
        ]);
    }
    #[Route('/mark/{participant_id}', name: 'ap_mark')]
    public function EditParticipant(ParticipantRepository $participantRepository, PersonRepository $personRepository, \Symfony\Component\HttpFoundation\Request $request){
        ;
    }

}
