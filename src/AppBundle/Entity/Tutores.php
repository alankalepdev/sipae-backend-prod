<?php

namespace AppBundle\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * Tutores
 *
 * @ORM\Table(name="tutores", indexes={@ORM\Index(name="IDX_37401534BAFEA4C", columns={"id_profesor"}), @ORM\Index(name="IDX_374015348C4D1B0", columns={"id_LGAC"}), @ORM\Index(name="IDX_374015344E3A8A5D", columns={"id_tipo_tesis"}), @ORM\Index(name="IDX_374015349EB5BF7A", columns={"id_estudiante"}), @ORM\Index(name="IDX_37401534FB0D0145", columns={"id_tipo"})})
 * @ORM\Entity
 */
class Tutores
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
     * @ORM\Column(name="nombre_trabajo", type="string", length=500, nullable=false)
     */
    private $nombreTrabajo;

    /**
     * @var string
     *
     * @ORM\Column(name="calificacion", type="string", length=50, nullable=true)
     */
    private $calificacion;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="fecha_asignacion", type="datetime", nullable=true)
     */
    private $fechaAsignacion;

    /**
     * @var \AppBundle\Entity\Lgac
     *
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\Lgac")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_LGAC", referencedColumnName="id")
     * })
     */
    private $idLgac;

    /**
     * @var \AppBundle\Entity\CatTipoTesis
     *
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\CatTipoTesis")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_tipo_tesis", referencedColumnName="id")
     * })
     */
    private $idTipoTesis;

    /**
     * @var \AppBundle\Entity\CatTipoAsignacionTutor
     *
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\CatTipoAsignacionTutor")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_tipo", referencedColumnName="id")
     * })
     */
    private $idTipo;

    /**
     * @var \AppBundle\Entity\Profesores
     *
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\Profesores")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_profesor", referencedColumnName="id")
     * })
     */
    private $idProfesor;

    /**
     * @ORM\OneToOne(targetEntity="AppBundle\Entity\Estudiantes")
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
     * Set nombreTrabajo
     *
     * @param string $nombreTrabajo
     *
     * @return Tutores
     */
    public function setNombreTrabajo($nombreTrabajo)
    {
        $this->nombreTrabajo = $nombreTrabajo;
    
        return $this;
    }

    /**
     * Get nombreTrabajo
     *
     * @return string
     */
    public function getNombreTrabajo()
    {
        return $this->nombreTrabajo;
    }

    /**
     * Set calificacion
     *
     * @param string $calificacion
     *
     * @return Tutores
     */
    public function setCalificacion($calificacion)
    {
        $this->calificacion = $calificacion;
    
        return $this;
    }

    /**
     * Get calificacion
     *
     * @return string
     */
    public function getCalificacion()
    {
        return $this->calificacion;
    }

    /**
     * Set fechaAsignacion
     *
     * @param \DateTime $fechaAsignacion
     *
     * @return Tutores
     */
    public function setFechaAsignacion($fechaAsignacion)
    {
        $this->fechaAsignacion = $fechaAsignacion;
    
        return $this;
    }

    /**
     * Get fechaAsignacion
     *
     * @return \DateTime
     */
    public function getFechaAsignacion()
    {
        return $this->fechaAsignacion;
    }

    /**
     * Set idLgac
     *
     * @param \AppBundle\Entity\Lgac $idLgac
     *
     * @return Tutores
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
     * Set idTipoTesis
     *
     * @param \AppBundle\Entity\CatTipoTesis $idTipoTesis
     *
     * @return Tutores
     */
    public function setIdTipoTesis(\AppBundle\Entity\CatTipoTesis $idTipoTesis = null)
    {
        $this->idTipoTesis = $idTipoTesis;
    
        return $this;
    }

    /**
     * Get idTipoTesis
     *
     * @return \AppBundle\Entity\CatTipoTesis
     */
    public function getIdTipoTesis()
    {
        return $this->idTipoTesis;
    }

    /**
     * Set idTipo
     *
     * @param \AppBundle\Entity\CatTipoAsignacionTutor $idTipo
     *
     * @return Tutores
     */
    public function setIdTipo(\AppBundle\Entity\CatTipoAsignacionTutor $idTipo = null)
    {
        $this->idTipo = $idTipo;
    
        return $this;
    }

    /**
     * Get idTipo
     *
     * @return \AppBundle\Entity\CatTipoAsignacionTutor
     */
    public function getIdTipo()
    {
        return $this->idTipo;
    }

    /**
     * Set idProfesor
     *
     * @param \AppBundle\Entity\Profesores $idProfesor
     *
     * @return Tutores
     */
    public function setIdProfesor(\AppBundle\Entity\Profesores $idProfesor = null)
    {
        $this->idProfesor = $idProfesor;
    
        return $this;
    }

    /**
     * Get idProfesor
     *
     * @return \AppBundle\Entity\Profesores
     */
    public function getIdProfesor()
    {
        return $this->idProfesor;
    }

    /**
     * @return mixed
     */
    public function getIdTutor()
    {
        return $this->idTutor;
    }

    /**
     * @param mixed $idTutor
     */
    public function setIdTutor($idTutor)
    {
        $this->idTutor = $idTutor;
    }

}
