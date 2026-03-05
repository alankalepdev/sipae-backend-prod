<?php

namespace AppBundle\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * PreguntasFrecuentes
 *
 * @ORM\Table(name="preguntas_frecuentes", indexes={@ORM\Index(name="IDX_7D2E6F2ED9B9C7D", columns={"id_programa_docente"}), @ORM\Index(name="IDX_7D2E6F2E50BDD1F3", columns={"id_estatus"}), @ORM\Index(name="IDX_7D2E6F2E57BB5014", columns={"id_clasificacion"})})
 * @ORM\Entity
 */
class PreguntasFrecuentes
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
     * @ORM\Column(name="pregunta", type="string", length=250, nullable=false)
     */
    private $pregunta;

    /**
     * @var string
     *
     * @ORM\Column(name="respuesta", type="string", length=250, nullable=false)
     */
    private $respuesta;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="ultima_actualizacion", type="datetime", nullable=false)
     */
    private $ultimaActualizacion;

    /**
     * @var \AppBundle\Entity\CatEstatusCatalogos
     *
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\CatEstatusCatalogos")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_estatus", referencedColumnName="id")
     * })
     */
    private $idEstatus;

    /**
     * @var \AppBundle\Entity\CatClasificacionPreguntasFrecuentes
     *
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\CatClasificacionPreguntasFrecuentes")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_clasificacion", referencedColumnName="id")
     * })
     */
    private $idClasificacion;

    /**
     * @var \AppBundle\Entity\ProgramaDocente
     *
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\ProgramaDocente")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_programa_docente", referencedColumnName="id")
     * })
     */
    private $idProgramaDocente;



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
     * Set pregunta
     *
     * @param string $pregunta
     *
     * @return PreguntasFrecuentes
     */
    public function setPregunta($pregunta)
    {
        $this->pregunta = $pregunta;
    
        return $this;
    }

    /**
     * Get pregunta
     *
     * @return string
     */
    public function getPregunta()
    {
        return $this->pregunta;
    }

    /**
     * Set respuesta
     *
     * @param string $respuesta
     *
     * @return PreguntasFrecuentes
     */
    public function setRespuesta($respuesta)
    {
        $this->respuesta = $respuesta;
    
        return $this;
    }

    /**
     * Get respuesta
     *
     * @return string
     */
    public function getRespuesta()
    {
        return $this->respuesta;
    }

    /**
     * Set ultimaActualizacion
     *
     * @param \DateTime $ultimaActualizacion
     *
     * @return PreguntasFrecuentes
     */
    public function setUltimaActualizacion($ultimaActualizacion)
    {
        $this->ultimaActualizacion = $ultimaActualizacion;
    
        return $this;
    }

    /**
     * Get ultimaActualizacion
     *
     * @return \DateTime
     */
    public function getUltimaActualizacion()
    {
        return $this->ultimaActualizacion;
    }

    /**
     * Set idEstatus
     *
     * @param \AppBundle\Entity\CatEstatusCatalogos $idEstatus
     *
     * @return PreguntasFrecuentes
     */
    public function setIdEstatus(\AppBundle\Entity\CatEstatusCatalogos $idEstatus = null)
    {
        $this->idEstatus = $idEstatus;
    
        return $this;
    }

    /**
     * Get idEstatus
     *
     * @return \AppBundle\Entity\CatEstatusCatalogos
     */
    public function getIdEstatus()
    {
        return $this->idEstatus;
    }

    /**
     * Set idClasificacion
     *
     * @param \AppBundle\Entity\CatClasificacionPreguntasFrecuentes $idClasificacion
     *
     * @return PreguntasFrecuentes
     */
    public function setIdClasificacion(\AppBundle\Entity\CatClasificacionPreguntasFrecuentes $idClasificacion = null)
    {
        $this->idClasificacion = $idClasificacion;
    
        return $this;
    }

    /**
     * Get idClasificacion
     *
     * @return \AppBundle\Entity\CatClasificacionPreguntasFrecuentes
     */
    public function getIdClasificacion()
    {
        return $this->idClasificacion;
    }

    /**
     * Set idProgramaDocente
     *
     * @param \AppBundle\Entity\ProgramaDocente $idProgramaDocente
     *
     * @return PreguntasFrecuentes
     */
    public function setIdProgramaDocente(\AppBundle\Entity\ProgramaDocente $idProgramaDocente = null)
    {
        $this->idProgramaDocente = $idProgramaDocente;
    
        return $this;
    }

    /**
     * Get idProgramaDocente
     *
     * @return \AppBundle\Entity\ProgramaDocente
     */
    public function getIdProgramaDocente()
    {
        return $this->idProgramaDocente;
    }
}
