<?php

namespace AppBundle\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * ProrrogaEstudiante
 *
 * @ORM\Table(name="prorroga_estudiante", indexes={@ORM\Index(name="IDX_4CCB7899EB5BF7A", columns={"id_pago_estudiante"})})
 * @ORM\Entity
 */
class ProrrogaEstudiante
{
    /**
     * @var integer
     *
     * @ORM\Column(name="id", type="integer")
     * @ORM\Id
     * @ORM\GeneratedValue(strategy="AUTO")
     */
    private $id;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="fecha_inicio", type="datetime", nullable=false)
     */
    private $fechaInicio;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="fecha_fin", type="datetime", nullable=false)
     */
    private $fechaFin;

    /**
     * @var string
     *
     * @ORM\Column(name="cantidad_liquidada", type="string", length=50, nullable=false)
     */
    private $cantidadLiquidada;

    /**
     * @var string
     *
     * @ORM\Column(name="cantidad_pendiente", type="string", length=50, nullable=false)
     */
    private $cantidadPendiente;

    /**
     * @var \AppBundle\Entity\PagosEstudiante
     *
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\PagosEstudiante")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_pago_estudiante", referencedColumnName="id")
     * })
     */
    private $idPagoEstudiante;



    /**
     * Get id
     *
     * @return integer
     */
    public function getId()
    {
        return $this->id;
    }

    /**
     * Set fechaInicio
     *
     * @param \DateTime $fechaInicio
     *
     * @return ProrrogaEstudiante
     */
    public function setFechaInicio($fechaInicio)
    {
        $this->fechaInicio = $fechaInicio;
    
        return $this;
    }

    /**
     * Get fechaInicio
     *
     * @return \DateTime
     */
    public function getFechaInicio()
    {
        return $this->fechaInicio;
    }

    /**
     * Set fechaFin
     *
     * @param \DateTime $fechaFin
     *
     * @return ProrrogaEstudiante
     */
    public function setFechaFin($fechaFin)
    {
        $this->fechaFin = $fechaFin;
    
        return $this;
    }

    /**
     * Get fechaFin
     *
     * @return \DateTime
     */
    public function getFechaFin()
    {
        return $this->fechaFin;
    }

    /**
     * Set cantidadLiquidada
     *
     * @param string $cantidadLiquidada
     *
     * @return ProrrogaEstudiante
     */
    public function setCantidadLiquidada($cantidadLiquidada)
    {
        $this->cantidadLiquidada = $cantidadLiquidada;
    
        return $this;
    }

    /**
     * Get cantidadLiquidada
     *
     * @return string
     */
    public function getCantidadLiquidada()
    {
        return $this->cantidadLiquidada;
    }

    /**
     * Set cantidadPendiente
     *
     * @param string $cantidadPendiente
     *
     * @return ProrrogaEstudiante
     */
    public function setCantidadPendiente($cantidadPendiente)
    {
        $this->cantidadPendiente = $cantidadPendiente;
    
        return $this;
    }

    /**
     * Get cantidadPendiente
     *
     * @return string
     */
    public function getCantidadPendiente()
    {
        return $this->cantidadPendiente;
    }

    /**
     * Set idPagoEstudiante
     *
     * @param \AppBundle\Entity\PagosEstudiante $idPagoEstudiante
     *
     * @return ProrrogaEstudiante
     */
    public function setIdPagoEstudiante(\AppBundle\Entity\PagosEstudiante $idPagoEstudiante = null)
    {
        $this->idPagoEstudiante = $idPagoEstudiante;
    
        return $this;
    }

    /**
     * Get idPagoEstudiante
     *
     * @return \AppBundle\Entity\PagosEstudiante
     */
    public function getIdPagoEstudiante()
    {
        return $this->idPagoEstudiante;
    }
}
