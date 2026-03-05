<?php

namespace AppBundle\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * GestionDocumentosInstitucional
 *
 * @ORM\Table(name="gestion_documentos_institucional", indexes={@ORM\Index(name="IDX_87E52940B0DC2A65", columns={"id_gestion_institucional"}), @ORM\Index(name="IDX_87E529403216DA66", columns={"id_archivo_soporte"})})
 * @ORM\Entity
 */
class GestionDocumentosInstitucional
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
     * @var \AppBundle\Entity\GestionInstitucional
     *
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\GestionInstitucional")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_gestion_intitucionl", referencedColumnName="id")
     * })
     */
    private $idGestionInstitucional;

    /**
     * @var \AppBundle\Entity\Archivos
     *
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\Archivos")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_archivo_soporte", referencedColumnName="id")
     * })
     */
    private $idArchivoSoporte;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="ultima_actualizacion", type="datetime", nullable=false)
     */
    private $ultimaActualizacion = 'CURRENT_TIMESTAMP';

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
     * Set idGestionInstitucional
     *
     * @param \AppBundle\Entity\GestionInstitucional $idGestionInstitucional
     *
     * @return RelacionDocumentos
     */
    public function setIdGestionInstitucional(\AppBundle\Entity\GestionInstitucional $idGestionInstitucional = null)
    {
        $this->idGestionInstitucional = $idGestionInstitucional;
    
        return $this;
    }

    /**
     * Get idGestionInstitucional
     *
     * @return \AppBundle\Entity\GestionInstitucional
     */
    public function getIdGestionInstitucional()
    {
        return $this->idGestionInstitucional;
    }

    /**
     * Set idArchivoSoporte
     *
     * @param \AppBundle\Entity\Archivos $idArchivoSoporte
     *
     * @return RelacionDocumentos
     */
    public function setIdArchivoSoporte(\AppBundle\Entity\Archivos $idArchivoSoporte = null)
    {
        $this->idArchivoSoporte = $idArchivoSoporte;

        return $this;
    }

    /**
     * Get idArchivoSoporte
     *
     * @return \AppBundle\Entity\Archivos
     */
    public function getIdArchivoSoporte()
    {
        return $this->idArchivoSoporte;
    }

    /**
     * Set ultimaActualizacion
     *
     * @param \DateTime $ultimaActualizacion
     *
     * @return RelacionDocumentos
     */
    public function setUltimaActualizacion($ultimaActualizacion)
    {
        $this->ultimaActualizacion = $ultimaActualizacion;

        return $this;
    }

    /**
     * Get ultimaActualizacion
     *
     * @return \DateTime
     */
    public function getUltimaActualizacion()
    {
        return $this->ultimaActualizacion;
    }
}
