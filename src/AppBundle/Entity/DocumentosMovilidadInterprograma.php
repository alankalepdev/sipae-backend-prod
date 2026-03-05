<?php

namespace AppBundle\Entity;

use Doctrine\ORM\Mapping as ORM;
use JMS\Serializer\Annotation\MaxDepth;

/**
 * DocumentosMovilidadInterprograma
 *
 * @ORM\Table(name="documentos_movilidad_interprograma", indexes={@ORM\Index(name="IDX_C7B88D62EBB41DF2", columns={"id_archivo"}), @ORM\Index(name="IDX_C7B88D621937970", columns={"id_movilidad"}), @ORM\Index(name="IDX_C7B88D921932310", columns={"id_tipo_documento"})})
 * @ORM\Entity
 */
class DocumentosMovilidadInterprograma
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
     * @ORM\Column(name="otro_tipo_documento", type="string", length=50, nullable=false)
     */
    private $otroTipoDocumento;

    /**
     * @var boolean
     *
     * @ORM\Column(name="valido", type="boolean", nullable=false)
     */
    private $valido;

    /**
     * @var \AppBundle\Entity\MovilidadInterprograma
     * 
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\MovilidadInterprograma")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_movilidad", referencedColumnName="id")
     * })
     */
    private $idMovilidad;

    /**
     * @var \AppBundle\Entity\Archivos
     *
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\Archivos")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_archivo", referencedColumnName="id")
     * })
     */
    private $idArchivo;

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
     * Get id
     *
     * @return integer
     */
    public function getId()
    {
        return $this->id;
    }

    /**
     * Set otroTipoDocumento
     *
     * @param string $otroTipoDocumento
     *
     * @return DocumentosMovilidadInterprograma
     */
    public function setOtroTipoDocumento($otroTipoDocumento)
    {
        $this->otroTipoDocumento = $otroTipoDocumento;
    
        return $this;
    }

    /**
     * Get otroTipoDocumento
     *
     * @return string
     */
    public function getOtroTipoDocumento()
    {
        return $this->otroTipoDocumento;
    }

    /**
     * Set valido
     *
     * @param boolean $valido
     *
     * @return DocumentosMovilidadInterprograma
     */
    public function setValido($valido)
    {
        $this->valido = $valido;
    
        return $this;
    }

    /**
     * Get valido
     *
     * @return boolean
     */
    public function getValido()
    {
        return $this->valido;
    }

    /**
     * Set idMovilidad
     *
     * @param \AppBundle\Entity\MovilidadInterprograma $idMovilidad
     *
     * @return DocumentosMovilidadInterprograma
     */
    public function setIdMovilidad(\AppBundle\Entity\MovilidadInterprograma $idMovilidad = null)
    {
        $this->idMovilidad = $idMovilidad;
    
        return $this;
    }

    /**
     * Get idMovilidad
     *
     * @return \AppBundle\Entity\MovilidadInterprograma
     */
    public function getIdMovilidad()
    {
        return $this->idMovilidad;
    }

    /**
 * Set idArchivo
 *
 * @param \AppBundle\Entity\Archivos $idArchivo
 *
 * @return DocumentosMovilidadInterprograma
 */
    public function setIdArchivo(\AppBundle\Entity\Archivos $idArchivo = null)
    {
        $this->idArchivo = $idArchivo;

        return $this;
    }

    /**
     * Get idArchivo
     *
     * @return \AppBundle\Entity\Archivos
     */
    public function getIdArchivo()
    {
        return $this->idArchivo;
    }


    /**
     * Set idTipoDocumento
     *
     * @param \AppBundle\Entity\CatTipoDocumentos $idTipoDocumento
     *
     * @return DocumentosMovilidadInterprograma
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
}
