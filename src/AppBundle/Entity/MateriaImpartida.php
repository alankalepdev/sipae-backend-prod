<?php

namespace AppBundle\Entity;

use Doctrine\ORM\Mapping as ORM;
use JMS\Serializer\Annotation\MaxDepth;

/**
 * MateriaImpartida
 *
 * @ORM\Table(name="materia_impartida", indexes={@ORM\Index(name="IDX_825649B0B36DFBF4", columns={"id_materia"}), @ORM\Index(name="IDX_825649B021CF836D", columns={"id_periodo_escolar"}), @ORM\Index(name="IDX_825649B08CE6AED0", columns={"id_promocion"}), @ORM\Index(name="IDX_825649B06906181E", columns={"id_sala"}), @ORM\Index(name="IDX_825649B03CC5FAD3", columns={"id_horario"}), @ORM\Index(name="IDX_825649B0650F77B1", columns={"id_curso_optativo"}), @ORM\Index(name="IDX_825649B050BDD1F3", columns={"id_estatus"}), @ORM\Index(name="IDX_825649B09282A50E", columns={"id_temario_particular"}), @ORM\Index(name="IDX_825649B09282A50E", columns={"id_acta_calificacion"})})
 * @ORM\Entity(repositoryClass="AppBundle\Repository\MateriaImpartidaRepository")
 */
class MateriaImpartida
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
     * @var \AppBundle\Entity\Materias
     *
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\Materias")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_materia", referencedColumnName="id")
     * })
     */
    private $idMateria;

    /**
     * @var \AppBundle\Entity\TemarioParticular
     *
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\TemarioParticular")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_temario_particular", referencedColumnName="id")
     * })
     */
    private $idTemarioParticular;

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
     * @var \AppBundle\Entity\Promociones
     *
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\Promociones")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_promocion", referencedColumnName="id")
     * })
     */
    private $idPromocion;

    /**
     * @var integer
     *
     * @ORM\Column(name="numero_periodo", type="integer", nullable=true)
     */
    private $numeroPeriodo;

    /**
     * @var \AppBundle\Entity\Salas
     *
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\Salas")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_sala", referencedColumnName="id")
     * })
     */
    private $idSala;

    /**
     * @var \AppBundle\Entity\HorariosMateria
     *
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\HorariosMateria")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_horario", referencedColumnName="id")
     * })
     */
    private $idHorario;

    /**
     * @var \AppBundle\Entity\Lgac
     *
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\Lgac")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_lgac", referencedColumnName="id")
     * })
     */
    private $idLgac;

    /**
     * @var \AppBundle\Entity\Materias
     *
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\Materias")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_curso_optativo", referencedColumnName="id")
     * })
     */
    private $idCursoOptativo;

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
     * @var \AppBundle\Entity\ActaCalificacion
     *
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\ActaCalificacion")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_acta_calificacion", referencedColumnName="id")
     * })
     */
    private $idActaCalificacion;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="fecha_ultima_actualizacion", type="datetime", nullable=false)
     */
    private $ultimaActualizacion;

    /**
     * @ORM\OneToMany(targetEntity="AppBundle\Entity\ProfesorMateria", mappedBy="idMateriaImpartida")
     */
    private $profesores;

    /**
     * @ORM\OneToMany(targetEntity="AppBundle\Entity\EstudianteMateriaImpartida", mappedBy="idMateriaImpartida")
     */
    private $estudiantes;

    public function __construct() {
        $this->profesores = new \Doctrine\Common\Collections\ArrayCollection();
        $this->estudiantes = new \Doctrine\Common\Collections\ArrayCollection();
    }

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
     * Set idMateria
     *
     * @param \AppBundle\Entity\Materias $idMateria
     *
     * @return MateriaImpartida
     */
    public function setIdMateria(\AppBundle\Entity\Materias $idMateria = null)
    {
        $this->idMateria = $idMateria;

        return $this;
    }

    /**
     * Get idMateria
     *
     * @return \AppBundle\Entity\Materias
     */
    public function getIdMateria()
    {
        return $this->idMateria;
    }

    /**
     * Set idTemarioParticular
     *
     * @param \AppBundle\Entity\TemarioParticular $idTemarioParticular
     *
     * @return MateriaImpartida
     */
    public function setIdTemarioParticular(\AppBundle\Entity\TemarioParticular $idTemarioParticular = null)
    {
        $this->idTemarioParticular = $idTemarioParticular;

        return $this;
    }

    /**
     * Get idTemarioParticular
     *
     * @return \AppBundle\Entity\TemarioParticular
     */
    public function getIdTemarioParticular()
    {
        return $this->idTemarioParticular;
    }

    /**
     * Set idPeriodoEscolar
     *
     * @param \AppBundle\Entity\PeriodoEscolar $idPeriodoEscolar
     *
     * @return MateriaImpartida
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
     * Set idPromocion
     *
     * @param \AppBundle\Entity\Promociones $idPromocion
     *
     * @return MateriaImpartida
     */
    public function setIdPromocion(\AppBundle\Entity\Promociones $idPromocion = null)
    {
        $this->idPromocion = $idPromocion;

        return $this;
    }

    /**
     * Get idPromocion
     *
     * @return \AppBundle\Entity\Promociones
     */
    public function getIdPromocion()
    {
        return $this->idPromocion;
    }

    /**
     * Set numeroPeriodo
     *
     * @param integer $numeroPeriodo
     *
     * @return MateriaImpartida
     */
    public function setNumeroPeriodo($numeroPeriodo)
    {
        $this->numeroPeriodo = $numeroPeriodo;

        return $this;
    }

    /**
     * Get numeroPeriodo
     *
     * @return integer
     */
    public function getNumeroPeriodo()
    {
        return $this->numeroPeriodo;
    }

    /**
     * Set idSala
     *
     * @param \AppBundle\Entity\Salas $idSala
     *
     * @return MateriaImpartida
     */
    public function setIdSala(\AppBundle\Entity\Salas $idSala = null)
    {
        $this->idSala = $idSala;

        return $this;
    }

    /**
     * Get idSala
     *
     * @return \AppBundle\Entity\Salas
     */
    public function getIdSala()
    {
        return $this->idSala;
    }

    /**
     * Set idHorario
     *
     * @param \AppBundle\Entity\HorariosMateria $idHorario
     *
     * @return MateriaImpartida
     */
    public function setIdHorario(\AppBundle\Entity\HorariosMateria $idHorario = null)
    {
        $this->idHorario = $idHorario;

        return $this;
    }

    /**
     * Get idSala
     *
     * @return \AppBundle\Entity\HorariosMateria
     */
    public function getIdHorario()
    {
        return $this->idHorario;
    }

    /**
     * Set idLgac
     *
     * @param \AppBundle\Entity\Lgac $idLgac
     *
     * @return MateriaImpartida
     */
    public function setIdLgac(\AppBundle\Entity\Lgac $idLgac = null)
    {
        $this->idLgac = $idLgac;

        return $this;
    }

    /**
     * Get idLgac
     *
     * @return \AppBundle\Entity\Lgac
     */
    public function getIdLgac()
    {
        return $this->idLgac;
    }

    /**
     * Set idCursoOptativo
     *
     * @param \AppBundle\Entity\Materias $idCursoOptativo
     *
     * @return MateriaImpartida
     */
    public function setIdCursoOptativo(\AppBundle\Entity\Materias $idCursoOptativo = null)
    {
        $this->idCursoOptativo = $idCursoOptativo;

        return $this;
    }

    /**
     * Get idCursoOptativo
     *
     * @return \AppBundle\Entity\Materias
     */
    public function getIdCursoOptativo()
    {
        return $this->idCursoOptativo;
    }

    /**
     * Set idEstatus
     *
     * @param \AppBundle\Entity\CatEstatusCatalogos $idEstatus
     *
     * @return MateriaImpartida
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
     * Set ultimaActualizacion
     *
     * @param \DateTime $ultimaActualizacion
     *
     * @return NucleoAcademicoBasico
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
     * Set idActaCalificacion
     *
     * @param \AppBundle\Entity\ActaCalificacion $idActaCalificacion
     *
     * @return MateriaImpartida
     */
    public function setIdActaCalificacion(\AppBundle\Entity\ActaCalificacion $idActaCalificacion = null)
    {
        $this->idActaCalificacion = $idActaCalificacion;

        return $this;
    }

    /**
     * Get idActaCalificacion
     *
     * @return \AppBundle\Entity\ActaCalificacion
     */
    public function getIdActaCalificacion()
    {
        return $this->idActaCalificacion;
    }

    /**
     * @return mixed
     */
    public function getEstudiantes()
    {
        return $this->estudiantes;
    }

    /**
     * @param mixed $estudiantes
     */
    public function setEstudiantes($estudiantes)
    {
        $this->estudiantes = $estudiantes;
    }



}
