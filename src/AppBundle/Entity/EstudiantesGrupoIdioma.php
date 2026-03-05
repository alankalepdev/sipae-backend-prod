<?php

namespace AppBundle\Entity;

use Doctrine\ORM\Mapping as ORM;
use JMS\Serializer\Annotation\MaxDepth;

/**
 * EstudiantesGrupoIdioma
 *
 * @ORM\Table(name="estudiantes_grupo_idioma", indexes={@ORM\Index(name="IDX_D653DB1857BB1346", columns={"id_grupo_idioma"}), @ORM\Index(name="IDX_D653DB1857BB1347", columns={"id_estudiante"})})
 * @ORM\Entity
 */
class EstudiantesGrupoIdioma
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
     * @var float
     *
     * @ORM\Column(name="calificacion", type="float", nullable=true)
     */
    private $calificacion;

    /**
     * @var \AppBundle\Entity\GruposIdiomas
     *
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\GruposIdiomas")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_grupo_idioma", referencedColumnName="id")
     * })
     */
    private $idGrupoIdioma;

    /**
     * @var \AppBundle\Entity\Estudiantes
     * @MaxDepth(3)
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\Estudiantes")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_estudiante", referencedColumnName="id")
     * })
     */
    private $idEstudiante;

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
     * Set idGrupoIdioma
     *
     * @param \AppBundle\Entity\GruposIdiomas $idGrupoIdioma
     *
     * @return EstudiantesGrupoIdioma
     */
    public function setIdGrupoIdioma($idGrupoIdioma)
    {
        $this->idGrupoIdioma = $idGrupoIdioma;
    }

    /**
     * Get idGrupoIdioma
     *
     * @return \AppBundle\Entity\GruposIdiomas
     */
    public function getIdGrupoIdioma()
    {
        return $this->idGrupoIdioma;
    }

    /**
     * Set idEstudiante
     *
     * @param \AppBundle\Entity\Estudiantes $idEstudiante
     *
     * @return EstudiantesGrupoIdioma
     */
    public function setIdEstudiante($idEstudiante)
    {
        $this->idEstudiante = $idEstudiante;
    }

    /**
     * Get idEstudiante
     *
     * @return \AppBundle\Entity\Estudiantes
     */
    public function getIdEstudiante()
    {
        return $this->idEstudiante;
    }

    /**
     * Set calificacion
     *
     * @param float $calificacion
     *
     * @return EstudiantesGrupoIdioma
     */
    public function setCalificacion($calificacion)
    {
        $this->calificacion = $calificacion;

        return $this;
    }

    /**
     * Get calificacion
     *
     * @return float
     */
    public function getCalificacion()
    {
        return $this->calificacion;
    }

    
    public function getCalificacionConLetra() {
        $calif = '';
        if ($this->calificacion) {
            switch ($this->calificacion) {
                case 0:
                    $calif = 'Cero';
                    break;
                case 100:
                    $calif = 'Cien';
                    break;
                default:
                    $calif = $this->decenas($this->calificacion);
                    break;
            }
        }
        return $calif;
    }

    private function unidades($num, $decenas) {
        if ($decenas == true) {
            switch ($num) {
                case 1: return 'uno';
                case 2: return 'dos';
                case 3: return 'tres';
                case 4: return 'cuatro';
                case 5: return 'cinco';
                case 6: return 'seis';
                case 7: return 'siete';
                case 8: return 'ocho';
                case 9: return 'nueve';
            }
        }else {
            switch ($num) {
                case 1: return 'Uno';
                case 2: return 'Dos';
                case 3: return 'Tres';
                case 4: return 'Cuatro';
                case 5: return 'Cinco';
                case 6: return 'Seis';
                case 7: return 'Siete';
                case 8: return 'Ocho';
                case 9: return 'Nueve';
            }
        }
        //return '';
    }
    private function decenas($num) {
        $decena = floor($num / 10);
        $dec = $decena * 10;
        $unidad = floor($num - $dec);
        switch ($decena) {
            case 1:
                switch ($unidad) {
                    case 0: return 'Diez';
                    case 1: return 'Once';
                    case 2: return 'Doce';
                    case 3: return 'Trece';
                    case 4: return 'Catorce';
                    case 5: return 'Quince';
                    default: return 'Dieci' . $this->unidades($unidad, true);
                }
                break;
            case 2:
                switch ($unidad) {
                    case 0: return 'Veinte';
                    default: return 'Veinti' . $this->unidades($unidad, true);
                }
                break;
            case 3: return $this->decenasY('Treinta', $unidad);
            case 4: return $this->decenasY('Cuarenta', $unidad);
            case 5: return $this->decenasY('Cincuenta', $unidad);
            case 6: return $this->decenasY('Sesenta', $unidad);
            case 7: return $this->decenasY('Setenta', $unidad);
            case 8: return $this->decenasY('Ochenta', $unidad);
            case 9: return $this->decenasY('Noventa', $unidad);
            case 0: return $this->unidades($unidad, false);
        }
        //return '';
    }

    private function decenasY($decenas, $num) {
        if ($num > 0)
            return $decenas . ' y ' . $this->unidades($num, true);
        return $decenas;
    }

}
