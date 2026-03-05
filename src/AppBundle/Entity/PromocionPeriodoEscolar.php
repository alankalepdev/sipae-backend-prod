<?php
/**
 * Created by PhpStorm.
 * User: estelavelazquezhernandez
 * Date: 02/06/16
 * Time: 6:06 PM
 */

namespace AppBundle\Entity;

use Doctrine\ORM\Mapping as ORM;
use JMS\Serializer\Annotation\MaxDepth;

/**
 * PromocionPeriodoEscolar
 *
 * @ORM\Table(name="promocion_periodo_escolar", indexes={@ORM\Index(name="IDX_9CCZ7811ZZ6BF7X6", columns={"id_periodo_escolar"}), @ORM\Index(name="IDX_9CCZ7811ZZ6BF7A6", columns={"id_promocion"})})
 * @ORM\Entity
 */
class PromocionPeriodoEscolar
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
     * @var \AppBundle\Entity\PeriodoEscolar
     *
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\PeriodoEscolar", fetch="EXTRA_LAZY")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_periodo_escolar", referencedColumnName="id")
     * })
     */
    private $idPeriodoEscolar;

    /**
     * @var \AppBundle\Entity\Promociones
     * @MaxDepth(3)
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\Promociones", inversedBy="periodos", fetch="EXTRA_LAZY")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_promocion", referencedColumnName="id")
     * })
     */
    private $idPromocion;

    /**
     * @var integer
     *
     * @ORM\Column(name="num_semestre", type="integer", nullable=false)
     */
    private $numSemestre;

    /**
     * @var boolean
     *
     * @ORM\Column(name="inicio", type="boolean", nullable=false)
     */
    private $inicio;

    /**
     * @var boolean
     *
     * @ORM\Column(name="fin", type="boolean", nullable=false)
     */
    private $fin;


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
     * Set idPeriodoEscolar
     *
     * @param \AppBundle\Entity\ PeriodoEscolar $idPeriodoEscolar
     *
     * @return PromocionPeriodoEscolar
     */
    public function setIdPeriodoEscolar(\AppBundle\Entity\PeriodoEscolar $idPeriodoEscolar = null)
    {
        $this->idPeriodoEscolar = $idPeriodoEscolar;

        return $this;
    }

    /**
     * Get idPeriodoEscolar
     *
     * @return \AppBundle\Entity\PeriodoEscolar
     */
    public function getIdPeriodoEscolar()
    {
        return $this->idPeriodoEscolar;
    }


    /**
     * Set idPromocion
     *
     * @param \AppBundle\Entity\Promociones $idPromocion
     *
     * @return PromocionPeriodoEscolar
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
     * Set numSemestre
     *
     * @param integer $numSemestre
     *
     * @return PromocionPeriodoEscolar
     */
    public function setNumSemestre($numSemestre)
    {
        $this->numSemestre = $numSemestre;

        return $this;
    }

    /**
     * Get numSemestre
     *
     * @return integer
     */
    public function getNumSemestre()
    {
        return $this->numSemestre;
    }

    /**
     * Set inicio
     *
     * @param boolean $inicio
     *
     * @return PromocionPeriodoEscolar
     */
    public function setInicio($inicio)
    {
        $this->inicio = $inicio;

        return $this;
    }

    /**
     * Get inicio
     *
     * @return boolean
     */
    public function getInicio()
    {
        return $this->inicio;
    }

    /**
     * Set fin
     *
     * @param boolean $fin
     *
     * @return PromocionPeriodoEscolar
     */
    public function setFin($fin)
    {
        $this->fin = $fin;

        return $this;
    }

    /**
     * Get fin
     *
     * @return boolean
     */
    public function getFin()
    {
        return $this->fin;
    }
}














