<?php

namespace AppBundle\Entity;

use Doctrine\ORM\Mapping as ORM;
use JMS\Serializer\Annotation\MaxDepth;

/**
 * PromocionLgac
 *
 * @ORM\Table(name="promocion_lgac", indexes={@ORM\Index(name="IDX_CB2A87218CE6AED0", columns={"id_promocion"}), @ORM\Index(name="IDX_CB2A87213E513C04", columns={"id_lgac"})})
 * @ORM\Entity
 */
class PromocionLgac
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
     * @var \AppBundle\Entity\Promociones
     * @MaxDepth(3)
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\Promociones")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_promocion", referencedColumnName="id")
     * })
     */
    private $idPromocion;

    /**
     * @var \AppBundle\Entity\Lgac
     *
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\Lgac")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_lgac", referencedColumnName="id")
     * })
     */
    private $idLgac;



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
     * Set idPromocion
     *
     * @param \AppBundle\Entity\Promociones $idPromocion
     *
     * @return PromocionLgac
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

    /**
     * Set idLgac
     *
     * @param \AppBundle\Entity\Lgac $idLgac
     *
     * @return PromocionLgac
     */
    public function setIdLgac(\AppBundle\Entity\Lgac $idLgac = null)
    {
        $this->idLgac = $idLgac;
    
        return $this;
    }

    /**
     * Get idLgac
     *
     * @return \AppBundle\Entity\Lgac
     */
    public function getIdLgac()
    {
        return $this->idLgac;
    }
}
