<?php

namespace AppBundle\Entity;

use Doctrine\ORM\Mapping as ORM;
use JMS\Serializer\Annotation\MaxDepth;

/**
 * MovilidadInterprograma
 *
 * @ORM\Table(name="movilidad_interprograma", indexes={@ORM\Index(name="IDX_4B393A2B1168098C", columns={"id_programa_docente_cursar"}), @ORM\Index(name="IDX_4B393A2B50BDD1F3", columns={"id_estatus"}), @ORM\Index(name="IDX_4B393A2B1BE1987A", columns={"id_materia_cambiar"}), @ORM\Index(name="IDX_4B393A2B23CE051B", columns={"id_materia_cursar"}), @ORM\Index(name="IDX_4B393A2B9EB5BF7A", columns={"id_estudiante"}), @ORM\Index(name="IDX_4B393A2B1929CF49", columns={"id_archivo_carta_motivo"}), @ORM\Index(name="IDX_4B393A2B1929CF74", columns={"id_periodo_escolar"}), @ORM\Index(name="IDX_4B393A2B1929CC58", columns={"id_archivo"}), @ORM\Index(name="IDX_4B393A2B1929CZ87", columns={"id_tipo_documento"}), @ORM\Index(name="IDX_4B393A2B1929CC87", columns={"id_estatus_director"}), @ORM\Index(name="IDX_4B823A2Z1929CC91", columns={"id_estatus_movilidad"})})
 * @ORM\Entity
 */
class MovilidadInterprograma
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
     * @ORM\Column(name="comentarios", type="string", length=500, nullable=true)
     */
    private $comentarios;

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
     * @var \AppBundle\Entity\Estudiantes
     * @MaxDepth(3)
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\Estudiantes")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_estudiante", referencedColumnName="id")
     * })
     */
    private $idEstudiante;

    /**
     * @var \AppBundle\Entity\Archivos
     *
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\Archivos")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_archivo_carta_motivo", referencedColumnName="id")
     * })
     */
    private $idArchivoCartaMotivo;

    /**
     * @var \AppBundle\Entity\ProgramaDocente
     *
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\ProgramaDocente")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_programa_docente_cursar", referencedColumnName="id")
     * })
     */
    private $idProgramaDocenteCursar;

    /**
     * @var \AppBundle\Entity\EstudianteMateriaImpartida
     *
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\EstudianteMateriaImpartida")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_materia_cambiar", referencedColumnName="id")
     * })
     */
    private $idMateriaCambiar;

    /**
     * @var \AppBundle\Entity\MateriaImpartida
     *
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\MateriaImpartida")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_materia_cursar", referencedColumnName="id")
     * })
     */
    private $idMateriaCursar;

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
     * @var \AppBundle\Entity\Archivos
     *
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\Archivos")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_archivo", referencedColumnName="id")
     * })
     */
    private $idArchivo;

    /**
     * @var \AppBundle\Entity\CatTipoDocumentos
     *
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\CatTipoDocumentos")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_tipo_documento", referencedColumnName="id")
     * })
     */
    private $idTipoDocumento;

    /**
     * @var \AppBundle\Entity\CatEstatusCatalogos
     *
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\CatEstatusCatalogos")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_estatus_director", referencedColumnName="id")
     * })
     */
    private $idEstatusDirector;

    /**
     * @var \AppBundle\Entity\CatEstatusCatalogos
     *
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\CatEstatusCatalogos")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_estatus_movilidad", referencedColumnName="id")
     * })
     */
    private $idEstatusMovilidad;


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
     * Set comentarios
     *
     * @param string $comentarios
     *
     * @return MovilidadInterprograma
     */
    public function setComentarios($comentarios)
    {
        $this->comentarios = $comentarios;
    
        return $this;
    }

    /**
     * Get comentarios
     *
     * @return string
     */
    public function getComentarios()
    {
        return $this->comentarios;
    }

    /**
     * Set idEstatus
     *
     * @param \AppBundle\Entity\CatEstatusCatalogos $idEstatus
     *
     * @return MovilidadInterprograma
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
     * Set idEstudiante
     *
     * @param \AppBundle\Entity\Estudiantes $idEstudiante
     *
     * @return MovilidadInterprograma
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
     * Set idArchivoCartaMotivo
     *
     * @param \AppBundle\Entity\Archivos $idArchivoCartaMotivo
     *
     * @return MovilidadInterprograma
     */
    public function setIdArchivoCartaMotivo(\AppBundle\Entity\Archivos $idArchivoCartaMotivo = null)
    {
        $this->idArchivoCartaMotivo = $idArchivoCartaMotivo;
    
        return $this;
    }

    /**
     * Get idArchivoCartaMotivo
     *
     * @return \AppBundle\Entity\Archivos
     */
    public function getIdArchivoCartaMotivo()
    {
        return $this->idArchivoCartaMotivo;
    }

    /**
     * Set idProgramaDocenteCursar
     *
     * @param \AppBundle\Entity\ProgramaDocente $idProgramaDocenteCursar
     *
     * @return MovilidadInterprograma
     */
    public function setIdProgramaDocenteCursar(\AppBundle\Entity\ProgramaDocente $idProgramaDocenteCursar = null)
    {
        $this->idProgramaDocenteCursar = $idProgramaDocenteCursar;
    
        return $this;
    }

    /**
     * Get idProgramaDocenteCursar
     *
     * @return \AppBundle\Entity\ProgramaDocente
     */
    public function getIdProgramaDocenteCursar()
    {
        return $this->idProgramaDocenteCursar;
    }

    /**
     * Set idMateriaCambiar
     *
     * @param \AppBundle\Entity\EstudianteMateriaImpartida $idMateriaCambiar
     *
     * @return MovilidadInterprograma
     */
    public function setIdMateriaCambiar(\AppBundle\Entity\EstudianteMateriaImpartida $idMateriaCambiar = null)
    {
        $this->idMateriaCambiar = $idMateriaCambiar;
    
        return $this;
    }

    /**
     * Get idMateriaCambiar
     *
     * @return \AppBundle\Entity\EstudianteMateriaImpartida
     */
    public function getIdMateriaCambiar()
    {
        return $this->idMateriaCambiar;
    }

    /**
     * Set idMateriaCursar
     *
     * @param \AppBundle\Entity\MateriaImpartida $idMateriaCursar
     *
     * @return MovilidadInterprograma
     */
    public function setIdMateriaCursar(\AppBundle\Entity\MateriaImpartida $idMateriaCursar = null)
    {
        $this->idMateriaCursar = $idMateriaCursar;
    
        return $this;
    }

    /**
     * Get idMateriaCursar
     *
     * @return \AppBundle\Entity\MateriaImpartida
     */
    public function getIdMateriaCursar()
    {
        return $this->idMateriaCursar;
    }

    /**
     * Set idPeriodoEscolar
     *
     * @param \AppBundle\Entity\PeriodoEscolar $idPeriodoEscolar
     *
     * @return MovilidadInterprograma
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
     * Set idArchivo
     *
     * @param \AppBundle\Entity\Archivos $idArchivo
     *
     * @return MovilidadInterprograma
     */
    public function setIdArchivo(\AppBundle\Entity\Archivos $idArchivo = null)
    {
        $this->idArchivo = $idArchivo;

        return $this;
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
     * Set idTipoDocumento
     *
     * @param \AppBundle\Entity\CatTipoDocumentos $idTipoDocumento
     *
     * @return MovilidadInterprograma
     */
    public function setIdTipoDocumento(\AppBundle\Entity\CatTipoDocumentos $idTipoDocumento = null)
    {
        $this->idTipoDocumento = $idTipoDocumento;

        return $this;
    }

    /**
     * Get idTipoDocumento
     *
     * @return \AppBundle\Entity\CatTipoDocumentos
     */
    public function getIdTipoDocumento()
    {
        return $this->idTipoDocumento;
    }

    /**
     * Set idEstatusDirector
     *
     * @param \AppBundle\Entity\CatEstatusCatalogos $idEstatusDirector
     *
     * @return MovilidadInterprograma
     */
    public function setIdEstatusDirector(\AppBundle\Entity\CatEstatusCatalogos $idEstatusDirector = null)
    {
        $this->idEstatusDirector = $idEstatusDirector;

        return $this;
    }

    /**
     * Get idEstatusDirector
     *
     * @return \AppBundle\Entity\CatEstatusCatalogos
     */
    public function getIdEstatusDirector()
    {
        return $this->idEstatusDirector;
    }

    /**
     * Set idEstatusMovilidad
     *
     * @param \AppBundle\Entity\CatEstatusCatalogos $idEstatusMovilidad
     *
     * @return MovilidadInterprograma
     */
    public function setIdEstatusMovilidad(\AppBundle\Entity\CatEstatusCatalogos $idEstatusMovilidad = null)
    {
        $this->idEstatusMovilidad = $idEstatusMovilidad;

        return $this;
    }

    /**
     * Get idEstatusMovilidad
     *
     * @return \AppBundle\Entity\CatEstatusCatalogos
     */
    public function getIdEstatusMovilidad()
    {
        return $this->idEstatusMovilidad;
    }

}
