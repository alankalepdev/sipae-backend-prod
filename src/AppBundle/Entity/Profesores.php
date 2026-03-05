<?php

namespace AppBundle\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * Profesores
 *
 * @ORM\Table(name="profesores", indexes={@ORM\Index(name="IDX_29C62D8C50BDD1F3", columns={"id_estatus"}), @ORM\Index(name="IDX_29C62D8C57BB5014", columns={"id_clasificacion"}), @ORM\Index(name="IDX_29C62D8CFB0D0145", columns={"id_tipo"}), @ORM\Index(name="IDX_29C62D8CA7194A90", columns={"id_sexo"}), @ORM\Index(name="IDX_29C62D8CF8427894", columns={"id_sni"}), @ORM\Index(name="IDX_29C62D8C782C4DAA", columns={"id_grado_academico"}), @ORM\Index(name="IDX_29C62D8CD7E358F6", columns={"id_estado_civil"}), @ORM\Index(name="IDX_29C62D8C24E6A5FD", columns={"id_tipo_tiempo_trabajo"}), @ORM\Index(name="IDX_29C62D8CE7A9674", columns={"id_clasificacion_especifica"}), @ORM\Index(name="IDX_29C62D8CF57D32FD", columns={"id_pais"}), @ORM\Index(name="IDX_29C62D8C29C56C91", columns={"id_entidad_federativa"}), @ORM\Index(name="IDX_29C62D8CFCF8192D", columns={"id_usuario"})})
 * @ORM\Entity
 */
class Profesores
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
     * @ORM\Column(name="nombre", type="string", length=50, nullable=false)
     */
    private $nombre;

    /**
     * @var string
     *
     * @ORM\Column(name="telefono", type="string", length=50, nullable=true)
     */
    private $telefono;

    /**
     * @var string
     *
     * @ORM\Column(name="email", type="string", length=50, nullable=true)
     */
    private $email;

    /**
     * @var string
     *
     * @ORM\Column(name="celular", type="string", length=50, nullable=true)
     */
    private $celular;

    /**
     * @var string
     *
     * @ORM\Column(name="datos_academicos", type="string", length=255, nullable=true)
     */
    private $datosAcademicos;

    /**
     * @var string
     *
     * @ORM\Column(name="experiencia", type="string", length=255, nullable=true)
     */
    private $experiencia;

    /**
     * @var string
     *
     * @ORM\Column(name="fecha_nacimiento", type="string", length=50, nullable=true)
     */
    private $fechaNacimiento;

    /**
     * @var string
     *
     * @ORM\Column(name="CURP", type="string", length=50, nullable=true)
     */
    private $curp;

    /**
     * @var string
     *
     * @ORM\Column(name="fecha_ingreso", type="string", length=50, nullable=true)
     */
    private $fechaIngreso;

    /**
     * @var boolean
     *
     * @ORM\Column(name="activo", type="boolean", nullable=true)
     */
    private $activo;

    /**
     * @var string
     *
     * @ORM\Column(name="ciudad", type="string", length=50, nullable=true)
     */
    private $ciudad;

    /**
     * @var string
     *
     * @ORM\Column(name="municipio", type="string", length=50, nullable=true)
     */
    private $municipio;

    /**
     * @var string
     *
     * @ORM\Column(name="colonia", type="string", length=50, nullable=true)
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
     * @ORM\Column(name="num_exterior", type="string", length=50, nullable=true)
     */
    private $numExterior;

    /**
     * @var string
     *
     * @ORM\Column(name="num_interior", type="string", length=50, nullable=true)
     */
    private $numInterior;

    /**
     * @var string
     *
     * @ORM\Column(name="primer_apellido", type="string", length=50, nullable=false)
     */
    private $primerApellido;

    /**
     * @var string
     *
     * @ORM\Column(name="segundo_apellido", type="string", length=50, nullable=true)
     */
    private $segundoApellido;

    /**
     * @var boolean
     *
     * @ORM\Column(name="discapacidad", type="boolean", nullable=false)
     */
    private $discapacidad;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="ultima_actualizacion", type="datetime", nullable=false)
     */
    private $ultimaActualizacion;

    /**
     * @var string
     *
     * @ORM\Column(name="lugar_nacimiento", type="string", length=50, nullable=true)
     */
    private $lugarNacimiento;

    /**
     * @var \AppBundle\Entity\CatTipoTiempo
     *
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\CatTipoTiempo")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_tipo_tiempo_trabajo", referencedColumnName="id")
     * })
     */
    private $idTipoTiempoTrabajo;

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
     * @var \AppBundle\Entity\CatClasificacionProfesor
     *
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\CatClasificacionProfesor")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_clasificacion", referencedColumnName="id")
     * })
     */
    private $idClasificacion;

    /**
     * @var \AppBundle\Entity\CatTipoProfesor
     *
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\CatTipoProfesor")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_tipo", referencedColumnName="id")
     * })
     */
    private $idTipo;

    /**
     * @var \AppBundle\Entity\CatSexo
     *
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\CatSexo")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_sexo", referencedColumnName="id")
     * })
     */
    private $idSexo;

    /**
     * @var \AppBundle\Entity\CatSni
     *
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\CatSni")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_sni", referencedColumnName="id")
     * })
     */
    private $idSni;

    /**
     * @var \AppBundle\Entity\CatGradoAcademico
     *
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\CatGradoAcademico")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_grado_academico", referencedColumnName="id")
     * })
     */
    private $idGradoAcademico;

    /**
     * @var \AppBundle\Entity\CatEstadoCivil
     *
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\CatEstadoCivil")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_estado_civil", referencedColumnName="id")
     * })
     */
    private $idEstadoCivil;

    /**
     * @var \AppBundle\Entity\CatClasificacionEspecificaProfesor
     *
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\CatClasificacionEspecificaProfesor")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_clasificacion_especifica", referencedColumnName="id")
     * })
     */
    private $idClasificacionEspecifica;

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
     * @var \AppBundle\Entity\CatEntidadFederativa
     *
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\CatEntidadFederativa")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_entidad_federativa", referencedColumnName="id")
     * })
     */
    private $idEntidadFederativa;

    /**
     * @var \AppBundle\Entity\Usuarios
     *
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\Usuarios")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_usuario", referencedColumnName="id")
     * })
     */
    private $idUsuario;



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
     * Set nombre
     *
     * @param string $nombre
     *
     * @return Profesores
     */
    public function setNombre($nombre)
    {
        $this->nombre = $nombre;
    
        return $this;
    }

    /**
     * Get nombre
     *
     * @return string
     */
    public function getNombre()
    {
        return $this->nombre;
    }

    /**
     * Set telefono
     *
     * @param string $telefono
     *
     * @return Profesores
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
     * Set email
     *
     * @param string $email
     *
     * @return Profesores
     */
    public function setEmail($email)
    {
        $this->email = $email;
    
        return $this;
    }

    /**
     * Get email
     *
     * @return string
     */
    public function getEmail()
    {
        return $this->email;
    }

    /**
     * Set celular
     *
     * @param string $celular
     *
     * @return Profesores
     */
    public function setCelular($celular)
    {
        $this->celular = $celular;
    
        return $this;
    }

    /**
     * Get celular
     *
     * @return string
     */
    public function getCelular()
    {
        return $this->celular;
    }

    /**
     * Set datosAcademicos
     *
     * @param string $datosAcademicos
     *
     * @return Profesores
     */
    public function setDatosAcademicos($datosAcademicos)
    {
        $this->datosAcademicos = $datosAcademicos;
    
        return $this;
    }

    /**
     * Get datosAcademicos
     *
     * @return string
     */
    public function getDatosAcademicos()
    {
        return $this->datosAcademicos;
    }

    /**
     * Set experiencia
     *
     * @param string $experiencia
     *
     * @return Profesores
     */
    public function setExperiencia($experiencia)
    {
        $this->experiencia = $experiencia;
    
        return $this;
    }

    /**
     * Get experiencia
     *
     * @return string
     */
    public function getExperiencia()
    {
        return $this->experiencia;
    }

    /**
     * Set fechaNacimiento
     *
     * @param string $fechaNacimiento
     *
     * @return Profesores
     */
    public function setFechaNacimiento($fechaNacimiento)
    {
        $this->fechaNacimiento = $fechaNacimiento;
    
        return $this;
    }

    /**
     * Get fechaNacimiento
     *
     * @return string
     */
    public function getFechaNacimiento()
    {
        return $this->fechaNacimiento;
    }

    /**
     * Set curp
     *
     * @param string $curp
     *
     * @return Profesores
     */
    public function setCurp($curp)
    {
        $this->curp = $curp;
    
        return $this;
    }

    /**
     * Get curp
     *
     * @return string
     */
    public function getCurp()
    {
        return $this->curp;
    }

    /**
     * Set fechaIngreso
     *
     * @param string $fechaIngreso
     *
     * @return Profesores
     */
    public function setFechaIngreso($fechaIngreso)
    {
        $this->fechaIngreso = $fechaIngreso;
    
        return $this;
    }

    /**
     * Get fechaIngreso
     *
     * @return string
     */
    public function getFechaIngreso()
    {
        return $this->fechaIngreso;
    }

    /**
     * Set activo
     *
     * @param boolean $activo
     *
     * @return Profesores
     */
    public function setActivo($activo)
    {
        $this->activo = $activo;
    
        return $this;
    }

    /**
     * Get activo
     *
     * @return boolean
     */
    public function getActivo()
    {
        return $this->activo;
    }

    /**
     * Set ciudad
     *
     * @param string $ciudad
     *
     * @return Profesores
     */
    public function setCiudad($ciudad)
    {
        $this->ciudad = $ciudad;
    
        return $this;
    }

    /**
     * Get ciudad
     *
     * @return string
     */
    public function getCiudad()
    {
        return $this->ciudad;
    }

    /**
     * Set municipio
     *
     * @param string $municipio
     *
     * @return Profesores
     */
    public function setMunicipio($municipio)
    {
        $this->municipio = $municipio;
    
        return $this;
    }

    /**
     * Get municipio
     *
     * @return string
     */
    public function getMunicipio()
    {
        return $this->municipio;
    }

    /**
     * Set colonia
     *
     * @param string $colonia
     *
     * @return Profesores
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
     * @return Profesores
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
     * Set numExterior
     *
     * @param string $numExterior
     *
     * @return Profesores
     */
    public function setNumExterior($numExterior)
    {
        $this->numExterior = $numExterior;
    
        return $this;
    }

    /**
     * Get numExterior
     *
     * @return string
     */
    public function getNumExterior()
    {
        return $this->numExterior;
    }

    /**
     * Set numInterior
     *
     * @param string $numInterior
     *
     * @return Profesores
     */
    public function setNumInterior($numInterior)
    {
        $this->numInterior = $numInterior;
    
        return $this;
    }

    /**
     * Get numInterior
     *
     * @return string
     */
    public function getNumInterior()
    {
        return $this->numInterior;
    }

    /**
     * Set primerApellido
     *
     * @param string $primerApellido
     *
     * @return Profesores
     */
    public function setPrimerApellido($primerApellido)
    {
        $this->primerApellido = $primerApellido;
    
        return $this;
    }

    /**
     * Get primerApellido
     *
     * @return string
     */
    public function getPrimerApellido()
    {
        return $this->primerApellido;
    }

    /**
     * Set segundoApellido
     *
     * @param string $segundoApellido
     *
     * @return Profesores
     */
    public function setSegundoApellido($segundoApellido)
    {
        $this->segundoApellido = $segundoApellido;
    
        return $this;
    }

    /**
     * Get segundoApellido
     *
     * @return string
     */
    public function getSegundoApellido()
    {
        return $this->segundoApellido;
    }

    /**
     * Set discapacidad
     *
     * @param boolean $discapacidad
     *
     * @return Profesores
     */
    public function setDiscapacidad($discapacidad)
    {
        $this->discapacidad = $discapacidad;
    
        return $this;
    }

    /**
     * Get discapacidad
     *
     * @return boolean
     */
    public function getDiscapacidad()
    {
        return $this->discapacidad;
    }

    /**
     * Set ultimaActualizacion
     *
     * @param \DateTime $ultimaActualizacion
     *
     * @return Profesores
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
     * Set lugarNacimiento
     *
     * @param string $lugarNacimiento
     *
     * @return Profesores
     */
    public function setLugarNacimiento($lugarNacimiento)
    {
        $this->lugarNacimiento = $lugarNacimiento;
    
        return $this;
    }

    /**
     * Get lugarNacimiento
     *
     * @return string
     */
    public function getLugarNacimiento()
    {
        return $this->lugarNacimiento;
    }

    /**
     * Set idTipoTiempoTrabajo
     *
     * @param \AppBundle\Entity\CatTipoTiempo $idTipoTiempoTrabajo
     *
     * @return Profesores
     */
    public function setIdTipoTiempoTrabajo(\AppBundle\Entity\CatTipoTiempo $idTipoTiempoTrabajo = null)
    {
        $this->idTipoTiempoTrabajo = $idTipoTiempoTrabajo;
    
        return $this;
    }

    /**
     * Get idTipoTiempoTrabajo
     *
     * @return \AppBundle\Entity\CatTipoTiempo
     */
    public function getIdTipoTiempoTrabajo()
    {
        return $this->idTipoTiempoTrabajo;
    }

    /**
     * Set idEstatus
     *
     * @param \AppBundle\Entity\CatEstatusCatalogos $idEstatus
     *
     * @return Profesores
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
     * Set idClasificacion
     *
     * @param \AppBundle\Entity\CatClasificacionProfesor $idClasificacion
     *
     * @return Profesores
     */
    public function setIdClasificacion(\AppBundle\Entity\CatClasificacionProfesor $idClasificacion = null)
    {
        $this->idClasificacion = $idClasificacion;
    
        return $this;
    }

    /**
     * Get idClasificacion
     *
     * @return \AppBundle\Entity\CatClasificacionProfesor
     */
    public function getIdClasificacion()
    {
        return $this->idClasificacion;
    }

    /**
     * Set idTipo
     *
     * @param \AppBundle\Entity\CatTipoProfesor $idTipo
     *
     * @return Profesores
     */
    public function setIdTipo(\AppBundle\Entity\CatTipoProfesor $idTipo = null)
    {
        $this->idTipo = $idTipo;
    
        return $this;
    }

    /**
     * Get idTipo
     *
     * @return \AppBundle\Entity\CatTipoProfesor
     */
    public function getIdTipo()
    {
        return $this->idTipo;
    }

    /**
     * Set idSexo
     *
     * @param \AppBundle\Entity\CatSexo $idSexo
     *
     * @return Profesores
     */
    public function setIdSexo(\AppBundle\Entity\CatSexo $idSexo = null)
    {
        $this->idSexo = $idSexo;
    
        return $this;
    }

    /**
     * Get idSexo
     *
     * @return \AppBundle\Entity\CatSexo
     */
    public function getIdSexo()
    {
        return $this->idSexo;
    }

    /**
     * Set idSni
     *
     * @param \AppBundle\Entity\CatSni $idSni
     *
     * @return Profesores
     */
    public function setIdSni(\AppBundle\Entity\CatSni $idSni = null)
    {
        $this->idSni = $idSni;
    
        return $this;
    }

    /**
     * Get idSni
     *
     * @return \AppBundle\Entity\CatSni
     */
    public function getIdSni()
    {
        return $this->idSni;
    }

    /**
     * Set idGradoAcademico
     *
     * @param \AppBundle\Entity\CatGradoAcademico $idGradoAcademico
     *
     * @return Profesores
     */
    public function setIdGradoAcademico(\AppBundle\Entity\CatGradoAcademico $idGradoAcademico = null)
    {
        $this->idGradoAcademico = $idGradoAcademico;
    
        return $this;
    }

    /**
     * Get idGradoAcademico
     *
     * @return \AppBundle\Entity\CatGradoAcademico
     */
    public function getIdGradoAcademico()
    {
        return $this->idGradoAcademico;
    }

    /**
     * Set idEstadoCivil
     *
     * @param \AppBundle\Entity\CatEstadoCivil $idEstadoCivil
     *
     * @return Profesores
     */
    public function setIdEstadoCivil(\AppBundle\Entity\CatEstadoCivil $idEstadoCivil = null)
    {
        $this->idEstadoCivil = $idEstadoCivil;
    
        return $this;
    }

    /**
     * Get idEstadoCivil
     *
     * @return \AppBundle\Entity\CatEstadoCivil
     */
    public function getIdEstadoCivil()
    {
        return $this->idEstadoCivil;
    }

    /**
     * Set idClasificacionEspecifica
     *
     * @param \AppBundle\Entity\CatClasificacionEspecificaProfesor $idClasificacionEspecifica
     *
     * @return Profesores
     */
    public function setIdClasificacionEspecifica(\AppBundle\Entity\CatClasificacionEspecificaProfesor $idClasificacionEspecifica = null)
    {
        $this->idClasificacionEspecifica = $idClasificacionEspecifica;
    
        return $this;
    }

    /**
     * Get idClasificacionEspecifica
     *
     * @return \AppBundle\Entity\CatClasificacionEspecificaProfesor
     */
    public function getIdClasificacionEspecifica()
    {
        return $this->idClasificacionEspecifica;
    }

    /**
     * Set idPais
     *
     * @param \AppBundle\Entity\CatPaises $idPais
     *
     * @return Profesores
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
     * Set idEntidadFederativa
     *
     * @param \AppBundle\Entity\CatEntidadFederativa $idEntidadFederativa
     *
     * @return Profesores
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
     * Set idUsuario
     *
     * @param \AppBundle\Entity\Usuarios $idUsuario
     *
     * @return Profesores
     */
    public function setIdUsuario(\AppBundle\Entity\Usuarios $idUsuario = null)
    {
        $this->idUsuario = $idUsuario;

        return $this;
    }

    /**
     * Get idUsuario
     *
     * @return \AppBundle\Entity\Usuarios
     */
    public function getIdUsuario()
    {
        return $this->idUsuario;
    }
    public function getNombreCompleto()
    {
        return $this->nombre.' '.$this->primerApellido.' '.$this->segundoApellido;
    }
}
