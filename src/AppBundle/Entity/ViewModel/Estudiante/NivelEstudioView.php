<?php
/**
 * Created by IntelliJ IDEA.
 * User: Antonio Ruiz Duarte
 * Date: 01/01/2017
 * Time: 04:54 AM
 */

namespace AppBundle\Entity\ViewModel\Estudiante;


use AppBundle\Entity\NivelEstudios;

class NivelEstudioView
{
    /**
     * @var integer
     */
    private $id;

    /**
     * @var string
     */
    private $clave;

    /**
     * @var string
     */
    private $descripcion;

    /**
     * @var \DateTime
     */
    private $ultimaActualizacion;

    /**
     * @var EstatusView
     */
    private $estatus;

    /**
     * NivelEstudioView constructor.
     * @param NivelEstudios $nivelEstudio
     */
    public function __construct(NivelEstudios $nivelEstudio)
    {
        if(!is_null($nivelEstudio)){
            $this->setId($nivelEstudio->getId());
            $this->setClave($nivelEstudio->getClave());
            $this->setDescripcion($nivelEstudio->getDescripcion());
            $this->setUltimaActualizacion($nivelEstudio->getUltimaActualizacion());
            if(!is_null($nivelEstudio->getIdEstatus())){
                $this->setEstatus(new EstatusView($nivelEstudio->getIdEstatus()));
            }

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
    public function getClave()
    {
        return $this->clave;
    }

    /**
     * @param string $clave
     */
    public function setClave($clave)
    {
        $this->clave = $clave;
    }

    /**
     * @return string
     */
    public function getDescripcion()
    {
        return $this->descripcion;
    }

    /**
     * @param string $descripcion
     */
    public function setDescripcion($descripcion)
    {
        $this->descripcion = $descripcion;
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