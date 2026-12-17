<?php

declare(strict_types=1);

namespace App\Service;

use App\Entity\Paragon;
use App\Entity\PozycjaParagonu;
use App\Entity\Towar;
use Doctrine\ORM\EntityManagerInterface;

final readonly class ParagonService
{
    public function __construct(
        private EntityManagerInterface $em,
        private StanMagazynowyService $magazyn,
    ) {}

    public function dodajPozycje(
        Paragon $paragon,
        Towar $towar,
        int $ilosc,
        bool $flush = true,
    ): PozycjaParagonu {

        $cenaNetto = $towar->getCenaNetto();
        $vat = $towar->getStawkaVat()?->getWartoscVat();

        if ($cenaNetto === null || $vat === null) {
            throw new \DomainException(sprintf(
                'Towar "%s" nie ma przypisanej ceny netto lub stawki VAT.',
                $towar->getNazwa() ?? 'nieznany',
            ));
        }

        $this->magazyn->zmniejszStan($towar, $ilosc);

        // 2. Obliczenia na liczbach calkowitych (w groszach), bez float
        $nettoGrosze = $this->naGrosze($cenaNetto);
        $vatProcent = $this->naGrosze($vat);

        // Zaokraglenie half-up ceny jednostkowej brutto do pelnych groszy:
        $cenaBruttoGrosze = intdiv($nettoGrosze * (100 + $vatProcent) + 50, 100);
        $wartoscPozycjiGrosze = $cenaBruttoGrosze * $ilosc;

        $pozycja = new PozycjaParagonu();
        $pozycja->setTowar($towar);
        $pozycja->setIlosc($ilosc);
        $pozycja->setCenaSprzedazy($this->zGroszy($cenaBruttoGrosze));
        $paragon->addPozycje($pozycja);

        $aktualnaSumaGrosze = $this->naGrosze($paragon->getSumaCalkowita() ?? '0.00');
        $paragon->setSumaCalkowita($this->zGroszy($aktualnaSumaGrosze + $wartoscPozycjiGrosze));

        // 3. persist() wywolujemy dla obiektow jeszcze niesledzonych przez Unit of Work
        if (!$this->em->contains($paragon)) {
            $this->em->persist($paragon);
        }
        $this->em->persist($pozycja);

        if ($flush) {
            $this->em->flush();
        }

        return $pozycja;
    }

    /**
     * @param list<array{towar: Towar, ilosc: int}> $pozycjeKoszyka
     */
    public function dodajWielePozycji(Paragon $paragon, array $pozycjeKoszyka): void
    {
        foreach ($pozycjeKoszyka as $wiersz) {
            $this->dodajPozycje($paragon, $wiersz['towar'], $wiersz['ilosc'], flush: false);
        }

        $this->em->flush();
    }

    private function naGrosze(string $kwotaDecimal): int
    {
        return (int) round((float) $kwotaDecimal * 100);
    }

    private function zGroszy(int $grosze): string
    {
        $znak = $grosze < 0 ? '-' : '';
        $abs = abs($grosze);

        return sprintf('%s%d.%02d', $znak, intdiv($abs, 100), $abs % 100);
    }
}