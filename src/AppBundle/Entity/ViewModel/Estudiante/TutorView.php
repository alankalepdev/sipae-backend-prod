<?php
/**
 * Created by IntelliJ IDEA.
 * User: Antonio Ruiz Duarte
 * Date: 01/01/2017
 * Time: 04:06 AM
 */

namespace AppBundle\Entity\ViewModel\Estudiante;


use AppBundle\Entity\Tutores;

class TutorView
{

    /**
     * @var integer
     */
    private $id;

    /**
     * @var string
     */
    private $nombreTrabajo;

    /**
     * @var string
     */
    private $calificacion;

    /**
     * @var \DateTime
     */
    private $fechaAsignacion;

    /**
     * @var LgacView
     */
    private $lgac;

    /**
     * @var \AppBundle\Entity\CatTipoTesis
     */
    private $idTipoTesis;

    /**
     * @var \AppBundle\Entity\CatTipoAsignacionTutor
     */
    private $idTipo;

    /**
     * TutorView constructor.
     * @param Tutores $tutor
     */
    public function __construct(Tutores $tutor)
    {
        if(!is_null($tutor)){
            $this->setId($tutor->getId());
            $this->setNombreTrabajo($tutor->getNombreTrabajo());
            $this->setCalificacion($tutor->getCalificacion());
            $this->setFechaAsignacion($tutor->getFechaAsignacion());
            $this->setLgac(new LgacView($tutor->getIdLgac()));
            $this->setIdTipo($tutor->getIdTipo());
            $this->setIdTipoTesis($tutor->getIdTipoTesis());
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
    public function getNombreTrabajo()
    {
        return $this->nombreTrabajo;
    }

    /**
     * @param string $nombreTrabajo
     */
    public function setNombreTrabajo($nombreTrabajo)
    {
        $this->nombreTrabajo = $nombreTrabajo;
    }

    /**
     * @return string
     */
    public function getCalificacion()
    {
        return $this->calificacion;
    }

    /**
     * @param string $calificacion
     */
    public function setCalificacion($calificacion)
    {
        $this->calificacion = $calificacion;
    }

    /**
     * @return \DateTime
     */
    public function getFechaAsignacion()
    {
        return $this->fechaAsignacion;
    }

    /**
     * @param \DateTime $fechaAsignacion
     */
    public function setFechaAsignacion($fechaAsignacion)
    {
        $this->fechaAsignacion = $fechaAsignacion;
    }

    /**
     * @return LgacView
     */
    public function getLgac()
    {
        return $this->lgac;
    }

    /**
     * @param LgacView $lgac
     */
    public function setLgac($lgac)
    {
        $this->lgac = $lgac;
    }

    /**
     * @return \AppBundle\Entity\CatTipoTesis
     */
    public function getIdTipoTesis()
    {
        return $this->idTipoTesis;
    }

    /**
     * @param \AppBundle\Entity\CatTipoTesis $idTipoTesis
     */
    public function setIdTipoTesis($idTipoTesis)
    {
        $this->idTipoTesis = $idTipoTesis;
    }

    /**
     * @return \AppBundle\Entity\CatTipoAsignacionTutor
     */
    public function getIdTipo()
    {
        return $this->idTipo;
    }

    /**
     * @param \AppBundle\Entity\CatTipoAsignacionTutor $idTipo
     */
    public function setIdTipo($idTipo)
    {
        $this->idTipo = $idTipo;
    }
}