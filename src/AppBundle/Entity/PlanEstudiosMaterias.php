<?php

namespace AppBundle\Entity;

use Doctrine\ORM\Mapping as ORM;
use JMS\Serializer\Annotation\MaxDepth;

/**
 * PlanEstudiosMaterias
 *
 * @ORM\Table(name="plan_estudios_materias", indexes={@ORM\Index(name="IDX_CF7BADB4B36DFBF4", columns={"id_materia"}), @ORM\Index(name="IDX_CF7BADB4E94EBA62", columns={"id_plan_estudios"})})
 * @ORM\Entity
 */
class PlanEstudiosMaterias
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
     * @ORM\Column(name="numero_periodo", type="integer", nullable=false)
     */
    private $numeroPeriodo;

    /**
     * @var \AppBundle\Entity\Materias
     * @MaxDepth(3)
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\Materias", fetch="EXTRA_LAZY")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_materia", referencedColumnName="id")
     * })
     */
    private $idMateria;

    /**
     * @var \AppBundle\Entity\PlanEstudios
     * @MaxDepth(3)
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\PlanEstudios", inversedBy="materias", fetch="EXTRA_LAZY")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_plan_estudios", referencedColumnName="id")
     * })
     */
    private $idPlanEstudios;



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
     * Set numeroPeriodo
     *
     * @param integer $numeroPeriodo
     *
     * @return PlanEstudiosMaterias
     */
    public function setNumeroPeriodo($numeroPeriodo)
    {
        $this->numeroPeriodo = $numeroPeriodo;
    
        return $this;
    }

    /**
     * Get numeroPeriodo
     *
     * @return integer
     */
    public function getNumeroPeriodo()
    {
        return $this->numeroPeriodo;
    }

    /**
     * Set idMateria
     *
     * @param \AppBundle\Entity\Materias $idMateria
     *
     * @return PlanEstudiosMaterias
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
     * Set idPlanEstudios
     *
     * @param \AppBundle\Entity\PlanEstudios $idPlanEstudios
     *
     * @return PlanEstudiosMaterias
     */
    public function setIdPlanEstudios(\AppBundle\Entity\PlanEstudios $idPlanEstudios = null)
    {
        $this->idPlanEstudios = $idPlanEstudios;
    
        return $this;
    }

    /**
     * Get idPlanEstudios
     *
     * @return \AppBundle\Entity\PlanEstudios
     */
    public function getIdPlanEstudios()
    {
        return $this->idPlanEstudios;
    }
}
