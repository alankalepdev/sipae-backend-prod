<?php
/**
 * Created by IntelliJ IDEA.
 * User: Antonio Ruiz Duarte
 * Date: 01/01/2017
 * Time: 04:02 AM
 */

namespace AppBundle\Entity\ViewModel\Estudiante;


use AppBundle\Entity\Archivos;

class ArchivoView
{

    /**
     * @var integer
     */
    private $id;

    /**
     * @var string
     */
    private $nombre;

    /**
     * @var string
     */
    private $extencion;

    /**
     * @var string
     */
    private $mimeType;

    /**
     * @var string
     */
    private $md5;

    /**
     * @var boolean
     */
    private $isPerfil;

    public function __construct(Archivos $archivo)
    {
        $this->setId($archivo->getId());
        $this->setNombre($archivo->getNombre());
        $this->setExtencion($archivo->getExtencion());
        $this->setMimeType($archivo->getMimeType());
        $this->setMd5($archivo->getMd5());
        $this->setIsPerfil($archivo->isPerfil());

    }

    /**
     * @return int
     */
    public function getId()
    {
        return $this->id;
    }

    /**
     * @param int $id
     */
    public function setId($id)
    {
        $this->id = $id;
    }

    /**
     * @return string
     */
    public function getNombre()
    {
        return $this->nombre;
    }

    /**
     * @param string $nombre
     */
    public function setNombre($nombre)
    {
        $this->nombre = $nombre;
    }

    /**
     * @return string
     */
    public function getExtencion()
    {
        return $this->extencion;
    }

    /**
     * @param string $extencion
     */
    public function setExtencion($extencion)
    {
        $this->extencion = $extencion;
    }

    /**
     * @return string
     */
    public function getMimeType()
    {
        return $this->mimeType;
    }

    /**
     * @param string $mimeType
     */
    public function setMimeType($mimeType)
    {
        $this->mimeType = $mimeType;
    }

    /**
     * @return string
     */
    public function getMd5()
    {
        return $this->md5;
    }

    /**
     * @param string $md5
     */
    public function setMd5($md5)
    {
        $this->md5 = $md5;
    }

    /**
     * @return bool
     */
    public function isIsPerfil()
    {
        return $this->isPerfil;
    }

    /**
     * @param bool $isPerfil
     */
    public function setIsPerfil($isPerfil)
    {
        $this->isPerfil = $isPerfil;
    }


}