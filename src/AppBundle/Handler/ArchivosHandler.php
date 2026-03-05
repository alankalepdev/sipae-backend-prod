<?php
/**
 * Created by PhpStorm.
 * User: mapaxe
 * Date: 24/03/2016
 * Time: 12:37 PM
 */
namespace AppBundle\Handler;

use AppBundle\Entity\Archivos;
use AppBundle\Exception\InvalidFormException;
use AppBundle\Exception\BaseDatosException;
use AppBundle\Util\Fecha;
use Doctrine\ORM\EntityManager;
use Doctrine\ORM\EntityRepository;
use Doctrine\ORM\Query\Expr;
use Doctrine\ORM\Tools\Pagination\Paginator;
use Exception;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\HttpFoundation\File\File;
use Symfony\Component\HttpKernel\Kernel;
use Symfony\Component\Serializer\Serializer;
use Symfony\Component\Serializer\Encoder\XmlEncoder;
use Symfony\Component\Serializer\Encoder\JsonEncoder;
use Symfony\Component\Serializer\Normalizer\ObjectNormalizer;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\HttpFoundation\File\UploadedFile;


class ArchivosHandler
{
    private $om;
    private $serializer;
    private $kernel;
    const ARCHIVOS_DIR = '\..\web\uploads';


    public function __construct(EntityManager $om, Kernel $kernel)
    {
        $this->om = $om;
        $encoders = array(new XmlEncoder(), new JsonEncoder());
        $normalizers = array(new ObjectNormalizer());
        $this->serializer = new Serializer($normalizers, $encoders);
        $this->kernel = $kernel;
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
     * Obtiene un solo registro.
     *
     * @param Archivos $archivo
     *
     * @return string
     */
    public function getPath($archivo)
    {
        $md5Archivo = $archivo->getMd5();

        $path = $this->obtenerPath($md5Archivo);

        return $path;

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
        $parameters = $this->guardarArchivo($parameters, 'file');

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
     * Actualiza una Entidad existente o Crea una Entidad con la informacion proporcionada.
     *
     * @param Archivos $entidad
     * @param array         $parameters
     * @param $nombreClaseEntidad
     *
     * @return Object
     */
    public function putSubir($entidad, array $parameters, $nombreClaseEntidad)
    {

        $parameters = $this->guardarArchivo($parameters, 'file');
        //Recupera el md5 antes de modificar la entidad.
        $md5 = $entidad->getMd5();

        $entidad =  $this->processForm($entidad, $parameters, 'PUT', $nombreClaseEntidad);


        //Si ya no existe un objeto Archivo con el mismo md5 entonces elimina el Archivo permanentemente.
        if(!($this->buscarArchivo($md5 , $nombreClaseEntidad)))
        {
            $this->eliminarArchivo($md5);
        }

        return $entidad;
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
     * @param string $nombreClaseEntidad
     *
     * @return boolean
     */
    public function delete($entidad, $nombreClaseEntidad)
    {

        try{
            /** @var Archivos $entidad */
            $hashKey = $entidad->getMd5();
            $extencion = $entidad->getExtencion();

            $this->om->remove($entidad);
            $this->om->flush();

            //Si ya no existe un objeto Archivo con el mismo hashKey entonces elimina el Archivo permanentemente.
            if(!($this->buscarArchivo($hashKey , $nombreClaseEntidad)) and !( $this->eliminarArchivo($hashKey)))
            {
                return false;
            }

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
     * Si un registro con el hashKey del archivo existe regresa TRUE, si no existe regresa FALSE.
     *
     * @param string $hashKey
     * @param string $nombreClaseEntidad
     *
     * @return boolean
     *
     */
    private function buscarArchivo($hashKey, $nombreClaseEntidad)
    {
        $repositorio = self::getRepository($nombreClaseEntidad);

        //Busca si ya existe una entidad Archivo con el mismo hashKey o md5.
        //Como podria haber mas de un archivo con el mismo hashkey, solo se toma un objeto Archivo.
        $entidad = $repositorio->findOneBy(['md5' => $hashKey]);

        if($entidad)
        {
            return true;
        }
        else
        {
            return false;
        }
    }

    /**
     * Si el archivo pudo ser eliminado regresa TRUE, sino FALSE.
     *
     * @param string $nombreArchivo
     *
     * @return boolean
     *
     */
    private function eliminarArchivo($nombreArchivo)
    {

            $pathArchivo = $this->obtenerPath($nombreArchivo);

            if(file_exists($pathArchivo) and unlink($pathArchivo))
            {
                return true;
            }
            else
            {
                return false;
            }
    }

    /**
     * Mueve el archivo a otra ubicacion. Regresa un array con datos del archivo.
     *
     * @param array $nuevosParameters
     * @param string $nombreParam
     *
     * @return array
     *
     * @throws NotFoundHttpException
     *
     *
     */
    private function guardarArchivo($parameters, $nombreParam)
    {
        $nombreArchivo = null;
        try{
            /** @var UploadedFile $uploadedFile */
            $uploadedFile =  $parameters[$nombreParam];
            //Obtener y verificar la extension del archivo.
            $extension = $uploadedFile->guessExtension();

            $nombreArchivo = $uploadedFile->getClientOriginalName();
            
            //Se checa si viene codificado como utf8 y lo normaliza
            $nombreArchivo = $this->normalizarNombre($nombreArchivo);
            //Si no viene como utf8 lo codifica a utf8
            $nombreArchivo = utf8_encode($nombreArchivo);
            //Lo vuelve a normalizar cuando ya esta como utf8
            $nombreArchivo = $this->normalizarNombre($nombreArchivo);

            //Generar hashKey para el archivo con el algoritmo md5.
            $hashKey = md5_file($uploadedFile->getPathname());
            //Crear el nuevo nombre que tendra el archivo fisico cuando este almacenado.
            $nuevoNombreArchivo = $hashKey;

            //Mover el archivo a la carpeta de almacenamiento.
            $imagenesDir = $this->kernel->getRootDir().self::ARCHIVOS_DIR;

            //Metodo move regresa un objeto tipo File.
            $fileObject =  $uploadedFile->move($imagenesDir, $nuevoNombreArchivo);

            //Obtener y regresar los campos que faltan para la entidad.
            $nuevosParameters = [];
            $nuevosParameters['nombre']    =  $nombreArchivo;
            $nuevosParameters['md5']       =  $hashKey;
            $nuevosParameters['extencion'] =  $extension;
            $nuevosParameters['mimeType']  =  $fileObject->getMimeType();

            return $nuevosParameters;

        }
        catch(\Exception $e){
            throw new NotFoundHttpException(sprintf('El recurso no se subio o no ha sido encontrado. No se ha guardado. '.$e->getMessage()));
        }
    }


    /**
     * Obtiene el archivo para ser descargado.
     *
     * @param string $md5Archivo
     *
     * @return string
     * @throws NotFoundHttpException
     *
     */
    private function obtenerPath($md5Archivo)
    {
        $archivosDir = $this->kernel->getRootDir().self::ARCHIVOS_DIR;

        $path = $archivosDir.'\\'.$md5Archivo;

        return $path;
    }

    /**
     * regresa el nombre del archivo normalizado, sin acentos o caracteres raros
     *
     * @param $nombreArchivo
     *
     * @return string
     *
     */
    private function normalizarNombre($nombreArchivo){
        $nombreArchivo = str_replace(array('á','à','â','ã','ª','ä'),"a",$nombreArchivo);
        $nombreArchivo = str_replace(array('Á','À','Â','Ã','Ä'),"A",$nombreArchivo);
        $nombreArchivo = str_replace(array('Í','Ì','Î','Ï'),"I",$nombreArchivo);
        $nombreArchivo = str_replace(array('í','ì','î','ï'),"i",$nombreArchivo);
        $nombreArchivo = str_replace(array('é','è','ê','ë'),"e",$nombreArchivo);
        $nombreArchivo = str_replace(array('É','È','Ê','Ë'),"E",$nombreArchivo);
        $nombreArchivo = str_replace(array('ó','ò','ô','õ','ö','º'),"o",$nombreArchivo);
        $nombreArchivo = str_replace(array('Ó','Ò','Ô','Õ','Ö'),"O",$nombreArchivo);
        $nombreArchivo = str_replace(array('ú','ù','û','ü'),"u",$nombreArchivo);
        $nombreArchivo = str_replace(array('Ú','Ù','Û','Ü'),"U",$nombreArchivo);
        $nombreArchivo = str_replace(array('[','^','´','`','¨','~',']'),"",$nombreArchivo);
        $nombreArchivo = str_replace("ç","c",$nombreArchivo);
        $nombreArchivo = str_replace("Ç","C",$nombreArchivo);
        $nombreArchivo = str_replace("ñ","n",$nombreArchivo);
        $nombreArchivo = str_replace("Ñ","N",$nombreArchivo);
        $nombreArchivo = str_replace("Ý","Y",$nombreArchivo);
        $nombreArchivo = str_replace("ý","y",$nombreArchivo);

        $nombreArchivo = str_replace("&aacute;","a",$nombreArchivo);
        $nombreArchivo = str_replace("&Aacute;","A",$nombreArchivo);
        $nombreArchivo = str_replace("&eacute;","e",$nombreArchivo);
        $nombreArchivo = str_replace("&Eacute;","E",$nombreArchivo);
        $nombreArchivo = str_replace("&iacute;","i",$nombreArchivo);
        $nombreArchivo = str_replace("&Iacute;","I",$nombreArchivo);
        $nombreArchivo = str_replace("&oacute;","o",$nombreArchivo);
        $nombreArchivo = str_replace("&Oacute;","O",$nombreArchivo);
        $nombreArchivo = str_replace("&uacute;","u",$nombreArchivo);
        $nombreArchivo = str_replace("&Uacute;","U",$nombreArchivo);
        return $nombreArchivo;
    }
}
?>