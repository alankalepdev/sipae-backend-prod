<?php
/**
 * Created by IntelliJ IDEA.
 * User: Antonio Ruiz Duarte
 * Date: 01/01/2017
 * Time: 04:05 AM
 */

namespace AppBundle\Entity\ViewModel\Estudiante;


use AppBundle\Entity\Convocatoria;

class ConvocatoriaView
{

    /**
     * @var integer
     */
    private $id;

    /**
     * @var string
     */
    private $anioPublicacion;

    /**
     * @var \DateTime
     */
    private $cierre;

    /**
     * @var \DateTime
     */
    private $maximaInscipcion;

    /**
     * @var integer
     */
    private $cupoMaximo;

    /**
     * @var string
     */
    private $url;

    /**
     * @var \DateTime
     */
    private $fechaResultadosPrimera;

    /**
     * @var \DateTime
     */
    private $fechaResultadosSegunda;

    /**
     * @var \DateTime
     */
    private $fechaPublicacionResultados;

    /**
     * @var \DateTime
     */
    private $ultimaActualizacion;

    /**
     * @var PromocionView
     */
    private $promocion;

    /**
     * @var ProgramaDocenteView
     */
    private $programaDocente;

    /**
     * @var EstatusView
     */
    private $estatus;

    /**
     * ConvocatoriaView constructor.
     * @param Convocatoria $convocatoria
     */
    public function __construct(Convocatoria $convocatoria)
    {

        $this->setId($convocatoria->getId());
        $this->setAnioPublicacion($convocatoria->getAnioPublicacion());
        $this->setCierre($convocatoria->getCierre());
        $this->setMaximaInscipcion($convocatoria->getMaximaInscipcion());
        $this->setCupoMaximo($convocatoria->getCupoMaximo());
        $this->setUrl($convocatoria->getUrl());
        $this->setFechaResultadosPrimera($convocatoria->getFechaResultadosPrimera());
        $this->setFechaResultadosSegunda($convocatoria->getFechaResultadosSegunda());
        $this->setFechaPublicacionResultados($convocatoria->getFechaPublicacionResultados());
        $this->setUltimaActualizacion($convocatoria->getUltimaActualizacion());
        if (!is_null($convocatoria->getIdPromocion())) {
            $this->setPromocion(new PromocionView($convocatoria->getIdPromocion()));
        }
        if (!is_null($convocatoria->getIdProgramaDocente())) {
            $this->setProgramaDocente(new ProgramaDocenteView($convocatoria->getIdProgramaDocente()));
        }
        if (!is_null($convocatoria->getIdEstatus())) {
            $this->setEstatus(new EstatusView($convocatoria->getIdEstatus()));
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
    public function getAnioPublicacion()
    {
        return $this->anioPublicacion;
    }

    /**
     * @param string $anioPublicacion
     */
    public function setAnioPublicacion($anioPublicacion)
    {
        $this->anioPublicacion = $anioPublicacion;
    }

    /**
     * @return \DateTime
     */
    public function getCierre()
    {
        return $this->cierre;
    }

    /**
     * @param \DateTime $cierre
     */
    public function setCierre($cierre)
    {
        $this->cierre = $cierre;
    }

    /**
     * @return \DateTime
     */
    public function getMaximaInscipcion()
    {
        return $this->maximaInscipcion;
    }

    /**
     * @param \DateTime $maximaInscipcion
     */
    public function setMaximaInscipcion($maximaInscipcion)
    {
        $this->maximaInscipcion = $maximaInscipcion;
    }

    /**
     * @return int
     */
    public function getCupoMaximo()
    {
        return $this->cupoMaximo;
    }

    /**
     * @param int $cupoMaximo
     */
    public function setCupoMaximo($cupoMaximo)
    {
        $this->cupoMaximo = $cupoMaximo;
    }

    /**
     * @return string
     */
    public function getUrl()
    {
        return $this->url;
    }

    /**
     * @param string $url
     */
    public function setUrl($url)
    {
        $this->url = $url;
    }

    /**
     * @return \DateTime
     */
    public function getFechaResultadosPrimera()
    {
        return $this->fechaResultadosPrimera;
    }

    /**
     * @param \DateTime $fechaResultadosPrimera
     */
    public function setFechaResultadosPrimera($fechaResultadosPrimera)
    {
        $this->fechaResultadosPrimera = $fechaResultadosPrimera;
    }

    /**
     * @return \DateTime
     */
    public function getFechaResultadosSegunda()
    {
        return $this->fechaResultadosSegunda;
    }

    /**
     * @param \DateTime $fechaResultadosSegunda
     */
    public function setFechaResultadosSegunda($fechaResultadosSegunda)
    {
        $this->fechaResultadosSegunda = $fechaResultadosSegunda;
    }

    /**
     * @return \DateTime
     */
    public function getFechaPublicacionResultados()
    {
        return $this->fechaPublicacionResultados;
    }

    /**
     * @param \DateTime $fechaPublicacionResultados
     */
    public function setFechaPublicacionResultados($fechaPublicacionResultados)
    {
        $this->fechaPublicacionResultados = $fechaPublicacionResultados;
    }

    /**
     * @return \DateTime
     */
    public function getUltimaActualizacion()
    {
        return $this->ultimaActualizacion;
    }

    /**
     * @param \DateTime $ultimaActualizacion
     */
    public function setUltimaActualizacion($ultimaActualizacion)
    {
        $this->ultimaActualizacion = $ultimaActualizacion;
    }

    /**
     * @return PromocionView
     */
    public function getPromocion()
    {
        return $this->promocion;
    }

    /**
     * @param PromocionView $promocion
     */
    public function setPromocion($promocion)
    {
        $this->promocion = $promocion;
    }

    /**
     * @return ProgramaDocenteView
     */
    public function getProgramaDocente()
    {
        return $this->programaDocente;
    }

    /**
     * @param ProgramaDocenteView $programaDocente
     */
    public function setProgramaDocente($programaDocente)
    {
        $this->programaDocente = $programaDocente;
    }

    /**
     * @return EstatusView
     */
    public function getEstatus()
    {
        return $this->estatus;
    }

    /**
     * @param EstatusView $estatus
     */
    public function setEstatus($estatus)
    {
        $this->estatus = $estatus;
    }


}