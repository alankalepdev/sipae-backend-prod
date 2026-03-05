<?php

namespace AppBundle\Entity;

use Doctrine\ORM\Mapping as ORM;
use JMS\Serializer\Annotation\MaxDepth;

/**
 * MiembrosJurado
 *
 * @ORM\Table(name="miembros_jurado", indexes={@ORM\Index(name="IDX_7D20F94AF08BC2A5", columns={"id_tipo_jurado"}), @ORM\Index(name="IDX_D56ABB795B174CA7", columns={"id_comite_tutorial"}), @ORM\Index(name="IDX_7D20F94ABAFEA4C", columns={"id_profesor"})})
 * @ORM\Entity
 */
class MiembrosJurado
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
     * @var boolean
     *
     * @ORM\Column(name="presencial", type="boolean", nullable=false)
     */
    private $presencial;

    /**
     * @var \AppBundle\Entity\CatTipoJurado
     *
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\CatTipoJurado")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_tipo_jurado", referencedColumnName="id")
     * })
     */
    private $idTipoJurado;

    /**
     * @var \AppBundle\Entity\Profesores
     * @MaxDepth(3)
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\Profesores")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_profesor", referencedColumnName="id")
     * })
     */
    private $idProfesor;

    /**
     * @var \AppBundle\Entity\ComiteTutorial
     * @MaxDepth(3)
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\ComiteTutorial")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_comite_tutorial", referencedColumnName="id")
     * })
     */
    private $idComiteTutorial;

    /**
     * @var string
     *
     * @ORM\Column(name="otro", type="string", length=50, nullable=true)
     */
    private $otro;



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
     * Set presencial
     *
     * @param boolean $presencial
     *
     * @return MiembrosJurado
     */
    public function setPresencial($presencial)
    {
        $this->presencial = $presencial;
    
        return $this;
    }

    /**
     * Get presencial
     *
     * @return boolean
     */
    public function getPresencial()
    {
        return $this->presencial;
    }

    /**
     * Set idTipoJurado
     *
     * @param \AppBundle\Entity\CatTipoJurado $idTipoJurado
     *
     * @return MiembrosJurado
     */
    public function setIdTipoJurado(\AppBundle\Entity\CatTipoJurado $idTipoJurado = null)
    {
        $this->idTipoJurado = $idTipoJurado;
    
        return $this;
    }

    /**
     * Get idTipoJurado
     *
     * @return \AppBundle\Entity\CatTipoJurado
     */
    public function getIdTipoJurado()
    {
        return $this->idTipoJurado;
    }

    /**
     * Set idProfesor
     *
     * @param \AppBundle\Entity\Profesores $idProfesor
     *
     * @return MiembrosJurado
     */
    public function setIdProfesor(\AppBundle\Entity\Profesores $idProfesor = null)
    {
        $this->idProfesor = $idProfesor;
    
        return $this;
    }

    /**
     * Get idProfesor
     *
     * @return \AppBundle\Entity\Profesores
     */
    public function getIdProfesor()
    {
        return $this->idProfesor;
    }


    /**
     * Set idComiteTutorial
     *
     * @param \AppBundle\Entity\ComiteTutorial $idComiteTutorial
     *
     * @return MiembrosJurado
     */
    public function setIdComiteTutorial(\AppBundle\Entity\ComiteTutorial $idComiteTutorial = null)
    {
        $this->idComiteTutorial = $idComiteTutorial;

        return $this;
    }

    /**
     * Get idComiteTutorial
     *
     * @return \AppBundle\Entity\ComiteTutorial
     */
    public function getIdComiteTutorial()
    {
        return $this->idComiteTutorial;
    }

    /**
     * Set otro
     *
     * @param string $otro
     *
     * @return MiembrosJurado
     */
    public function setOtro($otro)
    {
        $this->otro = $otro;

        return $this;
    }

    /**
     * Get otro
     *
     * @return string
     */
    public function getOtro()
    {
        return $this->otro;
    }
}
