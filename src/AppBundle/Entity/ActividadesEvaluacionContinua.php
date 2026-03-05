<?php

namespace AppBundle\Entity;

use Doctrine\ORM\Mapping as ORM;
use JMS\Serializer\Annotation\MaxDepth;

/**
 * ActividadesEvaluacionContinua
 *
 * @ORM\Table(name="actividades_evaluacion_continua")
 * @ORM\Entity
 */
class ActividadesEvaluacionContinua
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
     * @ORM\Column(name="actividad", type="string", length=50, nullable=false)
     */
    private $actividad;

    /**
     * @var string
     *
     * @ORM\Column(name="fecha", type="string", length=500, nullable=false)
     */
    private $fecha;

    /**
     * @var string
     *
     * @ORM\Column(name="otro", type="string", length=50, nullable=true)
     */
    private $otro;

    /**
     * @MaxDepth(3)
     * @ORM\OneToMany(targetEntity="AppBundle\Entity\ActividadContinuaProfesor", mappedBy="idActividadEvaluacionContinua")
     */
    private $profesores;

    /**
     * @MaxDepth(3)
     * @ORM\OneToMany(targetEntity="AppBundle\Entity\ActividadContinuaEstudiante", mappedBy="idActividadEvaluacionContinua")
     */
    private $estudiantes;

    public function __construct() {
        $this->profesores = new \Doctrine\Common\Collections\ArrayCollection();
        $this->estudiantes = new \Doctrine\Common\Collections\ArrayCollection();
    }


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
     * Set actividad
     *
     * @param string $actividad
     *
     * @return ActividadesEvaluacionContinua
     */
    public function setActividad($actividad)
    {
        $this->actividad = $actividad;
    
        return $this;
    }

    /**
     * Get actividad
     *
     * @return string
     */
    public function getActividad()
    {
        return $this->actividad;
    }

    /**
     * Set fecha
     *
     * @param string $fecha
     *
     * @return ActividadesEvaluacionContinua
     */
    public function setFecha($fecha)
    {
        $this->fecha = $fecha;
    
        return $this;
    }

    /**
     * Get fecha
     *
     * @return string
     */
    public function getFecha()
    {
        return $this->fecha;
    }

    /**
     * Set otro
     *
     * @param string $otro
     *
     * @return ActividadesEvaluacionContinua
     */
    public function setOtro($otro)
    {
        $this->otro = $otro;
    
        return $this;
    }

    /**
     * Get otro
     *
     * @return string
     */
    public function getOtro()
    {
        return $this->otro;
    }
}
