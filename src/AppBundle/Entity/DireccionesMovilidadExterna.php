<?php

namespace AppBundle\Entity;

use Doctrine\ORM\Mapping as ORM;
use JMS\Serializer\Annotation\MaxDepth;

/**
 * DireccionesMovilidadExterna
 *
 * @ORM\Table(name="direcciones_movilidad_externa", indexes={@ORM\Index(name="IDX_BC12BC329C56C91", columns={"id_entidad_federativa"}), @ORM\Index(name="IDX_BC12BC37EAD49C7", columns={"id_municipio"}), @ORM\Index(name="IDX_BC12BC3F57D32FD", columns={"id_pais"}), @ORM\Index(name="IDX_BC12BC3FB0D0145", columns={"id_tipo"}), @ORM\Index(name="IDX_BC12BC39EB5BF7A", columns={"id_estudiante"})})
 * @ORM\Entity
 */
class DireccionesMovilidadExterna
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
     * @ORM\Column(name="calle", type="string", length=50, nullable=false)
     */
    private $calle;

    /**
     * @var string
     *
     * @ORM\Column(name="colonia", type="string", length=50, nullable=false)
     */
    private $colonia;

    /**
     * @var string
     *
     * @ORM\Column(name="codigo_postal", type="string", length=50, nullable=false)
     */
    private $codigoPostal;

    /**
     * @var string
     *
     * @ORM\Column(name="telefono", type="string", length=50, nullable=false)
     */
    private $telefono;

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
     * @var \AppBundle\Entity\CatPaises
     *
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\CatPaises")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_pais", referencedColumnName="id")
     * })
     */
    private $idPais;

    /**
     * @var \AppBundle\Entity\CatTipoDireccion
     *
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\CatTipoDireccion")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_tipo", referencedColumnName="id")
     * })
     */
    private $idTipo;

    /**
     * @var \AppBundle\Entity\EstudiantesMovilidadExterna
     * @MaxDepth(3)
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\EstudiantesMovilidadExterna")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_estudiante", referencedColumnName="id")
     * })
     */
    private $idEstudiante;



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
     * Set calle
     *
     * @param string $calle
     *
     * @return DireccionesMovilidadExterna
     */
    public function setCalle($calle)
    {
        $this->calle = $calle;
    
        return $this;
    }

    /**
     * Get calle
     *
     * @return string
     */
    public function getCalle()
    {
        return $this->calle;
    }

    /**
     * Set colonia
     *
     * @param string $colonia
     *
     * @return DireccionesMovilidadExterna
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
     * @return DireccionesMovilidadExterna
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
     * @return DireccionesMovilidadExterna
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
     * Set idEntidadFederativa
     *
     * @param \AppBundle\Entity\CatEntidadFederativa $idEntidadFederativa
     *
     * @return DireccionesMovilidadExterna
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
     * @return DireccionesMovilidadExterna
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
     * Set idPais
     *
     * @param \AppBundle\Entity\CatPaises $idPais
     *
     * @return DireccionesMovilidadExterna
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
     * Set idTipo
     *
     * @param \AppBundle\Entity\CatTipoDireccion $idTipo
     *
     * @return DireccionesMovilidadExterna
     */
    public function setIdTipo(\AppBundle\Entity\CatTipoDireccion $idTipo = null)
    {
        $this->idTipo = $idTipo;
    
        return $this;
    }

    /**
     * Get idTipo
     *
     * @return \AppBundle\Entity\CatTipoDireccion
     */
    public function getIdTipo()
    {
        return $this->idTipo;
    }

    /**
     * Set idEstudiante
     *
     * @param \AppBundle\Entity\EstudiantesMovilidadExterna $idEstudiante
     *
     * @return DireccionesMovilidadExterna
     */
    public function setIdEstudiante(\AppBundle\Entity\EstudiantesMovilidadExterna $idEstudiante = null)
    {
        $this->idEstudiante = $idEstudiante;
    
        return $this;
    }

    /**
     * Get idEstudiante
     *
     * @return \AppBundle\Entity\EstudiantesMovilidadExterna
     */
    public function getIdEstudiante()
    {
        return $this->idEstudiante;
    }
}
