<?php

namespace AppBundle\Entity;

use Doctrine\ORM\Mapping as ORM;
use JMS\Serializer\Annotation\MaxDepth;

/**
 * RespuestasEvaluacionesDocentes
 *
 * @ORM\Table(name="respuestas_evaluaciones_docentes", indexes={@ORM\Index(name="IDX_9CDDE4CA7B674A84", columns={"id_evaluacion"}), @ORM\Index(name="IDX_9CDDE4CA665C615", columns={"id_pregunta_evaluacion"}), @ORM\Index(name="IDX_9CDDE4CA49666909", columns={"id_respuesta_evaluacion"})})
 * @ORM\Entity
 */
class RespuestasEvaluacionesDocentes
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
     * @var \AppBundle\Entity\EvaluacionesDocentes
     * @MaxDepth(4)
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\EvaluacionesDocentes")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_evaluacion", referencedColumnName="id")
     * })
     */
    private $idEvaluacion;

    /**
     * @var \AppBundle\Entity\CatPreguntasEvaluacionDocente
     *
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\CatPreguntasEvaluacionDocente")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_pregunta_evaluacion", referencedColumnName="id")
     * })
     */
    private $idPreguntaEvaluacion;

    /**
     * @var \AppBundle\Entity\CatRespuestasEvaluacionDocente
     *
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\CatRespuestasEvaluacionDocente")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_respuesta_evaluacion", referencedColumnName="id")
     * })
     */
    private $idRespuestaEvaluacion;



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
     * Set idEvaluacion
     *
     * @param \AppBundle\Entity\EvaluacionesDocentes $idEvaluacion
     *
     * @return RespuestasEvaluacionesDocentes
     */
    public function setIdEvaluacion(\AppBundle\Entity\EvaluacionesDocentes $idEvaluacion = null)
    {
        $this->idEvaluacion = $idEvaluacion;
    
        return $this;
    }

    /**
     * Get idEvaluacion
     *
     * @return \AppBundle\Entity\EvaluacionesDocentes
     */
    public function getIdEvaluacion()
    {
        return $this->idEvaluacion;
    }

    /**
     * Set idPreguntaEvaluacion
     *
     * @param \AppBundle\Entity\CatPreguntasEvaluacionDocente $idPreguntaEvaluacion
     *
     * @return RespuestasEvaluacionesDocentes
     */
    public function setIdPreguntaEvaluacion(\AppBundle\Entity\CatPreguntasEvaluacionDocente $idPreguntaEvaluacion = null)
    {
        $this->idPreguntaEvaluacion = $idPreguntaEvaluacion;
    
        return $this;
    }

    /**
     * Get idPreguntaEvaluacion
     *
     * @return \AppBundle\Entity\CatPreguntasEvaluacionDocente
     */
    public function getIdPreguntaEvaluacion()
    {
        return $this->idPreguntaEvaluacion;
    }

    /**
     * Set idRespuestaEvaluacion
     *
     * @param \AppBundle\Entity\CatRespuestasEvaluacionDocente $idRespuestaEvaluacion
     *
     * @return RespuestasEvaluacionesDocentes
     */
    public function setIdRespuestaEvaluacion(\AppBundle\Entity\CatRespuestasEvaluacionDocente $idRespuestaEvaluacion = null)
    {
        $this->idRespuestaEvaluacion = $idRespuestaEvaluacion;
    
        return $this;
    }

    /**
     * Get idRespuestaEvaluacion
     *
     * @return \AppBundle\Entity\CatRespuestasEvaluacionDocente
     */
    public function getIdRespuestaEvaluacion()
    {
        return $this->idRespuestaEvaluacion;
    }
}
