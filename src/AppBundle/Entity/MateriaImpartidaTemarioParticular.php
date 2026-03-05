<?php

namespace AppBundle\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * MateriaImpartidaTemarioParticular
 *
 * @ORM\Table(name="materia_impartida_temario_particular", indexes={@ORM\Index(name="IDX_5BED7D14D9B9C7E", columns={"id_materia_impartida"}), @ORM\Index(name="IDX_9BED7F91FB1D0173", columns={"id_temario_particular"}), @ORM\Index(name="IDX_9BED7F91FC1D1196", columns={"id_profesor"})})
 * @ORM\Entity
 */
class MateriaImpartidaTemarioParticular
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
     * @var \AppBundle\Entity\MateriaImpartida
     *
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\MateriaImpartida")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_materia_impartida", referencedColumnName="id")
     * })
     */
    private $idMateriaImpartida;

    /**
     * @var \AppBundle\Entity\TemarioParticular
     *
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\TemarioParticular")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_temario_particular", referencedColumnName="id")
     * })
     */
    private $idTemarioParticular;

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
     * Set idMateriaImpartida
     *
     * @param \AppBundle\Entity\MateriaImpartida $idCartaNoAdeudo
     *
     * @return MateriaImpartidaTemarioParticular
     */
    public function setIdMateriaImpartida(\AppBundle\Entity\MateriaImpartida $idMateriaImpartida = null)
    {
        $this->idMateriaImpartida = $idMateriaImpartida;

        return $this;
    }

    /**
     * Get idMateriaImpartida
     *
     * @return \AppBundle\Entity\MateriaImpartida
     */
    public function getIdMateriaImpartida()
    {
        return $this->idMateriaImpartida;
    }

    /**
     * Set idTemarioParticular
     *
     * @param \AppBundle\Entity\TemarioParticular $idTemarioParticular
     *
     * @return MateriaImpartidaTemarioParticular
     */
    public function setIdTemarioParticular(\AppBundle\Entity\TemarioParticular $idTemarioParticular = null)
    {
        $this->idTemarioParticular = $idTemarioParticular;

        return $this;
    }

    /**
     * Get idTemarioParticular
     *
     * @return \AppBundle\Entity\TemarioParticular
     */
    public function getIdTemarioParticular()
    {
        return $this->idTemarioParticular;
    }

    /**
     * Set idProfesor
     *
     * @param \AppBundle\Entity\Profesores $idProfesor
     *
     * @return MateriaImpartidaTemarioParticular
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
