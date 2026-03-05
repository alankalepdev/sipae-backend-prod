<?php

namespace AppBundle\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * IntegrantesNucleoAcademico
 *
 * @ORM\Table(name="integrantes_nucleo_academico", indexes={@ORM\Index(name="IDX_21E12FAF9B8337B8", columns={"id_nucleo_academico"}), @ORM\Index(name="IDX_21E12FAFBAFEA4C", columns={"id_profesor"})})
 * @ORM\Entity
 */
class IntegrantesNucleoAcademico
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
     * @var \AppBundle\Entity\NucleoAcademicoBasico
     *
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\NucleoAcademicoBasico", inversedBy="integrantes")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_nucleo_academico", referencedColumnName="id")
     * })
     */
    private $idNucleoAcademico;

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
     * Set idNucleoAcademico
     *
     * @param \AppBundle\Entity\NucleoAcademicoBasico $idNucleoAcademico
     *
     * @return IntegrantesNucleoAcademico
     */
    public function setIdNucleoAcademico(\AppBundle\Entity\NucleoAcademicoBasico $idNucleoAcademico = null)
    {
        $this->idNucleoAcademico = $idNucleoAcademico;
    
        return $this;
    }

    /**
     * Get idNucleoAcademico
     *
     * @return \AppBundle\Entity\NucleoAcademicoBasico
     */
    public function getIdNucleoAcademico()
    {
        return $this->idNucleoAcademico;
    }

    /**
     * Set idProfesor
     *
     * @param \AppBundle\Entity\Profesores $idProfesor
     *
     * @return IntegrantesNucleoAcademico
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
