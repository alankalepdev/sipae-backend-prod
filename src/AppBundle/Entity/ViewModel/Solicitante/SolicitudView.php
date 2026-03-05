<?php

/**
 * Created by IntelliJ IDEA.
 * User: Antonio Ruiz Duarte
 * Date: 01/01/2017
 * Time: 06:24 AM
 */
namespace AppBundle\Entity\ViewModel\Solicitante;
use AppBundle\Entity\Estudiantes;

class SolicitudView
{
    private $id;
    private $nombreCompleto;
    private $nombreProgramaDocente;
    private $folioCompleto;

    /**
     * SolicitudView constructor.
     * @param Estudiantes $estudiante
     */
    public function __construct(Estudiantes $estudiante)
    {
        if(!is_null($estudiante)){
            $this->setId($estudiante->getId());
            $datosPersonales = $estudiante->getIdDatosPersonales();
            if (isset($datosPersonales) && $datosPersonales->getSegundoApellido()) {
                $nombreCompleto =  $datosPersonales->getPrimerApellido() . ' ' .
                    $datosPersonales->getSegundoApellido(). ' ' . $datosPersonales->getNombre();
            } else {
                $nombreCompleto =  $datosPersonales->getPrimerApellido() . ' ' . $datosPersonales->getNombre();
            }
            $this->setNombreCompleto($nombreCompleto);
            $this->setNombreProgramaDocente($estudiante->getIdPromocion()->getIdProgramaDocente()->getDescripcion());
            $folioSolicitud = $estudiante->getIdFolioSolicitud();
            if(isset($folioSolicitud)){
                $this->setFolioCompleto($folioSolicitud->getFolioCompleto());
            }
        }
    }

    /**
     * @return mixed
     */
    public function getId()
    {
        return $this->id;
    }

    /**
     * @param mixed $id
     */
    public function setId($id)
    {
        $this->id = $id;
    }

    /**
     * @return mixed
     */
    public function getNombreCompleto()
    {
        return $this->nombreCompleto;
    }

    /**
     * @param mixed $nombreCompleto
     */
    public function setNombreCompleto($nombreCompleto)
    {
        $this->nombreCompleto = $nombreCompleto;
    }

    /**
     * @return mixed
     */
    public function getNombreProgramaDocente()
    {
        return $this->nombreProgramaDocente;
    }

    /**
     * @param mixed $nombreProgramaDocente
     */
    public function setNombreProgramaDocente($nombreProgramaDocente)
    {
        $this->nombreProgramaDocente = $nombreProgramaDocente;
    }

    /**
     * @return mixed
     */
    public function getFolioCompleto()
    {
        return $this->folioCompleto;
    }

    /**
     * @param mixed $folioCompleto
     */
    public function setFolioCompleto($folioCompleto)
    {
        $this->folioCompleto = $folioCompleto;
    }
}