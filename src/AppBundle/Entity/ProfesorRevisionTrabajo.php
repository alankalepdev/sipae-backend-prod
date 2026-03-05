<?php

namespace AppBundle\Entity;

use Doctrine\ORM\Mapping as ORM;
use JMS\Serializer\Annotation\MaxDepth;

/**
 * ProfesorRevisionTrabajo
 *
 * @ORM\Table(name="profesor_revision_trabajo", indexes={@ORM\Index(name="IDX_6A9A1DF050BDF678", columns={"id_solicitud_examen_trabajo"}), @ORM\Index(name="IDX_6A9A1DF0EF438A65", columns={"id_profesor"}), @ORM\Index(name="IDX_6A9A1DF0FB0D8648", columns={"id_recurso_revision"}), @ORM\Index(name="IDX_1B0B2EG1HB9D8698", columns={"id_estatus"})})
 * @ORM\Entity
 */
class ProfesorRevisionTrabajo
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
     * @var \AppBundle\Entity\SolicitudExamenTrabajo
     *
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\SolicitudExamenTrabajo")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_solicitud_examen_trabajo", referencedColumnName="id")
     * })
     */
    private $idSolicitudExamenTrabajo;

    /**
     * @var \AppBundle\Entity\Profesores
     *
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\Profesores")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_profesor", referencedColumnName="id")
     * })
     */
    private $idProfesor;

    /**
     * @var integer
     *
     * @ORM\Column(name="calificacion_definitiva", type="integer", nullable=true)
     */
    private $calificacionDefinitiva;

    /**
     * @var \AppBundle\Entity\RecursosRevision
     *
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\RecursosRevision")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_recurso_revision", referencedColumnName="id")
     * })
     */
    private $idRecursoRevision;

    /**
     * @var string
     *
     * @ORM\Column(name="comentarios_evaluacion", type="string", length=500, nullable=true)
     */
    private $comentariosEvaluacion;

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
     * @return int
     */
    public function getId()
    {
        return $this->id;
    }

    /**
     * @param int $id
     */
    public function setId($id)
    {
        $this->id = $id;
    }


    /**
     * Set idSolicitudExamenTrabajo
     *
     * @param \AppBundle\Entity\SolicitudExamenTrabajo $idSolicitudExamenTrabajo
     *
     * @return ProfesorRevisionTrabajo
     */
    public function setIdSolicitudExamenTrabajo($idSolicitudExamenTrabajo)
    {
        $this->idSolicitudExamenTrabajo = $idSolicitudExamenTrabajo;
    }

    /**
     * Get idSolicitudExamenTrabajo
     *
     * @return \AppBundle\Entity\SolicitudExamenTrabajo
     */
    public function getIdSolicitudExamenTrabajo()
    {
        return $this->idSolicitudExamenTrabajo;
    }

    /**
     * Set idProfesor
     *
     * @param \AppBundle\Entity\Profesores $idProfesor
     *
     * @return ProfesorRevisionTrabajo
     */
    public function setIdProfesor($idProfesor)
    {
        $this->idProfesor = $idProfesor;
    }

    /**
     * Get idProfesor
     *
     * @return \AppBundle\Entity\Profesores
     */
    public function getIdProfesor()
    {
        return $this->idProfesor;
    }

    /**
     * Set calificacionDefinitiva
     *
     * @param integer $calificacionDefinitiva
     *
     * @return ProfesorRevisionTrabajo
     */
    public function setCalificacionDefinitiva($calificacionDefinitiva)
    {
        $this->calificacionDefinitiva = $calificacionDefinitiva;
    }

    /**
     * Get calificacionDefinitiva
     *
     * @return integer
     */
    public function getCalificacionDefinitiva()
    {
        return $this->calificacionDefinitiva;
    }

    /**
     * Set idRecursoRevision
     *
     * @param \AppBundle\Entity\RecursosRevision $idRecursoRevision
     *
     * @return ProfesorRevisionTrabajo
     */
    public function setIdRecursoRevision($idRecursoRevision)
    {
        $this->idRecursoRevision = $idRecursoRevision;
    }

    /**
     * Get idRecursoRevision
     *
     * @return \AppBundle\Entity\RecursosRevision
     */
    public function getIdRecursoRevision()
    {
        return $this->idRecursoRevision;
    }

    /**
     * Set comentariosEvaluacion
     *
     * @param string $comentariosEvaluacion
     *
     * @return ProfesorRevisionTrabajo
     */
    public function setComentariosEvaluacion($comentariosEvaluacion)
    {
        $this->comentariosEvaluacion = $comentariosEvaluacion;
    }

    /**
     * Get comentariosEvaluacion
     *
     * @return string
     */
    public function getComentariosEvaluacion()
    {
        return $this->comentariosEvaluacion;
    }

    /**
     * Set idEstatus
     *
     * @param \AppBundle\Entity\CatEstatusCatalogos $idEstatus
     *
     * @return Promociones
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

}
