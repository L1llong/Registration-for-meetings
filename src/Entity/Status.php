<?php

namespace App\Entity;

use App\Repository\StatusRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Annotation\Groups;

#[ORM\Entity(repositoryClass: StatusRepository::class)]
class Status
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $name = null;

//    /**
//     * @var Collection<int, Meeting>
//     */
//    #[ORM\OneToMany(targetEntity: Meeting::class, mappedBy: 'status')]
//    private Collection $meetings;

    public function __construct()
    {
        $this->meetings = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(string $name): static
    {
        $this->name = $name;

        return $this;
    }

//    /**
//     * @return Collection<int, Meeting>
//     */
//    public function getMeetings(): Collection
//    {
//        return $this->meetings;
//    }
//
//    public function addMeeting(Meeting $meeting): static
//    {
//        if (!$this->meetings->contains($meeting)) {
//            $this->meetings->add($meeting);
//            $meeting->setStatus($this);
//        }
//
//        return $this;
//    }
//
//    public function removeMeeting(Meeting $meeting): static
//    {
//        if ($this->meetings->removeElement($meeting)) {
//            // set the owning side to null (unless already changed)
//            if ($meeting->getStatus() === $this) {
//                $meeting->setStatus(null);
//            }
//        }
//
//        return $this;
//    }
}
