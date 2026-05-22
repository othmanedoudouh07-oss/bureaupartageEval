<?php

namespace App\Controller;

use App\Repository\VeloRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class VeloController extends AbstractController
{
    #[Route('/velo', name: 'app_velo')]
    public function index(VeloRepository $veloRepository): Response
    {
        return $this->render('velo/index.html.twig', [
            'velo' => $veloRepository->findAll(),
        ]);
    }

}
