<?php

namespace App\Entity;

use App\Repository\DostawcaRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: DostawcaRepository::class)]
class Dostawca
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 150, nullable: true)]
    private ?string $nazwa = null;

    #[ORM\Column(length: 10, nullable: true)]
    private ?string $nip = null;

    #[ORM\ManyToOne]
    private ?Adres $adres = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNazwa(): ?string
    {
        return $this->nazwa;
    }

    public function setNazwa(?string $nazwa): static
    {
        $this->nazwa = $nazwa;

        return $this;
    }

    public function getNip(): ?string
    {
        return $this->nip;
    }

    public function setNip(?string $nip): static
    {
        $this->nip = $nip;

        return $this;
    }

    public function getAdres(): ?Adres
    {
        return $this->adres;
    }

    public function setAdres(?Adres $adres): static
    {
        $this->adres = $adres;

        return $this;
    }
}
