<?php

namespace App\Tests\Controller;

use App\Entity\Film;
use App\Entity\Sala;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

class ZarzadzanieSalaControllerTest extends WebTestCase
{
    private ?EntityManagerInterface $entityManager;
    private $client;

    protected function setUp(): void
    {
        $this->client = static::createClient(); 
        $this->entityManager = $this->client->getContainer()->get('doctrine')->getManager(); 
    }

    public function testAssignFilmToSala(): void
    {
        
        $sala = new Sala();
        $sala->setNazwa('Sala Testowa');
        $sala->setRzedy(5);
        $sala->setMiejscaWRzedzie(10);
        $this->entityManager->persist($sala);

        
        $film = new Film();
        $film->setTytul('Film Testowy');
        $film->setCzasTrwania(120); 
        $this->entityManager->persist($film);

        $this->entityManager->flush();

       
        $this->client->request('PUT', '/zarzadzanie/sala/przypisz-film/' . $sala->getId() . '/' . $film->getId());

       
        $this->assertResponseIsSuccessful();
        $responseContent = $this->client->getResponse()->getContent();
        $responseData = json_decode($responseContent, true);

        $this->assertEquals('Film został przypisany do sali.', $responseData['message']);
        $this->assertEquals($sala->getId(), $responseData['sala_id']);
        $this->assertEquals($film->getId(), $responseData['film_id']);

        
        $salaFromDb = $this->entityManager->getRepository(Sala::class)->find($sala->getId());
        $this->assertTrue($salaFromDb->getFilmy()->contains($film));
    }

    protected function tearDown(): void
    {
        parent::tearDown();
        $this->entityManager->close();
        $this->entityManager = null; 
    }
}
