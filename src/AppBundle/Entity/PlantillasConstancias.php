<?php

namespace AppBundle\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * PlantillasConstancias
 *
 * @ORM\Table(name="plantillas_constancias", indexes={@ORM\Index(name="IDX_CAD1A14511BA45AC", columns={"id_tipo_constancia"})})
 * @ORM\Entity
 */
class PlantillasConstancias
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
     * @ORM\Column(name="titulo", type="string", length=50, nullable=false)
     */
    private $titulo;

    /**
     * @var string
     *
     * @ORM\Column(name="contenido", type="string", length=255, nullable=false)
     */
    private $contenido;

    /**
     * @var \AppBundle\Entity\CatTipoConstancia
     *
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\CatTipoConstancia")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_tipo_constancia", referencedColumnName="id")
     * })
     */
    private $idTipoConstancia;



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
     * Set titulo
     *
     * @param string $titulo
     *
     * @return PlantillasConstancias
     */
    public function setTitulo($titulo)
    {
        $this->titulo = $titulo;
    
        return $this;
    }

    /**
     * Get titulo
     *
     * @return string
     */
    public function getTitulo()
    {
        return $this->titulo;
    }

    /**
     * Set contenido
     *
     * @param string $contenido
     *
     * @return PlantillasConstancias
     */
    public function setContenido($contenido)
    {
        $this->contenido = $contenido;
    
        return $this;
    }

    /**
     * Get contenido
     *
     * @return string
     */
    public function getContenido()
    {
        return $this->contenido;
    }

    /**
     * Set idTipoConstancia
     *
     * @param \AppBundle\Entity\CatTipoConstancia $idTipoConstancia
     *
     * @return PlantillasConstancias
     */
    public function setIdTipoConstancia(\AppBundle\Entity\CatTipoConstancia $idTipoConstancia = null)
    {
        $this->idTipoConstancia = $idTipoConstancia;
    
        return $this;
    }

    /**
     * Get idTipoConstancia
     *
     * @return \AppBundle\Entity\CatTipoConstancia
     */
    public function getIdTipoConstancia()
    {
        return $this->idTipoConstancia;
    }
}
