<?php

namespace AppBundle\Entity;

use Doctrine\ORM\Mapping as ORM;
use JMS\Serializer\Annotation\MaxDepth;

/**
 * MovilidadCurricular
 *
 * @ORM\Table(name="movilidad_curricular", indexes={@ORM\Index(name="IDX_7C33FE7B9EB5BF7A", columns={"id_estudiante"}), @ORM\Index(name="IDX_7C33FE7B758C9ED1", columns={"id_convenio"}), @ORM\Index(name="IDX_7C33FE7BF57D32FD", columns={"id_pais"}), @ORM\Index(name="IDX_7C33FE7B50BDD1F3", columns={"id_estatus"}), @ORM\Index(name="IDX_7C33FE7B50BDD1Z4", columns={"id_tipo_movilidad"}), @ORM\Index(name="IDX_7C33FE7B50BDD1H9", columns={"id_estudiante_materia_impartida"}), @ORM\Index(name="IDX_7C33FE7B50BDD1F7", columns={"id_documento_movilidad_curricular"}), @ORM\Index(name="IDX_7C98FE7B50BDD1F3", columns={"id_materia"}), @ORM\Index(name="IDX_7C76FE7B50BDD5F7", columns={"id_estatus_tutor"})})
 * @ORM\Entity
 */
class MovilidadCurricular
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
     * @ORM\Column(name="materia_cursar", type="string", length=500, nullable=true)
     */
    private $materiaCursar;

    /**
     * @var string
     *
     * @ORM\Column(name="nombre_contacto", type="string", length=500, nullable=true)
     */
    private $nombreContacto;

    /**
     * @var string
     *
     * @ORM\Column(name="puesto_contacto", type="string", length=500, nullable=true)
     */
    private $puestoContacto;

    /**
     * @var string
     *
     * @ORM\Column(name="institucion_interes", type="string", length=500, nullable=true)
     */
    private $institucionInteres;

    /**
     * @var string
     *
     * @ORM\Column(name="estancia", type="string", length=500, nullable=true)
     */
    private $estancia;

    /**
     * @var string
     *
     * @ORM\Column(name="trabajo_campo", type="string", length=500, nullable=true)
     */
    private $trabajoCampo;

    /**
     * @var string
     *
     * @ORM\Column(name="lugar", type="string", length=500, nullable=true)
     */
    private $lugar;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="fecha_inicio", type="datetime", nullable=true)
     */
    private $fechaInicio;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="fecha_fin", type="datetime", nullable=true)
     */
    private $fechaFin;

    /**
     * @var string
     *
     * @ORM\Column(name="comentario", type="string", length=500, nullable=true)
     */
    private $comentario;

    /**
     * @var string
     *
     * @ORM\Column(name="comentario_tutor", type="string", length=500, nullable=true)
     */
    private $comentarioTutor;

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
     * @var \AppBundle\Entity\Estudiantes
     * @MaxDepth(3)
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\Estudiantes")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_estudiante", referencedColumnName="id")
     * })
     */
    private $idEstudiante;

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
     * @var \AppBundle\Entity\Convenios
     *
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\Convenios")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_convenio", referencedColumnName="id")
     * })
     */
    private $idConvenio;

    /**
     * @var \AppBundle\Entity\CatTipoMovilidad
     *
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\CatTipoMovilidad")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_tipo_movilidad", referencedColumnName="id")
     * })
     */
    private $idTipoMovilidad;

    /**
     * @var \AppBundle\Entity\EstudianteMateriaImpartida
     * @MaxDepth(2)
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\EstudianteMateriaImpartida")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_estudiante_materia_impartida", referencedColumnName="id")
     * })
     */
    private $idEstudianteMateriaImpartida;

    /**
     * @var \AppBundle\Entity\DocumentosMovilidadCurricular
     *
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\DocumentosMovilidadCurricular")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_documento_movilidad_curricular", referencedColumnName="id")
     * })
     */
    private $idDocumentoMovilidadCurricular;

    /**
     * @var \AppBundle\Entity\Materias
     *
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\Materias")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_materia", referencedColumnName="id")
     * })
     */
    private $idMateria;

    /**
     * @var \AppBundle\Entity\CatEstatusCatalogos
     *
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\CatEstatusCatalogos")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_estatus_tutor", referencedColumnName="id")
     * })
     */
    private $idEstatusTutor;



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
     * Set materiaCursar
     *
     * @param string $materiaCursar
     *
     * @return MovilidadCurricular
     */
    public function setMateriaCursar($materiaCursar)
    {
        $this->materiaCursar = $materiaCursar;
    
        return $this;
    }

    /**
     * Get materiaCursar
     *
     * @return string
     */
    public function getMateriaCursar()
    {
        return $this->materiaCursar;
    }

    /**
     * Set nombreContacto
     *
     * @param string $nombreContacto
     *
     * @return MovilidadCurricular
     */
    public function setNombreContacto($nombreContacto)
    {
        $this->nombreContacto = $nombreContacto;
    
        return $this;
    }

    /**
     * Get nombreContacto
     *
     * @return string
     */
    public function getNombreContacto()
    {
        return $this->nombreContacto;
    }

    /**
     * Set puestoContacto
     *
     * @param string $puestoContacto
     *
     * @return MovilidadCurricular
     */
    public function setPuestoContacto($puestoContacto)
    {
        $this->puestoContacto = $puestoContacto;

        return $this;
    }

    /**
     * Get puestoContacto
     *
     * @return string
     */
    public function getPuestoContacto()
    {
        return $this->puestoContacto;
    }

    /**
     * Set institucionInteres
     *
     * @param string $institucionInteres
     *
     * @return MovilidadCurricular
     */
    public function setInstitucionInteres($institucionInteres)
    {
        $this->institucionInteres = $institucionInteres;

        return $this;
    }

    /**
     * Get institucionInteres
     *
     * @return string
     */
    public function getInstitucionInteres()
    {
        return $this->institucionInteres;
    }

    /**
     * Set estancia
     *
     * @param string $estancia
     *
     * @return MovilidadCurricular
     */
    public function setEstancia($estancia)
    {
        $this->estancia = $estancia;

        return $this;
    }

    /**
     * Get estancia
     *
     * @return string
     */
    public function getEstancia()
    {
        return $this->estancia;
    }

    /**
     * Set trabajoCampo
     *
     * @param string $trabajoCampo
     *
     * @return MovilidadCurricular
     */
    public function setTrabajoCampo($trabajoCampo)
    {
        $this->trabajoCampo = $trabajoCampo;
    }

    /**
     * Get trabajoCampo
     *
     * @return string
     */
    public function getTrabajoCampo()
    {
        return $this->trabajoCampo;
    }

    /**
     * Set lugar
     *
     * @param string $lugar
     *
     * @return MovilidadCurricular
     */
    public function setLugar($lugar)
    {
        $this->lugar = $lugar;
    }

    /**
     * Get lugar
     *
     * @return string
     */
    public function getLugar()
    {
        return $this->lugar;
    }

    /**
     * Set fechaInicio
     *
     * @param \DateTime $fechaInicio
     *
     * @return MovilidadCurricular
     */
    public function setFechaInicio($fechaInicio)
    {
        $this->fechaInicio = $fechaInicio;

        return $this;
    }

    /**
     * Get fechaInicio
     *
     * @return \DateTime
     */
    public function getFechaInicio()
    {
        return $this->fechaInicio;
    }

    /**
     * Set fechaFin
     *
     * @param \DateTime $fechaFin
     *
     * @return MovilidadCurricular
     */
    public function setFechaFin($fechaFin)
    {
        $this->fechaFin = $fechaFin;

        return $this;
    }

    /**
     * Get fechaFin
     *
     * @return \DateTime
     */
    public function getFechaFin()
    {
        return $this->fechaFin;
    }

    /**
     * Set idEstatus
     *
     * @param \AppBundle\Entity\CatEstatusCatalogos $idEstatus
     *
     * @return MovilidadCurricular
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
     * Set idEstatusTutor
     *
     * @param \AppBundle\Entity\CatEstatusCatalogos $idEstatusTutor
     *
     * @return MovilidadCurricular
     */
    public function setIdEstatusTutor(\AppBundle\Entity\CatEstatusCatalogos $idEstatusTutor = null)
    {
        $this->idEstatusTutor = $idEstatusTutor;

        return $this;
    }

    /**
     * Get idEstatusTutor
     *
     * @return \AppBundle\Entity\CatEstatusCatalogos
     */
    public function getIdEstatusTutor()
    {
        return $this->idEstatusTutor;
    }

    /**
     * Set idMateria
     *
     * @param \AppBundle\Entity\Materias $idMateria
     *
     * @return MovilidadCurricular
     */
    public function setIdMateria(\AppBundle\Entity\Materias $idMateria = null)
    {
        $this->idMateria = $idMateria;

        return $this;
    }

    /**
     * Get idMateria
     *
     * @return \AppBundle\Entity\Materias
     */
    public function getIdMateria()
    {
        return $this->idMateria;
    }

    /**
     * Set idEstudiante
     *
     * @param \AppBundle\Entity\Estudiantes $idEstudiante
     *
     * @return MovilidadCurricular
     */
    public function setIdEstudiante(\AppBundle\Entity\Estudiantes $idEstudiante = null)
    {
        $this->idEstudiante = $idEstudiante;
    
        return $this;
    }

    /**
     * Get idEstudiante
     *
     * @return \AppBundle\Entity\Estudiantes
     */
    public function getIdEstudiante()
    {
        return $this->idEstudiante;
    }

    /**
     * Set idPais
     *
     * @param \AppBundle\Entity\CatPaises $idPais
     *
     * @return MovilidadCurricular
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
     * Set idConvenio
     *
     * @param \AppBundle\Entity\Convenios $idConvenio
     *
     * @return MovilidadCurricular
     */
    public function setIdConvenio(\AppBundle\Entity\Convenios $idConvenio = null)
    {
        $this->idConvenio = $idConvenio;
    
        return $this;
    }

    /**
     * Get idConvenio
     *
     * @return \AppBundle\Entity\Convenios
     */
    public function getIdConvenio()
    {
        return $this->idConvenio;
    }

    /**
     * Set idTipoMovilidad
     *
     * @param \AppBundle\Entity\CatTipoMovilidad $idTipoMovilidad
     *
     * @return MovilidadCurricular
     */
    public function setIdTipoMovilidad($idTipoMovilidad)
    {
        $this->idTipoMovilidad = $idTipoMovilidad;
    }

    /**
     * Get idTipoMovilidad
     *
     * @return \AppBundle\Entity\CatTipoMovilidad
     */
    public function getIdTipoMovilidad()
    {
        return $this->idTipoMovilidad;
    }


    /**
     * Set idEstudianteMateriaImpartida
     *
     * @param \AppBundle\Entity\EstudianteMateriaImpartida $idEstudianteMateriaImpartida
     *
     * @return MovilidadCurricular
     */
    public function setIdEstudianteMateriaImpartida($idEstudianteMateriaImpartida)
    {
        $this->idEstudianteMateriaImpartida = $idEstudianteMateriaImpartida;
    }

    /**
     * Get idEstudianteMateriaImpartida
     *
     * @return \AppBundle\Entity\EstudianteMateriaImpartida
     */
    public function getIdEstudianteMateriaImpartida()
    {
        return $this->idEstudianteMateriaImpartida;
    }


    /**
     * Set idDocumentoMovilidadCurricular
     *
     * @param \AppBundle\Entity\EstudianteMateriaImpartida $idDocumentoMovilidadCurricular
     *
     * @return MovilidadCurricular
     */
    public function setIdDocumentoMovilidadCurricular($idDocumentoMovilidadCurricular)
    {
        $this->idDocumentoMovilidadCurricular = $idDocumentoMovilidadCurricular;
    }

    /**
     * Get idDocumentoMovilidadCurricular
     *
     * @return \AppBundle\Entity\EstudianteMateriaImpartida
     */
    public function getIdDocumentoMovilidadCurricular()
    {
        return $this->idDocumentoMovilidadCurricular;
    }

    /**
     * Set comentario
     *
     * @param string $comentario
     *
     * @return MovilidadCurricular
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
     * Set comentarioTutor
     *
     * @param string $comentarioTutor
     *
     * @return MovilidadCurricular
     */
    public function setComentarioTutor($comentarioTutor)
    {
        $this->comentarioTutor = $comentarioTutor;

        return $this;
    }

    /**
     * Get comentarioTutor
     *
     * @return string
     */
    public function getComentarioTutor()
    {
        return $this->comentarioTutor;
    }


}
