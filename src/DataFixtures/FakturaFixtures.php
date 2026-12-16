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
        $platnosc = $manager->find(Platnosc::class, 3);
        $adres = $manager->find(Adres::class, 5);
        $towar = $manager->find(Towar::class, 20);
        $klient = $manager->find(Klient::class, 2);

        $faktura = (new Faktura())
            ->setNumerFaktury('xyzxyz')
            ->setDataSprzedazy(new \DateTimeImmutable('2026-12-01'))
            ->setDataWystawienia(new \DateTimeImmutable('2026-12-01'))
            ->setTerminPlatnosci(new \DateTimeImmutable('2027-01-01'))
            ->setCzyOplacona(false)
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