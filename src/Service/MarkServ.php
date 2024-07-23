<?php

namespace App\Service;


use App\Entity\Assistance;
use App\Entity\Participant;
use App\Entity\Person;
use App\Entity\Replacement;
use App\Repository\AssistanceRepository;
use App\Repository\MeetingRepository;
use App\Repository\MeetingWorkGroupRepository;
use App\Repository\ParticipantRepository;
use App\Repository\PersonRepository;
use Doctrine\ORM\EntityManagerInterface;

class MarkServ
{
    private $assistanceRepository;
    private $meetingRepository;
    private $meetingWorkGroupRepository;


    public function __construct(EntityManagerInterface $entityManager,PersonRepository $personRepository,ParticipantRepository $participantRepository,AssistanceRepository $assistanceRepository,MeetingRepository $meetingRepository, MeetingWorkGroupRepository $meetingWorkGroupRepository)
    {
        $this->meetingRepository = $meetingRepository;
        $this->assistanceRepository = $assistanceRepository;
        $this->meetingWorkGroupRepository = $meetingWorkGroupRepository;
    }
    private function giveMeAssistans($person_id,$assistanceRepository){
        $assists = $assistanceRepository->getRowsByColumn('boss',$person_id);
        $data = [];
        foreach ($assists as $assist){
            $data[] = [
                $assist->getAssistant()->getName() => $assist->getAssistant() -> getId(),
            ];
        }
        return $data;
    }
    public function isMarked($reason,$isPresent){
        if ($reason != null or $isPresent)
            return true;
        else
            return false;
    }


    public function AddNewReplacement($participant_id,$assistant_id, EntityManagerInterface $em){
        $participantRepository = $em -> getRepository(Participant::class);
        $personRepository = $em -> getRepository(Person::class);
        $replacementRepository = $em -> getRepository(Replacement::class);
        $participant = $participantRepository->getRowsByColumn('id',$participant_id)[0];
        $assistant = $personRepository -> getRowsByColumn('id',$assistant_id)[0];

        $replacements = $replacementRepository -> getRowsByColumn('assistant',$assistant_id);
        foreach($replacements as $repl){
            if ($repl -> getParticipant() -> getId() == $participant_id)
                return;
        }
        $repl = new Replacement();
        $repl -> setParticipant($participant);
        $repl -> setAssistant($assistant);
        $em->persist($repl);
        $em->flush();
    }
    public function getParticipantList(int $here_id = null, int $meeting_id, EntityManagerInterface $em){
        $participantRepository = $em -> getRepository(Participant::class);
        $personRepository = $em -> getRepository(Person::class);
        $assistanceRepository = $em -> getRepository(Assistance::class);

        $participants = $participantRepository->getRowsByColumn('meeting', $meeting_id);



        $data = [];
        if ($here_id == null) { //если null - то всех гостей; если 1 - то тех, кто пришёл; если 0 - то тех, кто НЕ пришёл
            foreach ($participants as $part) {
                $data[] = [
                    'position' => $part->getPosition(),
                    'id' => $part->getId(),
                    'name' => $personRepository->findBy(["id" => $part->getPerson()])[0]->getName(),
                    'isPresent' => $part->isPresent(),
                    'isMarked' => $this -> isMarked($part -> getReason(),$part -> isPresent()),
                    'assistants' => $this -> giveMeAssistans($part -> getPerson() -> getId(), $assistanceRepository),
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
                        'isMarked' => $this -> isMarked($part -> getReason(),$part -> isPresent()),
                        'assistants' => $this -> giveMeAssistans($part -> getPerson() -> getId(), $assistanceRepository),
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
                        'isMarked' => $this -> isMarked($part -> getReason(),$part -> isPresent()),
                        'assistants' => $this -> giveMeAssistans($part -> getPerson() -> getId(), $assistanceRepository),
                    ];
            }
        }
        return $data;
    }


}
