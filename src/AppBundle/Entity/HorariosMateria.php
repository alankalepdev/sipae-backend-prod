<?php

namespace AppBundle\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * HorariosMateria
 *
 * @ORM\Table(name="horarios_materia")
 * @ORM\Entity
 */
class HorariosMateria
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
     * @ORM\Column(name="lunes_inicio", type="string", length=50, nullable=true)
     */
    private $lunesInicio;

    /**
     * @var string
     *
     * @ORM\Column(name="lunes_fin", type="string", length=50, nullable=true)
     */
    private $lunesFin;

    /**
     * @var string
     *
     * @ORM\Column(name="martes_inicio", type="string", length=50, nullable=true)
     */
    private $martesInicio;

    /**
     * @var string
     *
     * @ORM\Column(name="martes_fin", type="string", length=50, nullable=true)
     */
    private $martesFin;

    /**
     * @var string
     *
     * @ORM\Column(name="miercoles_inicio", type="string", length=50, nullable=true)
     */
    private $miercolesInicio;

    /**
     * @var string
     *
     * @ORM\Column(name="miercoles_fin", type="string", length=50, nullable=true)
     */
    private $miercolesFin;

    /**
     * @var string
     *
     * @ORM\Column(name="jueves_inicio", type="string", length=50, nullable=true)
     */
    private $juevesInicio;

    /**
     * @var string
     *
     * @ORM\Column(name="jueves_fin", type="string", length=50, nullable=true)
     */
    private $juevesFin;

    /**
     * @var string
     *
     * @ORM\Column(name="viernes_inicio", type="string", length=50, nullable=true)
     */
    private $viernesInicio;

    /**
     * @var string
     *
     * @ORM\Column(name="viernes_fin", type="string", length=50, nullable=true)
     */
    private $viernesFin;

    /**
     * @var string
     *
     * @ORM\Column(name="sabado_inicio", type="string", length=50, nullable=true)
     */
    private $sabadoInicio;

    /**
     * @var string
     *
     * @ORM\Column(name="sabado_fin", type="string", length=50, nullable=true)
     */
    private $sabadoFin;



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
     * Set lunesInicio
     *
     * @param string $lunesInicio
     *
     * @return HorariosMateria
     */
    public function setLunesInicio($lunesInicio)
    {
        $this->lunesInicio = $lunesInicio;
    
        return $this;
    }

    /**
     * Get lunesInicio
     *
     * @return string
     */
    public function getLunesInicio()
    {
        return $this->lunesInicio;
    }

    /**
     * Set lunesFin
     *
     * @param string $lunesFin
     *
     * @return HorariosMateria
     */
    public function setLunesFin($lunesFin)
    {
        $this->lunesFin = $lunesFin;
    
        return $this;
    }

    /**
     * Get lunesFin
     *
     * @return string
     */
    public function getLunesFin()
    {
        return $this->lunesFin;
    }

    /**
     * Set martesInicio
     *
     * @param string $martesInicio
     *
     * @return HorariosMateria
     */
    public function setMartesInicio($martesInicio)
    {
        $this->martesInicio = $martesInicio;
    
        return $this;
    }

    /**
     * Get martesInicio
     *
     * @return string
     */
    public function getMartesInicio()
    {
        return $this->martesInicio;
    }

    /**
     * Set martesFin
     *
     * @param string $martesFin
     *
     * @return HorariosMateria
     */
    public function setMartesFin($martesFin)
    {
        $this->martesFin = $martesFin;
    
        return $this;
    }

    /**
     * Get martesFin
     *
     * @return string
     */
    public function getMartesFin()
    {
        return $this->martesFin;
    }

    /**
     * Set miercolesInicio
     *
     * @param string $miercolesInicio
     *
     * @return HorariosMateria
     */
    public function setMiercolesInicio($miercolesInicio)
    {
        $this->miercolesInicio = $miercolesInicio;
    
        return $this;
    }

    /**
     * Get miercolesInicio
     *
     * @return string
     */
    public function getMiercolesInicio()
    {
        return $this->miercolesInicio;
    }

    /**
     * Set miercolesFin
     *
     * @param string $miercolesFin
     *
     * @return HorariosMateria
     */
    public function setMiercolesFin($miercolesFin)
    {
        $this->miercolesFin = $miercolesFin;
    
        return $this;
    }

    /**
     * Get miercolesFin
     *
     * @return string
     */
    public function getMiercolesFin()
    {
        return $this->miercolesFin;
    }

    /**
     * Set juevesInicio
     *
     * @param string $juevesInicio
     *
     * @return HorariosMateria
     */
    public function setJuevesInicio($juevesInicio)
    {
        $this->juevesInicio = $juevesInicio;
    
        return $this;
    }

    /**
     * Get juevesInicio
     *
     * @return string
     */
    public function getJuevesInicio()
    {
        return $this->juevesInicio;
    }

    /**
     * Set juevesFin
     *
     * @param string $juevesFin
     *
     * @return HorariosMateria
     */
    public function setJuevesFin($juevesFin)
    {
        $this->juevesFin = $juevesFin;
    
        return $this;
    }

    /**
     * Get juevesFin
     *
     * @return string
     */
    public function getJuevesFin()
    {
        return $this->juevesFin;
    }

    /**
     * Set viernesInicio
     *
     * @param string $viernesInicio
     *
     * @return HorariosMateria
     */
    public function setViernesInicio($viernesInicio)
    {
        $this->viernesInicio = $viernesInicio;
    
        return $this;
    }

    /**
     * Get viernesInicio
     *
     * @return string
     */
    public function getViernesInicio()
    {
        return $this->viernesInicio;
    }

    /**
     * Set viernesFin
     *
     * @param string $viernesFin
     *
     * @return HorariosMateria
     */
    public function setViernesFin($viernesFin)
    {
        $this->viernesFin = $viernesFin;
    
        return $this;
    }

    /**
     * Get viernesFin
     *
     * @return string
     */
    public function getViernesFin()
    {
        return $this->viernesFin;
    }

    /**
     * Set sabadoInicio
     *
     * @param string $sabadoInicio
     *
     * @return HorariosMateria
     */
    public function setSabadoInicio($sabadoInicio)
    {
        $this->sabadoInicio = $sabadoInicio;
    
        return $this;
    }

    /**
     * Get sabadoInicio
     *
     * @return string
     */
    public function getSabadoInicio()
    {
        return $this->sabadoInicio;
    }

    /**
     * Set sabadoFin
     *
     * @param string $sabadoFin
     *
     * @return HorariosMateria
     */
    public function setSabadoFin($sabadoFin)
    {
        $this->sabadoFin = $sabadoFin;
    
        return $this;
    }

    /**
     * Get sabadoFin
     *
     * @return string
     */
    public function getSabadoFin()
    {
        return $this->sabadoFin;
    }
}
