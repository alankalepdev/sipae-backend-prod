<?php

namespace AppBundle\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * InformacionComplementaria
 *
 * @ORM\Table(name="informacion_complementaria", indexes={@ORM\Index(name="IDX_5C3052789A1F9C0B", columns={"id_medio_difusion"})})
 * @ORM\Entity
 */
class InformacionComplementaria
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
     * @ORM\Column(name="actividades", type="text", length=-1, nullable=false)
     */
    private $actividades;

    /**
     * @var string
     *
     * @ORM\Column(name="otro", type="string", length=250, nullable=true)
     */
    private $otro;

    /**
     * @var \AppBundle\Entity\CatMediosDifusion
     *
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\CatMediosDifusion")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_medio_difusion", referencedColumnName="id")
     * })
     */
    private $idMedioDifusion;

    /**
     * @var string
     *
     * @ORM\Column(name="nombre_anteproyecto", type="string", length=1500, nullable=true)
     */
    private $nombreAnteproyecto;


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
     * Set actividades
     *
     * @param string $actividades
     *
     * @return InformacionComplementaria
     */
    public function setActividades($actividades)
    {
        $this->actividades = $actividades;
    
        return $this;
    }

    /**
     * Get actividades
     *
     * @return string
     */
    public function getActividades()
    {
        return $this->actividades;
    }

    /**
     * Set idMedioDifusion
     *
     * @param \AppBundle\Entity\CatMediosDifusion $idMedioDifusion
     *
     * @return InformacionComplementaria
     */
    public function setIdMedioDifusion(\AppBundle\Entity\CatMediosDifusion $idMedioDifusion = null)
    {
        $this->idMedioDifusion = $idMedioDifusion;
    
        return $this;
    }

    /**
     * Get idMedioDifusion
     *
     * @return \AppBundle\Entity\CatMediosDifusion
     */
    public function getIdMedioDifusion()
    {
        return $this->idMedioDifusion;
    }

    /**
     * Set otro
     *
     * @param string $otro
     *
     * @return InformacionComplementaria
     */
    public function setOtro($otro)
    {
        $this->otro = $otro;

        return $this;
    }

    /**
     * Get otro
     *
     * @return string
     */
    public function getOtro()
    {
        return $this->otro;
    }

    /**
     * Set nombreAnteproyecto
     *
     * @param string $nombreAnteproyecto
     *
     * @return InformacionComplementaria
     */
    public function setNombreAnteproyecto($nombreAnteproyecto)
    {
        $this->nombreAnteproyecto = $nombreAnteproyecto;
    
        return $this;
    }

    /**
     * Get nombreAnteproyecto
     *
     * @return string
     */
    public function getNombreAnteproyecto()
    {
        return $this->nombreAnteproyecto;
    }
}
