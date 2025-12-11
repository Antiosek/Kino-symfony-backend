<?php


namespace App\Controller;

use App\Entity\Sala;
use App\Entity\Rezerwacja;
use App\Repository\MiejsceRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

final class RezerwacjeController extends AbstractController
{


    #[Route('/api/rezerwacje', name: 'make_rezerwacja', methods: ['POST'])]
    public function makeRezerwacja(
        Request $request,
        MiejsceRepository $miejsceRepository,
        EntityManagerInterface $entityManager
    ): JsonResponse {
        $data = json_decode($request->getContent(), true);

        
        if (!isset($data['email'], $data['miejsce_ids'], $data['sala_id']) || !is_array($data['miejsce_ids'])) {
            return $this->json(['error' => 'Nieprawidłowe dane wejściowe.'], 400);
        }

        $miejsceIds = $data['miejsce_ids'];
        $salaId = $data['sala_id'];

        
        $miejsca = $miejsceRepository->findBy(['id' => $miejsceIds, 'sala' => $salaId]);

        if (count($miejsca) !== count($miejsceIds)) {
            return $this->json(['error' => 'Niektóre miejsca nie istnieją w podanej sali.'], 400);
        }

        
        foreach ($miejsca as $miejsce) {
            if (!$miejsce->getRezerwacjas()->isEmpty()) {
                return $this->json([
                    'error' => 'Miejsce o ID ' . $miejsce->getId() . ' jest już zarezerwowane.'
                ], 400);
            }
        }

        
        $sala = $entityManager->getRepository(Sala::class)->find($salaId);

        if (!$sala) {
            return $this->json(['error' => 'Sala o podanym ID nie istnieje.'], 404);
        }

        $rezerwacja = new Rezerwacja();
        $rezerwacja->setEmail($data['email']);
        $rezerwacja->setCzasRezerwacji(new \DateTimeImmutable());
        $rezerwacja->setSala($sala); 

        foreach ($miejsca as $miejsce) {
            $rezerwacja->addMiejsca($miejsce);
        }

        $entityManager->persist($rezerwacja);
        $entityManager->flush();

        return $this->json([
            'message' => 'Rezerwacja została pomyślnie utworzona.',
            'rezerwacja_id' => $rezerwacja->getId(),
        ]);
    }

    #[Route('/api/rezerwacje/{id}/miejsca', name: 'get_miejsca', methods: ['GET'])]
        public function getMiejsca(
            int $id,
            MiejsceRepository $miejsceRepository
        ): JsonResponse {
            $miejsca = $miejsceRepository->findBy(['sala' => $id]);

            $data = [];
            foreach ($miejsca as $miejsce) {
                $data[] = [
                    'id' => $miejsce->getId(),
                    'rzad' => $miejsce->getRzad(),
                    'numer' => $miejsce->getNumer(),
                    'zajete' => !$miejsce->getRezerwacjas()->isEmpty(),
                ];
            }

        return $this->json($data);
    }

    #[Route('/api/rezerwacje', name: 'get_rezerwacje', methods: ['GET'])]
    public function getRezerwacje(EntityManagerInterface $entityManager): JsonResponse
    {
        $query = $entityManager->createQuery(
            'SELECT r.id AS rezerwacja_id, r.email, r.czasRezerwacji, m.id AS miejsce_id, m.rzad, m.numer, s.nazwa AS sala
             FROM App\Entity\Rezerwacja r
             JOIN r.miejsca m
             JOIN m.sala s
             ORDER BY r.czasRezerwacji DESC'
        );

        $rezerwacje = $query->getResult();

        return $this->json($rezerwacje);
    }
}
