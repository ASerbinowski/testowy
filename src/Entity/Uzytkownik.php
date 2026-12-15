<?php

namespace App\Entity;

use App\Repository\UzytkownikRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: UzytkownikRepository::class)]
class Uzytkownik
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 3, nullable: true)]
    private ?string $login = null;

    #[ORM\Column(length: 60, nullable: true)]
    private ?string $haslo = null;

    #[ORM\Column(length: 30, nullable: true)]
    private ?string $imie = null;

    #[ORM\Column(length: 50, nullable: true)]
    private ?string $nazwisko = null;

    #[ORM\ManyToOne]
    private ?Rola $rola = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getLogin(): ?string
    {
        return $this->login;
    }

    public function setLogin(?string $login): static
    {
        $this->login = $login;

        return $this;
    }

    public function getHaslo(): ?string
    {
        return $this->haslo;
    }

    public function setHaslo(?string $haslo): static
    {
        $this->haslo = $haslo;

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

    public function getRola(): ?Rola
    {
        return $this->rola;
    }

    public function setRola(?Rola $rola): static
    {
        $this->rola = $rola;

        return $this;
    }
}
