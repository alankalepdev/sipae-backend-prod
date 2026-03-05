<?php

namespace AppBundle\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * Reinscripcion
 *
 * @ORM\Table(name="reinscripcion", indexes={@ORM\Index(name="IDX_B3522F6195EAA4L2", columns={"id_periodo_actual"}), @ORM\Index(name="IDX_B3522F61956257L3", columns={"id_periodo_nuevo"}), @ORM\Index(name="IDX_B3522F615658D4L4", columns={"id_promocion"})})
 * @ORM\Entity
 */
class Reinscripcion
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
     * @ORM\Column(name="estudiantes_procesados", type="integer", nullable=false)
     */
    private $estudiantesProcesados;

    /**
     * @var integer
     *
     * @ORM\Column(name="total_estudiantes", type="integer", nullable=false)
     */
    private $totalEstudiantes;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="fecha_reinscripcion", type="datetime", nullable=false)
     */
    private $fechaReinscripcion;

    /**
     * @var \AppBundle\Entity\PeriodoEscolar
     *
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\PeriodoEscolar")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_periodo_actual", referencedColumnName="id")
     * })
     */
    private $idPeriodoActual;

    /**
     * @var \AppBundle\Entity\PeriodoEscolar
     *
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\PeriodoEscolar")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_periodo_nuevo", referencedColumnName="id")
     * })
     */
    private $idPeriodoNuevo;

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
     * Get id
     *
     * @return integer
     */
    public function getId()
    {
        return $this->id;
    }

    /**
     * Set estudiantesProcesados
     *
     * @param integer $estudiantesProcesados
     *
     * @return Reinscripcion
     */
    public function getEstudiantesProcesados()
    {
        return $this->estudiantesProcesados;
    }

    /**
     * Get estudiantesProcesados
     *
     * @return integer
     */
    public function setEstudiantesProcesados($estudiantesProcesados)
    {
        $this->estudiantesProcesados = $estudiantesProcesados;
    }

    /**
     * Set totalEstudiantes
     *
     * @param integer $totalEstudiantes
     *
     * @return Reinscripcion
     */
    public function getTotalEstudiantes()
    {
        return $this->totalEstudiantes;
    }

    /**
     * Get totalEstudiantes
     *
     * @return integer
     */
    public function setTotalEstudiantes($totalEstudiantes)
    {
        $this->totalEstudiantes = $totalEstudiantes;
    }

    /**
     * Set fechaReinscripcion
     *
     * @param \DateTime $fechaReinscripcion
     *
     * @return Reinscripcion
     */
    public function getFechaReinscripcion()
    {
        return $this->fechaReinscripcion;
    }

    /**
     * Get fechaReinscripcion
     *
     * @return \DateTime
     */
    public function setFechaReinscripcion($fechaReinscripcion)
    {
        $this->fechaReinscripcion = $fechaReinscripcion;
    }

    /**
     * Set idPeriodoActual
     *
     * @param \AppBundle\Entity\PeriodoEscolar $idPeriodoActual
     *
     * @return Reinscripcion
     */
    public function getIdPeriodoActual()
    {
        return $this->idPeriodoActual;
    }

    /**
     * Set idPeriodoActual
     *
     * @param \AppBundle\Entity\PeriodoEscolar $idPeriodoActual
     *
     * @return Reinscripcion
     */
    public function setIdPeriodoActual($idPeriodoActual)
    {
        $this->idPeriodoActual = $idPeriodoActual;
    }

    /**
     * Set idPeriodoNuevo
     *
     * @param \AppBundle\Entity\PeriodoEscolar $idPeriodoNuevo
     *
     * @return Reinscripcion
     */
    public function getIdPeriodoNuevo()
    {
        return $this->idPeriodoNuevo;
    }

    /**
     * Set idPeriodoNuevo
     *
     * @param \AppBundle\Entity\PeriodoEscolar $idPeriodoNuevo
     *
     * @return Reinscripcion
     */
    public function setIdPeriodoNuevo($idPeriodoNuevo)
    {
        $this->idPeriodoNuevo = $idPeriodoNuevo;
    }

    /**
     * Set idPromocion
     *
     * @param \AppBundle\Entity\Promociones $idPromocion
     *
     * @return Reinscripcion
     */
    public function getIdPromocion()
    {
        return $this->idPromocion;
    }

    /**
     * Set idPromocion
     *
     * @param \AppBundle\Entity\Promociones $idPromocion
     *
     * @return Reinscripcion
     */
    public function setIdPromocion($idPromocion)
    {
        $this->idPromocion = $idPromocion;
    }


}
