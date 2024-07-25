<?php

namespace App\Service;
use App\Repository\PersonRepository;
use App\Repository\AssistanceRepository;
use App\Entity\Person;

class PersonServ
{
    private $personRepository;
    private $assistanceRepository;

    public function __construct(PersonRepository $personRepository, AssistanceRepository $assistanceRepository)
    {
        $this->personRepository = $personRepository;
        $this->assistanceRepository = $assistanceRepository;
    }
    public function getAssistanceById(int $id, PersonRepository $personRepository){
        $person = $personRepository->getRowsByColumn('id', $id);
        $assistants = $person->getAssistances();
        $data = [];
        foreach ($assistants as $assistant){
            $data[] = [
                'fullname' => $assistant->getName(),
                'post' => $assistant->getPost(),
            ];
        }
        return $data;
    }

    public function getPersonInfo(int $id){
        $person = $this->personRepository->find($id);
        $data = [];
        $data[] = [
            'id' => $id,
            'fullname' => $person->getName(),
            'post' => $person->getPost(),
            'assistance' => $this->getAllAssistants($id)
        ];
        return $data;
    }

    //todo assistance change function
    public function getAllPerson(){
        $guests = $this->personRepository->findAll();
        $data = [];
        foreach ($guests as $guest) {
            if(!$guest->isDeleted()) {
                $data[] = [
                    'id' => $guest->getId(),
                    'fullname' => $guest->getName(),
                    'post' => $guest->getPost(),
                    'assistance' => $this->getAllAssistants($guest->getId())
                ];
            }
        }
        usort($data, function ($a, $b) {
            return strcmp($a['fullname'], $b['fullname']);
        });
        return $data;
    }

    public function getAllAssistants($id){
        $person = $this->personRepository->find($id);
        $assistance = [];
        $relations = $this->assistanceRepository->getRowsByColumn('boss', $person);
        foreach ($relations as $relation){
            $assistant = $relation->getAssistant();
            $assistance[] = [
                'id' => $assistant->getId(),
                'fullname' => $assistant->getName(),
                'post' => $assistant->getPost()
            ];
        }
        return $assistance;
    }
}
