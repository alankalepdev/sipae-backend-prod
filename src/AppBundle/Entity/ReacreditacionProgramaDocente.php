<?php

namespace AppBundle\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * ReacreditacionProgramaDocente
 *
 * @ORM\Table(name="reacreditacion_programa_docente", indexes={@ORM\Index(name="IDX_981FE39ED9B9C7D", columns={"id_programa_docente"}), @ORM\Index(name="IDX_981FE39E5AFB4680", columns={"id_nivel_reacreditacion"})})
 * @ORM\Entity
 */
class ReacreditacionProgramaDocente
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
     * @var \DateTime
     *
     * @ORM\Column(name="fecha", type="datetime", nullable=false)
     */
    private $fecha;

    /**
     * @var string
     *
     * @ORM\Column(name="anios", type="string", length=50, nullable=true)
     */
    private $anios;

    /**
     * @var string
     *
     * @ORM\Column(name="comentario", type="string", length=255, nullable=true)
     */
    private $comentario;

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
     * @var \AppBundle\Entity\CatReacreditacion
     *
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\CatReacreditacion")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_nivel_reacreditacion", referencedColumnName="id")
     * })
     */
    private $idNivelReacreditacion;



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
     * Set fecha
     *
     * @param \DateTime $fecha
     *
     * @return ReacreditacionProgramaDocente
     */
    public function setFecha($fecha)
    {
        $this->fecha = $fecha;
    
        return $this;
    }

    /**
     * Get fecha
     *
     * @return \DateTime
     */
    public function getFecha()
    {
        return $this->fecha;
    }

    /**
     * Set anios
     *
     * @param string $anios
     *
     * @return ReacreditacionProgramaDocente
     */
    public function setAnios($anios)
    {
        $this->anios = $anios;

        return $this;
    }

    /**
     * Get anios
     *
     * @return string
     */
    public function getAnios()
    {
        return $this->anios;
    }

    /**
     * Set comentario
     *
     * @param string $comentario
     *
     * @return ReacreditacionProgramaDocente
     */
    public function setComentario($comentario)
    {
        $this->comentario = $comentario;
    
        return $this;
    }

    /**
     * Get comentario
     *
     * @return string
     */
    public function getComentario()
    {
        return $this->comentario;
    }

    /**
     * Set idProgramaDocente
     *
     * @param \AppBundle\Entity\ProgramaDocente $idProgramaDocente
     *
     * @return ReacreditacionProgramaDocente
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
     * Set idNivelReacreditacion
     *
     * @param \AppBundle\Entity\CatReacreditacion $idNivelReacreditacion
     *
     * @return ReacreditacionProgramaDocente
     */
    public function setIdNivelReacreditacion(\AppBundle\Entity\CatReacreditacion $idNivelReacreditacion = null)
    {
        $this->idNivelReacreditacion = $idNivelReacreditacion;
    
        return $this;
    }

    /**
     * Get idNivelReacreditacion
     *
     * @return \AppBundle\Entity\CatReacreditacion
     */
    public function getIdNivelReacreditacion()
    {
        return $this->idNivelReacreditacion;
    }
}
