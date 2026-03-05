<?php

namespace AppBundle\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * GruposIdiomas
 *
 * @ORM\Table(name="grupos_idiomas", indexes={@ORM\Index(name="IDX_4AC5E471AD8B6D9D", columns={"id_periodo"}), @ORM\Index(name="IDX_4AC5E471DB371E79", columns={"id_archivo_programa"}), @ORM\Index(name="IDX_4AC5E4713BFFEBE1", columns={"id_idioma"}), @ORM\Index(name="IDX_4AC5E471447961FB", columns={"id_nivel"})})
 * @ORM\Entity
 */
class GruposIdiomas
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
     * @ORM\Column(name="horario", type="string", length=50, nullable=false)
     */
    private $horario;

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
     * @ORM\Column(name="dias_semana", type="string", length=50, nullable=false)
     */
    private $diasSemana;

    /**
     * @var string
     *
     * @ORM\Column(name="institucion", type="string", length=50, nullable=false)
     */
    private $institucion;

    /**
     * @var string
     *
     * @ORM\Column(name="profesor", type="string", length=100, nullable=true)
     */
    private $profesor;

    /**
     * @var \AppBundle\Entity\Idiomas
     *
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\Idiomas")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_idioma", referencedColumnName="id")
     * })
     */

    private $idIdioma;

    /**
     * @var \AppBundle\Entity\PeriodoEscolar
     *
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\PeriodoEscolar")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_periodo", referencedColumnName="id")
     * })
     */
    private $idPeriodo;

    /**
     * @var \AppBundle\Entity\Archivos
     *
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\Archivos")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_archivo_programa", referencedColumnName="id")
     * })
     */
    private $idArchivoPrograma;

    /**
     * @var \AppBundle\Entity\CatNivelCursoIdioma
     *
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\CatNivelCursoIdioma")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_nivel", referencedColumnName="id")
     * })
     */
    private $idNivel;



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
     * Set horario
     *
     * @param string $horario
     *
     * @return GruposIdiomas
     */
    public function setHorario($horario)
    {
        $this->horario = $horario;
    
        return $this;
    }

    /**
     * Get horario
     *
     * @return string
     */
    public function getHorario()
    {
        return $this->horario;
    }

    /**
     * Set fechaInicio
     *
     * @param \DateTime $fechaInicio
     *
     * @return GruposIdiomas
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
     * @return GruposIdiomas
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
     * Set diasSemana
     *
     * @param string $diasSemana
     *
     * @return GruposIdiomas
     */
    public function setDiasSemana($diasSemana)
    {
        $this->diasSemana = $diasSemana;
    
        return $this;
    }

    /**
     * Get diasSemana
     *
     * @return string
     */
    public function getDiasSemana()
    {
        return $this->diasSemana;
    }

    /**
     * Set institucion
     *
     * @param string $institucion
     *
     * @return GruposIdiomas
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
     * Set idIdioma
     *
     * @param \AppBundle\Entity\Idiomas $idIdioma
     *
     * @return GruposIdiomas
     */
    public function setIdIdioma(\AppBundle\Entity\Idiomas $idIdioma = null)
    {
        $this->idIdioma = $idIdioma;
    
        return $this;
    }

    /**
     * Get idIdioma
     *
     * @return \AppBundle\Entity\Idiomas
     */
    public function getIdIdioma()
    {
        return $this->idIdioma;
    }

    /**
     * Set idPeriodo
     *
     * @param \AppBundle\Entity\PeriodoEscolar $idPeriodo
     *
     * @return GruposIdiomas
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

    /**
     * Set idArchivoPrograma
     *
     * @param \AppBundle\Entity\Archivos $idArchivoPrograma
     *
     * @return GruposIdiomas
     */
    public function setIdArchivoPrograma(\AppBundle\Entity\Archivos $idArchivoPrograma = null)
    {
        $this->idArchivoPrograma = $idArchivoPrograma;
    
        return $this;
    }

    /**
     * Get idArchivoPrograma
     *
     * @return \AppBundle\Entity\Archivos
     */
    public function getIdArchivoPrograma()
    {
        return $this->idArchivoPrograma;
    }

    /**
     * Set idNivel
     *
     * @param \AppBundle\Entity\CatNivelCursoIdioma $idNivel
     *
     * @return GruposIdiomas
     */
    public function setIdNivel(\AppBundle\Entity\CatNivelCursoIdioma $idNivel = null)
    {
        $this->idNivel = $idNivel;
    
        return $this;
    }

    /**
     * Get idNivel
     *
     * @return \AppBundle\Entity\CatNivelCursoIdioma
     */
    public function getIdNivel()
    {
        return $this->idNivel;
    }

    /**
     * Set idProfesor
     *
     * @param \AppBundle\Entity\Profesores $idProfesor
     *
     * @return GruposIdiomas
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
     * Set profesor
     *
     * @param string $profesor
     *
     * @return GruposIdiomas
     */
    public function setProfesor($profesor)
    {
        $this->profesor = $profesor;

        return $this;
    }

    /**
     * Get profesor
     *
     * @return string
     */
    public function getProfesor()
    {
        return $this->profesor;
    }
}
