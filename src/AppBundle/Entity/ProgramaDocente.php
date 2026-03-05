<?php

namespace AppBundle\Entity;

use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\ORM\Mapping as ORM;
use Doctrine\ORM\Mapping\OneToMany;

/**
 * ProgramaDocente
 *
 * @ORM\Table(name="programa_docente", indexes={@ORM\Index(name="IDX_EE11C9AC921839FD", columns={"id_nivel_estudios"}), @ORM\Index(name="IDX_EE11C9AC50BDD1F3", columns={"id_estatus"}), @ORM\Index(name="IDX_EE11C9AC50BDD1T5", columns={"id_archivo_credencial_frontal"}), @ORM\Index(name="IDX_EE11C9AC50BDD1T6", columns={"id_archivo_credencial_reversa"})})
 * @ORM\Entity(repositoryClass="AppBundle\Repository\ProgramaDocenteRepository")
 */
class ProgramaDocente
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
     * @ORM\Column(name="abreviatura", type="string", length=50, nullable=false)
     */
    private $abreviatura;

    /**
     * @var string
     *
     * @ORM\Column(name="nomenclatura", type="string", length=50, nullable=true)
     */
    private $nomenclatura;

    /**
     * @var string
     *
     * @ORM\Column(name="descripcion", type="string", length=500, nullable=false)
     */
    private $descripcion;

    /**
     * @var string
     *
     * @ORM\Column(name="consecutivo", type="string", length=50, nullable=false)
     */
    private $consecutivo;

    /**
     * @var string
     *
     * @ORM\Column(name="clave_dgp", type="string", length=50, nullable=false)
     */
    private $claveDgp;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="mes_anio_primer_periodo", type="datetime", nullable=false)
     */
    private $mesAnioPrimerPeriodo;

    /**
     * @var string
     *
     * @ORM\Column(name="campus", type="string", length=50, nullable=false)
     */
    private $campus;

    /**
     * @var string
     *
     * @ORM\Column(name="modalidad", type="string", length=50, nullable=false)
     */
    private $modalidad;

    /**
     * @var string
     *
     * @ORM\Column(name="numero_registro_sege", type="string", length=50, nullable=false)
     */
    private $numeroRegistroSege;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="fecha_registro_pnpc", type="datetime", nullable=false)
     */
    private $fechaRegistroPnpc;

    /**
     * @var string
     *
     * @ORM\Column(name="numero_referencia_pnpc", type="string", length=50, nullable=false)
     */
    private $numeroReferenciaPnpc;

    /**
     * @var boolean
     *
     * @ORM\Column(name="requiere_pago", type="boolean", nullable=false)
     */
    private $requierePago;

    /**
     * @var string
     *
     * @ORM\Column(name="color_rgb", type="string", length=50, nullable=false)
     */
    private $colorRgb;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="ultima_actualizacion", type="datetime", nullable=false)
     */
    private $ultimaActualizacion;

    /**
     * @var \AppBundle\Entity\NivelEstudios
     *
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\NivelEstudios")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_nivel_estudios", referencedColumnName="id")
     * })
     */
    private $idNivelEstudios;

    /**
     * @var \AppBundle\Entity\Archivos
     *
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\Archivos")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_archivo_credencial_frontal", referencedColumnName="id")
     * })
     */
    private $idArchivoCredencialFrontal;

    /**
     * @var \AppBundle\Entity\Archivos
     *
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\Archivos")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_archivo_credencial_reversa", referencedColumnName="id")
     * })
     */
    private $idArchivoCredencialReversa;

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
     * One Product has Many Features.
     * @OneToMany(targetEntity="Usuarios", mappedBy="idProgramaDocente", fetch="LAZY")
     */
    private $usuarios;


    public function __construct() {
        $this->usuarios = new ArrayCollection();
    }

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
     * Set abreviatura
     *
     * @param string $abreviatura
     *
     * @return ProgramaDocente
     */
    public function setAbreviatura($abreviatura)
    {
        $this->abreviatura = $abreviatura;
    
        return $this;
    }

    /**
     * Get abreviatura
     *
     * @return string
     */
    public function getAbreviatura()
    {
        return $this->abreviatura;
    }

    /**
     * Set nomenclatura
     *
     * @param string $nomenclatura
     *
     * @return ProgramaDocente
     */
    public function setNomenclatura($nomenclatura)
    {
        $this->nomenclatura = $nomenclatura;
    
        return $this;
    }

    /**
     * Get nomenclatura
     *
     * @return string
     */
    public function getNomenclatura()
    {
        return $this->nomenclatura;
    }

    /**
     * Set descripcion
     *
     * @param string $descripcion
     *
     * @return ProgramaDocente
     */
    public function setDescripcion($descripcion)
    {
        $this->descripcion = $descripcion;
    
        return $this;
    }

    /**
     * Get descripcion
     *
     * @return string
     */
    public function getDescripcion()
    {
        return $this->descripcion;
    }

    /**
     * Set consecutivo
     *
     * @param string $consecutivo
     *
     * @return ProgramaDocente
     */
    public function setConsecutivo($consecutivo)
    {
        $this->consecutivo = $consecutivo;
    
        return $this;
    }

    /**
     * Get consecutivo
     *
     * @return string
     */
    public function getConsecutivo()
    {
        return $this->consecutivo;
    }

    /**
     * Set claveDgp
     *
     * @param string $claveDgp
     *
     * @return ProgramaDocente
     */
    public function setClaveDgp($claveDgp)
    {
        $this->claveDgp = $claveDgp;
    
        return $this;
    }

    /**
     * Get claveDgp
     *
     * @return string
     */
    public function getClaveDgp()
    {
        return $this->claveDgp;
    }

    /**
     * Set mesAnioPrimerPeriodo
     *
     * @param \DateTime $mesAnioPrimerPeriodo
     *
     * @return ProgramaDocente
     */
    public function setMesAnioPrimerPeriodo($mesAnioPrimerPeriodo)
    {
        $this->mesAnioPrimerPeriodo = $mesAnioPrimerPeriodo;
    
        return $this;
    }

    /**
     * Get mesAnioPrimerPeriodo
     *
     * @return \DateTime
     */
    public function getMesAnioPrimerPeriodo()
    {
        return $this->mesAnioPrimerPeriodo;
    }

    /**
     * Set campus
     *
     * @param string $campus
     *
     * @return ProgramaDocente
     */
    public function setCampus($campus)
    {
        $this->campus = $campus;
    
        return $this;
    }

    /**
     * Get campus
     *
     * @return string
     */
    public function getCampus()
    {
        return $this->campus;
    }

    /**
     * Set modalidad
     *
     * @param string $modalidad
     *
     * @return ProgramaDocente
     */
    public function setModalidad($modalidad)
    {
        $this->modalidad = $modalidad;
    
        return $this;
    }

    /**
     * Get modalidad
     *
     * @return string
     */
    public function getModalidad()
    {
        return $this->modalidad;
    }

    /**
     * Set numeroRegistroSege
     *
     * @param string $numeroRegistroSege
     *
     * @return ProgramaDocente
     */
    public function setNumeroRegistroSege($numeroRegistroSege)
    {
        $this->numeroRegistroSege = $numeroRegistroSege;
    
        return $this;
    }

    /**
     * Get numeroRegistroSege
     *
     * @return string
     */
    public function getNumeroRegistroSege()
    {
        return $this->numeroRegistroSege;
    }

    /**
     * Set fechaRegistroPnpc
     *
     * @param \DateTime $fechaRegistroPnpc
     *
     * @return ProgramaDocente
     */
    public function setFechaRegistroPnpc($fechaRegistroPnpc)
    {
        $this->fechaRegistroPnpc = $fechaRegistroPnpc;
    
        return $this;
    }

    /**
     * Get fechaRegistroPnpc
     *
     * @return \DateTime
     */
    public function getFechaRegistroPnpc()
    {
        return $this->fechaRegistroPnpc;
    }

    /**
     * Set numeroReferenciaPnpc
     *
     * @param string $numeroReferenciaPnpc
     *
     * @return ProgramaDocente
     */
    public function setNumeroReferenciaPnpc($numeroReferenciaPnpc)
    {
        $this->numeroReferenciaPnpc = $numeroReferenciaPnpc;
    
        return $this;
    }

    /**
     * Get numeroReferenciaPnpc
     *
     * @return string
     */
    public function getNumeroReferenciaPnpc()
    {
        return $this->numeroReferenciaPnpc;
    }

    /**
     * Set requierePago
     *
     * @param boolean $requierePago
     *
     * @return ProgramaDocente
     */
    public function setRequierePago($requierePago)
    {
        $this->requierePago = $requierePago;
    
        return $this;
    }

    /**
     * Get requierePago
     *
     * @return boolean
     */
    public function getRequierePago()
    {
        return $this->requierePago;
    }

    /**
     * Set colorRgb
     *
     * @param string $colorRgb
     *
     * @return ProgramaDocente
     */
    public function setColorRgb($colorRgb)
    {
        $this->colorRgb = $colorRgb;
    
        return $this;
    }

    /**
     * Get colorRgb
     *
     * @return string
     */
    public function getColorRgb()
    {
        return $this->colorRgb;
    }

    /**
     * Set ultimaActualizacion
     *
     * @param \DateTime $ultimaActualizacion
     *
     * @return ProgramaDocente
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
     * Set idNivelEstudios
     *
     * @param \AppBundle\Entity\NivelEstudios $idNivelEstudios
     *
     * @return ProgramaDocente
     */
    public function setIdNivelEstudios(\AppBundle\Entity\NivelEstudios $idNivelEstudios = null)
    {
        $this->idNivelEstudios = $idNivelEstudios;
    
        return $this;
    }

    /**
     * Get idNivelEstudios
     *
     * @return \AppBundle\Entity\NivelEstudios
     */
    public function getIdNivelEstudios()
    {
        return $this->idNivelEstudios;
    }


    /**
     * Set idArchivoCredencialFrontal
     *
     * @param \AppBundle\Entity\Archivos $idArchivoCredencialFrontal
     *
     * @return ProgramaDocente
     */
    public function setIdArchivoCredencialFrontal(\AppBundle\Entity\Archivos $idArchivoCredencialFrontal = null)
    {
        $this->idArchivoCredencialFrontal = $idArchivoCredencialFrontal;

        return $this;
    }

    /**
     * Get idArchivoCredencialFrontal
     *
     * @return \AppBundle\Entity\Archivos
     */
    public function getIdArchivoCredencialFrontal()
    {
        return $this->idArchivoCredencialFrontal;
    }

    /**
     * Set idArchivoCredencialReversa
     *
     * @param \AppBundle\Entity\Archivos $idArchivoCredencialReversa
     *
     * @return ProgramaDocente
     */
    public function setIdArchivoCredencialReversa(\AppBundle\Entity\Archivos $idArchivoCredencialReversa = null)
    {
        $this->idArchivoCredencialReversa = $idArchivoCredencialReversa;

        return $this;
    }

    /**
     * Get idArchivoCredencialReversa
     *
     * @return \AppBundle\Entity\Archivos
     */
    public function getIdArchivoCredencialReversa()
    {
        return $this->idArchivoCredencialReversa;
    }

    /**
     * Set idEstatus
     *
     * @param \AppBundle\Entity\CatEstatusCatalogos $idEstatus
     *
     * @return ProgramaDocente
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
