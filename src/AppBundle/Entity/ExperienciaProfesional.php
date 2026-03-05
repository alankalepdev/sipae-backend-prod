<?php

namespace AppBundle\Entity;

use Doctrine\ORM\Mapping as ORM;
use JMS\Serializer\Annotation\MaxDepth;

/**
 * ExperienciaProfesional
 *
 * @ORM\Table(name="experiencia_profesional", indexes={@ORM\Index(name="IDX_B1CA4C4CBA04B1D", columns={"id_tipo_experiencia"}), @ORM\Index(name="IDX_B1CA4C4C9EB5BF7A", columns={"id_estudiante"}), @ORM\Index(name="IDX_B1CA4C4CBAFEA4C", columns={"id_profesor"})})
 * @ORM\Entity
 */
class ExperienciaProfesional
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
     * @ORM\Column(name="titulo", type="string", length=2000, nullable=true)
     */
    private $titulo;

    /**
     * @var string
     *
     * @ORM\Column(name="institucion", type="string", length=2000, nullable=false)
     */
    private $institucion;

    /**
     * @var string
     *
     * @ORM\Column(name="responsabilidad", type="string", length=2000, nullable=false)
     */
    private $responsabilidad;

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
     * @ORM\Column(name="actualmente", type="boolean", nullable=false)
     */
    private $actualmente;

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
     * @var \AppBundle\Entity\CatTipoExperiencia
     *
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\CatTipoExperiencia")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_tipo_experiencia", referencedColumnName="id")
     * })
     */
    private $idTipoExperiencia;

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
     * Set titulo
     *
     * @param string $titulo
     *
     * @return ExperienciaProfesional
     */
    public function setTitulo($titulo)
    {
        $this->titulo = $titulo;
    
        return $this;
    }

    /**
     * Get titulo
     *
     * @return string
     */
    public function getTitulo()
    {
        return $this->titulo;
    }

    /**
     * Set institucion
     *
     * @param string $institucion
     *
     * @return ExperienciaProfesional
     */
    public function setInstitucion($institucion)
    {
        $this->institucion = $institucion;
    
        return $this;
    }

    /**
     * Get institucion
     *
     * @return string
     */
    public function getInstitucion()
    {
        return $this->institucion;
    }

    /**
     * Set responsabilidad
     *
     * @param string $responsabilidad
     *
     * @return ExperienciaProfesional
     */
    public function setResponsabilidad($responsabilidad)
    {
        $this->responsabilidad = $responsabilidad;
    
        return $this;
    }

    /**
     * Get responsabilidad
     *
     * @return string
     */
    public function getResponsabilidad()
    {
        return $this->responsabilidad;
    }

    /**
     * Set fechaInicio
     *
     * @param \DateTime $fechaInicio
     *
     * @return ExperienciaProfesional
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
     * @return ExperienciaProfesional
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
     * Set actualmente
     *
     * @param boolean $actualmente
     *
     * @return ExperienciaProfesional
     */
    public function setActualmente($actualmente)
    {
        $this->actualmente = $actualmente;
    
        return $this;
    }

    /**
     * Get actualmente
     *
     * @return boolean
     */
    public function getActualmente()
    {
        return $this->actualmente;
    }

    /**
     * Set idEstudiante
     *
     * @param \AppBundle\Entity\Estudiantes $idEstudiante
     *
     * @return ExperienciaProfesional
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
     * Set idTipoExperiencia
     *
     * @param \AppBundle\Entity\CatTipoExperiencia $idTipoExperiencia
     *
     * @return ExperienciaProfesional
     */
    public function setIdTipoExperiencia(\AppBundle\Entity\CatTipoExperiencia $idTipoExperiencia = null)
    {
        $this->idTipoExperiencia = $idTipoExperiencia;
    
        return $this;
    }

    /**
     * Get idTipoExperiencia
     *
     * @return \AppBundle\Entity\CatTipoExperiencia
     */
    public function getIdTipoExperiencia()
    {
        return $this->idTipoExperiencia;
    }

    /**
     * Set idProfesor
     *
     * @param \AppBundle\Entity\Profesores $idProfesor
     *
     * @return ExperienciaProfesional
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
