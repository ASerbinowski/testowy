<?php

declare(strict_types=1);

namespace App\DataFixtures;

use App\Entity\Adres;
use App\Entity\DokumentSklepowy;
use App\Entity\Dostawca;
use App\Entity\Towar;
use App\Entity\Uzytkownik;
use App\Service\DokumentSklepowyService;

use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

final class DokumentFixtures extends Fixture
{
    public function __construct(
        private readonly DokumentSklepowyService $dokumentSklepowyService,
    ) {}

    public function load(ObjectManager $manager): void
    {
        $wystawiajacy = $manager->find(Uzytkownik::class, 4);
        $dostawca = $manager->find(Dostawca::class, 2);
        $adresNadania = $manager->find(Adres::class, 2);
        $adresOdbioru = $manager->find(Adres::class, 5);
        $towar = $manager->find(Towar::class, 10);

       $dokument = (new DokumentSklepowy())
            ->setNumerDokumentu('PZ/coscos/2026')
            ->setTyp('PZ')
            ->setDataWystawienia(new \DateTimeImmutable('2026-12-20 19:16:59'))
            ->setOpis('qwertyuiopasdfghjklzxcvbnm mkiikmjkijnmjujhnbhyhbgytgvftfcdrdxszzaq')
            ->setSkad($dostawca)
            ->setDokad(null)
            ->setWystawiajacy($wystawiajacy)
            ->setAdresNadania($adresNadania)
            ->setAdresOdbioru($adresOdbioru);
        $manager->persist($dokument);

        $this->dokumentSklepowyService->dodajPozycje($dokument, $towar, 1000, flush: false);

        $manager->flush();
    }
}