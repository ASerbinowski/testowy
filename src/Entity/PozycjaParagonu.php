<?php

declare(strict_types=1);

namespace App\Entity;

use App\Repository\PozycjaParagonuRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: PozycjaParagonuRepository::class)]
class PozycjaParagonu
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(inversedBy: 'pozycje')]
    #[ORM\JoinColumn(nullable: false)]
    private Paragon $paragon;

    #[ORM\ManyToOne]
    private ?Towar $towar = null;

    #[ORM\Column(type: Types::SMALLINT, nullable: true)]
    private ?int $ilosc = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 9, scale: 2, nullable: true)]
    private ?string $cenaSprzedazy = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getParagon(): Paragon
    {
        return $this->paragon;
    }

    public function setParagon(Paragon $paragon): static
    {
        $this->paragon = $paragon;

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

    public function getCenaSprzedazy(): ?string
    {
        return $this->cenaSprzedazy;
    }

    public function setCenaSprzedazy(?string $cenaSprzedazy): static
    {
        $this->cenaSprzedazy = $cenaSprzedazy;

        return $this;
    }

    // Metoda na kolumne wartosc pozycji

    public function getWartoscPozycji(): ?string
    {
        if ($this->ilosc === null || $this->cenaSprzedazy === null) {
            return null;
        }

        // Przeliczenie na calkowite grosze zamiast floaty
        $cenaWGroszach = (int) round((float) $this->cenaSprzedazy * 100);
        $wartoscWGroszach = $this->ilosc * $cenaWGroszach;

        return number_format($wartoscWGroszach / 100, 2, '.', '');
    }
}
