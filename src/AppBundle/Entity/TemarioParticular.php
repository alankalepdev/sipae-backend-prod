<?php

namespace AppBundle\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * TemarioParticular
 *
 * @ORM\Table(name="temario_particular", indexes={@ORM\Index(name="IDX_BF121228B36DRJ45", columns={"id_archivo_temario"}), @ORM\Index(name="IDX_BF121228B36DRJ46", columns={"id_profesor"})})
 * @ORM\Entity
 */
class TemarioParticular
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
     * @var integer
     *
     * @ORM\Column(name="horas_campo", type="integer", nullable=false)
     */
    private $horasCampo;

    /**
     * @var string
     *
     * @ORM\Column(name="comentarios", type="string", length=500, nullable=true)
     */
    private $comentarios;

    /**
     * @var \AppBundle\Entity\Archivos
     *
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\Archivos")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_archivo_temario", referencedColumnName="id")
     * })
     */
    private $idArchivoTemario;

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
     * Set horasCampo
     *
     * @param integer $horasCampo
     *
     * @return TemarioParticular
     */
    public function setHorasCampo($horasCampo)
    {
        $this->horasCampo = $horasCampo;
    }

    /**
     * Get calificacion
     *
     * @return integer
     */
    public function getHorasCampo()
    {
        return $this->horasCampo;
    }

    /**
     * Set comentarios
     *
     * @param string $comentarios
     *
     * @return TemarioParticular
     */
    public function setComentarios($comentarios)
    {
        $this->comentarios = $comentarios;
    }

    /**
     * Get comentarios
     *
     * @return string
     */
    public function getComentarios()
    {
        return $this->comentarios;
    }


    /**
     * Set idArchivoTemario
     *
     * @param \AppBundle\Entity\Archivos $idArchivoTemario
     *
     * @return Convenios
     */
    public function setIdArchivoTemario($idArchivoTemario)
    {
        $this->idArchivoTemario = $idArchivoTemario;
    }


    /**
     * Get idArchivoTemario
     *
     * @return \AppBundle\Entity\Archivos
     */
    public function getIdArchivoTemario()
    {
        return $this->idArchivoTemario;
    }

    /**
     * Set idProfesor
     *
     * @param \AppBundle\Entity\Profesores $idProfesor
     *
     * @return TemarioParticular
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
