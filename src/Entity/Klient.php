<?php

namespace App\Entity;

use App\Repository\KlientRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: KlientRepository::class)]
class Klient
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne]
    private ?Dostawca $dostawca = null;

    #[ORM\Column(length: 30, nullable: true)]
    private ?string $imie = null;

    #[ORM\Column(length: 50, nullable: true)]
    private ?string $nazwisko = null;

    #[ORM\Column(length: 20, nullable: true)]
    private ?string $telefon = null;

    #[ORM\Column(length: 10, nullable: true)]
    private ?string $nip = null;

    #[ORM\ManyToOne]
    private ?Adres $adres = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getDostawca(): ?Dostawca
    {
        return $this->dostawca;
    }

    public function setDostawca(?Dostawca $dostawca): static
    {
        $this->dostawca = $dostawca;

        return $this;
    }

    public function getImie(): ?string
    {
        return $this->imie;
    }

    public function setImie(?string $imie): static
    {
        $this->imie = $imie;

        return $this;
    }

    public function getNazwisko(): ?string
    {
        return $this->nazwisko;
    }

    public function setNazwisko(?string $nazwisko): static
    {
        $this->nazwisko = $nazwisko;

        return $this;
    }

    public function getTelefon(): ?string
    {
        return $this->telefon;
    }

    public function setTelefon(?string $telefon): static
    {
        $this->telefon = $telefon;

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
