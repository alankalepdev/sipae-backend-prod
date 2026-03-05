<?php
/**
 * Created by IntelliJ IDEA.
 * User: Antonio Ruiz Duarte
 * Date: 01/01/2017
 * Time: 03:57 AM
 */

namespace AppBundle\Entity\ViewModel\Estudiante;


use AppBundle\Entity\FoliosSolicitudes;

class FolioSolicitudView
{
    /**
     * @var integer
     */
    private $id;

    /**
     * @var string
     */
    private $anio;

    /**
     * @var string
     */
    private $consecutivo;

    /**
     * @var \DateTime
     */
    private $fecha;

    /**
     * @var PromocionView
     */
    private $promocion;

    /**
     * @var boolean
     */
    private $extranjero;

    /**
     * @var string
     */
    private $folioCompleto;

    /**
     * @var EstatusView
     */
    private $estatus;

    /**
     * @var ProgramaDocenteView
     */
    private $programaDocente;

    /**
     * @var \DateTime
     */
    private $ultimaActualizacion;

    /**
     * FolioSolicitudView constructor.
     * @param FoliosSolicitudes $folioSolicitud
     */
    public function __construct(FoliosSolicitudes $folioSolicitud)
    {
        $this->setId($folioSolicitud->getId());
        $this->setAnio($folioSolicitud->getAnio());
        $this->setConsecutivo($folioSolicitud->getConsecutivo());
        $this->setFecha($folioSolicitud->getFecha());
        if(!is_null($folioSolicitud->getIdPromocion())) {
            $this->setPromocion(new PromocionView($folioSolicitud->getIdPromocion()));
        }
        $this->setExtranjero($folioSolicitud->isExtranjero());
        $this->setFolioCompleto($folioSolicitud->getFolioCompleto());
        if(!is_null($folioSolicitud->getIdEstatus())) {
            $this->setEstatus(new EstatusView($folioSolicitud->getIdEstatus()));
        }
        if(!is_null($folioSolicitud->getIdProgramaDocente())) {
            $this->setProgramaDocente(new ProgramaDocenteView($folioSolicitud->getIdProgramaDocente()));
        }
        $this->setUltimaActualizacion($folioSolicitud->getUltimaActualizacion());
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
    public function getAnio()
    {
        return $this->anio;
    }

    /**
     * @param string $anio
     */
    public function setAnio($anio)
    {
        $this->anio = $anio;
    }

    /**
     * @return string
     */
    public function getConsecutivo()
    {
        return $this->consecutivo;
    }

    /**
     * @param string $consecutivo
     */
    public function setConsecutivo($consecutivo)
    {
        $this->consecutivo = $consecutivo;
    }

    /**
     * @return \DateTime
     */
    public function getFecha()
    {
        return $this->fecha;
    }

    /**
     * @param \DateTime $fecha
     */
    public function setFecha($fecha)
    {
        $this->fecha = $fecha;
    }

    /**
     * @return PromocionView
     */
    public function getPromocion()
    {
        return $this->promocion;
    }

    /**
     * @param PromocionView $promocion
     */
    public function setPromocion($promocion)
    {
        $this->promocion = $promocion;
    }

    /**
     * @return bool
     */
    public function isExtranjero()
    {
        return $this->extranjero;
    }

    /**
     * @param bool $extranjero
     */
    public function setExtranjero($extranjero)
    {
        $this->extranjero = $extranjero;
    }

    /**
     * @return string
     */
    public function getFolioCompleto()
    {
        return $this->folioCompleto;
    }

    /**
     * @param string $folioCompleto
     */
    public function setFolioCompleto($folioCompleto)
    {
        $this->folioCompleto = $folioCompleto;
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


}