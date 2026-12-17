<?php

namespace App\Entity;

use App\Repository\PromocjaRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: PromocjaRepository::class)]
class Promocja
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 120, nullable: true)]
    private ?string $nazwaPromocji = null;

    #[ORM\Column(type: Types::DATE_IMMUTABLE, nullable: true)]
    private ?\DateTimeImmutable $dataStart = null;

    #[ORM\Column(type: Types::DATE_IMMUTABLE, nullable: true)]
    private ?\DateTimeImmutable $dataStop = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 4, scale: 2, nullable: true)]
    private ?string $rabatProcentowy = null;

    #[ORM\ManyToOne]
    private ?Towar $towar = null;

    #[ORM\ManyToOne]
    private ?GrupaTowarow $grupa = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNazwaPromocji(): ?string
    {
        return $this->nazwaPromocji;
    }

    public function setNazwaPromocji(?string $nazwaPromocji): static
    {
        $this->nazwaPromocji = $nazwaPromocji;

        return $this;
    }

    public function getDataStart(): ?\DateTimeImmutable
    {
        return $this->dataStart;
    }

    public function setDataStart(?\DateTimeImmutable $dataStart): static
    {
        $this->dataStart = $dataStart;

        return $this;
    }

    public function getDataStop(): ?\DateTimeImmutable
    {
        return $this->dataStop;
    }

    public function setDataStop(?\DateTimeImmutable $dataStop): static
    {
        $this->dataStop = $dataStop;

        return $this;
    }

    public function getRabatProcentowy(): ?string
    {
        return $this->rabatProcentowy;
    }

    public function setRabatProcentowy(?string $rabatProcentowy): static
    {
        $this->rabatProcentowy = $rabatProcentowy;

        return $this;
    }

    public function getTowar(): ?Towar
    {
        return $this->towar;
    }

    public function setTowar(?Towar $towar): static
    {
        $this->towar = $towar;

        return $this;
    }

    public function getGrupa(): ?GrupaTowarow
    {
        return $this->grupa;
    }

    public function setGrupa(?GrupaTowarow $grupa): static
    {
        $this->grupa = $grupa;

        return $this;
    }
}
