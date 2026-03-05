<?php

namespace AppBundle\Entity;

use FOS\UserBundle\Model\User as BaseUser;
use Doctrine\ORM\Mapping as ORM;

use JMS\Serializer\Annotation\ExclusionPolicy;
use JMS\Serializer\Annotation\Expose;

/**
 * Usuarios
 *
 * @ORM\Table(name="password_reset")
 * @ORM\Entity
 * 
 */

class PasswordReset
{
    /**
     * @var integer
     *
     * @ORM\Column(name="id", type="integer")
     * @ORM\Id
     * @ORM\GeneratedValue(strategy="AUTO")
     * @Expose
     */
    protected $id;

     /**
     * @var string
     *
     * @ORM\Column(name="hash", type="string", length=255, nullable=false)
     */
    private $hash;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="fecha_solicitada", type="datetime", nullable=false)
     */
    private $fechaSolicitada;

    /**
     * @var string
     *
     * @ORM\Column(name="username", type="string", length=50, nullable=false)
     * @Expose
     */
    private $username;

    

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
     * Set hash
     *
     * @param string $hash
     *
     * @return PasswordReset
     */
    public function setHash($hash)
    {
        $this->hash = $hash;
    
        return $this;
    }

    /**
     * Get hash
     *
     * @return string
     */
    public function getHash()
    {
        return $this->hash;
    }

    /**
     * Set fechaSolicitada
     *
     * @param \DateTime $fechaSolicitada
     *
     * @return PasswordReset
     */
    public function setFechaSolicitada($fechaSolicitada)
    {
        $this->fechaSolicitada = $fechaSolicitada;
    
        return $this;
    }

    /**
     * Get fechaSolicitada
     *
     * @return \DateTime
     */
     
    public function getFechaSolicitada()
    {
        return $this->fechaSolicitada;
    }

    /**
     * Set username
     *
     * @param string $username
     *
     * @return PasswordReset
     */
    public function setUsername($username)
    {
        $this->username = $username;
    
        return $this;
    }

    /**
     * Get username
     *
     * @return string
     */
    public function getUsername()
    {
        return $this->username;
    }


}
