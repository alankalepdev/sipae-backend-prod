<?php

namespace AppBundle\Entity;

use Doctrine\ORM\Mapping as ORM;
use JMS\Serializer\Annotation\MaxDepth;

/**
 * VotoAprobatorio
 *
 * @ORM\Table(name="voto_aprobatorio", indexes={@ORM\Index(name="IDX_DC0944CA9EB5BF7A", columns={"id_estudiante"}), @ORM\Index(name="IDX_DC0944CA8BAECF5", columns={"id_archivo_voto"})})
 * @ORM\Entity
 */
class VotoAprobatorio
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
     * @var \AppBundle\Entity\Estudiantes
     * @MaxDepth(3)
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\Estudiantes")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_estudiante", referencedColumnName="id")
     * })
     */
    private $idEstudiante;

    /**
     * @var \AppBundle\Entity\Archivos
     *
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\Archivos")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_archivo_voto", referencedColumnName="id")
     * })
     */
    private $idArchivoVoto;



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
     * Set idEstudiante
     *
     * @param \AppBundle\Entity\Estudiantes $idEstudiante
     *
     * @return VotoAprobatorio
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
     * Set idArchivoVoto
     *
     * @param \AppBundle\Entity\Archivos $idArchivoVoto
     *
     * @return VotoAprobatorio
     */
    public function setIdArchivoVoto(\AppBundle\Entity\Archivos $idArchivoVoto = null)
    {
        $this->idArchivoVoto = $idArchivoVoto;
    
        return $this;
    }

    /**
     * Get idArchivoVoto
     *
     * @return \AppBundle\Entity\Archivos
     */
    public function getIdArchivoVoto()
    {
        return $this->idArchivoVoto;
    }
}
