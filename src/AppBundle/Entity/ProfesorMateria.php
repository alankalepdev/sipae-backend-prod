<?php

namespace AppBundle\Entity;

use Doctrine\ORM\Mapping as ORM;
use JMS\Serializer\Annotation\MaxDepth;

/**
 * ProfesorMateria
 *
 * @ORM\Table(name="profesor_materia", indexes={@ORM\Index(name="IDX_BC4A5AF9736121A7", columns={"id_materia_impartida"}), @ORM\Index(name="IDX_BC4A5AF9BAFEA4C", columns={"id_profesor"}), @ORM\Index(name="IDX_55D719C07AA5010", columns={"id_estatus"})})
 * @ORM\Entity
 */
class ProfesorMateria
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
     * @ORM\Column(name="horas_asignadas", type="string", length=50, nullable=false)
     */
    private $horasAsignadas;

    /**
     * @var \AppBundle\Entity\Profesores
     *
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\Profesores")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_profesor", referencedColumnName="id")
     * })
     */
    private $idProfesor;

    /**
     * @var \AppBundle\Entity\MateriaImpartida
     * @MaxDepth(3)
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\MateriaImpartida", inversedBy="profesores", fetch="EXTRA_LAZY")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_materia_impartida", referencedColumnName="id")
     * })
     */
    private $idMateriaImpartida;

    /**
    * @var boolean
    *
    * @ORM\Column(name="titular", type="boolean", length=50, nullable=true)
    */
    private $titular;

    /**
     * @var \AppBundle\Entity\CatEstatusCatalogos
     *
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\CatEstatusCatalogos")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_estatus", referencedColumnName="id")
     * })
     */
    private $idEstatus;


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
     * Set horasAsignadas
     *
     * @param string $horasAsignadas
     *
     * @return ProfesorMateria
     */
    public function setHorasAsignadas($horasAsignadas)
    {
        $this->horasAsignadas = $horasAsignadas;
    
        return $this;
    }

    /**
     * Get horasAsignadas
     *
     * @return string
     */
    public function getHorasAsignadas()
    {
        return $this->horasAsignadas;
    }

    /**
     * Set idProfesor
     *
     * @param \AppBundle\Entity\Profesores $idProfesor
     *
     * @return ProfesorMateria
     */
    public function setIdProfesor(\AppBundle\Entity\Profesores $idProfesor = null)
    {
        $this->idProfesor = $idProfesor;
    
        return $this;
    }

    /**
     * Get idProfesor
     *
     * @return \AppBundle\Entity\Profesores
     */
    public function getIdProfesor()
    {
        return $this->idProfesor;
    }

    /**
     * Set idMateriaImpartida
     *
     * @param \AppBundle\Entity\MateriaImpartida $idMateriaImpartida
     *
     * @return ProfesorMateria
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
         * Set titular
         *
         * @param boolean $titular
         *
         * @return ProfesorMateria
         */
        public function setTitular($titular)
        {
            $this->titular = $titular;

            return $this;
        }

        /**
         * Get titular
         *
         * @return boolean
         */
        public function getTitular()
        {
            return $this->titular;
        }

    /**
     * Set idEstatus
     *
     * @param \AppBundle\Entity\CatEstatusCatalogos $idEstatus
     *
     * @return Profesores
     */
    public function setIdEstatus(\AppBundle\Entity\CatEstatusCatalogos $idEstatus = null)
    {
        $this->idEstatus = $idEstatus;

        return $this;
    }

    /**
     * Get idEstatus
     *
     * @return \AppBundle\Entity\CatEstatusCatalogos
     */
    public function getIdEstatus()
    {
        return $this->idEstatus;
    }
}
