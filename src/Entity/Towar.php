<?php

namespace App\Entity;

use App\Repository\TowarRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: TowarRepository::class)]
class Towar
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 150, nullable: true)]
    private ?string $nazwa = null;

    #[ORM\Column(nullable: true)]
    private ?int $plu = null;

    #[ORM\Column(type: Types::SMALLINT, nullable: true)]
    private ?int $ilosc = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 9, scale: 2, nullable: true)]
    private ?string $cenaNetto = null;

    #[ORM\ManyToOne]
    private ?StawkaVat $stawkaVat = null;

    #[ORM\ManyToOne]
    private ?GrupaTowarow $grupa = null;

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

    public function getPlu(): ?int
    {
        return $this->plu;
    }

    public function setPlu(?int $plu): static
    {
        $this->plu = $plu;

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

    public function getCenaNetto(): ?string
    {
        return $this->cenaNetto;
    }

    public function setCenaNetto(?string $cenaNetto): static
    {
        $this->cenaNetto = $cenaNetto;

        return $this;
    }

    public function getStawkaVat(): ?StawkaVat
    {
        return $this->stawkaVat;
    }

    public function setStawkaVat(?StawkaVat $stawkaVat): static
    {
        $this->stawkaVat = $stawkaVat;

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

    // metoda na widok towaru z cena brutto
    public function getCenaBrutto(): ?string
    {
        $vat = $this->stawkaVat?->getWartoscVat();
        if ($this->cenaNetto === null || $vat === null) {
            return null;
        }

        $brutto = round((float) $this->cenaNetto * (1 + (float) $vat), 2);

        return number_format($brutto, 2, '.', '');
    }
}
