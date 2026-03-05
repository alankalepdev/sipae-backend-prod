<?php

namespace AppBundle\Entity;

use Doctrine\ORM\Mapping as ORM;
use JMS\Serializer\Annotation\MaxDepth;

/**
 * ReportesBimestrales
 *
 * @ORM\Table(name="reportes_bimestrales", indexes={@ORM\Index(name="IDX_7B04AF0D50BDD1A8", columns={"id_servicio_social"}), @ORM\Index(name="IDX_7B04AF0DCD713779", columns={"id_estatus"}), @ORM\Index(name="IDX_8B04AF5DCD713819", columns={"id_documento_servicio_social"})})
 * @ORM\Entity
 */
class ReportesBimestrales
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
     * @var integer
     *
     * @ORM\Column(name="horas", type="integer", nullable=true)
     */
    private $horas;

    /**
     * @var string
     *
     * @ORM\Column(name="actividades_realizadas", type="string", length=2000, nullable=true)
     */
    private $actividadesRealizadas;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="fecha_inicio", type="datetime", nullable=true)
     */
    private $fechaInicio;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="fecha_fin", type="datetime", nullable=true)
     */
    private $fechaFin;

    /**
     * @var string
     *
     * @ORM\Column(name="observaciones", type="string", length=2000, nullable=true)
     */
    private $observaciones;

    /**
     * @var \AppBundle\Entity\ServiciosSociales
     * @MaxDepth(4)
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\ServiciosSociales")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_servicio_social", referencedColumnName="id")
     * })
     */
    private $idServicioSocial;

    /**
     * @var \AppBundle\Entity\CatEstatusCatalogos
     *
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\CatEstatusCatalogos")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_estatus", referencedColumnName="id")
     * })
     */
    private $idEstatus;

    /**
     * @var \AppBundle\Entity\DocumentosServicioSocial
     *
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\DocumentosServicioSocial")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_documento_servicio_social", referencedColumnName="id")
     * })
     */
    private $idDocumentoServicioSocial;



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
     * Set horas
     *
     * @param integer $horas
     *
     * @return ReportesBimestrales
     */
    public function setHoras($horas)
    {
        $this->horas = $horas;
    
        return $this;
    }

    /**
     * Get horas
     *
     * @return integer
     */
    public function getHoras()
    {
        return $this->horas;
    }

    /**
     * Set actividadesRealizadas
     *
     * @param string $actividadesRealizadas
     *
     * @return ReportesBimestrales
     */
    public function setActividadesRealizadas($actividadesRealizadas)
    {
        $this->actividadesRealizadas = $actividadesRealizadas;
    
        return $this;
    }

    /**
     * Get actividadesRealizadas
     *
     * @return string
     */
    public function getActividadesRealizadas()
    {
        return $this->actividadesRealizadas;
    }

    /**
     * Set observaciones
     *
     * @param string $observaciones
     *
     * @return ReportesBimestrales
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
     * Set fechaInicio
     *
     * @param \DateTime $fechaInicio
     *
     * @return Convenios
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
     * @return Convenios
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
     * Set idServicioSocial
     *
     * @param \AppBundle\Entity\ServiciosSociales $idServicioSocial
     *
     * @return ReportesBimestrales
     */
    public function setIdServicioSocial(\AppBundle\Entity\ServiciosSociales $idServicioSocial = null)
    {
        $this->idServicioSocial = $idServicioSocial;
    
        return $this;
    }

    /**
     * Get idServicioSocial
     *
     * @return \AppBundle\Entity\ServiciosSociales
     */
    public function getIdServicioSocial()
    {
        return $this->idServicioSocial;
    }

    /**
     * Set idEstatus
     *
     * @param \AppBundle\Entity\CatEstatusCatalogos $idEstatus
     *
     * @return ReportesBimestrales
     */
    public function setIdEstatus(\AppBundle\Entity\CatEstatusCatalogos $idEstatus = null)
    {
        $this->idEstatus = $idEstatus;

        return $this;
    }

    /**
     * Get idEstatus
     *
     * @return \AppBundle\Entity\CatEstatusCatalogos
     */
    public function getIdEstatus()
    {
        return $this->idEstatus;
    }


    /**
     * Set idDocumentoServicioSocial
     *
     * @param \AppBundle\Entity\DocumentosServicioSocial $idDocumentoServicioSocial
     *
     * @return ReportesBimestrales
     */
    public function setIdDocumentoServicioSocial(\AppBundle\Entity\DocumentosServicioSocial $idDocumentoServicioSocial = null)
    {
        $this->idDocumentoServicioSocial = $idDocumentoServicioSocial;

        return $this;
    }

    /**
     * Get idDocumentoServicioSocial
     *
     * @return \AppBundle\Entity\DocumentosServicioSocial
     */
    public function getIdDocumentoServicioSocial()
    {
        return $this->idDocumentoServicioSocial;
    }
}
