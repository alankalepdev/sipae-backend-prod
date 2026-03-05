<?php

namespace AppBundle\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * ContactosEmergencia
 *
 * @ORM\Table(name="contactos_emergencia", indexes={@ORM\Index(name="IDX_CA56163E29C56C91", columns={"id_entidad_federativa"}), @ORM\Index(name="IDX_CA56163E7EAD49C7", columns={"id_municipio"}), @ORM\Index(name="IDX_CA56163EF57D32FD", columns={"id_pais"}), @ORM\Index(name="IDX_CA56163E3B94B0C1", columns={"id_parentesco"})})
 * @ORM\Entity
 */
class ContactosEmergencia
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
     * @ORM\Column(name="padecimiento", type="string", length=255, nullable=true)
     */
    private $padecimiento;

    /**
     * @var string
     *
     * @ORM\Column(name="nombre_completo", type="string", length=100, nullable=false)
     */
    private $nombreCompleto;

    /**
     * @var string
     *
     * @ORM\Column(name="calle_numero", type="string", length=500, nullable=true)
     */
    private $calleNumero;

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
     * @ORM\Column(name="telefono", type="string", length=50, nullable=true)
     */
    private $telefono;

    /**
     * @var string
     *
     * @ORM\Column(name="celular", type="string", length=50, nullable=true)
     */
    private $celular;

    /**
     * @var string
     *
     * @ORM\Column(name="correo_electronico", type="string", length=50, nullable=true)
     */
    private $correoElectronico;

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
     * @var \AppBundle\Entity\CatParentesco
     *
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\CatParentesco")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_parentesco", referencedColumnName="id")
     * })
     */
    private $idParentesco;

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
     * Get id
     *
     * @return integer
     */
    public function getId()
    {
        return $this->id;
    }

    /**
     * Set padecimiento
     *
     * @param string $padecimiento
     *
     * @return ContactosEmergencia
     */
    public function setPadecimiento($padecimiento)
    {
        $this->padecimiento = $padecimiento;
    
        return $this;
    }

    /**
     * Get padecimiento
     *
     * @return string
     */
    public function getPadecimiento()
    {
        return $this->padecimiento;
    }

    /**
     * Set nombreCompleto
     *
     * @param string $nombreCompleto
     *
     * @return ContactosEmergencia
     */
    public function setNombreCompleto($nombreCompleto)
    {
        $this->nombreCompleto = $nombreCompleto;
    
        return $this;
    }

    /**
     * Get nombreCompleto
     *
     * @return string
     */
    public function getNombreCompleto()
    {
        return $this->nombreCompleto;
    }

    /**
     * Set calleNumero
     *
     * @param string $calleNumero
     *
     * @return ContactosEmergencia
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
     * @return ContactosEmergencia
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
     * @return ContactosEmergencia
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
     * @return ContactosEmergencia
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
     * Set celular
     *
     * @param string $celular
     *
     * @return ContactosEmergencia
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
     * Set correoElectronico
     *
     * @param string $correoElectronico
     *
     * @return ContactosEmergencia
     */
    public function setCorreoElectronico($correoElectronico)
    {
        $this->correoElectronico = $correoElectronico;
    
        return $this;
    }

    /**
     * Get correoElectronico
     *
     * @return string
     */
    public function getCorreoElectronico()
    {
        return $this->correoElectronico;
    }

    /**
     * Set idPais
     *
     * @param \AppBundle\Entity\CatPaises $idPais
     *
     * @return ContactosEmergencia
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
     * Set idParentesco
     *
     * @param \AppBundle\Entity\CatParentesco $idParentesco
     *
     * @return ContactosEmergencia
     */
    public function setIdParentesco(\AppBundle\Entity\CatParentesco $idParentesco = null)
    {
        $this->idParentesco = $idParentesco;
    
        return $this;
    }

    /**
     * Get idParentesco
     *
     * @return \AppBundle\Entity\CatParentesco
     */
    public function getIdParentesco()
    {
        return $this->idParentesco;
    }

    /**
     * Set idEntidadFederativa
     *
     * @param \AppBundle\Entity\CatEntidadFederativa $idEntidadFederativa
     *
     * @return ContactosEmergencia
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
     * @return ContactosEmergencia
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
}
