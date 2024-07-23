<?php

namespace App\Service;

use App\Repository\AssistanceRepository;
use App\Repository\PersonRepository;
use App\Repository\UserRepository;

class UserServ
{
    private $userRepository;

    public function __construct(UserRepository $userRepository)
    {
        $this->userRepository = $userRepository;
    }

    public function getUsersInfo(){
        $users = $this->userRepository->findAll();
        $data = [];

        foreach ($users as $user){
            $data[] = [
                "id" => $user->getId(),
                "login" => $user->getLogin(),
                "username" => $user->getUsername(),
                "role" => $user->getRoles()
            ];
            }
        return $data;
        }

}
