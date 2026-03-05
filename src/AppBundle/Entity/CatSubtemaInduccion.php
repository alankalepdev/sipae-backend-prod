<?php

namespace AppBundle\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * CatSubtemaInduccion
 *
 * @ORM\Table(name="cat_subtema_induccion", indexes={@ORM\Index(name="IDX_1E9D9937B72787D0", columns={"id_tema_induccion"})})
 * @ORM\Entity
 */
class CatSubtemaInduccion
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
     * @ORM\Column(name="valor", type="string", length=50, nullable=false)
     */
    private $valor;

    /**
     * @var boolean
     *
     * @ORM\Column(name="activo", type="boolean", nullable=false)
     */
    private $activo;

    /**
     * @var \AppBundle\Entity\CatTemaInduccion
     *
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\CatTemaInduccion")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_tema_induccion", referencedColumnName="id")
     * })
     */
    private $idTemaInduccion;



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
     * Set valor
     *
     * @param string $valor
     *
     * @return CatSubtemaInduccion
     */
    public function setValor($valor)
    {
        $this->valor = $valor;
    
        return $this;
    }

    /**
     * Get valor
     *
     * @return string
     */
    public function getValor()
    {
        return $this->valor;
    }

    /**
     * Set activo
     *
     * @param boolean $activo
     *
     * @return CatSubtemaInduccion
     */
    public function setActivo($activo)
    {
        $this->activo = $activo;
    
        return $this;
    }

    /**
     * Get activo
     *
     * @return boolean
     */
    public function getActivo()
    {
        return $this->activo;
    }

    /**
     * Set idTemaInduccion
     *
     * @param \AppBundle\Entity\CatTemaInduccion $idTemaInduccion
     *
     * @return CatSubtemaInduccion
     */
    public function setIdTemaInduccion(\AppBundle\Entity\CatTemaInduccion $idTemaInduccion = null)
    {
        $this->idTemaInduccion = $idTemaInduccion;

        return $this;
    }

    /**
     * Get idTemaInduccion
     *
     * @return \AppBundle\Entity\CatTemaInduccion
     */
    public function getIdTemaInduccion()
    {
        return $this->idTemaInduccion;
    }
}
