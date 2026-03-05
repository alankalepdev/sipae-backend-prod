<?php

namespace AppBundle\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * PlanEstudiosIdiomas
 *
 * @ORM\Table(name="plan_estudios_idiomas", indexes={@ORM\Index(name="IDX_B1074499E94EBA62", columns={"id_plan_estudios"}), @ORM\Index(name="IDX_B1074499169FD8E5", columns={"id_idioma_plan"})})
 * @ORM\Entity
 */
class PlanEstudiosIdiomas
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
     * @var \AppBundle\Entity\Idiomas
     *
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\Idiomas")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_idioma_plan", referencedColumnName="id")
     * })
     */
    private $idiomaPlan;

    /**
     * @var \AppBundle\Entity\PlanEstudios
     *
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\PlanEstudios")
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
     * Set idiomaPlan
     *
     * @param \AppBundle\Entity\Idiomas $idiomaPlan
     *
     * @return PlanEstudiosIdiomas
     */
    public function setIdiomaPlan(\AppBundle\Entity\Idiomas $idiomaPlan = null)
    {
        $this->idiomaPlan = $idiomaPlan;
    
        return $this;
    }

    /**
     * Get idiomaPlan
     *
     * @return \AppBundle\Entity\Idiomas
     */
    public function getIdiomaPlan()
    {
        return $this->idiomaPlan;
    }

    /**
     * Set idPlanEstudios
     *
     * @param \AppBundle\Entity\PlanEstudios $idPlanEstudios
     *
     * @return PlanEstudiosIdiomas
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
