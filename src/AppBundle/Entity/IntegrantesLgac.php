<?php

namespace AppBundle\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * IntegrantesLgac
 *
 * @ORM\Table(name="integrantes_LGAC", indexes={@ORM\Index(name="IDX_731252B78C4D1B0", columns={"id_LGAC"}), @ORM\Index(name="IDX_731252B7BAFEA4C", columns={"id_profesor"})})
 * @ORM\Entity
 */
class IntegrantesLgac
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
     * @var \AppBundle\Entity\Lgac
     *
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\Lgac", inversedBy="profesor", fetch="EXTRA_LAZY")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_LGAC", referencedColumnName="id")
     * })
     */
    private $idLgac;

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
     * Set idLgac
     *
     * @param \AppBundle\Entity\Lgac $idLgac
     *
     * @return IntegrantesLgac
     */
    public function setIdLgac(\AppBundle\Entity\Lgac $idLgac = null)
    {
        $this->idLgac = $idLgac;
    
        return $this;
    }

    /**
     * Get idLgac
     *
     * @return \AppBundle\Entity\Lgac
     */
    public function getIdLgac()
    {
        return $this->idLgac;
    }

    /**
     * Set idProfesor
     *
     * @param \AppBundle\Entity\Profesores $idProfesor
     *
     * @return IntegrantesLgac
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
