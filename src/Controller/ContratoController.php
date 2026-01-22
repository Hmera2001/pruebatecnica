<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class ContratoController extends AbstractController
{
    #[Route('/contrato', name: 'app_contrato')]
    public function index(): Response
    {
        return $this->render('contrato/index.html.twig', [
            'controller_name' => 'ContratoController',
        ]);
    }
}
