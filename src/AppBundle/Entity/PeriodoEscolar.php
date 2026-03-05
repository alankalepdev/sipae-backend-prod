<?php

namespace AppBundle\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * PeriodoEscolar
 *
 * @ORM\Table(name="periodo_escolar", indexes={@ORM\Index(name="IDX_C89140E550BDD1F3", columns={"id_estatus"})})
 * @ORM\Entity
 */
class PeriodoEscolar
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
     * @ORM\Column(name="anio", type="string", length=50, nullable=false)
     */
    private $anio;

    /**
     * @var string
     *
     * @ORM\Column(name="periodo", type="string", length=50, nullable=false)
     */
    private $periodo;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="inicio_curso", type="datetime", nullable=false)
     */
    private $inicioCurso;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="fin_curso", type="datetime", nullable=false)
     */
    private $finCurso;

    /**
     * @var integer
     *
     * @ORM\Column(name="mes_inicio", type="integer", nullable=false)
     */
    private $mesInicio;

    /**
     * @var integer
     *
     * @ORM\Column(name="mes_fin", type="integer", nullable=false)
     */
    private $mesFin;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="limite_pago", type="datetime", nullable=false)
     */
    private $limitePago;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="finalizacion_evaluacion_profesor", type="datetime", nullable=true)
     */
    private $finalizacionEvaluacionProfesor;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="ultima_actualizacion", type="datetime", nullable=false)
     */
    private $ultimaActualizacion;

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
     * Set anio
     *
     * @param string $anio
     *
     * @return PeriodoEscolar
     */
    public function setAnio($anio)
    {
        $this->anio = $anio;
    
        return $this;
    }

    /**
     * Get anio
     *
     * @return string
     */
    public function getAnio()
    {
        return $this->anio;
    }

    /**
     * Set periodo
     *
     * @param string $periodo
     *
     * @return PeriodoEscolar
     */
    public function setPeriodo($periodo)
    {
        $this->periodo = $periodo;
    
        return $this;
    }

    /**
     * Get periodo
     *
     * @return string
     */
    public function getPeriodo()
    {
        return $this->periodo;
    }

    /**
     * Set inicioCurso
     *
     * @param \DateTime $inicioCurso
     *
     * @return PeriodoEscolar
     */
    public function setInicioCurso($inicioCurso)
    {
        $this->inicioCurso = $inicioCurso;
    
        return $this;
    }

    /**
     * Get inicioCurso
     *
     * @return \DateTime
     */
    public function getInicioCurso()
    {
        return $this->inicioCurso;
    }

    /**
     * Set finCurso
     *
     * @param \DateTime $finCurso
     *
     * @return PeriodoEscolar
     */
    public function setFinCurso($finCurso)
    {
        $this->finCurso = $finCurso;
    
        return $this;
    }

    /**
     * Get finCurso
     *
     * @return \DateTime
     */
    public function getFinCurso()
    {
        return $this->finCurso;
    }

    /**
     * Set mesInicio
     *
     * @param integer $mesInicio
     *
     * @return PeriodoEscolar
     */
    public function setMesInicio($mesInicio)
    {
        $this->mesInicio = $mesInicio;
    
        return $this;
    }

    /**
     * Get mesInicio
     *
     * @return integer
     */
    public function getMesInicio()
    {
        return $this->mesInicio;
    }

    /**
     * Set mesFin
     *
     * @param integer $mesFin
     *
     * @return PeriodoEscolar
     */
    public function setMesFin($mesFin)
    {
        $this->mesFin = $mesFin;
    
        return $this;
    }

    /**
     * Get mesFin
     *
     * @return integer
     */
    public function getMesFin()
    {
        return $this->mesFin;
    }

    /**
     * Set limitePago
     *
     * @param \DateTime $limitePago
     *
     * @return PeriodoEscolar
     */
    public function setLimitePago($limitePago)
    {
        $this->limitePago = $limitePago;
    
        return $this;
    }

    /**
     * Get limitePago
     *
     * @return \DateTime
     */
    public function getLimitePago()
    {
        return $this->limitePago;
    }

    /**
     * Set finalizacionEvaluacionProfesor
     *
     * @param \DateTime $finalizacionEvaluacionProfesor
     *
     * @return PeriodoEscolar
     */
    public function setFinalizacionEvaluacionProfesor($finalizacionEvaluacionProfesor)
    {
        $this->finalizacionEvaluacionProfesor = $finalizacionEvaluacionProfesor;

        return $this;
    }

    /**
     * Get finalizacionEvaluacionProfesor
     *
     * @return \DateTime
     */
    public function getFinalizacionEvaluacionProfesor()
    {
        return $this->finalizacionEvaluacionProfesor;
    }

    /**
     * Set ultimaActualizacion
     *
     * @param \DateTime $ultimaActualizacion
     *
     * @return PeriodoEscolar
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
     * Set idEstatus
     *
     * @param \AppBundle\Entity\CatEstatusCatalogos $idEstatus
     *
     * @return PeriodoEscolar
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
