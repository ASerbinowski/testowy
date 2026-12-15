<?php

namespace App\Entity;

use App\Repository\StawkaVatRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: StawkaVatRepository::class)]
class StawkaVat
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 4, scale: 2, nullable: true)]
    private ?string $wartoscVat = null;

    #[ORM\Column(type: Types::DATE_IMMUTABLE, nullable: true)]
    private ?\DateTimeImmutable $dataStart = null;

    #[ORM\Column(type: Types::DATE_IMMUTABLE, nullable: true)]
    private ?\DateTimeImmutable $dataStop = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getWartoscVat(): ?string
    {
        return $this->wartoscVat;
    }

    public function setWartoscVat(?string $wartoscVat): static
    {
        $this->wartoscVat = $wartoscVat;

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
}
