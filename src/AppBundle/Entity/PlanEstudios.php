<?php

namespace AppBundle\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * PlanEstudios
 *
 * @ORM\Table(name="plan_estudios", indexes={@ORM\Index(name="IDX_57666B07D9B9C7D", columns={"id_programa_docente"}), @ORM\Index(name="IDX_57666B0750BDD1F3", columns={"id_estatus"}), @ORM\Index(name="IDX_57666B07279C5EC9", columns={"id_archivo_certificado"}), @ORM\Index(name="IDX_57666B0754D5239", columns={"id_archivo_dictamen"}), @ORM\Index(name="IDX_57666B07F1A7CC34", columns={"id_archivo_estructura"}), @ORM\Index(name="IDX_57666B07756B4678", columns={"id_archivo_evaluacion"}), @ORM\Index(name="IDX_57666B076E8F962", columns={"id_archivo_mapa"})})
 * @ORM\Entity
 */
class PlanEstudios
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
     * @ORM\Column(name="clave", type="string", length=50, nullable=false)
     */
    private $clave;

    /**
     * @var string
     *
     * @ORM\Column(name="descripcion", type="string", length=500, nullable=false)
     */
    private $descripcion;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="fecha_aprobacion", type="datetime", nullable=false)
     */
    private $fechaAprobacion;

    /**
     * @var string
     *
     * @ORM\Column(name="anio_inicio", type="string", length=50, nullable=false)
     */
    private $anioInicio;

    /**
     * @var string
     *
     * @ORM\Column(name="anio_fin", type="string", length=50, nullable=false)
     */
    private $anioFin;

    /**
     * @var string
     *
     * @ORM\Column(name="modalidad", type="string", length=50, nullable=false)
     */
    private $modalidad;

    /**
     * @var string
     *
     * @ORM\Column(name="duracion_ciclo", type="string", length=50, nullable=false)
     */
    private $duracionCiclo;

    /**
     * @var string
     *
     * @ORM\Column(name="objectivos", type="text", length=-1, nullable=false)
     */
    private $objectivos;

    /**
     * @var string
     *
     * @ORM\Column(name="perfil_egresado", type="text", length=-1, nullable=false)
     */
    private $perfilEgresado;

    /**
     * @var integer
     *
     * @ORM\Column(name="horas_docente", type="integer", nullable=false)
     */
    private $horasDocente;

    /**
     * @var integer
     *
     * @ORM\Column(name="horas_independiente", type="integer", nullable=false)
     */
    private $horasIndependiente;

    /**
     * @var integer
     *
     * @ORM\Column(name="numero_asignaturas", type="integer", nullable=false)
     */
    private $numeroAsignaturas;

    /**
     * @var integer
     *
     * @ORM\Column(name="suma_creditos", type="integer", nullable=false)
     */
    private $sumaCreditos;

    /**
     * @var integer
     *
     * @ORM\Column(name="creditos_tesis", type="integer", nullable=false)
     */
    private $creditosTesis;

    /**
     * @var integer
     *
     * @ORM\Column(name="total_creditos", type="integer", nullable=false)
     */
    private $totalCreditos;

    /**
     * @var integer
     *
     * @ORM\Column(name="minima_aprobatoria", type="integer", nullable=true)
     */
    private $minimaAprobatoria;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="ultima_actualizacion", type="datetime", nullable=false)
     */
    private $ultimaActualizacion;

    /**
     * @var \AppBundle\Entity\ProgramaDocente
     *
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\ProgramaDocente")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_programa_docente", referencedColumnName="id")
     * })
     */
    private $idProgramaDocente;

    /**
     * @var \AppBundle\Entity\Archivos
     *
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\Archivos")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_archivo_certificado", referencedColumnName="id")
     * })
     */
    private $idArchivoCertificado;

    /**
     * @var \AppBundle\Entity\Archivos
     *
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\Archivos")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_archivo_dictamen", referencedColumnName="id")
     * })
     */
    private $idArchivoDictamen;

    /**
     * @var \AppBundle\Entity\Archivos
     *
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\Archivos")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_archivo_estructura", referencedColumnName="id")
     * })
     */
    private $idArchivoEstructura;

    /**
     * @var \AppBundle\Entity\Archivos
     *
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\Archivos")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_archivo_evaluacion", referencedColumnName="id")
     * })
     */
    private $idArchivoEvaluacion;

    /**
     * @var \AppBundle\Entity\Archivos
     *
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\Archivos")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_archivo_mapa", referencedColumnName="id")
     * })
     */
    private $idArchivoMapa;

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
     * @ORM\OneToMany(targetEntity="AppBundle\Entity\PlanEstudiosMaterias", mappedBy="idPlanEstudios")
     */
    private $materias;

    public function __construct() {
        $this->materias = new \Doctrine\Common\Collections\ArrayCollection();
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
     * Set clave
     *
     * @param string $clave
     *
     * @return PlanEstudios
     */
    public function setClave($clave)
    {
        $this->clave = $clave;
    
        return $this;
    }

    /**
     * Get clave
     *
     * @return string
     */
    public function getClave()
    {
        return $this->clave;
    }

    /**
     * Set descripcion
     *
     * @param string $descripcion
     *
     * @return PlanEstudios
     */
    public function setDescripcion($descripcion)
    {
        $this->descripcion = $descripcion;
    
        return $this;
    }

    /**
     * Get descripcion
     *
     * @return string
     */
    public function getDescripcion()
    {
        return $this->descripcion;
    }

    /**
     * Set fechaAprobacion
     *
     * @param \DateTime $fechaAprobacion
     *
     * @return PlanEstudios
     */
    public function setFechaAprobacion($fechaAprobacion)
    {
        $this->fechaAprobacion = $fechaAprobacion;
    
        return $this;
    }

    /**
     * Get fechaAprobacion
     *
     * @return \DateTime
     */
    public function getFechaAprobacion()
    {
        return $this->fechaAprobacion;
    }

    /**
     * Set anioInicio
     *
     * @param string $anioInicio
     *
     * @return PlanEstudios
     */
    public function setAnioInicio($anioInicio)
    {
        $this->anioInicio = $anioInicio;
    
        return $this;
    }

    /**
     * Get anioInicio
     *
     * @return string
     */
    public function getAnioInicio()
    {
        return $this->anioInicio;
    }

    /**
     * Set anioFin
     *
     * @param string $anioFin
     *
     * @return PlanEstudios
     */
    public function setAnioFin($anioFin)
    {
        $this->anioFin = $anioFin;
    
        return $this;
    }

    /**
     * Get anioFin
     *
     * @return string
     */
    public function getAnioFin()
    {
        return $this->anioFin;
    }

    /**
     * Set modalidad
     *
     * @param string $modalidad
     *
     * @return PlanEstudios
     */
    public function setModalidad($modalidad)
    {
        $this->modalidad = $modalidad;
    
        return $this;
    }

    /**
     * Get modalidad
     *
     * @return string
     */
    public function getModalidad()
    {
        return $this->modalidad;
    }

    /**
     * Set duracionCiclo
     *
     * @param string $duracionCiclo
     *
     * @return PlanEstudios
     */
    public function setDuracionCiclo($duracionCiclo)
    {
        $this->duracionCiclo = $duracionCiclo;
    
        return $this;
    }

    /**
     * Get duracionCiclo
     *
     * @return string
     */
    public function getDuracionCiclo()
    {
        return $this->duracionCiclo;
    }

    /**
     * Set objectivos
     *
     * @param string $objectivos
     *
     * @return PlanEstudios
     */
    public function setObjectivos($objectivos)
    {
        $this->objectivos = $objectivos;
    
        return $this;
    }

    /**
     * Get objectivos
     *
     * @return string
     */
    public function getObjectivos()
    {
        return $this->objectivos;
    }

    /**
     * Set perfilEgresado
     *
     * @param string $perfilEgresado
     *
     * @return PlanEstudios
     */
    public function setPerfilEgresado($perfilEgresado)
    {
        $this->perfilEgresado = $perfilEgresado;
    
        return $this;
    }

    /**
     * Get perfilEgresado
     *
     * @return string
     */
    public function getPerfilEgresado()
    {
        return $this->perfilEgresado;
    }

    /**
     * Set horasDocente
     *
     * @param integer $horasDocente
     *
     * @return PlanEstudios
     */
    public function setHorasDocente($horasDocente)
    {
        $this->horasDocente = $horasDocente;
    
        return $this;
    }

    /**
     * Get horasDocente
     *
     * @return integer
     */
    public function getHorasDocente()
    {
        return $this->horasDocente;
    }

    /**
     * Set horasIndependiente
     *
     * @param integer $horasIndependiente
     *
     * @return PlanEstudios
     */
    public function setHorasIndependiente($horasIndependiente)
    {
        $this->horasIndependiente = $horasIndependiente;
    
        return $this;
    }

    /**
     * Get horasIndependiente
     *
     * @return integer
     */
    public function getHorasIndependiente()
    {
        return $this->horasIndependiente;
    }

    /**
     * Set numeroAsignaturas
     *
     * @param integer $numeroAsignaturas
     *
     * @return PlanEstudios
     */
    public function setNumeroAsignaturas($numeroAsignaturas)
    {
        $this->numeroAsignaturas = $numeroAsignaturas;
    
        return $this;
    }

    /**
     * Get numeroAsignaturas
     *
     * @return integer
     */
    public function getNumeroAsignaturas()
    {
        return $this->numeroAsignaturas;
    }

    /**
     * Set sumaCreditos
     *
     * @param integer $sumaCreditos
     *
     * @return PlanEstudios
     */
    public function setSumaCreditos($sumaCreditos)
    {
        $this->sumaCreditos = $sumaCreditos;
    
        return $this;
    }

    /**
     * Get sumaCreditos
     *
     * @return integer
     */
    public function getSumaCreditos()
    {
        return $this->sumaCreditos;
    }

    /**
     * Set creditosTesis
     *
     * @param integer $creditosTesis
     *
     * @return PlanEstudios
     */
    public function setCreditosTesis($creditosTesis)
    {
        $this->creditosTesis = $creditosTesis;
    
        return $this;
    }

    /**
     * Get creditosTesis
     *
     * @return integer
     */
    public function getCreditosTesis()
    {
        return $this->creditosTesis;
    }

    /**
     * Set totalCreditos
     *
     * @param integer $totalCreditos
     *
     * @return PlanEstudios
     */
    public function setTotalCreditos($totalCreditos)
    {
        $this->totalCreditos = $totalCreditos;
    
        return $this;
    }

    /**
     * Get totalCreditos
     *
     * @return integer
     */
    public function getTotalCreditos()
    {
        return $this->totalCreditos;
    }

    /**
     * Set minimaAprobatoria
     *
     * @param integer $minimaAprobatoria
     *
     * @return PlanEstudios
     */
    public function setMinimaAprobatoria($minimaAprobatoria)
    {
        $this->minimaAprobatoria = $minimaAprobatoria;
    
        return $this;
    }

    /**
     * Get minimaAprobatoria
     *
     * @return integer
     */
    public function getMinimaAprobatoria()
    {
        return $this->minimaAprobatoria;
    }

    /**
     * Set ultimaActualizacion
     *
     * @param \DateTime $ultimaActualizacion
     *
     * @return PlanEstudios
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
     * Set idProgramaDocente
     *
     * @param \AppBundle\Entity\ProgramaDocente $idProgramaDocente
     *
     * @return PlanEstudios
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
     * Set idArchivoCertificado
     *
     * @param \AppBundle\Entity\Archivos $idArchivoCertificado
     *
     * @return PlanEstudios
     */
    public function setIdArchivoCertificado(\AppBundle\Entity\Archivos $idArchivoCertificado = null)
    {
        $this->idArchivoCertificado = $idArchivoCertificado;
    
        return $this;
    }

    /**
     * Get idArchivoCertificado
     *
     * @return \AppBundle\Entity\Archivos
     */
    public function getIdArchivoCertificado()
    {
        return $this->idArchivoCertificado;
    }

    /**
     * Set idArchivoDictamen
     *
     * @param \AppBundle\Entity\Archivos $idArchivoDictamen
     *
     * @return PlanEstudios
     */
    public function setIdArchivoDictamen(\AppBundle\Entity\Archivos $idArchivoDictamen = null)
    {
        $this->idArchivoDictamen = $idArchivoDictamen;
    
        return $this;
    }

    /**
     * Get idArchivoDictamen
     *
     * @return \AppBundle\Entity\Archivos
     */
    public function getIdArchivoDictamen()
    {
        return $this->idArchivoDictamen;
    }

    /**
     * Set idArchivoEstructura
     *
     * @param \AppBundle\Entity\Archivos $idArchivoEstructura
     *
     * @return PlanEstudios
     */
    public function setIdArchivoEstructura(\AppBundle\Entity\Archivos $idArchivoEstructura = null)
    {
        $this->idArchivoEstructura = $idArchivoEstructura;
    
        return $this;
    }

    /**
     * Get idArchivoEstructura
     *
     * @return \AppBundle\Entity\Archivos
     */
    public function getIdArchivoEstructura()
    {
        return $this->idArchivoEstructura;
    }

    /**
     * Set idArchivoEvaluacion
     *
     * @param \AppBundle\Entity\Archivos $idArchivoEvaluacion
     *
     * @return PlanEstudios
     */
    public function setIdArchivoEvaluacion(\AppBundle\Entity\Archivos $idArchivoEvaluacion = null)
    {
        $this->idArchivoEvaluacion = $idArchivoEvaluacion;
    
        return $this;
    }

    /**
     * Get idArchivoEvaluacion
     *
     * @return \AppBundle\Entity\Archivos
     */
    public function getIdArchivoEvaluacion()
    {
        return $this->idArchivoEvaluacion;
    }

    /**
     * Set idArchivoMapa
     *
     * @param \AppBundle\Entity\Archivos $idArchivoMapa
     *
     * @return PlanEstudios
     */
    public function setIdArchivoMapa(\AppBundle\Entity\Archivos $idArchivoMapa = null)
    {
        $this->idArchivoMapa = $idArchivoMapa;
    
        return $this;
    }

    /**
     * Get idArchivoMapa
     *
     * @return \AppBundle\Entity\Archivos
     */
    public function getIdArchivoMapa()
    {
        return $this->idArchivoMapa;
    }

    /**
     * Set idEstatus
     *
     * @param \AppBundle\Entity\CatEstatusCatalogos $idEstatus
     *
     * @return PlanEstudios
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
}
