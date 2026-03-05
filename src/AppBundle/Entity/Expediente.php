<?php

namespace AppBundle\Entity;

use Doctrine\ORM\Mapping as ORM;
use JMS\Serializer\Annotation\MaxDepth;

/**
 * Expediente
 *
 * @ORM\Table(name="expediente", indexes={@ORM\Index(name="IDX_E744C83B9EB5BF8Z", columns={"id_estudiante"}), @ORM\Index(name="IDX_E744C13B9ED5BF4Z", columns={"id_archivo"}), @ORM\Index(name="IDX_E744C13B9ED3BF4Z", columns={"id_solicitud_constancia"})})
 * @ORM\Entity
 */
class Expediente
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
     * @MaxDepth(3)
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\Estudiantes")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_estudiante", referencedColumnName="id")
     * })
     */
    private $idEstudiante;

    /**
     * @var \AppBundle\Entity\SolicitudConstancia
     * @MaxDepth(3)
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\SolicitudConstancia")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_solicitud_constancia", referencedColumnName="id")
     * })
     */
    private $idSolicitudConstancia;

    /**
     * @var \AppBundle\Entity\Archivos
     *
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\Archivos")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_archivo", referencedColumnName="id")
     * })
     */
    private $idArchivo;

    /**
     * @var text
     *
     * @ORM\Column(name="html", type="text", length=-1, nullable=true)
     */
    private $html;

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
     * @return Expediente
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
     * Set idSolicitudConstancia
     *
     * @param \AppBundle\Entity\SolicitudConstancia $idSolicitudConstancia
     *
     * @return Expediente
     */
    public function setIdSolicitudConstancia(\AppBundle\Entity\SolicitudConstancia $idSolicitudConstancia = null)
    {
        $this->idSolicitudConstancia = $idSolicitudConstancia;

        return $this;
    }

    /**
     * Get idSolicitudConstancia
     *
     * @return \AppBundle\Entity\SolicitudConstancia
     */
    public function getIdSolicitudConstancia()
    {
        return $this->idSolicitudConstancia;
    }

    /**
     * Set idArchivo
     *
     * @param \AppBundle\Entity\Archivos $idArchivo
     *
     * @return Usuarios
     */
    public function setIdArchivo($idArchivo)
    {
        $this->idArchivo = $idArchivo;
    }

    /**
     * Get idArchivo
     *
     * @return \AppBundle\Entity\Archivos
     */
    public function getIdArchivo()
    {
        return $this->idArchivo;
    }

    /**
     * @return text
     */
    public function getHtmlPlantilla()
    {
        return $this->html;
    }

    /**
     * @param text $html
     */
    public function setHtml($html)
    {
        $this->html = $html;
    }
}
