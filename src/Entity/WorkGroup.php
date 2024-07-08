<?php

namespace App\Entity;

use App\Repository\WorkGroupRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: WorkGroupRepository::class)]
class WorkGroup
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $name = null;

    /**
     * @var Collection<int, MeetingWorkGroup>
     */
    #[ORM\OneToMany(targetEntity: MeetingWorkGroup::class, mappedBy: 'workGroup')]
    private Collection $meetingWorkGroups;

    /**
     * @var Collection<int, Participant>
     */
    #[ORM\OneToMany(targetEntity: Participant::class, mappedBy: 'workGroup')]
    private Collection $participants;

    public function __construct()
    {
        $this->meetingWorkGroups = new ArrayCollection();
        $this->participants = new ArrayCollection();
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

    /**
     * @return Collection<int, MeetingWorkGroup>
     */
    public function getMeetingWorkGroups(): Collection
    {
        return $this->meetingWorkGroups;
    }

    public function addMeetingWorkGroup(MeetingWorkGroup $meetingWorkGroup): static
    {
        if (!$this->meetingWorkGroups->contains($meetingWorkGroup)) {
            $this->meetingWorkGroups->add($meetingWorkGroup);
            $meetingWorkGroup->setWorkGroup($this);
        }

        return $this;
    }

    public function removeMeetingWorkGroup(MeetingWorkGroup $meetingWorkGroup): static
    {
        if ($this->meetingWorkGroups->removeElement($meetingWorkGroup)) {
            // set the owning side to null (unless already changed)
            if ($meetingWorkGroup->getWorkGroup() === $this) {
                $meetingWorkGroup->setWorkGroup(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, Participant>
     */
    public function getParticipants(): Collection
    {
        return $this->participants;
    }

    public function addParticipant(Participant $participant): static
    {
        if (!$this->participants->contains($participant)) {
            $this->participants->add($participant);
            $participant->setWorkGroup($this);
        }

        return $this;
    }

    public function removeParticipant(Participant $participant): static
    {
        if ($this->participants->removeElement($participant)) {
            // set the owning side to null (unless already changed)
            if ($participant->getWorkGroup() === $this) {
                $participant->setWorkGroup(null);
            }
        }

        return $this;
    }
}
