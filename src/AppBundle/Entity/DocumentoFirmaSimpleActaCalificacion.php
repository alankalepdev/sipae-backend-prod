<?php

namespace AppBundle\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * DocumentoFirmaSimpleActaCalificacion
 *
 * @ORM\Table(name="documento_firma_simple_acta_calificacion", indexes={@ORM\Index(name="IDX_6BEC5D13D3B3C8D", columns={"id_acta_calificacion"}), @ORM\Index(name="IDX_6BED7D13FB1D2974", columns={"id_documento_firma_simple"})})
 * @ORM\Entity(repositoryClass="AppBundle\Repository\DocumentoFirmaSimpleActaCalificacionRepository")
 */
class DocumentoFirmaSimpleActaCalificacion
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
     * @var \AppBundle\Entity\ActaCalificacion
     *
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\ActaCalificacion")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_acta_calificacion", referencedColumnName="id")
     * })
     */
    private $idActaCalificacion;

    /**
     * @var \AppBundle\Entity\DocumentoFirmaSimple
     *
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\DocumentoFirmaSimple")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_documento_firma_simple", referencedColumnName="id")
     * })
     */
    private $idDocumentoFirmaSimple;

    /**
     * @var \AppBundle\Entity\Roles
     *
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\Roles")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_rol", referencedColumnName="id")
     * })
     */
    private $idRol;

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
     * Set idActaCalificacion
     *
     * @param \AppBundle\Entity\ActaCalificacion $idActaCalificacion
     *
     * @return DocumentoFirmaSimpleActaCalificacion
     */
    public function setIdActaCalificacion(\AppBundle\Entity\ActaCalificacion $idActaCalificacion = null)
    {
        $this->idActaCalificacion = $idActaCalificacion;

        return $this;
    }

    /**
     * Get idActaCalificacion
     *
     * @return \AppBundle\Entity\ActaCalificacion
     */
    public function getIdActaCalificacion()
    {
        return $this->idActaCalificacion;
    }

    /**
     * Set idDocumentoFirmaSimple
     *
     * @param \AppBundle\Entity\DocumentoFirmaSimple $idDocumentoFirmaSimple
     *
     * @return DocumentoFirmaSimpleActaCalificacion
     */
    public function setIdDocumentoFirmaSimple(\AppBundle\Entity\DocumentoFirmaSimple $idDocumentoFirmaSimple = null)
    {
        $this->idDocumentoFirmaSimple = $idDocumentoFirmaSimple;

        return $this;
    }

    /**
     * Get idDocumentoFirmaSimple
     *
     * @return \AppBundle\Entity\DocumentoFirmaSimple
     */
    public function getIdDocumentoFirmaSimple()
    {
        return $this->idDocumentoFirmaSimple;
    }

    /**
     * @return Roles
     */
    public function getIdRol()
    {
        return $this->idRol;
    }

    /**
     * @param Roles $idRol
     */
    public function setIdRol($idRol)
    {
        $this->idRol = $idRol;
    }


}
