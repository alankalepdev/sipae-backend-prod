<?php
/**
 * Created by IntelliJ IDEA.
 * User: Antonio Ruiz Duarte
 * Date: 01/01/2017
 * Time: 04:06 AM
 */

namespace AppBundle\Entity\ViewModel\Estudiante;


use AppBundle\Entity\Promociones;

class PromocionView
{
    /**
     * @var integer
     */
    private $id;

    /**
     * @var string
     */
    private $abreviatura;

    /**
     * @var \DateTime
     */
    private $planEstudiosInicio;

    /**
     * @var \DateTime
     */
    private $planEstudiosFin;

    /**
     * @var \DateTime
     */
    private $cohorte;

    /**
     * @var integer
     */
    private $consecutivo;

    /**
     * @var \DateTime
     */
    private $ultimaActualizacion;

    /**
     * @var \AppBundle\Entity\PeriodoEscolar
     */
    private $periodoEscolarInicio;

    /**
     * @var ProgramaDocenteView
     */
    private $programaDocente;

    /**
     * @var EstatusView
     */
    private $estatus;

    /**
     * @var PlanEstudiosView
     */
    private $planEstudios;

    /**
     * @var \AppBundle\Entity\PeriodoEscolar
     */
    private $periodoEscolarFin;

    /**
     * PromocionView constructor.
     * @param Promociones $promocion
     */
    public function __construct(Promociones $promocion)
    {
        $this->setId($promocion->getId());
        $this->setAbreviatura($promocion->getAbreviatura());
        $this->setPlanEstudiosInicio($promocion->getPlanEstudiosInicio());
        $this->setPlanEstudiosFin($promocion->getPlanEstudiosFin());
        $this->setCohorte($promocion->getCohorte());
        $this->setConsecutivo($promocion->getConsecutivo());
        $this->setUltimaActualizacion($promocion->getUltimaActualizacion());
        $this->setPeriodoEscolarInicio($promocion->getIdPeriodoEscolarInicio());
        if(!is_null($promocion->getIdProgramaDocente())){
            $this->setProgramaDocente(new ProgramaDocenteView($promocion->getIdProgramaDocente()));
        }
        if(!is_null($promocion->getIdEstatus())){
            $this->setEstatus(new EstatusView($promocion->getIdEstatus()));
        }
        if(!is_null($promocion->getIdPlanEstudios())){
            $this->setPlanEstudios(new PlanEstudiosView($promocion->getIdPlanEstudios()));
        }
        $this->setPeriodoEscolarFin($promocion->getIdPeriodoEscolarFin());
    }

    /**
     * @return int
     */
    public function getId()
    {
        return $this->id;
    }

    /**
     * @param int $id
     */
    public function setId($id)
    {
        $this->id = $id;
    }

    /**
     * @return string
     */
    public function getAbreviatura()
    {
        return $this->abreviatura;
    }

    /**
     * @param string $abreviatura
     */
    public function setAbreviatura($abreviatura)
    {
        $this->abreviatura = $abreviatura;
    }

    /**
     * @return \DateTime
     */
    public function getPlanEstudiosInicio()
    {
        return $this->planEstudiosInicio;
    }

    /**
     * @param \DateTime $planEstudiosInicio
     */
    public function setPlanEstudiosInicio($planEstudiosInicio)
    {
        $this->planEstudiosInicio = $planEstudiosInicio;
    }

    /**
     * @return \DateTime
     */
    public function getPlanEstudiosFin()
    {
        return $this->planEstudiosFin;
    }

    /**
     * @param \DateTime $planEstudiosFin
     */
    public function setPlanEstudiosFin($planEstudiosFin)
    {
        $this->planEstudiosFin = $planEstudiosFin;
    }

    /**
     * @return \DateTime
     */
    public function getCohorte()
    {
        return $this->cohorte;
    }

    /**
     * @param \DateTime $cohorte
     */
    public function setCohorte($cohorte)
    {
        $this->cohorte = $cohorte;
    }

    /**
     * @return int
     */
    public function getConsecutivo()
    {
        return $this->consecutivo;
    }

    /**
     * @param int $consecutivo
     */
    public function setConsecutivo($consecutivo)
    {
        $this->consecutivo = $consecutivo;
    }

    /**
     * @return \DateTime
     */
    public function getUltimaActualizacion()
    {
        return $this->ultimaActualizacion;
    }

    /**
     * @param \DateTime $ultimaActualizacion
     */
    public function setUltimaActualizacion($ultimaActualizacion)
    {
        $this->ultimaActualizacion = $ultimaActualizacion;
    }

    /**
     * @return \AppBundle\Entity\PeriodoEscolar
     */
    public function getPeriodoEscolarInicio()
    {
        return $this->periodoEscolarInicio;
    }

    /**
     * @param \AppBundle\Entity\PeriodoEscolar $periodoEscolarInicio
     */
    public function setPeriodoEscolarInicio($periodoEscolarInicio)
    {
        $this->periodoEscolarInicio = $periodoEscolarInicio;
    }

    /**
     * @return ProgramaDocenteView
     */
    public function getProgramaDocente()
    {
        return $this->programaDocente;
    }

    /**
     * @param ProgramaDocenteView $programaDocente
     */
    public function setProgramaDocente($programaDocente)
    {
        $this->programaDocente = $programaDocente;
    }

    /**
     * @return EstatusView
     */
    public function getEstatus()
    {
        return $this->estatus;
    }

    /**
     * @param EstatusView $estatus
     */
    public function setEstatus($estatus)
    {
        $this->estatus = $estatus;
    }

    /**
     * @return PlanEstudiosView
     */
    public function getPlanEstudios()
    {
        return $this->planEstudios;
    }

    /**
     * @param PlanEstudiosView $planEstudios
     */
    public function setPlanEstudios($planEstudios)
    {
        $this->planEstudios = $planEstudios;
    }

    /**
     * @return \AppBundle\Entity\PeriodoEscolar
     */
    public function getPeriodoEscolarFin()
    {
        return $this->periodoEscolarFin;
    }

    /**
     * @param \AppBundle\Entity\PeriodoEscolar $periodoEscolarFin
     */
    public function setPeriodoEscolarFin($periodoEscolarFin)
    {
        $this->periodoEscolarFin = $periodoEscolarFin;
    }

    

}