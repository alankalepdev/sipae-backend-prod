<?php
/**
 * Created by IntelliJ IDEA.
 * User: Antonio Ruiz Duarte
 * Date: 01/01/2017
 * Time: 04:06 AM
 */

namespace AppBundle\Entity\ViewModel\Estudiante;


use AppBundle\Entity\Lgac;

class LgacView
{

    /**
     * @var integer
     */
    private $id;

    /**
     * @var string
     */
    private $denominacion;

    /**
     * @var \DateTime
     */
    private $fechaInicio;

    /**
     * @var \DateTime
     */
    private $fechaFin;

    /**
     * @var string
     */
    private $tematica;

    /**
     * @var \DateTime
     */
    private $ultimaActualizacion;

    /**
     * @var ProgramaDocenteView
     */
    private $programaDocente;

    /**
     * @var EstatusView
     */
    private $estatus;

    /**
     * LgacView constructor.
     * @param Lgac $lgac
     */
    public function __construct(Lgac $lgac)
    {
        if(!is_null($lgac)){
            $this->setId($lgac->getId());
            $this->setDenominacion($lgac->getDenominacion());
            $this->setFechaInicio($lgac->getFechaInicio());
            $this->setFechaFin($lgac->getFechaFin());
            $this->setTematica($lgac->getTematica());
            $this->setUltimaActualizacion($lgac->getUltimaActualizacion());
            $this->setProgramaDocente(new ProgramaDocenteView($lgac->getIdProgramaDocente()));
            $this->setEstatus(new EstatusView($lgac->getIdEstatus()));
        }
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
    public function getDenominacion()
    {
        return $this->denominacion;
    }

    /**
     * @param string $denominacion
     */
    public function setDenominacion($denominacion)
    {
        $this->denominacion = $denominacion;
    }

    /**
     * @return \DateTime
     */
    public function getFechaInicio()
    {
        return $this->fechaInicio;
    }

    /**
     * @param \DateTime $fechaInicio
     */
    public function setFechaInicio($fechaInicio)
    {
        $this->fechaInicio = $fechaInicio;
    }

    /**
     * @return \DateTime
     */
    public function getFechaFin()
    {
        return $this->fechaFin;
    }

    /**
     * @param \DateTime $fechaFin
     */
    public function setFechaFin($fechaFin)
    {
        $this->fechaFin = $fechaFin;
    }

    /**
     * @return string
     */
    public function getTematica()
    {
        return $this->tematica;
    }

    /**
     * @param string $tematica
     */
    public function setTematica($tematica)
    {
        $this->tematica = $tematica;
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

    

}