<?php

namespace AppBundle\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * Puestos
 *
 * @ORM\Table(name="puestos", indexes={@ORM\Index(name="IDX_B3522F6195EAA4R5", columns={"id_puesto"}), @ORM\Index(name="IDX_B3522F61956257R6", columns={"id_usuario"})})
 * @ORM\Entity
 */
class Puestos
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
     * @var \AppBundle\Entity\CatPuesto
     *
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\CatPuesto")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_puesto", referencedColumnName="id")
     * })
     */
    private $idPuesto;

    /**
     * @var \AppBundle\Entity\Usuarios
     *
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\Usuarios")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_usuario", referencedColumnName="id")
     * })
     */
    private $idUsuario;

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
     * Set idPuesto
     *
     * @param \AppBundle\Entity\CatPuesto $idPuesto
     *
     * @return Puestos
     */
    public function getIdPuesto()
    {
        return $this->idPuesto;
    }

    /**
     * Set idPuesto
     *
     * @param \AppBundle\Entity\CatPuesto $idPuesto
     *
     * @return Puestos
     */
    public function setIdPuesto($idPuesto)
    {
        $this->idPuesto = $idPuesto;
    }

    /**
     * Set idUsuario
     *
     * @param \AppBundle\Entity\Usuarios $idUsuario
     *
     * @return Puestos
     */
    public function getIdUsuario()
    {
        return $this->idUsuario;
    }

    /**
     * Set idUsuario
     *
     * @param \AppBundle\Entity\Usuarios $idUsuario
     *
     * @return Puestos
     */
    public function setIdUsuario($idUsuario)
    {
        $this->idUsuario = $idUsuario;
    }


}
