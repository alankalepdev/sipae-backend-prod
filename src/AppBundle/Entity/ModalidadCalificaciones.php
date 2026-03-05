<?php

namespace AppBundle\Entity;

use Doctrine\ORM\Mapping as ORM;
use JMS\Serializer\Annotation\MaxDepth;

/**
 * ModalidadCalificaciones
 *
 * @ORM\Table(name="modalidad_calificaciones", indexes={@ORM\Index(name="IDX_24B9F4168CE6AED0", columns={"id_promocion"}), @ORM\Index(name="IDX_24B9F41650BDD1F3", columns={"id_estatus"})})
 * @ORM\Entity
 */
class ModalidadCalificaciones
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
     * @ORM\Column(name="descripcion", type="string", length=500, nullable=false)
     */
    private $descripcion;

    /**
     * @var integer
     *
     * @ORM\Column(name="calificacion_maxima", type="integer", nullable=false)
     */
    private $calificacionMaxima;

    /**
     * @var integer
     *
     * @ORM\Column(name="calificacion_minima", type="integer", nullable=false)
     */
    private $calificacionMinima;

    /**
     * @var integer
     *
     * @ORM\Column(name="calificacion_minima_aprobatoria", type="integer", nullable=false)
     */
    private $calificacionMinimaAprobatoria;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="ultima_actualizacion", type="datetime", nullable=false)
     */
    private $ultimaActualizacion = 'CURRENT_TIMESTAMP';

    /**
     * @var integer
     *
     * @ORM\Column(name="promedio_minimo", type="integer", nullable=true)
     */
    private $promedioMinimo;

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
     * @var \AppBundle\Entity\Promociones
     * @MaxDepth(3)
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\Promociones")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_promocion", referencedColumnName="id")
     * })
     */
    private $idPromocion;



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
     * Set descripcion
     *
     * @param string $descripcion
     *
     * @return ModalidadCalificaciones
     */
    public function setDescripcion($descripcion)
    {
        $this->descripcion = $descripcion;
    
        return $this;
    }

    /**
     * Get descripcion
     *
     * @return string
     */
    public function getDescripcion()
    {
        return $this->descripcion;
    }

    /**
     * Set calificacionMaxima
     *
     * @param integer $calificacionMaxima
     *
     * @return ModalidadCalificaciones
     */
    public function setCalificacionMaxima($calificacionMaxima)
    {
        $this->calificacionMaxima = $calificacionMaxima;
    
        return $this;
    }

    /**
     * Get calificacionMaxima
     *
     * @return integer
     */
    public function getCalificacionMaxima()
    {
        return $this->calificacionMaxima;
    }

    /**
     * Set calificacionMinima
     *
     * @param integer $calificacionMinima
     *
     * @return ModalidadCalificaciones
     */
    public function setCalificacionMinima($calificacionMinima)
    {
        $this->calificacionMinima = $calificacionMinima;
    
        return $this;
    }

    /**
     * Get calificacionMinima
     *
     * @return integer
     */
    public function getCalificacionMinima()
    {
        return $this->calificacionMinima;
    }

    /**
     * Set calificacionMinimaAprobatoria
     *
     * @param integer $calificacionMinimaAprobatoria
     *
     * @return ModalidadCalificaciones
     */
    public function setCalificacionMinimaAprobatoria($calificacionMinimaAprobatoria)
    {
        $this->calificacionMinimaAprobatoria = $calificacionMinimaAprobatoria;
    
        return $this;
    }

    /**
     * Get calificacionMinimaAprobatoria
     *
     * @return integer
     */
    public function getCalificacionMinimaAprobatoria()
    {
        return $this->calificacionMinimaAprobatoria;
    }

    /**
     * Set ultimaActualizacion
     *
     * @param \DateTime $ultimaActualizacion
     *
     * @return ModalidadCalificaciones
     */
    public function setUltimaActualizacion($ultimaActualizacion)
    {
        $this->ultimaActualizacion = $ultimaActualizacion;
    
        return $this;
    }

    /**
     * Get ultimaActualizacion
     *
     * @return \DateTime
     */
    public function getUltimaActualizacion()
    {
        return $this->ultimaActualizacion;
    }

    /**
     * Set promedioMinimo
     *
     * @param integer $promedioMinimo
     *
     * @return ModalidadCalificaciones
     */
    public function setPromedioMinimo($promedioMinimo)
    {
        $this->promedioMinimo = $promedioMinimo;
    
        return $this;
    }

    /**
     * Get promedioMinimo
     *
     * @return integer
     */
    public function getPromedioMinimo()
    {
        return $this->promedioMinimo;
    }

    /**
     * Set idEstatus
     *
     * @param \AppBundle\Entity\CatEstatusCatalogos $idEstatus
     *
     * @return ModalidadCalificaciones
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

    /**
     * Set idPromocion
     *
     * @param \AppBundle\Entity\Promociones $idPromocion
     *
     * @return ModalidadCalificaciones
     */
    public function setIdPromocion(\AppBundle\Entity\Promociones $idPromocion = null)
    {
        $this->idPromocion = $idPromocion;
    
        return $this;
    }

    /**
     * Get idPromocion
     *
     * @return \AppBundle\Entity\Promociones
     */
    public function getIdPromocion()
    {
        return $this->idPromocion;
    }
}
