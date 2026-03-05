<?php

namespace AppBundle\Entity;

use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\ORM\Mapping as ORM;
use Doctrine\ORM\Mapping\ManyToMany;

/**
 * DocumentoFirmaSimple
 *
 * @ORM\Table(name="documento_firma_simple", indexes={@ORM\Index(name="IDX_D651B6B8FB1D0199", columns={"id_firma_simple"})})
 * @ORM\Entity
 */
class DocumentoFirmaSimple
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
     * @ORM\Column(name="fecha", type="datetime", nullable=true)
     */
    private $fecha;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="hora", type="datetime", nullable=true)
     */
    private $hora;

    /**
     * @var string
     *
     * @ORM\Column(name="ip", type="string", length=50, nullable=true)
     */
    private $ip;

    /**
     * @var string
     *
     * @ORM\Column(name="hostname", type="string", length=50, nullable=true)
     */
    private $hostname;

    /**
     * @var array
     *
     * @ORM\Column(name="firmas_simples", type="array", nullable=true)
     */
    private $firmasSimples;

    /**
     * @var \AppBundle\Entity\FirmaSimple
     *
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\FirmaSimple")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_firma_simple", referencedColumnName="id")
     * })
     */
    private $idFirmaSimple;
    /**
     * Many Groups have Many Users.
     * @ManyToMany(targetEntity="EstudianteMateriaImpartida", mappedBy="firmasCalificacion")
     */
    private $estudiantes;

    public function __construct() {
        $this->estudiantes = new ArrayCollection();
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
     * Set fecha
     *
     * @param \DateTime $fecha
     *
     * @return DocumentoFirmaSimple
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
     * Set hora
     *
     * @param \DateTime $hora
     *
     * @return DocumentoFirmaSimple
     */
    public function setHora($hora)
    {
        $this->hora = $hora;
    
        return $this;
    }

    /**
     * Get hora
     *
     * @return \DateTime
     */
    public function getHora()
    {
        return $this->hora;
    }

    /**
     * Set ip
     *
     * @param string $ip
     *
     * @return DocumentoFirmaSimple
     */
    public function setIp($ip)
    {
        $this->ip = $ip;
    
        return $this;
    }

    /**
     * Get ip
     *
     * @return string
     */
    public function getIp()
    {
        return $this->ip;
    }

    /**
     * Set hostname
     *
     * @param string $hostname
     *
     * @return DocumentoFirmaSimple
     */
    public function setHostname($hostname)
    {
        $this->hostname = $hostname;
    
        return $this;
    }

    /**
     * Get hostname
     *
     * @return string
     */
    public function getHostname()
    {
        return $this->hostname;
    }

    /**
     * Set firmasSimples
     *
     * @param array $firmasSimples
     *
     * @return DocumentoFirmaSimple
     */
    public function setFirmasSimples($firmasSimples)
    {
        $this->firmasSimples = $firmasSimples;
    
        return $this;
    }
    
    /**
     * Get firmasSimples
     *
     * @return array
     */
    public function getFirmasSimples()
    {
        return $this->firmasSimples;
    }

    /**
     * Set idFirmaSimple
     *
     * @param \AppBundle\Entity\FirmaSimple $idFirmaSimple
     *
     * @return FirmaSimple
     */
    public function setIdFirmaSimple(\AppBundle\Entity\FirmaSimple $idFirmaSimple = null)
    {
        $this->idFirmaSimple = $idFirmaSimple;

        return $this;
    }

    /**
     * Get idFirmaSimple
     *
     * @return \AppBundle\Entity\FirmaSimple
     */
    public function getIdFirmaSimple()
    {
        return $this->idFirmaSimple;
    }

}
