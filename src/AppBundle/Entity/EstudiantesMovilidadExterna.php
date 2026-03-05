<?php

namespace AppBundle\Entity;

use Doctrine\ORM\Mapping as ORM;
use JMS\Serializer\Annotation\MaxDepth;

/**
 * EstudiantesMovilidadExterna
 *
 * @ORM\Table(name="estudiantes_movilidad_externa", indexes={@ORM\Index(name="IDX_3373064250BDD1F3", columns={"id_estatus"}), @ORM\Index(name="IDX_33730642646F7C91", columns={"id_datos_personales"}), @ORM\Index(name="IDX_33730642FCF8192D", columns={"id_usuario"}), @ORM\Index(name="IDX_337306425D68A5AB", columns={"id_datos_academicos"}), @ORM\Index(name="IDX_337306423F2D7CD", columns={"id_investigador_anfitrion"}), @ORM\Index(name="IDX_3373064295EAA4A2", columns={"id_matricula"}), @ORM\Index(name="IDX_337306428CE6AED0", columns={"id_promocion"}), @ORM\Index(name="IDX_337306428CE6AED3", columns={"id_contacto_emergencia"}), @ORM\Index(name="IDX_337309028CE6AEM9", columns={"id_programa_docente"}), @ORM\Index(name="IDX_337302028CE9AEM1", columns={"id_periodo_actual"})})
 * @ORM\Entity
 */
class EstudiantesMovilidadExterna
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
     * @var integer
     *
     * @ORM\Column(name="num_periodo_actual", type="integer", nullable=true)
     */
    private $numPeriodoActual;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="ultima_actualizacion", type="datetime", nullable=true)
     */
    private $ultimaActualizacion = 'CURRENT_TIMESTAMP';

    /**
     * @var \AppBundle\Entity\InvestigadorAnfitrion
     *
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\InvestigadorAnfitrion")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_investigador_anfitrion", referencedColumnName="id")
     * })
     */
    private $idInvestigadorAnfitrion;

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
     * @var \AppBundle\Entity\DatosPersonales
     *
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\DatosPersonales")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_datos_personales", referencedColumnName="id")
     * })
     */
    private $idDatosPersonales;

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
     * @var \AppBundle\Entity\DatosAcademicosMovilidadExterna
     *
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\DatosAcademicosMovilidadExterna")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_datos_academicos", referencedColumnName="id")
     * })
     */
    private $idDatosAcademicos;

    /**
     * @var \AppBundle\Entity\Matriculas
     *
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\Matriculas")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_matricula", referencedColumnName="id")
     * })
     */
    private $idMatricula;

    /**
     * @var \AppBundle\Entity\Promociones
     *
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\Promociones")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_promocion", referencedColumnName="id")
     * })
     */
    private $idPromocion;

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
     * @var \AppBundle\Entity\ProgramaDocente
     *
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\ProgramaDocente")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_programa_docente", referencedColumnName="id")
     * })
     */
    private $idProgramaDocente;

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
     * Get id
     *
     * @return integer
     */
    public function getId()
    {
        return $this->id;
    }

    /**
     * Set numPeriodoActual
     *
     * @param integer $numPeriodoActual
     *
     * @return EstudiantesMovilidadExterna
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
     * Set ultimaActualizacion
     *
     * @param \DateTime $ultimaActualizacion
     *
     * @return EstudiantesMovilidadExterna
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
     * Set idInvestigadorAnfitrion
     *
     * @param \AppBundle\Entity\InvestigadorAnfitrion $idInvestigadorAnfitrion
     *
     * @return EstudiantesMovilidadExterna
     */
    public function setIdInvestigadorAnfitrion(\AppBundle\Entity\InvestigadorAnfitrion $idInvestigadorAnfitrion = null)
    {
        $this->idInvestigadorAnfitrion = $idInvestigadorAnfitrion;
    
        return $this;
    }

    /**
     * Get idInvestigadorAnfitrion
     *
     * @return \AppBundle\Entity\InvestigadorAnfitrion
     */
    public function getIdInvestigadorAnfitrion()
    {
        return $this->idInvestigadorAnfitrion;
    }

    /**
     * Set idEstatus
     *
     * @param \AppBundle\Entity\CatEstatusCatalogos $idEstatus
     *
     * @return EstudiantesMovilidadExterna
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
     * Set idDatosPersonales
     *
     * @param \AppBundle\Entity\DatosPersonales $idDatosPersonales
     *
     * @return EstudiantesMovilidadExterna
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
     * Set idUsuario
     *
     * @param \AppBundle\Entity\Usuarios $idUsuario
     *
     * @return EstudiantesMovilidadExterna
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
     * Set idDatosAcademicos
     *
     * @param \AppBundle\Entity\DatosAcademicosMovilidadExterna $idDatosAcademicos
     *
     * @return EstudiantesMovilidadExterna
     */
    public function setIdDatosAcademicos(\AppBundle\Entity\DatosAcademicosMovilidadExterna $idDatosAcademicos = null)
    {
        $this->idDatosAcademicos = $idDatosAcademicos;
    
        return $this;
    }

    /**
     * Get idDatosAcademicos
     *
     * @return \AppBundle\Entity\DatosAcademicosMovilidadExterna
     */
    public function getIdDatosAcademicos()
    {
        return $this->idDatosAcademicos;
    }

    /**
     * Set idMatricula
     *
     * @param \AppBundle\Entity\Matriculas $idMatricula
     *
     * @return EstudiantesMovilidadExterna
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
     * Set idPromocion
     *
     * @param \AppBundle\Entity\Promociones $idPromocion
     *
     * @return EstudiantesMovilidadExterna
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
     * Set idContactoEmergencia
     *
     * @param \AppBundle\Entity\ContactosEmergencia $idContactoEmergencia
     *
     * @return EstudiantesMovilidadExterna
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
     * Set idProgramaDocente
     *
     * @param \AppBundle\Entity\ProgramaDocente $idProgramaDocente
     *
     * @return EstudiantesMovilidadExterna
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
     * Set idPeriodoActual
     *
     * @param \AppBundle\Entity\PeriodoEscolar $idPeriodoActual
     *
     * @return EstudiantesMovilidadExterna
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
}
