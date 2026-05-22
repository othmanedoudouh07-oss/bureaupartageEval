<?php

namespace App\Controller;

use App\Entity\ReservationVelo;
use App\Form\ReservationVeloType;
use App\Repository\ReservationVeloRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/reservation/velo')]
final class ReservationVeloController extends AbstractController
{
    #[Route(name: 'app_reservation_velo_index', methods: ['GET'])]
    public function index(ReservationVeloRepository $reservationVeloRepository): Response
    {
        return $this->render('reservation_velo/index.html.twig', [
            'reservation_velos' => $reservationVeloRepository->findAll(),
        ]);
    }

    #[Route('/new', name: 'app_reservation_velo_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $reservationVelo = new ReservationVelo();
        $form = $this->createForm(ReservationVeloType::class, $reservationVelo);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($reservationVelo);
            $entityManager->flush();

            return $this->redirectToRoute('app_reservation_velo_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('reservation_velo/new.html.twig', [
            'reservation_velo' => $reservationVelo,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_reservation_velo_show', methods: ['GET'])]
    public function show(ReservationVelo $reservationVelo): Response
    {
        return $this->render('reservation_velo/show.html.twig', [
            'reservation_velo' => $reservationVelo,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_reservation_velo_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, ReservationVelo $reservationVelo, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(ReservationVeloType::class, $reservationVelo);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            return $this->redirectToRoute('app_reservation_velo_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('reservation_velo/edit.html.twig', [
            'reservation_velo' => $reservationVelo,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_reservation_velo_delete', methods: ['POST'])]
    public function delete(Request $request, ReservationVelo $reservationVelo, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$reservationVelo->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($reservationVelo);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_reservation_velo_index', [], Response::HTTP_SEE_OTHER);
    }
}
