<?php

namespace AppBundle\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * DatosPersonales
 *
 * @ORM\Table(name="datos_personales", indexes={@ORM\Index(name="IDX_87E52940B0DC2AB1", columns={"id_nacionalidad"}), @ORM\Index(name="IDX_87E529403216DA00", columns={"id_nacionalidad_padre_madre"}), @ORM\Index(name="IDX_87E52940A7194A90", columns={"id_sexo"}), @ORM\Index(name="IDX_87E52940D7E358F6", columns={"id_estado_civil"}), @ORM\Index(name="IDX_87E52940D7E358F7", columns={"id_pais_origen"})})
 * @ORM\Entity
 */
class DatosPersonales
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
     * @var integer
     *
     * @ORM\Column(name="edad", type="integer", nullable=true)
     */
    private $edad;

    /**
     * @var string
     *
     * @ORM\Column(name="curp", type="string", length=50, nullable=true)
     */
    private $curp;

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
     * @var \DateTime
     *
     * @ORM\Column(name="fecha_nacimiento", type="datetime", nullable=true)
     */
    private $fechaNacimiento;

    /**
     * @var string
     *
     * @ORM\Column(name="num_id", type="string", length=50, nullable=true)
     */
    private $numId;

    /**
     * @var string
     *
     * @ORM\Column(name="lugar_nacimiento", type="string", length=50, nullable=true)
     */
    private $lugarNacimiento;

    /**
     * @var integer
     *
     * @ORM\Column(name="numero_hijos", type="integer", nullable=true)
     */
    private $numeroHijos;

    /**
     * @var string
     *
     * @ORM\Column(name="celular", type="string", length=50, nullable=true)
     */
    private $celular;

    /**
     * @var string
     *
     * @ORM\Column(name="oficina", type="string", length=50, nullable=true)
     */
    private $oficina;

    /**
     * @var string
     *
     * @ORM\Column(name="email", type="string", length=50, nullable=true)
     */
    private $email;

    /**
     * @var string
     *
     * @ORM\Column(name="discapacidad", type="string", length=100, nullable=true)
     */
    private $discapacidad;

    /**
     * @var string
     *
     * @ORM\Column(name="rfc", type="string", length=100, nullable=true)
     */
    private $rfc;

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
     * @var \AppBundle\Entity\CatEstadoCivil
     *
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\CatEstadoCivil")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_estado_civil", referencedColumnName="id")
     * })
     */
    private $idEstadoCivil;

    /**
     * @var \AppBundle\Entity\CatNacionalidad
     *
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\CatNacionalidad")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_nacionalidad", referencedColumnName="id")
     * })
     */
    private $idNacionalidad;

    /**
     * @var \AppBundle\Entity\CatNacionalidad
     *
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\CatNacionalidad")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_nacionalidad_padre_madre", referencedColumnName="id")
     * })
     */
    private $idNacionalidadPadreMadre;

    /**
     * @var \AppBundle\Entity\CatPaises
     *
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\CatPaises")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_pais_origen", referencedColumnName="id")
     * })
     */
    private $idPaisOrigen;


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
     * @return DatosPersonales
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
     * Set edad
     *
     * @param integer $edad
     *
     * @return DatosPersonales
     */
    public function setEdad($edad)
    {
        $this->edad = $edad;
    
        return $this;
    }

    /**
     * Get edad
     *
     * @return integer
     */
    public function getEdad()
    {
        return $this->edad;
    }

    /**
     * Set curp
     *
     * @param string $curp
     *
     * @return DatosPersonales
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
     * Set primerApellido
     *
     * @param string $primerApellido
     *
     * @return DatosPersonales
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
     * @return DatosPersonales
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
     * Set fechaNacimiento
     *
     * @param \DateTime $fechaNacimiento
     *
     * @return DatosPersonales
     */
    public function setFechaNacimiento($fechaNacimiento)
    {
        $this->fechaNacimiento = $fechaNacimiento;
    
        return $this;
    }

    /**
     * Get fechaNacimiento
     *
     * @return \DateTime
     */
    public function getFechaNacimiento()
    {
        return $this->fechaNacimiento;
    }

    /**
     * Set numId
     *
     * @param string $numId
     *
     * @return DatosPersonales
     */
    public function setNumId($numId)
    {
        $this->numId = $numId;
    
        return $this;
    }

    /**
     * Get numId
     *
     * @return string
     */
    public function getNumId()
    {
        return $this->numId;
    }

    /**
     * Set lugarNacimiento
     *
     * @param string $lugarNacimiento
     *
     * @return DatosPersonales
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
     * Set numeroHijos
     *
     * @param integer $numeroHijos
     *
     * @return DatosPersonales
     */
    public function setNumeroHijos($numeroHijos)
    {
        $this->numeroHijos = $numeroHijos;
    
        return $this;
    }

    /**
     * Get numeroHijos
     *
     * @return integer
     */
    public function getNumeroHijos()
    {
        return $this->numeroHijos;
    }

    /**
     * Set celular
     *
     * @param string $celular
     *
     * @return DatosPersonales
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
     * Set oficina
     *
     * @param string $oficina
     *
     * @return DatosPersonales
     */
    public function setOficina($oficina)
    {
        $this->oficina = $oficina;
    
        return $this;
    }

    /**
     * Get oficina
     *
     * @return string
     */
    public function getOficina()
    {
        return $this->oficina;
    }

    /**
     * Set email
     *
     * @param string $email
     *
     * @return DatosPersonales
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
     * Set discapacidad
     *
     * @param string $discapacidad
     *
     * @return DatosPersonales
     */
    public function setDiscapacidad($discapacidad)
    {
        $this->discapacidad = $discapacidad;
    
        return $this;
    }

    /**
     * Get discapacidad
     *
     * @return string
     */
    public function getDiscapacidad()
    {
        return $this->discapacidad;
    }


    /**
     * Set rfc
     *
     * @param string $rfc
     *
     * @return DatosPersonales
     */
    public function setRfc($rfc)
    {
        $this->rfc = $rfc;

        return $this;
    }

    /**
     * Get rfc
     *
     * @return string
     */
    public function getRfc()
    {
        return $this->rfc;
    }

    /**
     * Set idSexo
     *
     * @param \AppBundle\Entity\CatSexo $idSexo
     *
     * @return DatosPersonales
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
     * Set idEstadoCivil
     *
     * @param \AppBundle\Entity\CatEstadoCivil $idEstadoCivil
     *
     * @return DatosPersonales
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
     * Set idNacionalidad
     *
     * @param \AppBundle\Entity\CatNacionalidad $idNacionalidad
     *
     * @return DatosPersonales
     */
    public function setIdNacionalidad(\AppBundle\Entity\CatNacionalidad $idNacionalidad = null)
    {
        $this->idNacionalidad = $idNacionalidad;
    
        return $this;
    }

    /**
     * Get idNacionalidad
     *
     * @return \AppBundle\Entity\CatNacionalidad
     */
    public function getIdNacionalidad()
    {
        return $this->idNacionalidad;
    }

    /**
     * Set idNacionalidadPadreMadre
     *
     * @param \AppBundle\Entity\CatNacionalidad $idNacionalidadPadreMadre
     *
     * @return DatosPersonales
     */
    public function setIdNacionalidadPadreMadre(\AppBundle\Entity\CatNacionalidad $idNacionalidadPadreMadre = null)
    {
        $this->idNacionalidadPadreMadre = $idNacionalidadPadreMadre;
    
        return $this;
    }

    /**
     * Get idNacionalidadPadreMadre
     *
     * @return \AppBundle\Entity\CatNacionalidad
     */
    public function getIdNacionalidadPadreMadre()
    {
        return $this->idNacionalidadPadreMadre;
    }

    /**
     * Set idPaisOrigen
     *
     * @param \AppBundle\Entity\CatPaises $idPaisOrigen
     *
     * @return DatosPersonales
     */
    public function setIdPaisOrigen(\AppBundle\Entity\CatPaises $idPaisOrigen = null)
    {
        $this->idPaisOrigen = $idPaisOrigen;

        return $this;
    }

    /**
     * Get idPaisOrigen
     *
     * @return \AppBundle\Entity\CatPaises
     */
    public function getIdPaisOrigen()
    {
        return $this->idPaisOrigen;
    }

    public function getNombreCompleto()
    {
        return $this->primerApellido.' '.$this->segundoApellido.' '.$this->nombre;
    }

    public function getNombreCompletoApellidos()
    {
        return ($this->segundoApellido ? $this->primerApellido.' '.$this->segundoApellido.' '.$this->nombre : $this->primerApellido.' '.$this->nombre);
    }
}
