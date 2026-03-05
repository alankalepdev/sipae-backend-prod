<?php
/**
 * Created by IntelliJ IDEA.
 * User: Antonio Ruiz Duarte
 * Date: 01/01/2017
 * Time: 04:03 AM
 */

namespace AppBundle\Entity\ViewModel\Estudiante;


use AppBundle\Entity\CatEstatusCatalogos;

class EstatusView
{

    /**
     * @var integer
     */
    private $id;

    /**
     * @var string
     */
    private $valor;

    /**
     * @var boolean
     */
    private $activo;

    /**
     * @var \AppBundle\Entity\CatCatalogos
     */
    private $catalogo;

    /**
     * EstatusView constructor.
     * @param CatEstatusCatalogos $estatus
     */
    public function __construct(CatEstatusCatalogos $estatus)
    {
        if(!is_null($estatus)){
            $this->setId($estatus->getId());
            $this->setValor($estatus->getValor());
            $this->setActivo($estatus->getActivo());
            $this->setCatalogo($estatus->getIdCatalogo());
        }
    }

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
     * @return string
     */
    public function getValor()
    {
        return $this->valor;
    }

    /**
     * @param string $valor
     */
    public function setValor($valor)
    {
        $this->valor = $valor;
    }

    /**
     * @return bool
     */
    public function isActivo()
    {
        return $this->activo;
    }

    /**
     * @param bool $activo
     */
    public function setActivo($activo)
    {
        $this->activo = $activo;
    }

    /**
     * @return \AppBundle\Entity\CatCatalogos
     */
    public function getCatalogo()
    {
        return $this->catalogo;
    }

    /**
     * @param \AppBundle\Entity\CatCatalogos $catalogo
     */
    public function setCatalogo($catalogo)
    {
        $this->catalogo = $catalogo;
    }


}