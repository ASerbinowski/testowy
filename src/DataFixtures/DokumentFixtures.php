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
        $dostawca = $manager->find(Dostawca::class, 1);
        $adresNadania = $manager->find(Adres::class, 5);
        $adresOdbioru = $manager->find(Adres::class, 5);
        $towar = $manager->find(Towar::class, 5);

       $dokument = (new DokumentSklepowy())
            ->setNumerDokumentu('PZ/zxccxz/2026')
            ->setTyp('PZ')
            ->setDataWystawienia(new \DateTimeImmutable('2026-12-21 00:00:00'))
            ->setOpis('prawo ohma nie wychodz z doma bez loma')
            ->setSkad($dostawca)
            ->setDokad(null)
            ->setWystawiajacy($wystawiajacy)
            ->setAdresNadania($adresNadania)
            ->setAdresOdbioru($adresOdbioru);
        $manager->persist($dokument);

        $this->dokumentSklepowyService->dodajPozycje($dokument, $towar, 500, flush: false);

        $manager->flush();
    }
}