<?php

namespace AppBundle\Entity;

use Doctrine\ORM\Mapping as ORM;
use JMS\Serializer\Annotation\MaxDepth;

/**
 * CartaNoAdeudo
 *
 * @ORM\Table(name="carta_no_adeudo", indexes={@ORM\Index(name="IDX_D450A6B616E7C0E7", columns={"id_solicitud"}), @ORM\Index(name="IDX_D450A6B650BDD1F3", columns={"id_estatus"}), @ORM\Index(name="IDX_D450A6B6FB0D0145", columns={"id_tipo"})})
 * @ORM\Entity
 */
class CartaNoAdeudo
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
     * @var \AppBundle\Entity\SolicitudesNoAdeudo
     *
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\SolicitudesNoAdeudo")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_solicitud", referencedColumnName="id")
     * })
     */
    private $idSolicitud;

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
     * @var \AppBundle\Entity\CatTipoNoAdeudo
     *
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\CatTipoNoAdeudo")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_tipo", referencedColumnName="id")
     * })
     */
    private $idTipo;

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
     * Set idSolicitud
     *
     * @param \AppBundle\Entity\SolicitudesNoAdeudo $idSolicitud
     *
     * @return CartaNoAdeudo
     */
    public function setIdSolicitud(\AppBundle\Entity\SolicitudesNoAdeudo $idSolicitud = null)
    {
        $this->idSolicitud = $idSolicitud;
    
        return $this;
    }

    /**
     * Get idSolicitud
     *
     * @return \AppBundle\Entity\SolicitudesNoAdeudo
     */
    public function getIdSolicitud()
    {
        return $this->idSolicitud;
    }

    /**
     * Set idEstatus
     *
     * @param \AppBundle\Entity\CatEstatusCatalogos $idEstatus
     *
     * @return CartaNoAdeudo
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
     * Set idTipo
     *
     * @param \AppBundle\Entity\CatTipoNoAdeudo $idTipo
     *
     * @return CartaNoAdeudo
     */
    public function setIdTipo(\AppBundle\Entity\CatTipoNoAdeudo $idTipo = null)
    {
        $this->idTipo = $idTipo;
    
        return $this;
    }

    /**
     * Get idTipo
     *
     * @return \AppBundle\Entity\CatTipoNoAdeudo
     */
    public function getIdTipo()
    {
        return $this->idTipo;
    }

    /**
     * @return DocumentoFirmaSimple
     */
    public function getIdDocFirmaSimple()
    {
        return $this->idDocFirmaSimple;
    }

    /**
     * @param DocumentoFirmaSimple $idDocFirmaSimple
     */
    public function setIdDocFirmaSimple($idDocFirmaSimple)
    {
        $this->idDocFirmaSimple = $idDocFirmaSimple;
    }
}
