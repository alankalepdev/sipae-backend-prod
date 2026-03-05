<?php

namespace AppBundle\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * SolicitudesNoAdeudo
 *
 * @ORM\Table(name="solicitudes_no_adeudo", indexes={@ORM\Index(name="IDX_C7BF4B4950BDD1F3", columns={"id_estatus"}), @ORM\Index(name="IDX_C7BF4B499EB5BF7A", columns={"id_estudiante"})})
 * @ORM\Entity
 */
class SolicitudesNoAdeudo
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
     * @ORM\Column(name="fecha", type="datetime", nullable=false)
     */
    private $fecha;

    /**
     * @var boolean
     *
     * @ORM\Column(name="docencia", type="boolean", nullable=false)
     */
    private $docencia;

    /**
     * @var boolean
     *
     * @ORM\Column(name="utic", type="boolean", nullable=false)
     */
    private $utic;

    /**
     * @var boolean
     *
     * @ORM\Column(name="finanzas", type="boolean", nullable=false)
     */
    private $finanzas;

    /**
     * @var boolean
     *
     * @ORM\Column(name="RMS", type="boolean", nullable=false)
     */
    private $rms;

    /**
     * @var boolean
     *
     * @ORM\Column(name="biblioteca", type="boolean", nullable=false)
     */
    private $biblioteca;

    /**
     * @var string
     *
     * @ORM\Column(name="motivo", type="string", length=250, nullable=true)
     */
    private $motivo;

    /**
     * @var \AppBundle\Entity\Estudiantes
     *
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\Estudiantes")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_estudiante", referencedColumnName="id")
     * })
     */
    private $idEstudiante;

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
     * Set fecha
     *
     * @param \DateTime $fecha
     *
     * @return SolicitudesNoAdeudo
     */
    public function setFecha($fecha)
    {
        $this->fecha = $fecha;
    
        return $this;
    }

    /**
     * Get fecha
     *
     * @return \DateTime
     */
    public function getFecha()
    {
        return $this->fecha;
    }

    /**
     * Set docencia
     *
     * @param boolean $docencia
     *
     * @return SolicitudesNoAdeudo
     */
    public function setDocencia($docencia)
    {
        $this->docencia = $docencia;
    
        return $this;
    }

    /**
     * Get docencia
     *
     * @return boolean
     */
    public function getDocencia()
    {
        return $this->docencia;
    }

    /**
     * Set utic
     *
     * @param boolean $utic
     *
     * @return SolicitudesNoAdeudo
     */
    public function setUtic($utic)
    {
        $this->utic = $utic;
    
        return $this;
    }

    /**
     * Get utic
     *
     * @return boolean
     */
    public function getUtic()
    {
        return $this->utic;
    }

    /**
     * Set finanzas
     *
     * @param boolean $finanzas
     *
     * @return SolicitudesNoAdeudo
     */
    public function setFinanzas($finanzas)
    {
        $this->finanzas = $finanzas;
    
        return $this;
    }

    /**
     * Get finanzas
     *
     * @return boolean
     */
    public function getFinanzas()
    {
        return $this->finanzas;
    }

    /**
     * Set rms
     *
     * @param boolean $rms
     *
     * @return SolicitudesNoAdeudo
     */
    public function setRms($rms)
    {
        $this->rms = $rms;
    
        return $this;
    }

    /**
     * Get rms
     *
     * @return boolean
     */
    public function getRms()
    {
        return $this->rms;
    }

    /**
     * Set biblioteca
     *
     * @param boolean $biblioteca
     *
     * @return SolicitudesNoAdeudo
     */
    public function setBiblioteca($biblioteca)
    {
        $this->biblioteca = $biblioteca;
    
        return $this;
    }

    /**
     * Get biblioteca
     *
     * @return boolean
     */
    public function getBiblioteca()
    {
        return $this->biblioteca;
    }

    /**
     * Set motivo
     *
     * @param string $motivo
     *
     * @return SolicitudesNoAdeudo
     */
    public function setMotivo($motivo)
    {
        $this->motivo = $motivo;
    
        return $this;
    }

    /**
     * Get motivo
     *
     * @return string
     */
    public function getMotivo()
    {
        return $this->motivo;
    }

    /**
     * Set idEstudiante
     *
     * @param \AppBundle\Entity\Estudiantes $idEstudiante
     *
     * @return SolicitudesNoAdeudo
     */
    public function setIdEstudiante(\AppBundle\Entity\Estudiantes $idEstudiante = null)
    {
        $this->idEstudiante = $idEstudiante;
    
        return $this;
    }

    /**
     * Get idEstudiante
     *
     * @return \AppBundle\Entity\Estudiantes
     */
    public function getIdEstudiante()
    {
        return $this->idEstudiante;
    }

    /**
     * Set idEstatus
     *
     * @param \AppBundle\Entity\CatEstatusCatalogos $idEstatus
     *
     * @return SolicitudesNoAdeudo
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
}
