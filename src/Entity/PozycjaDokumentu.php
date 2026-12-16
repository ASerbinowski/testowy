<?php

declare(strict_types=1);

namespace App\Entity;

use App\Repository\PozycjaDokumentuRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: PozycjaDokumentuRepository::class)]
class PozycjaDokumentu
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(inversedBy: 'pozycje')]
    #[ORM\JoinColumn(nullable: false)]
    private DokumentSklepowy $dokument;

    #[ORM\ManyToOne]
    private ?Towar $towar = null;

    #[ORM\Column(type: Types::SMALLINT, nullable: true)]
    private ?int $ilosc = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getDokument(): DokumentSklepowy
    {
        return $this->dokument;
    }

    public function setDokument(DokumentSklepowy $dokument): static
    {
        $this->dokument = $dokument;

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

    public function getIlosc(): ?int
    {
        return $this->ilosc;
    }

    public function setIlosc(?int $ilosc): static
    {
        $this->ilosc = $ilosc;

        return $this;
    }
}
