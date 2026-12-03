<?php

namespace App\Entity;

use App\Enum\RoomType;
use App\Repository\RoomRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: RoomRepository::class)]
class Room
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 15)]
    private ?string $number = null;

    #[ORM\Column]
    private ?int $capacity = null;

    #[ORM\Column(nullable: true, enumType: RoomType::class)]
    private ?RoomType $RoomType = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNumber(): ?string
    {
        return $this->number;
    }

    public function setNumber(string $number): static
    {
        $this->number = $number;

        return $this;
    }

    public function getCapacity(): ?int
    {
        return $this->capacity;
    }

    public function setCapacity(int $capacity): static
    {
        $this->capacity = $capacity;

        return $this;
    }

    public function getRoomType(): ?RoomType
    {
        return $this->RoomType;
    }

    public function setRoomType(?RoomType $RoomType): static
    {
        $this->RoomType = $RoomType;

        return $this;
    }
}
