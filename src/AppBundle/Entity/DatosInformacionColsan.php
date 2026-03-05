<?php

namespace AppBundle\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * DatosInformacionColsan
 *
 * @ORM\Table(name="datos_informacion_colsan", indexes={@ORM\Index(name="IDX_D899284529C56C91", columns={"id_municipio"}), @ORM\Index(name="IDX_D89928457EAD4910", columns={"id_entidad_federativa"}),@ORM\Index(name="IDX_6A9A1DF050BDD1J6", columns={"id_estatus"}),@ORM\Index(name="IDX_EE11C9AC50BDD1Q9", columns={"id_archivo_credencial_frontal_mov"}), @ORM\Index(name="IDX_EE11C9AC50BDD1Q8", columns={"id_archivo_credencial_reversa_mov"})})
 * @ORM\Entity
 */
class DatosInformacionColsan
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
     * @ORM\Column(name="clave_institucion", length=50, type="string", nullable=true)
     */
    private $claveInstitucion;

    /**
     * @var string
     *
     * @ORM\Column(name="clave_escuela", length=50, type="string", nullable=true)
     */
    private $claveEscuela;

    /**
     * @var string
     *
     * @ORM\Column(name="nombre_institucion", length=50, type="string", nullable=false)
     */
    private $nombreInstitucion;

    /**
     * @var string
     *
     * @ORM\Column(name="vialidad_principal", length=50, type="string", nullable=true)
     */
    private $vialidadPrincipal;

    /**
     * @var string
     *
     * @ORM\Column(name="numero_exterior", length=50, type="string", nullable=false)
     */
    private $numeroExterior;

    /**
     * @var string
     *
     * @ORM\Column(name="numero_interior", length=50, type="string", nullable=false)
     */
    private $numeroInterior;

    /**
     * @var integer
     *
     * @ORM\Column(name="codigo_postal", type="integer", nullable=false)
     */
    private $codigoPostal;

    /**
     * @var string
     *
     * @ORM\Column(name="vialidad_derecha", length=50, type="string", nullable=true)
     */
    private $vialidadDerecha;

    /**
     * @var string
     *
     * @ORM\Column(name="vialidad_izquierda", length=50, type="string", nullable=true)
     */
    private $vialidadIzquierda;

    /**
     * @var string
     *
     * @ORM\Column(name="vialidad_posterior", length=50, type="string", nullable=true)
     */
    private $vialidadPosterior;

    /**
     * @var string
     *
     * @ORM\Column(name="asentamiento_humano", length=50, type="string", nullable=false)
     */
    private $asentamientoHumano;

    /**
     * @var string
     *
     * @ORM\Column(name="localidad", length=50, type="string", nullable=false)
     */
    private $localidad;

    /**
     * @var string
     *
     * @ORM\Column(name="telefono", length=50, type="string", nullable=false)
     */
    private $telefono;

    /**
     * @var string
     *
     * @ORM\Column(name="extencion", length=50, type="string", nullable=true)
     */
    private $extencion;

    /**
     * @var string
     *
     * @ORM\Column(name="fax", length=50, type="string", nullable=true)
     */
    private $fax;

    /**
     * @var string
     *
     * @ORM\Column(name="extencion_fax", length=100, type="string", nullable=true)
     */
    private $extencionFax;

    /**
     * @var string
     *
     * @ORM\Column(name="dependencia_normativa", length=50, type="string", nullable=true)
     */
    private $dependenciaNormativa;

    /**
     * @var string
     *
     * @ORM\Column(name="nombre_institucion_pertenece", length=50, type="string", nullable=true)
     */
    private $nombreInstitucionPertenece;

    /**
     * @var string
     *
     * @ORM\Column(name="nombre_director_escuela", length=50, type="string", nullable=true)
     */
    private $nombreDirectorEscuela;

    /**
     * @var string
     *
     * @ORM\Column(name="pagina_web", length=100, length=50, type="string", nullable=false)
     */
    private $paginaWeb;

    /**
     * @var string
     *
     * @ORM\Column(name="email", type="string", length=50, nullable=true)
     */
    private $email;

    /**
     * @var \AppBundle\Entity\CatMunicipio
     *
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\CatMunicipio")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_municipio", referencedColumnName="id")
     * })
     */
    private $idMunicipio;

    /**
     * @var \AppBundle\Entity\CatEntidadFederativa
     *
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\CatEntidadFederativa")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_entidad_federativa", referencedColumnName="id")
     * })
     */
    private $idEntidadFederativa;

    /**
     * @var \AppBundle\Entity\Archivos
     *
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\Archivos")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_archivo_credencial_frontal_mov", referencedColumnName="id")
     * })
     */
    private $idArchivoCredencialFrontalMov;

    /**
     * @var \AppBundle\Entity\Archivos
     *
     * @ORM\ManyToOne(targetEntity="AppBundle\Entity\Archivos")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_archivo_credencial_reversa_mov", referencedColumnName="id")
     * })
     */
    private $idArchivoCredencialReversaMov;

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
     * @var \DateTime
     *
     * @ORM\Column(name="ultima_actualizacion", type="datetime", nullable=false)
     */
    private $ultimaActualizacion = 'CURRENT_TIMESTAMP';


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
     * Set claveInstitucion
     *
     * @param string $claveInstitucion
     *
     * @return DatosInformacionColsan
     */
    public function setClaveInstitucion($claveInstitucion)
    {
        $this->claveInstitucion = $claveInstitucion;
    }

    /**
     * Get claveInstitucion
     *
     * @return string
     */
    public function getClaveInstitucion()
    {
        return $this->claveInstitucion;
    }

    /**
     * Set claveEscuela
     *
     * @param string $claveEscuela
     *
     * @return DatosInformacionColsan
     */
    public function setClaveEscuela($claveEscuela)
    {
        $this->claveEscuela = $claveEscuela;
    }

    /**
     * Get claveInstitucion
     *
     * @return string
     */
    public function getClaveEscuela()
    {
        return $this->claveEscuela;
    }

    /**
     * Set nombreInstitucion
     *
     * @param string $nombreInstitucion
     *
     * @return DatosInformacionColsan
     */
    public function setNombreInstitucion($nombreInstitucion)
    {
        $this->nombreInstitucion = $nombreInstitucion;
    }

    /**
     * Get nombreInstitucion
     *
     * @return string
     */
    public function getNombreInstitucion()
    {
        return $this->nombreInstitucion;
    }

    /**
     * Set vialidadPrincipal
     *
     * @param string $vialidadPrincipal
     *
     * @return DatosInformacionColsan
     */
    public function setVialidadPrincipal($vialidadPrincipal)
    {
        $this->vialidadPrincipal = $vialidadPrincipal;
    }

    /**
     * Get vialidadPrincipal
     *
     * @return string
     */
    public function getVialidadPrincipal()
    {
        return $this->vialidadPrincipal;
    }

    /**
     * Set numeroExterior
     *
     * @param string $numeroExterior
     *
     * @return DatosInformacionColsan
     */
    public function setNumeroExterior($numeroExterior)
    {
        $this->numeroExterior = $numeroExterior;
    }

    /**
     * Get numeroExterior
     *
     * @return string
     */
    public function getNumeroExterior()
    {
        return $this->numeroExterior;
    }

    /**
     * Set numeroInterior
     *
     * @param string $numeroInterior
     *
     * @return DatosInformacionColsan
     */
    public function setNumeroInterior($numeroInterior)
    {
        $this->numeroInterior = $numeroInterior;
    }

    /**
     * Get numeroInterior
     *
     * @return string
     */
    public function getNumeroInterior()
    {
        return $this->numeroInterior;
    }

    /**
     * Set vialidadDerecha
     *
     * @param string $vialidadDerecha
     *
     * @return DatosInformacionColsan
     */
    public function setVialidadDerecha($vialidadDerecha)
    {
        $this->vialidadDerecha = $vialidadDerecha;
    }

    /**
     * Get vialidadDerecha
     *
     * @return string
     */
    public function getVialidadDerecha()
    {
        return $this->vialidadDerecha;
    }

    /**
     * Set vialidadIzquierda
     *
     * @param string $vialidadIzquierda
     *
     * @return DatosInformacionColsan
     */
    public function setVialidadIzquierda($vialidadIzquierda)
    {
        $this->vialidadIzquierda = $vialidadIzquierda;
    }

    /**
     * Get vialidadIzquierda
     *
     * @return string
     */
    public function getVialidadIzquierda()
    {
        return $this->vialidadIzquierda;
    }

    /**
     * Set vialidadPosterior
     *
     * @param string $vialidadPosterior
     *
     * @return DatosInformacionColsan
     */
    public function setVialidadPosterior($vialidadPosterior)
    {
        $this->vialidadPosterior = $vialidadPosterior;
    }

    /**
     * Get vialidadPosterior
     *
     * @return string
     */
    public function getVialidadPosterior()
    {
        return $this->vialidadPosterior;
    }

    /**
     * Set asentamientoHumano
     *
     * @param string $asentamientoHumano
     *
     * @return DatosInformacionColsan
     */
    public function setAsentamientoHumano($asentamientoHumano)
    {
        $this->asentamientoHumano = $asentamientoHumano;
    }

    /**
     * Get asentamientoHumano
     *
     * @return string
     */
    public function getAsentamientoHumano()
    {
        return $this->asentamientoHumano;
    }

    /**
     * Set localidad
     *
     * @param string $localidad
     *
     * @return DatosInformacionColsan
     */
    public function setLocalidad($localidad)
    {
        $this->localidad = $localidad;
    }

    /**
     * Get localidad
     *
     * @return string
     */
    public function getLocalidad()
    {
        return $this->localidad;
    }

    /**
     * Set telefono
     *
     * @param string $telefono
     *
     * @return DatosInformacionColsan
     */
    public function setTelefono($telefono)
    {
        $this->telefono = $telefono;
    }

    /**
     * Get telefono
     *
     * @return string
     */
    public function getTelefono()
    {
        return $this->telefono;
    }

    /**
     * Set extencion
     *
     * @param string $extencion
     *
     * @return DatosInformacionColsan
     */
    public function setExtencion($extencion)
    {
        $this->extencion = $extencion;
    }

    /**
     * Get extencion
     *
     * @return string
     */
    public function getExtencion()
    {
        return $this->extencion;
    }

    /**
     * Set fax
     *
     * @param string $fax
     *
     * @return DatosInformacionColsan
     */
    public function setFax($fax)
    {
        $this->fax = $fax;
    }

    /**
     * Get fax
     *
     * @return string
     */
    public function getFax()
    {
        return $this->fax;
    }


    /**
     * Set extencionFax
     *
     * @param string $extencionFax
     *
     * @return DatosInformacionColsan
     */
    public function setExtencionFax($extencionFax)
    {
        $this->extencionFax = $extencionFax;
    }

    /**
     * Get extencionFax
     *
     * @return string
     */
    public function getExtencionFax()
    {
        return $this->extencionFax;
    }

    /**
     * Set dependenciaNormativa
     *
     * @param string $dependenciaNormativa
     *
     * @return DatosInformacionColsan
     */
    public function setDependenciaNormativa($dependenciaNormativa)
    {
        $this->dependenciaNormativa = $dependenciaNormativa;
    }

    /**
     * Get dependenciaNormativa
     *
     * @return string
     */
    public function getDependenciaNormativa()
    {
        return $this->dependenciaNormativa;
    }

    /**
     * Set nombreInstitucionPertenece
     *
     * @param string $nombreInstitucionPertenece
     *
     * @return DatosInformacionColsan
     */
    public function setNombreInstitucionPertenece($nombreInstitucionPertenece)
    {
        $this->nombreInstitucionPertenece = $nombreInstitucionPertenece;
    }

    /**
     * Get nombreInstitucionPertenece
     *
     * @return string
     */
    public function getNombreInstitucionPertenece()
    {
        return $this->nombreInstitucionPertenece;
    }

    /**
     * Set nombreDirectorEscuela
     *
     * @param string $nombreDirectorEscuela
     *
     * @return DatosInformacionColsan
     */
    public function setNombreDirectorEscuela($nombreDirectorEscuela)
    {
        $this->nombreDirectorEscuela = $nombreDirectorEscuela;
    }

    /**
     * Get nombreDirectorEscuela
     *
     * @return string
     */
    public function getNombreDirectorEscuela()
    {
        return $this->nombreDirectorEscuela;
    }

    /**
     * Set paginaWeb
     *
     * @param string $paginaWeb
     *
     * @return DatosInformacionColsan
     */
    public function setPaginaWeb($paginaWeb)
    {
        $this->paginaWeb = $paginaWeb;
    }

    /**
     * Get paginaWeb
     *
     * @return string
     */
    public function getPaginaWeb()
    {
        return $this->paginaWeb;
    }

    /**
     * Set email
     *
     * @param string $email
     *
     * @return DatosInformacionColsan
     */
    public function setEmail($email)
    {
        $this->email = $email;
    }

    /**
     * Get paginaWeb
     *
     * @return string
     */
    public function getEmail()
    {
        return $this->email;
    }

    /**
     * Set idMunicipio
     *
     * @param \AppBundle\Entity\CatMunicipio $idMunicipio
     *
     * @return DatosInformacionColsan
     */
    public function setIdMunicipio(\AppBundle\Entity\CatMunicipio $idMunicipio = null)
    {
        $this->idMunicipio = $idMunicipio;

        return $this;
    }

    /**
     * Get idMunicipio
     *
     * @return \AppBundle\Entity\CatMunicipio
     */
    public function getIdMunicipio()
    {
        return $this->idMunicipio;
    }

    /**
     * Set idEntidadFederativa
     *
     * @param \AppBundle\Entity\CatEntidadFederativa $idEntidadFederativa
     *
     * @return DatosInformacionColsan
     */
    public function setIdEntidadFederativa(\AppBundle\Entity\CatEntidadFederativa $idEntidadFederativa = null)
    {
        $this->idEntidadFederativa = $idEntidadFederativa;

        return $this;
    }

    /**
     * Get idEntidadFederativa
     *
     * @return \AppBundle\Entity\CatEntidadFederativa
     */
    public function getIdEntidadFederativa()
    {
        return $this->idEntidadFederativa;
    }

    /**
     * Set idEstatus
     *
     * @param \AppBundle\Entity\CatEstatusCatalogos $idEstatus
     *
     * @return Convenios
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
     * Set codigoPostal
     *
     * @param integer $codigoPostal
     *
     * @return DatosInformacionColsan
     */
    public function setCodigoPostal($codigoPostal)
    {
        $this->codigoPostal = $codigoPostal;

        return $this;
    }

    /**
     * Get codigoPostal
     *
     * @return integer
     */
    public function getCodigoPostal()
    {
        return $this->codigoPostal;
    }

    /**
     * Set idArchivoCredencialFrontalMov
     *
     * @param \AppBundle\Entity\Archivos $idArchivoCredencialFrontalMov
     *
     * @return DatosInformacionColsan
     */
    public function setIdArchivoCredencialFrontalMov(\AppBundle\Entity\Archivos $idArchivoCredencialFrontalMov = null)
    {
        $this->idArchivoCredencialFrontalMov = $idArchivoCredencialFrontalMov;

        return $this;
    }

    /**
     * Get idArchivoCredencialFrontalMov
     *
     * @return \AppBundle\Entity\Archivos
     */
    public function getIdArchivoCredencialFrontalMov()
    {
        return $this->idArchivoCredencialFrontalMov;
    }

    /**
     * Set idArchivoCredencialReversaMov
     *
     * @param \AppBundle\Entity\Archivos $idArchivoCredencialReversaMov
     *
     * @return DatosInformacionColsan
     */
    public function setIdArchivoCredencialReversaMov(\AppBundle\Entity\Archivos $idArchivoCredencialReversaMov = null)
    {
        $this->idArchivoCredencialReversaMov = $idArchivoCredencialReversaMov;

        return $this;
    }

    /**
     * Get idArchivoCredencialReversaMov
     *
     * @return \AppBundle\Entity\Archivos
     */
    public function getIdArchivoCredencialReversaMov()
    {
        return $this->idArchivoCredencialReversaMov;
    }
}
