<?php

namespace AppBundle\Entity;

use Doctrine\ORM\Mapping as ORM;
use JMS\Serializer\Annotation\MaxDepth;

/**
 * InformacionComplementariaMovilidad
 *
 * @ORM\Table(name="informacion_complementaria_movilidad", indexes={@ORM\Index(name="IDX_14B818681937970", columns={"id_movilidad"}), @ORM\Index(name="IDX_14B81868AD8B6D9D", columns={"id_periodo"})})
 * @ORM\Entity
 */
class InformacionComplementariaMovilidad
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
     * @ORM\Column(name="creditos", type="string", length=50, nullable=true)
     */
    private $creditos;

    /**
     * @var string
     *
     * @ORM\Column(name="calendario", type="string", length=500, nullable=true)
     */
    private $calendario;

    /**
     * @var string
     *
     * @ORM\Column(name="programa_docente_institucion", type="string", length=500, nullable=true)
     */
    private $programaDocenteInstitucion;

    /**
     * @var float
     *
     * @ORM\Column(name="calificacion_colsan_equivalencia", type="float", nullable=true)
     */
    private $calificacionColsanEquivalencia;

    /**
     * @var string
     *
     * @ORM\Column(name="observaciones", type="string", length=1000, nullable=true)
     */
    private $observaciones;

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
     * @var \AppBundle\Entity\MovilidadCurricular
     * @MaxDepth(3)
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\MovilidadCurricular")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_movilidad", referencedColumnName="id")
     * })
     */
    private $idMovilidad;

    /**
     * @var string
     *
     * @ORM\Column(name="periodo_institucion", type="string", length=500, nullable=false)
     */
    private $periodoInstitucion;

    /**
     * @var string
     *
     * @ORM\Column(name="institucion_receptora", type="string", length=500, nullable=false)
     */
    private $institucionReceptora;

    /**
     * @var string
     *
     * @ORM\Column(name="calendario_institucion", type="string", length=500, nullable=false)
     */
    private $calendarioInstitucion;

    /**
     * @var string
     *
     * @ORM\Column(name="abreviado_institucion", type="string", length=500, nullable=false)
     */
    private $abreviadoInstitucion;

    /**
     * @var string
     *
     * @ORM\Column(name="profesor_uno", type="string", length=500, nullable=false)
     */
    private $profesorUno;

    /**
     * @var string
     *
     * @ORM\Column(name="profesor_dos", type="string", length=500, nullable=false)
     */
    private $profesorDos;

    /**
     * @var string
     *
     * @ORM\Column(name="creditos_institucion", type="string", length=500, nullable=false)
     */
    private $creditosInstitucion;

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
     * Set creditos
     *
     * @param string $creditos
     *
     * @return InformacionComplementariaMovilidad
     */
    public function setCreditos($creditos)
    {
        $this->creditos = $creditos;
    
        return $this;
    }

    /**
     * Get creditos
     *
     * @return string
     */
    public function getCreditos()
    {
        return $this->creditos;
    }

    /**
     * Set calendario
     *
     * @param string $calendario
     *
     * @return InformacionComplementariaMovilidad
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
     * @return InformacionComplementariaMovilidad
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
     * Set idPeriodo
     *
     * @param \AppBundle\Entity\PeriodoEscolar $idPeriodo
     *
     * @return InformacionComplementariaMovilidad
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
     * Set idMovilidad
     *
     * @param \AppBundle\Entity\MovilidadCurricular $idMovilidad
     *
     * @return InformacionComplementariaMovilidad
     */
    public function setIdMovilidad(\AppBundle\Entity\MovilidadCurricular $idMovilidad = null)
    {
        $this->idMovilidad = $idMovilidad;
    
        return $this;
    }

    /**
     * Get idMovilidad
     *
     * @return \AppBundle\Entity\MovilidadCurricular
     */
    public function getIdMovilidad()
    {
        return $this->idMovilidad;
    }

    /**
     * Set periodoInstitucion
     *
     * @param string $periodoInstitucion
     *
     * @return InformacionComplementariaMovilidad
     */
    public function setPeriodoInstitucion($periodoInstitucion)
    {
        $this->periodoInstitucion = $periodoInstitucion;

        return $this;
    }

    /**
     * Get periodoInstitucion
     *
     * @return string
     */
    public function getPeriodoInstitucion()
    {
        return $this->periodoInstitucion;
    }

    /**
     * Set institucionReceptora
     *
     * @param string $institucionReceptora
     *
     * @return InformacionComplementariaMovilidad
     */
    public function setInstitucionReceptora($institucionReceptora)
    {
        $this->institucionReceptora = $institucionReceptora;

        return $this;
    }

    /**
     * Get institucionReceptora
     *
     * @return string
     */
    public function getInstitucionReceptora()
    {
        return $this->institucionReceptora;
    }

    /**
     * Set calendarioInstitucion
     *
     * @param string $calendarioInstitucion
     *
     * @return InformacionComplementariaMovilidad
     */
    public function setCalendarioInstitucion($calendarioInstitucion)
    {
        $this->calendarioInstitucion = $calendarioInstitucion;

        return $this;
    }

    /**
     * Get calendarioInstitucion
     *
     * @return string
     */
    public function getCalendarioInstitucion()
    {
        return $this->calendarioInstitucion;
    }

    /**
     * Set abreviadoInstitucion
     *
     * @param string $abreviadoInstitucion
     *
     * @return InformacionComplementariaMovilidad
     */
    public function setAbreviadoInstitucion($abreviadoInstitucion)
    {
        $this->abreviadoInstitucion = $abreviadoInstitucion;

        return $this;
    }

    /**
     * Get abreviadoInstitucion
     *
     * @return string
     */
    public function getAbreviadoInstitucion()
    {
        return $this->abreviadoInstitucion;
    }

    /**
     * Set profesorUno
     *
     * @param string $profesorUno
     *
     * @return InformacionComplementariaMovilidad
     */
    public function setProfesorUno($profesorUno)
    {
        $this->profesorUno = $profesorUno;

        return $this;
    }

    /**
     * Get profesorUno
     *
     * @return string
     */
    public function getProfesorUno()
    {
        return $this->profesorUno;
    }

    /**
     * Set profesorDos
     *
     * @param string $profesorDos
     *
     * @return InformacionComplementariaMovilidad
     */
    public function setProfesorDos($profesorDos)
    {
        $this->profesorDos = $profesorDos;

        return $this;
    }

    /**
     * Get profesorDos
     *
     * @return string
     */
    public function getProfesorDos()
    {
        return $this->profesorDos;
    }

    /**
     * Set creditosInstitucion
     *
     * @param string $creditosInstitucion
     *
     * @return InformacionComplementariaMovilidad
     */
    public function setCreditosInstitucion($creditosInstitucion)
    {
        $this->creditosInstitucion = $creditosInstitucion;

        return $this;
    }

    /**
     * Get creditosInstitucion
     *
     * @return string
     */
    public function getCreditosInstitucion()
    {
        return $this->creditosInstitucion;
    }

    /**
     * Set programaDocenteInstitucion
     *
     * @param string $programaDocenteInstitucion
     *
     * @return InformacionComplementaria
     */
    public function setProgramaDocenteInstitucion($programaDocenteInstitucion)
    {
        $this->programaDocenteInstitucion = $programaDocenteInstitucion;

        return $this;
    }

    /**
     * Get programaDocenteInstitucion
     *
     * @return string
     */
    public function getProgramaDocenteInstitucion()
    {
        return $this->programaDocenteInstitucion;
    }

    /**
     * Set calificacionColsanEquivalencia
     *
     * @param float $calificacionColsanEquivalencia
     *
     * @return InformacionComplementaria
     */
    public function setCalificacionColsanEquivalencia($calificacionColsanEquivalencia)
    {
        $this->calificacionColsanEquivalencia = $calificacionColsanEquivalencia;

        return $this;
    }

    /**
     * Get calificacionColsanEquivalencia
     *
     * @return float
     */
    public function getCalificacionColsanEquivalencia()
    {
        return $this->calificacionColsanEquivalencia;
    }
}
