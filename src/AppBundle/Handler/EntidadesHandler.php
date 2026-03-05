<?php
/**
 * Created by PhpStorm.
 * User: mapaxe
 * Date: 24/03/2016
 * Time: 12:37 PM
 */
namespace AppBundle\Handler;

use AppBundle\Exception\InvalidFormException;
use AppBundle\Exception\BaseDatosException;
use AppBundle\Util\Fecha;
use AppBundle\Util\Ticket;
use Doctrine\ORM\EntityManager;
use Doctrine\ORM\EntityRepository;
use Doctrine\ORM\Query\Expr;
use Doctrine\ORM\Tools\Pagination\Paginator;
use Doctrine\ORM\Query\Expr\Join;
use Exception;
use JMS\Serializer\SerializerBuilder;
use Symfony\Component\Serializer\Serializer;
use Symfony\Component\Serializer\Encoder\XmlEncoder;
use Symfony\Component\Serializer\Encoder\JsonEncoder;
use Symfony\Component\Serializer\Normalizer\ObjectNormalizer;
use Doctrine\ORM\Query\ResultSetMapping;
use JMS\Serializer\SerializationContext;
use Symfony\Component\Security\Core\Exception\AccessDeniedException;
use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;
use AppBundle\Entity\Usuarios;
use AppBundle\Entity\UsuariosLdap;

class EntidadesHandler
{
    private $om;
    private $serializer;
    private $container;

    public function __construct(EntityManager $om, $container)
    {
        $this->om = $om;
        $encoders = array(new XmlEncoder(), new JsonEncoder());
        $normalizers = array(new ObjectNormalizer());
        $this->serializer = new Serializer($normalizers, $encoders);
        $this->container = $container;
    }

    /**
     * Obtener la lista de registros.
     *
     * @param int $limit  Cuantos registros debe regresar por pagina
     * @param int $pagina Pagina desde la cual comienza la lista de listas Convenios(la primer pagina es 0)
     * @param string $currentUrl
     * @param string $orderby
     * @param string $nombreClaseEntidad
     * @param array $criterios
     *
     * @return array
     */
    public function all($nombreClaseEntidad, $currentUrl, $limit = 0, $pagina = 0, $criterios = array(), $orderby = null, $ip = null, $campos = array(), $exportar = null)
    {
        $offset = $pagina - 1;
        $resultados = array();

        $repositorio = self::getRepository($nombreClaseEntidad);
        $qb = self::dinamicQueryBuilder($criterios, $nombreClaseEntidad, $repositorio, $orderby, $campos);
        
        $fetchJoinCollection = true;
        if ($limit == 0 && $pagina == 1)
            $fetchJoinCollection = false;
            $paginador = null;

        if(!$campos){
            $paginador  = new Paginator($qb, $fetchJoinCollection);
        }    
        
        
        $resultados['registrosTotales'] = $paginador ? count($paginador) : 0;
        
        $resultados['paginas'] = ($limit == 0) ? 1: ceil($resultados['registrosTotales']/$limit);
        $resultados['paginaActual'] = $pagina;
        $resultados['registrosPagina'] = 0;
        $resultados['lista'] = array();
        	
        if(!is_null($ip)) {
            $currentUrl = str_replace(strtolower($nombreClaseEntidad), 'exportar', $currentUrl);
            $entidad = '&entidad=' . $nombreClaseEntidad;
            $token = '&ticket='.Ticket::generarExportar($ip,$nombreClaseEntidad);
            $resultados['exportarPDF'] = $currentUrl . 'exportar=PDF' . $entidad . $token;
            $resultados['exportarEXCEL'] = $currentUrl . 'exportar=EXCEL' . $entidad . $token;
        }

        // if($metodoPaginador && $paginador){
        //     $this->paginacionFormatos($nombreClaseEntidad, $currentUrl, $limit,
        //      $pagina, $criterios, $orderby, 
        //      $resultados, $paginador, $metodoPaginador);

        // }
         if($campos){
            $resultados['lista'] = $qb->getQuery()->getResult();
        }
        else{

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

        }
        if($exportar == null){
            $serializer = SerializerBuilder::create()->build();
            $jsonContent = $serializer->serialize($resultados, 'json', SerializationContext::create()->enableMaxDepthChecks());

            return json_decode($jsonContent, true);
        }else {
            return $resultados;
        }
    }

    /**
     * Obtiene un solo registro.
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
     * Crea un nuevo registro.
     *
     * @param array $parameters
     * @param string $nombreClaseEntidad
     *
     * @return Object
     */
    public function post(array $parameters, $nombreClaseEntidad)
    {
        $entidad = self::getNewInstance($nombreClaseEntidad);
        return $this->processForm($entidad, $parameters, 'POST', $nombreClaseEntidad);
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
        return $this->processForm($entidad, $parameters, 'PUT', $nombreClaseEntidad);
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
        //var_dump(self::setFieldsValues($entidad,$nombreClaseEntidad, $parameters, $metodo));
        // para obtener los cambios de la instancia
        $cambios = self::setFieldsValues($entidad,$nombreClaseEntidad, $parameters, $metodo);
        try{
            $this->om->persist($entidad);
            $this->om->flush();

            if ($metodo === 'PUT' || $metodo === 'PATCH') {
                $this->insertLogBitacora($cambios['movimiento'],
                    stripslashes(json_encode($cambios)), $entidad, $this->om,
                   $this->om->getClassMetadata(get_class($entidad))->getTableName());
            }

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
        $serializer = SerializerBuilder::create()->build();
        $cambios['antes'] = $serializer->serialize($entidad, 'json',
            SerializationContext::create()->enableMaxDepthChecks());

        if($metodo === 'POST'){
            $cambios['movimiento'] = 'CREAR';
        }else if ($metodo === 'PUT' || $metodo === 'PATCH') {
            $cambios['movimiento'] = 'EDITAR';
        } else {
            $cambios['movimiento'] = 'ELIMINAR';
        }

        $propiedades = $this->om->getClassMetadata($nombreValido)->getFieldNames();
        if(isset($parametros['id'])){
            unset($parametros['id']);
        }

        if($this->om->getClassMetadata($nombreValido)->hasField('ultimaActualizacion')){
            unset($parametros['ultimaActualizacion']);
            $entidad->setUltimaActualizacion(Fecha::now());
        }

        if(isset($parametros['password']) && $this->om->getClassMetadata($nombreValido)->hasField('password')){
            $entidad->setPlainPassword($parametros['password']);
            unset($parametros['password']);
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

        $cambios['despues'] = $serializer->serialize($entidad, 'json',
            SerializationContext::create()->enableMaxDepthChecks());
        //var_dump($cambios);
        return $cambios;
    }

    private function dinamicQueryBuilder($parametros, $nombreClaseEntidad, EntityRepository $repositorio, $ordenamiento, $campos)
    {
        $nombreValido = self::prepararNombreClaseEntidad($nombreClaseEntidad);
        $nombreEntidadQuery = strtolower($nombreClaseEntidad);
        $qb = $repositorio->createQueryBuilder($nombreEntidadQuery);
        $whereString = '';
        $arrayJoins = array();
        foreach ($parametros as $nombreCampoALTo => $arrayValues) {
            $countParameter = 0;
            foreach ($arrayValues as $value){
                if(strpos($nombreCampoALTo, '.')){
                    $subKeyArray = explode('.', $nombreCampoALTo);
                    $nombreEntidadPadre = $nombreValido;
                    foreach($subKeyArray as $nombreCampo){
                        if($nombreCampo === end($subKeyArray) ){
                            $nombreEntidadQueryAlias = $nombreCampo;
                            $tipoCampo = $this->om->getClassMetadata($nombreEntidadPadre)->getTypeOfField($nombreCampo);
                            $nombreEntidadPadre = str_replace('AppBundle\\Entity\\','',$nombreEntidadPadre);
                            $nombreEntidadPadre = strtolower($nombreEntidadPadre);
                            $criteria = explode(':', $value);
                            $criteriaValue = $criteria[0];
                            $criteriaMode = (count($criteria) > 1) ? $criteria[1] : '';
                            $criteriaUnion = explode(';', $criteriaMode);
                            $criteriaMode = $criteriaUnion[0];

                            $modeQuery = 'AND';
                            $unionGroup = '';
                            if(isset($criteriaUnion[1])){
                                if($criteriaUnion[1] == 'ANDGROUPAND'){
                                    $modeQuery = 'AND';
                                    $unionGroup = ' ) AND';
                                } elseif($criteriaUnion[1] == 'ANDGROUPOR'){
                                    $modeQuery = 'AND';
                                    $unionGroup = ' ) OR';
                                } elseif($criteriaUnion[1] == 'ORGROUPAND'){
                                    $modeQuery = 'OR';
                                    $unionGroup = ' ) AND';
                                } elseif($criteriaUnion[1] == 'ORGROUPOR') {
                                    $modeQuery = 'OR';
                                    $unionGroup = ' ) OR';
                                } elseif($criteriaUnion[1] == 'AND' || $criteriaUnion[1] == 'OR' ) {
                                    $modeQuery = $criteriaUnion[1];
                                }
                            }

                            $nameParameter = $nombreEntidadPadre.$nombreEntidadQueryAlias.'Parameter'.$countParameter;

                            if($this->endsWith($whereString, "AND")
                                ||
                                $this->endsWith($whereString, "OR")
                            ){
                                $whereString .= ' (';
                            } elseif(($whereString != '')){
                                $whereString .= ' '.$modeQuery.' ';
                            } else{
                                $whereString .= '(';
                            }
                            $whereString .=
                                $nombreEntidadPadre . '.' . $nombreEntidadQueryAlias . ' '
                                . self::stringToSign($criteriaMode) . ' :' . $nameParameter;
                            $whereString .= $unionGroup;
                            if ($tipoCampo === 'datetime') {
                                $qb->setParameter($nameParameter, Fecha::generar($criteriaValue . ' 12:00am'));
                            } elseif ($criteriaMode == 'LIKE') {
                                $qb->setParameter($nameParameter, '%' . $criteriaValue . '%');
                            } elseif ($criteriaMode == 'NOTLIKE') {
                                $qb->setParameter($nameParameter, '%' . $criteriaValue . '%');
                            }   else {
                                $qb->setParameter($nameParameter, $criteriaValue);
                            }
                        } else {
                            $nombreValidoEntidad = $this
                                ->om
                                ->getClassMetadata($nombreEntidadPadre)
                                ->getAssociationTargetClass($nombreCampo);

                            $nombreEntidadJoin = str_replace('AppBundle\\Entity\\','',$nombreValidoEntidad);
                            $simpleNombreEntidadPadre = str_replace('AppBundle\\Entity\\','',$nombreEntidadPadre);
                            $lowerNombreEntidadJoin = strtolower($nombreEntidadJoin);

                            if (!array_key_exists($nombreValidoEntidad, $arrayJoins)) {
                                $arrayJoins = array_merge(
                                    $arrayJoins,
                                    array($nombreValidoEntidad => $lowerNombreEntidadJoin)
                                );
                                $fieldJoin = strtolower($simpleNombreEntidadPadre).'.'.$nombreCampo;
                                $fieldJoin2 = $lowerNombreEntidadJoin . '.id';
                                if(strtolower($simpleNombreEntidadPadre).'.'.$nombreCampo === 'usuarios.rolesdb'){
                                    $fieldJoin = 'usuarios.id';
                                    $fieldJoin2 = $lowerNombreEntidadJoin . '.idUsuario';
                                }
                                $qb->innerJoin(
                                    $nombreValidoEntidad,
                                    $lowerNombreEntidadJoin,
                                    Join::WITH,
                                    $fieldJoin .
                                    ' = ' .
                                    $fieldJoin2
                                );
                            }
                            $nombreEntidadPadre = $nombreValidoEntidad;
                        }
                    }
                } else {
                    $tipoCampo = $this->om->getClassMetadata($nombreValido)->getTypeOfField($nombreCampoALTo);
                    $criteria = explode(':', $value);
                    $criteriaValue = $criteria[0];
                    $criteriaMode = (count($criteria) > 1) ? $criteria[1] : '';
                    $criteriaUnion = explode(';', $criteriaMode);
                    $criteriaMode = $criteriaUnion[0];

                    $modeQuery = 'AND';
                    $unionGroup = '';
                    if(isset($criteriaUnion[1])){
                        if($criteriaUnion[1] == 'ANDGROUPAND'){
                            $modeQuery = 'AND';
                            $unionGroup = ' ) AND';
                        } elseif($criteriaUnion[1] == 'ANDGROUPOR'){
                            $modeQuery = 'AND';
                            $unionGroup = ' ) OR';
                        } elseif($criteriaUnion[1] == 'ORGROUPAND'){
                            $modeQuery = 'OR';
                            $unionGroup = ' ) AND';
                        } elseif($criteriaUnion[1] == 'ORGROUPOR') {
                            $modeQuery = 'OR';
                            $unionGroup = ' ) OR';
                        } elseif($criteriaUnion[1] == 'AND' || $criteriaUnion[1] == 'OR' ) {
                            $modeQuery = $criteriaUnion[1];
                        }
                    }

                    if($this->endsWith($whereString, "AND")
                        ||
                        $this->endsWith($whereString, "OR")
                    ){
                        $whereString .= ' (';
                    } elseif(($whereString != '')){
                        $whereString .= ' '.$modeQuery.' ';
                    } else{
                        $whereString .= '(';
                    }
                    $whereString .=
                        $nombreEntidadQuery . '.' . $nombreCampoALTo . ' '
                        . self::stringToSign($criteriaMode) . ' :' . $nombreCampoALTo . 'Parameter'.$countParameter;
                    $whereString .= $unionGroup;
                    if ($tipoCampo === 'datetime') {
                        $qb->setParameter(
                            $nombreCampoALTo . 'Parameter'.$countParameter,
                            Fecha::generar($criteriaValue . ' 12:00am')
                        );
                    } elseif ($criteriaMode == 'LIKE') {
                        $qb->setParameter($nombreCampoALTo . 'Parameter'.$countParameter, '%' . $criteriaValue . '%');
                    } elseif ($criteriaMode == 'NOTLIKE') {
                        $qb->setParameter($nombreCampoALTo . 'Parameter'.$countParameter, '%' . $criteriaValue . '%');
                    }else {
                        $qb->setParameter($nombreCampoALTo . 'Parameter'.$countParameter, $criteriaValue);
                    }
                }
                $countParameter++;
            }
        }
        if($whereString != ''){
            $qb->where($whereString.')');
        }

        $subEntidadesUnidas = [];
       // $qb->select(null);
       
       //$qb->addSelect('materias.descripcion as descripcion');

        if($campos){
            $selectStr = '';
            foreach($campos as $nombreCampo => $value){
                $subEntidades = explode('.', $nombreCampo);
                $subEntidades = array_merge([$nombreEntidadQuery], $subEntidades);
                $numSubEntidades = sizeof($subEntidades);
                
                if($numSubEntidades > 2){
                    
                    $campo = $subEntidades[$numSubEntidades-1];
                    $subEntidades = array_slice($subEntidades , 0, $numSubEntidades - 1, true);
                    $numSubEntidades -= 1;
                    for($cont = 1; $cont < $numSubEntidades; $cont++){
                        
                        if(in_array(trim($subEntidades[$cont]), $subEntidadesUnidas)) {continue;}
                        $qb->join($subEntidades[$cont-1].'.'.$subEntidades[$cont], $subEntidades[$cont]);
                        $subEntidadesUnidas[] = trim($subEntidades[$cont]);
                    }
                    if($value){
                        $selectStr = $selectStr.' '.$subEntidades[$numSubEntidades - 1].'.'.$campo.' as '.$value.', ';
                    }else{
                        $selectStr = $selectStr.' '.$subEntidades[$numSubEntidades - 1].'.'.$campo.', ';
                    }
                    
                }else{
                    if($value){
                        
                        $selectStr = $selectStr.' '.$subEntidades[0].'.'.$subEntidades[1].' as '.$value.', ';
                    }else{
                        $selectStr = $selectStr.' '.$subEntidades[0].'.'.$subEntidades[1].', ';
                    }
                   
                }
                
            }

            $qb->select(trim($selectStr, ', '));
        }

        //$entidadesOrdenamiento['idFolio']
        // $qb->join('estudiantes.idFolioSolicitud', 'idFolioSolicitud');
        if($ordenamiento){
            foreach($ordenamiento as $nombreCampo => $value){
                $subEntidades = explode('.', $nombreCampo);
                $subEntidades = array_merge([$nombreEntidadQuery], $subEntidades);
                $numSubEntidades = sizeof($subEntidades);
                if($numSubEntidades > 1){
                    
                    $campo = $subEntidades[$numSubEntidades-1];
                    $subEntidades = array_slice($subEntidades , 0, $numSubEntidades - 1, true);
                    $numSubEntidades -= 1;
                    for($cont = 1; $cont < $numSubEntidades; $cont++){
                        
                        if(in_array(trim($subEntidades[$cont]), $subEntidadesUnidas)) {continue;}
                        $qb->join($subEntidades[$cont-1].'.'.$subEntidades[$cont], $subEntidades[$cont]);
                        $subEntidadesUnidas[] = trim($subEntidades[$cont]);
                    }
                    $qb->addOrderBy($subEntidades[$numSubEntidades - 1].'.'.$campo, $value);
                }else{
                    $qb->addOrderBy($nombreEntidadQuery.'.'.$nombreCampo, $value);
                }
                
            }
        }

     //    var_dump($qb->getDQL());
        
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
        }elseif($signString == 'NOTLIKE'){
        $resultado = 'NOT LIKE';
        }elseif($signString == 'NOT'){
            $resultado = '!=';
        }elseif($signString == 'IGUAL'){
            $resultado = '=';
        }else{
            $resultado = '=';
        }
        return $resultado;
    }

    function endsWith($haystack, $needle) {
        if (preg_match("/".$needle."$/", $haystack) === 1) {
            return true;
        } else {
            return false;
        }
    }

    public function execMatriculas (array $parameters) {
        $idPromocion = $parameters['idPromocion'];
        $connection = $this->om->getConnection();
        $execMatriculas = $connection->prepare(
            "Exec generarMatriculaPromocion @idPromocion = :idPromocion");
        $execMatriculas->bindParam(':idPromocion', $idPromocion);
        $execMatriculas->execute();
        $execMatriculas->closeCursor();
        $connection->close();
        return true;
    }

    public function execMatriculaEstudiante (array $parameters) {
        $idEstudiante = $parameters['idEstudiante'];
        $connection = $this->om->getConnection();
        $execMatriculas = $connection->prepare(
            "Exec generarMatriculaEstudiante @idEstudiante = :idEstudiante");
        $execMatriculas->bindParam(':idEstudiante', $idEstudiante);
        $execMatriculas->execute();
        $execMatriculas->closeCursor();
        $connection->close();
        return true;
    }

    public function execCarteraPagos (array $parameters) {
        $idPromocion = $parameters['idPromocion'];
        $connection = $this->om->getConnection();
        $execMatriculas = $connection->prepare(
            "Exec generarCartera @idPromocion = :idPromocion");
        $execMatriculas->bindParam(':idPromocion', $idPromocion);
        $execMatriculas->execute();
        $execMatriculas->closeCursor();
        $connection->close();
        return true;
    }

    public function getMiembrosJurado($idComite) {
        $connection = $this->om->getConnection();
        $statement = $connection->prepare("SELECT '1' as n ,p.nombre +' '+ p.primer_apellido +' '+ p.segundo_apellido as Nombre, 
        ctj.valor FROM dbo.miembros_jurado mj 
        inner join dbo.profesores p on mj.id_profesor=p.id
        left join dbo.cat_tipo_jurado ctj on mj.id_tipo_jurado=ctj.id
        WHERE mj.id_comite_tutorial=".$idComite." 
        and mj.id_tipo_jurado=4
        union
        SELECT '2' as n ,p.nombre +' '+ p.primer_apellido +' '+ p.segundo_apellido as Nombre, ctj.valor FROM dbo.miembros_jurado mj 
        inner join dbo.profesores p on mj.id_profesor=p.id
        left join dbo.cat_tipo_jurado ctj on mj.id_tipo_jurado=ctj.id
        WHERE mj.id_comite_tutorial=".$idComite." 
        and mj.id_tipo_jurado=2
        union
        SELECT '3' as n ,p.nombre +' '+ p.primer_apellido +' '+ p.segundo_apellido as Nombre, ctj.valor FROM dbo.miembros_jurado mj 
        inner join dbo.profesores p on mj.id_profesor=p.id
        left join dbo.cat_tipo_jurado ctj on mj.id_tipo_jurado=ctj.id
        WHERE mj.id_comite_tutorial=".$idComite." 
        and mj.id_tipo_jurado=1
        union
        SELECT '4' as n ,p.nombre +' '+ p.primer_apellido +' '+ p.segundo_apellido as Nombre, ctj.valor FROM dbo.miembros_jurado mj 
        inner join dbo.profesores p on mj.id_profesor=p.id
        left join dbo.cat_tipo_jurado ctj on mj.id_tipo_jurado=ctj.id
        WHERE mj.id_comite_tutorial=".$idComite." 
        and mj.id_tipo_jurado=3
        union
        SELECT '5' as n ,p.nombre +' '+ p.primer_apellido +' '+ p.segundo_apellido as Nombre, ctj.valor FROM dbo.miembros_jurado mj 
        inner join dbo.profesores p on mj.id_profesor=p.id
        left join dbo.cat_tipo_jurado ctj on mj.id_tipo_jurado=ctj.id
        WHERE mj.id_comite_tutorial=".$idComite." 
        and mj.id_tipo_jurado=5
");
        $statement->execute();
        $lista = $statement->fetchAll();
        $connection->close();
        return $lista;
    }

    public function insertLogBitacora($accion, $data, $entity, EntityManager $em, $table) {
        $connection = $em -> getConnection();
        $connection->beginTransaction();
        $connection->setAutoCommit(false);
        $entidadId = $entity->getId();
        $tokenUser = $this->container->get('security.token_storage')->getToken()->getUser();
        $data = str_replace("\"antes\":\"", "\"antes\":", $data);
        $data = str_replace("\",\"movimiento\":", ",\"movimiento\":", $data);
        $data = str_replace(",\"despues\":\"", ",\"despues\":", $data);
        if (substr($data, -2, 1) == "\"")
            $data = substr_replace($data, "}", -2);
        $usuario = !empty($tokenUser) ? $tokenUser : ''; //empty($tokenUser) ? $tokenUser : "";

        $execMatriculas = $connection -> prepare(
            'EXEC insertBitacora @accion = :accion,
					@data = :data,
					@tabla = :tabla,
					@usuario = :usuario,
					@idObjeto = :idObjeto;');

        $execMatriculas -> bindParam(':accion', $accion);
        $execMatriculas -> bindParam(':data', $data);
        $execMatriculas -> bindParam(':tabla', $table);
        $execMatriculas -> bindParam(':usuario', $usuario);
        $execMatriculas -> bindParam(':idObjeto', $entidadId);
        $execMatriculas ->execute();

        $connection -> commit();
        $connection -> close();
    }

    public function generarCargaAcademica(array $parametros) {
        $idEstudiante = $parametros['idEstudiante'];
        $connection = $this ->om -> getConnection();
        $connection->beginTransaction();
        $connection->setAutoCommit(false);

        $execMatriculas = $connection -> prepare(
            'EXEC cargaAcademica @idEstudiante = :idEstudiante;');

        $execMatriculas -> bindParam(':idEstudiante', $idEstudiante);
        $execMatriculas ->execute();

        $connection -> commit();
        $connection -> close();
        return true;
    }

    public function checkRoles(TokenInterface $token,  $habilitarAccesoRoles = true, $rolesAcceso = [] ,$checarTodosRoles = false ){
        
        if($habilitarAccesoRoles != true) return;
        $usuario = $token->getUser();
        
        if(!($usuario instanceof Usuarios or $usuario instanceof UsuariosLdap) or  empty($usuario) or empty($usuario->getId()) ){
            throw new AccessDeniedException();
        }
        $idUsuario = $usuario->getId();
        $om = $this->om;
        $query = $om->createQuery("SELECT r.nombre rol
                    FROM AppBundle\Entity\UsuariosRoles ur
                    JOIN ur.idRol r
                    WHERE ur.idUsuario=".$idUsuario);

        $queryRoles = $query->getResult();
        $rolesUsuario = [];
        foreach ($queryRoles as $rol) {
            $rolesUsuario[] = $rol['rol'];
        }
        if($checarTodosRoles && array_intersect($rolesUsuario, $rolesAcceso) !== $rolesAcceso){
             throw new AccessDeniedException();
        }

        if(!$checarTodosRoles && count(array_intersect($rolesUsuario, $rolesAcceso)) <= 0){
             throw new AccessDeniedException();
        }
       
    }

    /**
     * Obtiene firmas simples por id de usuario.
     *
     * @param integer $idUsuario
     *
     * @return array
     *
     */
    public function getFirmasByIdUsuario($idUsuario, $nombreEntidad)
    {
        $om = $this->om;
        $query = $om->createQuery("SELECT f
                    FROM AppBundle\Entity\FirmaSimple f
                    JOIN f.idUsuario u
                    WHERE f.idUsuario=".$idUsuario);

        $firmas = $query->getResult();
        //$repositorio = self::getRepository($nombreEntidad);
       // $firma = null;
       // $firma = $repositorio->findOneBy(['idUsuario' => $idUsuario]);

        return $firmas;

    }

    /**
     * Obtener un array de registros para formatos
     *
     * @param int $limit  Cuantos registros debe regresar por pagina
     * @param int $pagina Pagina desde la cual comienza la lista de listas Convenios(la primer pagina es 0)
     * @param string $currentUrl
     * @param string $orderby
     * @param string $nombreClaseEntidad
     * @param array $criterios
     *
     * @return array
     */
    private function paginacionFormatos($nombreClaseEntidad, $currentUrl, $limit = 0, $pagina = 0, $criterios = array(), $orderby = null,
     &$resultados, $paginador, $metodoPaginador){
            
            $classEntidadController = 'AppBundle\\Controller\\'.$nombreClaseEntidad.'Controller';
            
            $pushEntidadArray = function($first, $max, &$resultados)use($limit, $classEntidadController, $paginador, $metodoPaginador){

            if($limit != 0){
            $paginador->getQuery()
                ->setFirstResult($first)
                ->setMaxResults($max);
                
            }else{
                $paginador->getQuery()
                ->setFirstResult($first)
                ->setMaxResults($max);
                
            }
            
            foreach ($paginador as $pageItem) {
                $pageItem =  call_user_func_array([$classEntidadController, $metodoPaginador], [$pageItem]);
                
                array_push($resultados['lista'], $pageItem);
                $resultados['registrosPagina']+= 1;
                
            }

        };
        $groupSize = 50;
        if($limit == 0){
            $limit = $resultados['registrosTotales'] ;
        }

        $numeroGrupos = round($limit/$groupSize, 0);
        $restantes = $limit - $numeroGrupos*$groupSize;
        $offset = $pagina - 1;
        $first = $limit * $offset;

        for($grupo = 1; $grupo <= $numeroGrupos; $grupo++ ){
            $pushEntidadArray($first, $groupSize, $resultados);
            $first += $groupSize;
        }

        if($restantes > 0){
             $pushEntidadArray($first, $restantes, $resultados);
        }
         
        unset($paginador);
    }   
}
?>