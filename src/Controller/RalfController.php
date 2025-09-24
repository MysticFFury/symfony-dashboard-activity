<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class RalfController extends AbstractController
{
    #[Route('/ralf', name: 'app_ralf')]
    public function index(): Response
    {
        return $this->render('ralf/index.html.twig', [
            'controller_name' => 'RalfController',
        ]);
    }
}
