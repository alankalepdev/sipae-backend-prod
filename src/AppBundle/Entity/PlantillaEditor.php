<?php

namespace AppBundle\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * PlantillaEditor
 *
 * @ORM\Table(name="plantilla_editor")
 * @ORM\Entity
 */
class PlantillaEditor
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
     * @ORM\Column(name="path", type="string", length=250, nullable=true)
     */
    private $path;

    /**
     * @var string
     *
     * @ORM\Column(name="nombre", type="string", length=500, nullable=true)
     */
    private $nombre;

    /**
     * @var boolean
     *
     * @ORM\Column(name="ishtml", type="boolean", length=250, nullable=true)
     */
    private $isHtml;

    /**
     * @var text
     *
     * @ORM\Column(name="html_plantilla", type="text", length=250, nullable=true)
     */
    private $htmlPlantilla;

    public function __construct() {
        $this->isHtml = false;
    }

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
     * Set path
     *
     * @param string $path
     *
     * @return PlantillaEditor
     */
    public function setPath($path)
    {
        $this->path = $path;

        return $this;
    }

    /**
     * Get path
     *
     * @return string
     */
    public function getPath()
    {
        return $this->path;
    }

    /**
     * @return string
     */
    public function getNombre()
    {
        return $this->nombre;
    }

    /**
     * @param string $nombre
     */
    public function setNombre($nombre)
    {
        $this->nombre = $nombre;
    }

    /**
     * @return boolean
     */
    public function isHtml()
    {
        return $this->isHtml;
    }

    /**
     * @param boolean $isHtml
     */
    public function setIsHtml($isHtml)
    {
        $this->isHtml = $isHtml;
    }

    /**
     * @return text
     */
    public function getHtmlPlantilla()
    {
        return $this->htmlPlantilla;
    }

    /**
     * @param text $htmlPlantilla
     */
    public function setHtmlPlantilla($htmlPlantilla)
    {
        $this->htmlPlantilla = $htmlPlantilla;
    }
}
