<?php

namespace AppBundle\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * DocumentosServicioSocial
 *
 * @ORM\Table(name="documentos_servicio_social", indexes={@ORM\Index(name="IDX_50D709E1EBB41DF2", columns={"id_archivo"}), @ORM\Index(name="IDX_50D709E19B5D1EBF", columns={"id_servicio"}), @ORM\Index(name="IDX_C7J88D121532628", columns={"id_tipo_documento"})})
 * @ORM\Entity
 */
class DocumentosServicioSocial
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
     * @var \DateTime
     *
     * @ORM\Column(name="fecha_expedicion", type="datetime", nullable=true)
     */
    private $fechaExpedicion;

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
     * @var \AppBundle\Entity\SolicitudServicio
     *
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\SolicitudServicio")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_servicio", referencedColumnName="id")
     * })
     */
    private $idServicio;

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
     * @var \DateTime
     *
     * @ORM\Column(name="ultima_actualizacion", type="datetime", nullable=true)
     */
    private $ultimaActualizacion;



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
     * @return DocumentosServicioSocial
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
     * @return DocumentosServicioSocial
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
     * @return DocumentosServicioSocial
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
     * @return DocumentosServicioSocial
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
     * Set fechaExpedicion
     *
     * @param \DateTime $fechaExpedicion
     *
     * @return DocumentosServicioSocial
     */
    public function setFechaExpedicion($fechaExpedicion)
    {
        $this->fechaExpedicion = $fechaExpedicion;

        return $this;
    }

    /**
     * Get fechaExpedicion
     *
     * @return \DateTime
     */
    public function getFechaExpedicion()
    {
        return $this->fechaExpedicion;
    }

    /**
     * Set idArchivo
     *
     * @param \AppBundle\Entity\Archivos $idArchivo
     *
     * @return DocumentosServicioSocial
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
     * Set idServicio
     *
     * @param \AppBundle\Entity\SolicitudServicio $idServicio
     *
     * @return DocumentosServicioSocial
     */
    public function setIdServicio(\AppBundle\Entity\SolicitudServicio $idServicio = null)
    {
        $this->idServicio = $idServicio;
    
        return $this;
    }

    /**
     * Get idServicio
     *
     * @return \AppBundle\Entity\SolicitudServicio
     */
    public function getIdServicio()
    {
        return $this->idServicio;
    }

    /**
     * Set ultimaActualizacion
     *
     * @param \DateTime $ultimaActualizacion
     *
     * @return DocumentosServicioSocial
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
     * Set idTipoDocumento
     *
     * @param \AppBundle\Entity\CatTipoDocumentos $idTipoDocumento
     *
     * @return DocumentosServicioSocial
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
