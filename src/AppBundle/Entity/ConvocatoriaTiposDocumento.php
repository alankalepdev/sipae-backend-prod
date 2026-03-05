<?php

namespace AppBundle\Entity;

use Doctrine\ORM\Mapping as ORM;
use JMS\Serializer\Annotation\MaxDepth;

/**
 * ConvocatoriaTiposDocumento
 *
 * @ORM\Table(name="convocatoria_tipos_documento", indexes={@ORM\Index(name="IDX_287B9F964EB64553", columns={"id_convocatoria"}), @ORM\Index(name="IDX_287B9F9669B92C8F", columns={"id_tipo_documento"}), @ORM\Index(name="IDX_287B9F9669321DFS", columns={"id_clasificacion"})})
 * @ORM\Entity
 */
class ConvocatoriaTiposDocumento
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
     * @var \AppBundle\Entity\CatTipoDocumentos
     *
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\CatTipoDocumentos")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_tipo_documento", referencedColumnName="id")
     * })
     */
    private $idTipoDocumento;

    /**
     * @var \AppBundle\Entity\Convocatoria
     * @MaxDepth(3)
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\Convocatoria")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_convocatoria", referencedColumnName="id")
     * })
     */
    private $idConvocatoria;
    
    /**
     * @var \AppBundle\Entity\CatEstatusCatalogos
     *
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\CatEstatusCatalogos")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_clasificacion", referencedColumnName="id")
     * })
     */
    private $idClasificacion;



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
     * Set idTipoDocumento
     *
     * @param \AppBundle\Entity\CatTipoDocumentos $idTipoDocumento
     *
     * @return ConvocatoriaTiposDocumento
     */
    public function setIdTipoDocumento(\AppBundle\Entity\CatTipoDocumentos $idTipoDocumento = null)
    {
        $this->idTipoDocumento = $idTipoDocumento;
    
        return $this;
    }

    /**
     * Get idTipoDocumento
     *
     * @return \AppBundle\Entity\CatTipoDocumentos
     */
    public function getIdTipoDocumento()
    {
        return $this->idTipoDocumento;
    }

    /**
     * Set idConvocatoria
     *
     * @param \AppBundle\Entity\Convocatoria $idConvocatoria
     *
     * @return ConvocatoriaTiposDocumento
     */
    public function setIdConvocatoria(\AppBundle\Entity\Convocatoria $idConvocatoria = null)
    {
        $this->idConvocatoria = $idConvocatoria;
    
        return $this;
    }

    /**
     * Get idConvocatoria
     *
     * @return \AppBundle\Entity\Convocatoria
     */
    public function getIdConvocatoria()
    {
        return $this->idConvocatoria;
    }
    
    /**
     * Get idClasificacion
     *
     * @return \AppBundle\Entity\CatEstatusCatalogos
     */
    public function getIdClasificacion()
    {
        return $this->idClasificacion;
    }

    /**
     * Set idClasificacion
     *
     * @param \AppBundle\Entity\CatEstatusCatalogos $idClasificacion
     *
     * @return ConvocatoriaTiposDocumento
     */
    public function setIdClasificacion(\AppBundle\Entity\CatEstatusCatalogos $idClasificacion = null)
    {
        $this->idClasificacion = $idClasificacion;
    
        return $this;
    }
}
