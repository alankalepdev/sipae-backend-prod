<?php

namespace AppBundle\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * CatEstatusCatalogos
 *
 * @ORM\Table(name="cat_estatus_catalogos", indexes={@ORM\Index(name="IDX_1E9D6637B77787D0", columns={"id_catalogo"})})
 * @ORM\Entity
 */
class CatEstatusCatalogos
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
     * @var \AppBundle\Entity\CatCatalogos
     *
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\CatCatalogos")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_catalogo", referencedColumnName="id")
     * })
     */
    private $idCatalogo;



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
     * @return CatEstatusCatalogos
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
     * @return CatEstatusCatalogos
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
     * Set idCatalogo
     *
     * @param \AppBundle\Entity\CatCatalogos $idCatalogo
     *
     * @return CatEstatusCatalogos
     */
    public function setIdCatalogo(\AppBundle\Entity\CatCatalogos $idCatalogo = null)
    {
        $this->idCatalogo = $idCatalogo;
    
        return $this;
    }

    /**
     * Get idCatalogo
     *
     * @return \AppBundle\Entity\CatCatalogos
     */
    public function getIdCatalogo()
    {
        return $this->idCatalogo;
    }
}
