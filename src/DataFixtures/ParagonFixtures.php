<?php

declare(strict_types=1);

namespace App\DataFixtures;

use App\Entity\Adres;
use App\Entity\Paragon;
use App\Entity\Platnosc;
use App\Entity\Towar;
use App\Entity\Uzytkownik;
use App\Service\ParagonService;

use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

final class ParagonFixtures extends Fixture
{
    public function __construct(
        private readonly ParagonService $paragonService,
    ) {}

    public function load(ObjectManager $manager): void
    {
        $kasjer = $manager->find(Uzytkownik::class, 4);
        $platnosc = $manager->find(Platnosc::class, 4);
        $adres = $manager->find(Adres::class, 5);
        $towar = $manager->find(Towar::class, 10);

        $paragon = (new Paragon())
            ->setNumerParagonu('ZAQ!2wsx')
            ->setDataSprzedazy(new \DateTimeImmutable('2026-12-23 00:00:00'))
            ->setKasjer($kasjer)
            ->setPlatnosc($platnosc)
            ->setAdres($adres)
            ->setPromocja(null);
        $manager->persist($paragon);

        $this->paragonService->dodajPozycje($paragon, $towar, ilosc: 1000, flush: false);

        $manager->flush();
    }
}