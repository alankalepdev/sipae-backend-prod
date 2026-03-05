<?php

namespace AppBundle\Entity;

use Doctrine\ORM\Mapping as ORM;
use JMS\Serializer\Annotation\MaxDepth;

/**
 * SolicitudServicio
 *
 * @ORM\Table(name="solicitud_servicio", indexes={@ORM\Index(name="IDX_511DD7EF9EB5BF7A", columns={"id_estudiante"}), @ORM\Index(name="IDX_511DD7EFF57D32FD", columns={"id_pais"}), @ORM\Index(name="IDX_511DD7EF29C56C91", columns={"id_entidad_federativa"}), @ORM\Index(name="IDX_511DD7EF50BDD1F3", columns={"id_estatus"}), @ORM\Index(name="IDX_511DD7EF7EAD49C7", columns={"id_municipio"}), @ORM\Index(name="IDX_511DD7EF7EAD49I5", columns={"id_sector"})})
 * @ORM\Entity
 */
class SolicitudServicio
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
     * @ORM\Column(name="institucion", type="string", length=2000, nullable=false)
     */
    private $institucion;

    /**
     * @var string
     *
     * @ORM\Column(name="calle_numero", type="string", length=500, nullable=false)
     */
    private $calleNumero;

    /**
     * @var string
     *
     * @ORM\Column(name="colonia", type="string", length=2000, nullable=true)
     */
    private $colonia;

    /**
     * @var string
     *
     * @ORM\Column(name="codigo_postal", type="string", length=50, nullable=true)
     */
    private $codigoPostal;

    /**
     * @var string
     *
     * @ORM\Column(name="telefono", type="string", length=50, nullable=true)
     */
    private $telefono;

    /**
     * @var string
     *
     * @ORM\Column(name="responsable", type="string", length=2000, nullable=false)
     */
    private $responsable;

    /**
     * @var string
     *
     * @ORM\Column(name="cargo", type="string", length=2000, nullable=false)
     */
    private $cargo;

    /**
     * @var boolean
     *
     * @ORM\Column(name="beca", type="boolean", nullable=false)
     */
    private $beca;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="fecha_inicio", type="datetime", nullable=false)
     */
    private $fechaInicio;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="fecha_fin", type="datetime", nullable=false)
     */
    private $fechaFin;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="fecha_solicitud", type="datetime", nullable=true)
     */
    private $fechaSolicitud;

    /**
     * @var string
     *
     * @ORM\Column(name="horario", type="string", length=500, nullable=false)
     */
    private $horario;

    /**
     * @var string
     *
     * @ORM\Column(name="dias", type="string", length=500, nullable=false)
     */
    private $dias;

    /**
     * @var string
     *
     * @ORM\Column(name="numero_horas", type="integer", nullable=true)
     */
    private $numeroHoras;

    /**
     * @var \AppBundle\Entity\Estudiantes
     * @MaxDepth(3)
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\Estudiantes")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_estudiante", referencedColumnName="id")
     * })
     */
    private $idEstudiante;

    /**
     * @var \AppBundle\Entity\CatPaises
     *
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\CatPaises")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_pais", referencedColumnName="id")
     * })
     */
    private $idPais;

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
     * @var \AppBundle\Entity\CatEntidadFederativa
     *
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\CatEntidadFederativa")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_entidad_federativa", referencedColumnName="id")
     * })
     */
    private $idEntidadFederativa;

    /**
     * @var \AppBundle\Entity\CatMunicipio
     *
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\CatMunicipio")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_municipio", referencedColumnName="id")
     * })
     */
    private $idMunicipio;

    /**
     * @var \AppBundle\Entity\CatSector
     *
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\CatSector")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_sector", referencedColumnName="id")
     * })
     */
    private $idSector;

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
     * Set institucion
     *
     * @param string $institucion
     *
     * @return SolicitudServicio
     */
    public function setInstitucion($institucion)
    {
        $this->institucion = $institucion;
    
        return $this;
    }

    /**
     * Get institucion
     *
     * @return string
     */
    public function getInstitucion()
    {
        return $this->institucion;
    }

    /**
     * Set calleNumero
     *
     * @param string $calleNumero
     *
     * @return SolicitudServicio
     */
    public function setCalleNumero($calleNumero)
    {
        $this->calleNumero = $calleNumero;
    
        return $this;
    }

    /**
     * Get calleNumero
     *
     * @return string
     */
    public function getCalleNumero()
    {
        return $this->calleNumero;
    }

    /**
     * Set colonia
     *
     * @param string $colonia
     *
     * @return SolicitudServicio
     */
    public function setColonia($colonia)
    {
        $this->colonia = $colonia;
    
        return $this;
    }

    /**
     * Get colonia
     *
     * @return string
     */
    public function getColonia()
    {
        return $this->colonia;
    }

    /**
     * Set codigoPostal
     *
     * @param string $codigoPostal
     *
     * @return SolicitudServicio
     */
    public function setCodigoPostal($codigoPostal)
    {
        $this->codigoPostal = $codigoPostal;
    
        return $this;
    }

    /**
     * Get codigoPostal
     *
     * @return string
     */
    public function getCodigoPostal()
    {
        return $this->codigoPostal;
    }

    /**
     * Set telefono
     *
     * @param string $telefono
     *
     * @return SolicitudServicio
     */
    public function setTelefono($telefono)
    {
        $this->telefono = $telefono;
    
        return $this;
    }

    /**
     * Get telefono
     *
     * @return string
     */
    public function getTelefono()
    {
        return $this->telefono;
    }

    /**
     * Set responsable
     *
     * @param string $responsable
     *
     * @return SolicitudServicio
     */
    public function setResponsable($responsable)
    {
        $this->responsable = $responsable;
    
        return $this;
    }

    /**
     * Get responsable
     *
     * @return string
     */
    public function getResponsable()
    {
        return $this->responsable;
    }

    /**
     * Set cargo
     *
     * @param string $cargo
     *
     * @return SolicitudServicio
     */
    public function setCargo($cargo)
    {
        $this->cargo = $cargo;
    
        return $this;
    }

    /**
     * Get cargo
     *
     * @return string
     */
    public function getCargo()
    {
        return $this->cargo;
    }

    /**
     * Set beca
     *
     * @param boolean $beca
     *
     * @return SolicitudServicio
     */
    public function setBeca($beca)
    {
        $this->beca = $beca;
    
        return $this;
    }

    /**
     * Get beca
     *
     * @return boolean
     */
    public function getBeca()
    {
        return $this->beca;
    }

    /**
     * Set fechaInicio
     *
     * @param \DateTime $fechaInicio
     *
     * @return SolicitudServicio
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
     * @return SolicitudServicio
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
     * Set fechaSolicitud
     *
     * @param \DateTime $fechaSolicitud
     *
     * @return SolicitudServicio
     */
    public function setFechaSolicitud($fechaSolicitud)
    {
        $this->fechaSolicitud = $fechaSolicitud;

        return $this;
    }

    /**
     * Get fechaSolicitud
     *
     * @return \DateTime
     */
    public function getFechaSolicitud()
    {
        return $this->fechaSolicitud;
    }

    /**
     * Set horario
     *
     * @param string $horario
     *
     * @return SolicitudServicio
     */
    public function setHorario($horario)
    {
        $this->horario = $horario;
    
        return $this;
    }

    /**
     * Get horario
     *
     * @return string
     */
    public function getHorario()
    {
        return $this->horario;
    }

    /**
     * Set dias
     *
     * @param string $dias
     *
     * @return SolicitudServicio
     */
    public function setDias($dias)
    {
        $this->dias = $dias;
    
        return $this;
    }

    /**
     * Get dias
     *
     * @return string
     */
    public function getDias()
    {
        return $this->dias;
    }

    /**
     * Set idEstudiante
     *
     * @param \AppBundle\Entity\Estudiantes $idEstudiante
     *
     * @return SolicitudServicio
     */
    public function setIdEstudiante(\AppBundle\Entity\Estudiantes $idEstudiante = null)
    {
        $this->idEstudiante = $idEstudiante;
    
        return $this;
    }

    /**
     * Get idEstudiante
     *
     * @return \AppBundle\Entity\Estudiantes
     */
    public function getIdEstudiante()
    {
        return $this->idEstudiante;
    }

    /**
     * Set idPais
     *
     * @param \AppBundle\Entity\CatPaises $idPais
     *
     * @return SolicitudServicio
     */
    public function setIdPais(\AppBundle\Entity\CatPaises $idPais = null)
    {
        $this->idPais = $idPais;
    
        return $this;
    }

    /**
     * Get idPais
     *
     * @return \AppBundle\Entity\CatPaises
     */
    public function getIdPais()
    {
        return $this->idPais;
    }

    /**
     * Set idEstatus
     *
     * @param \AppBundle\Entity\CatEstatusCatalogos $idEstatus
     *
     * @return SolicitudServicio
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
     * Set idEntidadFederativa
     *
     * @param \AppBundle\Entity\CatEntidadFederativa $idEntidadFederativa
     *
     * @return SolicitudServicio
     */
    public function setIdEntidadFederativa(\AppBundle\Entity\CatEntidadFederativa $idEntidadFederativa = null)
    {
        $this->idEntidadFederativa = $idEntidadFederativa;
    
        return $this;
    }

    /**
     * Get idEntidadFederativa
     *
     * @return \AppBundle\Entity\CatEntidadFederativa
     */
    public function getIdEntidadFederativa()
    {
        return $this->idEntidadFederativa;
    }

    /**
     * Set idMunicipio
     *
     * @param \AppBundle\Entity\CatMunicipio $idMunicipio
     *
     * @return SolicitudServicio
     */
    public function setIdMunicipio(\AppBundle\Entity\CatMunicipio $idMunicipio = null)
    {
        $this->idMunicipio = $idMunicipio;
    
        return $this;
    }

    /**
     * Get idMunicipio
     *
     * @return \AppBundle\Entity\CatMunicipio
     */
    public function getIdMunicipio()
    {
        return $this->idMunicipio;
    }


    /**
     * Set idSector
     *
     * @param \AppBundle\Entity\CatSector $idSector
     *
     * @return SolicitudServicio
     */
    public function setIdSector($idSector)
    {
        $this->idSector = $idSector;
    }

    /**
     * Get idSector
     *
     * @return \AppBundle\Entity\CatSector
     */
    public function getIdSector()
    {
        return $this->idSector;
    }

    /**
     * Set numeroHoras
     *
     * @param integer $numeroHoras
     *
     * @return SolicitudServicio
     */
    public function setNumeroHoras($numeroHoras)
    {
        $this->numeroHoras = $numeroHoras;

        return $this;
    }

    /**
     * Get numeroHoras
     *
     * @return integer
     */
    public function getNumeroHoras()
    {
        return $this->numeroHoras;
    }

    /**
     * Set ultimaActualizacion
     *
     * @param \DateTime $ultimaActualizacion
     *
     * @return SolicitudServicio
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
