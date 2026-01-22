<?php

namespace App\Entity;

use App\Repository\ContratoRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ContratoRepository::class)]
class Contrato
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column]
    private ?int $numero = null;

    #[ORM\Column]
    private ?\DateTime $fechaContrato = null;

    #[ORM\Column(length: 255)]
    private ?string $metodoPago = null;

    #[ORM\Column]
    private ?int $numCuotas = null;

    /**
     * @var Collection<int, Factura>
     */
    #[ORM\OneToMany(targetEntity: Factura::class, mappedBy: 'contrato')]
    private Collection $facturas;

    #[ORM\Column]
    private ?float $montoPagoTotal = null;

    #[ORM\Column]
    private ?float $montoRestante = null;

    public function __construct()
    {
        $this->facturas = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNumero(): ?int
    {
        return $this->numero;
    }

    public function setNumero(int $numero): static
    {
        $this->numero = $numero;

        return $this;
    }

    public function getFechaContrato(): ?\DateTime
    {
        return $this->fechaContrato;
    }

    public function setFechaContrato(\DateTime $fechaContrato): static
    {
        $this->fechaContrato = $fechaContrato;

        return $this;
    }

    public function getMetodoPago(): ?string
    {
        return $this->metodoPago;
    }

    public function setMetodoPago(string $metodoPago): static
    {
        $this->metodoPago = $metodoPago;

        return $this;
    }

    public function getNumCuotas(): ?int
    {
        return $this->numCuotas;
    }

    public function setNumCuotas(int $numCuotas): static
    {
        $this->numCuotas = $numCuotas;

        return $this;
    }

    /**
     * @return Collection<int, Factura>
     */
    public function getFacturas(): Collection
    {
        return $this->facturas;
    }

    public function addFactura(Factura $factura): static
    {
        if (!$this->facturas->contains($factura)) {
            $this->facturas->add($factura);
            $factura->setContrato($this);
        }

        return $this;
    }

    public function removeFactura(Factura $factura): static
    {
        if ($this->facturas->removeElement($factura)) {
            // set the owning side to null (unless already changed)
            if ($factura->getContrato() === $this) {
                $factura->setContrato(null);
            }
        }

        return $this;
    }

    public function getMontoPagoTotal(): ?float
    {
        return $this->montoPagoTotal;
    }

    public function setMontoPagoTotal(float $montoPagoTotal): static
    {
        $this->montoPagoTotal = $montoPagoTotal;

        return $this;
    }

    public function getMontoRestante(): ?float
    {
        return $this->montoRestante;
    }

    public function setMontoRestante(float $montoRestante): static
    {
        $this->montoRestante = $montoRestante;

        return $this;
    }
}
