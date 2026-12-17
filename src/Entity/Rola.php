<?php

namespace App\Entity;

use App\Repository\RolaRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: RolaRepository::class)]
class Rola
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 30, nullable: true)]
    private ?string $nazwaRoli = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNazwaRoli(): ?string
    {
        return $this->nazwaRoli;
    }

    public function setNazwaRoli(?string $nazwaRoli): static
    {
        $this->nazwaRoli = $nazwaRoli;

        return $this;
    }
}
