<?php

namespace AppBundle\Entity;

use Doctrine\ORM\Mapping as ORM;
use JMS\Serializer\Annotation\MaxDepth;

/**
 * ReinscripcionEstudiante
 *
 * @ORM\Table(name="reinscripcion_estudiante", indexes={@ORM\Index(name="IDX_B3522F6195EAA4Q2", columns={"id_reinscripcion"}), @ORM\Index(name="IDX_B3522F61956257Q3", columns={"id_estudiante"})})
 * @ORM\Entity
 */
class ReinscripcionEstudiante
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
     * @var \AppBundle\Entity\Reinscripcion
     *
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\Reinscripcion")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_reinscripcion", referencedColumnName="id")
     * })
     */
    private $idReinscripcion;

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
     * Get id
     *
     * @return integer
     */
    public function getId()
    {
        return $this->id;
    }

    /**
     * Set idReinscripcion
     *
     * @param \AppBundle\Entity\Reinscripcion $idReinscripcion
     *
     * @return ReinscripcionEstudiante
     */
    public function getIdReinscripcion()
    {
        return $this->idReinscripcion;
    }

    /**
     * Set idReinscripcion
     *
     * @param \AppBundle\Entity\Reinscripcion $idReinscripcion
     *
     * @return ReinscripcionEstudiante
     */
    public function setIdReinscripcion($idReinscripcion)
    {
        $this->idReinscripcion = $idReinscripcion;
    }

    /**
     * Set idEstudiante
     *
     * @param \AppBundle\Entity\Estudiantes $idEstudiante
     *
     * @return ReinscripcionEstudiante
     */
    public function getIdEstudiante()
    {
        return $this->idEstudiante;
    }

    /**
     * Set idEstudiante
     *
     * @param \AppBundle\Entity\Estudiantes $idEstudiante
     *
     * @return ReinscripcionEstudiante
     */
    public function setIdEstudiante($idEstudiante)
    {
        $this->idEstudiante = $idEstudiante;
    }


}
