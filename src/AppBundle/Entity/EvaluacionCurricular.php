<?php

namespace AppBundle\Entity;

use Doctrine\ORM\Mapping as ORM;
use JMS\Serializer\Annotation\MaxDepth;

/**
 * EvaluacionCurricular
 *
 * @ORM\Table(name="evaluacion_curricular", indexes={@ORM\Index(name="IDX_ED20AAC49EB5BF7A", columns={"id_estudiante"}), @ORM\Index(name="IDX_ED20AAC4BAFEA4C", columns={"id_profesor"})})
 * @ORM\Entity
 */
class EvaluacionCurricular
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
     * @var boolean
     *
     * @ORM\Column(name="dictamen", type="boolean", nullable=false)
     */
    private $dictamen;

    /**
     * @var boolean
     *
     * @ORM\Column(name="coordinador", type="boolean", nullable=false)
     */
    private $coordinador;

    /**
     * @var integer
     *
     * @ORM\Column(name="calificacion_ensayo", type="float", nullable=true)
     */
    private $calificacionEnsayo;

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
     * @var \AppBundle\Entity\Profesores
     * @MaxDepth(3)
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
     * @return EvaluacionCurricular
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
     * Set dictamen
     *
     * @param boolean $dictamen
     *
     * @return EvaluacionCurricular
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
     * Set calificacionEnsayo
     *
     * @param float $calificacionEnsayo
     *
     * @return EvaluacionCurricular
     */
    public function setCalificacionEnsayo($calificacionEnsayo)
    {
        $this->calificacionEnsayo = $calificacionEnsayo;
    
        return $this;
    }

    /**
     * Get calificacionEnsayo
     *
     * @return float
     */
    public function getCalificacionEnsayo()
    {
        return $this->calificacionEnsayo;
    }

    /**
     * Set coordinador
     *
     * @param boolean $coordinador
     *
     * @return EvaluacionCurricular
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
     * @return EvaluacionCurricular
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
     * @return EvaluacionCurricular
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
}
