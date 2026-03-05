<?php

namespace AppBundle\Entity;

use Doctrine\ORM\Mapping as ORM;
use JMS\Serializer\Annotation\MaxDepth;

/**
 * ApoyosEconomicos
 *
 * @ORM\Table(name="apoyos_economicos", indexes={@ORM\Index(name="IDX_211A5C3A9EB5BF7A", columns={"id_estudiante"}), @ORM\Index(name="IDX_211A5C3A1329CF7", columns={"id_beca"}), @ORM\Index(name="IDX_211A5C3A1329TY7", columns={"id_fuente_apoyo"})})
 * @ORM\Entity
 */
class ApoyosEconomicos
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
     * @ORM\Column(name="fuente_apoyo", type="string", length=50, nullable=false)
     */
    private $fuenteApoyo;

    /**
     * @var string
     *
     * @ORM\Column(name="concepto_apoyo", type="string", length=250, nullable=true)
     */
    private $conceptoApoyo;

    /**
     * @var string
     *
     * @ORM\Column(name="cantidad", type="string", length=50, nullable=true)
     */
    private $cantidad;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="fecha", type="datetime", nullable=true)
     */
    private $fecha;

    /**
     * @var string
     *
     * @ORM\Column(name="numero_beca", type="string", length=50, nullable=true)
     */
    private $numeroBeca;

    /**
     * @var string
     *
     * @ORM\Column(name="numero_apoyo", type="string", length=50, nullable=true)
     */
    private $numeroApoyo;

    /**
     * @var string
     *
     * @ORM\Column(name="cvu_conacyt", type="string", length=50, nullable=true)
     */
    private $cvuConacyt;

    /**
     * @var string
     *
     * @ORM\Column(name="observaciones", type="string", length=500, nullable=true)
     */
    private $observaciones;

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
     * @var \AppBundle\Entity\Becas
     *
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\Becas")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_beca", referencedColumnName="id")
     * })
     */
    private $idBeca;

    /**
     * @var \AppBundle\Entity\CatFuenteApoyo
     *
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\CatFuenteApoyo")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_fuente_apoyo", referencedColumnName="id")
     * })
     */
    private $idFuenteApoyo;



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
     * Set fuenteApoyo
     *
     * @param string $fuenteApoyo
     *
     * @return ApoyosEconomicos
     */
    public function setFuenteApoyo($fuenteApoyo)
    {
        $this->fuenteApoyo = $fuenteApoyo;

        return $this;
    }

    /**
     * Get fuenteApoyo
     *
     * @return string
     */
    public function getFuenteApoyo()
    {
        return $this->fuenteApoyo;
    }

    /**
     * Set conceptoApoyo
     *
     * @param string $conceptoApoyo
     *
     * @return ApoyosEconomicos
     */
    public function setConceptoApoyo($conceptoApoyo)
    {
        $this->conceptoApoyo = $conceptoApoyo;
    
        return $this;
    }

    /**
     * Get conceptoApoyo
     *
     * @return string
     */
    public function getConceptoApoyo()
    {
        return $this->conceptoApoyo;
    }

    /**
     * Set cantidad
     *
     * @param string $cantidad
     *
     * @return ApoyosEconomicos
     */
    public function setCantidad($cantidad)
    {
        $this->cantidad = $cantidad;
    
        return $this;
    }

    /**
     * Get cantidad
     *
     * @return string
     */
    public function getCantidad()
    {
        return $this->cantidad;
    }

    /**
     * Set fecha
     *
     * @param \DateTime $fecha
     *
     * @return ApoyosEconomicos
     */
    public function setFecha($fecha)
    {
        $this->fecha = $fecha;
    
        return $this;
    }

    /**
     * Get fecha
     *
     * @return \DateTime
     */
    public function getFecha()
    {
        return $this->fecha;
    }

    /**
     * Set observaciones
     *
     * @param string $observaciones
     *
     * @return ApoyosEconomicos
     */
    public function setObservaciones($observaciones)
    {
        $this->observaciones = $observaciones;
    
        return $this;
    }

    /**
     * Get observaciones
     *
     * @return string
     */
    public function getObservaciones()
    {
        return $this->observaciones;
    }

    /**
     * Set idEstudiante
     *
     * @param \AppBundle\Entity\Estudiantes $idEstudiante
     *
     * @return ApoyosEconomicos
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
     * Set idBeca
     *
     * @param \AppBundle\Entity\Becas $idBeca
     *
     * @return ApoyosEconomicos
     */
    public function setIdBeca(\AppBundle\Entity\Becas $idBeca = null)
    {
        $this->idBeca = $idBeca;
    
        return $this;
    }

    /**
     * Get idBeca
     *
     * @return \AppBundle\Entity\Becas
     */
    public function getIdBeca()
    {
        return $this->idBeca;
    }


    /**
     * Set idFuenteApoyo
     *
     * @param \AppBundle\Entity\CatFuenteApoyo $idFuenteApoyo
     *
     * @return ApoyosEconomicos
     */
    public function setIdFuenteApoyo(\AppBundle\Entity\CatFuenteApoyo $idFuenteApoyo = null)
    {
        $this->idFuenteApoyo = $idFuenteApoyo;

        return $this;
    }

    /**
     * Get idFuenteApoyo
     *
     * @return \AppBundle\Entity\CatFuenteApoyo
     */
    public function getIdFuenteApoyo()
    {
        return $this->idFuenteApoyo;
    }

    /**
     * Set numeroBeca
     *
     * @param string $numeroBeca
     *
     * @return ApoyosConacyt
     */
    public function setNumeroBeca($numeroBeca)
    {
        $this->numeroBeca = $numeroBeca;

        return $this;
    }

    /**
     * Get numeroBeca
     *
     * @return string
     */
    public function getNumeroBeca()
    {
        return $this->numeroBeca;
    }

    /**
     * Set numeroApoyo
     *
     * @param string $numeroApoyo
     *
     * @return ApoyosConacyt
     */
    public function setNumeroApoyo($numeroApoyo)
    {
        $this->numeroApoyo = $numeroApoyo;

        return $this;
    }

    /**
     * Get numeroApoyo
     *
     * @return string
     */
    public function getNumeroApoyo()
    {
        return $this->numeroApoyo;
    }

    /**
     * Set cvuConacyt
     *
     * @param string $cvuConacyt
     *
     * @return ApoyosConacyt
     */
    public function setCvuConacyt($cvuConacyt)
    {
        $this->cvuConacyt = $cvuConacyt;

        return $this;
    }

    /**
     * Get cvuConacyt
     *
     * @return string
     */
    public function getCvuConacyt()
    {
        return $this->cvuConacyt;
    }
}
