<?php

namespace AppBundle\Entity;

use Doctrine\ORM\Mapping as ORM;
use JMS\Serializer\Annotation\MaxDepth;

/**
 * ActividadContinuaEstudiante
 *
 * @ORM\Table(name="actividad_continua_estudiante", indexes={@ORM\Index(name="IDX_BEE2F07A9EB5BR45", columns={"id_estudiante"}), @ORM\Index(name="IDX_BEE2F07ABAFEB94", columns={"id_actividad_evaluacion_continua"})})
 * @ORM\Entity
 */
class ActividadContinuaEstudiante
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
     * @var \AppBundle\Entity\Estudiantes
     * @MaxDepth(3)
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\Estudiantes")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_estudiante", referencedColumnName="id")
     * })
     */
    private $idEstudiante;

    /**
     * @var \AppBundle\Entity\ActividadesEvaluacionContinua
     * @MaxDepth(4)
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\ActividadesEvaluacionContinua" , inversedBy="estudiantes")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_actividad_evaluacion_continua", referencedColumnName="id")
     * })
     */
    private $idActividadEvaluacionContinua;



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
     * Set idEstudiante
     *
     * @param \AppBundle\Entity\Estudiantes $idEstudiante
     *
     * @return ActividadContinuaEstudiante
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
     * Set idActividadEvaluacionContinua
     *
     * @param \AppBundle\Entity\ActividadesEvaluacionContinua $idActividadEvaluacionContinua
     *
     * @return ActividadContinuaEstudiante
     */
    public function setIdActividadEvaluacionContinua(\AppBundle\Entity\ActividadesEvaluacionContinua $idActividadEvaluacionContinua = null)
    {
        $this->idActividadEvaluacionContinua = $idActividadEvaluacionContinua;
    
        return $this;
    }

    /**
     * Get idActividadEvaluacionContinua
     *
     * @return \AppBundle\Entity\ActividadesEvaluacionContinua
     */
    public function getIdActividadEvaluacionContinua()
    {
        return $this->idActividadEvaluacionContinua;
    }
}
