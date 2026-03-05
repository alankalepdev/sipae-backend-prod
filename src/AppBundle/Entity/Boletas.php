<?php

namespace AppBundle\Entity;

use Doctrine\ORM\Mapping as ORM;
use JMS\Serializer\Annotation\MaxDepth;

/**
 * Boletas
 *
 * @ORM\Table(name="boletas", indexes={@ORM\Index(name="IDX_D653DB1857BB4567", columns={"id_periodo_escolar"}), @ORM\Index(name="IDX_D653DB1857BB4568", columns={"id_estudiante"}), @ORM\Index(name="IDX_D653DB1857BB4569", columns={"id_estudiante_movilidad"})})
 * @ORM\Entity
 */
class Boletas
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
     * @ORM\Column(name="expedida", type="boolean", nullable=false)
     */
    private $expedida;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="fecha_expedicion", type="datetime", nullable=true)
     */
    private $fechaExpedicion;

    /**
     * @var \AppBundle\Entity\PeriodoEscolar
     *
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\PeriodoEscolar")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_periodo_escolar", referencedColumnName="id")
     * })
     */
    private $idPeriodoEscolar;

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
     * @var \AppBundle\Entity\EstudiantesMovilidadExterna
     * @MaxDepth(3)
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\EstudiantesMovilidadExterna")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_estudiante_movilidad", referencedColumnName="id")
     * })
     */
    private $idEstudianteMovilidad;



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
     * Set expedida
     *
     * @param boolean $expedida
     *
     * @return Boletas
     */
    public function setExpedida($expedida)
    {
        $this->expedida = $expedida;
    }

    /**
     * Get activo
     *
     * @return boolean
     */
    public function getExpedida()
    {
        return $this->expedida;
    }

    /**
     * Set idPeriodoEscolar
     *
     * @param \AppBundle\Entity\PeriodoEscolar $idPeriodoEscolar
     *
     * @return Boletas
     */
    public function setIdPeriodoEscolar($idPeriodoEscolar)
    {
        $this->idPeriodoEscolar = $idPeriodoEscolar;
    }

    /**
     * Get idPeriodoEscolar
     *
     * @return \AppBundle\Entity\PeriodoEscolar
     */
    public function getIdPeriodoEscolar()
    {
        return $this->idPeriodoEscolar;
    }

    /**
     * Set idEstudiante
     *
     * @param \AppBundle\Entity\Estudiantes $idEstudiante
     *
     * @return Boletas
     */
    public function setIdEstudiante($idEstudiante)
    {
        $this->idEstudiante = $idEstudiante;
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
     * Set idEstudianteMovilidad
     *
     * @param \AppBundle\Entity\EstudiantesMovilidadExterna $idEstudianteMovilidad
     *
     * @return Boletas
     */
    public function setIdEstudianteMovilidad($idEstudianteMovilidad)
    {
        $this->idEstudianteMovilidad = $idEstudianteMovilidad;
    }


    /**
     * Get idEstudianteMovilidad
     *
     * @return \AppBundle\Entity\EstudiantesMovilidadExterna
     */
    public function getIdEstudianteMovilidad()
    {
        return $this->idEstudianteMovilidad;
    }

    /**
     * Set fechaExpedicion
     *
     * @param \DateTime $fechaExpedicion
     *
     * @return Boletas
     */
    public function setFechaExpedicion($fechaExpedicion)
    {
        $this->fechaExpedicion = $fechaExpedicion;

        return $this;
    }

    /**
     * Get fechaExpedicion
     *
     * @return \DateTime
     */
    public function getFechaExpedicion()
    {
        return $this->fechaExpedicion;
    }

}
