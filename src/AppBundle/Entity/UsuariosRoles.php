<?php

namespace AppBundle\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * Seracion
 *
 * @ORM\Table(name="usuarios_roles", indexes={@ORM\Index(name="IDX_5A314B1AE6EED3A4", columns={"id_usuario"}), @ORM\Index(name="IDX_5A314B1AE4DEBD94", columns={"id_rol"})})
 * @ORM\Entity
 */
class UsuariosRoles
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
     * @var \AppBundle\Entity\Usuarios
     *
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\Usuarios", inversedBy="rolesdb")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_usuario", referencedColumnName="id")
     * })
     */
    private $idUsuario;

    /**
     * @var \AppBundle\Entity\Roles
     *
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\Roles")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_rol", referencedColumnName="id")
     * })
     */
    private $idRol;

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
     * Set idUsuario
     *
     * @param \AppBundle\Entity\Usuarios $idUsuario
     *
     * @return UsuariosRoles
     */
    public function setIdUsuario(\AppBundle\Entity\Usuarios $idUsuario = null)
    {
        $this->idUsuario = $idUsuario;
    
        return $this;
    }

    /**
     * Get idUsuario
     *
     * @return \AppBundle\Entity\Usuarios
     */
    public function getIdUsuario()
    {
        return $this->idUsuario;
    }

    /**
     * Set idRol
     *
     * @param \AppBundle\Entity\Roles $idRol
     *
     * @return UsuariosRoles
     */
    public function setIdRol(\AppBundle\Entity\Roles $idRol = null)
    {
        $this->idRol = $idRol;
    
        return $this;
    }

    /**
     * Get idRol
     *
     * @return \AppBundle\Entity\Roles
     */
    public function getIdRol()
    {
        return $this->idRol;
    }
}
