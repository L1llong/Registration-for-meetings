<?php

namespace App\Entity;

use App\Repository\AssistanceRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: AssistanceRepository::class)]
class Assistance
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(inversedBy: 'assistances')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Person $assistant = null;

    #[ORM\ManyToOne(inversedBy: 'assistances')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Person $boss = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getAssistant(): ?Person
    {
        return $this->assistant;
    }

    public function setAssistant(?Person $assistant): static
    {
        $this->assistant = $assistant;

        return $this;
    }

    public function getBoss(): ?Person
    {
        return $this->boss;
    }

    public function setBoss(?Person $boss): static
    {
        $this->boss = $boss;

        return $this;
    }
}
