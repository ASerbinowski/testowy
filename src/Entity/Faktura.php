<?php

namespace App\Entity;

use App\Repository\FakturaRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: FakturaRepository::class)]
class Faktura
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 30, nullable: true)]
    private ?string $numerFaktury = null;

    #[ORM\Column(type: Types::DATE_IMMUTABLE, nullable: true)]
    private ?\DateTimeImmutable $dataWystawienia = null;

    #[ORM\Column(type: Types::DATE_IMMUTABLE, nullable: true)]
    private ?\DateTimeImmutable $dataSprzedazy = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 11, scale: 2, nullable: true)]
    private ?string $sumaFaktury = null;

    #[ORM\Column(type: Types::DATE_IMMUTABLE, nullable: true)]
    private ?\DateTimeImmutable $terminPlatnosci = null;

    #[ORM\Column(nullable: true)]
    private ?bool $czyOplacona = null;

    #[ORM\ManyToOne]
    private ?Uzytkownik $kasjer = null;

    #[ORM\ManyToOne]
    private ?Platnosc $platnosc = null;

    #[ORM\ManyToOne]
    private ?Adres $adres = null;

    #[ORM\ManyToOne]
    private ?Promocja $promocja = null;

    #[ORM\ManyToOne]
    private ?Klient $klient = null;

    /**
     * @var Collection<int, PozycjaFaktury>
     */
    #[ORM\OneToMany(targetEntity: PozycjaFaktury::class, mappedBy: 'faktura', orphanRemoval: true)]
    private Collection $pozycje;

    public function __construct()
    {
        $this->pozycje = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNumerFaktury(): ?string
    {
        return $this->numerFaktury;
    }

    public function setNumerFaktury(?string $numerFaktury): static
    {
        $this->numerFaktury = $numerFaktury;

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

    public function getDataSprzedazy(): ?\DateTimeImmutable
    {
        return $this->dataSprzedazy;
    }

    public function setDataSprzedazy(?\DateTimeImmutable $dataSprzedazy): static
    {
        $this->dataSprzedazy = $dataSprzedazy;

        return $this;
    }

    public function getSumaFaktury(): ?string
    {
        return $this->sumaFaktury;
    }

    public function setSumaFaktury(?string $sumaFaktury): static
    {
        $this->sumaFaktury = $sumaFaktury;

        return $this;
    }

    public function getTerminPlatnosci(): ?\DateTimeImmutable
    {
        return $this->terminPlatnosci;
    }

    public function setTerminPlatnosci(?\DateTimeImmutable $terminPlatnosci): static
    {
        $this->terminPlatnosci = $terminPlatnosci;

        return $this;
    }

    public function isCzyOplacona(): ?bool
    {
        return $this->czyOplacona;
    }

    public function setCzyOplacona(?bool $czyOplacona): static
    {
        $this->czyOplacona = $czyOplacona;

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

    public function getKlient(): ?Klient
    {
        return $this->klient;
    }

    public function setKlient(?Klient $klient): static
    {
        $this->klient = $klient;

        return $this;
    }

    /**
     * @return Collection<int, PozycjaFaktury>
     */
    public function getPozycje(): Collection
    {
        return $this->pozycje;
    }

    public function addPozycje(PozycjaFaktury $pozycje): static
    {
        if (!$this->pozycje->contains($pozycje)) {
            $this->pozycje->add($pozycje);
            $pozycje->setFaktura($this);
        }

        return $this;
    }

    public function removePozycje(PozycjaFaktury $pozycje): static
    {
        if ($this->pozycje->removeElement($pozycje)) {
            // set the owning side to null (unless already changed)
            if ($pozycje->getFaktura() === $this) {
                $pozycje->setFaktura(null);
            }
        }

        return $this;
    }

    // metoda na widok faktury z promocja
    public function getSumaZPromocja(): ?string
    {
        if ($this->sumaFaktury === null) {
            return null;
        }

        $rabat = (float) ($this->promocja?->getRabatProcentowy() ?? 0);
        $poRabacie = round((float) $this->sumaFaktury * (1 - $rabat), 2);

        return number_format($poRabacie, 2, '.', '');
    }
}
