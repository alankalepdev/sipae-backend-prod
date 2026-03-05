<?php

namespace AppBundle\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * Convocatoria
 *
 * @ORM\Table(name="convocatoria", indexes={@ORM\Index(name="IDX_6D77302150BDD1F3", columns={"id_estatus"}), @ORM\Index(name="IDX_6D773021D9B9C7D", columns={"id_programa_docente"}), @ORM\Index(name="IDX_6D7730218CE6AED0", columns={"id_promocion"})})
 * @ORM\Entity(repositoryClass="AppBundle\Repository\ConvocatoriaRepository")
 */
class Convocatoria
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
     * @ORM\Column(name="anio_publicacion", type="string", length=50, nullable=false)
     */
    private $anioPublicacion;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="cierre", type="datetime", nullable=false)
     */
    private $cierre;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="maxima_inscipcion", type="datetime", nullable=false)
     */
    private $maximaInscipcion;

    /**
     * @var integer
     *
     * @ORM\Column(name="cupo_maximo", type="integer", nullable=false)
     */
    private $cupoMaximo;

    /**
     * @var string
     *
     * @ORM\Column(name="url", type="string", length=100, nullable=false)
     */
    private $url;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="fecha_resultados_primera", type="datetime", nullable=true)
     */
    private $fechaResultadosPrimera;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="fecha_resultados_segunda", type="datetime", nullable=true)
     */
    private $fechaResultadosSegunda;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="fecha_publicacion_resultados", type="datetime", nullable=true)
     */
    private $fechaPublicacionResultados;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="ultima_actualizacion", type="datetime", nullable=false)
     */
    private $ultimaActualizacion;

    /**
     * @var \AppBundle\Entity\Promociones
     *
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\Promociones")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_promocion", referencedColumnName="id")
     * })
     */
    private $idPromocion;

    /**
     * @var \AppBundle\Entity\ProgramaDocente
     *
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\ProgramaDocente")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_programa_docente", referencedColumnName="id")
     * })
     */
    private $idProgramaDocente;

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
     * Get id
     *
     * @return integer
     */
    public function getId()
    {
        return $this->id;
    }

    /**
     * Set anioPublicacion
     *
     * @param string $anioPublicacion
     *
     * @return Convocatoria
     */
    public function setAnioPublicacion($anioPublicacion)
    {
        $this->anioPublicacion = $anioPublicacion;
    
        return $this;
    }

    /**
     * Get anioPublicacion
     *
     * @return string
     */
    public function getAnioPublicacion()
    {
        return $this->anioPublicacion;
    }

    /**
     * Set cierre
     *
     * @param \DateTime $cierre
     *
     * @return Convocatoria
     */
    public function setCierre($cierre)
    {
        $this->cierre = $cierre;
    
        return $this;
    }

    /**
     * Get cierre
     *
     * @return \DateTime
     */
    public function getCierre()
    {
        return $this->cierre;
    }

    /**
     * Set maximaInscipcion
     *
     * @param \DateTime $maximaInscipcion
     *
     * @return Convocatoria
     */
    public function setMaximaInscipcion($maximaInscipcion)
    {
        $this->maximaInscipcion = $maximaInscipcion;
    
        return $this;
    }

    /**
     * Get maximaInscipcion
     *
     * @return \DateTime
     */
    public function getMaximaInscipcion()
    {
        return $this->maximaInscipcion;
    }

    /**
     * Set cupoMaximo
     *
     * @param integer $cupoMaximo
     *
     * @return Convocatoria
     */
    public function setCupoMaximo($cupoMaximo)
    {
        $this->cupoMaximo = $cupoMaximo;
    
        return $this;
    }

    /**
     * Get cupoMaximo
     *
     * @return integer
     */
    public function getCupoMaximo()
    {
        return $this->cupoMaximo;
    }

    /**
     * Set url
     *
     * @param string $url
     *
     * @return Convocatoria
     */
    public function setUrl($url)
    {
        $this->url = $url;
    
        return $this;
    }

    /**
     * Get url
     *
     * @return string
     */
    public function getUrl()
    {
        return $this->url;
    }

    /**
     * Set fechaResultadosPrimera
     *
     * @param \DateTime $fechaResultadosPrimera
     *
     * @return Convocatoria
     */
    public function setFechaResultadosPrimera($fechaResultadosPrimera)
    {
        $this->fechaResultadosPrimera = $fechaResultadosPrimera;
    
        return $this;
    }

    /**
     * Get fechaResultadosPrimera
     *
     * @return \DateTime
     */
    public function getFechaResultadosPrimera()
    {
        return $this->fechaResultadosPrimera;
    }

    /**
     * Set fechaResultadosSegunda
     *
     * @param \DateTime $fechaResultadosSegunda
     *
     * @return Convocatoria
     */
    public function setFechaResultadosSegunda($fechaResultadosSegunda)
    {
        $this->fechaResultadosSegunda = $fechaResultadosSegunda;
    
        return $this;
    }

    /**
     * Get fechaResultadosSegunda
     *
     * @return \DateTime
     */
    public function getFechaResultadosSegunda()
    {
        return $this->fechaResultadosSegunda;
    }

    /**
     * Set fechaPublicacionResultados
     *
     * @param \DateTime $fechaPublicacionResultados
     *
     * @return Convocatoria
     */
    public function setFechaPublicacionResultados($fechaPublicacionResultados)
    {
        $this->fechaPublicacionResultados = $fechaPublicacionResultados;
    
        return $this;
    }

    /**
     * Get fechaPublicacionResultados
     *
     * @return \DateTime
     */
    public function getFechaPublicacionResultados()
    {
        return $this->fechaPublicacionResultados;
    }

    /**
     * Set ultimaActualizacion
     *
     * @param \DateTime $ultimaActualizacion
     *
     * @return Convocatoria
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
     * Set idPromocion
     *
     * @param \AppBundle\Entity\Promociones $idPromocion
     *
     * @return Convocatoria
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
     * Set idProgramaDocente
     *
     * @param \AppBundle\Entity\ProgramaDocente $idProgramaDocente
     *
     * @return Convocatoria
     */
    public function setIdProgramaDocente(\AppBundle\Entity\ProgramaDocente $idProgramaDocente = null)
    {
        $this->idProgramaDocente = $idProgramaDocente;
    
        return $this;
    }

    /**
     * Get idProgramaDocente
     *
     * @return \AppBundle\Entity\ProgramaDocente
     */
    public function getIdProgramaDocente()
    {
        return $this->idProgramaDocente;
    }

    /**
     * Set idEstatus
     *
     * @param \AppBundle\Entity\CatEstatusCatalogos $idEstatus
     *
     * @return Convocatoria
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
}
