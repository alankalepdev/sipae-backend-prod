<?php

namespace AppBundle\Entity;

use Doctrine\ORM\Mapping as ORM;
use JMS\Serializer\Annotation\MaxDepth;

/**
 * PagosEstudiante
 *
 * @ORM\Table(name="pagos_estudiante", indexes={@ORM\Index(name="IDX_68AC61F89EB5BF7A", columns={"id_estudiante"}), @ORM\Index(name="IDX_68AC61F8FB0D0145", columns={"id_tipo"}), @ORM\Index(name="IDX_68AC61F8E0032B8F", columns={"id_forma"}), @ORM\Index(name="IDX_68AC61F850BDD1F3", columns={"id_estatus"}), @ORM\Index(name="IDX_68AC31F850BDD2A1", columns={"id_periodo"})})
 * @ORM\Entity
 */
class PagosEstudiante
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
     * @var boolean
     *
     * @ORM\Column(name="monto", type="string", length=50, nullable=true)
     */
    private $monto;

    /**
     * @var string
     *
     * @ORM\Column(name="comentarios", type="string", length=500, nullable=false)
     */
    private $comentarios;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="fecha", type="datetime", nullable=false)
     */
    private $fecha;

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
     * @var \AppBundle\Entity\CatTipoPago
     *
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\CatTipoPago")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_tipo", referencedColumnName="id")
     * })
     */
    private $idTipo;

    /**
     * @var \AppBundle\Entity\CatFormaPago
     *
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\CatFormaPago")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_forma", referencedColumnName="id")
     * })
     */
    private $idForma;

    /**
     * @var \AppBundle\Entity\CatEstatusCatalogos
     *
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\CatEstatusCatalogos")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_estatus", referencedColumnName="id")
     * })
     */
    private $idEstatus;

    /**
     * @var \AppBundle\Entity\PeriodoEscolar
     *
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\PeriodoEscolar")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_periodo", referencedColumnName="id")
     * })
     */
    private $idPeriodo;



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
     * Set monto
     *
     * @param string $monto
     *
     * @return PagosEstudiante
     */
    public function setMonto($monto)
    {
        $this->monto = $monto;

        return $this;
    }

    /**
     * Get monto
     *
     * @return string
     */
    public function getMonto()
    {
        return $this->monto;
    }

    /**
     * Set comentarios
     *
     * @param string $comentarios
     *
     * @return PagosEstudiante
     */
    public function setComentarios($comentarios)
    {
        $this->comentarios = $comentarios;
    
        return $this;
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
     * Set fecha
     *
     * @param \DateTime $fecha
     *
     * @return PagosEstudiante
     */
    public function setFecha($fecha)
    {
        $this->fecha = $fecha;
    
        return $this;
    }

    /**
     * Get fecha
     *
     * @return \DateTime
     */
    public function getFecha()
    {
        return $this->fecha;
    }

    /**
     * Set idEstudiante
     *
     * @param \AppBundle\Entity\Estudiantes $idEstudiante
     *
     * @return PagosEstudiante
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
     * Set idTipo
     *
     * @param \AppBundle\Entity\CatTipoPago $idTipo
     *
     * @return PagosEstudiante
     */
    public function setIdTipo(\AppBundle\Entity\CatTipoPago $idTipo = null)
    {
        $this->idTipo = $idTipo;
    
        return $this;
    }

    /**
     * Get idTipo
     *
     * @return \AppBundle\Entity\CatTipoPago
     */
    public function getIdTipo()
    {
        return $this->idTipo;
    }

    /**
     * Set idForma
     *
     * @param \AppBundle\Entity\CatFormaPago $idForma
     *
     * @return PagosEstudiante
     */
    public function setIdForma(\AppBundle\Entity\CatFormaPago $idForma = null)
    {
        $this->idForma = $idForma;
    
        return $this;
    }

    /**
     * Get idForma
     *
     * @return \AppBundle\Entity\CatFormaPago
     */
    public function getIdForma()
    {
        return $this->idForma;
    }

    /**
     * Set idEstatus
     *
     * @param \AppBundle\Entity\CatEstatusCatalogos $idEstatus
     *
     * @return PagosEstudiante
     */
    public function setIdEstatus(\AppBundle\Entity\CatEstatusCatalogos $idEstatus = null)
    {
        $this->idEstatus = $idEstatus;
    
        return $this;
    }

    /**
     * Get idEstatus
     *
     * @return \AppBundle\Entity\CatEstatusCatalogos
     */
    public function getIdEstatus()
    {
        return $this->idEstatus;
    }

    /**
     * Set idPeriodo
     *
     * @param \AppBundle\Entity\PeriodoEscolar $idPeriodo
     *
     * @return PagosEstudiante
     */
    public function setIdPeriodo(\AppBundle\Entity\PeriodoEscolar $idPeriodo = null)
    {
        $this->idPeriodo = $idPeriodo;

        return $this;
    }

    /**
     * Get idPeriodo
     *
     * @return \AppBundle\Entity\PeriodoEscolar
     */
    public function getIdPeriodo()
    {
        return $this->idPeriodo;
    }
}
