<?php
/**
 * Created by PhpStorm.
 * User: mapaxe
 * Date: 24/03/2016
 * Time: 12:37 PM
 */
namespace AppBundle\Handler;

use AppBundle\Entity\DocumentoFirmaSimple;
use AppBundle\Entity\FirmaSimple;
use AppBundle\Entity\Usuarios;
use AppBundle\Exception\InvalidFormException;
use AppBundle\Exception\BaseDatosException;
use AppBundle\Util\Fecha;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\ORM\EntityManager;
use Doctrine\ORM\EntityRepository;
use Doctrine\ORM\Query\Expr;
use Doctrine\ORM\Tools\Pagination\Paginator;
use Exception;
use Symfony\Component\Serializer\Serializer;
use Symfony\Component\Serializer\Encoder\XmlEncoder;
use Symfony\Component\Serializer\Encoder\JsonEncoder;
use Symfony\Component\Serializer\Normalizer\ObjectNormalizer;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class FirmasHandler
{
    private $om;
    private $serializer;
    const NOMBRE_ENTIDAD = 'FirmaSimple';

    const ALGO_HASH = 'md5'; //http://php.net/manual/en/function.hash-algos.php

    public function __construct(EntityManager $om)
    {
        $this->om = $om;
        $encoders = array(new XmlEncoder(), new JsonEncoder());
        $normalizers = array(new ObjectNormalizer());
        $this->serializer = new Serializer($normalizers, $encoders);
    }

    /**
     * Obtener la lista de registros.
     *
     * @param int $limit  Cuantos registros debe regresar por pagina
     * @param int $pagina Pagina desde la cual comienza la lista de listas Convenios(la primer pagina es 0)
     * @param string $orderby
     * @param string $nombreClaseEntidad
     * @param array $criterios
     *
     * @return array
     */
    public function all($nombreClaseEntidad, $limit = 0, $pagina = 0, $criterios = array(), $orderby = null)
    {
        $offset = $pagina - 1;
        $repositorio = self::getRepository($nombreClaseEntidad);
        $qb = self::dinamicQueryBuilder($criterios, $nombreClaseEntidad, $repositorio, $orderby);
        $paginador  = new Paginator($qb, $fetchJoinCollection = true);
        $resultados = array();
        $resultados['registrosTotales'] = count($paginador);
        $resultados['paginas'] = ($limit == 0) ? 1: ceil($resultados['registrosTotales']/$limit);
        $resultados['paginaActual'] = $pagina;
        $resultados['registrosPagina'] = 0;
        $resultados['lista'] = array();

        if($limit != 0){
            $paginador->getQuery()
                ->setFirstResult($limit * $offset)
                ->setMaxResults($limit);
        }else{
            $paginador->getQuery();
        }
        foreach ($paginador as $pageItem) {
            array_push($resultados['lista'], $pageItem);
            $resultados['registrosPagina']++;
        }

        return $resultados;
    }

    /**
     * Obtiene un solo registro de DocumentoFirmaSimple.
     *
     * @param mixed $id
     * @param string $nombreClaseEntidad
     *
     * @return Object
     */
    public function get($id, $nombreClaseEntidad)
    {
        $entidad = self::getRepository($nombreClaseEntidad)->find($id);
        if($entidad) {
            self::validarEntidad($entidad, $nombreClaseEntidad);
        }

        return $entidad;
    }


    /**
     * Obtiene un solo registro de DocumentoFirmaSimple.
     *
     * @param DocumentoFirmaSimple $documentoFirmaSimple
     *
     * @return array
     */
    public function getFirmas($documentoFirmaSimple)
    {
        $firmas = [];
        if($documentoFirmaSimple->getFirmasSimples())
        {
            $firmas = $this->recuperarFirmas($documentoFirmaSimple->getFirmasSimples());
        }

        return $firmas;
    }


    /**
     * Verifica una firma del documento.
     *
     * @param DocumentoFirmaSimple $documentoFirmaSimple
     * @param array $parameters
     * @param string $hashkey
     *
     * @return boolean
     */
    public function postVerificar($documentoFirmaSimple , $parameters)
    {

        $firma = $this->getFirmaByHashKey($parameters['firma']);

        $usuario = $this->get($firma->getIdUsuario()->getId() , 'Usuarios');

        if($documentoFirmaSimple->getFirmasSimples() && $usuario ) {
            $arrayIdfirmas = $documentoFirmaSimple->getFirmasSimples();

            if (in_array($firma->getId(), $arrayIdfirmas)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Crea un nuevo registro.
     *
     * @param array $parameters
     * @param string $nombreClaseEntidad
     * @param array $idDocumento
     * @param string $nombreEntidadDocumento
     *
     * @return Object
     */
    public function post(array $parameters, $nombreClaseEntidad, $id , $nombreEntidadDocumento)
    {
        $entidad = self::getNewInstance($nombreClaseEntidad);

        $parameters = $this->recuperarDatos($parameters);

        $documento = $this->get($id, $nombreEntidadDocumento);

        $entidad = $this->processForm($entidad, $parameters, 'POST', $nombreClaseEntidad);

        $parametersDocumento = ['idDocFirmaSimple' => $entidad];
        $this->processForm($documento, $parametersDocumento ,'PUT' ,$nombreEntidadDocumento);

        return $entidad;
    }

    /**
     * Actualiza una Entidad existente o Crea una Entidad con la informacion proporcionada.
     *
     * @param $entidad
     * @param array         $parameters
     * @param $nombreClaseEntidad
     *
     * @return Object
     */
    public function put($entidad, array $parameters, $nombreClaseEntidad)
    {
        $parameters = $this->recuperarDatos($parameters);

        return $this->processForm($entidad, $parameters, 'PUT', $nombreClaseEntidad);
    }

    /**
     * Actualiza una Entidad existente o Crea una Entidad con la informacion proporcionada.
     *
     * @param DocumentoFirmaSimple  $documentoFirmaSimple
     * @param integer $idUsuario
     *
     * @return Object
     */
    public function putFirmar($documentoFirmaSimple ,$parameters, $nombreClaseEntidad = 'DocumentoFirmaSimple')
    {
        $idUsuario = $parameters['idUsuario'];

        /**  @var FirmaSimple $firma  */
        $firma =  $this->getFirmaByUsuario( $idUsuario);

        $firmas = $documentoFirmaSimple->getFirmasSimples() ?: [];

        $parameters = [];
        //Si no existe la firma en el documento la agrega.
        if(!in_array($firma->getId() , $firmas)){
            $firmas[] = $firma->getId();
            $parameters['firmasSimples'] = array_unique($firmas); //elimina valores duplicados.
        }

        return $this->processForm($documentoFirmaSimple, $parameters, 'PUT', $nombreClaseEntidad);
    }

    /**
     * Actualiza una Entidad existente con la informacion proporcionada.
     *
     * @param $entidad
     * @param array $parameters
     * @param $nombreClaseEntidad
     *
     * @return Object
     */
    public function patch($entidad, array $parameters, $nombreClaseEntidad)
    {
        $parameters = $this->recuperarDatos($parameters);
        return $this->processForm($entidad, $parameters, 'PATCH', $nombreClaseEntidad);
    }

    /**
     * Elimina una Entidad existente.
     *
     * @param $entidad
     * @return boolean
     */
    public function delete($entidad)
    {
        try{
            $this->om->remove($entidad);
            $this->om->flush();
            return true;
        } catch(\Exception $e){
            throw new InvalidFormException($e->getMessage());
        }
    }

    /**
     * Procesamiento del Formulario
     *
     * @param $entidad
     * @param array $parameters
     * @param $metodo
     * @param $nombreClaseEntidad
     *
     * @return Object
     *
     * @throws InvalidFormException | BaseDatosException
     */
    private function processForm($entidad, array $parameters, $metodo, $nombreClaseEntidad)
    {
        self::validarEntidad($entidad, $nombreClaseEntidad);
        self::setFieldsValues($entidad,$nombreClaseEntidad, $parameters, $metodo);
        // para obtener los cambios de la instancia
        //$cambios = self::setFieldsValues($entidad,$nombreClaseEntidad, $parameters, $metodo);
        try{
            $this->om->persist($entidad);
            $this->om->flush();
            return $entidad;
        } catch(\Exception $e){
            throw new BaseDatosException($e->getMessage());
        }
    }

    private function validarEntidad($entidad, $nombreClaseEntidad)
    {
        $nombreValido = self::prepararNombreClaseEntidad($nombreClaseEntidad);
        if(!($entidad instanceof $nombreValido)){
            throw new Exception('La entidad enviada no es una instancia de '.$nombreClaseEntidad);
        }
        return false;
    }

    private function getNewInstance($nombreClaseEntidad)
    {
        $nombreValido = self::prepararNombreClaseEntidad($nombreClaseEntidad);
        return new $nombreValido;
    }

    private function getRepository($nombreClaseEntidad)
    {
        return $this->om->getRepository(self::prepararNombreClaseEntidad($nombreClaseEntidad));
    }

    private function prepararNombreClaseEntidad($nombreClaseEntidad)
    {
        if(substr( $nombreClaseEntidad, 0, 17 ) === "AppBundle\\Entity\\"){
            $nombreClase = $nombreClaseEntidad;
        }else{
            $nombreClase = "AppBundle\\Entity\\".$nombreClaseEntidad;
        }
        return $nombreClase;
    }

    private function setFieldsValues($entidad, $nombreClaseEntidad, $parametros, $metodo)
    {
        $nombreValido = self::prepararNombreClaseEntidad($nombreClaseEntidad);

        $cambios = array();
        $cambios['antes'] = $this->serializer->serialize($entidad, 'json');
        if($metodo === 'POST'){
            $cambios['movimiento'] = 'CREAR';
        }else{
            $cambios['movimiento'] = 'ACTUALIZACION';
        }

        $propiedades = $this->om->getClassMetadata($nombreValido)->getFieldNames();
        if(isset($parametros['id'])){
            unset($parametros['id']);
        }

        foreach($propiedades as $propiedad){
            if(isset($parametros[$propiedad])){
                $setter = 'set'.ucfirst($propiedad);
                $tipoCampo = $this->om->getClassMetadata($nombreValido)->getTypeOfField($propiedad);
                //var_dump($tipoCampo);
                if($tipoCampo === 'datetime'){
                    $formato = 'd/m/Y h:i a';
                    $campoFecha = Fecha::generar($parametros[$propiedad], $formato);
                    $entidad->$setter($campoFecha);
                }else{
                    $entidad->$setter($parametros[$propiedad]);
                }
            }
        }

        $asociaciones = $this->om->getClassMetadata($nombreValido)->getAssociationNames();
        foreach ($asociaciones as $asociacion) {
            if(isset($parametros[$asociacion])){
                $setter = 'set'.ucfirst($asociacion);
                $claseAsociada = $this->om->getClassMetadata($nombreValido)->getAssociationTargetClass($asociacion);
                $asociacionRepository = $this->om->getRepository($claseAsociada);
                $entidad->$setter($asociacionRepository->find($parametros[$asociacion]));
            }
        }

        $cambios['despues'] = $this->serializer->serialize($entidad, 'json');
        return $cambios;
    }

    private function dinamicQueryBuilder($parametros, $nombreClaseEntidad, EntityRepository $repositorio, $ordenamiento)
    {
        $nombreValido = self::prepararNombreClaseEntidad($nombreClaseEntidad);
        $nombreEntidadQuery = strtolower($nombreClaseEntidad);
        $qb = $repositorio->createQueryBuilder($nombreEntidadQuery);
        $whereString = '';
        foreach ($parametros as $key => $value) {
            $tipoCampo = $this->om->getClassMetadata($nombreValido)->getTypeOfField($key);

            $criteria = explode(':', $value);
            $criteriaValue = $criteria[0];
            $criteriaMode = (count($criteria) > 1)? $criteria[1] : '';
            $whereString .= (($whereString != '') ? ' AND ': '')
                .$nombreEntidadQuery.'.'.$key.' '.self::stringToSign($criteriaMode).' :'.$key.'Parameter';

            if($tipoCampo === 'datetime'){
                $qb->setParameter($key.'Parameter',Fecha::generar($criteriaValue.' 12:00am'));
            }elseif($criteriaMode == 'LIKE'){
                $qb->setParameter($key.'Parameter','%'.$criteriaValue.'%');
            }
            else{
                $qb->setParameter($key.'Parameter',$criteriaValue);
            }
        }
        if($whereString != ''){
            $qb->where($whereString);
        }

        if($ordenamiento){
            foreach($ordenamiento as $key => $value){
                $qb->addOrderBy($nombreEntidadQuery.'.'.$key, $value);
            }
        }
        return $qb;
    }

    private function stringToSign($signString)
    {
        if($signString == 'MAYOR'){
            $resultado = '>';
        }elseif($signString == 'MAYORIGUAL'){
            $resultado = '>=';
        }elseif($signString == 'MENOR'){
            $resultado = '<';
        }elseif($signString == 'MENORIGUAL'){
            $resultado = '<=';
        }elseif($signString == 'LIKE'){
            $resultado = 'LIKE';
        }elseif($signString == 'IGUAL'){
            $resultado = '=';
        }else{
            $resultado = '=';
        }
        return $resultado;
    }

    /**
     * Procesamiento del Formulario
     *
     * @param array $parameters
     *
     * @return array
     *
     * @throws InvalidFormException | BaseDatosException
     */
    private function recuperarDatos($parameters)
    {
        $nuevoParameters = [];
        !array_key_exists('fecha', $parameters) ?:  $nuevoParameters['fecha'] = $parameters['fecha'];

        !array_key_exists('hora', $parameters)  ?: $nuevoParameters['hora'] = $parameters['hora'];

        !array_key_exists('ip', $parameters)  ?: $nuevoParameters['ip'] = $parameters['ip'];

        !array_key_exists('hostname', $parameters)  ?: $nuevoParameters['hostname'] = $parameters['hostname'];

        return $nuevoParameters;
    }

    /**
     * Obtiene una firma simple. Si no existe se crea una nueva.
     *
     * @param integer $idUsuario
     *
     * @return FirmaSimple
     *
     */
    private function getFirmaByUsuario($idUsuario)
    {
        $repositorio = self::getRepository(self::NOMBRE_ENTIDAD);

        $firma = $repositorio->findOneBy(['idUsuario' => $idUsuario]);


        if(!$firma)
        {
            $firma = $this->crearFirmaSimple($idUsuario);

        }

        return $firma;

    }


    /**
     * Obtiene una firma simple. Si no existe lanza una excepcion.
     *
     * @param array $hashKey
     *
     * @return FirmaSimple
     *
     * @throws NotFoundHttpException
     */
    private function getFirmaByHashKey($hash)
    {
        $repositorio = self::getRepository(self::NOMBRE_ENTIDAD);

        $firma = $repositorio->findOneBy(['firma' => $hash]);

        if(! $firma)
        {
            throw new NotFoundHttpException(sprintf('El recurso \'%s\' no fue encontrado.', $hash));
        }

        return $firma;
    }

    /**
     * Crea objeto FirmaSimple para un id de Usuarios.
     *
     * @param integer $idUsuario
     *
     * @return FirmaSimple
     *
     */
    private function crearFirmaSimple($idUsuario)
    {
        /**  @var Usuarios $usuario  */
        $usuario = $this->get($idUsuario, 'Usuarios');

        if(!$usuario)
        {
            throw new NotFoundHttpException(sprintf('El usuario \'%s\' no fue encontrado.',$idUsuario));
        }

        $firma = $this->generarHashFirma($usuario);

        $parameters = [ 'idUsuario' => $usuario ,'firma' => $firma];

        $firma = self::getNewInstance(self::NOMBRE_ENTIDAD);
        $this->processForm($firma, $parameters, 'POST', self::NOMBRE_ENTIDAD);
        return $firma;
    }


    /**
     * Genera firma para el usuario.
     *
     * @param Usuarios $usuario
     *
     * @return string
     *
     */
    private function generarHashFirma($usuario)
    {

        $username = $usuario->getEmail();

        $nombre = $usuario->getNombre() ?: '';

        $primeroApellido = $usuario->getPrimerApellido() ?: '';

        $segundoApellido = $usuario->getSegundoApellido() ?: '';

        $nombreCompleto = $nombre.' '.$primeroApellido.' '.$segundoApellido;

        $firma = $this->generarHash( $username.' '.$nombreCompleto , self::ALGO_HASH);

        return $firma;

    }

    /**
     * Genera hash de firma.
     *
     * @param string $datos
     * @param string $algoritmoHash
     *
     * @return string
     *
     */
    private function generarHash($datos, $algoritmoHash)
    {
        $hash =  hash( $algoritmoHash , $datos  , false);

        return $hash;
    }

    /**
     * Obtiene firmas a partir de un array de ids de FirmaSimple.
     *
     * @param array $arrayIdFirmas
     *
     * @return Object
     */
    private function recuperarFirmas($arrayIdFirmas)
    {
        $firmasObtenidas = [];
        foreach($arrayIdFirmas as $Idfirma)
        {
            /**  @var FirmaSimple $firma  */
            if(  is_int($Idfirma) && ($firma = $this->get( $Idfirma , self::NOMBRE_ENTIDAD))  ){

                $firmasObtenidas[] = ['idUsuario' => $firma->getIdUsuario()->getId(), 'firma' => $firma->getFirma() ];
            }

        }

        return $firmasObtenidas;
    }
}
?>