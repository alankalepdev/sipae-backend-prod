<?php

namespace AppBundle\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * Convenios
 *
 * @ORM\Table(name="convenios", indexes={@ORM\Index(name="IDX_6A9A1DF050BDD1F3", columns={"id_estatus"}), @ORM\Index(name="IDX_6A9A1DF0EF433A34", columns={"id_institucion"}), @ORM\Index(name="IDX_6A9A1DF0FB0D0145", columns={"id_tipo_convenio"}), @ORM\Index(name="IDX_6A9A1DF07D4F281C", columns={"id_alcance"}), @ORM\Index(name="IDX_6A9A1DF06D946C05", columns={"id_sector"})})
 * @ORM\Entity
 */
class Convenios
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
     * @ORM\Column(name="descripcion", type="string", length=500, nullable=false)
     */
    private $descripcion;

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
     * @var boolean
     *
     * @ORM\Column(name="aplica_fecha_fin", type="boolean", nullable=true)
     */
    private $aplicaFechaFin;

    /**
     * @var string
     *
     * @ORM\Column(name="detalles", type="string", length=500, nullable=false)
     */
    private $detalles;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="ultima_actualizacion", type="datetime", nullable=false)
     */
    private $ultimaActualizacion;

    /**
     * @var \AppBundle\Entity\Instituciones
     *
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\Instituciones")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_institucion", referencedColumnName="id")
     * })
     */
    private $idInstitucion;

    /**
     * @var \AppBundle\Entity\CatTipoConvenio
     *
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\CatTipoConvenio")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_tipo_convenio", referencedColumnName="id")
     * })
     */
    private $idTipoConvenio;

    /**
     * @var \AppBundle\Entity\CatAlcanceConvenio
     *
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\CatAlcanceConvenio")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_alcance", referencedColumnName="id")
     * })
     */
    private $idAlcance;

    /**
     * @var \AppBundle\Entity\CatSector
     *
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\CatSector")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_sector", referencedColumnName="id")
     * })
     */
    private $idSector;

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
     * Get id
     *
     * @return integer
     */
    public function getId()
    {
        return $this->id;
    }

    /**
     * Set descripcion
     *
     * @param string $descripcion
     *
     * @return Convenios
     */
    public function setDescripcion($descripcion)
    {
        $this->descripcion = $descripcion;
    
        return $this;
    }

    /**
     * Get descripcion
     *
     * @return string
     */
    public function getDescripcion()
    {
        return $this->descripcion;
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
     * Set detalles
     *
     * @param string $detalles
     *
     * @return Convenios
     */
    public function setDetalles($detalles)
    {
        $this->detalles = $detalles;
    
        return $this;
    }

    /**
     * Get detalles
     *
     * @return string
     */
    public function getDetalles()
    {
        return $this->detalles;
    }

    /**
     * Set ultimaActualizacion
     *
     * @param \DateTime $ultimaActualizacion
     *
     * @return Convenios
     */
    public function setUltimaActualizacion($ultimaActualizacion)
    {
        $this->ultimaActualizacion = $ultimaActualizacion;
    
        return $this;
    }

    /**
     * Get ultimaActualizacion
     *
     * @return \DateTime
     */
    public function getUltimaActualizacion()
    {
        return $this->ultimaActualizacion;
    }

    /**
     * Set idInstitucion
     *
     * @param \AppBundle\Entity\Instituciones $idInstitucion
     *
     * @return Convenios
     */
    public function setIdInstitucion(\AppBundle\Entity\Instituciones $idInstitucion = null)
    {
        $this->idInstitucion = $idInstitucion;
    
        return $this;
    }

    /**
     * Get idInstitucion
     *
     * @return \AppBundle\Entity\Instituciones
     */
    public function getIdInstitucion()
    {
        return $this->idInstitucion;
    }

    /**
     * Set idTipoConvenio
     *
     * @param \AppBundle\Entity\CatTipoConvenio $idTipoConvenio
     *
     * @return Convenios
     */
    public function setIdTipoConvenio(\AppBundle\Entity\CatTipoConvenio $idTipoConvenio = null)
    {
        $this->idTipoConvenio = $idTipoConvenio;
    
        return $this;
    }

    /**
     * Get idTipoConvenio
     *
     * @return \AppBundle\Entity\CatTipoConvenio
     */
    public function getIdTipoConvenio()
    {
        return $this->idTipoConvenio;
    }

    /**
     * Set idAlcance
     *
     * @param \AppBundle\Entity\CatAlcanceConvenio $idAlcance
     *
     * @return Convenios
     */
    public function setIdAlcance(\AppBundle\Entity\CatAlcanceConvenio $idAlcance = null)
    {
        $this->idAlcance = $idAlcance;
    
        return $this;
    }

    /**
     * Get idAlcance
     *
     * @return \AppBundle\Entity\CatAlcanceConvenio
     */
    public function getIdAlcance()
    {
        return $this->idAlcance;
    }

    /**
     * Set idSector
     *
     * @param \AppBundle\Entity\CatSector $idSector
     *
     * @return Convenios
     */
    public function setIdSector(\AppBundle\Entity\CatSector $idSector = null)
    {
        $this->idSector = $idSector;
    
        return $this;
    }

    /**
     * Get idSector
     *
     * @return \AppBundle\Entity\CatSector
     */
    public function getIdSector()
    {
        return $this->idSector;
    }

    /**
     * Set idEstatus
     *
     * @param \AppBundle\Entity\CatEstatusCatalogos $idEstatus
     *
     * @return Convenios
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
     * Set aplicaFechaFin
     *
     * @param boolean $aplicaFechaFin
     *
     * @return Convenios
     */
    public function setAplicaFechaFin($aplicaFechaFin)
    {
        $this->aplicaFechaFin = $aplicaFechaFin;

        return $this;
    }

    /**
     * Get aplicaFechaFin
     *
     * @return boolean
     */
    public function getAplicaFechaFin()
    {
        return $this->aplicaFechaFin;
    }
}
