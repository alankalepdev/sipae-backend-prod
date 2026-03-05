<?php

namespace AppBundle\Entity;

use Doctrine\ORM\Mapping as ORM;
use JMS\Serializer\Annotation\MaxDepth;

/**
 * AcreditacionIdiomaLicenciatura
 *
 * @ORM\Table(name="acreditacion_idioma_licenciatura", indexes={@ORM\Index(name="IDX_FABC45CF9E09D725", columns={"id_acreditacion"})})
 * @ORM\Entity
 */
class AcreditacionIdiomaLicenciatura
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
     * @ORM\Column(name="institucion_procedencia", type="string", length=50, nullable=false)
     */
    private $institucionProcedencia;

    /**
     * @var \AppBundle\Entity\AcreditacionIdioma
     * @MaxDepth(3)
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\AcreditacionIdioma")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_acreditacion", referencedColumnName="id")
     * })
     */
    private $idAcreditacion;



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
     * Set institucionProcedencia
     *
     * @param string $institucionProcedencia
     *
     * @return AcreditacionIdiomaLicenciatura
     */
    public function setInstitucionProcedencia($institucionProcedencia)
    {
        $this->institucionProcedencia = $institucionProcedencia;
    
        return $this;
    }

    /**
     * Get institucionProcedencia
     *
     * @return string
     */
    public function getInstitucionProcedencia()
    {
        return $this->institucionProcedencia;
    }

    /**
     * Set idAcreditacion
     *
     * @param \AppBundle\Entity\AcreditacionIdioma $idAcreditacion
     *
     * @return AcreditacionIdiomaLicenciatura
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
}
