<?php
/**
 * Created by IntelliJ IDEA.
 * User: Antonio Ruiz Duarte
 * Date: 01/01/2017
 * Time: 04:06 AM
 */

namespace AppBundle\Entity\ViewModel\Estudiante;


use AppBundle\Entity\Matriculas;

class MatriculaView
{

    /**
     * @var integer
     */
    private $id;

    /**
     * @var string
     */
    private $anio;

    /**
     * @var string
     */
    private $consecutivo;

    /**
     * @var boolean
     */
    private $extranjero;

    /**
     * @var string
     */
    private $matriculaCompleta;

    /**
     * @var ProgramaDocenteView
     */
    private $programaDocente;

    /**
     * @var PromocionView
     */
    private $promocion;

    /**
     * MatriculaView constructor.
     * @param Matriculas $matricula
     */
    public function __construct(Matriculas $matricula)
    {
        if(!is_null($matricula)){
            $this->setId($matricula->getId());
            $this->setAnio($matricula->getAnio());
            $this->setConsecutivo($matricula->getConsecutivo());
            $this->setExtranjero($matricula->getExtranjero());
            $this->setMatriculaCompleta($matricula->getMatriculaCompleta());
            $this->setProgramaDocente(new ProgramaDocenteView($matricula->getIdProgramaDocente()));
            $this->setPromocion(new PromocionView($matricula->getIdPromocion()));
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
    public function getAnio()
    {
        return $this->anio;
    }

    /**
     * @param string $anio
     */
    public function setAnio($anio)
    {
        $this->anio = $anio;
    }

    /**
     * @return string
     */
    public function getConsecutivo()
    {
        return $this->consecutivo;
    }

    /**
     * @param string $consecutivo
     */
    public function setConsecutivo($consecutivo)
    {
        $this->consecutivo = $consecutivo;
    }

    /**
     * @return bool
     */
    public function isExtranjero()
    {
        return $this->extranjero;
    }

    /**
     * @param bool $extranjero
     */
    public function setExtranjero($extranjero)
    {
        $this->extranjero = $extranjero;
    }

    /**
     * @return string
     */
    public function getMatriculaCompleta()
    {
        return $this->matriculaCompleta;
    }

    /**
     * @param string $matriculaCompleta
     */
    public function setMatriculaCompleta($matriculaCompleta)
    {
        $this->matriculaCompleta = $matriculaCompleta;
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
}