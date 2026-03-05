<?php

namespace AppBundle\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * CatClasificacionEspecificaProfesor
 *
 * @ORM\Table(name="cat_clasificacion_especifica_profesor", indexes={@ORM\Index(name="IDX_FFA248786A026080", columns={"id_tipo_clasificacion"})})
 * @ORM\Entity
 */
class CatClasificacionEspecificaProfesor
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
     * @var \AppBundle\Entity\CatClasificacionProfesor
     *
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\CatClasificacionProfesor")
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
     * @return CatClasificacionEspecificaProfesor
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
     * @return CatClasificacionEspecificaProfesor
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
     * @param \AppBundle\Entity\CatClasificacionProfesor $idTipoClasificacion
     *
     * @return CatClasificacionEspecificaProfesor
     */
    public function setIdTipoClasificacion(\AppBundle\Entity\CatClasificacionProfesor $idTipoClasificacion = null)
    {
        $this->idTipoClasificacion = $idTipoClasificacion;
    
        return $this;
    }

    /**
     * Get idTipoClasificacion
     *
     * @return \AppBundle\Entity\CatClasificacionProfesor
     */
    public function getIdTipoClasificacion()
    {
        return $this->idTipoClasificacion;
    }
}
