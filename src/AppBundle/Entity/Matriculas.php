<?php

namespace AppBundle\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * Matriculas
 *
 * @ORM\Table(name="matriculas", indexes={@ORM\Index(name="IDX_86C967BCD9B9C7D", columns={"id_programa_docente"})})
 * @ORM\Entity
 */
class Matriculas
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
     * @ORM\Column(name="anio", type="string", length=2, nullable=false)
     */
    private $anio;

    /**
     * @var string
     *
     * @ORM\Column(name="consecutivo", type="string", length=50, nullable=false)
     */
    private $consecutivo;

    /**
     * @var boolean
     *
     * @ORM\Column(name="extranjero", type="boolean", nullable=false)
     */
    private $extranjero;

    /**
     * @var string
     *
     * @ORM\Column(name="matriculaCompleta", type="string", length=100, nullable=true)
     */
    private $matriculaCompleta;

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
     * Set anio
     *
     * @param string $anio
     *
     * @return Matriculas
     */
    public function setAnio($anio)
    {
        $this->anio = $anio;
    
        return $this;
    }

    /**
     * Get anio
     *
     * @return string
     */
    public function getAnio()
    {
        return $this->anio;
    }

    /**
     * Set consecutivo
     *
     * @param string $consecutivo
     *
     * @return Matriculas
     */
    public function setConsecutivo($consecutivo)
    {
        $this->consecutivo = $consecutivo;
    
        return $this;
    }

    /**
     * Get consecutivo
     *
     * @return string
     */
    public function getConsecutivo()
    {
        return $this->consecutivo;
    }

    /**
     * Set extranjero
     *
     * @param boolean $extranjero
     *
     * @return Matriculas
     */
    public function setExtranjero($extranjero)
    {
        $this->extranjero = $extranjero;
    
        return $this;
    }

    /**
     * Get extranjero
     *
     * @return boolean
     */
    public function getExtranjero()
    {
        return $this->extranjero;
    }

    /**
     * Set matriculaCompleta
     *
     * @param string $matriculaCompleta
     *
     * @return Matriculas
     */
    public function setMatriculaCompleta($matriculaCompleta)
    {
        $this->matriculaCompleta = $matriculaCompleta;

        return $this;
    }

    /**
     * Get matriculaCompleta
     *
     * @return string
     */
    public function getMatriculaCompleta()
    {
        return $this->matriculaCompleta;
    }

    /**
     * Set idProgramaDocente
     *
     * @param \AppBundle\Entity\ProgramaDocente $idProgramaDocente
     *
     * @return Matriculas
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
     * @return Promociones
     */
    public function getIdPromocion()
    {
        return $this->idPromocion;
    }

    /**
     * @param Promociones $idPromocion
     */
    public function setIdPromocion($idPromocion)
    {
        $this->idPromocion = $idPromocion;
    }
}
