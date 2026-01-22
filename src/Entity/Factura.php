<?php

namespace App\Entity;

use App\Repository\FacturaRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: FacturaRepository::class)]
class Factura
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column]
    private ?float $pago = null;

    #[ORM\Column]
    private ?int $numCuotaPagada = null;

    #[ORM\Column]
    private ?\DateTime $fechaPago = null;

    #[ORM\ManyToOne(inversedBy: 'facturas')]
    private ?Contrato $contrato = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getPago(): ?float
    {
        return $this->pago;
    }

    public function setPago(float $pago): static
    {
        $this->pago = $pago;

        return $this;
    }

    public function getNumCuotaPagada(): ?int
    {
        return $this->numCuotaPagada;
    }

    public function setNumCuotaPagada(int $numCuotaPagada): static
    {
        $this->numCuotaPagada = $numCuotaPagada;

        return $this;
    }

    public function getFechaPago(): ?\DateTime
    {
        return $this->fechaPago;
    }

    public function setFechaPago(\DateTime $fechaPago): static
    {
        $this->fechaPago = $fechaPago;

        return $this;
    }

    public function getContrato(): ?Contrato
    {
        return $this->contrato;
    }

    public function setContrato(?Contrato $contrato): static
    {
        $this->contrato = $contrato;

        return $this;
    }
}
