<?php

namespace App\Entity;

use App\Repository\ParagonRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ParagonRepository::class)]
class Paragon
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 30, nullable: true)]
    private ?string $numerParagonu = null;

    #[ORM\Column(nullable: true)]
    private ?\DateTimeImmutable $dataSprzedazy = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 11, scale: 2, nullable: true)]
    private ?string $sumaCalkowita = null;

    #[ORM\ManyToOne]
    private ?Uzytkownik $kasjer = null;

    #[ORM\ManyToOne]
    private ?Platnosc $platnosc = null;

    #[ORM\ManyToOne]
    private ?Adres $adres = null;

    #[ORM\ManyToOne]
    private ?Promocja $promocja = null;

    /**
     * @var Collection<int, PozycjaParagonu>
     */
    #[ORM\OneToMany(targetEntity: PozycjaParagonu::class, mappedBy: 'paragon', orphanRemoval: true)]
    private Collection $pozycje;

    public function __construct()
    {
        $this->pozycje = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNumerParagonu(): ?string
    {
        return $this->numerParagonu;
    }

    public function setNumerParagonu(?string $numerParagonu): static
    {
        $this->numerParagonu = $numerParagonu;

        return $this;
    }

    public function getDataSprzedazy(): ?\DateTimeImmutable
    {
        return $this->dataSprzedazy;
    }

    public function setDataSprzedazy(?\DateTimeImmutable $dataSprzedazy): static
    {
        $this->dataSprzedazy = $dataSprzedazy;

        return $this;
    }

    public function getSumaCalkowita(): ?string
    {
        return $this->sumaCalkowita;
    }

    public function setSumaCalkowita(?string $sumaCalkowita): static
    {
        $this->sumaCalkowita = $sumaCalkowita;

        return $this;
    }

    public function getKasjer(): ?Uzytkownik
    {
        return $this->kasjer;
    }

    public function setKasjer(?Uzytkownik $kasjer): static
    {
        $this->kasjer = $kasjer;

        return $this;
    }

    public function getPlatnosc(): ?Platnosc
    {
        return $this->platnosc;
    }

    public function setPlatnosc(?Platnosc $platnosc): static
    {
        $this->platnosc = $platnosc;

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

    public function getPromocja(): ?Promocja
    {
        return $this->promocja;
    }

    public function setPromocja(?Promocja $promocja): static
    {
        $this->promocja = $promocja;

        return $this;
    }

    /**
     * @return Collection<int, PozycjaParagonu>
     */
    public function getPozycje(): Collection
    {
        return $this->pozycje;
    }

    public function addPozycje(PozycjaParagonu $pozycje): static
    {
        if (!$this->pozycje->contains($pozycje)) {
            $this->pozycje->add($pozycje);
            $pozycje->setParagon($this);
        }

        return $this;
    }

    public function removePozycje(PozycjaParagonu $pozycje): static
    {
        if ($this->pozycje->removeElement($pozycje)) {
            // set the owning side to null (unless already changed)
            if ($pozycje->getParagon() === $this) {
                $pozycje->setParagon(null);
            }
        }

        return $this;
    }

    // metoda na widok pragonu z promocja
    public function getSumaZPromocja(): ?string
    {
        if ($this->sumaCalkowita === null) {
            return null;
        }

        $rabat = (float) ($this->promocja?->getRabatProcentowy() ?? 0);
        $poRabacie = round((float) $this->sumaCalkowita * (1 - $rabat), 2);

        return number_format($poRabacie, 2, '.', '');
    }
}
