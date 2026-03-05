<?php

namespace AppBundle\Entity;

use Doctrine\ORM\Mapping as ORM;
use JMS\Serializer\Annotation\MaxDepth;

/**
 * ExamenGrado
 *
 * @ORM\Table(name="examen_grado", indexes={@ORM\Index(name="IDX_DD3BF40E8C51B4D8", columns={"id_dictamen"}), @ORM\Index(name="IDX_DD3BF40E6906181E", columns={"id_sala"}), @ORM\Index(name="IDX_DD3BF40E9EB5BF7A", columns={"id_estudiante"})})
 * @ORM\Entity
 */
class ExamenGrado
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
     * @ORM\Column(name="dictamen_texto", type="string", length=50, nullable=true)
     */
    private $dictamenTexto;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="fecha_examen", type="datetime", nullable=true)
     */
    private $fechaExamen;

    /**
     * @var boolean
     *
     * @ORM\Column(name="total_asginatura", type="boolean", nullable=true)
     */
    private $totalAsginatura;

    /**
     * @var boolean
     *
     * @ORM\Column(name="idioma_1", type="boolean", nullable=true)
     */
    private $idioma1;

    /**
     * @var boolean
     *
     * @ORM\Column(name="idioma_2", type="boolean", nullable=true)
     */
    private $idioma2;

    /**
     * @var boolean
     *
     * @ORM\Column(name="no_adeudos", type="boolean", nullable=true)
     */
    private $noAdeudos;

    /**
     * @var boolean
     *
     * @ORM\Column(name="votos_aprobatorios", type="boolean", nullable=true)
     */
    private $votosAprobatorios;

    /**
     * @var boolean
     *
     * @ORM\Column(name="aprobar_examen", type="boolean", nullable=true)
     */
    private $aprobarExamen;

    /**
     * @var boolean
     *
     * @ORM\Column(name="fotos", type="boolean", nullable=true)
     */
    private $fotos;

    /**
     * @var string
     *
     * @ORM\Column(name="total_asginatura_c", type="string", length=500, nullable=true)
     */
    private $totalAsginaturaC;

    /**
     * @var string
     *
     * @ORM\Column(name="idioma_1_c", type="string", length=500, nullable=true)
     */
    private $idioma1C;

    /**
     * @var string
     *
     * @ORM\Column(name="idioma_2_c", type="string", length=500, nullable=true)
     */
    private $idioma2C;

    /**
     * @var string
     *
     * @ORM\Column(name="no_adeudos_c", type="string", length=500, nullable=true)
     */
    private $noAdeudosC;

    /**
     * @var string
     *
     * @ORM\Column(name="votos_aprobatorios_c", type="string", length=500, nullable=true)
     */
    private $votosAprobatoriosC;

    /**
     * @var string
     *
     * @ORM\Column(name="aprobar_examen_c", type="string", length=500, nullable=true)
     */
    private $aprobarExamenC;

    /**
     * @var string
     *
     * @ORM\Column(name="fotos_c", type="string", length=500, nullable=true)
     */
    private $fotosC;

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
     * @var \AppBundle\Entity\Estudiantes
     * @MaxDepth(3)
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\Estudiantes")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_estudiante", referencedColumnName="id")
     * })
     */
    private $idEstudiante;

    /**
     * @var \AppBundle\Entity\CatDictamen
     *
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\CatDictamen")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_dictamen", referencedColumnName="id")
     * })
     */
    private $idDictamen;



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
     * Set dictamenTexto
     *
     * @param string $dictamenTexto
     *
     * @return ExamenGrado
     */
    public function setDictamenTexto($dictamenTexto)
    {
        $this->dictamenTexto = $dictamenTexto;
    
        return $this;
    }

    /**
     * Get dictamenTexto
     *
     * @return string
     */
    public function getDictamenTexto()
    {
        return $this->dictamenTexto;
    }

    /**
     * Set fechaExamen
     *
     * @param \DateTime $fechaExamen
     *
     * @return ExamenGrado
     */
    public function setFechaExamen($fechaExamen)
    {
        $this->fechaExamen = $fechaExamen;
    
        return $this;
    }

    /**
     * Get fechaExamen
     *
     * @return \DateTime
     */
    public function getFechaExamen()
    {
        return $this->fechaExamen;
    }

    /**
     * Set totalAsginatura
     *
     * @param boolean $totalAsginatura
     *
     * @return ExamenGrado
     */
    public function setTotalAsginatura($totalAsginatura)
    {
        $this->totalAsginatura = $totalAsginatura;
    
        return $this;
    }

    /**
     * Get totalAsginatura
     *
     * @return boolean
     */
    public function getTotalAsginatura()
    {
        return $this->totalAsginatura;
    }

    /**
     * Set idioma1
     *
     * @param boolean $idioma1
     *
     * @return ExamenGrado
     */
    public function setIdioma1($idioma1)
    {
        $this->idioma1 = $idioma1;
    
        return $this;
    }

    /**
     * Get idioma1
     *
     * @return boolean
     */
    public function getIdioma1()
    {
        return $this->idioma1;
    }

    /**
     * Set idioma2
     *
     * @param boolean $idioma2
     *
     * @return ExamenGrado
     */
    public function setIdioma2($idioma2)
    {
        $this->idioma2 = $idioma2;
    
        return $this;
    }

    /**
     * Get idioma2
     *
     * @return boolean
     */
    public function getIdioma2()
    {
        return $this->idioma2;
    }

    /**
     * Set noAdeudos
     *
     * @param boolean $noAdeudos
     *
     * @return ExamenGrado
     */
    public function setNoAdeudos($noAdeudos)
    {
        $this->noAdeudos = $noAdeudos;
    
        return $this;
    }

    /**
     * Get noAdeudos
     *
     * @return boolean
     */
    public function getNoAdeudos()
    {
        return $this->noAdeudos;
    }

    /**
     * Set votosAprobatorios
     *
     * @param boolean $votosAprobatorios
     *
     * @return ExamenGrado
     */
    public function setVotosAprobatorios($votosAprobatorios)
    {
        $this->votosAprobatorios = $votosAprobatorios;
    
        return $this;
    }

    /**
     * Get votosAprobatorios
     *
     * @return boolean
     */
    public function getVotosAprobatorios()
    {
        return $this->votosAprobatorios;
    }

    /**
     * Set aprobarExamen
     *
     * @param boolean $aprobarExamen
     *
     * @return ExamenGrado
     */
    public function setAprobarExamen($aprobarExamen)
    {
        $this->aprobarExamen = $aprobarExamen;
    
        return $this;
    }

    /**
     * Get aprobarExamen
     *
     * @return boolean
     */
    public function getAprobarExamen()
    {
        return $this->aprobarExamen;
    }

    /**
     * Set fotos
     *
     * @param boolean $fotos
     *
     * @return ExamenGrado
     */
    public function setFotos($fotos)
    {
        $this->fotos = $fotos;
    
        return $this;
    }

    /**
     * Get fotos
     *
     * @return boolean
     */
    public function getFotos()
    {
        return $this->fotos;
    }

    /**
     * Set totalAsginaturaC
     *
     * @param string $totalAsginaturaC
     *
     * @return ExamenGrado
     */
    public function setTotalAsginaturaC($totalAsginaturaC)
    {
        $this->totalAsginaturaC = $totalAsginaturaC;
    
        return $this;
    }

    /**
     * Get totalAsginaturaC
     *
     * @return string
     */
    public function getTotalAsginaturaC()
    {
        return $this->totalAsginaturaC;
    }

    /**
     * Set idioma1C
     *
     * @param string $idioma1C
     *
     * @return ExamenGrado
     */
    public function setIdioma1C($idioma1C)
    {
        $this->idioma1C = $idioma1C;
    
        return $this;
    }

    /**
     * Get idioma1C
     *
     * @return string
     */
    public function getIdioma1C()
    {
        return $this->idioma1C;
    }

    /**
     * Set idioma2C
     *
     * @param string $idioma2C
     *
     * @return ExamenGrado
     */
    public function setIdioma2C($idioma2C)
    {
        $this->idioma2C = $idioma2C;
    
        return $this;
    }

    /**
     * Get idioma2C
     *
     * @return string
     */
    public function getIdioma2C()
    {
        return $this->idioma2C;
    }

    /**
     * Set noAdeudosC
     *
     * @param string $noAdeudosC
     *
     * @return ExamenGrado
     */
    public function setNoAdeudosC($noAdeudosC)
    {
        $this->noAdeudosC = $noAdeudosC;
    
        return $this;
    }

    /**
     * Get noAdeudosC
     *
     * @return string
     */
    public function getNoAdeudosC()
    {
        return $this->noAdeudosC;
    }

    /**
     * Set votosAprobatoriosC
     *
     * @param string $votosAprobatoriosC
     *
     * @return ExamenGrado
     */
    public function setVotosAprobatoriosC($votosAprobatoriosC)
    {
        $this->votosAprobatoriosC = $votosAprobatoriosC;
    
        return $this;
    }

    /**
     * Get votosAprobatoriosC
     *
     * @return string
     */
    public function getVotosAprobatoriosC()
    {
        return $this->votosAprobatoriosC;
    }

    /**
     * Set aprobarExamenC
     *
     * @param string $aprobarExamenC
     *
     * @return ExamenGrado
     */
    public function setAprobarExamenC($aprobarExamenC)
    {
        $this->aprobarExamenC = $aprobarExamenC;
    
        return $this;
    }

    /**
     * Get aprobarExamenC
     *
     * @return string
     */
    public function getAprobarExamenC()
    {
        return $this->aprobarExamenC;
    }

    /**
     * Set fotosC
     *
     * @param string $fotosC
     *
     * @return ExamenGrado
     */
    public function setFotosC($fotosC)
    {
        $this->fotosC = $fotosC;
    
        return $this;
    }

    /**
     * Get fotosC
     *
     * @return string
     */
    public function getFotosC()
    {
        return $this->fotosC;
    }

    /**
     * Set idSala
     *
     * @param \AppBundle\Entity\Salas $idSala
     *
     * @return ExamenGrado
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
     * Set idEstudiante
     *
     * @param \AppBundle\Entity\Estudiantes $idEstudiante
     *
     * @return ExamenGrado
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
     * Set idDictamen
     *
     * @param \AppBundle\Entity\CatDictamen $idDictamen
     *
     * @return ExamenGrado
     */
    public function setIdDictamen(\AppBundle\Entity\CatDictamen $idDictamen = null)
    {
        $this->idDictamen = $idDictamen;
    
        return $this;
    }

    /**
     * Get idDictamen
     *
     * @return \AppBundle\Entity\CatDictamen
     */
    public function getIdDictamen()
    {
        return $this->idDictamen;
    }
}
