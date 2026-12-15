<?php

namespace App\Entity;

use App\Repository\DokumentSklepowyRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: DokumentSklepowyRepository::class)]
class DokumentSklepowy
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 30, nullable: true)]
    private ?string $numerDokumentu = null;

    #[ORM\Column(length: 30, nullable: true)]
    private ?string $typ = null;

    #[ORM\Column(nullable: true)]
    private ?\DateTimeImmutable $dataWystawienia = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $opis = null;

    #[ORM\ManyToOne]
    private ?Dostawca $skad = null;

    #[ORM\ManyToOne]
    private ?Dostawca $dokad = null;

    #[ORM\ManyToOne]
    private ?Uzytkownik $wystawiajacy = null;

    #[ORM\ManyToOne]
    private ?Adres $adresNadania = null;

    #[ORM\ManyToOne]
    private ?Adres $adresOdbioru = null;

    /**
     * @var Collection<int, PozycjaDokumentu>
     */
    #[ORM\OneToMany(targetEntity: PozycjaDokumentu::class, mappedBy: 'dokument', orphanRemoval: true)]
    private Collection $pozycje;

    public function __construct()
    {
        $this->pozycje = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNumerDokumentu(): ?string
    {
        return $this->numerDokumentu;
    }

    public function setNumerDokumentu(?string $numerDokumentu): static
    {
        $this->numerDokumentu = $numerDokumentu;

        return $this;
    }

    public function getTyp(): ?string
    {
        return $this->typ;
    }

    public function setTyp(?string $typ): static
    {
        $this->typ = $typ;

        return $this;
    }

    public function getDataWystawienia(): ?\DateTimeImmutable
    {
        return $this->dataWystawienia;
    }

    public function setDataWystawienia(?\DateTimeImmutable $dataWystawienia): static
    {
        $this->dataWystawienia = $dataWystawienia;

        return $this;
    }

    public function getOpis(): ?string
    {
        return $this->opis;
    }

    public function setOpis(?string $opis): static
    {
        $this->opis = $opis;

        return $this;
    }

    public function getSkad(): ?Dostawca
    {
        return $this->skad;
    }

    public function setSkad(?Dostawca $skad): static
    {
        $this->skad = $skad;

        return $this;
    }

    public function getDokad(): ?Dostawca
    {
        return $this->dokad;
    }

    public function setDokad(?Dostawca $dokad): static
    {
        $this->dokad = $dokad;

        return $this;
    }

    public function getWystawiajacy(): ?Uzytkownik
    {
        return $this->wystawiajacy;
    }

    public function setWystawiajacy(?Uzytkownik $wystawiajacy): static
    {
        $this->wystawiajacy = $wystawiajacy;

        return $this;
    }

    public function getAdresNadania(): ?Adres
    {
        return $this->adresNadania;
    }

    public function setAdresNadania(?Adres $adresNadania): static
    {
        $this->adresNadania = $adresNadania;

        return $this;
    }

    public function getAdresOdbioru(): ?Adres
    {
        return $this->adresOdbioru;
    }

    public function setAdresOdbioru(?Adres $adresOdbioru): static
    {
        $this->adresOdbioru = $adresOdbioru;

        return $this;
    }

    /**
     * @return Collection<int, PozycjaDokumentu>
     */
    public function getPozycje(): Collection
    {
        return $this->pozycje;
    }

    public function addPozycje(PozycjaDokumentu $pozycje): static
    {
        if (!$this->pozycje->contains($pozycje)) {
            $this->pozycje->add($pozycje);
            $pozycje->setDokument($this);
        }

        return $this;
    }

    public function removePozycje(PozycjaDokumentu $pozycje): static
    {
        if ($this->pozycje->removeElement($pozycje)) {
            // set the owning side to null (unless already changed)
            if ($pozycje->getDokument() === $this) {
                $pozycje->setDokument(null);
            }
        }

        return $this;
    }
}
