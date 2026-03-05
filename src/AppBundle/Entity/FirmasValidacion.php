<?php
/**
 * Created by IntelliJ IDEA.
 * User: Antonio Ruiz Duarte
 * Date: 15/12/2016
 * Time: 06:08 PM
 */

namespace AppBundle\Entity;

use Doctrine\ORM\Mapping as ORM;
use Doctrine\ORM\Mapping\ManyToOne;
/**
 * EstudianteMateriaImpartida
 *
 * @ORM\Table(name="firmas_validacion")
 * @ORM\Entity(repositoryClass="AppBundle\Repository\FirmasValidacionRepository")
 */
class FirmasValidacion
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
     * @var \AppBundle\Entity\EstudianteMateriaImpartida
     *
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\EstudianteMateriaImpartida", inversedBy="firmasCalificacion")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_estudiante_materia_impartida", referencedColumnName="id")
     * })
     */
    private $idEstudianteMateriaImpartida;

    /**
     * @var \AppBundle\Entity\DocumentoFirmaSimpleActaCalificacion
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\DocumentoFirmaSimpleActaCalificacion")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_documento_firma_simple_acta_calificacion", referencedColumnName="id")
     * })
     */
    private $idDocumentoFirmaSimpleActaCalificacion;

    /**
     * @return int
     */
    public function getId()
    {
        return $this->id;
    }

    /**
     * @param int $id
     */
    public function setId($id)
    {
        $this->id = $id;
    }


    /**
     * @return EstudianteMateriaImpartida
     */
    public function getIdEstudianteMateriaImpartida()
    {
        return $this->idEstudianteMateriaImpartida;
    }

    /**
     * @param EstudianteMateriaImpartida $idEstudianteMateriaImpartida
     */
    public function setIdEstudianteMateriaImpartida($idEstudianteMateriaImpartida)
    {
        $this->idEstudianteMateriaImpartida = $idEstudianteMateriaImpartida;
    }

    /**
     * @return DocumentoFirmaSimpleActaCalificacion
     */
    public function getIdDocumentoFirmaSimpleActaCalificacion()
    {
        return $this->idDocumentoFirmaSimpleActaCalificacion;
    }

    /**
     * @param DocumentoFirmaSimpleActaCalificacion $idDocumentoFirmaSimpleActaCalificacion
     */
    public function setIdDocumentoFirmaSimpleActaCalificacion($idDocumentoFirmaSimpleActaCalificacion)
    {
        $this->idDocumentoFirmaSimpleActaCalificacion = $idDocumentoFirmaSimpleActaCalificacion;
    }




}