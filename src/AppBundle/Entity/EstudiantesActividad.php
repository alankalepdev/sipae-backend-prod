<?php

namespace AppBundle\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * EstudiantesActividad
 *
 * @ORM\Table(name="estudiantes_actividad", indexes={@ORM\Index(name="IDX_A59D9FA19EB5BF7A", columns={"id_estudiante"}), @ORM\Index(name="IDX_A59D9FA1DC70121", columns={"id_actividad"})})
 * @ORM\Entity
 */
class EstudiantesActividad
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
     * @var \AppBundle\Entity\ActividadesEvaluacionContinua
     *
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\ActividadesEvaluacionContinua")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_actividad", referencedColumnName="id")
     * })
     */
    private $idActividad;

    /**
     * @var \AppBundle\Entity\Estudiantes
     *
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\Estudiantes")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_estudiante", referencedColumnName="id")
     * })
     */
    private $idEstudiante;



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
     * Set idActividad
     *
     * @param \AppBundle\Entity\ActividadesEvaluacionContinua $idActividad
     *
     * @return EstudiantesActividad
     */
    public function setIdActividad(\AppBundle\Entity\ActividadesEvaluacionContinua $idActividad = null)
    {
        $this->idActividad = $idActividad;
    
        return $this;
    }

    /**
     * Get idActividad
     *
     * @return \AppBundle\Entity\ActividadesEvaluacionContinua
     */
    public function getIdActividad()
    {
        return $this->idActividad;
    }

    /**
     * Set idEstudiante
     *
     * @param \AppBundle\Entity\Estudiantes $idEstudiante
     *
     * @return EstudiantesActividad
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
}
