<?php
/**
 * Created by PhpStorm.
 * User: estelavelazquezhernandez
 * Date: 26/05/16
 * Time: 6:07 PM
 */
namespace AppBundle\Entity;

use Doctrine\ORM\Mapping as ORM;
use JMS\Serializer\Annotation\MaxDepth;

/**
 * ActividadContinuaProfesor
 *
 * @ORM\Table(name="actividad_continua_profesor", indexes={@ORM\Index(name="IDX_BEE2F07A9EB5BR99", columns={"id_profesor"}), @ORM\Index(name="IDX_BEE2F07ABAFEB98", columns={"id_actividad_evaluacion_continua"})})
 * @ORM\Entity
 */
class ActividadContinuaProfesor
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
     * @var \AppBundle\Entity\Profesores
     * @MaxDepth(3)
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\Profesores")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_profesor", referencedColumnName="id")
     * })
     */
    private $idProfesor;

    /**
     * @var \AppBundle\Entity\ActividadesEvaluacionContinua
     * @MaxDepth(4)
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\ActividadesEvaluacionContinua", inversedBy="profesores")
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
     * Set idProfesor
     *
     * @param \AppBundle\Entity\Profesores $idProfesor
     *
     * @return ActividadContinuaProfesor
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
