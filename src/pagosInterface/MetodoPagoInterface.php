<?php

namespace App\pagosInterface;


interface MetodoPagoInterface
{

    public function calcularInteres(float $montoFaltante): float;
    public function calcularTarifaPago(float $montoTotal): float;

}