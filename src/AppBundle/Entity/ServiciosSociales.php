<?php

namespace AppBundle\Entity;

use Doctrine\ORM\Mapping as ORM;
use JMS\Serializer\Annotation\MaxDepth;

/**
 * ServiciosSociales
 *
 * @ORM\Table(name="servicios_sociales", indexes={@ORM\Index(name="IDX_BE9C3892D23F6540", columns={"id_solicitud_servicio"})})
 * @ORM\Entity
 */
class ServiciosSociales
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
     * @var string
     *
     * @ORM\Column(name="proyecto", type="string", length=2000, nullable=false)
     */
    private $proyecto;

    /**
     * @var string
     *
     * @ORM\Column(name="actividades", type="string", length=2000, nullable=false)
     */
    private $actividades;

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
     * @ORM\Column(name="resoluciones", type="string", length=2000, nullable=false)
     */
    private $resoluciones;

    /**
     * @var string
     *
     * @ORM\Column(name="area", type="string", length=2000, nullable=true)
     */
    private $area;

    /**
     * @var string
     *
     * @ORM\Column(name="observaciones", type="string", length=2000, nullable=false)
     */
    private $observaciones;

    /**
     * @var \AppBundle\Entity\SolicitudServicio
     * @MaxDepth(3)
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\SolicitudServicio")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_solicitud_servicio", referencedColumnName="id")
     * })
     */
    private $idSolicitudServicio;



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
     * Set proyecto
     *
     * @param string $proyecto
     *
     * @return ServiciosSociales
     */
    public function setProyecto($proyecto)
    {
        $this->proyecto = $proyecto;
    
        return $this;
    }

    /**
     * Get proyecto
     *
     * @return string
     */
    public function getProyecto()
    {
        return $this->proyecto;
    }

    /**
     * Set actividades
     *
     * @param string $actividades
     *
     * @return ServiciosSociales
     */
    public function setActividades($actividades)
    {
        $this->actividades = $actividades;
    
        return $this;
    }

    /**
     * Get actividades
     *
     * @return string
     */
    public function getActividades()
    {
        return $this->actividades;
    }

    /**
     * Set fechaInicio
     *
     * @param \DateTime $fechaInicio
     *
     * @return ServiciosSociales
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
     * @return ServiciosSociales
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
     * Set resoluciones
     *
     * @param string $resoluciones
     *
     * @return ServiciosSociales
     */
    public function setResoluciones($resoluciones)
    {
        $this->resoluciones = $resoluciones;
    
        return $this;
    }

    /**
     * Get resoluciones
     *
     * @return string
     */
    public function getResoluciones()
    {
        return $this->resoluciones;
    }

    /**
     * Set area
     *
     * @param string $area
     *
     * @return ServiciosSociales
     */
    public function setArea($area)
    {
        $this->area = $area;

        return $this;
    }

    /**
     * Get area
     *
     * @return string
     */
    public function getArea()
    {
        return $this->area;
    }

    /**
     * Set observaciones
     *
     * @param string $observaciones
     *
     * @return ServiciosSociales
     */
    public function setObservaciones($observaciones)
    {
        $this->observaciones = $observaciones;
    
        return $this;
    }

    /**
     * Get observaciones
     *
     * @return string
     */
    public function getObservaciones()
    {
        return $this->observaciones;
    }

    /**
     * Set idSolicitudServicio
     *
     * @param \AppBundle\Entity\SolicitudServicio $idSolicitudServicio
     *
     * @return ServiciosSociales
     */
    public function setIdSolicitudServicio(\AppBundle\Entity\SolicitudServicio $idSolicitudServicio = null)
    {
        $this->idSolicitudServicio = $idSolicitudServicio;
    
        return $this;
    }

    /**
     * Get idSolicitudServicio
     *
     * @return \AppBundle\Entity\SolicitudServicio
     */
    public function getIdSolicitudServicio()
    {
        return $this->idSolicitudServicio;
    }
}
