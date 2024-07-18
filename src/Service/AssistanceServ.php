<?php

namespace App\Service;

use App\Repository\AssistanceRepository;

class AssistanceServ
{
    private $assistanceRepository;


    public function __construct(AssistanceRepository $assistanceRepository)
    {
        $this->assistanceRepository = $assistanceRepository;
    }

    public function getRelationId($boss, $assistant){
        $relation = $this->assistanceRepository->getRelation($boss, $assistant);
        return $relation[0]->getId();
    }
}
