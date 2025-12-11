<?php

namespace App\Controller;

use App\Entity\Sala;
use App\Repository\SalaRepository;
use App\Repository\MiejsceRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

final class SalaController extends AbstractController
{
    #[Route('/api/sale', name: 'get_sale', methods: ['GET'])]
    public function getSale(SalaRepository $salaRepository, MiejsceRepository $miejsceRepository): JsonResponse
    {

        $sale = $salaRepository->findAll();

        $data = [];
        foreach ($sale as $sala) {
            $wolneMiejsca = $miejsceRepository->createQueryBuilder('m')
                ->select('COUNT(m.id)')
                ->where('m.sala = :sala')
                ->andWhere('m.rezerwacjas IS EMPTY') 
                ->setParameter('sala', $sala)
                ->getQuery()
                ->getSingleScalarResult();

            $data[] = [
                'id' => $sala->getId(),
                'nazwa' => $sala->getNazwa(),
                'rzedy' => $sala->getRzedy(),
                'miejscaWRzedzie' => $sala->getMiejscaWRzedzie(),
                'wolneMiejsca' => $wolneMiejsca,
            ];
        }

        return $this->json($data);
    }

    #[Route('/api/sale', name: 'create_sala', methods: ['POST'])]
    public function createSala(Request $request, EntityManagerInterface $entityManager): JsonResponse
    {
        $data = json_decode($request->getContent(), true);

        if (!isset($data['nazwa'])) {
            return $this->json(['error' => 'Nazwa sali jest wymagana.'], 400);
        }

        $sala = new Sala();
        $sala->setNazwa($data['nazwa']);

        $entityManager->persist($sala);
        $entityManager->flush();

        return $this->json([
            'message' => 'Sala została utworzona.',
            'sala_id' => $sala->getId(),
        ], 201);
    }

    #[Route('/api/sale/{id}', name: 'edit_sala', methods: ['PUT'])]
    public function editSala(int $id, Request $request, EntityManagerInterface $entityManager): JsonResponse
    {
        $sala = $entityManager->getRepository(Sala::class)->find($id);

        if (!$sala) {
            return $this->json(['error' => 'Sala o podanym ID nie istnieje.'], 404);
        }

        $data = json_decode($request->getContent(), true);

        if (isset($data['nazwa'])) {
            $sala->setNazwa($data['nazwa']);
        }

        $entityManager->flush();

        return $this->json(['message' => 'Sala została zaktualizowana.']);
    }

    #[Route('/api/sale/{id}', name: 'delete_sala', methods: ['DELETE'])]
    public function deleteSala(int $id, EntityManagerInterface $entityManager): JsonResponse
    {
        $sala = $entityManager->getRepository(Sala::class)->find($id);

        if (!$sala) {
            return $this->json(['error' => 'Sala o podanym ID nie istnieje.'], 404);
        }

        $entityManager->remove($sala);
        $entityManager->flush();

        return $this->json(['message' => 'Sala została usunięta.']);
    }
}
