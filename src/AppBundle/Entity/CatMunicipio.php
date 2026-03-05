<?php

namespace AppBundle\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * CatMunicipio
 *
 * @ORM\Table(name="cat_municipio", indexes={@ORM\Index(name="IDX_11CFCD8F29C56C91", columns={"id_entidad_federativa"})})
 * @ORM\Entity
 */
class CatMunicipio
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
     * @var \AppBundle\Entity\CatEntidadFederativa
     *
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\CatEntidadFederativa")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_entidad_federativa", referencedColumnName="id")
     * })
     */
    private $idEntidadFederativa;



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
     * @return CatMunicipio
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
     * @return CatMunicipio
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
     * Set idEntidadFederativa
     *
     * @param \AppBundle\Entity\CatEntidadFederativa $idEntidadFederativa
     *
     * @return CatMunicipio
     */
    public function setIdEntidadFederativa(\AppBundle\Entity\CatEntidadFederativa $idEntidadFederativa = null)
    {
        $this->idEntidadFederativa = $idEntidadFederativa;
    
        return $this;
    }

    /**
     * Get idEntidadFederativa
     *
     * @return \AppBundle\Entity\CatEntidadFederativa
     */
    public function getIdEntidadFederativa()
    {
        return $this->idEntidadFederativa;
    }
}
