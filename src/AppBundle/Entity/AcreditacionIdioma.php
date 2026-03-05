<?php

namespace AppBundle\Entity;

use Doctrine\ORM\Mapping as ORM;
use JMS\Serializer\Annotation\MaxDepth;

/**
 * AcreditacionIdioma
 *
 * @ORM\Table(name="acreditacion_idioma", indexes={@ORM\Index(name="IDX_6020EB0E9EB5BF7A", columns={"id_estudiante"}), @ORM\Index(name="IDX_6020EB0E9EB5BFB8", columns={"id_idioma"}), @ORM\Index(name="IDX_2D7BB82A19E4902", columns={"id_nivel_idioma"})})
 * @ORM\Entity
 */
class AcreditacionIdioma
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
     * @ORM\Column(name="calificacion_evaluacion_diagnostica", type="integer", nullable=true)
     */
    private $calificacionEvaluacionDiagnostica;

    /**
     * @var integer
     *
     * @ORM\Column(name="puntos_certificado", type="integer", nullable=true)
     */
    private $puntosCertificado;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="fecha_vencimiento", type="datetime", nullable=true)
     */
    private $fechaVencimiento;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="fecha_evaluacion_diagnostica", type="datetime", nullable=true)
     */
    private $fechaEvaluacionDiagnostica;

    /**
     * @var string
     *
     * @ORM\Column(name="documento_acreditacion", type="string", length=500, nullable=true)
     */
    private $documentoAcreditacion;

    /**
     * @var boolean
     *
     * @ORM\Column(name="aplica_vencimiento", type="boolean", nullable=true)
     */
    private $aplicaVencimiento;

    /**
     * @var boolean
     *
     * @ORM\Column(name="acreditado", type="boolean", nullable=true)
     */
    private $acreditado;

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
     * @var \AppBundle\Entity\Idiomas
     *
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\Idiomas")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_idioma", referencedColumnName="id")
     * })
     */
    private $idIdioma;

    /**
     * @var \AppBundle\Entity\CatNivelIdioma
     *
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\CatNivelIdioma")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_nivel_idioma", referencedColumnName="id")
     * })
     */
    private $idNivelIdioma;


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
     * Set calificacionEvaluacionDiagnostica
     *
     * @param integer $calificacionEvaluacionDiagnostica
     *
     * @return AcreditacionIdioma
     */
    public function setCalificacionEvaluacionDiagnostica($calificacionEvaluacionDiagnostica)
    {
        $this->calificacionEvaluacionDiagnostica = $calificacionEvaluacionDiagnostica;

        return $this;
    }

    /**
     * Get calificacionEvaluacionDiagnostica
     *
     * @return integer
     */
    public function getCalificacionEvaluacionDiagnostica()
    {
        return $this->calificacionEvaluacionDiagnostica;
    }

    /**
     * Set puntosCertificado
     *
     * @param integer $puntosCertificado
     *
     * @return AcreditacionIdioma
     */
    public function setPuntosCertificado($puntosCertificado)
    {
        $this->puntosCertificado = $puntosCertificado;

        return $this;
    }

    /**
     * Get puntosCertificado
     *
     * @return integer
     */
    public function getPuntosCertificado()
    {
        return $this->puntosCertificado;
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
     * Set idEstudiante
     *
     * @param \AppBundle\Entity\Estudiantes $idEstudiante
     *
     * @return AcreditacionIdioma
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
     * Set fechaVencimiento
     *
     * @param \DateTime $fechaVencimiento
     *
     * @return AcreditacionIdioma
     */
    public function setFechaVencimiento($fechaVencimiento)
    {
        $this->fechaVencimiento = $fechaVencimiento;

        return $this;
    }

    /**
     * Get fechaVencimiento
     *
     * @return \DateTime
     */
    public function getFechaVencimiento()
    {
        return $this->fechaVencimiento;
    }

    /**
     * Set fechaEvaluacionDiagnostica
     *
     * @param \DateTime $fechaEvaluacionDiagnostica
     *
     * @return AcreditacionIdioma
     */
    public function setFechaEvaluacionDiagnostica($fechaEvaluacionDiagnostica)
    {
        $this->fechaEvaluacionDiagnostica = $fechaEvaluacionDiagnostica;

        return $this;
    }

    /**
     * Get fechaEvaluacionDiagnostica
     *
     * @return \DateTime
     */
    public function getFechaEvaluacionDiagnostica()
    {
        return $this->fechaEvaluacionDiagnostica;
    }

    /**
     * Set documentoAcreditacion
     *
     * @param string $documentoAcreditacion
     *
     * @return AcreditacionIdioma
     */
    public function setDocumentoAcreditacion($documentoAcreditacion)
    {
        $this->documentoAcreditacion = $documentoAcreditacion;

        return $this;
    }

    /**
     * Get documentoAcreditacion
     *
     * @return string
     */
    public function getDocumentoAcreditacion()
    {
        return $this->documentoAcreditacion;
    }

    /**
     * Set aplicaVencimiento
     *
     * @param boolean $aplicaVencimiento
     *
     * @return AcreditacionIdioma
     */
    public function setAplicaVencimiento($aplicaVencimiento)
    {
        $this->aplicaVencimiento = $aplicaVencimiento;

        return $this;
    }

    /**
     * Get aplicaVencimiento
     *
     * @return boolean
     */
    public function getAplicaVencimiento()
    {
        return $this->aplicaVencimiento;
    }

    /**
     * Set acreditado
     *
     * @param boolean $acreditado
     *
     * @return AcreditacionIdioma
     */
    public function setAcreditado($acreditado)
    {
        $this->acreditado = $acreditado;

        return $this;
    }

    /**
     * Get acreditado
     *
     * @return boolean
     */
    public function getAcreditado()
    {
        return $this->acreditado;
    }

    /**
     * Set idIdioma
     *
     * @param \AppBundle\Entity\Idiomas $idIdioma
     *
     * @return AcreditacionIdioma
     */
    public function setIdIdioma(\AppBundle\Entity\Idiomas $idIdioma = null)
    {
        $this->idIdioma = $idIdioma;

        return $this;
    }

    /**
     * Get idIdioma
     *
     * @return \AppBundle\Entity\Idiomas
     */
    public function getIdIdioma()
    {
        return $this->idIdioma;
    }

    /**
     * Set idNivelIdioma
     *
     * @param \AppBundle\Entity\CatNivelIdioma $idNivelioma
     *
     * @return AcreditacionIdioma
     */
    public function setIdNivelIdioma(\AppBundle\Entity\CatNivelIdioma $idNivelIdioma = null)
    {
        $this->idNivelIdioma = $idNivelIdioma;

        return $this;
    }

    /**
     * Get idNivelIdioma
     *
     * @return \AppBundle\Entity\CatNivelIdioma
     */
    public function getIdNivelIdioma()
    {
        return $this->idNivelIdioma;
    }
}
