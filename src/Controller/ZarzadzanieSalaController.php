<?php

namespace App\Controller;

use App\Entity\Sala;
use App\Entity\Miejsce;
use App\Entity\Film;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/zarzadzanie/sala')]
final class ZarzadzanieSalaController extends AbstractController
{
    #[Route('/nowa', name: 'create_sala', methods: ['POST'])]
    public function create(Request $request, EntityManagerInterface $entityManager): JsonResponse
    {
        $data = json_decode($request->getContent(), true);

        if (!isset($data['nazwa'], $data['rzedy'], $data['miejsca_na_rzad'])) {
            return $this->json(['error' => 'Nazwa, liczba rzędów i liczba miejsc na rząd są wymagane.'], 400);
        }

        if ($data['rzedy'] <= 0 || $data['miejsca_na_rzad'] <= 0) {
            return $this->json(['error' => 'Liczba rzędów i miejsc na rząd musi być większa od zera.'], 400);
        }

        $existingSala = $entityManager->getRepository(Sala::class)->findOneBy(['nazwa' => $data['nazwa']]);
        if ($existingSala) {
            return $this->json(['error' => 'Sala o podanej nazwie już istnieje.'], 400);
        }

        $sala = new Sala();
        $sala->setNazwa($data['nazwa']);
        $sala->setRzedy($data['rzedy']);
        $sala->setMiejscaWRzedzie($data['miejsca_na_rzad']);

        $entityManager->persist($sala);

        for ($rzad = 1; $rzad <= $data['rzedy']; $rzad++) {
            for ($miejsce = 1; $miejsce <= $data['miejsca_na_rzad']; $miejsce++) {
                $noweMiejsce = new Miejsce();
                $noweMiejsce->setRzad($rzad);
                $noweMiejsce->setNumer($miejsce);
                $noweMiejsce->setSala($sala);

                $entityManager->persist($noweMiejsce);
            }
        }

        $entityManager->flush();

        return $this->json([
            'message' => 'Sala została utworzona.',
            'sala_id' => $sala->getId(),
        ], 201);
    }

    #[Route('/edycja/{id}', name: 'edit_sala', methods: ['PUT'])]
    public function edit(int $id, Request $request, EntityManagerInterface $entityManager): JsonResponse
    {
        $sala = $entityManager->getRepository(Sala::class)->find($id);

        if (!$sala) {
            return $this->json(['error' => 'Sala o podanym ID nie istnieje.'], 404);
        }

        $data = json_decode($request->getContent(), true);

        $rzedyChanged = false;
        $miejscaWRzedzieChanged = false;

        if (isset($data['nazwa'])) {
            $sala->setNazwa($data['nazwa']);
        }

        if (isset($data['rzedy']) && $data['rzedy'] != $sala->getRzedy()) {
            if ($data['rzedy'] <= 0) {
                return $this->json(['error' => 'Liczba rzędów musi być większa od zera.'], 400);
            }

            $sala->setRzedy($data['rzedy']);
            $rzedyChanged = true;
        }

        if (isset($data['miejsca_na_rzad']) && $data['miejsca_na_rzad'] != $sala->getMiejscaWRzedzie()) {
            if ($data['miejsca_na_rzad'] <= 0) {
                return $this->json(['error' => 'Liczba miejsc na rząd musi być większa od zera.'], 400);
            }

            $sala->setMiejscaWRzedzie($data['miejsca_na_rzad']);
            $miejscaWRzedzieChanged = true;
        }

        if ($rzedyChanged || $miejscaWRzedzieChanged) {
            $miejsceRepository = $entityManager->getRepository(Miejsce::class);
            $miejsca = $miejsceRepository->findBy(['sala' => $sala]);

            foreach ($miejsca as $miejsce) {
                $entityManager->remove($miejsce);
            }

            $entityManager->flush(); 

            for ($rzad = 1; $rzad <= $sala->getRzedy(); $rzad++) {
                for ($miejsce = 1; $miejsce <= $sala->getMiejscaWRzedzie(); $miejsce++) {
                    $noweMiejsce = new Miejsce();
                    $noweMiejsce->setRzad($rzad);
                    $noweMiejsce->setNumer($miejsce);
                    $noweMiejsce->setSala($sala);

                    $entityManager->persist($noweMiejsce);
                }
            }

            $entityManager->flush(); 
        }

        $entityManager->flush(); 
        return $this->json(['message' => 'Sala została zaktualizowana.']);
    }

    #[Route('/usun/{id}', name: 'delete_sala', methods: ['DELETE'])]
    public function delete(int $id, EntityManagerInterface $entityManager): JsonResponse
    {
        $sala = $entityManager->getRepository(Sala::class)->find($id);

        if (!$sala) {
            return $this->json(['error' => 'Sala o podanym ID nie istnieje.'], 404);
        }

        $entityManager->remove($sala);
        $entityManager->flush();

        return $this->json(['message' => 'Sala została usunięta.']);
    }

    #[Route('/przypisz-film/{salaId}/{filmId}', name: 'assign_film_to_sala', methods: ['PUT'])]
    public function assignFilmToSala(
        int $salaId,
        int $filmId,
        EntityManagerInterface $entityManager
    ): JsonResponse {
        $sala = $entityManager->getRepository(Sala::class)->find($salaId);
        $film = $entityManager->getRepository(Film::class)->find($filmId);

        if (!$sala) {
            return $this->json(['error' => 'Sala o podanym ID nie istnieje.'], 404);
        }

        if (!$film) {
            return $this->json(['error' => 'Film o podanym ID nie istnieje.'], 404);
        }

        $sala->addFilm($film);
        $entityManager->flush();

        return new JsonResponse([
            'message' => 'Film został przypisany do sali.',
            'sala_id' => $sala->getId(),
            'film_id' => $film->getId(),
        ]);
    }
}
