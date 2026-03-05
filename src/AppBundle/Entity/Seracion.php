<?php

namespace AppBundle\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * Seracion
 *
 * @ORM\Table(name="seracion", indexes={@ORM\Index(name="IDX_5A314B1AE6EED3A3", columns={"id_materia_padre"}), @ORM\Index(name="IDX_5A314B1AE4DEBD93", columns={"id_materia_hijo"})})
 * @ORM\Entity
 */
class Seracion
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
     * @var \AppBundle\Entity\Materias
     *
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\Materias")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_materia_padre", referencedColumnName="id")
     * })
     */
    private $idMateriaPadre;

    /**
     * @var \AppBundle\Entity\Materias
     *
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\Materias")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_materia_hijo", referencedColumnName="id")
     * })
     */
    private $idMateriaHijo;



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
     * Set idMateriaPadre
     *
     * @param \AppBundle\Entity\Materias $idMateriaPadre
     *
     * @return Seracion
     */
    public function setIdMateriaPadre(\AppBundle\Entity\Materias $idMateriaPadre = null)
    {
        $this->idMateriaPadre = $idMateriaPadre;
    
        return $this;
    }

    /**
     * Get idMateriaPadre
     *
     * @return \AppBundle\Entity\Materias
     */
    public function getIdMateriaPadre()
    {
        return $this->idMateriaPadre;
    }

    /**
     * Set idMateriaHijo
     *
     * @param \AppBundle\Entity\Materias $idMateriaHijo
     *
     * @return Seracion
     */
    public function setIdMateriaHijo(\AppBundle\Entity\Materias $idMateriaHijo = null)
    {
        $this->idMateriaHijo = $idMateriaHijo;
    
        return $this;
    }

    /**
     * Get idMateriaHijo
     *
     * @return \AppBundle\Entity\Materias
     */
    public function getIdMateriaHijo()
    {
        return $this->idMateriaHijo;
    }
}
