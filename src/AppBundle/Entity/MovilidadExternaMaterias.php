<?php

namespace AppBundle\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * MovilidadExternaMaterias
 *
 * @ORM\Table(name="movilidad_externa_materias", indexes={@ORM\Index(name="IDX_7ABA9B644A7F06C9", columns={"id_movilidad_interesado"}), @ORM\Index(name="IDX_7ABA9B64B36DFBF4", columns={"id_materia"}), @ORM\Index(name="IDX_7ABA9B6493B84D11", columns={"id_movilidad_estudiante"}), @ORM\Index(name="IDX_7ABA9B6493B84Y86", columns={"id_profesor"})})
 * @ORM\Entity
 */
class MovilidadExternaMaterias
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
     * @ORM\Column(name="materia_origen", type="string", length=50, nullable=true)
     */
    private $materiaOrigen;

    /**
     * @var \AppBundle\Entity\InteresadoMovilidadExterna
     *
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\InteresadoMovilidadExterna")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_movilidad_interesado", referencedColumnName="id")
     * })
     */
    private $idMovilidadInteresado;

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
     * @var \AppBundle\Entity\EstudiantesMovilidadExterna
     *
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\EstudiantesMovilidadExterna")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_movilidad_estudiante", referencedColumnName="id")
     * })
     */
    private $idMovilidadEstudiante;

    /**
     * @var \AppBundle\Entity\Profesores
     *
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\Profesores")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_profesor", referencedColumnName="id")
     * })
     */
    private $idProfesor;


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
     * Set materiaOrigen
     *
     * @param string $materiaOrigen
     *
     * @return MovilidadExternaMaterias
     */
    public function setMateriaOrigen($materiaOrigen)
    {
        $this->materiaOrigen = $materiaOrigen;
    
        return $this;
    }

    /**
     * Get materiaOrigen
     *
     * @return string
     */
    public function getMateriaOrigen()
    {
        return $this->materiaOrigen;
    }

    /**
     * Set idMovilidadInteresado
     *
     * @param \AppBundle\Entity\InteresadoMovilidadExterna $idMovilidadInteresado
     *
     * @return MovilidadExternaMaterias
     */
    public function setIdMovilidadInteresado(\AppBundle\Entity\InteresadoMovilidadExterna $idMovilidadInteresado = null)
    {
        $this->idMovilidadInteresado = $idMovilidadInteresado;
    
        return $this;
    }

    /**
     * Get idMovilidadInteresado
     *
     * @return \AppBundle\Entity\InteresadoMovilidadExterna
     */
    public function getIdMovilidadInteresado()
    {
        return $this->idMovilidadInteresado;
    }

    /**
     * Set idMateria
     *
     * @param \AppBundle\Entity\Materias $idMateria
     *
     * @return MovilidadExternaMaterias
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
     * Set idMovilidadEstudiante
     *
     * @param \AppBundle\Entity\EstudiantesMovilidadExterna $idMovilidadEstudiante
     *
     * @return MovilidadExternaMaterias
     */
    public function setIdMovilidadEstudiante(\AppBundle\Entity\EstudiantesMovilidadExterna $idMovilidadEstudiante = null)
    {
        $this->idMovilidadEstudiante = $idMovilidadEstudiante;
    
        return $this;
    }

    /**
     * Get idMovilidadEstudiante
     *
     * @return \AppBundle\Entity\EstudiantesMovilidadExterna
     */
    public function getIdMovilidadEstudiante()
    {
        return $this->idMovilidadEstudiante;
    }

    /**
     * Set idProfesor
     *
     * @param \AppBundle\Entity\Profesores $idProfesor
     *
     * @return MovilidadExternaMaterias
     */
    public function setIdProfesor(\AppBundle\Entity\Profesores $idProfesor = null)
    {
        $this->idProfesor = $idProfesor;

        return $this;
    }

    /**
     * Get idProfesor
     *
     * @return \AppBundle\Entity\Profesores
     */
    public function getIdProfesor()
    {
        return $this->idProfesor;
    }
}
