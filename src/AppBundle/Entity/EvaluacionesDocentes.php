<?php

namespace AppBundle\Entity;

use Doctrine\ORM\Mapping as ORM;
use JMS\Serializer\Annotation\MaxDepth;

/**
 * EvaluacionesDocentes
 *
 * @ORM\Table(name="evaluaciones_docentes", indexes={@ORM\Index(name="IDX_3D4F4294F77B2F1", columns={"id_estudiante_materia_impartida"})})
 * @ORM\Entity
 */
class EvaluacionesDocentes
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
     * @var integer
     *
     * @ORM\Column(name="id_profesor", type="integer", nullable=false)
     */
    private $idProfesor;

    /**
     * @var \AppBundle\Entity\EstudianteMateriaImpartida
     * @MaxDepth(2)
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\EstudianteMateriaImpartida")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_estudiante_materia_impartida", referencedColumnName="id")
     * })
     */
    private $idEstudianteMateriaImpartida;

    /**
     * @var string
     *
     * @ORM\Column(name="observaciones", type="string", length=1000, nullable=true)
     */
    private $observaciones;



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
     * Set idProfesor
     *
     * @param integer $idProfesor
     *
     * @return EvaluacionesDocentes
     */
    public function setIdProfesor($idProfesor)
    {
        $this->idProfesor = $idProfesor;

        return $this;
    }

    /**
     * Get idProfesor
     *
     * @return integer
     */
    public function getIdProfesor()
    {
        return $this->idProfesor;
    }

    /**
     * Set idEstudianteMateriaImpartida
     *
     * @param \AppBundle\Entity\EstudianteMateriaImpartida $idEstudianteMateriaImpartida
     *
     * @return EvaluacionesDocentes
     */
    public function setIdEstudianteMateriaImpartida(\AppBundle\Entity\EstudianteMateriaImpartida $idEstudianteMateriaImpartida = null)
    {
        $this->idEstudianteMateriaImpartida = $idEstudianteMateriaImpartida;

        return $this;
    }

    /**
     * Get idEstudianteMateriaImpartida
     *
     * @return \AppBundle\Entity\EstudianteMateriaImpartida
     */
    public function getIdEstudianteMateriaImpartida()
    {
        return $this->idEstudianteMateriaImpartida;
    }

    /**
     * Set observaciones
     *
     * @param string $observaciones
     *
     * @return EvaluacionesDocentes
     */
    public function setObservaciones($observaciones)
    {
        $this->observaciones = $observaciones;

        return $this;
    }

    /**
     * Get observaciones
     *
     * @return string
     */
    public function getObservaciones()
    {
        return $this->observaciones;
    }
}
