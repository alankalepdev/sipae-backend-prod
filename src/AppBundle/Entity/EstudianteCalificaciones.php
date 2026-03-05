<?php

namespace AppBundle\Entity;

use Doctrine\ORM\Mapping as ORM;
use JMS\Serializer\Annotation\MaxDepth;

/**
 * EstudianteCalificaciones
 *
 * @ORM\Table(name="estudiante_calificaciones", indexes={@ORM\Index(name="IDX_1F32973C9EB5BF7A", columns={"id_estudiante"}), @ORM\Index(name="IDX_1F32973CC85EC40F", columns={"id_tipo_calificacion"}), @ORM\Index(name="IDX_1F32973CB36DFBF4", columns={"id_materia"})})
 * @ORM\Entity
 */
class EstudianteCalificaciones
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
     * @var boolean
     *
     * @ORM\Column(name="cumplio_asistencia", type="boolean", nullable=false)
     */
    private $cumplioAsistencia;

    /**
     * @var integer
     *
     * @ORM\Column(name="calificacion", type="integer", nullable=false)
     */
    private $calificacion;

    /**
     * @var string
     *
     * @ORM\Column(name="comentarios", type="string", length=500, nullable=false)
     */
    private $comentarios;

    /**
     * @var integer
     *
     * @ORM\Column(name="id_usuario", type="integer", nullable=false)
     */
    private $idUsuario;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="fecha_captura", type="datetime", nullable=false)
     */
    private $fechaCaptura;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="ultima_actualizacion", type="datetime", nullable=false)
     */
    private $ultimaActualizacion;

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
     * @var \AppBundle\Entity\CatTipoCalificacion
     *
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\CatTipoCalificacion")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_tipo_calificacion", referencedColumnName="id")
     * })
     */
    private $idTipoCalificacion;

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
     * Get id
     *
     * @return integer
     */
    public function getId()
    {
        return $this->id;
    }

    /**
     * Set cumplioAsistencia
     *
     * @param boolean $cumplioAsistencia
     *
     * @return EstudianteCalificaciones
     */
    public function setCumplioAsistencia($cumplioAsistencia)
    {
        $this->cumplioAsistencia = $cumplioAsistencia;
    
        return $this;
    }

    /**
     * Get cumplioAsistencia
     *
     * @return boolean
     */
    public function getCumplioAsistencia()
    {
        return $this->cumplioAsistencia;
    }

    /**
     * Set calificacion
     *
     * @param integer $calificacion
     *
     * @return EstudianteCalificaciones
     */
    public function setCalificacion($calificacion)
    {
        $this->calificacion = $calificacion;
    
        return $this;
    }

    /**
     * Get calificacion
     *
     * @return integer
     */
    public function getCalificacion()
    {
        return $this->calificacion;
    }

    /**
     * Set comentarios
     *
     * @param string $comentarios
     *
     * @return EstudianteCalificaciones
     */
    public function setComentarios($comentarios)
    {
        $this->comentarios = $comentarios;
    
        return $this;
    }

    /**
     * Get comentarios
     *
     * @return string
     */
    public function getComentarios()
    {
        return $this->comentarios;
    }

    /**
     * Set idUsuario
     *
     * @param integer $idUsuario
     *
     * @return EstudianteCalificaciones
     */
    public function setIdUsuario($idUsuario)
    {
        $this->idUsuario = $idUsuario;
    
        return $this;
    }

    /**
     * Get idUsuario
     *
     * @return integer
     */
    public function getIdUsuario()
    {
        return $this->idUsuario;
    }

    /**
     * Set fechaCaptura
     *
     * @param \DateTime $fechaCaptura
     *
     * @return EstudianteCalificaciones
     */
    public function setFechaCaptura($fechaCaptura)
    {
        $this->fechaCaptura = $fechaCaptura;
    
        return $this;
    }

    /**
     * Get fechaCaptura
     *
     * @return \DateTime
     */
    public function getFechaCaptura()
    {
        return $this->fechaCaptura;
    }

    /**
     * Set ultimaActualizacion
     *
     * @param \DateTime $ultimaActualizacion
     *
     * @return EstudianteCalificaciones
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
     * Set idEstudiante
     *
     * @param \AppBundle\Entity\Estudiantes $idEstudiante
     *
     * @return EstudianteCalificaciones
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
     * Set idTipoCalificacion
     *
     * @param \AppBundle\Entity\CatTipoCalificacion $idTipoCalificacion
     *
     * @return EstudianteCalificaciones
     */
    public function setIdTipoCalificacion(\AppBundle\Entity\CatTipoCalificacion $idTipoCalificacion = null)
    {
        $this->idTipoCalificacion = $idTipoCalificacion;
    
        return $this;
    }

    /**
     * Get idTipoCalificacion
     *
     * @return \AppBundle\Entity\CatTipoCalificacion
     */
    public function getIdTipoCalificacion()
    {
        return $this->idTipoCalificacion;
    }

    /**
     * Set idMateria
     *
     * @param \AppBundle\Entity\Materias $idMateria
     *
     * @return EstudianteCalificaciones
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
}
