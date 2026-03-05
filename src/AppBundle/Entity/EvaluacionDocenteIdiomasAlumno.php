<?php

namespace AppBundle\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * EvaluacionDocenteIdiomasAlumno
 *
 * @ORM\Table(name="evaluacion_docente_idiomas_alumno", indexes={@ORM\Index(name="IDX_7BED9D14D9B9C9E", columns={"id_estudiante"}), @ORM\Index(name="IDX_6BED1D01EB0D0174", columns={"id_periodo"}), @ORM\Index(name="IDX_6BED1D01FB0D0286", columns={"id_estudiante_grupo_idioma"})})
 * @ORM\Entity
 */
class EvaluacionDocenteIdiomasAlumno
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
     *
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\Estudiantes")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_estudiante", referencedColumnName="id")
     * })
     */
    private $idEstudiante;

    /**
     * @var \AppBundle\Entity\PeriodoEscolar
     *
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\PeriodoEscolar")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_periodo", referencedColumnName="id")
     * })
     */
    private $idPeriodo;

    /**
     * @var \AppBundle\Entity\EstudiantesGrupoIdioma
     *
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\EstudiantesGrupoIdioma")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_estudiante_grupo_idioma", referencedColumnName="id")
     * })
     */
    private $idEstudianteGrupoIdioma;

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
     * Set idEstudiante
     *
     * @param \AppBundle\Entity\Estudiantes $idEstudiante
     *
     * @return EvaluacionDocenteIdiomasAlumno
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

    /**
     * Set idPeriodo
     *
     * @param \AppBundle\Entity\PeriodoEscolar $idPeriodo
     *
     * @return EvaluacionDocenteIdiomasAlumno
     */
    public function setIdPeriodo(\AppBundle\Entity\PeriodoEscolar $idPeriodo = null)
    {
        $this->idPeriodo = $idPeriodo;

        return $this;
    }

    /**
     * Get idPeriodo
     *
     * @return \AppBundle\Entity\PeriodoEscolar
     */
    public function getIdPeriodo()
    {
        return $this->idPeriodo;
    }

    /**
     * Set idEstudianteGrupoIdioma
     *
     * @param \AppBundle\Entity\EstudiantesGrupoIdioma $idEstudianteGrupoIdioma
     *
     * @return EvaluacionDocenteIdiomasAlumno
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
}
