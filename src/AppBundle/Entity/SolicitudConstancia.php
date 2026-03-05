<?php

namespace AppBundle\Entity;

use Doctrine\ORM\Mapping as ORM;
use JMS\Serializer\Annotation\MaxDepth;

/**
 * SolicitudConstancia
 *
 * @ORM\Table(name="solicitud_constancia", indexes={@ORM\Index(name="IDX_94EBE9DB50BDD1F3", columns={"id_estatus"}), @ORM\Index(name="IDX_94EBE9DB11BA45AC", columns={"id_tipo_constancia"}), @ORM\Index(name="IDX_94EBE9DB11BA45AX", columns={"id_estudiante"})})
 * @ORM\Entity
 */
class SolicitudConstancia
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
     * @ORM\Column(name="dirigida", type="string", length=500, nullable=false)
     */
    private $dirigida;

    /**
     * @var string
     *
     * @ORM\Column(name="proposito", type="string", length=3000, nullable=false)
     */
    private $proposito;

    /**
     * @var string
     *
     * @ORM\Column(name="consideraciones", type="string", length=3000, nullable=false)
     */
    private $consideraciones;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="fecha_creacion", type="datetime", nullable=false)
     */
    private $fechaCreacion;

    /**
     * @var string
     *
     * @ORM\Column(name="constancia", type="string", length=255, nullable=true)
     */
    private $constancia;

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
     * @var \AppBundle\Entity\CatTipoConstancia
     *
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\CatTipoConstancia")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_tipo_constancia", referencedColumnName="id")
     * })
     */
    private $idTipoConstancia;

    /**
     * @var \AppBundle\Entity\Estudiantes
     * @MaxDepth(3)
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\Estudiantes")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_estudiante", referencedColumnName="id")
     * })
     */
    private $idEstudiante;

    /**
     * @var string
     *
     * @ORM\Column(name="html", type="text", length=-1, nullable=true)
     */
    private $html;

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
     * Set dirigida
     *
     * @param string $dirigida
     *
     * @return SolicitudConstancia
     */
    public function setDirigida($dirigida)
    {
        $this->dirigida = $dirigida;
    
        return $this;
    }

    /**
     * Get dirigida
     *
     * @return string
     */
    public function getDirigida()
    {
        return $this->dirigida;
    }

    /**
     * Set proposito
     *
     * @param string $proposito
     *
     * @return SolicitudConstancia
     */
    public function setProposito($proposito)
    {
        $this->proposito = $proposito;
    
        return $this;
    }

    /**
     * Get proposito
     *
     * @return string
     */
    public function getProposito()
    {
        return $this->proposito;
    }

    /**
     * Set consideraciones
     *
     * @param string $consideraciones
     *
     * @return SolicitudConstancia
     */
    public function setConsideraciones($consideraciones)
    {
        $this->consideraciones = $consideraciones;
    
        return $this;
    }

    /**
     * Get consideraciones
     *
     * @return string
     */
    public function getConsideraciones()
    {
        return $this->consideraciones;
    }

    /**
     * Set fechaCreacion
     *
     * @param \DateTime $fechaCreacion
     *
     * @return SolicitudConstancia
     */
    public function setFechaCreacion($fechaCreacion)
    {
        $this->fechaCreacion = $fechaCreacion;
    
        return $this;
    }

    /**
     * Get fechaCreacion
     *
     * @return \DateTime
     */
    public function getFechaCreacion()
    {
        return $this->fechaCreacion;
    }

    /**
     * Set constancia
     *
     * @param string $constancia
     *
     * @return SolicitudConstancia
     */
    public function setConstancia($constancia)
    {
        $this->constancia = $constancia;
    
        return $this;
    }

    /**
     * Get constancia
     *
     * @return string
     */
    public function getConstancia()
    {
        return $this->constancia;
    }

    /**
     * Set idEstatus
     *
     * @param \AppBundle\Entity\CatEstatusCatalogos $idEstatus
     *
     * @return SolicitudConstancia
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
     * Set idTipoConstancia
     *
     * @param \AppBundle\Entity\CatTipoConstancia $idTipoConstancia
     *
     * @return SolicitudConstancia
     */
    public function setIdTipoConstancia(\AppBundle\Entity\CatTipoConstancia $idTipoConstancia = null)
    {
        $this->idTipoConstancia = $idTipoConstancia;
    
        return $this;
    }

    /**
     * Get idTipoConstancia
     *
     * @return \AppBundle\Entity\CatTipoConstancia
     */
    public function getIdTipoConstancia()
    {
        return $this->idTipoConstancia;
    }

    /**
     * Set idEstudiante
     *
     * @param \AppBundle\Entity\Estudiantes $idEstudiante
     *
     * @return SolicitudConstancia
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
     * Set html
     *
     * @param string $html
     *
     * @return SolicitudConstancia
     */
    public function setHtml($html)
    {
        $this->html = $html;

        return $this;
    }

    /**
     * Get cuerpo
     *
     * @return html
     */
    public function getHtml()
    {
        return $this->html;
    }
}
