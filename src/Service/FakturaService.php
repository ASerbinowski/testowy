<?php

declare(strict_types=1);

namespace App\Service;

use App\Entity\Faktura;
use App\Entity\PozycjaFaktury;
use App\Entity\Towar;
use Doctrine\ORM\EntityManagerInterface;

final readonly class FakturaService
{
    public function __construct(
        private EntityManagerInterface $em,
        private StanMagazynowyService $magazyn,
    ) {}

    public function dodajPozycje(
        Faktura $faktura,
        Towar $towar,
        int $ilosc,
        bool $flush = true,
    ): PozycjaFaktury {

        $cenaNetto = $towar->getCenaNetto();
        $vat = $towar->getStawkaVat()?->getWartoscVat();

        if ($cenaNetto === null || $vat === null) {
            throw new \DomainException(sprintf(
                'Towar "%s" musi miec przypisana cene netto oraz stawke VAT.',
                $towar->getNazwa() ?? 'nieznany',
            ));
        }

        $this->magazyn->zmniejszStan($towar, $ilosc);

        // 2. Zamrozenie ceny netto i stawki VAT na pozycji (odpowiednik triggera BEFORE INSERT)
        $pozycja = new PozycjaFaktury();
        $pozycja->setTowar($towar);
        $pozycja->setIlosc($ilosc);
        $pozycja->setCenaNettoPojedynczegoTowaru($cenaNetto);
        $pozycja->setVatTowaru($vat);
        $faktura->addPozycje($pozycja);

        // 3. Wyliczenie netto, VAT i brutto pozycji w groszach (int)
        $cenaNettoGrosze = $this->naGrosze($cenaNetto);
        $vatPunkty = $this->naGrosze($vat); 

        $wartoscNettoGrosze = $cenaNettoGrosze * $ilosc;
        $kwotaVatGrosze = intdiv(($wartoscNettoGrosze * $vatPunkty) + 50, 100);
        $wartoscBruttoGrosze = $wartoscNettoGrosze + $kwotaVatGrosze;

        // 4. Powiekszenie sumy faktury (odpowiednik triggera AFTER INSERT)
        $aktualnaSumaGrosze = $this->naGrosze($faktura->getSumaFaktury() ?? '0.00');
        $faktura->setSumaFaktury($this->zGroszy($aktualnaSumaGrosze + $wartoscBruttoGrosze));

        if (!$this->em->contains($faktura)) {
            $this->em->persist($faktura);
        }
        $this->em->persist($pozycja);

        if ($flush) {
            $this->em->flush();
        }

        return $pozycja;
    }

    /**
     * @param list<array{towar: Towar, ilosc: int}> $pozycjeFaktury
     */
    public function dodajWielePozycji(Faktura $faktura, array $pozycjeFaktury): void
    {
        foreach ($pozycjeFaktury as $wiersz) {
            $this->dodajPozycje($faktura, $wiersz['towar'], $wiersz['ilosc'], flush: false);
        }

        $this->em->flush();
    }

    private function naGrosze(string $kwotaDecimal): int
    {
        $kwota = trim($kwotaDecimal);
        $znak = str_starts_with($kwota, '-') ? -1 : 1;
        $czysta = ltrim($kwota, '+-');

        [$zlote, $grosze] = array_pad(explode('.', $czysta, 2), 2, '0');
        $grosze = substr(str_pad($grosze, 2, '0'), 0, 2);

        return $znak * (((int) $zlote * 100) + (int) $grosze);
    }

    private function zGroszy(int $grosze): string
    {
        $znak = $grosze < 0 ? '-' : '';
        $abs = abs($grosze);

        return sprintf('%s%d.%02d', $znak, intdiv($abs, 100), $abs % 100);
    }
}