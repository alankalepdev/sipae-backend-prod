<?php

namespace AppBundle\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * DatosAcademicosMovilidadExterna
 *
 * @ORM\Table(name="datos_academicos_movilidad_externa")
 * @ORM\Entity
 */
class DatosAcademicosMovilidadExterna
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
     * @var string
     *
     * @ORM\Column(name="programa_academico", type="string", length=50, nullable=false)
     */
    private $programaAcademico;

    /**
     * @var string
     *
     * @ORM\Column(name="institucion", type="string", length=50, nullable=false)
     */
    private $institucion;

    /**
     * @var string
     *
     * @ORM\Column(name="facultad", type="string", length=50, nullable=false)
     */
    private $facultad;

    /**
     * @var integer
     *
     * @ORM\Column(name="total_semestre", type="integer", nullable=false)
     */
    private $totalSemestre;

    /**
     * @var integer
     *
     * @ORM\Column(name="semestre", type="integer", nullable=false)
     */
    private $semestre;

    /**
     * @var string
     *
     * @ORM\Column(name="promedio_general", type="string", length=50, nullable=true)
     */
    private $promedioGeneral;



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
     * Set programaAcademico
     *
     * @param string $programaAcademico
     *
     * @return DatosAcademicosMovilidadExterna
     */
    public function setProgramaAcademico($programaAcademico)
    {
        $this->programaAcademico = $programaAcademico;
    
        return $this;
    }

    /**
     * Get programaAcademico
     *
     * @return string
     */
    public function getProgramaAcademico()
    {
        return $this->programaAcademico;
    }

    /**
     * Set institucion
     *
     * @param string $institucion
     *
     * @return DatosAcademicosMovilidadExterna
     */
    public function setInstitucion($institucion)
    {
        $this->institucion = $institucion;
    
        return $this;
    }

    /**
     * Get institucion
     *
     * @return string
     */
    public function getInstitucion()
    {
        return $this->institucion;
    }

    /**
     * Set facultad
     *
     * @param string $facultad
     *
     * @return DatosAcademicosMovilidadExterna
     */
    public function setFacultad($facultad)
    {
        $this->facultad = $facultad;
    
        return $this;
    }

    /**
     * Get facultad
     *
     * @return string
     */
    public function getFacultad()
    {
        return $this->facultad;
    }

    /**
     * Set totalSemestre
     *
     * @param integer $totalSemestre
     *
     * @return DatosAcademicosMovilidadExterna
     */
    public function setTotalSemestre($totalSemestre)
    {
        $this->totalSemestre = $totalSemestre;
    
        return $this;
    }

    /**
     * Get totalSemestre
     *
     * @return integer
     */
    public function getTotalSemestre()
    {
        return $this->totalSemestre;
    }

    /**
     * Set semestre
     *
     * @param integer $semestre
     *
     * @return DatosAcademicosMovilidadExterna
     */
    public function setSemestre($semestre)
    {
        $this->semestre = $semestre;
    
        return $this;
    }

    /**
     * Get semestre
     *
     * @return integer
     */
    public function getSemestre()
    {
        return $this->semestre;
    }

    /**
     * Set promedioGeneral
     *
     * @param string $promedioGeneral
     *
     * @return DatosAcademicosMovilidadExterna
     */
    public function setPromedioGeneral($promedioGeneral)
    {
        $this->promedioGeneral = $promedioGeneral;

        return $this;
    }

    /**
     * Get institucion
     *
     * @return string
     */
    public function getPromedioGeneral()
    {
        return $this->promedioGeneral;
    }
}
