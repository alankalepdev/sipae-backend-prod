<?php
namespace AppBundle\Controller;

use AppBundle\Entity\Estudiantes;
use AppBundle\Exception\InvalidFormException;
use AppBundle\Exception\BaseDatosException;

use FOS\RestBundle\Controller\FOSRestController;
use FOS\RestBundle\Controller\Annotations;
use FOS\RestBundle\Request\ParamFetcherInterface;
use FOS\RestBundle\Util\Codes;

use Nelmio\ApiDocBundle\Annotation\ApiDoc;

use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\ResponseHeaderBag;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use \TCPDF;
use AppBundle\Util\Ticket;

class ReporteadorController extends FOSRestController
{
    const NOMBRE_ENTIDAD = 'Reportes';

    const DIR_ARCHIVOS_SHELL = '\..\src\AppBundle\Util\reporteador';

    const DIR_ARCHIVOS_TEMP = '\..\tmp';

    /**
     * Lista de reportes con $id de usuario especificado
     *
     * @ApiDoc(
     *   section = "Reporteador",
     *   description = "Lista de reportes segun rol de usuario con $id de usuario",
     *   statusCodes = {
     *     200 = "Codigo generado cuando se encontraron reportes",
     *     404 = "Codigo generado cuando no se encontraron reportes",
     *     500 = "Codigo generado cuando se produjeron errores"
     *   }
     * )
     *
     * @param mixed $id      the id
     *
     * @return array
     */
    public function getReportesAction($id)
    {
        $pathShellScripts = $this->get('kernel')->getRootDir().self::DIR_ARCHIVOS_SHELL;
         
        $verificarReporteador = $this->verificarReporteador($pathShellScripts);
        if($verificarReporteador instanceof Response){
            return $verificarReporteador;
        }

        //Permission mask, 0 no access, 1 admin, 2 read only, 18 read + delete, 30 read + write + delete, 32 execute only
        $parametrosReporte = array_merge( $this->obtenerCredencialesJasper() , ["type" => "reportUnit"]) ;

        $pathReporteador = $this->obtenerUrlReporteador()."/rest_v2/resources/";
        $salida = $this->ejecutarScriptShell($pathShellScripts.'\\'.'buscarRecursosReporteador.sh', 
            [http_build_query($parametrosReporte), 
            $pathReporteador]
            );

        try {
            $resourceLookup = json_decode(end($salida))->resourceLookup;
            $reportesArray = $resourceLookup;
            $reportesArrayNuevo = [];
                    foreach ($reportesArray as $objetoReporte) {

                $usuario = $this->getEntidadOr404($id, 'Usuarios');
                if($usuario instanceof Response){
                    return $usuario;
                }

                //$rolesUsuario = $usuario->getRoles();
                $em = $this->getDoctrine()->getEntityManager();
                $query = $em->createQuery("SELECT r.nombre rol
                    FROM AppBundle\Entity\UsuariosRoles ur 
                    JOIN ur.idRol r
                    WHERE ur.idUsuario=".$id);

                $rolesUsuario = $query->getResult();
                
                $verificarPermisoRecurso = false;
                //$rolesUsuario = ['DETECTIVE', 'PROFESOR'];
                foreach ($rolesUsuario as $rol) {
                        $verificarPermisoRecurso = $this->verificarPermisoRecurso($pathShellScripts,
                        str_replace(array('\\/'),"/", $objetoReporte->uri ), trim($rol['rol']));
                        if($verificarPermisoRecurso) break;
                }

                if(!$verificarPermisoRecurso) continue;
                    $reporte = [];
                    $reporte["nombreReporte"] = $objetoReporte->label;
                    $reporte["pathReporteador"] = $objetoReporte->uri;
                    $reporte["descripcion"] = $objetoReporte->description;
                    $reportesArrayNuevo[] = $reporte;
            }
            
        } catch(\Exception $e){
            return $response = $this->jsonResponse(Codes::HTTP_NOT_FOUND, 
                "No hay reportes para el usuario especificado");
        }
        
        // throw new BaseDatosException("Error Processing Request", 500);
        //var_dump($salida->resourceLookup);
        if(empty($reportesArrayNuevo)){
             return $response = $this->jsonResponse(Codes::HTTP_NOT_FOUND, 
                "No hay reportes para el usuario especificado");
        }
        return $response = $this->jsonResponse(Codes::HTTP_OK, null, 
            ["reportes" => $reportesArrayNuevo]);
    }


    /**
     * Obtiene un reporte del reporteador, es posible pasar mas parametros al reporte
     *
     * @ApiDoc(
     *   section = "Reporteador",
     *   description = "Obtiene un reporte del reporteador, tambien se pueden pasar mas parametros al reporte",
     *   parameters={
     *      {"name"="pathReporteador", "dataType"="string", "required"=true, "description"="path del reporte a descargar"},
     *      {"name"="ticket", "dataType"="string", "required"=true, "description"="ticket para descargar el reporte"},
     *   },
     *   statusCodes = {
     *     200 = "Codigo generado cuando la consulta regresa reporte en pdf",
     *     500 = "Codigo generado cuando la consulta responde con errores.",
     *     404 = "Codigo generado cuando la consulta no fue correcta"
     *   }
     * )
     *
     *
     * @param int    $id      the todo id
     * @param Request $request      the request object
     *
     * @throws NotFoundHttpException when todo not exist
     */
    public function getReporteAction($id, Request $request)
    {
        //Comprueba que existen los parametros requeridos del request
        $parametros = $request->query->all();

        if(!array_key_exists("pathReporteador", $parametros)){
            return $response = $this->jsonResponse(Codes::HTTP_NOT_FOUND,  
                "No se ha enviado el parametro pathReporteador");
        }

        if(!array_key_exists("ticket", $parametros)){
            return $response = $this->jsonResponse(Codes::HTTP_NOT_FOUND,  
                "No se ha enviado el ticket");
        }

        $pathReporteador = $parametros["pathReporteador"];
        $ticket = $parametros["ticket"];
        unset($parametros["pathReporteador"]);
        unset($parametros["ticket"]);

        
        $usuario = $this->getEntidadOr404($id, 'Usuarios');
        if($usuario instanceof Response){
            return $usuario;
        }
    

        try{
             if(!$this->validarReporteTicket($request->getClientIp(), $pathReporteador, $usuario->getUsername(), $ticket)){
            return $response = $this->jsonResponse(Codes::HTTP_NOT_FOUND,  
                "El ticket no es valido");
            }
        }catch(\Exception $e){
            return $response = $this->jsonResponse(Codes::HTTP_NOT_FOUND, 
                "El ticket no es valido");
        }
       
        //Crea path y url necesarias para generar y guardar el reporte
        $urlReporteador = $this->obtenerUrlReporteador();
        $pathReporteador = str_replace(array('\\/', '%20', ' '),"/", $pathReporteador );
        $pathReporteadorPermiso = $pathReporteador;
        $pathReporteador = $urlReporteador."/rest_v2/reports".$pathReporteador.".pdf"; //"reportes_de_prueba/reporte91110.pdf";

        $pathShellScripts = $this->get('kernel')->getRootDir().self::DIR_ARCHIVOS_SHELL;
        //Se checa si el servidor de reportes esta corriendo
        $verificarReporteador = $this->verificarReporteador($pathShellScripts);
        if($verificarReporteador instanceof Response){
            return $verificarReporteador;
        }
        // $this->get('security.token_storage')->getToken()->getUser();
        $usuario = $this->getEntidadOr404($id, 'Usuarios');
        if($usuario instanceof Response){
            return $usuario;
        } 

        //$rolesUsuario = $usuario->getRoles();
        $em = $this->getDoctrine()->getEntityManager();
        $query = $em->createQuery("SELECT r.nombre rol
                    FROM AppBundle\Entity\UsuariosRoles ur 
                    JOIN ur.idRol r
                    WHERE ur.idUsuario=".$id);

        $rolesUsuario = $query->getResult();

        $verificarPermisoRecurso = false;
        foreach ($rolesUsuario as $rol) {
                $verificarPermisoRecurso = $this->verificarPermisoRecurso($pathShellScripts,
                $pathReporteadorPermiso , trim($rol['rol']));
                if($verificarPermisoRecurso) break;
        }

        if(!$verificarPermisoRecurso){
                return $response = $this->jsonResponse(Codes::HTTP_NOT_FOUND, 
                    "No tiene permiso para ver el recurso o el recurso no existe");
            }
      try{
        //Se randomiza para evitar eliminar archivos iguales de otros threads
        $pathDestinoReportePdf = $this->get('kernel')->getRootDir().self::DIR_ARCHIVOS_TEMP.'\\'.rand().'.pdf';//$pathShellScripts.'\\'.'reporte.pdf';

        $parametrosReporte = array_merge( $this->obtenerCredencialesJasper() , $parametros) ;
        $parametrosReporte = $this->normalizarParametros($parametrosReporte);
        
        $salida = $this->ejecutarScriptShell($pathShellScripts.'\\'.'generarReporteLogin.sh', [
            $pathDestinoReportePdf,
            http_build_query($parametrosReporte),
            $pathReporteador
            ]);
        $fileContents = file_get_contents($pathDestinoReportePdf);
        $contenidoReporte = json_decode($fileContents, true);
        
        if($contenidoReporte){
            if(array_key_exists('message', $contenidoReporte)){
                unset($contenidoReporte['message']);
            }
            if(file_exists($pathDestinoReportePdf)){
            unlink($pathDestinoReportePdf);
        } 
            return $this->jsonResponse(Codes::HTTP_NOT_ACCEPTABLE, "Alguno de los parametros no tiene un tipo de dato valido", $contenidoReporte);
        }
        
        $response = new BinaryFileResponse($pathDestinoReportePdf);

        $response->headers->set('Content-Type', 'application/pdf');
        $response->deleteFileAfterSend(true);
        
        return $response;

        }catch (\Exception $e){
            return $response = $this->jsonResponse(Codes::HTTP_NOT_FOUND, 
                "No se ha podido generar el reporte, alguno de los parametros tiene un caracter no valido");
        }
    }

    /**
     * Obtiene un ticket para descargar un reporte
     *
     * @ApiDoc(
     *   section = "Reporteador",
     *   description = "Obtiene un ticket para descargar un reporte",
     *   parameters={
     *      {"name"="pathReporteador", "dataType"="string", "required"=true, "description"="path del reporte a descargar"},
     *   },
     *   statusCodes = {
     *     200 = "Codigo generado cuando la consulta regresa reporte en pdf",
     *     500 = "Codigo generado cuando la consulta responde con errores.",
     *     404 = "Codigo generado cuando la consulta no fue correcta"
     *   }
     * )
     *
     *
     * @param int    $id      the todo id
     * @param Request $request      the request object
     *
     * @throws NotFoundHttpException when todo not exist
     */
    public function postReporteTicketAction(Request $request)
    {
        //Comprueba que existen los parametros requeridos del request
        $parametros = $request->request->all();

        if(!array_key_exists("pathReporteador", $parametros)){
            return $response = $this->jsonResponse(Codes::HTTP_NOT_FOUND,  
                "No se ha enviado el parametro pathReporteador");
        }

        $pathReporteador = $parametros["pathReporteador"];
        $ticket = null;
        
        $ticket = Ticket::generar($request->getClientIp(), $pathReporteador, $this->getUser()->getUsername());
        
        if(!$ticket){
            return $response = $this->jsonResponse(Codes::HTTP_NOT_FOUND, 
                "No se ha podido generar el ticket, path reporteador tiene un caracter no valido");
        }

        $routeOptions = array(
                'ticket' => $ticket,
                '_format' => $request->attributes->get('_format')
            );

        return $response = new Response(
                json_encode($routeOptions),
                Codes::HTTP_CREATED,
                array('content-type' => 'application/json')
            );
    }

    /**
     * Obtiene una lista de los parametros del reporte
     *
     * @ApiDoc(
     *   section = "Reporteador",
     *   description = "Obtiene una lista de parametros del reporte especificado con id del usuario con rol",
     *   parameters={
     *      {"name"="pathReporteador", "dataType"="string", "required"=true, "description"="path del reporteador obtenido del reporte con getReportes"}
     *   },
     *   statusCodes = {
     *     201 = "Codigo generado cuando la consulta crea un pdf",
     *     500 = "Codigo generado cuando la consulta responde con errores.",
     *     404 = "Codigo generado cuando la consulta responde con error de formato de fecha"
     *   }
     * )
     *
     *
     * @param int    $id      the todo id
     * @param Request $request      the request object
     *
     * @throws NotFoundHttpException when todo not exist
     */
    public function getParametrosReporteAction($id, Request $request)
    {
        $parametros = $request->query->all();

        if(!array_key_exists("pathReporteador", $parametros) ){
            return $response = $this->jsonResponse(Codes::HTTP_NOT_FOUND, 
                "No se ha enviado el parametro pathReporteador");
        }
        $pathReporteador = $parametros['pathReporteador'];
    
        $pathShellScripts = $this->get('kernel')->getRootDir().self::DIR_ARCHIVOS_SHELL;

        $verificarReporteador = $this->verificarReporteador($pathShellScripts);
        if($verificarReporteador instanceof Response){
            return $verificarReporteador;
        }

        $parametros = [];
        //Permission mask, 0 no access, 1 admin, 2 read only, 18 read + delete, 30 read + write + delete, 32 execute only
        $parametrosReporte = $this->obtenerCredencialesJasper();
        //$parametrosReporte = $this->normalizarParametros($parametrosReporte);

        $parametros[0] = http_build_query($parametrosReporte);

        $pathReporteador = str_replace(array('\\/'),"/", $pathReporteador);
        $pathReporteador = $this->normalizarNombre ($pathReporteador, "_",true);
        $parametros[1] = $this->obtenerUrlReporteador()."/rest_v2/reports".$pathReporteador."/inputControls/";//.$nombreReporte;//."main_jrxml"; 
        
        // var_dump($parametros[1]);
        // throw new BaseDatosException("Error Processing Request", 500);
        $salida = $this->ejecutarScriptShell($pathShellScripts.'\\'.'parametrosReporte.sh', $parametros);

        if(is_null(end($salida))){
            return $response = $this->jsonResponse(Codes::HTTP_NOT_FOUND, 'No existe el path del reporteador');
        }

        try {
  
            $inputControlObjeto = json_decode(end($salida), true);
                if( array_key_exists('errorCode', $inputControlObjeto)  ){
                    return $response = $this->jsonResponse(Codes::HTTP_NOT_FOUND, "No existe el path del reporte");
            }
             $inputControlArray = $inputControlObjeto["inputControl"];
            $inputControlArrayNuevo = [];
        foreach ($inputControlArray as $control) {
            $inputControl = [];
            $inputControl["id"] = $control["id"];
            $inputControl["tipo_parametro"] = $control["dataType"];
            $inputControlArrayNuevo[] = $inputControl;
        }
            
        } catch(\Exception $e){
            return $response = $this->jsonResponse(Codes::HTTP_OK, "El reporte no tiene parametros");
        }

        return $response = $this->jsonResponse(Codes::HTTP_OK, null, ['parametros' => $inputControlArrayNuevo]);
   
    }

    /**
     * Valida un ticket de reporte
     *
     * @param string $clientIp
     * @param string $username
     * @param string $pathReporte
     * @param string $ticket
     * @return boolean
     *
     * @throws NotFoundHttpException
     */
    protected function validarReporteTicket($clientIp, $pathReporte, $username, $ticket)
    {
    
        try {
           
            return Ticket::validar($clientIp, $pathReporte, $username, $ticket);
            
        } catch (InvalidFormException $exception) {
            return $exception->getForm();
        } catch (BaseDatosException $exception) {
            return $exception->getErrors();
        }

        return false;
    }

    /**
     * Busca y ejecuta un archivo Bat con los argumentos que se pasen.
     *
     * @param string $pathBat
     * @param string $nombreBat
     * @param array $argumentos
     *
     * @return Estudiantes
     *
     * @throws NotFoundHttpException
     */
    protected function ejecutarScriptBat($pathBat, $argumentos = [])
    {
        //nombreBat debe tener la extension .bat ej. nombreBat = "miarchivo.bat"
        $arraySalida = [];
        $parametros = "";
        foreach ($argumentos as $arg) {
            //escapeshellarg verifica y quita los caracteres extranios que se manden al archivo bat
            $arg = escapeshellarg($arg);
            $parametros = $parametros." ".$arg;
        }
        $gitDir = ' "'.$this->getParameter('reporting_git_dir').'" ';
        
        //pathBath es la ubicacion del archivo bat que se va a ejecutar
        //parametros es un string que contiene los parametros que se le pasan al archivo bat
        //arraySalida es un array que va almacenar la salida al ejecutar el archivo bat
        exec($pathBat.$gitDir.$parametros, $arraySalida);
        return $arraySalida;
    }

   /**
     * Busca y ejecuta un archivo Bat con los argumentos que se pasen.
     *
     * @param string $pathBat
     * @param string $nombreBat
     * @param array $argumentos
     *
     * @return Estudiantes
     *
     * @throws NotFoundHttpException
     */
    protected function ejecutarScriptShell($pathShell, $argumentos = [], $pathBat = null)
    {
        if(!$pathBat){
            $pathBat =  $this->get('kernel')->getRootDir().self::DIR_ARCHIVOS_SHELL;
            $pathBat = $pathBat."\\"."ejecutarShells.bat";
        }

        $parametros = [];
        $parametros[0] = $pathShell;
        $parametros = array_merge( $parametros, $argumentos);
        //nombreShell debe tener la extension .bat ej. nombreBat = "miarchivo.bat"
        $arraySalida = $this->ejecutarScriptBat($pathBat, $parametros);
        return $arraySalida;
    }

    /**
     * normaliza parametros de un array de parametros
     *
     * @param array $parametros
     *
     * @return array
     *
     */
    private function normalizarParametros($parametros){
        $parametrosNuevos = [];
        foreach ($parametros as $key => $value) {
            $parametrosNuevos[$key] = $this->normalizarNombre($value);
        }
        return $parametrosNuevos;
    }

    /**
     * regresa el nombre del archivo normalizado, sin acentos o caracteres raros
     *
     * @param string $nombreArchivo
     * @param string $caracterReemplazo
     * @param bool $esPath
     * @return string
     *
     */
    private function normalizarNombre($nombreArchivo, $caracterReemplazo = null, $esPath = null){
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

        if(!$caracterReemplazo){
            $caracterReemplazo = " ";
        }

        $nombreArchivo = str_replace(array(':','\\', '&', '=', ',', '.', ';', '<', '>', 
            '@', '+', '-', '?', '¿', "'", '*', '°', '%'), $caracterReemplazo, $nombreArchivo);
        if(!$esPath){
            $nombreArchivo = str_replace(array('/')," ",$nombreArchivo);
        }
        return $nombreArchivo;
    }


    /**
     * Verificar si el servidor jaspersoft server esta corriendo.
     *
     * @param string $pathShellScripts
     *
     * @return array
     *
     */
    private function verificarReporteador($pathShellScripts){
        
        $host = $this->getParameter('reporting_host');
        $puerto = $this->getParameter('reporting_port');
        $url = $this->getParameter('reporting_url');

        $salida = $this->ejecutarScriptShell($pathShellScripts.'\\'.'verificarReporteador.sh', [$host, $puerto, $url]);
        if(!empty($salida) and end($salida) == "200"){
        }
        else{
            return $this->jsonResponse(Codes::HTTP_INTERNAL_SERVER_ERROR, "El servidor de reportes no esta disponible");
        }
    }

    /**
     * Recupera la url del reporteador de config.yml
     *
     *
     * @return Estudiantes
     *
     * @throws NotFoundHttpException
     */
    private function obtenerUrlReporteador()
    {
        $url = $this->getParameter('reporting_url');
        $host = $this->getParameter('reporting_host');
        $puerto = $this->getParameter('reporting_port');

        return $urlReporteador = $host.':'.$puerto.$url;
    }

     /**
     * Recupera las credenciales del admin del reporteador
     *
     * @param object $usuario
     * @param bool $admin
     *
     * @return array
     *
     * @throws NotFoundHttpException
     */
    private function obtenerCredencialesJasper()
    {
        $usuario = [];
        $usuario['j_username'] = $this->getParameter('reporting_admin_username');
        $usuario['j_password']  = $this->getParameter('reporting_password');

        return $usuario;
    }

    /**
     * Verificar que el usuario tenga permisos para ver el recurso del reporteador
     *
     * @param string $pathShellScripts
     * @param string $pathRecursoReporteador
     * @param string $roleReporteador
     *
     * @return bool
     *
     * @throws NotFoundHttpException
     */
    private function verificarPermisoRecurso($pathShellScripts, $pathRecursoReporteador, $roleReporteador)
    {
        $urlReporteador = $this->obtenerUrlReporteador();
        //Se pregunta al reportador si existe el permiso especificado
        $salida = $this->ejecutarScriptShell($pathShellScripts.'\\'.'verificarPermiso.sh', [
            http_build_query(array_merge($this->obtenerCredencialesJasper(), 
                ['recipientId' => $roleReporteador, 'recipientType' => 'role'])),
            $urlReporteador."/rest_v2/permissions".$pathRecursoReporteador
            ]);

       try {
        //Se revisa si existe el permiso del rol especificado
            $permission = json_decode(end($salida))->permission; //objeto tipo array
            $permission = reset($permission);
            if(empty($permission) or $permission->mask == 0){
                    return false;
                }else{
                    return true;
                }
            } catch(\Exception $e){
                    return false;
                }
    }

    /**
     * Busca un registro o lanza una excepción 404.
     *
     * @param mixed $id
     *
     * @param string $nombreEntidad
     *
     * @return Estudiantes
     *
     * @throws NotFoundHttpException
     */
    protected function getEntidadOr404($id, $nombreEntidad)
    {
        if (!($convenio = $this->container->get('app.entity.handler')->get($id, $nombreEntidad))) {
            return $this->jsonResponse(Codes::HTTP_NOT_FOUND, 
                sprintf('El recurso \'%s\' no fue encontrado.',$id));
        }

        return $convenio;
    }

    /**
     * Crea y retorna un objeto response de tipo json
     *
     * @param int $code
     *
     * @param string $message
     *
     * @param array $extraParameters
     *
     * @return Response
     *
     * @throws NotFoundHttpException
     */
    protected function jsonResponse($code, $message = null, $extraParameters = [])
    {
        $parameters = [];

        $code = $code ?: Codes::HTTP_NOT_FOUND;
        if($message){
            $parameters = ["code" => $code, "message" => $message];
        }else{
            $parameters = ["code" => $code];
        }
        
        if(!empty($extraParameters)){
            $parameters = array_merge($parameters, $extraParameters);
        }
        return $response = new Response(
                json_encode($parameters),
                $code,
                array('content-type' => 'application/json')
                );
    }

}

