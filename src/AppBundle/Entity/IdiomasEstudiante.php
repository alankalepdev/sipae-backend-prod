<?php

namespace AppBundle\Entity;

use Doctrine\ORM\Mapping as ORM;
use JMS\Serializer\Annotation\MaxDepth;

/**
 * IdiomasEstudiante
 *
 * @ORM\Table(name="idiomas_estudiante", indexes={@ORM\Index(name="IDX_2D7BB829EB5BF7A", columns={"id_estudiante"}), @ORM\Index(name="IDX_2D7BB823BFFEBE1", columns={"id_idioma"}), @ORM\Index(name="IDX_2D7BB82A19E4687", columns={"id_nivel_idioma"})})
 * @ORM\Entity
 */
class IdiomasEstudiante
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
     * @ORM\Column(name="otro", type="string", length=100, nullable=true)
     */
    private $otro;

    /**
     * @var \AppBundle\Entity\Idiomas
     *
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\Idiomas")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_idioma", referencedColumnName="id")
     * })
     */
    private $idIdioma;

    /**
     * @var \AppBundle\Entity\CatNivelIdioma
     *
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\CatNivelIdioma")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_nivel_idioma", referencedColumnName="id")
     * })
     */
    private $idNivelIdioma;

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
     * Set idioma
     *
     * @param \AppBundle\Entity\Idiomas $idIdioma
     *
     * @return IdiomasEstudiante
     */
    public function setIdIdioma(\AppBundle\Entity\Idiomas $idIdioma = null)
    {
        $this->idIdioma = $idIdioma;
    
        return $this;
    }

    /**
     * Get idIdioma
     *
     * @return \AppBundle\Entity\Idiomas
     */
    public function getIdIdioma()
    {
        return $this->idIdioma;
    }

    /**
     * Set idNivelIdioma
     *
     * @param \AppBundle\Entity\CatNivelIdioma $idNivelioma
     *
     * @return IdiomasEstudiante
     */
    public function setIdNivelIdioma(\AppBundle\Entity\CatNivelIdioma $idNivelIdioma = null)
    {
        $this->idNivelIdioma = $idNivelIdioma;
    
        return $this;
    }

    /**
     * Get idNivelIdioma
     *
     * @return \AppBundle\Entity\CatNivelIdioma
     */
    public function getIdNivelIdioma()
    {
        return $this->idNivelIdioma;
    }

    /**
     * Set idEstudiante
     *
     * @param \AppBundle\Entity\Estudiantes $idEstudiante
     *
     * @return IdiomasEstudiante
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
     * Set otro
     *
     * @param string $otro
     *
     * @return ActividadesEvaluacionContinua
     */
    public function setOtro($otro)
    {
        $this->otro = $otro;

        return $this;
    }

    /**
     * Get otro
     *
     * @return string
     */
    public function getOtro()
    {
        return $this->otro;
    }
}
