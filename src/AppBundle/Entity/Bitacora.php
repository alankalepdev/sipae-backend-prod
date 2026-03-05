<?php
/**
 * User: Green-4
 * Date: 11/07/2016
 * Time: 18:35
 */

namespace AppBundle\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * Bitacora
 *
 * @ORM\Table(name="bitacora")
 * @ORM\Entity
 */
class Bitacora
{
    /**
     * @var integer $id
     *
     * @ORM\Column(type="integer")
     * @ORM\Id
     * @ORM\GeneratedValue
     */
    protected $id;

    /**
     * @var string $action
     *
     * @ORM\Column(name="accion", type="string", length=10, nullable=true)
     */
    protected $accion;

    /**
     * @var string $loggedAt
     *
     * * @ORM\Column(name="usuario", type="string", length=50, nullable=true)
     */
    protected $usuario;

    /**
     * @var string $objectClass
     *
     * @ORM\Column(name="tabla", type="string", length=50, nullable=true)
     */
    protected $tabla;

    /**
     * @var integer $version
     *
     * @ORM\Column(type="integer", nullable=true)
     */
    protected $idObjeto;

    /**
     * @var string $descripcion
     *
     * @ORM\Column(type="json_array", nullable=true)
     */
    protected $descripcion;

    /**
     * @var string $fechaCreacion
     *
     * @ORM\Column(type="datetime", nullable=true)
     */
    protected $fechaCreacion;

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
    public function getAccion()
    {
        return $this->accion;
    }

    /**
     * @param string $accion
     */
    public function setAccion($accion)
    {
        $this->accion = $accion;
    }

    /**
     * @return string
     */
    public function getUsuario()
    {
        return $this->usuario;
    }

    /**
     * @param string $usuario
     */
    public function setUsuario($usuario)
    {
        $this->usuario = $usuario;
    }

    /**
     * @return string
     */
    public function getTabla()
    {
        return $this->tabla;
    }

    /**
     * @param string $tabla
     */
    public function setTabla($tabla)
    {
        $this->tabla = $tabla;
    }

    /**
     * @return int
     */
    public function getIdObjeto()
    {
        return $this->idObjeto;
    }

    /**
     * @param int $idObjeto
     */
    public function setIdObjeto($idObjeto)
    {
        $this->idObjeto = $idObjeto;
    }

    /**
     * @return string
     */
    public function getDescripcion()
    {
        return $this->descripcion;
    }

    /**
     * @param string $descripcion
     */
    public function setDescripcion($descripcion)
    {
        $this->descripcion = $descripcion;
    }

    /**
     * @return string
     */
    public function getFechaCreacion()
    {
        return $this->fechaCreacion;
    }

    /**
     * @param string $fechaCreacion
     */
    public function setFechaCreacion($fechaCreacion)
    {
        $this->fechaCreacion = $fechaCreacion;
    }
}