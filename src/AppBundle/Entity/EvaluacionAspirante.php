<?php

namespace AppBundle\Entity;

use Doctrine\ORM\Mapping as ORM;
use JMS\Serializer\Annotation\MaxDepth;

/**
 * EvaluacionAspirante
 *
 * @ORM\Table(name="evaluacion_aspirante", indexes={@ORM\Index(name="IDX_A968286D9EB5BF7A", columns={"id_estudiante"}), @ORM\Index(name="IDX_A968286DBAFEA4C", columns={"id_profesor"})})
 * @ORM\Entity
 */
class EvaluacionAspirante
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
     * @ORM\Column(name="consideraciones", type="string", length=500, nullable=false)
     */
    private $consideraciones;

    /**
     * @var integer
     *
     * @ORM\Column(name="prioridad", type="integer", nullable=false)
     */
    private $prioridad;

    /**
     * @var boolean
     *
     * @ORM\Column(name="dictamen", type="boolean", nullable=false)
     */
    private $dictamen;

    /**
     * @var integer
     *
     * @ORM\Column(name="calificacion_entrevista", type="float", nullable=true)
     */
    private $calificacionEntrevista;

    /**
     * @var integer
     *
     * @ORM\Column(name="calificacion_ceneval", type="integer", nullable=true)
     */
    private $calificacionCeneval;

    /**
     * @var integer
     *
     * @ORM\Column(name="calificacion_final", type="float", nullable=true)
     */
    private $calificacionFinal;

    /**
     * @var boolean
     *
     * @ORM\Column(name="entrevista", type="boolean", nullable=true)
     */
    private $entrevista;

    /**
     * @var boolean
     *
     * @ORM\Column(name="coordinador", type="boolean", nullable=false)
     */
    private $coordinador;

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
     * @var \AppBundle\Entity\Profesores
     *
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\Profesores")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_profesor", referencedColumnName="id")
     * })
     */
    private $idProfesor;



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
     * Set consideraciones
     *
     * @param string $consideraciones
     *
     * @return EvaluacionAspirante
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
     * Set prioridad
     *
     * @param integer $prioridad
     *
     * @return EvaluacionAspirante
     */
    public function setPrioridad($prioridad)
    {
        $this->prioridad = $prioridad;
    
        return $this;
    }

    /**
     * Get prioridad
     *
     * @return integer
     */
    public function getPrioridad()
    {
        return $this->prioridad;
    }

    /**
     * Set dictamen
     *
     * @param boolean $dictamen
     *
     * @return EvaluacionAspirante
     */
    public function setDictamen($dictamen)
    {
        $this->dictamen = $dictamen;
    
        return $this;
    }

    /**
     * Get dictamen
     *
     * @return boolean
     */
    public function getDictamen()
    {
        return $this->dictamen;
    }

    /**
     * Set coordinador
     *
     * @param boolean $coordinador
     *
     * @return EvaluacionAspirante
     */
    public function setCoordinador($coordinador)
    {
        $this->coordinador = $coordinador;
    
        return $this;
    }

    /**
     * Get coordinador
     *
     * @return boolean
     */
    public function getCoordinador()
    {
        return $this->coordinador;
    }

    /**
     * Set idEstudiante
     *
     * @param \AppBundle\Entity\Estudiantes $idEstudiante
     *
     * @return EvaluacionAspirante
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
     * Set idProfesor
     *
     * @param \AppBundle\Entity\Profesores $idProfesor
     *
     * @return EvaluacionAspirante
     */
    public function setIdProfesor(\AppBundle\Entity\Profesores $idProfesor = null)
    {
        $this->idProfesor = $idProfesor;
    
        return $this;
    }

    /**
     * Get idProfesor
     *
     * @return \AppBundle\Entity\Profesores
     */
    public function getIdProfesor()
    {
        return $this->idProfesor;
    }

    /**
     * Set calificacionEntrevista
     *
     * @param float $calificacionEntrevista
     *
     * @return EvaluacionAspirante
     */
    public function setCalificacionEntrevista($calificacionEntrevista)
    {
        $this->calificacionEntrevista = $calificacionEntrevista;

        return $this;
    }

    /**
     * Get calificacionEntrevista
     *
     * @return float
     */
    public function getCalificacionEntrevista()
    {
        return $this->calificacionEntrevista;
    }

    /**
     * Set calificacionCeneval
     *
     * @param boolean $calificacionCeneval
     *
     * @return EvaluacionAspirante
     */
    public function setCalificacionCeneval($calificacionCeneval)
    {
        $this->calificacionCeneval = $calificacionCeneval;

        return $this;
    }

    /**
     * Get calificacionCeneval
     *
     * @return string
     */
    public function getCalificacionCeneval()
    {
        return $this->calificacionCeneval;
    }

    /**
     * Set calificacionFinal
     *
     * @param integer $calificacionFinal
     *
     * @return EvaluacionAspirante
     */
    public function setCalificacionFinal($calificacionFinal)
    {
        $this->calificacionFinal = $calificacionFinal;

        return $this;
    }

    /**
     * Get calificacionFinal
     *
     * @return float
     */
    public function getCalificacionFinal()
    {
        return $this->calificacionFinal;
    }

    /**
     * Set entrevista
     *
     * @param string $entrevista
     *
     * @return EvaluacionAspirante
     */
    public function setEntrevista($entrevista)
    {
        $this->entrevista = $entrevista;

        return $this;
    }

    /**
     * Get entrevista
     *
     * @return string
     */
    public function getEntrevista()
    {
        return $this->entrevista;
    }
}
