<?php
/**
 * Created by PhpStorm.
 * User: estelavelazquezhernandez
 * Date: 03/06/16
 * Time: 1:27 PM
 */
namespace AppBundle\Entity;

use Doctrine\ORM\Mapping as ORM;
use JMS\Serializer\Annotation\MaxDepth;

/**
 * ActividadContinuaEstudiante
 *
 * @ORM\Table(name="evaluacion_docente_alumno", indexes={@ORM\Index(name="IDX_EF687F2F57DZ5FD", columns={"id_estudiante"}), @ORM\Index(name="IDX_EF687F2F57DZ5FE", columns={"id_periodo_escolar"}), @ORM\Index(name="IDX_DCA4D2AE9EB4BF7Z", columns={"id_estudiante_movilidad_externa"})})
 * @ORM\Entity
 */
class EvaluacionDocenteAlumno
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
     * @ORM\Column(name="evaluaciones_finalizadas", type="boolean", nullable=false)
     */
    private $evaluacionesFinalizadas;

    /**
     * @var boolean
     *
     * @ORM\Column(name="estudiante_absuelto", type="boolean", nullable=false)
     */
    private $estudianteAbsuelto;

    /**
     * @var string
     *
     * @ORM\Column(name="observaciones", type="string", length=500, nullable=true)
     */
    private $observaciones;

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
     * @var \AppBundle\Entity\PeriodoEscolar
     *
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\PeriodoEscolar")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_periodo_escolar", referencedColumnName="id")
     * })
     */
    private $idPeriodoEscolar;

    /**
     * @var \AppBundle\Entity\EstudiantesMovilidadExterna
     *
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\EstudiantesMovilidadExterna")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_estudiante_movilidad_externa", referencedColumnName="id")
     * })
     */
    private $idEstudianteMovilidadExterna;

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
     * @return EvaluacionDocenteAlumno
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
     * Set idPeriodoEscolar
     *
     * @param \AppBundle\Entity\PeriodoEscolar $idPeriodoEscolar
     *
     * @return EvaluacionDocenteAlumno
     */
    public function setIdPeriodoEscolar(\AppBundle\Entity\PeriodoEscolar $idPeriodoEscolar = null)
    {
        $this->idPeriodoEscolar = $idPeriodoEscolar;

        return $this;
    }

    /**
     * Get idPeriodoEscolar
     *
     * @return \AppBundle\Entity\PeriodoEscolar
     */
    public function getIdPeriodoEscolar()
    {
        return $this->idPeriodoEscolar;
    }

    /**
     * Set evaluacionesFinalizadas
     *
     * @param boolean $evaluacionesFinalizadas
     *
     * @return EvaluacionDocenteAlumno
     */
    public function setEvaluacionesFinalizadas($evaluacionesFinalizadas)
    {
        $this->evaluacionesFinalizadas = $evaluacionesFinalizadas;

        return $this;
    }

    /**
     * Get evaluacionesFinalizadas
     *
     * @return boolean
     */
    public function getEvaluacionesFinalizadas()
    {
        return $this->evaluacionesFinalizadas;
    }

    /**
     * Set estudianteAbsuelto
     *
     * @param boolean $estudianteAbsuelto
     *
     * @return EvaluacionDocenteAlumno
     */
    public function setEstudianteAbsuelto($estudianteAdsuelto)
    {
        $this->estudianteAbsuelto = $estudianteAdsuelto;

        return $this;
    }

    /**
     * Get estudianteAdsuelto
     *
     * @return boolean
     */
    public function getEstudianteAdsuelto()
    {
        return $this->estudianteAbsuelto;
    }

    /**
     * Set observaciones
     *
     * @param string $observaciones
     *
     * @return AcreditacionIdioma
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

    /**
     * Set idEstudianteMovilidadExterna
     *
     * @param \AppBundle\Entity\EstudiantesMovilidadExterna $idEstudianteMovilidadExterna
     *
     * @return AcreditacionIdioma
     */
    public function setIdEstudianteMovilidadExterna(\AppBundle\Entity\EstudiantesMovilidadExterna $idEstudianteMovilidadExterna = null)
    {
        $this->idEstudianteMovilidadExterna = $idEstudianteMovilidadExterna;

        return $this;
    }

    /**
     * Get idEstudianteMovilidadExterna
     *
     * @return \AppBundle\Entity\EstudiantesMovilidadExterna
     */
    public function getIdEstudianteMovilidadExterna()
    {
        return $this->idEstudianteMovilidadExterna;
    }
}
