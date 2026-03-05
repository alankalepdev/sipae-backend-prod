<?php

namespace AppBundle\Entity;

use Doctrine\ORM\Mapping as ORM;
use JMS\Serializer\Annotation\MaxDepth;

/**
 * EstudiantesCalificacionesIdioma
 *
 * @ORM\Table(name="estudiantes_calificaciones_idioma", indexes={@ORM\Index(name="IDX_79800AFC9EB5BF7A", columns={"id_estudiante"}), @ORM\Index(name="IDX_79800AFCF38414BC", columns={"id_grupo_idiomas"})})
 * @ORM\Entity
 */
class EstudiantesCalificacionesIdioma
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
     * @ORM\Column(name="calificacion", type="integer", nullable=true)
     */
    private $calificacion;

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
     * @var \AppBundle\Entity\GruposIdiomas
     *
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\GruposIdiomas")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_grupo_idiomas", referencedColumnName="id")
     * })
     */
    private $idGrupoiomas;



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
     * Set calificacion
     *
     * @param integer $calificacion
     *
     * @return EstudiantesCalificacionesIdioma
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
     * Set idEstudiante
     *
     * @param \AppBundle\Entity\Estudiantes $idEstudiante
     *
     * @return EstudiantesCalificacionesIdioma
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
     * Set idGrupoiomas
     *
     * @param \AppBundle\Entity\GruposIdiomas $idGrupoiomas
     *
     * @return EstudiantesCalificacionesIdioma
     */
    public function setIdGrupoiomas(\AppBundle\Entity\GruposIdiomas $idGrupoiomas = null)
    {
        $this->idGrupoiomas = $idGrupoiomas;
    
        return $this;
    }

    /**
     * Get idGrupoiomas
     *
     * @return \AppBundle\Entity\GruposIdiomas
     */
    public function getIdGrupoiomas()
    {
        return $this->idGrupoiomas;
    }
}
