<?php

namespace AppBundle\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * EvaluacionDocenteIdiomas
 *
 * @ORM\Table(name="evaluacion_docente_idiomas", indexes={@ORM\Index(name="IDX_6BED7D23E8B9C8E", columns={"id_evaluacion_docente_idiomas_alumno"}), @ORM\Index(name="IDX_6BFD9E91FB0D0475", columns={"id_estudiante_grupo_idioma"})})
 * @ORM\Entity
 */
class EvaluacionDocenteIdiomas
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
     * @var \AppBundle\Entity\EvaluacionDocenteIdiomasAlumno
     *
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\EvaluacionDocenteIdiomasAlumno")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_evaluacion_docente_idiomas_alumno", referencedColumnName="id")
     * })
     */
    private $idEvaluacionDocenteIdiomasAlumno;

    /**
     * @var string
     *
     * @ORM\Column(name="valor", type="string", length=50, nullable=true)
     */
    private $profesor;

    /**
     * @var \AppBundle\Entity\EstudiantesGrupoIdiomas
     *
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\EstudiantesGrupoIdiomas")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_estudiante_grupo_idioma", referencedColumnName="id")
     * })
     */
    private $idEstudianteGrupoIdioma;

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
     * Set idEvaluacionDocenteIdiomasAlumno
     *
     * @param \AppBundle\Entity\EvaluacionDocenteIdiomasAlumno $idEvaluacionDocenteIdiomasAlumno
     *
     * @return EvaluacionDocenteIdiomas
     */
    public function setIdEvaluacionDocenteIdiomasAlumno(\AppBundle\Entity\EvaluacionDocenteIdiomasAlumno $idEvaluacionDocenteIdiomasAlumno = null)
    {
        $this->idEvaluacionDocenteIdiomasAlumno = $idEvaluacionDocenteIdiomasAlumno;

        return $this;
    }

    /**
     * Get idEvaluacionDocenteIdiomasAlumno
     *
     * @return \AppBundle\Entity\EvaluacionDocenteIdiomasAlumno
     */
    public function getIdEvaluacionDocenteIdiomasAlumno()
    {
        return $this->idEvaluacionDocenteIdiomasAlumno;
    }

    /**
     * Set profesor
     *
     * @param string $profesor
     *
     * @return EvaluacionDocenteIdiomas
     */
    public function setProfesor($profesor)
    {
        $this->profesor = $profesor;

        return $this;
    }

    /**
     * Get profesor
     *
     * @return string
     */
    public function getProfesor()
    {
        return $this->profesor;
    }

    /**
     * Set idEstudianteGrupoIdioma
     *
     * @param \AppBundle\Entity\EstudiantesGrupoIdioma $idEstudianteGrupoIdioma
     *
     * @return EvaluacionDocenteIdiomas
     */
    public function setIdEstudianteGrupoIdioma(\AppBundle\Entity\EstudiantesGrupoIdioma $idEstudianteGrupoIdioma = null)
    {
        $this->idEstudianteGrupoIdioma = $idEstudianteGrupoIdioma;

        return $this;
    }

    /**
     * Get idEstudianteGrupoIdioma
     *
     * @return \AppBundle\Entity\EstudiantesGrupoIdioma
     */
    public function getIdEstudianteGrupoIdioma()
    {
        return $this->idEstudianteGrupoIdioma;
    }

    /**
     * Set observaciones
     *
     * @param string $observaciones
     *
     * @return EvaluacionDocenteIdiomas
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
