<?php

namespace AppBundle\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * Grupos
 *
 * @ORM\Table(name="grupos", indexes={@ORM\Index(name="IDX_45842FE50BDD1F3", columns={"id_estatus"})})
 * @ORM\Entity
 */
class Grupos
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
     * @ORM\Column(name="ciclo_escolar", type="string", length=50, nullable=false)
     */
    private $cicloEscolar;

    /**
     * @var string
     *
     * @ORM\Column(name="clave", type="string", length=50, nullable=false)
     */
    private $clave;

    /**
     * @var integer
     *
     * @ORM\Column(name="cupo", type="integer", nullable=false)
     */
    private $cupo;

    /**
     * @var string
     *
     * @ORM\Column(name="grado", type="string", length=50, nullable=false)
     */
    private $grado;

    /**
     * @var \AppBundle\Entity\CatEstatusCatalogos
     *
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\CatEstatusCatalogos")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_estatus", referencedColumnName="id")
     * })
     */
    private $idEstatus;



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
     * Set cicloEscolar
     *
     * @param string $cicloEscolar
     *
     * @return Grupos
     */
    public function setCicloEscolar($cicloEscolar)
    {
        $this->cicloEscolar = $cicloEscolar;
    
        return $this;
    }

    /**
     * Get cicloEscolar
     *
     * @return string
     */
    public function getCicloEscolar()
    {
        return $this->cicloEscolar;
    }

    /**
     * Set clave
     *
     * @param string $clave
     *
     * @return Grupos
     */
    public function setClave($clave)
    {
        $this->clave = $clave;
    
        return $this;
    }

    /**
     * Get clave
     *
     * @return string
     */
    public function getClave()
    {
        return $this->clave;
    }

    /**
     * Set cupo
     *
     * @param integer $cupo
     *
     * @return Grupos
     */
    public function setCupo($cupo)
    {
        $this->cupo = $cupo;
    
        return $this;
    }

    /**
     * Get cupo
     *
     * @return integer
     */
    public function getCupo()
    {
        return $this->cupo;
    }

    /**
     * Set grado
     *
     * @param string $grado
     *
     * @return Grupos
     */
    public function setGrado($grado)
    {
        $this->grado = $grado;
    
        return $this;
    }

    /**
     * Get grado
     *
     * @return string
     */
    public function getGrado()
    {
        return $this->grado;
    }

    /**
     * Set idEstatus
     *
     * @param \AppBundle\Entity\CatEstatusCatalogos $idEstatus
     *
     * @return Grupos
     */
    public function setIdEstatus(\AppBundle\Entity\CatEstatusCatalogos $idEstatus = null)
    {
        $this->idEstatus = $idEstatus;
    
        return $this;
    }

    /**
     * Get idEstatus
     *
     * @return \AppBundle\Entity\CatEstatusCatalogos
     */
    public function getIdEstatus()
    {
        return $this->idEstatus;
    }
}
