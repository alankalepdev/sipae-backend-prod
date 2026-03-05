<?php

namespace AppBundle\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * ListasAsistenciaInduccion
 *
 * @ORM\Table(name="listas_asistencia_induccion", indexes={@ORM\Index(name="IDX_F9A97A7AFB0D0145", columns={"id_tipo"}), @ORM\Index(name="IDX_F9A97A7A6906181E", columns={"id_sala"})})
 * @ORM\Entity
 */
class ListasAsistenciaInduccion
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
     * @var \DateTime
     *
     * @ORM\Column(name="horario", type="datetime", nullable=false)
     */
    private $horario;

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
     * @var \AppBundle\Entity\CatTipoListaAsistencia
     *
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\CatTipoListaAsistencia")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_tipo", referencedColumnName="id")
     * })
     */
    private $idTipo;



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
     * Set horario
     *
     * @param \DateTime $horario
     *
     * @return ListasAsistenciaInduccion
     */
    public function setHorario($horario)
    {
        $this->horario = $horario;
    
        return $this;
    }

    /**
     * Get horario
     *
     * @return \DateTime
     */
    public function getHorario()
    {
        return $this->horario;
    }

    /**
     * Set idSala
     *
     * @param \AppBundle\Entity\Salas $idSala
     *
     * @return ListasAsistenciaInduccion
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
     * Set idTipo
     *
     * @param \AppBundle\Entity\CatTipoListaAsistencia $idTipo
     *
     * @return ListasAsistenciaInduccion
     */
    public function setIdTipo(\AppBundle\Entity\CatTipoListaAsistencia $idTipo = null)
    {
        $this->idTipo = $idTipo;
    
        return $this;
    }

    /**
     * Get idTipo
     *
     * @return \AppBundle\Entity\CatTipoListaAsistencia
     */
    public function getIdTipo()
    {
        return $this->idTipo;
    }
}
