<?php

namespace AppBundle\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * PlantillaCorreo
 *
 * @ORM\Table(name="plantilla_correo")
 * @ORM\Entity
 */
class PlantillaCorreo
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
     * @ORM\Column(name="asunto", type="string", length=100, nullable=false)
     */
    private $asunto;

    /**
     * @var array
     *
     * @ORM\Column(name="datos_correo", type="array", nullable=false)
     */
    private $datosCorreo;

    /**
     * @var string
     *
     * @ORM\Column(name="pathPlantilla", type="text", length=-1, nullable=false)
     */
    private $cuerpo;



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
     * Set asunto
     *
     * @param string $asunto
     *
     * @return PlantillaCorreo
     */
    public function setAsunto($asunto)
    {
        $this->asunto = $asunto;
    
        return $this;
    }

    /**
     * Get asunto
     *
     * @return string
     */
    public function getAsunto()
    {
        return $this->asunto;
    }

    /**
     * Set datosCorreo
     *
     * @param array $datosCorreo
     *
     * @return PlantillaCorreo
     */
    public function setDatosCorreo($datosCorreo)
    {
        $this->datosCorreo = $datosCorreo;
    
        return $this;
    }

    /**
     * Get datosCorreo
     *
     * @return array
     */
    public function getDatosCorreo()
    {
        return $this->datosCorreo;
    }

    /**
     * Set cuerpo
     *
     * @param string $cuerpo
     *
     * @return PlantillaCorreo
     */
    public function setCuerpo($cuerpo)
    {
        $this->cuerpo = $cuerpo;
    
        return $this;
    }

    /**
     * Get cuerpo
     *
     * @return string
     */
    public function getCuerpo()
    {
        return $this->cuerpo;
    }
}
