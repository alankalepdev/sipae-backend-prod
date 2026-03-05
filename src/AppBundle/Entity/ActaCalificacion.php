<?php

namespace AppBundle\Entity;

use Doctrine\ORM\Mapping as ORM;
use JMS\Serializer\Annotation\MaxDepth;

/**
 * ActaCalificacion
 *
 * @ORM\Table(name="acta_calificacion", indexes={@ORM\Index(name="IDX_BEE2F07A9EB59745", columns={"id_plan_estudio"})})
 * @ORM\Entity
 */
class ActaCalificacion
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
     * @ORM\Column(name="consecutivo", type="string", length=50, nullable=true)
     */
    private $consecutivo;

    /**
     * @var \AppBundle\Entity\PlanEstudios
     * @MaxDepth(3)
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\PlanEstudios")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_plan_estudio", referencedColumnName="id")
     * })
     */
    private $idPlanEstudio;

    /**
     * @var boolean
     *
     * @ORM\Column(name="docencia", type="boolean", nullable=false)
     */
    private $docencia;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="fecha_docencia", type="datetime", nullable=true)
     */
    private $fechaDocencia;

    /**
     * @var boolean
     *
     * @ORM\Column(name="profesor", type="boolean", nullable=false)
     */
    private $profesor;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="fecha_profesor", type="datetime", nullable=true)
     */
    private $fechaProfesor;

    /**
     * @var boolean
     *
     * @ORM\Column(name="coordinador", type="boolean", nullable=false)
     */
    private $coordinador;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="fecha_coordinador", type="datetime", nullable=true)
     */
    private $fechaCoordinador;

    /**
     * @var boolean
     *
     * @ORM\Column(name="sec_academica", type="boolean", nullable=false)
     */
    private $secAcademica;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="fecha_sec_academica", type="datetime", nullable=true)
     */
    private $fechaSecAcademica;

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
     * Set idPlanEstudio
     *
     * @param \AppBundle\Entity\PlanEstudios $idPlanEstudio
     *
     * @return ActaCalificacion
     */
    public function setIdPlanEstudio(\AppBundle\Entity\PlanEstudios $idPlanEstudio = null)
    {
        $this->idPlanEstudio = $idPlanEstudio;

        return $this;
    }

    /**
     * Get idPlanEstudio
     *
     * @return \AppBundle\Entity\PlanEstudios
     */
    public function getIdPlanEstudio()
    {
        return $this->idPlanEstudio;
    }
    /**
     * Set consecutivo
     *
     * @param string $consecutivo
     *
     * @return ActaCalificacion
     */
    public function setConsecutivo($consecutivo)
    {
        $this->consecutivo = $consecutivo;

        return $this;
    }

    /**
     * Get consecutivo
     *
     * @return string
     */
    public function getConsecutivo()
    {
        return $this->consecutivo;
    }

    /**
     * Set docencia
     *
     * @param boolean $docencia
     *
     * @return ActaCalificacion
     */
    public function setDocencia($docencia)
    {
        $this->docencia = $docencia;

        return $this;
    }

    /**
     * Get docencia
     *
     * @return boolean
     */
    public function getDocencia()
    {
        return $this->docencia;
    }

    /**
     * Set fechaDocencia
     *
     * @param \DateTime $fechaDocencia
     *
     * @return ActaCalificacion
     */
    public function setFechaDocencia($fechaDocencia)
    {
        $this->fechaDocencia = $fechaDocencia;

        return $this;
    }

    /**
     * Get fechaDocencia
     *
     * @return \DateTime
     */
    public function getFechaDocencia()
    {
        return $this->fechaDocencia;
    }

    /**
     * Set profesor
     *
     * @param boolean $profesor
     *
     * @return ActaCalificacion
     */
    public function setProfesor($profesor)
    {
        $this->profesor = $profesor;

        return $this;
    }

    /**
     * Get profesor
     *
     * @return boolean
     */
    public function getProfesor()
    {
        return $this->profesor;
    }

    /**
     * Set fechaProfesor
     *
     * @param \DateTime $fechaProfesor
     *
     * @return ActaCalificacion
     */
    public function setFechaProfesor($fechaProfesor)
    {
        $this->fechaProfesor = $fechaProfesor;

        return $this;
    }

    /**
     * Get fechaProfesor
     *
     * @return \DateTime
     */
    public function getFechaProfesor()
    {
        return $this->fechaProfesor;
    }

    /**
     * Set coordinador
     *
     * @param boolean $coordinador
     *
     * @return ActaCalificacion
     */
    public function setCoordinador($coordinador)
    {
        $this->coordinador = $coordinador;

        return $this;
    }

    /**
     * Get coordinador
     *
     * @return boolean
     */
    public function getCoordinador()
    {
        return $this->coordinador;
    }

    /**
     * Set fechaCoordinador
     *
     * @param \DateTime $fechaCoordinador
     *
     * @return ActaCalificacion
     */
    public function setFechaCoordinador($fechaCoordinador)
    {
        $this->fechaCoordinador = $fechaCoordinador;

        return $this;
    }

    /**
     * Get fechaCoordinador
     *
     * @return \DateTime
     */
    public function getFechaCoordinador()
    {
        return $this->fechaCoordinador;
    }

    /**
     * Set secAcademica
     *
     * @param boolean $secAcademica
     *
     * @return ActaCalificacion
     */
    public function setSecAcademica($secAcademica)
    {
        $this->secAcademica = $secAcademica;

        return $this;
    }

    /**
     * Get secAcademica
     *
     * @return boolean
     */
    public function getSecAcademica()
    {
        return $this->secAcademica;
    }

    /**
     * Set fechaSecAcademica
     *
     * @param \DateTime $fechaSecAcademica
     *
     * @return ActaCalificacion
     */
    public function setFechaSecAcademica($fechaSecAcademica)
    {
        $this->fechaSecAcademica = $fechaSecAcademica;

        return $this;
    }

    /**
     * Get fechaSecAcademica
     *
     * @return \DateTime
     */
    public function getFechaSecAcademica()
    {
        return $this->secAcademica;
    }

}
