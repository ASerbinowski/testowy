<?php

namespace App\Entity;

use App\Repository\GrupaTowarowRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: GrupaTowarowRepository::class)]
class GrupaTowarow
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 50, nullable: true)]
    private ?string $nazwaGrupy = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNazwaGrupy(): ?string
    {
        return $this->nazwaGrupy;
    }

    public function setNazwaGrupy(?string $nazwaGrupy): static
    {
        $this->nazwaGrupy = $nazwaGrupy;

        return $this;
    }
}
