<?php

namespace AppBundle\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * GestionInstitucional
 *
 * @ORM\Table(name="gestion_institucional", indexes={@ORM\Index(name="IDX_98774331D9B9C7D", columns={"id_programa_docente"}), @ORM\Index(name="IDX_987743318CE6AED0", columns={"id_promocion"}), @ORM\Index(name="IDX_987743311377922F", columns={"id_archivo_soporte"})})
 * @ORM\Entity
 */
class GestionInstitucional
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
     * @ORM\Column(name="tramite", type="string", length=250, nullable=false)
     */
    private $tramite;

    /**
     * @var string
     *
     * @ORM\Column(name="descripcion", type="string", length=500, nullable=false)
     */
    private $descripcion;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="fecha_registro", type="datetime", nullable=false)
     */
    private $fechaRegistro;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="fecha_resolucion_dictamen", type="datetime", nullable=false)
     */
    private $fechaResolucionDictamen;

    /**
     * @var string
     *
     * @ORM\Column(name="vigencia", type="string", length=500, nullable=false)
     */
    private $vigencia;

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
     * Set tramite
     *
     * @param string $tramite
     *
     * @return GestionInstitucional
     */
    public function setTramite($tramite)
    {
        $this->tramite = $tramite;
    
        return $this;
    }

    /**
     * Get tramite
     *
     * @return string
     */
    public function getTramite()
    {
        return $this->tramite;
    }

    /**
     * Set descripcion
     *
     * @param string $descripcion
     *
     * @return GestionInstitucional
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
     * Set fechaRegistro
     *
     * @param \DateTime $fechaRegistro
     *
     * @return GestionInstitucional
     */
    public function setFechaRegistro($fechaRegistro)
    {
        $this->fechaRegistro = $fechaRegistro;
    
        return $this;
    }

    /**
     * Get fechaRegistro
     *
     * @return \DateTime
     */
    public function getFechaRegistro()
    {
        return $this->fechaRegistro;
    }

    /**
     * Set fechaResolucionDictamen
     *
     * @param \DateTime $fechaResolucionDictamen
     *
     * @return GestionInstitucional
     */
    public function setFechaResolucionDictamen($fechaResolucionDictamen)
    {
        $this->fechaResolucionDictamen = $fechaResolucionDictamen;
    
        return $this;
    }

    /**
     * Get fechaResolucionDictamen
     *
     * @return \DateTime
     */
    public function getFechaResolucionDictamen()
    {
        return $this->fechaResolucionDictamen;
    }

    /**
     * Set vigencia
     *
     * @param string $vigencia
     *
     * @return GestionInstitucional
     */
    public function setVigencia($vigencia)
    {
        $this->vigencia = $vigencia;
    
        return $this;
    }

    /**
     * Get vigencia
     *
     * @return string
     */
    public function getVigencia()
    {
        return $this->vigencia;
    }

    /**
     * Set idPromocion
     *
     * @param \AppBundle\Entity\Promociones $idPromocion
     *
     * @return GestionInstitucional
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
     * Set idProgramaDocente
     *
     * @param \AppBundle\Entity\ProgramaDocente $idProgramaDocente
     *
     * @return GestionInstitucional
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
