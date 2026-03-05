<?php

namespace AppBundle\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * CatClasificacionProfesor
 *
 * @ORM\Table(name="cat_clasificacion_profesor", indexes={@ORM\Index(name="IDX_4E5CE64A6A026080", columns={"id_tipo_clasificacion"})})
 * @ORM\Entity
 */
class CatClasificacionProfesor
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
     * @ORM\Column(name="valor", type="string", length=100, nullable=false)
     */
    private $valor;

    /**
     * @var boolean
     *
     * @ORM\Column(name="activo", type="boolean", nullable=false)
     */
    private $activo;

    /**
     * @var \AppBundle\Entity\CatTipoClasificacionProfesor
     *
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\CatTipoClasificacionProfesor")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_tipo_clasificacion", referencedColumnName="id")
     * })
     */
    private $idTipoClasificacion;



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
     * @return CatClasificacionProfesor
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
     * @return CatClasificacionProfesor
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
     * Set idTipoClasificacion
     *
     * @param \AppBundle\Entity\CatTipoClasificacionProfesor $idTipoClasificacion
     *
     * @return CatClasificacionProfesor
     */
    public function setIdTipoClasificacion(\AppBundle\Entity\CatTipoClasificacionProfesor $idTipoClasificacion = null)
    {
        $this->idTipoClasificacion = $idTipoClasificacion;
    
        return $this;
    }

    /**
     * Get idTipoClasificacion
     *
     * @return \AppBundle\Entity\CatTipoClasificacionProfesor
     */
    public function getIdTipoClasificacion()
    {
        return $this->idTipoClasificacion;
    }
}
