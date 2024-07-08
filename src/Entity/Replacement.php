<?php

namespace App\Entity;

use App\Repository\ReplacementRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ReplacementRepository::class)]
class Replacement
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(inversedBy: 'replacements')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Participant $participant = null;

    #[ORM\ManyToOne(inversedBy: 'replacements')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Person $assistant = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getParticipant(): ?Participant
    {
        return $this->participant;
    }

    public function setParticipant(?Participant $participant): static
    {
        $this->participant = $participant;

        return $this;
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
}
