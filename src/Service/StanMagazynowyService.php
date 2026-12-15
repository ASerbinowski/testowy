<?php

declare(strict_types=1);

namespace App\Service;

use App\Entity\Towar;

final readonly class StanMagazynowyService
{
    public function zwiekszStan(Towar $towar, int $ilosc): void
    {
        $aktualnyStan = $towar->getIlosc() ?? 0;
        $towar->setIlosc($aktualnyStan + $ilosc);
    }

    public function zmniejszStan(Towar $towar, int $ilosc): void
    {
        $aktualnyStan = $towar->getIlosc() ?? 0;
        $towar->setIlosc($aktualnyStan - $ilosc);
    }
}