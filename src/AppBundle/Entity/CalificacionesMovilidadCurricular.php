<?php

namespace AppBundle\Entity;

use Doctrine\ORM\Mapping as ORM;
use JMS\Serializer\Annotation\MaxDepth;

/**
 * CalificacionesMovilidadCurricular
 *
 * @ORM\Table(name="calificaciones_movilidad_curricular", indexes={@ORM\Index(name="IDX_16A6F0261937970", columns={"id_movilidad"}), @ORM\Index(name="IDX_16A6F06F0DD990", columns={"id_doc_firma_simple"})})
 * @ORM\Entity
 */
class CalificacionesMovilidadCurricular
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
     * @var integer
     *
     * @ORM\Column(name="calificacion", type="integer", nullable=true)
     */
    private $calificacion;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="fecha_culminacion", type="datetime", nullable=true)
     */
    private $fechaCulminacion;

    /**
     * @var \AppBundle\Entity\MovilidadCurricular
     * @MaxDepth(3)
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\MovilidadCurricular")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_movilidad", referencedColumnName="id")
     * })
     */
    private $idMovilidad;

    /**
     * @var \AppBundle\Entity\DocumentoFirmaSimple
     *
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\DocumentoFirmaSimple")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_doc_firma_simple", referencedColumnName="id")
     * })
     */
    private $idDocFirmaSimple;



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
     * Set calificacion
     *
     * @param integer $calificacion
     *
     * @return CalificacionesMovilidadCurricular
     */
    public function setCalificacion($calificacion)
    {
        $this->calificacion = $calificacion;
    
        return $this;
    }

    /**
     * Get calificacion
     *
     * @return integer
     */
    public function getCalificacion()
    {
        return $this->calificacion;
    }

    /**
     * Set fechaCulminacion
     *
     * @param \DateTime $fechaCulminacion
     *
     * @return CalificacionesMovilidadCurricular
     */
    public function setFechaCulminacion($fechaCulminacion)
    {
        $this->fechaCulminacion = $fechaCulminacion;
    
        return $this;
    }

    /**
     * Get fechaCulminacion
     *
     * @return \DateTime
     */
    public function getFechaCulminacion()
    {
        return $this->fechaCulminacion;
    }

    /**
     * Set idMovilidad
     *
     * @param \AppBundle\Entity\MovilidadCurricular $idMovilidad
     *
     * @return CalificacionesMovilidadCurricular
     */
    public function setIdMovilidad(\AppBundle\Entity\MovilidadCurricular $idMovilidad = null)
    {
        $this->idMovilidad = $idMovilidad;
    
        return $this;
    }

    /**
     * Get idMovilidad
     *
     * @return \AppBundle\Entity\MovilidadCurricular
     */
    public function getIdMovilidad()
    {
        return $this->idMovilidad;
    }

    /**
     * Set idDocFirmaSimple
     *
     * @param \AppBundle\Entity\DocumentoFirmaSimple $idDocFirmaSimple
     *
     * @return CalificacionesMovilidadCurricular
     */
    public function setIdDocFirmaSimple(\AppBundle\Entity\DocumentoFirmaSimple $idDocFirmaSimple = null)
    {
        $this->idDocFirmaSimple = $idDocFirmaSimple;
    
        return $this;
    }

    /**
     * Get idDocFirmaSimple
     *
     * @return \AppBundle\Entity\DocumentoFirmaSimple
     */
    public function getIdDocFirmaSimple()
    {
        return $this->idDocFirmaSimple;
    }
}
