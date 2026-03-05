<?php

namespace AppBundle\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * DocumentosProbatoriosAcreditacion
 *
 * @ORM\Table(name="documentos_probatorios_acreditacion", indexes={@ORM\Index(name="IDX_FDD098A9E09D725", columns={"id_acreditacion"}), @ORM\Index(name="IDX_FDD098AEBB41DF2", columns={"id_archivo"}), @ORM\Index(name="IDX_FDD098AEBB41DG2", columns={"id_tipo_documento"})})
 * @ORM\Entity
 */
class DocumentosProbatoriosAcreditacion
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
     * @var \AppBundle\Entity\Archivos
     *
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\Archivos")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_archivo", referencedColumnName="id")
     * })
     */
    private $idArchivo;

    /**
     * @var \AppBundle\Entity\AcreditacionIdioma
     *
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\AcreditacionIdioma")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_acreditacion", referencedColumnName="id")
     * })
     */
    private $idAcreditacion;

    /**
     * @var \AppBundle\Entity\CatTipoDocumentos
     *
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\CatTipoDocumentos")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_tipo_documento", referencedColumnName="id")
     * })
     */
    private $idTipoDocumento;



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
     * Set idArchivo
     *
     * @param \AppBundle\Entity\Archivos $idArchivo
     *
     * @return DocumentosProbatoriosAcreditacion
     */
    public function setIdArchivo(\AppBundle\Entity\Archivos $idArchivo = null)
    {
        $this->idArchivo = $idArchivo;
    
        return $this;
    }

    /**
     * Get idArchivo
     *
     * @return \AppBundle\Entity\Archivos
     */
    public function getIdArchivo()
    {
        return $this->idArchivo;
    }

    /**
     * Set idAcreditacion
     *
     * @param \AppBundle\Entity\AcreditacionIdioma $idAcreditacion
     *
     * @return DocumentosProbatoriosAcreditacion
     */
    public function setIdAcreditacion(\AppBundle\Entity\AcreditacionIdioma $idAcreditacion = null)
    {
        $this->idAcreditacion = $idAcreditacion;
    
        return $this;
    }

    /**
     * Get idAcreditacion
     *
     * @return \AppBundle\Entity\AcreditacionIdioma
     */
    public function getIdAcreditacion()
    {
        return $this->idAcreditacion;
    }

    /**
     * Set idTipoDocumento
     *
     * @param \AppBundle\Entity\CatTipoDocumentos $idTipoDocumento
     *
     * @return DocumentosProbatoriosAcreditacion
     */
    public function setIdTipoDocumento(\AppBundle\Entity\CatTipoDocumentos $idTipoDocumento = null)
    {
        $this->idTipoDocumento = $idTipoDocumento;

        return $this;
    }

    /**
     * Get idTipoDocumento
     *
     * @return \AppBundle\Entity\CatTipoDocumentos
     */
    public function getIdTipoDocumento()
    {
        return $this->idTipoDocumento;
    }
}
