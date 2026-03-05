<?php

namespace AppBundle\Entity;

use Doctrine\ORM\Mapping as ORM;
use JMS\Serializer\Annotation\MaxDepth;

/**
 * DatosAcademicos
 *
 * @ORM\Table(name="datos_academicos", indexes={@ORM\Index(name="IDX_BEE2F07A29C56C91", columns={"id_entidad_federativa"}), @ORM\Index(name="IDX_BEE2F07A7EAD49C7", columns={"id_municipio"}), @ORM\Index(name="IDX_BEE2F07A921839FD", columns={"id_grado_academico"}), @ORM\Index(name="IDX_BEE2F07AF57D32FD", columns={"id_pais"}), @ORM\Index(name="IDX_BEE2F07ACDEEECD8", columns={"id_tipo_trabajo"}), @ORM\Index(name="IDX_BEE2F07A9EB5BF7A", columns={"id_estudiante"}), @ORM\Index(name="IDX_BEE2F07ABAFEA4C", columns={"id_profesor"})})
 * @ORM\Entity
 */
class DatosAcademicos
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
     * @ORM\Column(name="disciplina", type="string", length=70, nullable=false)
     */
    private $disciplina;

    /**
     * @var string
     *
     * @ORM\Column(name="universidad", type="string", length=500, nullable=false)
     */
    private $universidad;

    /**
     * @var string
     *
     * @ORM\Column(name="grado", type="string", length=500, nullable=false)
     */
    private $grado;

    /**
     * @var string
     *
     * @ORM\Column(name="otro_tipo_trabajo", type="string", length=50, nullable=false)
     */
    private $otroTipoTrabajo;

    /**
     * @var string
     *
     * @ORM\Column(name="numero_cedula", type="string", length=50, nullable=true)
     */
    private $numeroCedula;

    /**
     * @var string
     *
     * @ORM\Column(name="facultad", type="string", length=500, nullable=false)
     */
    private $facultad;

    /**
     * @var string
     *
     * @ORM\Column(name="promedio", type="string", length=50, nullable=false)
     */
    private $promedio;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="fecha_titulacion", type="datetime", nullable=false)
     */
    private $fechaTitulacion;

    /**
     * @var string
     *
     * @ORM\Column(name="tutor", type="string", length=50, nullable=true)
     */
    private $tutor;

    /**
     * @var string
     *
     * @ORM\Column(name="direccion", type="string", length=250, nullable=true)
     */
    private $direccion;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="anio_inicio", type="datetime", nullable=true)
     */
    private $anioInicio;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="anio_fin", type="datetime", nullable=true)
     */
    private $anioFin;
    /**
     * @var string
     *
     * @ORM\Column(name="institucion_bachillerato", type="string", length=100, nullable=true)
     */
    private $institucionBachillerato;

    /**
     * @var \AppBundle\Entity\CatEntidadFederativa
     *
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\CatEntidadFederativa")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_entidad_federativa", referencedColumnName="id")
     * })
     */
    private $idEntidadFederativa;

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
     * @var \AppBundle\Entity\CatGradoAcademico
     *
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\CatGradoAcademico")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_grado_academico", referencedColumnName="id")
     * })
     */
    private $idGradoAcademico;

    /**
     * @var \AppBundle\Entity\CatPaises
     *
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\CatPaises")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_pais", referencedColumnName="id")
     * })
     */
    private $idPais;

    /**
     * @var \AppBundle\Entity\CatTipoTrabajo
     *
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\CatTipoTrabajo")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_tipo_trabajo", referencedColumnName="id")
     * })
     */
    private $idTipoTrabajo;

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
     * @var \AppBundle\Entity\CatMunicipio
     *
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\CatMunicipio")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_municipio", referencedColumnName="id")
     * })
     */
    private $idMunicipio;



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
     * Set disciplina
     *
     * @param string $disciplina
     *
     * @return DatosAcademicos
     */
    public function setDisciplina($disciplina)
    {
        $this->disciplina = $disciplina;
    
        return $this;
    }

    /**
     * Get disciplina
     *
     * @return string
     */
    public function getDisciplina()
    {
        return $this->disciplina;
    }

    /**
     * Set universidad
     *
     * @param string $universidad
     *
     * @return DatosAcademicos
     */
    public function setUniversidad($universidad)
    {
        $this->universidad = $universidad;
    
        return $this;
    }

    /**
     * Get universidad
     *
     * @return string
     */
    public function getUniversidad()
    {
        return $this->universidad;
    }

    /**
     * Set grado
     *
     * @param string $grado
     *
     * @return DatosAcademicos
     */
    public function setGrado($grado)
    {
        $this->grado = $grado;
    
        return $this;
    }

    /**
     * Get grado
     *
     * @return string
     */
    public function getGrado()
    {
        return $this->grado;
    }

    /**
     * Set otroTipoTrabajo
     *
     * @param string $otroTipoTrabajo
     *
     * @return DatosAcademicos
     */
    public function setOtroTipoTrabajo($otroTipoTrabajo)
    {
        $this->otroTipoTrabajo = $otroTipoTrabajo;
    
        return $this;
    }

    /**
     * Get otroTipoTrabajo
     *
     * @return string
     */
    public function getOtroTipoTrabajo()
    {
        return $this->otroTipoTrabajo;
    }

    /**
     * Set numeroCedula
     *
     * @param string $numeroCedula
     *
     * @return DatosAcademicos
     */
    public function setNumeroCedula($numeroCedula)
    {
        $this->numeroCedula = $numeroCedula;
    
        return $this;
    }

    /**
     * Get numeroCedula
     *
     * @return string
     */
    public function getNumeroCedula()
    {
        return $this->numeroCedula;
    }

    /**
     * Set facultad
     *
     * @param string $facultad
     *
     * @return DatosAcademicos
     */
    public function setFacultad($facultad)
    {
        $this->facultad = $facultad;
    
        return $this;
    }

    /**
     * Get facultad
     *
     * @return string
     */
    public function getFacultad()
    {
        return $this->facultad;
    }

    /**
     * Set promedio
     *
     * @param string $promedio
     *
     * @return DatosAcademicos
     */
    public function setPromedio($promedio)
    {
        $this->promedio = $promedio;
    
        return $this;
    }

    /**
     * Get promedio
     *
     * @return string
     */
    public function getPromedio()
    {
        return $this->promedio;
    }

    /**
     * Set fechaTitulacion
     *
     * @param \DateTime $fechaTitulacion
     *
     * @return DatosAcademicos
     */
    public function setFechaTitulacion($fechaTitulacion)
    {
        $this->fechaTitulacion = $fechaTitulacion;
    
        return $this;
    }

    /**
     * Get fechaTitulacion
     *
     * @return \DateTime
     */
    public function getFechaTitulacion()
    {
        return $this->fechaTitulacion;
    }

    /**
     * Set tutor
     *
     * @param string $tutor
     *
     * @return DatosAcademicos
     */
    public function setTutor($tutor)
    {
        $this->tutor = $tutor;
    
        return $this;
    }

    /**
     * Get tutor
     *
     * @return string
     */
    public function getTutor()
    {
        return $this->tutor;
    }

    /**
     * Set anioInicio
     *
     * @param \Integer $anioInicio
     *
     * @return DatosAcademicos
     */
    public function setAnioInicio($anioInicio)
    {
        $this->anioInicio = $anioInicio;
    
        return $this;
    }

    /**
     * Get anioInicio
     *
     * @return \Integer
     */
    public function getAnioInicio()
    {
        return $this->anioInicio;
    }

    /**
     * Set anioFin
     *
     * @param \Integer $anioFin
     *
     * @return DatosAcademicos
     */
    public function setAnioFin($anioFin)
    {
        $this->anioFin = $anioFin;
    
        return $this;
    }

    /**
     * Get anioFin
     *
     * @return \Integer
     */
    public function getAnioFin()
    {
        return $this->anioFin;
    }

    /**
     * Set idEntidadFederativa
     *
     * @param \AppBundle\Entity\CatEntidadFederativa $idEntidadFederativa
     *
     * @return DatosAcademicos
     */
    public function setIdEntidadFederativa(\AppBundle\Entity\CatEntidadFederativa $idEntidadFederativa = null)
    {
        $this->idEntidadFederativa = $idEntidadFederativa;
    
        return $this;
    }

    /**
     * Get idEntidadFederativa
     *
     * @return \AppBundle\Entity\CatEntidadFederativa
     */
    public function getIdEntidadFederativa()
    {
        return $this->idEntidadFederativa;
    }

    /**
     * Set idProfesor
     *
     * @param \AppBundle\Entity\Profesores $idProfesor
     *
     * @return DatosAcademicos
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
     * Set idGradoAcademico
     *
     * @param \AppBundle\Entity\CatGradoAcademico $idGradoAcademico
     *
     * @return DatosAcademicos
     */
    public function setIdGradoAcademico(\AppBundle\Entity\CatGradoAcademico $idGradoAcademico = null)
    {
        $this->idGradoAcademico = $idGradoAcademico;
    
        return $this;
    }

    /**
     * Get idGradoAcademico
     *
     * @return \AppBundle\Entity\CatGradoAcademico
     */
    public function getIdGradoAcademico()
    {
        return $this->idGradoAcademico;
    }

    /**
     * Set idPais
     *
     * @param \AppBundle\Entity\CatPaises $idPais
     *
     * @return DatosAcademicos
     */
    public function setIdPais(\AppBundle\Entity\CatPaises $idPais = null)
    {
        $this->idPais = $idPais;
    
        return $this;
    }

    /**
     * Get idPais
     *
     * @return \AppBundle\Entity\CatPaises
     */
    public function getIdPais()
    {
        return $this->idPais;
    }

    /**
     * Set idTipoTrabajo
     *
     * @param \AppBundle\Entity\CatTipoTrabajo $idTipoTrabajo
     *
     * @return DatosAcademicos
     */
    public function setIdTipoTrabajo(\AppBundle\Entity\CatTipoTrabajo $idTipoTrabajo = null)
    {
        $this->idTipoTrabajo = $idTipoTrabajo;
    
        return $this;
    }

    /**
     * Get idTipoTrabajo
     *
     * @return \AppBundle\Entity\CatTipoTrabajo
     */
    public function getIdTipoTrabajo()
    {
        return $this->idTipoTrabajo;
    }

    /**
     * Set idEstudiante
     *
     * @param \AppBundle\Entity\Estudiantes $idEstudiante
     *
     * @return DatosAcademicos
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
     * Set idMunicipio
     *
     * @param \AppBundle\Entity\CatMunicipio $idMunicipio
     *
     * @return DatosAcademicos
     */
    public function setIdMunicipio(\AppBundle\Entity\CatMunicipio $idMunicipio = null)
    {
        $this->idMunicipio = $idMunicipio;
    
        return $this;
    }

    /**
     * Get idMunicipio
     *
     * @return \AppBundle\Entity\CatMunicipio
     */
    public function getIdMunicipio()
    {
        return $this->idMunicipio;
    }

    /**
     * Set direccion
     *
     * @param string $direccion
     *
     * @return DatosAcademicos
     */
    public function setDireccion($direccion)
    {
        $this->direccion = $direccion;

        return $this;
    }

    /**
     * Get direccion
     *
     * @return string
     */
    public function getDireccion()
    {
        return $this->direccion;
    }
}
