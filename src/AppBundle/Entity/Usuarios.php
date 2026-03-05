<?php

namespace AppBundle\Entity;

use FOS\UserBundle\Model\User as BaseUser;
use Doctrine\ORM\Mapping as ORM;

use JMS\Serializer\Annotation\ExclusionPolicy;
use JMS\Serializer\Annotation\Expose;

/**
 * Usuarios
 *
 * @ORM\Table(name="usuarios", indexes={@ORM\Index(name="IDX_EF687F2F57D32FD", columns={"id_pais"}), @ORM\Index(name="IDX_EF687F2D9B9C7D", columns={"id_programa_docente"}), @ORM\Index(name="IDX_EF687F2D9B9B86", columns={"id_firma"}), @ORM\Index(name="IDX_EF687F2D9B9B32", columns={"id_foto"})})
 * @ORM\Entity
 * @ExclusionPolicy("all")
 */

class Usuarios extends BaseUser
{
    /**
     * @var integer
     *
     * @ORM\Column(name="id", type="integer")
     * @ORM\Id
     * @ORM\GeneratedValue(strategy="AUTO")
     * @Expose
     */
    protected $id;

    /**
     * 
     * @var string
     *
     * @ORM\Column(name="nombre", type="string", length=50, nullable=false)
     * @Expose
     */
    private $nombre;

    /**
     * @var string
     *
     * @ORM\Column(name="primer_apellido", type="string", length=50, nullable=false)
     * @Expose
     */
    private $primerApellido;

    /**
     * @var string
     *
     * @ORM\Column(name="segundo_apellido", type="string", length=50, nullable=true)
     * @Expose
     */
    private $segundoApellido;

    /**
     * @var \AppBundle\Entity\ProgramaDocente
     *
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\ProgramaDocente")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_programa_docente", referencedColumnName="id")
     * })
     * @Expose
     */
    private $idProgramaDocente;

    /**
     * @var \AppBundle\Entity\CatPaises
     *
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\CatPaises")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_pais", referencedColumnName="id")
     * })
     * @Expose
     */
    private $idPais;

    /**
     * @var \AppBundle\Entity\Archivos
     *
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\Archivos")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_firma", referencedColumnName="id")
     * })
     * @Expose
     */
    private $idFirma;

    /**
     * @var \AppBundle\Entity\Archivos
     *
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\Archivos")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_foto", referencedColumnName="id")
     * })
     * @Expose
     */
    private $idFoto;

    /**
     * @var boolean
     *
     * @ORM\Column(name="activo", type="boolean", nullable=false)
     * @Expose
     */
    private $ldap = 0;

    /**
     * @ORM\OneToMany(targetEntity="AppBundle\Entity\UsuariosRoles", mappedBy="idUsuario")
     * @Expose
     */
    private $rolesdb;

    public function __construct() {
        parent::__construct();
        $this->rolesdb = new \Doctrine\Common\Collections\ArrayCollection();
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
     * Set nombre
     *
     * @param string $nombre
     *
     * @return Usuarios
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
     * Set primerApellido
     *
     * @param string $primerApellido
     *
     * @return Usuarios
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
     * @return Usuarios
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
     * Set idProgramaDocente
     *
     * @param \AppBundle\Entity\ProgramaDocente $idProgramaDocente
     *
     * @return Usuarios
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
     * Set idPais
     *
     * @param \AppBundle\Entity\CatPaises $idPais
     *
     * @return Usuarios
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
     * Set idFirma
     *
     * @param \AppBundle\Entity\Archivos $idFirma
     *
     * @return Usuarios
     */
    public function setIdFirma($idFirma)
    {
        $this->idFirma = $idFirma;
    }

    /**
     * Get idFirma
     *
     * @return \AppBundle\Entity\Archivos
     */
    public function getIdFirma()
    {
        return $this->idFirma;
    }

    /**
     * Set idFoto
     *
     * @param \AppBundle\Entity\Archivos $idFoto
     *
     * @return Usuarios
     */
    public function setIdFoto($idFoto)
    {
        $this->idFoto = $idFoto;
    }

    /**
     * Get idFoto
     *
     * @return \AppBundle\Entity\Archivos
     */
    public function getIdFoto()
    {
        return $this->idFoto;
    }

    /**
     * Set ldap
     *
     * @param boolean $ldap
     *
     * @return Usuarios
     */
    public function setLdap($ldap)
    {
        $this->ldap = $ldap;

        return $this;
    }

    /**
     * Get ldap
     *
     * @return boolean
     */
    public function getLdap()
    {
        return $this->ldap;
    }

    public function getNombreCompleto()
    {
        return $this->nombre.' '.$this->primerApellido.' '.$this->segundoApellido;
    }

    /**
     * @return mixed
     */
    public function getRolesdb()
    {
        return $this->rolesdb;
    }

    /**
     * @param mixed $rolesdb
     */
    public function setRolesdb($rolesdb)
    {
        $this->rolesdb = $rolesdb;
    }


}
