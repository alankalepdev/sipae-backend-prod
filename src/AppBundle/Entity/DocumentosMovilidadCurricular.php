<?php

namespace AppBundle\Entity;

use Doctrine\ORM\Mapping as ORM;
use JMS\Serializer\Annotation\MaxDepth;

/**
 * DocumentosMovilidadCurricular
 *
 * @ORM\Table(name="documentos_movilidad_curricular", indexes={@ORM\Index(name="IDX_985B3919EBB41DF2", columns={"id_archivo"}), @ORM\Index(name="IDX_985B39191937970", columns={"id_movilidad"}), @ORM\Index(name="IDX_985B391969B92C8F", columns={"id_tipo_documento"})})
 * @ORM\Entity
 */
class DocumentosMovilidadCurricular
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
     * @ORM\Column(name="otro_tipo_documento", type="string", length=50, nullable=true)
     */
    private $otroTipoDocumento;

    /**
     * @var boolean
     *
     * @ORM\Column(name="valido", type="boolean", nullable=true)
     */
    private $valido;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="fecha_inicio", type="datetime", nullable=true)
     */
    private $fechaInicio;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="fecha_fin", type="datetime", nullable=true)
     */
    private $fechaFin;

    /**
     * @var string
     *
     * @ORM\Column(name="comentarios", type="string", length=500, nullable=true)
     */
    private $comentarios;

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
     * @var \AppBundle\Entity\MovilidadCurricular
     * 
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\MovilidadCurricular")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_movilidad", referencedColumnName="id")
     * })
     */
    private $idMovilidad;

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
     * @return DocumentosMovilidadCurricular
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
     * @return DocumentosMovilidadCurricular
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
     * Set fechaInicio
     *
     * @param \DateTime $fechaInicio
     *
     * @return DocumentosMovilidadCurricular
     */
    public function setFechaInicio($fechaInicio)
    {
        $this->fechaInicio = $fechaInicio;

        return $this;
    }

    /**
     * Get fechaInicio
     *
     * @return \DateTime
     */
    public function getFechaInicio()
    {
        return $this->fechaInicio;
    }

    /**
     * Set fechaFin
     *
     * @param \DateTime $fechaFin
     *
     * @return DocumentosMovilidadCurricular
     */
    public function setFechaFin($fechaFin)
    {
        $this->fechaFin = $fechaFin;

        return $this;
    }

    /**
     * Get fechaFin
     *
     * @return \DateTime
     */
    public function getFechaFin()
    {
        return $this->fechaFin;
    }

    /**
     * Set comentarios
     *
     * @param string $comentarios
     *
     * @return DocumentosMovilidadCurricular
     */
    public function setComentarios($comentarios)
    {
        $this->comentarios = $comentarios;
    
        return $this;
    }

    /**
     * Get comentarios
     *
     * @return string
     */
    public function getComentarios()
    {
        return $this->comentarios;
    }

    /**
     * Set idArchivo
     *
     * @param \AppBundle\Entity\Archivos $idArchivo
     *
     * @return DocumentosMovilidadCurricular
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
     * Set idMovilidad
     *
     * @param \AppBundle\Entity\MovilidadCurricular $idMovilidad
     *
     * @return DocumentosMovilidadCurricular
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
     * Set idTipoDocumento
     *
     * @param \AppBundle\Entity\CatTipoDocumentos $idTipoDocumento
     *
     * @return DocumentosMovilidadCurricular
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
