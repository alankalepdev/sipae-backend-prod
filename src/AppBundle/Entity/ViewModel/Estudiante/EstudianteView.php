<?php
/**
 * Created by IntelliJ IDEA.
 * User: Antonio Ruiz Duarte
 * Date: 01/01/2017
 * Time: 03:53 AM
 */

namespace AppBundle\Entity\ViewModel\Estudiante;


use AppBundle\Entity\Estudiantes;

class EstudianteView
{
    private $id;
    private $actividadActual;
    private $numPeriodoActual;
    private $exposicionMotivos;
    private $ultimaActualizacion;
    private $valido;
    private $terminos;
    private $terminosPlan;
    private $terminosPrograma;
    /**
     * @var FolioSolicitudView
     */
    private $folioSolicitud;

    /**
     * @var ArchivoView
     */
    private $archivoFotografica;

    /**
     * @var ArchivoView
     */
    private $archivoFirma;

    /**
     * @var ArchivoView
     */
    private $archivoAutoriza;

    /**
     * @var UsuarioView
     */
    private $usuario;

    /**
     * @var \AppBundle\Entity\DatosPersonales
     */
    private $datosPersonales;

    /**
     * @var \AppBundle\Entity\ContactosEmergencia
     */
    private $contactoEmergencia;
    /**
     * @var \AppBundle\Entity\InformacionComplementaria
     */
    private $complementaria;
    /**
     * @var EstatusView
     */
    private $estatus;
    /**
     * @var \AppBundle\Entity\Grupos
     */
    private $grupo;

    /**
     * @var ConvocatoriaView
     */
    private $convocatoria;

    /**
     * @var PromocionView
     */
    private $promocion;

    /**
     * @var MatriculaView
     */
    private $matricula;

    /**
     * @var \AppBundle\Entity\PeriodoEscolar
     */
    private $periodoActual;

    /**
     * @var LgacView
     */
    private $lgac;

    /**
     * @var TutorView
     */
    private $tutor;

    /**
     * EstudianteView constructor.
     * @param Estudiantes $estudiante
     */
    public function __construct(Estudiantes $estudiante)
    {
        if(!is_null($estudiante)){
            $this->setId($estudiante->getId());
            $this->setActividadActual($estudiante->getActividadActual());
            $this->setNumPeriodoActual($estudiante->getNumPeriodoActual());
            $this->setExposicionMotivos($estudiante->getExposicionMotivos());
            $this->setUltimaActualizacion($estudiante->getUltimaActualizacion());
            $this->setValido($estudiante->getValido());
            $this->setTerminos($estudiante->getTerminos());
            $this->setTerminosPlan($estudiante->getTerminosPlan());
            $this->setTerminosPrograma($estudiante->getTerminosPrograma());
            if(!is_null($estudiante->getIdFolioSolicitud())){
                $this->setFolioSolicitud(new FolioSolicitudView($estudiante->getIdFolioSolicitud()));
            }
            if(!is_null($estudiante->getIdArchivoFotografia())){
                $this->setArchivoFotografica(new ArchivoView($estudiante->getIdArchivoFotografia()));
            }
            if(!is_null($estudiante->getIdArchivoFirma())){
                $this->setArchivoFirma(new ArchivoView($estudiante->getIdArchivoFirma()));
            }
            if(!is_null($estudiante->getIdArchivoAutoriza())){
                $this->setArchivoAutoriza(new ArchivoView($estudiante->getIdArchivoAutoriza()));
            }
            if(!is_null($estudiante->getIdUsuario())){
                $this->setUsuario(new UsuarioView($estudiante->getIdUsuario()));
            }
            $this->setDatosPersonales($estudiante->getIdDatosPersonales());
            $this->setContactoEmergencia($estudiante->getIdContactoEmergencia());
            $this->setComplementaria($estudiante->getIdComplementaria());
            if(!is_null($estudiante->getIdEstatus())) {
                $this->setEstatus(new EstatusView($estudiante->getIdEstatus()));
            }
            $this->setGrupo($estudiante->getIdGrupo());
            if(!is_null($estudiante->getIdConvocatoria())) {
                $this->setConvocatoria(new ConvocatoriaView($estudiante->getIdConvocatoria()));
            }

            if(!is_null($estudiante->getIdPromocion())) {
                $this->setPromocion(new PromocionView($estudiante->getIdPromocion()));
            }
            if(!is_null($estudiante->getIdMatricula())) {
                $this->setMatricula(new MatriculaView($estudiante->getIdMatricula()));
            }
            $this->setPeriodoActual($estudiante->getIdPeriodoActual());
            if(!is_null($estudiante->getIdLgac())) {
                $this->setLgac(new LgacView($estudiante->getIdLgac()));
            }
            if(!is_null($estudiante->getIdTutor())) {
                $this->setTutor(new TutorView($estudiante->getIdTutor()));
            }

        }

    }


    /**
     * @return mixed
     */
    public function getId()
    {
        return $this->id;
    }

    /**
     * @param mixed $id
     */
    public function setId($id)
    {
        $this->id = $id;
    }

    /**
     * @return mixed
     */
    public function getActividadActual()
    {
        return $this->actividadActual;
    }

    /**
     * @param mixed $actividadActual
     */
    public function setActividadActual($actividadActual)
    {
        $this->actividadActual = $actividadActual;
    }

    /**
     * @return mixed
     */
    public function getNumPeriodoActual()
    {
        return $this->numPeriodoActual;
    }

    /**
     * @param mixed $numPeriodoActual
     */
    public function setNumPeriodoActual($numPeriodoActual)
    {
        $this->numPeriodoActual = $numPeriodoActual;
    }

    /**
     * @return mixed
     */
    public function getExposicionMotivos()
    {
        return $this->exposicionMotivos;
    }

    /**
     * @param mixed $exposicionMotivos
     */
    public function setExposicionMotivos($exposicionMotivos)
    {
        $this->exposicionMotivos = $exposicionMotivos;
    }

    /**
     * @return mixed
     */
    public function getUltimaActualizacion()
    {
        return $this->ultimaActualizacion;
    }

    /**
     * @param mixed $ultimaActualizacion
     */
    public function setUltimaActualizacion($ultimaActualizacion)
    {
        $this->ultimaActualizacion = $ultimaActualizacion;
    }

    /**
     * @return mixed
     */
    public function getValido()
    {
        return $this->valido;
    }

    /**
     * @param mixed $valido
     */
    public function setValido($valido)
    {
        $this->valido = $valido;
    }

    /**
     * @return mixed
     */
    public function getTerminos()
    {
        return $this->terminos;
    }

    /**
     * @param mixed $terminos
     */
    public function setTerminos($terminos)
    {
        $this->terminos = $terminos;
    }

    /**
     * @return mixed
     */
    public function getTerminosPlan()
    {
        return $this->terminosPlan;
    }

    /**
     * @param mixed $terminosPlan
     */
    public function setTerminosPlan($terminosPlan)
    {
        $this->terminosPlan = $terminosPlan;
    }

    /**
     * @return mixed
     */
    public function getTerminosPrograma()
    {
        return $this->terminosPrograma;
    }

    /**
     * @param mixed $terminosPrograma
     */
    public function setTerminosPrograma($terminosPrograma)
    {
        $this->terminosPrograma = $terminosPrograma;
    }

    /**
     * @return FolioSolicitudView
     */
    public function getFolioSolicitud()
    {
        return $this->folioSolicitud;
    }

    /**
     * @param FolioSolicitudView $folioSolicitud
     */
    public function setFolioSolicitud($folioSolicitud)
    {
        $this->folioSolicitud = $folioSolicitud;
    }

    /**
     * @return ArchivoView
     */
    public function getArchivoFotografica()
    {
        return $this->archivoFotografica;
    }

    /**
     * @param ArchivoView $archivoFotografica
     */
    public function setArchivoFotografica($archivoFotografica)
    {
        $this->archivoFotografica = $archivoFotografica;
    }

    /**
     * @return ArchivoView
     */
    public function getArchivoFirma()
    {
        return $this->archivoFirma;
    }

    /**
     * @param ArchivoView $archivoFirma
     */
    public function setArchivoFirma($archivoFirma)
    {
        $this->archivoFirma = $archivoFirma;
    }

    /**
     * @return ArchivoView
     */
    public function getArchivoAutoriza()
    {
        return $this->archivoAutoriza;
    }

    /**
     * @param ArchivoView $archivoAutoriza
     */
    public function setArchivoAutoriza($archivoAutoriza)
    {
        $this->archivoAutoriza = $archivoAutoriza;
    }

    /**
     * @return UsuarioView
     */
    public function getUsuario()
    {
        return $this->usuario;
    }

    /**
     * @param UsuarioView $usuario
     */
    public function setUsuario($usuario)
    {
        $this->usuario = $usuario;
    }

    /**
     * @return \AppBundle\Entity\DatosPersonales
     */
    public function getDatosPersonales()
    {
        return $this->datosPersonales;
    }

    /**
     * @param \AppBundle\Entity\DatosPersonales $datosPersonales
     */
    public function setDatosPersonales($datosPersonales)
    {
        $this->datosPersonales = $datosPersonales;
    }

    /**
     * @return \AppBundle\Entity\ContactosEmergencia
     */
    public function getContactoEmergencia()
    {
        return $this->contactoEmergencia;
    }

    /**
     * @param \AppBundle\Entity\ContactosEmergencia $contactoEmergencia
     */
    public function setContactoEmergencia($contactoEmergencia)
    {
        $this->contactoEmergencia = $contactoEmergencia;
    }

    /**
     * @return \AppBundle\Entity\InformacionComplementaria
     */
    public function getComplementaria()
    {
        return $this->complementaria;
    }

    /**
     * @param \AppBundle\Entity\InformacionComplementaria $complementaria
     */
    public function setComplementaria($complementaria)
    {
        $this->complementaria = $complementaria;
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
     * @return \AppBundle\Entity\Grupos
     */
    public function getGrupo()
    {
        return $this->grupo;
    }

    /**
     * @param \AppBundle\Entity\Grupos $grupo
     */
    public function setGrupo($grupo)
    {
        $this->grupo = $grupo;
    }

    /**
     * @return ConvocatoriaView
     */
    public function getConvocatoria()
    {
        return $this->convocatoria;
    }

    /**
     * @param ConvocatoriaView $convocatoria
     */
    public function setConvocatoria($convocatoria)
    {
        $this->convocatoria = $convocatoria;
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
     * @return MatriculaView
     */
    public function getMatricula()
    {
        return $this->matricula;
    }

    /**
     * @param MatriculaView $matricula
     */
    public function setMatricula($matricula)
    {
        $this->matricula = $matricula;
    }

    /**
     * @return \AppBundle\Entity\PeriodoEscolar
     */
    public function getPeriodoActual()
    {
        return $this->periodoActual;
    }

    /**
     * @param \AppBundle\Entity\PeriodoEscolar $periodoActual
     */
    public function setPeriodoActual($periodoActual)
    {
        $this->periodoActual = $periodoActual;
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
     * @return TutorView
     */
    public function getTutor()
    {
        return $this->tutor;
    }

    /**
     * @param TutorView $tutor
     */
    public function setTutor($tutor)
    {
        $this->tutor = $tutor;
    }


}