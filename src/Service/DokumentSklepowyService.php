<?php

declare(strict_types=1);

namespace App\Service;

use App\Entity\DokumentSklepowy;
use App\Entity\PozycjaDokumentu;
use App\Entity\Towar;
use Doctrine\ORM\EntityManagerInterface;

final readonly class DokumentSklepowyService
{
    public function __construct(
        private EntityManagerInterface $em,
        private StanMagazynowyService $magazyn,
    ) {}

    public function dodajPozycje(
        DokumentSklepowy $dokument,
        Towar $towar,
        int $ilosc,
        bool $flush = true,
    ): PozycjaDokumentu {
        $typ = strtoupper((string) $dokument->getTyp());

        match ($typ) {
            'PZ' => $this->magazyn->zwiekszStan($towar, $ilosc),
            'WZ' => $this->magazyn->zmniejszStan($towar, $ilosc),
            default => throw new \DomainException(sprintf('Nieobslugiwany typ dokumentu sklepowego: "%s".', $typ,)),
        };

        $pozycja = new PozycjaDokumentu();
        $pozycja->setTowar($towar);
        $pozycja->setIlosc($ilosc);
        $dokument->addPozycje($pozycja);

        if (!$this->em->contains($dokument)) {
            $this->em->persist($dokument);
        }
        $this->em->persist($pozycja);

        if ($flush) {
            $this->em->flush();
        }

        return $pozycja;
    }

    /**
    * @param array<int, array{towar: Towar, ilosc: int}> $pozycjeDokumentu
    */
    // Dodaje wiele pozycji do dokumentu PZ/WZ i zapis w jednej transakcji SQL.
    public function dodajWielePozycji(DokumentSklepowy $dokument, array $pozycjeDokumentu): void
    {
        foreach ($pozycjeDokumentu as $wiersz) {
            $this->dodajPozycje($dokument, $wiersz['towar'], $wiersz['ilosc'], flush: false);
        }

        $this->em->flush();
    }
}