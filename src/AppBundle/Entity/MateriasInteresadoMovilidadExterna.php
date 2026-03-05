<?php

namespace AppBundle\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * MateriasInteresadoMovilidadExterna
 *
 * @ORM\Table(name="materias_interesado_movilidad_externa", indexes={@ORM\Index(name="IDX_9A4FE616B36DFBF4", columns={"id_materia"}), @ORM\Index(name="IDX_9A4FE616F8D2EA7A", columns={"id_interesado_movilidad_externa"})})
 * @ORM\Entity
 */
class MateriasInteresadoMovilidadExterna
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
     * @ORM\Column(name="materia_convalida", type="string", length=500, nullable=false)
     */
    private $materiaConvalida;

    /**
     * @var \AppBundle\Entity\Materias
     *
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\Materias")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_materia", referencedColumnName="id")
     * })
     */
    private $idMateria;

    /**
     * @var \AppBundle\Entity\InteresadoMovilidadExterna
     *
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\InteresadoMovilidadExterna")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_interesado_movilidad_externa", referencedColumnName="id")
     * })
     */
    private $idInteresadoMovilidadExterna;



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
     * Set materiaConvalida
     *
     * @param string $materiaConvalida
     *
     * @return MateriasInteresadoMovilidadExterna
     */
    public function setMateriaConvalida($materiaConvalida)
    {
        $this->materiaConvalida = $materiaConvalida;
    
        return $this;
    }

    /**
     * Get materiaConvalida
     *
     * @return string
     */
    public function getMateriaConvalida()
    {
        return $this->materiaConvalida;
    }

    /**
     * Set idMateria
     *
     * @param \AppBundle\Entity\Materias $idMateria
     *
     * @return MateriasInteresadoMovilidadExterna
     */
    public function setIdMateria(\AppBundle\Entity\Materias $idMateria = null)
    {
        $this->idMateria = $idMateria;
    
        return $this;
    }

    /**
     * Get idMateria
     *
     * @return \AppBundle\Entity\Materias
     */
    public function getIdMateria()
    {
        return $this->idMateria;
    }

    /**
     * Set idInteresadoMovilidadExterna
     *
     * @param \AppBundle\Entity\InteresadoMovilidadExterna $idInteresadoMovilidadExterna
     *
     * @return MateriasInteresadoMovilidadExterna
     */
    public function setIdInteresadoMovilidadExterna(\AppBundle\Entity\InteresadoMovilidadExterna $idInteresadoMovilidadExterna = null)
    {
        $this->idInteresadoMovilidadExterna = $idInteresadoMovilidadExterna;
    
        return $this;
    }

    /**
     * Get idInteresadoMovilidadExterna
     *
     * @return \AppBundle\Entity\InteresadoMovilidadExterna
     */
    public function getIdInteresadoMovilidadExterna()
    {
        return $this->idInteresadoMovilidadExterna;
    }
}
