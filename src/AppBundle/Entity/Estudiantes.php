<?php

namespace AppBundle\Entity;

use Doctrine\ORM\Mapping as ORM;
use JMS\Serializer\Annotation\MaxDepth;

/**
 * Estudiantes
 *
 * @ORM\Table(name="estudiantes", indexes={@ORM\Index(name="IDX_B3522F6195EAA4A2", columns={"id_matricula"}), @ORM\Index(name="IDX_B3522F61956257E0", columns={"id_archivo_fotografia"}), @ORM\Index(name="IDX_B3522F615658D452", columns={"id_archivo_firma"}), @ORM\Index(name="IDX_B3522F61FC707DF5", columns={"id_archivo_autoriza"}), @ORM\Index(name="IDX_B3522F615E5A88C8", columns={"id_folio_solicitud"}), @ORM\Index(name="IDX_B3522F61FCF8192D", columns={"id_usuario"}), @ORM\Index(name="IDX_B3522F61646F7C91", columns={"id_datos_personales"}), @ORM\Index(name="IDX_B3522F619E71F8D3", columns={"id_contacto_emergencia"}), @ORM\Index(name="IDX_B3522F6156BB2D2D", columns={"id_complementaria"}), @ORM\Index(name="IDX_B3522F6150BDD1F3", columns={"id_estatus"}), @ORM\Index(name="IDX_B3522F61628BDAE3", columns={"id_grupo"}), @ORM\Index(name="IDX_B3522F614EB64553", columns={"id_convocatoria"}), @ORM\Index(name="IDX_B3522F618CE6AED0", columns={"id_promocion"}), @ORM\Index(name="IDX_B3522F61980C3684", columns={"id_periodo_actual"}), @ORM\Index(name="IDX_B3522F613E513C04", columns={"id_lgac"}),  @ORM\Index(name="IDX_B7522F813E513C09", columns={"id_tutor"})})
 * @ORM\Entity
 */
class Estudiantes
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
     * @ORM\Column(name="actividad_actual", type="string", length=3000, nullable=true)
     */
    private $actividadActual;

    /**
     * @var integer
     *
     * @ORM\Column(name="num_periodo_actual", type="integer", nullable=true)
     */
    private $numPeriodoActual;

     /**
      * @var string
      *
      * @ORM\Column(name="exposicion_motivos", type="text", length=-1, nullable=true)
      */
    private $exposicionMotivos;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="ultima_actualizacion", type="datetime", nullable=false)
     */
    private $ultimaActualizacion;

    /**
     * @var boolean
     *
     * @ORM\Column(name="valido", type="boolean", nullable=false)
     */
    private $valido;

    /**
     * @var boolean
     *
     * @ORM\Column(name="terminos", type="boolean", nullable=true)
     */
    private $terminos;

    /**
     * @var boolean
     *
     * @ORM\Column(name="terminosPlan", type="boolean", nullable=true)
     */
    private $terminosPlan;

    /**
     * @var boolean
     *
     * @ORM\Column(name="terminosPrograma", type="boolean", nullable=true)
     */
    private $terminosPrograma;

    /**
     * @var \AppBundle\Entity\FoliosSolicitudes
     * @MaxDepth(3)
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\FoliosSolicitudes")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_folio_solicitud", referencedColumnName="id")
     * })
     */
    private $idFolioSolicitud;

    /**
     * @var \AppBundle\Entity\Archivos
     *
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\Archivos")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_archivo_fotografia", referencedColumnName="id")
     * })
     */
    private $idArchivoFotografia;

    /**
     * @var \AppBundle\Entity\Archivos
     *
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\Archivos")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_archivo_firma", referencedColumnName="id")
     * })
     */
    private $idArchivoFirma;

    /**
     * @var \AppBundle\Entity\Archivos
     *
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\Archivos")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_archivo_autoriza", referencedColumnName="id")
     * })
     */
    private $idArchivoAutoriza;

    /**
     * @var \AppBundle\Entity\Usuarios
     * @MaxDepth(3)
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\Usuarios")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_usuario", referencedColumnName="id")
     * })
     */
    private $idUsuario;

    /**
     * @var \AppBundle\Entity\DatosPersonales
     *
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\DatosPersonales")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_datos_personales", referencedColumnName="id")
     * })
     */
    private $idDatosPersonales;

    /**
     * @var \AppBundle\Entity\ContactosEmergencia
     *
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\ContactosEmergencia")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_contacto_emergencia", referencedColumnName="id")
     * })
     */
    private $idContactoEmergencia;

    /**
     * @var \AppBundle\Entity\InformacionComplementaria
     *
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\InformacionComplementaria")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_complementaria", referencedColumnName="id")
     * })
     */
    private $idComplementaria;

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
     * @var \AppBundle\Entity\Grupos
     *
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\Grupos")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_grupo", referencedColumnName="id")
     * })
     */
    private $idGrupo;

    /**
     * @var \AppBundle\Entity\Convocatoria
     * @MaxDepth(3)
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\Convocatoria")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_convocatoria", referencedColumnName="id")
     * })
     */
    private $idConvocatoria;

    /**
     * @var \AppBundle\Entity\Promociones
     * @MaxDepth(3)
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\Promociones")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_promocion", referencedColumnName="id")
     * })
     */
    private $idPromocion;

    /**
     * @var \AppBundle\Entity\Matriculas
     * @MaxDepth(1)
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\Matriculas")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_matricula", referencedColumnName="id")
     * })
     */
    private $idMatricula;

    /**
     * @var \AppBundle\Entity\PeriodoEscolar
     *
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\PeriodoEscolar")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_periodo_actual", referencedColumnName="id")
     * })
     */
    private $idPeriodoActual;

    /**
     * @var \AppBundle\Entity\Lgac
     *
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\Lgac")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_lgac", referencedColumnName="id")
     * })
     */
    private $idLgac;

    /**
     * @var \AppBundle\Entity\Tutores
     *
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\Tutores")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_tutor", referencedColumnName="id")
     * })
     */
    private $idTutor;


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
     * Set actividadActual
     *
     * @param string $actividadActual
     *
     * @return Estudiantes
     */
    public function setActividadActual($actividadActual)
    {
        $this->actividadActual = $actividadActual;
    
        return $this;
    }

    /**
     * Get actividadActual
     *
     * @return string
     */
    public function getActividadActual()
    {
        return $this->actividadActual;
    }

    /**
     * Set numPeriodoActual
     *
     * @param integer $numPeriodoActual
     *
     * @return Estudiantes
     */
    public function setNumPeriodoActual($numPeriodoActual)
    {
        $this->numPeriodoActual = $numPeriodoActual;

        return $this;
    }

    /**
     * Get numPeriodoActual
     *
     * @return integer
     */
    public function getNumPeriodoActual()
    {
        return $this->numPeriodoActual;
    }

    /**
     * Set exposicionMotivos
     *
     * @param string $exposicionMotivos
     *
     * @return Estudiantes
     */
    public function setExposicionMotivos($exposicionMotivos)
    {
        $this->exposicionMotivos = $exposicionMotivos;

        return $this;
    }

    /**
     * Get exposicionMotivos
     *
     * @return string
     */
    public function getExposicionMotivos()
    {
        return $this->exposicionMotivos;
    }

    /**
     * Set ultimaActualizacion
     *
     * @param \DateTime $ultimaActualizacion
     *
     * @return Estudiantes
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
     * Set valido
     *
     * @param boolean $valido
     *
     * @return Estudiantes
     */
    public function setValido($valido)
    {
        $this->valido = $valido;
    
        return $this;
    }

    /**
     * Get valido
     *
     * @return boolean
     */
    public function getValido()
    {
        return $this->valido;
    }

    /**
     * Set terminos
     *
     * @param boolean $terminos
     *
     * @return Estudiantes
     */
    public function setTerminos($terminos)
    {
        $this->terminos = $terminos;

        return $this;
    }

    /**
     * Get terminos
     *
     * @return boolean
     */
    public function getTerminos()
    {
        return $this->terminos;
    }

    /**
     * Set terminosPlan
     *
     * @param boolean $terminosPlan
     *
     * @return Estudiantes
     */
    public function setTerminosPlan($terminosPlan)
    {
        $this->terminosPlan = $terminosPlan;

        return $this;
    }

    /**
     * Get terminosPlan
     *
     * @return boolean
     */
    public function getTerminosPlan()
    {
        return $this->terminosPlan;
    }

    /**
     * Set terminosPrograma
     *
     * @param boolean $terminosPrograma
     *
     * @return Estudiantes
     */
    public function setTerminosPrograma($terminosPrograma)
    {
        $this->terminosPrograma = $terminosPrograma;

        return $this;
    }

    /**
     * Get terminosPrograma
     *
     * @return boolean
     */
    public function getTerminosPrograma()
    {
        return $this->terminosPrograma;
    }

    /**
     * Set idFolioSolicitud
     *
     * @param \AppBundle\Entity\FoliosSolicitudes $idFolioSolicitud
     *
     * @return Estudiantes
     */
    public function setIdFolioSolicitud(\AppBundle\Entity\FoliosSolicitudes $idFolioSolicitud = null)
    {
        $this->idFolioSolicitud = $idFolioSolicitud;
    
        return $this;
    }

    /**
     * Get idFolioSolicitud
     *
     * @return \AppBundle\Entity\FoliosSolicitudes
     */
    public function getIdFolioSolicitud()
    {
        return $this->idFolioSolicitud;
    }

    /**
     * Set idArchivoFotografia
     *
     * @param \AppBundle\Entity\Archivos $idArchivoFotografia
     *
     * @return Estudiantes
     */
    public function setIdArchivoFotografia(\AppBundle\Entity\Archivos $idArchivoFotografia = null)
    {
        $this->idArchivoFotografia = $idArchivoFotografia;
    
        return $this;
    }

    /**
     * Get idArchivoFotografia
     *
     * @return \AppBundle\Entity\Archivos
     */
    public function getIdArchivoFotografia()
    {
        return $this->idArchivoFotografia;
    }

    /**
     * Set idArchivoFirma
     *
     * @param \AppBundle\Entity\Archivos $idArchivoFirma
     *
     * @return Estudiantes
     */
    public function setIdArchivoFirma(\AppBundle\Entity\Archivos $idArchivoFirma = null)
    {
        $this->idArchivoFirma = $idArchivoFirma;
    
        return $this;
    }

    /**
     * Get idArchivoFirma
     *
     * @return \AppBundle\Entity\Archivos
     */
    public function getIdArchivoFirma()
    {
        return $this->idArchivoFirma;
    }

    /**
     * Set idArchivoAutoriza
     *
     * @param \AppBundle\Entity\Archivos $idArchivoAutoriza
     *
     * @return Estudiantes
     */
    public function setIdArchivoAutoriza(\AppBundle\Entity\Archivos $idArchivoAutoriza = null)
    {
        $this->idArchivoAutoriza = $idArchivoAutoriza;
    
        return $this;
    }

    /**
     * Get idArchivoAutoriza
     *
     * @return \AppBundle\Entity\Archivos
     */
    public function getIdArchivoAutoriza()
    {
        return $this->idArchivoAutoriza;
    }

    /**
     * Set idUsuario
     *
     * @param \AppBundle\Entity\Usuarios $idUsuario
     *
     * @return Estudiantes
     */
    public function setIdUsuario(\AppBundle\Entity\Usuarios $idUsuario = null)
    {
        $this->idUsuario = $idUsuario;
    
        return $this;
    }

    /**
     * Get idUsuario
     *
     * @return \AppBundle\Entity\Usuarios
     */
    public function getIdUsuario()
    {
        return $this->idUsuario;
    }

    /**
     * Set idDatosPersonales
     *
     * @param \AppBundle\Entity\DatosPersonales $idDatosPersonales
     *
     * @return Estudiantes
     */
    public function setIdDatosPersonales(\AppBundle\Entity\DatosPersonales $idDatosPersonales = null)
    {
        $this->idDatosPersonales = $idDatosPersonales;
    
        return $this;
    }

    /**
     * Get idDatosPersonales
     *
     * @return \AppBundle\Entity\DatosPersonales
     */
    public function getIdDatosPersonales()
    {
        return $this->idDatosPersonales;
    }

    /**
     * Set idContactoEmergencia
     *
     * @param \AppBundle\Entity\ContactosEmergencia $idContactoEmergencia
     *
     * @return Estudiantes
     */
    public function setIdContactoEmergencia(\AppBundle\Entity\ContactosEmergencia $idContactoEmergencia = null)
    {
        $this->idContactoEmergencia = $idContactoEmergencia;
    
        return $this;
    }

    /**
     * Get idContactoEmergencia
     *
     * @return \AppBundle\Entity\ContactosEmergencia
     */
    public function getIdContactoEmergencia()
    {
        return $this->idContactoEmergencia;
    }

    /**
     * Set idComplementaria
     *
     * @param \AppBundle\Entity\InformacionComplementaria $idComplementaria
     *
     * @return Estudiantes
     */
    public function setIdComplementaria(\AppBundle\Entity\InformacionComplementaria $idComplementaria = null)
    {
        $this->idComplementaria = $idComplementaria;
    
        return $this;
    }

    /**
     * Get idComplementaria
     *
     * @return \AppBundle\Entity\InformacionComplementaria
     */
    public function getIdComplementaria()
    {
        return $this->idComplementaria;
    }

    /**
     * Set idEstatus
     *
     * @param \AppBundle\Entity\CatEstatusCatalogos $idEstatus
     *
     * @return Estudiantes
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
     * Set idGrupo
     *
     * @param \AppBundle\Entity\Grupos $idGrupo
     *
     * @return Estudiantes
     */
    public function setIdGrupo(\AppBundle\Entity\Grupos $idGrupo = null)
    {
        $this->idGrupo = $idGrupo;
    
        return $this;
    }

    /**
     * Get idGrupo
     *
     * @return \AppBundle\Entity\Grupos
     */
    public function getIdGrupo()
    {
        return $this->idGrupo;
    }

    /**
     * Set idConvocatoria
     *
     * @param \AppBundle\Entity\Convocatoria $idConvocatoria
     *
     * @return Estudiantes
     */
    public function setIdConvocatoria(\AppBundle\Entity\Convocatoria $idConvocatoria = null)
    {
        $this->idConvocatoria = $idConvocatoria;
    
        return $this;
    }

    /**
     * Get idConvocatoria
     *
     * @return \AppBundle\Entity\Convocatoria
     */
    public function getIdConvocatoria()
    {
        return $this->idConvocatoria;
    }

    /**
     * Set idPromocion
     *
     * @param \AppBundle\Entity\Promociones $idPromocion
     *
     * @return Estudiantes
     */
    public function setIdPromocion(\AppBundle\Entity\Promociones $idPromocion = null)
    {
        $this->idPromocion = $idPromocion;
    
        return $this;
    }

    /**
     * Get idPromocion
     *
     * @return \AppBundle\Entity\Promociones
     */
    public function getIdPromocion()
    {
        return $this->idPromocion;
    }

    /**
     * Set idMatricula
     *
     * @param \AppBundle\Entity\Matriculas $idMatricula
     *
     * @return Estudiantes
     */
    public function setIdMatricula(\AppBundle\Entity\Matriculas $idMatricula = null)
    {
        $this->idMatricula = $idMatricula;
    
        return $this;
    }

    /**
     * Get idMatricula
     *
     * @return \AppBundle\Entity\Matriculas
     */
    public function getIdMatricula()
    {
        return $this->idMatricula;
    }

    /**
     * Set idPeriodoActual
     *
     * @param \AppBundle\Entity\PeriodoEscolar $idPeriodoActual
     *
     * @return Estudiantes
     */
    public function setIdPeriodoActual(\AppBundle\Entity\PeriodoEscolar $idPeriodoActual = null)
    {
        $this->idPeriodoActual = $idPeriodoActual;

        return $this;
    }

    /**
     * Get idPeriodoActual
     *
     * @return \AppBundle\Entity\PeriodoEscolar
     */
    public function getIdPeriodoActual()
    {
        return $this->idPeriodoActual;
    }

    /**
     * Set idLgac
     *
     * @param \AppBundle\Entity\Lgac $idLgac
     *
     * @return Estudiantes
     */
    public function setIdLgac(\AppBundle\Entity\Lgac $idLgac = null)
    {
        $this->idLgac = $idLgac;

        return $this;
    }

    /**
     * Get idLgac
     *
     * @return \AppBundle\Entity\Lgac
     */
    public function getIdLgac()
    {
        return $this->idLgac;
    }

    /**
     * Set idTutor
     *
     * @param \AppBundle\Entity\Tutores $idTutor
     *
     * @return Estudiantes
     */
    public function setIdTutor(\AppBundle\Entity\Tutores $idTutor = null)
    {
        $this->idTutor = $idTutor;

        return $this;
    }

    /**
     * Get idTutor
     *
     * @return \AppBundle\Entity\Tutores
     */
    public function getIdTutor()
    {
        return $this->idTutor;
    }



    public function getFolioSolicitud()
    {
        $folioSolicitud = '';
        if (!(is_null($this->idFolioSolicitud))) {
            $folioSolicitud = 'C'.
            $this->idFolioSolicitud->getAnio() .
            '/' .
            $this->validacionAbreviatura() .
            '-' .
            $this->idFolioSolicitud->getConsecutivo() .
            $this->validacionExtranjero();
        }

        return $folioSolicitud;

    }

    public function validacionAbreviatura(){
        return ( $this->idFolioSolicitud->getIdProgramaDocente())?
            $this->idFolioSolicitud->getIdProgramaDocente()->getAbreviatura():
            '';
    }

    public function validacionExtranjero(){
        return $this->idFolioSolicitud->isExtranjero() == 1 ? 'E': '';
    }
}
