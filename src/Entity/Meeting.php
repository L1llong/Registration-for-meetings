<?php

namespace App\Entity;

use App\Repository\MeetingRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: MeetingRepository::class)]
class Meeting
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $name = null;

    #[ORM\Column(type: Types::DATETIME_MUTABLE, nullable: true)]
    private ?\DateTimeInterface $datetime = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $place = null;

    #[ORM\ManyToOne(inversedBy: 'meetings')]
    private ?Status $status = null;

    /**
     * @var Collection<int, MeetingWorkGroup>
     */
    #[ORM\OneToMany(targetEntity: MeetingWorkGroup::class, mappedBy: 'meeting')]
    private Collection $meetingWorkGroups;

    /**
     * @var Collection<int, Participant>
     */
    #[ORM\OneToMany(targetEntity: Participant::class, mappedBy: 'meeting')]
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

    public function setName(?string $name): static
    {
        $this->name = $name;

        return $this;
    }

    public function getDatetime(): ?\DateTimeInterface
    {
        return $this->datetime;
    }

    public function setDatetime(?\DateTimeInterface $datetime): static
    {
        $this->datetime = $datetime;

        return $this;
    }

    public function getPlace(): ?string
    {
        return $this->place;
    }

    public function setPlace(?string $place): static
    {
        $this->place = $place;

        return $this;
    }

    public function getStatus(): ?status
    {
        return $this->status;
    }

    public function setStatus(?status $status): static
    {
        $this->status = $status;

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
            $meetingWorkGroup->setMeeting($this);
        }

        return $this;
    }

    public function removeMeetingWorkGroup(MeetingWorkGroup $meetingWorkGroup): static
    {
        if ($this->meetingWorkGroups->removeElement($meetingWorkGroup)) {
            // set the owning side to null (unless already changed)
            if ($meetingWorkGroup->getMeeting() === $this) {
                $meetingWorkGroup->setMeeting(null);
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
            $participant->setMeeting($this);
        }

        return $this;
    }

    public function removeParticipant(Participant $participant): static
    {
        if ($this->participants->removeElement($participant)) {
            // set the owning side to null (unless already changed)
            if ($participant->getMeeting() === $this) {
                $participant->setMeeting(null);
            }
        }

        return $this;
    }
}
