<?php

namespace AppBundle\Entity;

use Doctrine\ORM\Mapping as ORM;
use JMS\Serializer\Annotation\MaxDepth;

/**
 * EstudiantesListaAsistencia
 *
 * @ORM\Table(name="estudiantes_lista_asistencia", indexes={@ORM\Index(name="IDX_7F46C2F49EB5BF7A", columns={"id_estudiante"}), @ORM\Index(name="IDX_7F46C2F42A40B9B5", columns={"id_lista_asistencia"})})
 * @ORM\Entity
 */
class EstudiantesListaAsistencia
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
     * @ORM\Column(name="asitio", type="boolean", nullable=false)
     */
    private $asitio;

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
     * @var \AppBundle\Entity\ListasAsistenciaInduccion
     *
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\ListasAsistenciaInduccion")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_lista_asistencia", referencedColumnName="id")
     * })
     */
    private $idListaAsistencia;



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
     * Set asitio
     *
     * @param boolean $asitio
     *
     * @return EstudiantesListaAsistencia
     */
    public function setAsitio($asitio)
    {
        $this->asitio = $asitio;
    
        return $this;
    }

    /**
     * Get asitio
     *
     * @return boolean
     */
    public function getAsitio()
    {
        return $this->asitio;
    }

    /**
     * Set idEstudiante
     *
     * @param \AppBundle\Entity\Estudiantes $idEstudiante
     *
     * @return EstudiantesListaAsistencia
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
     * Set idListaAsistencia
     *
     * @param \AppBundle\Entity\ListasAsistenciaInduccion $idListaAsistencia
     *
     * @return EstudiantesListaAsistencia
     */
    public function setIdListaAsistencia(\AppBundle\Entity\ListasAsistenciaInduccion $idListaAsistencia = null)
    {
        $this->idListaAsistencia = $idListaAsistencia;
    
        return $this;
    }

    /**
     * Get idListaAsistencia
     *
     * @return \AppBundle\Entity\ListasAsistenciaInduccion
     */
    public function getIdListaAsistencia()
    {
        return $this->idListaAsistencia;
    }
}
