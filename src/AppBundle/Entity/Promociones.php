<?php

namespace AppBundle\Entity;

use Doctrine\ORM\Mapping as ORM;
use JMS\Serializer\Annotation\MaxDepth;

/**
 * Promociones
 *
 * @ORM\Table(name="promociones", indexes={@ORM\Index(name="IDX_381BA77A50BDD1F3", columns={"id_estatus"}), @ORM\Index(name="IDX_381BA77AD9B9C7D", columns={"id_programa_docente"}), @ORM\Index(name="IDX_381BA77A21CF836D", columns={"id_periodo_escolar_inicio"}), @ORM\Index(name="IDX_381BA77AE94EBA62", columns={"id_plan_estudios"}), @ORM\Index(name="IDX_381BA77ACA71BA13", columns={"id_periodo_escolar_fin"})})
 * @ORM\Entity
 */
class Promociones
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
     * @ORM\Column(name="abreviatura", type="string", length=50, nullable=false)
     */
    private $abreviatura;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="plan_estudios_inicio", type="datetime", nullable=false)
     */
    private $planEstudiosInicio;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="plan_estudios_fin", type="datetime", nullable=false)
     */
    private $planEstudiosFin;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="cohorte", type="datetime", nullable=false)
     */
    private $cohorte;

    /**
     * @var integer
     *
     * @ORM\Column(name="consecutivo", type="integer", nullable=true)
     */
    private $consecutivo;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="ultima_actualizacion", type="datetime", nullable=false)
     */
    private $ultimaActualizacion;

    /**
     * @var \AppBundle\Entity\PeriodoEscolar
     *
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\PeriodoEscolar")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_periodo_escolar_inicio", referencedColumnName="id")
     * })
     */
    private $idPeriodoEscolarInicio;

    /**
     * @var \AppBundle\Entity\ProgramaDocente
     * @MaxDepth(3)
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\ProgramaDocente")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_programa_docente", referencedColumnName="id")
     * })
     */
    private $idProgramaDocente;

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
     * @var \AppBundle\Entity\PlanEstudios
     *
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\PlanEstudios")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_plan_estudios", referencedColumnName="id")
     * })
     */
    private $idPlanEstudios;

    /**
     * @var \AppBundle\Entity\PeriodoEscolar
     *
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\PeriodoEscolar")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_periodo_escolar_fin", referencedColumnName="id")
     * })
     */
    private $idPeriodoEscolarFin;

    /**
     * @ORM\OneToMany(targetEntity="AppBundle\Entity\PromocionPeriodoEscolar", mappedBy="idPromocion")
     */
    private $periodos;

    public function __construct() {
        $this->periodos = new \Doctrine\Common\Collections\ArrayCollection();
    }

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
     * Set abreviatura
     *
     * @param string $abreviatura
     *
     * @return Promociones
     */
    public function setAbreviatura($abreviatura)
    {
        $this->abreviatura = $abreviatura;
    
        return $this;
    }

    /**
     * Get abreviatura
     *
     * @return string
     */
    public function getAbreviatura()
    {
        return $this->abreviatura;
    }

    /**
     * Set planEstudiosInicio
     *
     * @param \DateTime $planEstudiosInicio
     *
     * @return Promociones
     */
    public function setPlanEstudiosInicio($planEstudiosInicio)
    {
        $this->planEstudiosInicio = $planEstudiosInicio;
    
        return $this;
    }

    /**
     * Get planEstudiosInicio
     *
     * @return \DateTime
     */
    public function getPlanEstudiosInicio()
    {
        return $this->planEstudiosInicio;
    }

    /**
     * Set planEstudiosFin
     *
     * @param \DateTime $planEstudiosFin
     *
     * @return Promociones
     */
    public function setPlanEstudiosFin($planEstudiosFin)
    {
        $this->planEstudiosFin = $planEstudiosFin;
    
        return $this;
    }

    /**
     * Get planEstudiosFin
     *
     * @return \DateTime
     */
    public function getPlanEstudiosFin()
    {
        return $this->planEstudiosFin;
    }

    /**
     * Set cohorte
     *
     * @param \DateTime $cohorte
     *
     * @return Promociones
     */
    public function setCohorte($cohorte)
    {
        $this->cohorte = $cohorte;
    
        return $this;
    }

    /**
     * Get cohorte
     *
     * @return \DateTime
     */
    public function getCohorte()
    {
        return $this->cohorte;
    }

    /**
     * Set consecutivo
     *
     * @param integer $consecutivo
     *
     * @return Promociones
     */
    public function setConsecutivo($consecutivo)
    {
        $this->consecutivo = $consecutivo;
    
        return $this;
    }

    /**
     * Get consecutivo
     *
     * @return integer
     */
    public function getConsecutivo()
    {
        return $this->consecutivo;
    }

    /**
     * Set ultimaActualizacion
     *
     * @param \DateTime $ultimaActualizacion
     *
     * @return Promociones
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
     * Set idPeriodoEscolarInicio
     *
     * @param \AppBundle\Entity\PeriodoEscolar $idPeriodoEscolarInicio
     *
     * @return Promociones
     */
    public function setIdPeriodoEscolarInicio(\AppBundle\Entity\PeriodoEscolar $idPeriodoEscolarInicio = null)
    {
        $this->idPeriodoEscolarInicio = $idPeriodoEscolarInicio;
    
        return $this;
    }

    /**
     * Get idPeriodoEscolarInicio
     *
     * @return \AppBundle\Entity\PeriodoEscolar
     */
    public function getIdPeriodoEscolarInicio()
    {
        return $this->idPeriodoEscolarInicio;
    }

    /**
     * Set idProgramaDocente
     *
     * @param \AppBundle\Entity\ProgramaDocente $idProgramaDocente
     *
     * @return Promociones
     */
    public function setIdProgramaDocente(\AppBundle\Entity\ProgramaDocente $idProgramaDocente = null)
    {
        $this->idProgramaDocente = $idProgramaDocente;
    
        return $this;
    }

    /**
     * Get idProgramaDocente
     *
     * @return \AppBundle\Entity\ProgramaDocente
     */
    public function getIdProgramaDocente()
    {
        return $this->idProgramaDocente;
    }

    /**
     * Set idEstatus
     *
     * @param \AppBundle\Entity\CatEstatusCatalogos $idEstatus
     *
     * @return Promociones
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
     * Set idPlanEstudios
     *
     * @param \AppBundle\Entity\PlanEstudios $idPlanEstudios
     *
     * @return Promociones
     */
    public function setIdPlanEstudios(\AppBundle\Entity\PlanEstudios $idPlanEstudios = null)
    {
        $this->idPlanEstudios = $idPlanEstudios;
    
        return $this;
    }

    /**
     * Get idPlanEstudios
     *
     * @return \AppBundle\Entity\PlanEstudios
     */
    public function getIdPlanEstudios()
    {
        return $this->idPlanEstudios;
    }

    /**
     * Set idPeriodoEscolarFin
     *
     * @param \AppBundle\Entity\PeriodoEscolar $idPeriodoEscolarFin
     *
     * @return Promociones
     */
    public function setIdPeriodoEscolarFin(\AppBundle\Entity\PeriodoEscolar $idPeriodoEscolarFin = null)
    {
        $this->idPeriodoEscolarFin = $idPeriodoEscolarFin;
    
        return $this;
    }

    /**
     * Get idPeriodoEscolarFin
     *
     * @return \AppBundle\Entity\PeriodoEscolar
     */
    public function getIdPeriodoEscolarFin()
    {
        return $this->idPeriodoEscolarFin;
    }
}
