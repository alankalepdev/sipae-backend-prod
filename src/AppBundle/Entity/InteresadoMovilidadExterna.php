<?php

namespace AppBundle\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * InteresadoMovilidadExterna
 *
 * @ORM\Table(name="interesado_movilidad_externa", indexes={@ORM\Index(name="IDX_C4BEC679F57D32FD", columns={"id_pais"}), @ORM\Index(name="IDX_C4BEC67950BDD1F3", columns={"id_estatus"}), @ORM\Index(name="IDX_C4BEC6799A1F9C0B", columns={"id_medio_difusion"}), @ORM\Index(name="IDX_C4BEC679D9B9C7D", columns={"id_programa_docente"}), @ORM\Index(name="IDX_C4BEC679C00CDAD5", columns={"id_archivo_carta"})})
 * @ORM\Entity
 */
class InteresadoMovilidadExterna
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
     * @ORM\Column(name="nombre", type="string", length=50, nullable=false)
     */
    private $nombre;

    /**
     * @var string
     *
     * @ORM\Column(name="primer_apellido", type="string", length=50, nullable=false)
     */
    private $primerApellido;

    /**
     * @var string
     *
     * @ORM\Column(name="segundo_apellido", type="string", length=50, nullable=true)
     */
    private $segundoApellido;

    /**
     * @var string
     *
     * @ORM\Column(name="email", type="string", length=50, nullable=false)
     */
    private $email;

    /**
     * @var string
     *
     * @ORM\Column(name="casa", type="string", length=50, nullable=true)
     */
    private $casa;

    /**
     * @var string
     *
     * @ORM\Column(name="celular", type="string", length=50, nullable=true)
     */
    private $celular;

    /**
     * @var string
     *
     * @ORM\Column(name="otro_medio_difucion", type="string", length=50, nullable=true)
     */
    private $otroMedioDifucion;

    /**
     * @var string
     *
     * @ORM\Column(name="comentario", type="string", length=250, nullable=true)
     */
    private $comentario;

    /**
     * @var string
     *
     * @ORM\Column(name="institucion_procedencia", type="string", length=50, nullable=true)
     */
    private $institucionProcedencia;

    /**
     * @var string
     *
     * @ORM\Column(name="periodo_cursa", type="string", length=50, nullable=true)
     */
    private $periodoCursa;

    /**
     * @var string
     *
     * @ORM\Column(name="programa_cursa", type="string", length=50, nullable=true)
     */
    private $programaCursa;

    /**
     * @var string
     *
     * @ORM\Column(name="contacto_institucion", type="string", length=250, nullable=true)
     */
    private $contactoInstitucion;

    /**
     * @var string
     *
     * @ORM\Column(name="comentarios_coordinador", type="string", length=500, nullable=true)
     */
    private $comentariosCoordinador;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="fecha_registro", type="datetime", nullable=true)
     */
    private $fechaRegistro;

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
     * @var \AppBundle\Entity\CatPaises
     *
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\CatPaises")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_pais", referencedColumnName="id")
     * })
     */
    private $idPais;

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
     * @var \AppBundle\Entity\CatMediosDifusion
     *
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\CatMediosDifusion")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_medio_difusion", referencedColumnName="id")
     * })
     */
    private $idMedioDifusion;

    /**
     * @var \AppBundle\Entity\Archivos
     *
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\Archivos")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_archivo_carta", referencedColumnName="id")
     * })
     */
    private $idArchivoCarta;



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
     * Set nombre
     *
     * @param string $nombre
     *
     * @return InteresadoMovilidadExterna
     */
    public function setNombre($nombre)
    {
        $this->nombre = $nombre;
    
        return $this;
    }

    /**
     * Get nombre
     *
     * @return string
     */
    public function getNombre()
    {
        return $this->nombre;
    }

    /**
     * Set primerApellido
     *
     * @param string $primerApellido
     *
     * @return InteresadoMovilidadExterna
     */
    public function setPrimerApellido($primerApellido)
    {
        $this->primerApellido = $primerApellido;
    
        return $this;
    }

    /**
     * Get primerApellido
     *
     * @return string
     */
    public function getPrimerApellido()
    {
        return $this->primerApellido;
    }

    /**
     * Set segundoApellido
     *
     * @param string $segundoApellido
     *
     * @return InteresadoMovilidadExterna
     */
    public function setSegundoApellido($segundoApellido)
    {
        $this->segundoApellido = $segundoApellido;
    
        return $this;
    }

    /**
     * Get segundoApellido
     *
     * @return string
     */
    public function getSegundoApellido()
    {
        return $this->segundoApellido;
    }

    /**
     * Set email
     *
     * @param string $email
     *
     * @return InteresadoMovilidadExterna
     */
    public function setEmail($email)
    {
        $this->email = $email;
    
        return $this;
    }

    /**
     * Get email
     *
     * @return string
     */
    public function getEmail()
    {
        return $this->email;
    }

    /**
     * Set casa
     *
     * @param string $casa
     *
     * @return InteresadoMovilidadExterna
     */
    public function setCasa($casa)
    {
        $this->casa = $casa;
    
        return $this;
    }

    /**
     * Get casa
     *
     * @return string
     */
    public function getCasa()
    {
        return $this->casa;
    }

    /**
     * Set celular
     *
     * @param string $celular
     *
     * @return InteresadoMovilidadExterna
     */
    public function setCelular($celular)
    {
        $this->celular = $celular;
    
        return $this;
    }

    /**
     * Get celular
     *
     * @return string
     */
    public function getCelular()
    {
        return $this->celular;
    }

    /**
     * Set otroMedioDifucion
     *
     * @param string $otroMedioDifucion
     *
     * @return InteresadoMovilidadExterna
     */
    public function setOtroMedioDifucion($otroMedioDifucion)
    {
        $this->otroMedioDifucion = $otroMedioDifucion;
    
        return $this;
    }

    /**
     * Get otroMedioDifucion
     *
     * @return string
     */
    public function getOtroMedioDifucion()
    {
        return $this->otroMedioDifucion;
    }

    /**
     * Set comentario
     *
     * @param string $comentario
     *
     * @return InteresadoMovilidadExterna
     */
    public function setComentario($comentario)
    {
        $this->comentario = $comentario;
    
        return $this;
    }

    /**
     * Get comentario
     *
     * @return string
     */
    public function getComentario()
    {
        return $this->comentario;
    }

    /**
     * Set institucionProcedencia
     *
     * @param string $institucionProcedencia
     *
     * @return InteresadoMovilidadExterna
     */
    public function setInstitucionProcedencia($institucionProcedencia)
    {
        $this->institucionProcedencia = $institucionProcedencia;
    
        return $this;
    }

    /**
     * Get institucionProcedencia
     *
     * @return string
     */
    public function getInstitucionProcedencia()
    {
        return $this->institucionProcedencia;
    }

    /**
     * Set periodoCursa
     *
     * @param string $periodoCursa
     *
     * @return InteresadoMovilidadExterna
     */
    public function setPeriodoCursa($periodoCursa)
    {
        $this->periodoCursa = $periodoCursa;
    
        return $this;
    }

    /**
     * Get periodoCursa
     *
     * @return string
     */
    public function getPeriodoCursa()
    {
        return $this->periodoCursa;
    }
    /**
     * Set programaCursa
     *
     * @param string $programaCursa
     *
     * @return InteresadoMovilidadExterna
     */
    public function setProgramaCursa($programaCursa)
    {
        $this->programaCursa = $programaCursa;

        return $this;
    }

    /**
     * Get programaCursa
     *
     * @return string
     */
    public function getProgramaCursa()
    {
        return $this->programaCursa;
    }

    /**
     * Set contactoInstitucion
     *
     * @param string $contactoInstitucion
     *
     * @return InteresadoMovilidadExterna
     */
    public function setContactoInstitucion($contactoInstitucion)
    {
        $this->contactoInstitucion = $contactoInstitucion;
    
        return $this;
    }

    /**
     * Get contactoInstitucion
     *
     * @return string
     */
    public function getContactoInstitucion()
    {
        return $this->contactoInstitucion;
    }

    /**
     * Set comentariosCoordinador
     *
     * @param string $comentariosCoordinador
     *
     * @return InteresadoMovilidadExterna
     */
    public function setComentariosCoordinador($comentariosCoordinador)
    {
        $this->comentariosCoordinador = $comentariosCoordinador;
    
        return $this;
    }

    /**
     * Get comentariosCoordinador
     *
     * @return string
     */
    public function getComentariosCoordinador()
    {
        return $this->comentariosCoordinador;
    }

    /**
     * Set fechaRegistro
     *
     * @param \DateTime $fechaRegistro
     *
     * @return InteresadoMovilidadExterna
     */
    public function setFechaRegistro($fechaRegistro)
    {
        $this->fechaRegistro = $fechaRegistro;
    
        return $this;
    }

    /**
     * Get fechaRegistro
     *
     * @return \DateTime
     */
    public function getFechaRegistro()
    {
        return $this->fechaRegistro;
    }

    /**
     * Set idProgramaDocente
     *
     * @param \AppBundle\Entity\ProgramaDocente $idProgramaDocente
     *
     * @return InteresadoMovilidadExterna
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
     * Set idPais
     *
     * @param \AppBundle\Entity\CatPaises $idPais
     *
     * @return InteresadoMovilidadExterna
     */
    public function setIdPais(\AppBundle\Entity\CatPaises $idPais = null)
    {
        $this->idPais = $idPais;
    
        return $this;
    }

    /**
     * Get idPais
     *
     * @return \AppBundle\Entity\CatPaises
     */
    public function getIdPais()
    {
        return $this->idPais;
    }

    /**
     * Set idEstatus
     *
     * @param \AppBundle\Entity\CatEstatusCatalogos $idEstatus
     *
     * @return InteresadoMovilidadExterna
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
     * Set idMedioDifusion
     *
     * @param \AppBundle\Entity\CatMediosDifusion $idMedioDifusion
     *
     * @return InteresadoMovilidadExterna
     */
    public function setIdMedioDifusion(\AppBundle\Entity\CatMediosDifusion $idMedioDifusion = null)
    {
        $this->idMedioDifusion = $idMedioDifusion;
    
        return $this;
    }

    /**
     * Get idMedioDifusion
     *
     * @return \AppBundle\Entity\CatMediosDifusion
     */
    public function getIdMedioDifusion()
    {
        return $this->idMedioDifusion;
    }

    /**
     * Set idArchivoCarta
     *
     * @param \AppBundle\Entity\Archivos $idArchivoCarta
     *
     * @return InteresadoMovilidadExterna
     */
    public function setIdArchivoCarta(\AppBundle\Entity\Archivos $idArchivoCarta = null)
    {
        $this->idArchivoCarta = $idArchivoCarta;
    
        return $this;
    }

    /**
     * Get idArchivoCarta
     *
     * @return \AppBundle\Entity\Archivos
     */
    public function getIdArchivoCarta()
    {
        return $this->idArchivoCarta;
    }

    public function getNombreCompleto()
    {
        return $this->nombre.' '.$this->primerApellido.' '.$this->segundoApellido;
    }
}
