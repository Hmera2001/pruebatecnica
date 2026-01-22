<?php

use App\pagosInterface\MetodoPagoInterface;

class serviceCuotas
{
    private MetodoPagoInterface $metodoPago;

    public function __construct(MetodoPagoInterface $metodoPago)
    {
        $this->metodoPago = $metodoPago;
    }

    public function procesarCuota(float $montoCuota, float $montoFaltante, float $montoTotal): float
    {
        $interes = $this->metodoPago->calcularInteres($montoFaltante);
        $tarifa = $this->metodoPago->calcularTarifaPago($montoTotal);
        $montoAPagar = $montoCuota + $interes + $tarifa;

        return $montoAPagar;
    }
}