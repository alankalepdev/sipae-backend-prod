<?php

namespace AppBundle\Entity;

use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\ORM\Mapping as ORM;
use Doctrine\ORM\Mapping\JoinColumn;
use Doctrine\ORM\Mapping\JoinTable;
use Doctrine\ORM\Mapping\ManyToMany;
use Doctrine\ORM\Mapping\OneToMany;
use JMS\Serializer\Annotation\MaxDepth;

/**
 * EstudianteMateriaImpartida
 *
 * @ORM\Table(name="estudiante_materia_impartida", indexes={@ORM\Index(name="IDX_DCA4D3AE736121A8", columns={"id_estudiante"}), @ORM\Index(name="IDX_DCA4D3AE9EB5BF7A", columns={"id_estudiante_movilidad_externa"}), @ORM\Index(name="IDX_DCA4D3AEA154AF35", columns={"id_materia_impartida"}), @ORM\Index(name="IDX_DCA4D3AED5E0E796", columns={"id_materia_interprograma"}), @ORM\Index(name="IDX_DCA4D3AE736121I5", columns={"id_tipo_movilidad"}), @ORM\Index(name="IDX_DCA4D3AE73611456", columns={"id_boleta"})})
 * @ORM\Entity(repositoryClass="AppBundle\Repository\EstudianteMateriaImpartidaRepository")
 */
class EstudianteMateriaImpartida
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
     * @var integer
     *
     * @ORM\Column(name="calificacion_ordinaria", type="float", nullable=true)
     */
    private $calificacionOrdinaria;

     /**
      * @var integer
      *
      * @ORM\Column(name="calificacion_incompleta", type="float", nullable=true)
     */
    private $calificacionIncompleta;

    /**
     * @var boolean
     *
     * @ORM\Column(name="hubo_calif_incompleta", type="boolean", nullable=true)
     */
    private $huboCalifIncompleta;

    /**
     * @var integer
     *
     * @ORM\Column(name="calificacion_revision", type="float", nullable=true)
     */
    private $calificacionRevision;

    /**
         * @var boolean
         *
         * @ORM\Column(name="asistencia", type="boolean", nullable=true)
         */
    private $asistencia;

   /**
     * @var string
     *
     * @ORM\Column(name="comentario_asistencia", type="string", length=250, nullable=true)
     */
    private $comentarioAsistencia;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="fecha_captura", type="datetime", nullable=true)
     */
    private $fechaCaptura;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="fecha_culminacion", type="datetime", nullable=true)
     */
    private $fechaCulminacion;

    /**
     * @var \AppBundle\Entity\CatTipoMovilidad
     *
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\CatTipoMovilidad")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_tipo_movilidad", referencedColumnName="id")
     * })
     */
    private $idTipoMovilidad;

    /**
     * @var \AppBundle\Entity\Estudiantes
     * @MaxDepth(4)
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\Estudiantes", fetch="EXTRA_LAZY")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_estudiante", referencedColumnName="id")
     * })
     */
    private $idEstudiante;

    /**
     * @var \AppBundle\Entity\EstudiantesMovilidadExterna
     * @MaxDepth(3)
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\EstudiantesMovilidadExterna")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_estudiante_movilidad_externa", referencedColumnName="id")
     * })
     */
    private $idEstudianteMovilidadExterna;

    /**
     * @var \AppBundle\Entity\MateriaImpartida
     *
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\MateriaImpartida", inversedBy="estudiantes", fetch="EXTRA_LAZY")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_materia_impartida", referencedColumnName="id")
     * })
     */
    private $idMateriaImpartida;

    /**
     * @var \AppBundle\Entity\MateriaImpartida
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\MateriaImpartida")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_materia_interprograma", referencedColumnName="id")
     * })
     */
    private $idMateriaInterprograma;

    /**
     * @var boolean
     *
     * @ORM\Column(name="interprograma", type="boolean", nullable=true)
     */
    private $interprograma;

    /**
     * @var \AppBundle\Entity\Boletas
     *
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\Boletas")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_boleta", referencedColumnName="id")
     * })
     */
    private $idBoleta;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="ultima_actualizacion", type="datetime", nullable=true)
     */
    private $ultimaActualizacion;

    /**
     * One Product has Many Features.
     * @OneToMany(targetEntity="FirmasValidacion", mappedBy="idEstudianteMateriaImpartida")
     */

    private $firmasCalificacion;

    public function __construct() {
        $this->firmasCalificacion = new ArrayCollection();
    }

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
     * Set interprograma
     *
     * @param boolean $interprograma
     *
     * @return EstudianteMateriaImpartida
     */
    public function setInterprograma($interprograma)
    {
        $this->interprograma = $interprograma;

        return $this;
    }

    /**
     * Get interprograma
     *
     * @return boolean
     */
    public function getInterprograma()
    {
        return $this->interprograma;
    }

    /**
     * Set calificacionOrdinaria
     *
     * @param integer $calificacionOrdinaria
     *
     * @return EstudianteMateriaImpartida
     */
    public function setCalificacionOrdinaria($calificacionOrdinaria)
    {
        $this->calificacionOrdinaria = $calificacionOrdinaria;

        return $this;
    }

    /**
     * Get calificacionOrdinaria
     *
     * @return integer
     */
    public function getCalificacionOrdinaria()
    {
        return $this->calificacionOrdinaria;
    }

    /**
     * Set calificacionIncompleta
     *
     * @param integer $calificacionIncompleta
     *
     * @return EstudianteMateriaImpartida
     */
    public function setCalificacionIncompleta($calificacionIncompleta)
    {
        $this->calificacionIncompleta = $calificacionIncompleta;

        return $this;
    }

    /**
     * Get calificacionIncompleta
     *
     * @return integer
     */
    public function getCalificacionIncompleta()
    {
        return $this->calificacionIncompleta;
    }

    /**
     * Set huboCalifIncompleta
     *
     * @param boolean $huboCalifIncompleta
     *
     * @return EstudianteMateriaImpartida
     */
    public function setHuboCalifIncompleta($huboCalifIncompleta)
    {
        $this->huboCalifIncompleta = $huboCalifIncompleta;

        return $this;
    }

    /**
     * Get huboCalifIncompleta
     *
     * @return boolean
     */
    public function getHuboCalifIncompleta()
    {
        return $this->huboCalifIncompleta;
    }

       /**
         * Set calificacionRevision
         *
         * @param integer $calificacionRevision
         *
         * @return EstudianteMateriaImpartida
         */
        public function setCalificacionRevision($calificacionRevision)
        {
            $this->calificacionRevision = $calificacionRevision;

            return $this;
        }

        /**
         * Get calificacionRevision
         *
         * @return integer
         */
        public function getCalificacionRevision()
        {
            return $this->calificacionRevision;
        }


    /**
         * Set asistencia
         *
         * @param boolean $asistencia
         *
         * @return EstudianteMateriaImpartida
         */
        public function setAsistencia($asistencia)
        {
            $this->asistencia = $asistencia;

            return $this;
        }

        /**
         * Get asistencia
         *
         * @return boolean
         */
        public function getAsistencia()
        {
            return $this->asistencia;
        }

        /**
         * Set comentarioAsistencia
         *
         * @param string $comentarioAsistencia
         *
         * @return EstudianteMateriaImpartida
         */
        public function setComentarioAsistencia($comentarioAsistencia)
        {
            $this->comentarioAsistencia = $comentarioAsistencia;

            return $this;
        }

        /**
         * Get comentarioAsistencia
         *
         * @return string
         */
        public function getComentarioAsistencia()
        {
            return $this->comentarioAsistencia;
        }

        /**
         * Set fechaCaptura
         *
         * @param \DateTime $fechaCaptura
         *
         * @return EstudianteMateriaImpartida
         */
        public function setFechaCaptura($fechaCaptura)
        {
            $this->fechaCaptura = $fechaCaptura;

            return $this;
        }

        /**
         * Get fechaCaptura
         *
         * @return \DateTime
         */
        public function getFechaCaptura()
        {
            return $this->fechaCaptura;
        }



    /**
     * Set fechaCulminacion
     *
     * @param \DateTime $fechaCulminacion
     *
     * @return EstudianteMateriaImpartida
     */
    public function setFechaCulminacion($fechaCulminacion)
    {
        $this->fechaCulminacion = $fechaCulminacion;

        return $this;
    }

    /**
     * Get fechaCulminacion
     *
     * @return \DateTime
     */
    public function getFechaCulminacion()
    {
        return $this->fechaCulminacion;
    }


    /**
     * Set ultimaActualizacion
     *
     * @param \DateTime $ultimaActualizacion
     *
     * @return EstudianteMateriaImpartida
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

    /**
     * Set idTipoMovilidad
     *
     * @param \AppBundle\Entity\CatTipoMovilidad $idTipoMovilidad
     *
     * @return EstudianteMateriaImpartida
     */
    public function setIdTipoMovilidad(\AppBundle\Entity\CatTipoMovilidad $idTipoMovilidad = null)
    {
        $this->idTipoMovilidad = $idTipoMovilidad;

        return $this;
    }

    /**
     * Get idTipoMovilidad
     *
     * @return \AppBundle\Entity\CatTipoMovilidad
     */
    public function getIdTipoMovilidad()
    {
        return $this->idTipoMovilidad;
    }

    /**
     * Set idEstudiante
     *
     * @param \AppBundle\Entity\Estudiantes $idEstudiante
     *
     * @return EstudianteMateriaImpartida
     */
    public function setIdEstudiante(\AppBundle\Entity\Estudiantes $idEstudiante = null)
    {
        $this->idEstudiante = $idEstudiante;

        return $this;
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
     * Set idEstudianteMovilidadExterna
     *
     * @param \AppBundle\Entity\EstudiantesMovilidadExterna $idEstudianteMovilidadExterna
     *
     * @return EstudianteMateriaImpartida
     */
    public function setIdEstudianteMovilidadExterna(\AppBundle\Entity\EstudiantesMovilidadExterna $idEstudianteMovilidadExterna = null)
    {
        $this->idEstudianteMovilidadExterna = $idEstudianteMovilidadExterna;

        return $this;
    }

    /**
     * Get idEstudianteMovilidadExterna
     *
     * @return \AppBundle\Entity\EstudiantesMovilidadExterna
     */
    public function getIdEstudianteMovilidadExterna()
    {
        return $this->idEstudianteMovilidadExterna;
    }

    /**
     * Set idMateriaImpartida
     *
     * @param \AppBundle\Entity\MateriaImpartida $idMateriaImpartida
     *
     * @return EstudianteMateriaImpartida
     */
    public function setIdMateriaImpartida(\AppBundle\Entity\MateriaImpartida $idMateriaImpartida = null)
    {
        $this->idMateriaImpartida = $idMateriaImpartida;

        return $this;
    }

    /**
     * Get idMateriaImpartida
     *
     * @return \AppBundle\Entity\MateriaImpartida
     */
    public function getIdMateriaImpartida()
    {
        return $this->idMateriaImpartida;
    }

    /**
     * Set idMateriaInterprograma
     *
     * @param \AppBundle\Entity\MateriaImpartida $idMateriaInterprograma
     *
     * @return EstudianteMateriaImpartida
     */
    public function setIdMateriaInterprograma(\AppBundle\Entity\MateriaImpartida $idMateriaInterprograma = null)
    {
        $this->idMateriaInterprograma = $idMateriaInterprograma;

        return $this;
    }

    /**
     * Get idMateriaInterprograma
     *
     * @return \AppBundle\Entity\MateriaImpartida
     */
    public function getIdMateriaInterprograma()
    {
        return $this->idMateriaInterprograma;
    }

    /**
     * Set idBoleta
     *
     * @param \AppBundle\Entity\Boletas $idBoleta
     *
     * @return EstudianteMateriaImpartida
     */
    public function setIdBoleta(\AppBundle\Entity\Boletas $idBoleta = null)
    {
        $this->idBoleta = $idBoleta;

        return $this;
    }

    /**
     * Get idBoleta
     *
     * @return \AppBundle\Entity\Boletas
     */
    public function getIdBoleta()
    {
        return $this->idBoleta;
    }

    /**
     * @return mixed
     */
    public function getFirmasCalificacion()
    {
        return $this->firmasCalificacion;
    }

    /**
     * @param mixed $firmasCalificacion
     */
    public function setFirmasCalificacion($firmasCalificacion)
    {
        $this->firmasCalificacion = $firmasCalificacion;
    }

    public function getCalificacionConLetra() {
        $calif = '';
        if ($this->calificacionRevision) {
            switch ($this->calificacionRevision) {
                case 0:
                    $calif = 'Cero';
                    break;
                case 100:
                    $calif = 'Cien';
                    break;
                default:
                    $calif = $this->decenas($this->calificacionRevision);
                    break;
            }
        }else {
            switch ($this->calificacionOrdinaria) {
                case 0:
                    $calif = 'Cero';
                    break;
                case 100:
                    $calif = 'Cien';
                    break;
                default:
                    $calif = $this->decenas($this->calificacionOrdinaria);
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
