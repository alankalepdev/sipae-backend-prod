<?php

namespace AppBundle\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * Induccion
 *
 * @ORM\Table(name="induccion", indexes={@ORM\Index(name="IDX_FD6FBB4EBB41DF2", columns={"id_archivo"}), @ORM\Index(name="IDX_FD6FBB4EAC3B93A", columns={"id_tema"}), @ORM\Index(name="IDX_FD6FBB466CB7EC3", columns={"id_subtema"}), @ORM\Index(name="IDX_FD6FBB450BDD1F3", columns={"id_estatus"})})
 * @ORM\Entity
 */
class Induccion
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
     * @var \DateTime
     *
     * @ORM\Column(name="ultima_actualizacion", type="datetime", nullable=false)
     */
    private $ultimaActualizacion;

    /**
     * @var \AppBundle\Entity\CatTemaInduccion
     *
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\CatTemaInduccion")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_tema", referencedColumnName="id")
     * })
     */
    private $idTema;

    /**
     * @var \AppBundle\Entity\CatSubtemaInduccion
     *
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\CatSubtemaInduccion")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_subtema", referencedColumnName="id")
     * })
     */
    private $idSubtema;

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
     * @var \AppBundle\Entity\Archivos
     *
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\Archivos")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_archivo", referencedColumnName="id")
     * })
     */
    private $idArchivo;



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
     * @return Induccion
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
     * Set ultimaActualizacion
     *
     * @param \DateTime $ultimaActualizacion
     *
     * @return Induccion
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
     * Set idTema
     *
     * @param \AppBundle\Entity\CatTemaInduccion $idTema
     *
     * @return Induccion
     */
    public function setIdTema(\AppBundle\Entity\CatTemaInduccion $idTema = null)
    {
        $this->idTema = $idTema;
    
        return $this;
    }

    /**
     * Get idTema
     *
     * @return \AppBundle\Entity\CatTemaInduccion
     */
    public function getIdTema()
    {
        return $this->idTema;
    }

    /**
     * Set idSubtema
     *
     * @param \AppBundle\Entity\CatSubtemaInduccion $idSubtema
     *
     * @return Induccion
     */
    public function setIdSubtema(\AppBundle\Entity\CatSubtemaInduccion $idSubtema = null)
    {
        $this->idSubtema = $idSubtema;
    
        return $this;
    }

    /**
     * Get idSubtema
     *
     * @return \AppBundle\Entity\CatSubtemaInduccion
     */
    public function getIdSubtema()
    {
        return $this->idSubtema;
    }

    /**
     * Set idEstatus
     *
     * @param \AppBundle\Entity\CatEstatusCatalogos $idEstatus
     *
     * @return Induccion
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
     * Set idArchivo
     *
     * @param \AppBundle\Entity\Archivos $idArchivo
     *
     * @return Induccion
     */
    public function setIdArchivo(\AppBundle\Entity\Archivos $idArchivo = null)
    {
        $this->idArchivo = $idArchivo;
    
        return $this;
    }

    /**
     * Get idArchivo
     *
     * @return \AppBundle\Entity\Archivos
     */
    public function getIdArchivo()
    {
        return $this->idArchivo;
    }
}
