<?php
namespace App\pagosInterface;

class PaypalInterface implements MetodoPagoInterface
{

    public function calcularInteres(float $montoFaltante): float
    {
        return $montoFaltante * 0.01;
    }
    public function calcularTarifaPago(float $montoTotal): float
    {
        return $montoTotal * 0.02;
    }
}