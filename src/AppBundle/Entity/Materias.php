<?php

namespace AppBundle\Entity;

use Doctrine\ORM\Mapping as ORM;
use JMS\Serializer\Annotation\MaxDepth;

/**
 * Materias
 *
 * @ORM\Table(name="materias", indexes={@ORM\Index(name="IDX_F1B67860FB0D0145", columns={"id_tipo"}), @ORM\Index(name="IDX_F1B6786050BDD1F3", columns={"id_estatus"}), @ORM\Index(name="IDX_F1B67860AD7F6E02", columns={"id_archivo_temas_desarrollar"}), @ORM\Index(name="IDX_F1B678609A7DC3A9", columns={"id_archivo_programa_base"}), @ORM\Index(name="IDX_F1B67860D9B9C7D", columns={"id_programa_docente"}), @ORM\Index(name="IDX_F1B67260D5B9C7D", columns={"id_seriacion"})})
 * @ORM\Entity
 */
class Materias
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
     * @ORM\Column(name="clave", type="string", length=50, nullable=false)
     */
    private $clave;

    /**
     * @var string
     *
     * @ORM\Column(name="descripcion", type="string", length=500, nullable=false)
     */
    private $descripcion;

    /**
     * @var integer
     *
     * @ORM\Column(name="creditos", type="integer", nullable=false)
     */
    private $creditos;

    /**
     * @var integer
     *
     * @ORM\Column(name="horas_docente", type="integer", nullable=false)
     */
    private $horasDocente;

    /**
     * @var integer
     *
     * @ORM\Column(name="horas_independiente", type="integer", nullable=false)
     */
    private $horasIndependiente;

    /**
     * @var integer
     *
     * @ORM\Column(name="total_horas", type="integer", nullable=false)
     */
    private $totalHoras;

    /**
     * @var string
     *
     * @ORM\Column(name="modalidad", type="string", length=50, nullable=false)
     */
    private $modalidad;

    /**
     * @var string
     *
     * @ORM\Column(name="objectivo", type="string", length=1000, nullable=false)
     */
    private $objectivo;

    /**
     * @var integer
     *
     * @ORM\Column(name="sesiones", type="integer", nullable=false)
     */
    private $sesiones;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="ultima_actualizacion", type="datetime", nullable=false)
     */
    private $ultimaActualizacion;

    /**
     * @var \AppBundle\Entity\Archivos
     *
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\Archivos")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_archivo_temas_desarrollar", referencedColumnName="id")
     * })
     */
    private $idArchivoTemasDesarrollar;

    /**
     * @var \AppBundle\Entity\CatTipoMaterias
     *
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\CatTipoMaterias")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_tipo", referencedColumnName="id")
     * })
     */
    private $idTipo;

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
     * @var \AppBundle\Entity\PlantillaEditor
     * @MaxDepth(3)
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\PlantillaEditor")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_archivo_programa_base", referencedColumnName="id")
     * })
     */
    private $idArchivoProgramaBase;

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
     * @var \AppBundle\Entity\Materias
     *
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\Materias", inversedBy="childrenMateria")
     * @ORM\JoinColumn(name="id_seriacion", referencedColumnName="id")
     */
    private $idSeriacion;

    /**
     * @ORM\OneToMany(targetEntity="AppBundle\Entity\Materias", mappedBy="idSeriacion")
     */
    private $childrenMateria;

    /*public function __construct(){
        $this->childrenMateria = new \Doctrine\Common\Collections\ArrayCollection();
    }*/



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
     * Set clave
     *
     * @param string $clave
     *
     * @return Materias
     */
    public function setClave($clave)
    {
        $this->clave = strtoupper($clave);
    
        return $this;
    }

    /**
     * Get clave
     *
     * @return string
     */
    public function getClave()
    {
        return $this->clave;
    }

    /**
     * Set descripcion
     *
     * @param string $descripcion
     *
     * @return Materias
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
     * Set creditos
     *
     * @param integer $creditos
     *
     * @return Materias
     */
    public function setCreditos($creditos)
    {
        $this->creditos = $creditos;
    
        return $this;
    }

    /**
     * Get creditos
     *
     * @return integer
     */
    public function getCreditos()
    {
        return $this->creditos;
    }

    /**
     * Set horasDocente
     *
     * @param integer $horasDocente
     *
     * @return Materias
     */
    public function setHorasDocente($horasDocente)
    {
        $this->horasDocente = $horasDocente;
    
        return $this;
    }

    /**
     * Get horasDocente
     *
     * @return integer
     */
    public function getHorasDocente()
    {
        return $this->horasDocente;
    }

    /**
     * Set horasIndependiente
     *
     * @param integer $horasIndependiente
     *
     * @return Materias
     */
    public function setHorasIndependiente($horasIndependiente)
    {
        $this->horasIndependiente = $horasIndependiente;
    
        return $this;
    }

    /**
     * Get horasIndependiente
     *
     * @return integer
     */
    public function getHorasIndependiente()
    {
        return $this->horasIndependiente;
    }

    /**
     * Set totalHoras
     *
     * @param integer $totalHoras
     *
     * @return Materias
     */
    public function setTotalHoras($totalHoras)
    {
        $this->totalHoras = $totalHoras;
    
        return $this;
    }

    /**
     * Get totalHoras
     *
     * @return integer
     */
    public function getTotalHoras()
    {
        return $this->totalHoras;
    }

    /**
     * Set modalidad
     *
     * @param string $modalidad
     *
     * @return Materias
     */
    public function setModalidad($modalidad)
    {
        $this->modalidad = $modalidad;
    
        return $this;
    }

    /**
     * Get modalidad
     *
     * @return string
     */
    public function getModalidad()
    {
        return $this->modalidad;
    }

    /**
     * Set objectivo
     *
     * @param string $objectivo
     *
     * @return Materias
     */
    public function setObjectivo($objectivo)
    {
        $this->objectivo = $objectivo;
    
        return $this;
    }

    /**
     * Get objectivo
     *
     * @return string
     */
    public function getObjectivo()
    {
        return $this->objectivo;
    }

    /**
     * Set sesiones
     *
     * @param integer $sesiones
     *
     * @return Materias
     */
    public function setSesiones($sesiones)
    {
        $this->sesiones = $sesiones;
    
        return $this;
    }

    /**
     * Get sesiones
     *
     * @return integer
     */
    public function getSesiones()
    {
        return $this->sesiones;
    }

    /**
     * Set ultimaActualizacion
     *
     * @param \DateTime $ultimaActualizacion
     *
     * @return Materias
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
     * Set idArchivoTemasDesarrollar
     *
     * @param \AppBundle\Entity\Archivos $idArchivoTemasDesarrollar
     *
     * @return Materias
     */
    public function setIdArchivoTemasDesarrollar(\AppBundle\Entity\Archivos $idArchivoTemasDesarrollar = null)
    {
        $this->idArchivoTemasDesarrollar = $idArchivoTemasDesarrollar;
    
        return $this;
    }

    /**
     * Get idArchivoTemasDesarrollar
     *
     * @return \AppBundle\Entity\Archivos
     */
    public function getIdArchivoTemasDesarrollar()
    {
        return $this->idArchivoTemasDesarrollar;
    }

    /**
     * Set idTipo
     *
     * @param \AppBundle\Entity\CatTipoMaterias $idTipo
     *
     * @return Materias
     */
    public function setIdTipo(\AppBundle\Entity\CatTipoMaterias $idTipo = null)
    {
        $this->idTipo = $idTipo;
    
        return $this;
    }

    /**
     * Get idTipo
     *
     * @return \AppBundle\Entity\CatTipoMaterias
     */
    public function getIdTipo()
    {
        return $this->idTipo;
    }

    /**
     * Set idEstatus
     *
     * @param \AppBundle\Entity\CatEstatusCatalogos $idEstatus
     *
     * @return Materias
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
     * Set idArchivoProgramaBase
     *
     * @param \AppBundle\Entity\PlantillaEditor $idArchivoProgramaBase
     *
     * @return Materias
     */
    public function setIdArchivoProgramaBase(\AppBundle\Entity\PlantillaEditor $idArchivoProgramaBase = null)
    {
        $this->idArchivoProgramaBase = $idArchivoProgramaBase;
    
        return $this;
    }

    /**
     * Get idArchivoProgramaBase
     *
     * @return \AppBundle\Entity\PlantillaEditor
     */
    public function getIdArchivoProgramaBase()
    {
        return $this->idArchivoProgramaBase;
    }

    /**
     * Set idProgramaDocente
     *
     * @param \AppBundle\Entity\ProgramaDocente $idProgramaDocente
     *
     * @return Materias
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

    /**
     * Set idSeriacion
     *
     * @param \AppBundle\Entity\Materias $idSeriacion
     *
     * @return Materias
     */
    public function setIdSeriacion(\AppBundle\Entity\Materias $idSeriacion = null)
    {
        $this->idSeriacion = $idSeriacion;

        return $this;
    }

    /**
     * Get idSeriacion
     *
     * @return \AppBundle\Entity\Materias
     */
    public function getIdSeriacion()
    {
        return $this->idSeriacion;
    }



}
