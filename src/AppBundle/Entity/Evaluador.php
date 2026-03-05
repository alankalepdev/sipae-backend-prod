<?php

namespace AppBundle\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * Evaluador
 *
 * @ORM\Table(name="evaluador", indexes={@ORM\Index(name="IDX_692D3B7F7ABBFCAE", columns={"id_comite_evaluador"}), @ORM\Index(name="IDX_692D3B7FBAFEA4C", columns={"id_profesor"})})
 * @ORM\Entity
 */
class Evaluador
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
     * @var \AppBundle\Entity\ComiteEvaluador
     *
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\ComiteEvaluador")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_comite_evaluador", referencedColumnName="id")
     * })
     */
    private $idComiteEvaluador;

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
     * Get id
     *
     * @return integer
     */
    public function getId()
    {
        return $this->id;
    }

    /**
     * Set idComiteEvaluador
     *
     * @param \AppBundle\Entity\ComiteEvaluador $idComiteEvaluador
     *
     * @return Evaluador
     */
    public function setIdComiteEvaluador(\AppBundle\Entity\ComiteEvaluador $idComiteEvaluador = null)
    {
        $this->idComiteEvaluador = $idComiteEvaluador;
    
        return $this;
    }

    /**
     * Get idComiteEvaluador
     *
     * @return \AppBundle\Entity\ComiteEvaluador
     */
    public function getIdComiteEvaluador()
    {
        return $this->idComiteEvaluador;
    }

    /**
     * Set idProfesor
     *
     * @param \AppBundle\Entity\Profesores $idProfesor
     *
     * @return Evaluador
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
}
