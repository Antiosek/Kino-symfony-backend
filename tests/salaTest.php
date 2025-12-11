<?php
namespace App\Tests\Entity;

use App\Entity\Film;
use App\Entity\Sala;
use PHPUnit\Framework\TestCase;

class salaTest extends TestCase
{
    public function testAddFilm(): void
    {
        $sala = new Sala();
        $film1 = new Film();
        $film2 = new Film();

        $film1->setTytul('Film 1');
        $film2->setTytul('Film 2');

        $sala->addFilm($film1);
        $this->assertCount(1, $sala->getFilmy());
        $this->assertTrue($sala->getFilmy()->contains($film1));

        $sala->addFilm($film2);
        $this->assertCount(2, $sala->getFilmy());
        $this->assertTrue($sala->getFilmy()->contains($film2));

        $sala->addFilm($film1);
        $this->assertCount(2, $sala->getFilmy()); 
    }
}