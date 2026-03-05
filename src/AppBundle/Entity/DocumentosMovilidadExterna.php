<?php

namespace AppBundle\Entity;

use Doctrine\ORM\Mapping as ORM;
use JMS\Serializer\Annotation\MaxDepth;

/**
 * DocumentosMovilidadExterna
 *
 * @ORM\Table(name="documentos_movilidad_externa", indexes={@ORM\Index(name="IDX_4A04F120EBB41DF2", columns={"id_archivo"}), @ORM\Index(name="IDX_4A04F1209EB5BF7A", columns={"id_estudiante"}), @ORM\Index(name="IDX_4A04F12069B92C8F", columns={"id_tipo_documento"})})
 * @ORM\Entity
 */
class DocumentosMovilidadExterna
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
     * @var \AppBundle\Entity\EstudiantesMovilidadExterna
     * @MaxDepth(3)
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\EstudiantesMovilidadExterna")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_estudiante", referencedColumnName="id")
     * })
     */
    private $idEstudianteMovilidad;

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
    private $ultimaActualizacion = 'CURRENT_TIMESTAMP';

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
     * @return DocumentosMovilidadExterna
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
     * @return DocumentosMovilidadExterna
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
     * Set comentarios
     *
     * @param string $comentarios
     *
     * @return DocumentosMovilidadExterna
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
     * @return DocumentosMovilidadExterna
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
     * Set idEstudianteMovilidad
     *
     * @param \AppBundle\Entity\EstudiantesMovilidadExterna $idEstudianteMovilidad
     *
     * @return DocumentosMovilidadExterna
     */
    public function setIdEstudianteMovilidad(\AppBundle\Entity\EstudiantesMovilidadExterna $idEstudianteMovilidad = null)
    {
        $this->idEstudianteMovilidad = $idEstudianteMovilidad;
    
        return $this;
    }

    /**
     * Get idEstudianteMovilidad
     *
     * @return \AppBundle\Entity\EstudiantesMovilidadExterna
     */
    public function getIdEstudianteMovilidad()
    {
        return $this->idEstudianteMovilidad;
    }

    /**
     * Set idTipoDocumento
     *
     * @param \AppBundle\Entity\CatTipoDocumentos $idTipoDocumento
     *
     * @return DocumentosMovilidadExterna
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
     * Set ultimaActualizacion
     *
     * @param \DateTime $ultimaActualizacion
     *
     * @return DocumentosMovilidadExterna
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
}
