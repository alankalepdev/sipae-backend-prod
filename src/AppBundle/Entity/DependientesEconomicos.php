<?php

namespace AppBundle\Entity;

use Doctrine\ORM\Mapping as ORM;
use JMS\Serializer\Annotation\MaxDepth;

/**
 * DependientesEconomicos
 *
 * @ORM\Table(name="dependientes_economicos", indexes={@ORM\Index(name="IDX_DA658D36A7194A90", columns={"id_sexo"}), @ORM\Index(name="IDX_DA658D363B94B0C1", columns={"id_parentesco"}), @ORM\Index(name="IDX_DA658D369EB5BF7A", columns={"id_estudiante"})})
 * @ORM\Entity
 */
class DependientesEconomicos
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
     * @ORM\Column(name="nombre_completo", type="string", length=100, nullable=false)
     */
    private $nombreCompleto;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="fecha_nacimiento", type="datetime", nullable=true)
     */
    private $fechaNacimiento;

    /**
     * @var string
     *
     * @ORM\Column(name="otro_parentesco", type="string", length=50, nullable=true)
     */
    private $otroParentesco;

    /**
     * @var \AppBundle\Entity\CatSexo
     *
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\CatSexo")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_sexo", referencedColumnName="id")
     * })
     */
    private $idSexo;

    /**
     * @var \AppBundle\Entity\CatParentesco
     *
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\CatParentesco")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_parentesco", referencedColumnName="id")
     * })
     */
    private $idParentesco;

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
     * Get id
     *
     * @return integer
     */
    public function getId()
    {
        return $this->id;
    }

    /**
     * Set nombreCompleto
     *
     * @param string $nombreCompleto
     *
     * @return DependientesEconomicos
     */
    public function setNombreCompleto($nombreCompleto)
    {
        $this->nombreCompleto = $nombreCompleto;
    
        return $this;
    }

    /**
     * Get nombreCompleto
     *
     * @return string
     */
    public function getNombreCompleto()
    {
        return $this->nombreCompleto;
    }

    /**
     * Set fechaNacimiento
     *
     * @param \DateTime $fechaNacimiento
     *
     * @return DependientesEconomicos
     */
    public function setFechaNacimiento($fechaNacimiento)
    {
        $this->fechaNacimiento = $fechaNacimiento;
    
        return $this;
    }

    /**
     * Get fechaNacimiento
     *
     * @return \DateTime
     */
    public function getFechaNacimiento()
    {
        return $this->fechaNacimiento;
    }

    /**
     * Set otroParentesco
     *
     * @param string $otroParentesco
     *
     * @return DependientesEconomicos
     */
    public function setOtroParentesco($otroParentesco)
    {
        $this->otroParentesco = $otroParentesco;
    
        return $this;
    }

    /**
     * Get otroParentesco
     *
     * @return string
     */
    public function getOtroParentesco()
    {
        return $this->otroParentesco;
    }

    /**
     * Set idSexo
     *
     * @param \AppBundle\Entity\CatSexo $idSexo
     *
     * @return DependientesEconomicos
     */
    public function setIdSexo(\AppBundle\Entity\CatSexo $idSexo = null)
    {
        $this->idSexo = $idSexo;
    
        return $this;
    }

    /**
     * Get idSexo
     *
     * @return \AppBundle\Entity\CatSexo
     */
    public function getIdSexo()
    {
        return $this->idSexo;
    }

    /**
     * Set idParentesco
     *
     * @param \AppBundle\Entity\CatParentesco $idParentesco
     *
     * @return DependientesEconomicos
     */
    public function setIdParentesco(\AppBundle\Entity\CatParentesco $idParentesco = null)
    {
        $this->idParentesco = $idParentesco;
    
        return $this;
    }

    /**
     * Get idParentesco
     *
     * @return \AppBundle\Entity\CatParentesco
     */
    public function getIdParentesco()
    {
        return $this->idParentesco;
    }

    /**
     * Set idEstudiante
     *
     * @param \AppBundle\Entity\Estudiantes $idEstudiante
     *
     * @return DependientesEconomicos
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
}
