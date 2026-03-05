<?php

namespace AppBundle\Entity;

use Doctrine\ORM\Mapping as ORM;
use JMS\Serializer\Annotation\MaxDepth;

/**
 * PracticasProfesionales
 *
 * @ORM\Table(name="practicas_profesionales", indexes={@ORM\Index(name="IDX_1977372316E7C0E7", columns={"id_solicitud"}), @ORM\Index(name="IDX_19773723AD8B6D9D", columns={"id_periodo"})})
 * @ORM\Entity
 */
class PracticasProfesionales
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
     * @ORM\Column(name="embajada", type="string", length=50, nullable=false)
     */
    private $embajada;

    /**
     * @var string
     *
     * @ORM\Column(name="fecha_envio_resolucion", type="string", length=50, nullable=false)
     */
    private $fechaEnvioResolucion;

    /**
     * @var string
     *
     * @ORM\Column(name="respuestas", type="string", length=50, nullable=false)
     */
    private $respuestas;

    /**
     * @var string
     *
     * @ORM\Column(name="calendario", type="string", length=50, nullable=false)
     */
    private $calendario;

    /**
     * @var string
     *
     * @ORM\Column(name="observaciones", type="string", length=500, nullable=false)
     */
    private $observaciones;

    /**
     * @var string
     *
     * @ORM\Column(name="representacion", type="string", length=50, nullable=false)
     */
    private $representacion;

    /**
     * @var \AppBundle\Entity\SolicitudServicio
     *
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\SolicitudServicio")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_solicitud", referencedColumnName="id")
     * })
     */
    private $idSolicitud;

    /**
     * @var \AppBundle\Entity\PeriodoEscolar
     * @MaxDepth(3)
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\PeriodoEscolar")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_periodo", referencedColumnName="id")
     * })
     */
    private $idPeriodo;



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
     * Set embajada
     *
     * @param string $embajada
     *
     * @return PracticasProfesionales
     */
    public function setEmbajada($embajada)
    {
        $this->embajada = $embajada;
    
        return $this;
    }

    /**
     * Get embajada
     *
     * @return string
     */
    public function getEmbajada()
    {
        return $this->embajada;
    }

    /**
     * Set fechaEnvioResolucion
     *
     * @param string $fechaEnvioResolucion
     *
     * @return PracticasProfesionales
     */
    public function setFechaEnvioResolucion($fechaEnvioResolucion)
    {
        $this->fechaEnvioResolucion = $fechaEnvioResolucion;
    
        return $this;
    }

    /**
     * Get fechaEnvioResolucion
     *
     * @return string
     */
    public function getFechaEnvioResolucion()
    {
        return $this->fechaEnvioResolucion;
    }

    /**
     * Set respuestas
     *
     * @param string $respuestas
     *
     * @return PracticasProfesionales
     */
    public function setRespuestas($respuestas)
    {
        $this->respuestas = $respuestas;
    
        return $this;
    }

    /**
     * Get respuestas
     *
     * @return string
     */
    public function getRespuestas()
    {
        return $this->respuestas;
    }

    /**
     * Set calendario
     *
     * @param string $calendario
     *
     * @return PracticasProfesionales
     */
    public function setCalendario($calendario)
    {
        $this->calendario = $calendario;
    
        return $this;
    }

    /**
     * Get calendario
     *
     * @return string
     */
    public function getCalendario()
    {
        return $this->calendario;
    }

    /**
     * Set observaciones
     *
     * @param string $observaciones
     *
     * @return PracticasProfesionales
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
     * Set representacion
     *
     * @param string $representacion
     *
     * @return PracticasProfesionales
     */
    public function setRepresentacion($representacion)
    {
        $this->representacion = $representacion;
    
        return $this;
    }

    /**
     * Get representacion
     *
     * @return string
     */
    public function getRepresentacion()
    {
        return $this->representacion;
    }

    /**
     * Set idSolicitud
     *
     * @param \AppBundle\Entity\SolicitudServicio $idSolicitud
     *
     * @return PracticasProfesionales
     */
    public function setIdSolicitud(\AppBundle\Entity\SolicitudServicio $idSolicitud = null)
    {
        $this->idSolicitud = $idSolicitud;
    
        return $this;
    }

    /**
     * Get idSolicitud
     *
     * @return \AppBundle\Entity\SolicitudServicio
     */
    public function getIdSolicitud()
    {
        return $this->idSolicitud;
    }

    /**
     * Set idPeriodo
     *
     * @param \AppBundle\Entity\PeriodoEscolar $idPeriodo
     *
     * @return PracticasProfesionales
     */
    public function setIdPeriodo(\AppBundle\Entity\PeriodoEscolar $idPeriodo = null)
    {
        $this->idPeriodo = $idPeriodo;
    
        return $this;
    }

    /**
     * Get idPeriodo
     *
     * @return \AppBundle\Entity\PeriodoEscolar
     */
    public function getIdPeriodo()
    {
        return $this->idPeriodo;
    }
}
