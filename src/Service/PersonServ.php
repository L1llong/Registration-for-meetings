<?php

namespace App\Service;
use App\Repository\PersonRepository;
use App\Entity\Person;

class PersonServ
{
    private $personRepository;

    public function __construct(PersonRepository $personRepository)
    {
        $this->personRepository = $personRepository;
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
}
