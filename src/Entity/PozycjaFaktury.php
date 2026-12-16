<?php

declare(strict_types=1);

namespace App\Entity;

use App\Repository\PozycjaFakturyRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: PozycjaFakturyRepository::class)]
class PozycjaFaktury
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(inversedBy: 'pozycje')]
    #[ORM\JoinColumn(nullable: false)]
    private Faktura $faktura;

    #[ORM\ManyToOne]
    private ?Towar $towar = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 4, scale: 2, nullable: true)]
    private ?string $vatTowaru = null;

    #[ORM\Column(type: Types::SMALLINT, nullable: true)]
    private ?int $ilosc = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 9, scale: 2, nullable: true)]
    private ?string $cenaNettoPojedynczegoTowaru = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getFaktura(): Faktura
    {
        return $this->faktura;
    }

    public function setFaktura(Faktura $faktura): static
    {
        $this->faktura = $faktura;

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

    public function getVatTowaru(): ?string
    {
        return $this->vatTowaru;
    }

    public function setVatTowaru(?string $vatTowaru): static
    {
        $this->vatTowaru = $vatTowaru;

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

    public function getCenaNettoPojedynczegoTowaru(): ?string
    {
        return $this->cenaNettoPojedynczegoTowaru;
    }

    public function setCenaNettoPojedynczegoTowaru(?string $cenaNettoPojedynczegoTowaru): static
    {
        $this->cenaNettoPojedynczegoTowaru = $cenaNettoPojedynczegoTowaru;

        return $this;
    }

    


    // Metody na kolumny Wartosc_Netto_Pozycji, Kwota_VAT_Pozycji, Wartosc_Brutto_Pozycji
    public function getWartoscNettoPozycji(): ?string
    {
        if ($this->ilosc === null || $this->cenaNettoPojedynczegoTowaru === null) {
            return null;
        }

        $netto = round($this->ilosc * (float) $this->cenaNettoPojedynczegoTowaru, 2);

        return number_format($netto, 2, '.', '');
    }

    public function getKwotaVatPozycji(): ?string
    {
        $netto = $this->getWartoscNettoPozycji();
        if ($netto === null || $this->vatTowaru === null) {
            return null;
        }

        $vat = round((float) $netto * (float) $this->vatTowaru, 2);

        return number_format($vat, 2, '.', '');
    }

    public function getWartoscBruttoPozycji(): ?string
    {
        $netto = $this->getWartoscNettoPozycji();
        $vat = $this->getKwotaVatPozycji();
        if ($netto === null || $vat === null) {
            return null;
        }

        $brutto = round((float) $netto + (float) $vat, 2);

        return number_format($brutto, 2, '.', '');
    }
}