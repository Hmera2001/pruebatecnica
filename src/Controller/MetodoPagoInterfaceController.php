<?php

namespace App\Controller;

use Symfony\Component\HttpFoundation\JsonResponse;
use App\service\serviceCuotas;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\DependencyInjection\Loader\Configurator\App;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class MetodoPagoInterfaceController extends AbstractController
{
    
    #[Route('/metodo/pago/interface', name: 'app_metodo_pago_interface', methods: ['POST'])]
    public function procersar(Request $request): Response
    {   
        $data = json_decode($request->getContent(), true);

        $metodoPago = match ($data['metodo_pago']) {
            'pay_online' => new \App\pagosInterface\PayOnlineInterface(),
            'paypal' => new \App\pagosInterface\PaypalInterface(),
            default => throw new \InvalidArgumentException('Método de pago no válido'),
        };
        $serviceCuotas = new serviceCuotas($metodoPago);
        $montoAPagar = $serviceCuotas->procesarCuota(
            $data['monto_cuota'],
            $data['monto_faltante'],
            $data['monto_total']
        );
        return $this->render('metodo_pago_interface/index.html.twig', [
            'controller_name' => 'MetodoPagoInterfaceController',
        ]);
    }
 
}
