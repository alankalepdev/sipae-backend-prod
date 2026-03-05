<?php
/**
 * Created by IntelliJ IDEA.
 * User: Antonio Ruiz Duarte
 * Date: 01/01/2017
 * Time: 05:36 AM
 */

namespace AppBundle\Entity\ViewModel\Estudiante;


use AppBundle\Entity\PlanEstudios;

class PlanEstudiosView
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
    private $fechaAprobacion;

    /**
     * @var string
     */
    private $anioInicio;

    /**
     * @var string
     */
    private $anioFin;

    /**
     * @var string
     */
    private $modalidad;

    /**
     * @var string
     */
    private $duracionCiclo;

    /**
     * @var string
     */
    private $objectivos;

    /**
     * @var string
     */
    private $perfilEgresado;

    /**
     * @var integer
     */
    private $horasDocente;

    /**
     * @var integer
     */
    private $horasIndependiente;

    /**
     * @var integer
     */
    private $numeroAsignaturas;

    /**
     * @var integer
     */
    private $sumaCreditos;

    /**
     * @var integer
     */
    private $creditosTesis;

    /**
     * @var integer
     */
    private $totalCreditos;

    /**
     * @var integer
     */
    private $minimaAprobatoria;

    /**
     * @var \DateTime
     */
    private $ultimaActualizacion;

    /**
     * @var ProgramaDocenteView
     */
    private $programaDocente;

    /**
     * @var ArchivoView
     */
    private $archivoCertificado;

    /**
     * @var ArchivoView
     */
    private $archivoDictamen;

    /**
     * @var ArchivoView
     */
    private $archivoEstructura;

    /**
     * @var ArchivoView
     */
    private $archivoEvaluacion;

    /**
     * @var ArchivoView
     */
    private $archivoMapa;

    /**
     * @var EstatusView
     */
    private $estatus;

    /**
     * PlanEstudiosView constructor.
     */
    public function __construct(PlanEstudios $planEstudios)
    {
        $this->setId($planEstudios->getId());
        $this->setClave($planEstudios->getClave());
        $this->setDescripcion($planEstudios->getDescripcion());
        $this->setFechaAprobacion($planEstudios->getFechaAprobacion());
        $this->setAnioInicio($planEstudios->getAnioInicio());
        $this->setAnioFin($planEstudios->getAnioFin());
        $this->setModalidad($planEstudios->getModalidad());
        $this->setDuracionCiclo($planEstudios->getDuracionCiclo());
        $this->setObjectivos($planEstudios->getObjectivos());
        $this->setPerfilEgresado($planEstudios->getPerfilEgresado());
        $this->setHorasDocente($planEstudios->getHorasDocente());
        $this->setHorasIndependiente($planEstudios->getHorasIndependiente());
        $this->setNumeroAsignaturas($planEstudios->getNumeroAsignaturas());
        $this->setSumaCreditos($planEstudios->getSumaCreditos());
        $this->setCreditosTesis($planEstudios->getCreditosTesis());
        $this->setTotalCreditos($planEstudios->getTotalCreditos());
        $this->setMinimaAprobatoria($planEstudios->getMinimaAprobatoria());
        $this->setUltimaActualizacion($planEstudios->getUltimaActualizacion());
        if(!is_null($planEstudios->getIdProgramaDocente())){
            $this->setProgramaDocente(new ProgramaDocenteView($planEstudios->getIdProgramaDocente()));
        }
        if(!is_null($planEstudios->getIdArchivoCertificado())){
            $this->setArchivoCertificado(new ArchivoView($planEstudios->getIdArchivoCertificado()));
        }
        if(!is_null($planEstudios->getIdArchivoDictamen())){
            $this->setArchivoDictamen(new ArchivoView($planEstudios->getIdArchivoDictamen()));
        }
        if(!is_null($planEstudios->getIdArchivoEstructura())){
            $this->setArchivoEstructura(new ArchivoView($planEstudios->getIdArchivoEstructura()));
        }
        if(!is_null($planEstudios->getIdArchivoEvaluacion())){
            $this->setArchivoEvaluacion(new ArchivoView($planEstudios->getIdArchivoEvaluacion()));
        }
        if(!is_null($planEstudios->getIdArchivoMapa())){
            $this->setArchivoMapa(new ArchivoView($planEstudios->getIdArchivoMapa()));
        }
        if(!is_null($planEstudios->getIdProgramaDocente())){
            $this->setEstatus(new EstatusView($planEstudios->getIdEstatus()));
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
    public function getFechaAprobacion()
    {
        return $this->fechaAprobacion;
    }

    /**
     * @param \DateTime $fechaAprobacion
     */
    public function setFechaAprobacion($fechaAprobacion)
    {
        $this->fechaAprobacion = $fechaAprobacion;
    }

    /**
     * @return string
     */
    public function getAnioInicio()
    {
        return $this->anioInicio;
    }

    /**
     * @param string $anioInicio
     */
    public function setAnioInicio($anioInicio)
    {
        $this->anioInicio = $anioInicio;
    }

    /**
     * @return string
     */
    public function getAnioFin()
    {
        return $this->anioFin;
    }

    /**
     * @param string $anioFin
     */
    public function setAnioFin($anioFin)
    {
        $this->anioFin = $anioFin;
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
    public function getDuracionCiclo()
    {
        return $this->duracionCiclo;
    }

    /**
     * @param string $duracionCiclo
     */
    public function setDuracionCiclo($duracionCiclo)
    {
        $this->duracionCiclo = $duracionCiclo;
    }

    /**
     * @return string
     */
    public function getObjectivos()
    {
        return $this->objectivos;
    }

    /**
     * @param string $objectivos
     */
    public function setObjectivos($objectivos)
    {
        $this->objectivos = $objectivos;
    }

    /**
     * @return string
     */
    public function getPerfilEgresado()
    {
        return $this->perfilEgresado;
    }

    /**
     * @param string $perfilEgresado
     */
    public function setPerfilEgresado($perfilEgresado)
    {
        $this->perfilEgresado = $perfilEgresado;
    }

    /**
     * @return int
     */
    public function getHorasDocente()
    {
        return $this->horasDocente;
    }

    /**
     * @param int $horasDocente
     */
    public function setHorasDocente($horasDocente)
    {
        $this->horasDocente = $horasDocente;
    }

    /**
     * @return int
     */
    public function getHorasIndependiente()
    {
        return $this->horasIndependiente;
    }

    /**
     * @param int $horasIndependiente
     */
    public function setHorasIndependiente($horasIndependiente)
    {
        $this->horasIndependiente = $horasIndependiente;
    }

    /**
     * @return int
     */
    public function getNumeroAsignaturas()
    {
        return $this->numeroAsignaturas;
    }

    /**
     * @param int $numeroAsignaturas
     */
    public function setNumeroAsignaturas($numeroAsignaturas)
    {
        $this->numeroAsignaturas = $numeroAsignaturas;
    }

    /**
     * @return int
     */
    public function getSumaCreditos()
    {
        return $this->sumaCreditos;
    }

    /**
     * @param int $sumaCreditos
     */
    public function setSumaCreditos($sumaCreditos)
    {
        $this->sumaCreditos = $sumaCreditos;
    }

    /**
     * @return int
     */
    public function getCreditosTesis()
    {
        return $this->creditosTesis;
    }

    /**
     * @param int $creditosTesis
     */
    public function setCreditosTesis($creditosTesis)
    {
        $this->creditosTesis = $creditosTesis;
    }

    /**
     * @return int
     */
    public function getTotalCreditos()
    {
        return $this->totalCreditos;
    }

    /**
     * @param int $totalCreditos
     */
    public function setTotalCreditos($totalCreditos)
    {
        $this->totalCreditos = $totalCreditos;
    }

    /**
     * @return int
     */
    public function getMinimaAprobatoria()
    {
        return $this->minimaAprobatoria;
    }

    /**
     * @param int $minimaAprobatoria
     */
    public function setMinimaAprobatoria($minimaAprobatoria)
    {
        $this->minimaAprobatoria = $minimaAprobatoria;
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
     * @return ArchivoView
     */
    public function getArchivoCertificado()
    {
        return $this->archivoCertificado;
    }

    /**
     * @param ArchivoView $archivoCertificado
     */
    public function setArchivoCertificado($archivoCertificado)
    {
        $this->archivoCertificado = $archivoCertificado;
    }

    /**
     * @return ArchivoView
     */
    public function getArchivoDictamen()
    {
        return $this->archivoDictamen;
    }

    /**
     * @param ArchivoView $archivoDictamen
     */
    public function setArchivoDictamen($archivoDictamen)
    {
        $this->archivoDictamen = $archivoDictamen;
    }

    /**
     * @return ArchivoView
     */
    public function getArchivoEstructura()
    {
        return $this->archivoEstructura;
    }

    /**
     * @param ArchivoView $archivoEstructura
     */
    public function setArchivoEstructura($archivoEstructura)
    {
        $this->archivoEstructura = $archivoEstructura;
    }

    /**
     * @return ArchivoView
     */
    public function getArchivoEvaluacion()
    {
        return $this->archivoEvaluacion;
    }

    /**
     * @param ArchivoView $archivoEvaluacion
     */
    public function setArchivoEvaluacion($archivoEvaluacion)
    {
        $this->archivoEvaluacion = $archivoEvaluacion;
    }

    /**
     * @return ArchivoView
     */
    public function getArchivoMapa()
    {
        return $this->archivoMapa;
    }

    /**
     * @param ArchivoView $archivoMapa
     */
    public function setArchivoMapa($archivoMapa)
    {
        $this->archivoMapa = $archivoMapa;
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