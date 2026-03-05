<?php
/**
 * Created by IntelliJ IDEA.
 * User: Antonio Ruiz Duarte
 * Date: 01/01/2017
 * Time: 04:02 AM
 */

namespace AppBundle\Entity\ViewModel\Estudiante;


use AppBundle\Entity\Usuarios;

class UsuarioView
{
    /**
     * @var integer
     */
    protected $id;

    /**
     *
     * @var string
     */
    private $nombre;

    /**
     * @var string
     */
    private $primerApellido;

    /**
     * @var string
     */
    private $segundoApellido;

    /**
     * @var ProgramaDocenteView
     */
    private $programaDocente;

    /**
     * @var \AppBundle\Entity\CatPaises
     */
    private $pais;

    /**
     * @var ArchivoView
     */
    private $firma;

    /**
     * @var ArchivoView
     */
    private $foto;

    /**
     * @var string
     */
    private $email;

    /**
     * UsuarioView constructor.
     * @param Usuarios $usuario
     */
    public function __construct(Usuarios $usuario)
    {
        $this->setId($usuario->getId());
        $this->setNombre($usuario->getNombre());
        $this->setPrimerApellido($usuario->getPrimerApellido());
        $this->setSegundoApellido($usuario->getSegundoApellido());
        if(!is_null($usuario->getIdProgramaDocente())){
            $this->setProgramaDocente(new ProgramaDocenteView($usuario->getIdProgramaDocente()));
        }
        $this->setPais($usuario->getIdPais());
        if(!is_null($usuario->getIdFirma())){
            $this->setFirma(new ArchivoView($usuario->getIdFirma()));
        }
        if(!is_null($usuario->getIdFoto())){
            $this->setFoto(new ArchivoView($usuario->getIdFoto()));
        }
        $this->setEmail($usuario->getEmail());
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
    public function getNombre()
    {
        return $this->nombre;
    }

    /**
     * @param string $nombre
     */
    public function setNombre($nombre)
    {
        $this->nombre = $nombre;
    }

    /**
     * @return string
     */
    public function getPrimerApellido()
    {
        return $this->primerApellido;
    }

    /**
     * @param string $primerApellido
     */
    public function setPrimerApellido($primerApellido)
    {
        $this->primerApellido = $primerApellido;
    }

    /**
     * @return string
     */
    public function getSegundoApellido()
    {
        return $this->segundoApellido;
    }

    /**
     * @param string $segundoApellido
     */
    public function setSegundoApellido($segundoApellido)
    {
        $this->segundoApellido = $segundoApellido;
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
     * @return \AppBundle\Entity\CatPaises
     */
    public function getPais()
    {
        return $this->pais;
    }

    /**
     * @param \AppBundle\Entity\CatPaises $pais
     */
    public function setPais($pais)
    {
        $this->pais = $pais;
    }

    /**
     * @return ArchivoView
     */
    public function getFirma()
    {
        return $this->firma;
    }

    /**
     * @param ArchivoView $firma
     */
    public function setFirma($firma)
    {
        $this->firma = $firma;
    }

    /**
     * @return ArchivoView
     */
    public function getFoto()
    {
        return $this->foto;
    }

    /**
     * @param ArchivoView $foto
     */
    public function setFoto($foto)
    {
        $this->foto = $foto;
    }

    /**
     * @return string
     */
    public function getEmail()
    {
        return $this->email;
    }

    /**
     * @param string $email
     */
    public function setEmail($email)
    {
        $this->email = $email;
    }
}