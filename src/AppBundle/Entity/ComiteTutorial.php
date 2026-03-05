<?php

namespace AppBundle\Entity;

use Doctrine\ORM\Mapping as ORM;
use JMS\Serializer\Annotation\MaxDepth;

/**
 * ComiteTutorial
 *
 * @ORM\Table(name="comite_tutorial", indexes={@ORM\Index(name="IDX_D56ABB796285D88B", columns={"id_profersor_lector_dos"}), @ORM\Index(name="IDX_D56ABB791CDF2D0F", columns={"id_profesor_lector_uno"}), @ORM\Index(name="IDX_D56ABB799EB5BF7A", columns={"id_estudiante"}), @ORM\Index(name="IDX_D56ABB79FEFA817C", columns={"id_examen_grado"})})
 * @ORM\Entity
 */
class ComiteTutorial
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
     * @ORM\Column(name="titulo_tesis", type="string", length=255, nullable=false)
     */
    private $tituloTesis;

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
     * @var \AppBundle\Entity\ExamenGrado
     *
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\ExamenGrado")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_examen_grado", referencedColumnName="id")
     * })
     */
    private $idExamenGrado;

    /**
     * @var \AppBundle\Entity\Profesores
     *
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\Profesores")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_profersor_lector_dos", referencedColumnName="id")
     * })
     */
    private $idProfersorLectorDos;

    /**
     * @var \AppBundle\Entity\Profesores
     *
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\Profesores")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_profesor_lector_uno", referencedColumnName="id")
     * })
     */
    private $idProfesorLectorUno;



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
     * Set tituloTesis
     *
     * @param string $tituloTesis
     *
     * @return ComiteTutorial
     */
    public function setTituloTesis($tituloTesis)
    {
        $this->tituloTesis = $tituloTesis;
    
        return $this;
    }

    /**
     * Get tituloTesis
     *
     * @return string
     */
    public function getTituloTesis()
    {
        return $this->tituloTesis;
    }

    /**
     * Set idEstudiante
     *
     * @param \AppBundle\Entity\Estudiantes $idEstudiante
     *
     * @return ComiteTutorial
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
     * Set idExamenGrado
     *
     * @param \AppBundle\Entity\ExamenGrado $idExamenGrado
     *
     * @return ComiteTutorial
     */
    public function setIdExamenGrado(\AppBundle\Entity\ExamenGrado $idExamenGrado = null)
    {
        $this->idExamenGrado = $idExamenGrado;
    
        return $this;
    }

    /**
     * Get idExamenGrado
     *
     * @return \AppBundle\Entity\ExamenGrado
     */
    public function getIdExamenGrado()
    {
        return $this->idExamenGrado;
    }

    /**
     * Set idProfersorLectorDos
     *
     * @param \AppBundle\Entity\Profesores $idProfersorLectorDos
     *
     * @return ComiteTutorial
     */
    public function setIdProfersorLectorDos(\AppBundle\Entity\Profesores $idProfersorLectorDos = null)
    {
        $this->idProfersorLectorDos = $idProfersorLectorDos;
    
        return $this;
    }

    /**
     * Get idProfersorLectorDos
     *
     * @return \AppBundle\Entity\Profesores
     */
    public function getIdProfersorLectorDos()
    {
        return $this->idProfersorLectorDos;
    }

    /**
     * Set idProfesorLectorUno
     *
     * @param \AppBundle\Entity\Profesores $idProfesorLectorUno
     *
     * @return ComiteTutorial
     */
    public function setIdProfesorLectorUno(\AppBundle\Entity\Profesores $idProfesorLectorUno = null)
    {
        $this->idProfesorLectorUno = $idProfesorLectorUno;
    
        return $this;
    }

    /**
     * Get idProfesorLectorUno
     *
     * @return \AppBundle\Entity\Profesores
     */
    public function getIdProfesorLectorUno()
    {
        return $this->idProfesorLectorUno;
    }
}
