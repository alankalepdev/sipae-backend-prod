<?php

namespace AppBundle\Entity;

use Doctrine\ORM\Mapping as ORM;
use JMS\Serializer\Annotation\MaxDepth;

/**
 * RecursosRevision
 *
 * @ORM\Table(name="recursos_revision", indexes={@ORM\Index(name="IDX_F5748F8650BDD1F3", columns={"id_estatus"}), @ORM\Index(name="IDX_F5748F86970F119", columns={"id_archivo_informe_profesor"}), @ORM\Index(name="IDX_F6748F89B36DTY68", columns={"id_materia_impartida"}), @ORM\Index(name="IDX_F5748F86B36DTY68", columns={"id_estudiante"}), @ORM\Index(name="IDX_F7848F99B46DTY69", columns={"id_profesor"})})
 * @ORM\Entity
 */
class RecursosRevision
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
     * @ORM\Column(name="calificacion_original", type="integer", nullable=false)
     */
    private $calificacionOriginal;

    /**
     * @var string
     *
     * @ORM\Column(name="descripcion", type="string", length=500, nullable=false)
     */
    private $descripcion;

    /**
     * @var integer
     *
     * @ORM\Column(name="calificacion_definitiva", type="integer", nullable=true)
     */
    private $calificacionDefinitiva;

    /**
     * @var string
     *
     * @ORM\Column(name="comentarios_finales", type="string", length=500, nullable=true)
     */
    private $comentariosFinales;


    /**
     * @var \AppBundle\Entity\Archivos
     *
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\Archivos")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_archivo_informe_profesor", referencedColumnName="id")
     * })
     */
    private $idArchivoInformeProfesor;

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
     * @var \AppBundle\Entity\MateriaImpartida
     *
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\MateriaImpartida")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_materia_impartida", referencedColumnName="id")
     * })
     */
    private $idMateria;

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
     * @var \AppBundle\Entity\Profesores
     *
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\Profesores")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_profesor", referencedColumnName="id")
     * })
     */
    private $idProfesor;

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
     * Set calificacionOriginal
     *
     * @param integer $calificacionOriginal
     *
     * @return RecursosRevision
     */
    public function setCalificacionOriginal($calificacionOriginal)
    {
        $this->calificacionOriginal = $calificacionOriginal;
    
        return $this;
    }

    /**
     * Get calificacionOriginal
     *
     * @return integer
     */
    public function getCalificacionOriginal()
    {
        return $this->calificacionOriginal;
    }

    /**
     * Set descripcion
     *
     * @param string $descripcion
     *
     * @return RecursosRevision
     */
    public function setDescripcion($descripcion)
    {
        $this->descripcion = $descripcion;
    
        return $this;
    }

    /**
     * Get descripcion
     *
     * @return string
     */
    public function getDescripcion()
    {
        return $this->descripcion;
    }

    /**
     * Set calificacionDefinitiva
     *
     * @param integer $calificacionDefinitiva
     *
     * @return RecursosRevision
     */
    public function setCalificacionDefinitiva($calificacionDefinitiva)
    {
        $this->calificacionDefinitiva = $calificacionDefinitiva;
    
        return $this;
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
     * Set comentariosFinales
     *
     * @param string $comentariosFinales
     *
     * @return RecursosRevision
     */
    public function setComentariosFinales($comentariosFinales)
    {
        $this->comentariosFinales = $comentariosFinales;
    
        return $this;
    }

    /**
     * Get comentariosFinales
     *
     * @return string
     */
    public function getComentariosFinales()
    {
        return $this->comentariosFinales;
    }

    /**
     * Set idArchivoInformeProfesor
     *
     * @param \AppBundle\Entity\Archivos $idArchivoInformeProfesor
     *
     * @return RecursosRevision
     */
    public function setIdArchivoInformeProfesor(\AppBundle\Entity\Archivos $idArchivoInformeProfesor = null)
    {
        $this->idArchivoInformeProfesor = $idArchivoInformeProfesor;
    
        return $this;
    }

    /**
     * Get idArchivoInformeProfesor
     *
     * @return \AppBundle\Entity\Archivos
     */
    public function getIdArchivoInformeProfesor()
    {
        return $this->idArchivoInformeProfesor;
    }

    /**
     * Set idEstatus
     *
     * @param \AppBundle\Entity\CatEstatusCatalogos $idEstatus
     *
     * @return RecursosRevision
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
     * Set idMateria
     *
     * @param \AppBundle\Entity\MateriaImpartida $idMateria
     *
     * @return RecursosRevision
     */
    public function setIdMateria(\AppBundle\Entity\MateriaImpartida $idMateria = null)
    {
        $this->idMateria = $idMateria;

        return $this;
    }

    /**
     * Get idMateria
     *
     * @return \AppBundle\Entity\MateriaImpartida
     */
    public function getIdMateria()
    {
        return $this->idMateria;
    }

    /**
     * Set idEstudiante
     *
     * @param \AppBundle\Entity\Estudiantes $idEstudiante
     *
     * @return RecursosRevision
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
     * Set idProfesor
     *
     * @param \AppBundle\Entity\Profesores $idProfesor
     *
     * @return RecursosRevision
     */
    public function setIdProfesor(\AppBundle\Entity\Profesores $idProfesor = null)
    {
        $this->idProfesor = $idProfesor;

        return $this;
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
}
