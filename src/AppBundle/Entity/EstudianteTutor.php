<?php

namespace AppBundle\Entity;

use Doctrine\ORM\Mapping as ORM;
use JMS\Serializer\Annotation\MaxDepth;

/**
 * EstudianteTutor
 *
 * @ORM\Table(name="estudianteTutor", indexes={@ORM\Index(name="IDX_87E59990B0DC2A92", columns={"id_estudiante"}), @ORM\Index(name="IDX_83E539408216DA70", columns={"id_tutor"})})
 * @ORM\Entity
 */
class EstudianteTutor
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
     * @var \AppBundle\Entity\Estudiantes
     * @MaxDepth(3)
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\Estudiantes")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_estudiante", referencedColumnName="id")
     * })
     */
    private $idEstudiante;

    /**
     * @var \AppBundle\Entity\Tutores
     * @MaxDepth(3)
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\Tutores")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_tutor", referencedColumnName="id")
     * })
     */
    private $idTutor;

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
     * Set idTutor
     *
     * @param \AppBundle\Entity\Tutores $idTutor
     *
     * @return EstudianteTutor
     */
    public function setIdTutor(\AppBundle\Entity\Tutores $idTutor = null)
    {
        $this->idTutor = $idTutor;
    
        return $this;
    }

    /**
     * Get idTutor
     *
     * @return \AppBundle\Entity\Tutores
     */
    public function getIdTutor()
    {
        return $this->idTutor;
    }

    /**
     * Set idEstudiante
     *
     * @param \AppBundle\Entity\Estudiantes $idEstudiante
     *
     * @return EstudianteTutor
     */
    public function setIdEstudiante(\AppBundle\Entity\Estudiantes $idEstudiante = null)
    {
        $this->idEstudiante = $idEstudiante;

        return $this;
    }

    /**
     * Get idEstudiante
     *
     * @return \AppBundle\Entity\Estudiantes
     */
    public function getIdEstudiante()
    {
        return $this->idEstudiante;
    }
}
