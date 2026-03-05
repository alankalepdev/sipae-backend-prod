<?php

namespace AppBundle\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * ClaveDgp
 *
 * @ORM\Table(name="clave_dgp", indexes={@ORM\Index(name="IDX_3C2BDDFD9B9C7D", columns={"id_programa_docente"})})
 * @ORM\Entity
 */
class ClaveDgp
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
     * @ORM\Column(name="clave_carrera", type="string", length=50, nullable=false)
     */
    private $claveCarrera;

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
     * @var \DateTime
     *
     * @ORM\Column(name="ultima_actualizacion", type="datetime", nullable=false)
     */
    private $ultimaActualizacion;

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
     * Set claveCarrera
     *
     * @param string $claveCarrera
     *
     * @return ClaveDgp
     */
    public function setClaveCarrera($claveCarrera)
    {
        $this->claveCarrera = $claveCarrera;
    }

    /**
     * Get claveCarrera
     *
     * @return string
     */
    public function getClaveCarrera()
    {
        return $this->claveCarrera;
    }

    /**
     * Set idProgramaDocente
     *
     * @param \AppBundle\Entity\ProgramaDocente $idProgramaDocente
     *
     * @return ClaveDgp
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
     * Set ultimaActualizacion
     *
     * @param \DateTime $ultimaActualizacion
     *
     * @return ClaveDgp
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
}
