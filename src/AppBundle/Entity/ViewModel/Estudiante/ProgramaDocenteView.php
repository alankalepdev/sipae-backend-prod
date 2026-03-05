<?php
/**
 * Created by IntelliJ IDEA.
 * User: Antonio Ruiz Duarte
 * Date: 01/01/2017
 * Time: 04:43 AM
 */

namespace AppBundle\Entity\ViewModel\Estudiante;


use AppBundle\Entity\ProgramaDocente;

class ProgramaDocenteView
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
     * @var string
     */
    private $nomenclatura;

    /**
     * @var string
     */
    private $descripcion;

    /**
     * @var string
     */
    private $consecutivo;

    /**
     * @var string
     */
    private $claveDgp;

    /**
     * @var \DateTime
     */
    private $mesAnioPrimerPeriodo;

    /**
     * @var string
     */
    private $campus;

    /**
     * @var string
     */
    private $modalidad;

    /**
     * @var string
     */
    private $numeroRegistroSege;

    /**
     * @var \DateTime
     */
    private $fechaRegistroPnpc;

    /**
     * @var string
     */
    private $numeroReferenciaPnpc;

    /**
     * @var boolean
     */
    private $requierePago;

    /**
     * @var string
     */
    private $colorRgb;

    /**
     * @var \DateTime
     */
    private $ultimaActualizacion;

    /**
     * @var NivelEstudioView
     */
    private $nivelEstudio;

    /**
     * @var ArchivoView
     */
    private $archivoCredencialFrontal;

    /**
     * @var ArchivoView
     */
    private $archivoCredencialReversa;

    /**
     * @var EstatusView
     */
    private $estatus;

    /**
     * ProgramaDocenteView constructor.
     * @param ProgramaDocente $programaDocente
     */
    public function __construct(ProgramaDocente $programaDocente)
    {

        $this->setId($programaDocente->getId());
        $this->setAbreviatura($programaDocente->getAbreviatura());
        $this->setNomenclatura($programaDocente->getNomenclatura());
        $this->setDescripcion($programaDocente->getDescripcion());
        $this->setConsecutivo($programaDocente->getConsecutivo());
        $this->setClaveDgp($programaDocente->getClaveDgp());
        $this->setMesAnioPrimerPeriodo($programaDocente->getMesAnioPrimerPeriodo());
        $this->setCampus($programaDocente->getCampus());
        $this->setModalidad($programaDocente->getModalidad());
        $this->setNumeroRegistroSege($programaDocente->getNumeroRegistroSege());
        $this->setFechaRegistroPnpc($programaDocente->getFechaRegistroPnpc());
        $this->setNumeroReferenciaPnpc($programaDocente->getNumeroReferenciaPnpc());
        $this->setRequierePago($programaDocente->getRequierePago());
        $this->setColorRgb($programaDocente->getColorRgb());
        $this->setUltimaActualizacion($programaDocente->getUltimaActualizacion());
        if (!is_null($programaDocente->getIdNivelEstudios())) {
            $this->setNivelEstudio(new NivelEstudioView($programaDocente->getIdNivelEstudios()));
        }
        if (!is_null($programaDocente->getIdArchivoCredencialFrontal())) {
            $this->setArchivoCredencialFrontal(new ArchivoView($programaDocente->getIdArchivoCredencialFrontal()));
        }
        if (!is_null($programaDocente->getIdArchivoCredencialReversa())) {
            $this->setArchivoCredencialReversa(new ArchivoView($programaDocente->getIdArchivoCredencialReversa()));
        }
        $this->setEstatus(new EstatusView($programaDocente->getIdEstatus()));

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
     * @return string
     */
    public function getNomenclatura()
    {
        return $this->nomenclatura;
    }

    /**
     * @param string $nomenclatura
     */
    public function setNomenclatura($nomenclatura)
    {
        $this->nomenclatura = $nomenclatura;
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
     * @return string
     */
    public function getClaveDgp()
    {
        return $this->claveDgp;
    }

    /**
     * @param string $claveDgp
     */
    public function setClaveDgp($claveDgp)
    {
        $this->claveDgp = $claveDgp;
    }

    /**
     * @return \DateTime
     */
    public function getMesAnioPrimerPeriodo()
    {
        return $this->mesAnioPrimerPeriodo;
    }

    /**
     * @param \DateTime $mesAnioPrimerPeriodo
     */
    public function setMesAnioPrimerPeriodo($mesAnioPrimerPeriodo)
    {
        $this->mesAnioPrimerPeriodo = $mesAnioPrimerPeriodo;
    }

    /**
     * @return string
     */
    public function getCampus()
    {
        return $this->campus;
    }

    /**
     * @param string $campus
     */
    public function setCampus($campus)
    {
        $this->campus = $campus;
    }

    /**
     * @return string
     */
    public function getModalidad()
    {
        return $this->modalidad;
    }

    /**
     * @param string $modalidad
     */
    public function setModalidad($modalidad)
    {
        $this->modalidad = $modalidad;
    }

    /**
     * @return string
     */
    public function getNumeroRegistroSege()
    {
        return $this->numeroRegistroSege;
    }

    /**
     * @param string $numeroRegistroSege
     */
    public function setNumeroRegistroSege($numeroRegistroSege)
    {
        $this->numeroRegistroSege = $numeroRegistroSege;
    }

    /**
     * @return \DateTime
     */
    public function getFechaRegistroPnpc()
    {
        return $this->fechaRegistroPnpc;
    }

    /**
     * @param \DateTime $fechaRegistroPnpc
     */
    public function setFechaRegistroPnpc($fechaRegistroPnpc)
    {
        $this->fechaRegistroPnpc = $fechaRegistroPnpc;
    }

    /**
     * @return string
     */
    public function getNumeroReferenciaPnpc()
    {
        return $this->numeroReferenciaPnpc;
    }

    /**
     * @param string $numeroReferenciaPnpc
     */
    public function setNumeroReferenciaPnpc($numeroReferenciaPnpc)
    {
        $this->numeroReferenciaPnpc = $numeroReferenciaPnpc;
    }

    /**
     * @return bool
     */
    public function isRequierePago()
    {
        return $this->requierePago;
    }

    /**
     * @param bool $requierePago
     */
    public function setRequierePago($requierePago)
    {
        $this->requierePago = $requierePago;
    }

    /**
     * @return string
     */
    public function getColorRgb()
    {
        return $this->colorRgb;
    }

    /**
     * @param string $colorRgb
     */
    public function setColorRgb($colorRgb)
    {
        $this->colorRgb = $colorRgb;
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
     * @return NivelEstudioView
     */
    public function getNivelEstudio()
    {
        return $this->nivelEstudio;
    }

    /**
     * @param NivelEstudioView $nivelEstudio
     */
    public function setNivelEstudio($nivelEstudio)
    {
        $this->nivelEstudio = $nivelEstudio;
    }

    /**
     * @return ArchivoView
     */
    public function getArchivoCredencialFrontal()
    {
        return $this->archivoCredencialFrontal;
    }

    /**
     * @param ArchivoView $archivoCredencialFrontal
     */
    public function setArchivoCredencialFrontal($archivoCredencialFrontal)
    {
        $this->archivoCredencialFrontal = $archivoCredencialFrontal;
    }

    /**
     * @return ArchivoView
     */
    public function getArchivoCredencialReversa()
    {
        return $this->archivoCredencialReversa;
    }

    /**
     * @param ArchivoView $archivoCredencialReversa
     */
    public function setArchivoCredencialReversa($archivoCredencialReversa)
    {
        $this->archivoCredencialReversa = $archivoCredencialReversa;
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