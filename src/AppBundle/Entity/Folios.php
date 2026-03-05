<?php

namespace AppBundle\Entity;

use Doctrine\ORM\Mapping as ORM;
use JMS\Serializer\Annotation\MaxDepth;

/**
 * Folios
 *
 * @ORM\Table(name="folios", indexes={@ORM\Index(name="IDX_6BDD5D95D6B9C1D", columns={"id_promocion"}), @ORM\Index(name="IDX_6BED8D94BB2D0148", columns={"id_estudiante"}), @ORM\Index(name="IDX_6BED9B1451BDD7F8", columns={"id_tipo_folio"})})
 * @ORM\Entity
 */
class Folios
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
     * @ORM\Column(name="consecutivo1", type="string", length=50, nullable=true)
     */
    private $consecutivo1;

    /**
     * @var string
     *
     * @ORM\Column(name="consecutivo2", type="string", length=50, nullable=true)
     */
    private $consecutivo2;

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
     * @var \AppBundle\Entity\Estudiantes
     * @MaxDepth(3)
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\Estudiantes")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_estudiante", referencedColumnName="id")
     * })
     */
    private $idEstudiante;

    /**
     * @var \AppBundle\Entity\TipoFolio
     *
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\TipoFolio")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_tipo_folio", referencedColumnName="id")
     * })
     */
    private $idTipoFolio;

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
     * Set consecutivo1
     *
     * @param string $consecutivo1
     *
     * @return Folios
     */
    public function setConsecutivo1($consecutivo1)
    {
        $this->consecutivo1 = $consecutivo1;
    
        return $this;
    }

    /**
     * Get consecutivo1
     *
     * @return string
     */
    public function getConsecutivo1()
    {
        return $this->consecutivo1;
    }

    /**
     * Set consecutivo2
     *
     * @param string $consecutivo2
     *
     * @return Folios
     */
    public function setConsecutivo2($consecutivo2)
    {
        $this->consecutivo2 = $consecutivo2;
    
        return $this;
    }

    /**
     * Get consecutivo2
     *
     * @return string
     */
    public function getConsecutivo2()
    {
        return $this->consecutivo2;
    }

    /**
     * Set idPromocion
     *
     * @param \AppBundle\Entity\Promociones $idPromocion
     *
     * @return Promociones
     */
    public function setIdPromocion(\AppBundle\Entity\Promociones $idPromocion = null)
    {
        $this->idPromocion = $idPromocion;
    
        return $this;
    }

    /**
     * Get idPromocion
     *
     * @return \AppBundle\Entity\Promocion
     */
    public function getIdPromocion()
    {
        return $this->idPromocion;
    }

    /**
     * Set idEstudiante
     *
     * @param \AppBundle\Entity\Estudiantes $idEstudiante
     *
     * @return Estudiantes
     */
    public function setIdEstudiante(\AppBundle\Entity\Estudiantes $idEstudiante = null)
    {
        $this->idEstudiante = $idEstudiante;
    
        return $this;
    }

    /**
     * Get idEstudiante
     *
     * @return \AppBundle\Entity\Estudiantes
     */
    public function getIdEstudiante()
    {
        return $this->idEstudiante;
    }

    /**
     * Set idTipoFolio
     *
     * @param \AppBundle\Entity\TiposFolios $idTipoFolio
     *
     * @return TiposFolios
     */
    public function setIdTipoFolio(\AppBundle\Entity\TiposFolios $idTipoFolio = null)
    {
        $this->idTipoFolio = $idTipoFolio;
    
        return $this;
    }

    /**
     * Get idTipoFolio
     *
     * @return \AppBundle\Entity\TiposFolios
     */
    public function getIdTipoFolio()
    {
        return $this->idTipoFolio;
    }

}
