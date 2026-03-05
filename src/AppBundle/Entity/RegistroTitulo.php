<?php

namespace AppBundle\Entity;

use Doctrine\ORM\Mapping as ORM;
use JMS\Serializer\Annotation\MaxDepth;

/**
 * RegistroTitulo
 *
 * @ORM\Table(name="registro_titulo", indexes={@ORM\Index(name="IDX_8BDE4DF29EB5BF7A", columns={"id_estudiante"}), @ORM\Index(name="IDX_8BDE4DF250BDD1F3", columns={"id_estatus"})})
 * @ORM\Entity
 */
class RegistroTitulo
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
     * @var \DateTime
     *
     * @ORM\Column(name="fecha_examen", type="datetime", nullable=false)
     */
    private $fechaExamen;

    /**
     * @var string
     *
     * @ORM\Column(name="grado", type="string", length=50, nullable=false)
     */
    private $grado;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="fecha_expedicion", type="datetime", nullable=true)
     */
    private $fechaExpedicion;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="fecha_envio_impresor", type="datetime", nullable=true)
     */
    private $fechaEnvioImpresor;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="fecha_entrega_impresor", type="datetime", nullable=true)
     */
    private $fechaEntregaImpresor;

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
     * Set fechaExamen
     *
     * @param \DateTime $fechaExamen
     *
     * @return RegistroTitulo
     */
    public function setFechaExamen($fechaExamen)
    {
        $this->fechaExamen = $fechaExamen;
    
        return $this;
    }

    /**
     * Get fechaExamen
     *
     * @return \DateTime
     */
    public function getFechaExamen()
    {
        return $this->fechaExamen;
    }

    /**
     * Set grado
     *
     * @param string $grado
     *
     * @return RegistroTitulo
     */
    public function setGrado($grado)
    {
        $this->grado = $grado;
    
        return $this;
    }

    /**
     * Get grado
     *
     * @return string
     */
    public function getGrado()
    {
        return $this->grado;
    }

    /**
     * Set fechaExpedicion
     *
     * @param \DateTime $fechaExpedicion
     *
     * @return RegistroTitulo
     */
    public function setFechaExpedicion($fechaExpedicion)
    {
        $this->fechaExpedicion = $fechaExpedicion;
    
        return $this;
    }

    /**
     * Get fechaExpedicion
     *
     * @return \DateTime
     */
    public function getFechaExpedicion()
    {
        return $this->fechaExpedicion;
    }

    /**
     * Set fechaEnvioImpresor
     *
     * @param \DateTime $fechaEnvioImpresor
     *
     * @return RegistroTitulo
     */
    public function setFechaEnvioImpresor($fechaEnvioImpresor)
    {
        $this->fechaEnvioImpresor = $fechaEnvioImpresor;
    
        return $this;
    }

    /**
     * Get fechaEnvioImpresor
     *
     * @return \DateTime
     */
    public function getFechaEnvioImpresor()
    {
        return $this->fechaEnvioImpresor;
    }

    /**
     * Set fechaEntregaImpresor
     *
     * @param \DateTime $fechaEntregaImpresor
     *
     * @return RegistroTitulo
     */
    public function setFechaEntregaImpresor($fechaEntregaImpresor)
    {
        $this->fechaEntregaImpresor = $fechaEntregaImpresor;
    
        return $this;
    }

    /**
     * Get fechaEntregaImpresor
     *
     * @return \DateTime
     */
    public function getFechaEntregaImpresor()
    {
        return $this->fechaEntregaImpresor;
    }

    /**
     * Set idEstudiante
     *
     * @param \AppBundle\Entity\Estudiantes $idEstudiante
     *
     * @return RegistroTitulo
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
     * Set idEstatus
     *
     * @param \AppBundle\Entity\CatEstatusCatalogos $idEstatus
     *
     * @return RegistroTitulo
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
