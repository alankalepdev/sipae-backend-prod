<?php

namespace AppBundle\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * DocumentoFirmaSimpleCartaNoAdeudo
 *
 * @ORM\Table(name="documento_firma_simple_carta_no_adeudo", indexes={@ORM\Index(name="IDX_6BED9D13D9B9C8D", columns={"id_carta_no_adeudo"}), @ORM\Index(name="IDX_6BED9D91FB0D0172", columns={"id_documento_firma_simple"})})
 * @ORM\Entity
 */
class DocumentoFirmaSimpleCartaNoAdeudo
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
     * @var \AppBundle\Entity\CartaNoAdeudo
     *
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\CartaNoAdeudo")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_carta_no_adeudo", referencedColumnName="id")
     * })
     */
    private $idCartaNoAdeudo;

    /**
     * @var \AppBundle\Entity\DocumentoFirmaSimple
     *
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\DocumentoFirmaSimple")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_documento_firma_simple", referencedColumnName="id")
     * })
     */
    private $idDocumentoFirmaSimple;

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
     * Set idCartaNoAdeudo
     *
     * @param \AppBundle\Entity\CartaNoAdeudo $idCartaNoAdeudo
     *
     * @return DocumentoFirmaSimpleCartaNoAdeudo
     */
    public function setIdCartaNoAdeudo(\AppBundle\Entity\CartaNoAdeudo $idCartaNoAdeudo = null)
    {
        $this->idCartaNoAdeudo = $idCartaNoAdeudo;

        return $this;
    }

    /**
     * Get idCartaNoAdeudo
     *
     * @return \AppBundle\Entity\CartaNoAdeudo
     */
    public function getIdCartaNoAdeudo()
    {
        return $this->idCartaNoAdeudo;
    }

    /**
     * Set idDocumentoFirmaSimple
     *
     * @param \AppBundle\Entity\DocumentoFirmaSimple $idDocumentoFirmaSimple
     *
     * @return DocumentoFirmaSimpleCartaNoAdeudo
     */
    public function setIdDocumentoFirmaSimple(\AppBundle\Entity\DocumentoFirmaSimple $idDocumentoFirmaSimple = null)
    {
        $this->idDocumentoFirmaSimple = $idDocumentoFirmaSimple;

        return $this;
    }

    /**
     * Get idDocumentoFirmaSimple
     *
     * @return \AppBundle\Entity\DocumentoFirmaSimple
     */
    public function getIdDocumentoFirmaSimple()
    {
        return $this->idDocumentoFirmaSimple;
    }
}
