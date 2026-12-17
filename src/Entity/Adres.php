<?php

namespace App\Entity;

use App\Repository\AdresRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: AdresRepository::class)]
class Adres
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 50, nullable: true)]
    private ?string $panstwo = null;

    #[ORM\Column(length: 100, nullable: true)]
    private ?string $miasto = null;

    #[ORM\Column(length: 150, nullable: true)]
    private ?string $ulica = null;

    #[ORM\Column(length: 20, nullable: true)]
    private ?string $kodPocztowy = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getPanstwo(): ?string
    {
        return $this->panstwo;
    }

    public function setPanstwo(?string $panstwo): static
    {
        $this->panstwo = $panstwo;

        return $this;
    }

    public function getMiasto(): ?string
    {
        return $this->miasto;
    }

    public function setMiasto(?string $miasto): static
    {
        $this->miasto = $miasto;

        return $this;
    }

    public function getUlica(): ?string
    {
        return $this->ulica;
    }

    public function setUlica(?string $ulica): static
    {
        $this->ulica = $ulica;

        return $this;
    }

    public function getKodPocztowy(): ?string
    {
        return $this->kodPocztowy;
    }

    public function setKodPocztowy(?string $kodPocztowy): static
    {
        $this->kodPocztowy = $kodPocztowy;

        return $this;
    }
}
