<?php

namespace AppBundle\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * RespuestaEvaluacionDocenteIdiomas
 *
 * @ORM\Table(name="respuesta_evaluacion_docente_idiomas", indexes={@ORM\Index(name="IDX_6BFD8D43E9B9D8D", columns={"id_evaluacion_docente_idiomas"}), @ORM\Index(name="IDX_6BFD8D45F9B7D8D", columns={"id_respuesta_evaluacion_docente_idiomas"}), @ORM\Index(name="IDX_6BFD7D43E2BED7D", columns={"id_pregunta_evaluacion_docente_idiomas"})})
 * @ORM\Entity
 */
class RespuestaEvaluacionDocenteIdiomas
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
     * @var \AppBundle\Entity\EvaluacionDocenteIdiomas
     *
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\EvaluacionDocenteIdiomas")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_evaluacion_docente_idiomas", referencedColumnName="id")
     * })
     */
    private $idEvaluacionDocenteIdiomas;

    /**
     * @var \AppBundle\Entity\CatRespuestaEvaluacionDocenteIdiomas
     *
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\CatRespuestaEvaluacionDocenteIdiomas")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_respuesta_evaluacion_docente_idiomas", referencedColumnName="id")
     * })
     */
    private $idRespuestaEvaluacionDocenteIdiomas;

    /**
     * @var \AppBundle\Entity\CatPreguntaEvaluacionDocenteIdiomas
     *
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\CatPreguntaEvaluacionDocenteIdiomas")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_pregunta_evaluacion_docente_idiomas", referencedColumnName="id")
     * })
     */
    private $idPreguntaEvaluacionDocenteIdiomas;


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
     * Set idEvaluacionDocenteIdiomas
     *
     * @param \AppBundle\Entity\EvaluacionDocenteIdiomas $idEvaluacionDocenteIdiomas
     *
     * @return RespuestaEvaluacionDocenteIdiomas
     */
    public function setIdEvaluacionDocenteIdiomas(\AppBundle\Entity\EvaluacionDocenteIdiomas $idEvaluacionDocenteIdiomas = null)
    {
        $this->idEvaluacionDocenteIdiomas = $idEvaluacionDocenteIdiomas;

        return $this;
    }

    /**
     * Get idEvaluacionDocenteIdiomas
     *
     * @return \AppBundle\Entity\EvaluacionDocenteIdiomas
     */
    public function getIdEvaluacionDocenteIdiomas()
    {
        return $this->idEvaluacionDocenteIdiomas;
    }

    /**
     * Set idRespuestaEvaluacionDocenteIdiomas
     *
     * @param \AppBundle\Entity\CatRespuestaEvaluacionDocenteIdiomas $idRespuestaEvaluacionDocenteIdiomas
     *
     * @return RespuestaEvaluacionDocenteIdiomas
     */
    public function setIdRespuestaEvaluacionDocenteIdiomas(\AppBundle\Entity\CatRespuestaEvaluacionDocenteIdiomas $idRespuestaEvaluacionDocenteIdiomas = null)
    {
        $this->idRespuestaEvaluacionDocenteIdiomas = $idRespuestaEvaluacionDocenteIdiomas;

        return $this;
    }

    /**
     * Get idRespuestaEvaluacionDocenteIdiomas
     *
     * @return \AppBundle\Entity\CatRespuestaEvaluacionDocenteIdiomas
     */
    public function getIdRespuestaEvaluacionDocenteIdiomas()
    {
        return $this->idRespuestaEvaluacionDocenteIdiomas;
    }

    /**
     * Set idPreguntaEvaluacionDocenteIdiomas
     *
     * @param \AppBundle\Entity\CatPreguntaEvaluacionDocenteIdiomas $idPreguntaEvaluacionDocenteIdiomas
     *
     * @return RespuestaEvaluacionDocenteIdiomas
     */
    public function setIdPreguntaEvaluacionDocenteIdiomas(\AppBundle\Entity\CatPreguntaEvaluacionDocenteIdiomas $idPreguntaEvaluacionDocenteIdiomas = null)
    {
        $this->idPreguntaEvaluacionDocenteIdiomas = $idPreguntaEvaluacionDocenteIdiomas;

        return $this;
    }

    /**
     * Get idPreguntaEvaluacionDocenteIdiomas
     *
     * @return \AppBundle\Entity\CatPreguntaEvaluacionDocenteIdiomas
     */
    public function getIdPreguntaEvaluacionDocenteIdiomas()
    {
        return $this->idPreguntaEvaluacionDocenteIdiomas;
    }

}
