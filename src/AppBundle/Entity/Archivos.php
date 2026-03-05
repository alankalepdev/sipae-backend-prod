<?php

namespace AppBundle\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * Archivos
 *
 * @ORM\Table(name="archivos")
 * @ORM\Entity
 */
class Archivos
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
     * @ORM\Column(name="nombre", type="string", length=255, nullable=false)
     */
    private $nombre;

    /**
     * @var string
     *
     * @ORM\Column(name="extencion", type="string", length=255, nullable=false)
     */
    private $extencion;

    /**
     * @var string
     *
     * @ORM\Column(name="mime_type", type="string", length=255, nullable=false)
     */
    private $mimeType;

    /**
     * @var string
     *
     * @ORM\Column(name="MD5", type="string", length=255, nullable=false)
     */
    private $md5;

    /**
     * @var boolean
     *
     * @ORM\Column(name="is_perfil", type="boolean", nullable=true)
     */
    private $isPerfil;

    public function __construct() {
        $this->isPerfil = false;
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
     * @return Archivos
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
     * Set extencion
     *
     * @param string $extencion
     *
     * @return Archivos
     */
    public function setExtencion($extencion)
    {
        $this->extencion = $extencion;
    
        return $this;
    }

    /**
     * Get extencion
     *
     * @return string
     */
    public function getExtencion()
    {
        return $this->extencion;
    }

    /**
     * Set mimeType
     *
     * @param string $mimeType
     *
     * @return Archivos
     */
    public function setMimeType($mimeType)
    {
        $this->mimeType = $mimeType;
    
        return $this;
    }

    /**
     * Get mimeType
     *
     * @return string
     */
    public function getMimeType()
    {
        return $this->mimeType;
    }

    /**
     * Set md5
     *
     * @param string $md5
     *
     * @return Archivos
     */
    public function setMd5($md5)
    {
        $this->md5 = $md5;
    
        return $this;
    }

    /**
     * Get md5
     *
     * @return string
     */
    public function getMd5()
    {
        return $this->md5;
    }

    /**
     * @return boolean
     */
    public function isPerfil()
    {
        return $this->isPerfil;
    }

    /**
     * @param boolean $isPerfil
     */
    public function setIsPerfil($isPerfil)
    {
        $this->isPerfil = $isPerfil;
    }
}
