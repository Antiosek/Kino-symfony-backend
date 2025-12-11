<?php

namespace App\DataFixtures;

use App\Entity\Film;
use App\Entity\Sala;
use App\Entity\Miejsce;
use App\Entity\Rezerwacja;
use Doctrine\Persistence\ObjectManager;
use Doctrine\Bundle\FixturesBundle\Fixture;

class AppFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        

        $sala2 = $manager->getRepository(Sala::class)->findOneBy(['nazwa' => 'Sala 2']);
        if (!$sala2) {
            throw new \Exception('Sala 2 nie została znaleziona w bazie danych!');
        }

        $miejsce = $manager->getRepository(Miejsce::class)->findOneBy(['sala' => $sala2]);
        if (!$miejsce) {
            for ($rzad = 1; $rzad <= $sala2->getRzedy(); $rzad++) {
                for ($numer = 1; $numer <= $sala2->getMiejscaWRzedzie(); $numer++) {
                    $miejsce = new Miejsce();
                    $miejsce->setRzad($rzad);
                    $miejsce->setNumer($numer);
                    $miejsce->setSala($sala2);
                    $manager->persist($miejsce);
                }
            }
            $manager->flush();
        }

        $miejsce1 = $manager->getRepository(Miejsce::class)->findOneBy(['rzad' => 1, 'numer' => 1, 'sala' => $sala2]);
        $miejsce2 = $manager->getRepository(Miejsce::class)->findOneBy(['rzad' => 1, 'numer' => 2, 'sala' => $sala2]);

        if ($miejsce1 && $miejsce2) {
            $rezerwacja = new Rezerwacja();
            $rezerwacja->setEmail('test@example.com');  
            $rezerwacja->setCzasRezerwacji(new \DateTimeImmutable());
            $rezerwacja->setSala($sala2); 
            $rezerwacja->addMiejsca($miejsce1);
            $rezerwacja->addMiejsca($miejsce2);
            $manager->persist($rezerwacja);


            $manager->flush();
        }
    }
}
