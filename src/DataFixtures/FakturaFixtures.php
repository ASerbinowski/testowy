<?php

declare(strict_types=1);

namespace App\DataFixtures;

use App\Entity\Towar;
use App\Entity\Klient;
use App\Entity\Adres;
use App\Entity\Faktura;
use App\Entity\Platnosc;
use App\Entity\Uzytkownik;
use App\Service\FakturaService;

use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

final class FakturaFixtures extends Fixture
{
    public function __construct(
        private readonly FakturaService $fakturaService,
    ) {}

    public function load(ObjectManager $manager): void
    {
        // Ponizej dodawac wpisy do bazy:
        $kasjer = $manager->find(Uzytkownik::class, 4);
        $platnosc = $manager->find(Platnosc::class, 2);
        $adres = $manager->find(Adres::class, 5);
        $towar = $manager->find(Towar::class, 10);
        $klient = $manager->find(Klient::class, 1);

        $faktura = (new Faktura())
            ->setNumerFaktury('xyzxyz')
            ->setDataSprzedazy(new \DateTimeImmutable('2026-12-23'))
            ->setDataWystawienia(new \DateTimeImmutable('2026-12-23'))
            ->setTerminPlatnosci(new \DateTimeImmutable('2027-01-23'))
            ->setCzyOplacona(true)
            ->setKasjer($kasjer)
            ->setPlatnosc($platnosc)
            ->setAdres($adres)
            ->setKlient($klient)
            ->setPromocja(null);
        $manager->persist($faktura);

        $this->fakturaService->dodajPozycje($faktura, $towar, 100, flush: false);

        $manager->flush();
    }
}