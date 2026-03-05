<?php
namespace AppBundle\Controller;

use AppBundle\Entity\Archivos;
use AppBundle\Exception\InvalidFormException;
use AppBundle\Exception\BaseDatosException;
use AppBundle\Util\Ticket;

use FOS\RestBundle\Controller\FOSRestController;
use FOS\RestBundle\Controller\Annotations;
use FOS\RestBundle\Util\Codes;

use Nelmio\ApiDocBundle\Annotation\ApiDoc;

use Symfony\Component\Config\Definition\Exception\Exception;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\ResponseHeaderBag;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\HttpKernel\Exception\UnauthorizedHttpException;
use Symfony\Component\Security\Core\Exception\BadCredentialsException;

class ArchivosController extends FOSRestController
{
    const NOMBRE_ENTIDAD = 'Archivos';

    /**
     * Descarga PDF/EXCEL Lista de registros de una Entidad.
     *
     * @ApiDoc(
     *   section = "Archivos",
     *   description = "Descarga PDF/EXCEL Lista de registros de una Entidad.",
     *   statusCodes = {
     *     200 = "Codigo generado cuando la consulta fue correcta",
     *   }
     * )
     *
     * @Annotations\QueryParam(name="pagina", requirements="d+", nullable=true, description="Pagina desde la cual comienza la lista")
     * @Annotations\QueryParam(name="limit", requirements="d+", nullable=true, description="Cuantos registros debe regresar por pagina")
     * @Annotations\QueryParam(name="criterios", nullable=true, description="Criterios de busqueda(campo~valor:IGUAL,campo2~valor:LIKE)")
     * @Annotations\QueryParam(name="ordenamiento", nullable=true, description="Criterios de ordenamiento(campo:ASC,campo2:DESC)")
     * @Annotations\QueryParam(name="entidad", nullable=false, description="Nombre de la Entidad")
     * @Annotations\QueryParam(name="exportar", nullable=false, description="PDF/EXCEL")
     * @Annotations\QueryParam(name="ticket", nullable=false, description="Ticket de Validacion para evitar Descargar No Autoriazada Automatico")
     *
     * @param Request $request      the request object
     *
     * @return array
     */
    public function getExportarAction(Request $request)
    {

        try {
            $exportar = $request->query->get('exportar');
            $ticket = $request->query->get('ticket');
            $entidad = $request->query->get('entidad');
            if(is_null($exportar)||is_null($ticket)||is_null($entidad)){
                throw new NotFoundHttpException('El codigo de ticket no es valio o ha expirado');
            }
            if(!Ticket::validarEntidad($request->getClientIp(), $entidad, $ticket)){
                throw new NotFoundHttpException('El codigo de ticket no es valio o ha expirado');
            }
            $pagina = $request->query->get('pagina');
            $pagina = (null == $pagina || $pagina <= 0) ? 1 : $pagina;

            $limit = $request->query->get('limit');

            $parametros = $request->query->get('criterios');
            $criterios = array();
            if($parametros){
                foreach (explode(',', $parametros) as $parametro) {
                    $parametroArray = explode('~', $parametro);
                    if(count($parametroArray) > 1){
                        if(isset($criterios[$parametroArray[0]])){
                            array_push($criterios[$parametroArray[0]], $parametroArray[1]);
                        } else {
                            $criterios[$parametroArray[0]] = array($parametroArray[1]);
                        }
                    } else {
                        throw new BaseDatosException('el parametro no puede ir sin expecificaciones');
                    }
                }
            }

            $parametrosOrdenamiento = $request->query->get('ordenamiento');
            $ordenamiento = null;
            if($parametrosOrdenamiento){
                foreach (explode(',', $parametrosOrdenamiento) as $parametro) {
                    $parametroArray = explode(':', $parametro);
                    $ordenamiento[$parametroArray[0]] = (count($parametroArray) > 1)? $parametroArray[1] : 'ASC';
                }
            }
            $classEntidadController = 'AppBundle\\Controller\\'.$entidad.'Controller';
            $urlBaseExport = $classEntidadController::getUrlBaseUrl($request->getUri());
            $resultados = $this->container->get('app.entity.handler')
                ->all($entidad, $urlBaseExport, $limit, $pagina, $criterios, $ordenamiento,null, array(), $exportar);
            if($exportar == 'EXCEL'){
                return $classEntidadController::exportExcel($resultados['lista'], $this->get('phpexcel'), $request);
            }
            if($exportar == 'PDF'){
                return $classEntidadController::exportPDF($resultados['lista'], $request);
            }
        } catch (Exception $exception) {
            return $response = new Response(
                '',
                Codes::HTTP_NO_CONTENT,
                array('content-type' => 'application/json')
            );
        }
    }

    public function getExportarEntidadAction(Request $request)
    {
        try {
            $exportar = $request->query->get('exportarentidad');
            $ticket = $request->query->get('ticket');
            $entidad = $request->query->get('entidad');
            $idEntidad = $request->query->get('id');
            if(is_null($exportar)||is_null($ticket)||is_null($entidad)){
                throw new NotFoundHttpException('El codigo de ticket no es valio o ha expirado');
            }
            if(!Ticket::validarEntidad($request->getClientIp(), $entidad, $ticket)){
                throw new NotFoundHttpException('El codigo de ticket no es valio o ha expirado');
            }

            $classEntidadController = 'AppBundle\\Controller\\'.$entidad.'Controller';
            $urlBaseExport = $classEntidadController::getUrlBaseUrl($request->getUri());
            $entidadConsultada = $this->container->get('app.entity.handler')->get($idEntidad,$entidad);
            if($exportar == 'PDF'){
                return $classEntidadController::exportEntityPDF($entidadConsultada, $request);
            }
            if($exportar == 'EXCEL'){
                return $classEntidadController::exportEntityEXCEL($entidadConsultada, $this->get('phpexcel'), $request);
            }
        } catch (Exception $exception) {
            return $response = new Response(
                '',
                Codes::HTTP_NO_CONTENT,
                array('content-type' => 'application/json')
            );
        }
    }

    /**
     * Lista de registros de Archivos.
     *
     * @ApiDoc(
     *   section = "Archivos",
     *   description = "Lista de registros de Archivos.",
     *   statusCodes = {
     *     200 = "Codigo generado cuando la consulta fue correcta",
     *   }
     * )
     *
     * @Annotations\QueryParam(name="pagina", requirements="d+", nullable=true, description="Pagina desde la cual comienza la lista de Archivos")
     * @Annotations\QueryParam(name="limit", requirements="d+", nullable=true, description="Cuantos registros debe regresar por pagina")
     * @Annotations\QueryParam(name="criterios", nullable=true, description="Criterios de busqueda(campo~valor:IGUAL,campo2~valor:LIKE)")
     * @Annotations\QueryParam(name="ordenamiento", nullable=true, description="Criterios de ordenamiento(campo:ASC,campo2:DESC)")
     *
     * @param Request $request      the request object
     *
     * @return array
     */
    public function getArchivosAction(Request $request)
    {
        $pagina = $request->query->get('pagina');
        $pagina = (null == $pagina || $pagina <= 0) ? 1 : $pagina;

        $limit = $request->query->get('limit');

        $parametros = $request->query->get('criterios');
        $criterios = array();
        if($parametros){
            foreach (explode(',', $parametros) as $parametro) {
                $parametroArray = explode('~', $parametro);
                if(count($parametroArray) > 1){
                    if(isset($criterios[$parametroArray[0]])){
                        array_push($criterios[$parametroArray[0]], $parametroArray[1]);
                    } else {
                        $criterios[$parametroArray[0]] = array($parametroArray[1]);
                    }
                } else {
                    throw new BaseDatosException('el parametro no puede ir sin expecificaciones');
                }
            }
        }

        $parametrosOrdenamiento = $request->query->get('ordenamiento');
        $ordenamiento = null;
        if($parametrosOrdenamiento){
            foreach (explode(',', $parametrosOrdenamiento) as $parametro) {
                $parametroArray = explode(':', $parametro);
                $ordenamiento[$parametroArray[0]] = (count($parametroArray) > 1)? $parametroArray[1] : 'ASC';
            }
        }

        return $this->container->get('app.entityfile.handler')->all(self::NOMBRE_ENTIDAD, $limit, $pagina, $criterios, $ordenamiento);
    }

    /**
     *
     * Obtiene un registro de un registro Archivos con un identificador($id)
     *
     * @ApiDoc(
     *   section = "Archivos",
     *   description = "Obtiene un registro de un registro Archivos con un identificador($id)",
     *   output = "AppBundle\Entity\Archivos",
     *   statusCodes = {
     *     200 = "Codigo generado cuando la consulta fue correcta",
     *     404 = "Codigo generado cuando la consulta no encontrada registros"
     *   }
     * )
     *
     * @param int $id Identificador del Archivos
     *
     * @return Response
     *
     * @throws NotFoundHttpException cuando no existe el registro
     */
    public function getArchivoAction($id)
    {
       $convenio = $this->getOr404($id);

       return $convenio;
    }

    /**
     *
     * Descarga un archivo con un identificador($id) de la entidad Archivos.
     *
     * @ApiDoc(
     *   section = "Archivos",
     *   description = "Descarga un archivo con un identificador de entidad($id)",
     *   statusCodes = {
     *     200 = "Codigo generado cuando la consulta fue correcta",
     *     404 = "Codigo generado cuando la consulta no encontrada registros o archivo"
     *   }
     * )
     *
     * @Annotations\QueryParam(name="ticket", nullable=false, description="ticket para poder descargar el archivo")
     *
     * @param Request $request      the request object
     * @param int $id Identificador del Archivos
     *
     * @return Response
     *
     * @throws NotFoundHttpException cuando no existe el registro
     */
    public function getArchivoDescargarAction($id, Request $request)
    {
        /** @var Archivos $archivo */
        $archivo = $this->getOr404($id);
        $path = $this->container->get('app.entityfile.handler')->getPath($archivo);

        try {

            if(!is_file($path))
            {
                throw new NotFoundHttpException('El archivo no fue encontrado.');
            }
            $ticket = $request->query->get('ticket');
            if(!Ticket::validar( $request->getClientIp(), $archivo->getMd5(), $id, $ticket)){
                throw new NotFoundHttpException('El codigo de ticket no es valio o ha expirado');
            };

            $response = new BinaryFileResponse($path);
            $response->trustXSendfileTypeHeader();
            $response->headers->set('Content-Type', $archivo->getMimeType());
            $response->setContentDisposition(
                ResponseHeaderBag::DISPOSITION_ATTACHMENT,
                $this->nombreSinExtension($archivo->getNombre()).'.'.$archivo->getExtencion()
            );
            return $response;

        } catch (Exception $exception) {
            return $response = new Response(
                '',
                Codes::HTTP_NO_CONTENT,
                array('content-type' => 'application/json')
            );
        }
    }

    public function nombreSinExtension($archivo){
        $trozos = explode("." , $archivo);
        //$cuantos = count($trozos);
        $nombre = $trozos[0];
        return (string) $nombre;
    }
	
	/**
     *
     * Visualizar un archivo con un identificador($id) de la entidad Archivos.
     *
     * @ApiDoc(
     *   section = "Archivos",
     *   description = "Visualizar un archivo con un identificador de entidad($id)",
     *   statusCodes = {
     *     200 = "Codigo generado cuando la consulta fue correcta",
     *     404 = "Codigo generado cuando la consulta no encontrada registros o archivo"
     *   }
     * )
     *
     * @Annotations\QueryParam(name="ticket", requirements="d+", nullable=false, description="ticket para poder descargar el archivo")
     *
     * @param Request $request      the request object
     * @param int $id Identificador del Archivos
     *
     * @return Response
     *
     * @throws NotFoundHttpException cuando no existe el registro
     */
    public function getArchivoVisualizacionAction($id, Request $request)
    {
        /** @var Archivos $archivo */
        $archivo = $this->getOr404($id);
        $path = $this->container->get('app.entityfile.handler')->getPath($archivo);

        try {

            if(!is_file($path))
            {
                throw new NotFoundHttpException('El archivo no fue encontrado.');
            }
            $ticket = $request->query->get('ticket');
            if(!Ticket::validar( $request->getClientIp(), $archivo->getMd5(), $id, $ticket)){
                throw new NotFoundHttpException('El codigo de ticket no es valio o ha expirado');
            };

            $response = new BinaryFileResponse($path);
            $response->trustXSendfileTypeHeader();

            $response->headers->set('Content-Type', $archivo->getMimeType());
            return $response;

        } catch (Exception $exception) {
            return $response = new Response(
                '',
                Codes::HTTP_NO_CONTENT,
                array('content-type' => 'application/json')
            );
        }
    }

    /**
     * Permite  obtener la imagen de perfil del usuario. Solo funcional por front.
     * @ApiDoc(
     *   section = "Archivos",
     *   description = "Permite  obtener la imagen de perfil del usuario. Solo funcional por front",
     *   statusCodes = {
     *     200 = "Codigo generado cuando la consulta fue correcta",
     *     404 = "Codigo generado cuando la consulta no encontrada registros o archivo"
     *   }
     * )
     *
     * @return Response
     *
     * @throws NotFoundHttpException cuando no existe el registro
     */
    public function getImagenPerfilAction($id, Request $request){
        $archivo = $this->getOr404($id);
        $path = $this->container->get('app.entityfile.handler')->getPath($archivo);

        try {
            if(!is_file($path))
                throw new NotFoundHttpException('El archivo no fue encontrado.');

            if(!$archivo->isPerfil())
                throw new UnauthorizedHttpException($id,'No tienes acceso al contenido');

            $response = new BinaryFileResponse($path);
            $response->trustXSendfileTypeHeader();

            $response->headers->set('Content-Type', $archivo->getMimeType());
            return $response;
        } catch (Exception $exception) {
            return $response = new Response(
                '',
                Codes::HTTP_NO_CONTENT,
                array('content-type' => 'application/json')
            );
        }
    }


    /**
     * Actualiza una registro de Archivos existente o crea un nuevo registro de Archivos.
     *
     * @ApiDoc(
     *   section = "Archivos",
     *   description = "Actualiza una registro de Archivos existente o Crea un nuevo registro de Archivos.",
     *   parameters={
     *      {"name"="nombre", "dataType"="string", "required"=true, "description"="nombre del archivo"},
     *      {"name"="md5", "dataType"="string", "required"=true, "description"="archivo completo en string"},
     *      {"name"="extencion", "dataType"="string", "required"=false, "description"="extencion archivo"},
     *      {"name"="mimeType", "dataType"="string", "required"=false, "description"="mimeType archivo"},
     *      {"name"="path", "dataType"="string", "required"=false, "description"="path archivo"},
     *   },
     *   statusCodes = {
     *     201 = "Codigo generado cuando la consulta crea un nuevo Registro",
     *     204 = "Codigo generado cuando la consulta actualiza un Registro",
     *     500 = "Codigo generado cuando la consulta responde con errores."
     *   }
     * )
     *
     *
     * @param Request $request the request object
     * @param int     $id      the Archivos id
     *
     * @return Response
     *
     * @throws NotFoundHttpException when  not exist
     */
//    public function putArchivoAction(Request $request, $id)
//    {
//        try {
//            if (!($convenio = $this->container->get('app.entityfile.handler')->get($id, self::NOMBRE_ENTIDAD))) {
//                $statusCode = Codes::HTTP_CREATED;
//                $convenio = $this->container->get('app.entityfile.handler')->post(
//                    $request->query->all(),
//                    self::NOMBRE_ENTIDAD
//                );
//            } else {
//                $statusCode = Codes::HTTP_OK;
//                $convenio = $this->container->get('app.entityfile.handler')->put(
//                    $convenio,
//                    $request->query->all(),
//                    self::NOMBRE_ENTIDAD
//                );
//            }
//            $routeOptions = array(
//                'id' => $convenio->getId(),
//                '_format' => $request->attributes->get('_format')
//            );
//            return $response = new Response(
//                json_encode($routeOptions),
//                $statusCode,
//                array('content-type' => 'application/json')
//            );
//        } catch (InvalidFormException $exception) {
//            return $exception->getForm();
//        } catch (BaseDatosException $exception) {
//            return $exception->getErrors();
//        }
//    }

    /**
     * Crea un nuevo registro Archivos.
     *
     * @ApiDoc(
     *   section = "Archivos",
     *   description = "Sube un archivo multipart/form-data y crea un nuevo registro Archivos.",
     *   parameters={
     *      {"name"="file", "dataType"="file", "required"=true, "description"="archivo a subir"},
     *   },
     *   statusCodes = {
     *     201 = "Codigo generado cuando la consulta crea un nuevo Registro",
     *     400 = "Codigo generado cuando la consulta responde con errores."
     *   }
     * )
     * @param Request               $request      the request object
     *
     * @return Response
     */
    public function postArchivoAction(Request $request)
    {

        try {
            $parameters = $this->recuperarArchivo($request);
            $newArchivos = $this->container->get('app.entityfile.handler')->post(
                $parameters,
                self::NOMBRE_ENTIDAD
            );
            $routeOptions = array(
                'id' => $newArchivos->getId(),
                '_format' => $request->attributes->get('_format'),
                'status'        => true,
                'originalName'  => $newArchivos->getNombre(),
                'generatedName' => $newArchivos->getMd5()
            );
            return $response = new Response(
                json_encode($routeOptions),
                Codes::HTTP_CREATED,
                array('content-type' => 'application/json')
            );
        } catch (InvalidFormException $exception) {
            return $exception->getForm();
        } catch (BaseDatosException $exception) {
            return $exception->getErrors();
        }
    }

    /**
     * Sube y reemplaza el archivo de una entidad con identificador ($id).
     *
     * @ApiDoc(
     *   section = "Archivos",
     *   description = "Sube y reemplaza un archivo de un registro de Archivos existente o crea un nuevo registro de Archivos.",
     *   parameters={
     *      {"name"="file", "dataType"="file", "required"=true, "description"="archivo a subir"},
     *   },
     *   statusCodes = {
     *     201 = "Codigo generado cuando la consulta crea un nuevo Registro",
     *     204 = "Codigo generado cuando la consulta actualiza un Registro",
     *     500 = "Codigo generado cuando la consulta responde con errores."
     *   }
     * )
     *
     * @param Request     $request     the Archivos id
     * @param int     $id      the Archivos id
     *
     * @return Response
     *
     * @throws NotFoundHttpException when  not exist
     */
    public function postArchivoReemplazarAction(Request $request , $id)
    {
        try {
            $parameters = $this->recuperarArchivo($request);
            if (!($convenio = $this->container->get('app.entityfile.handler')->get($id, self::NOMBRE_ENTIDAD))) {
                $statusCode = Codes::HTTP_CREATED;
                $convenio = $this->container->get('app.entityfile.handler')->post(
                    $parameters,
                    self::NOMBRE_ENTIDAD
                );
            } else {
                $statusCode = Codes::HTTP_NO_CONTENT;
                $convenio = $this->container->get('app.entityfile.handler')->putSubir(
                    $convenio,
                    $parameters,
                    self::NOMBRE_ENTIDAD
                );
            }
            $routeOptions = array(
                'id' => $convenio->getId(),
                '_format' => $request->attributes->get('_format')
            );
            return $response = new Response(
                json_encode($routeOptions),
                $statusCode,
                array('content-type' => 'application/json')
            );
        } catch (InvalidFormException $exception) {
            return $exception->getForm();
        } catch (BaseDatosException $exception) {
            return $exception->getErrors();
        }
    }

    /**
     * Crea un nuevo registro Archivos.
     *
     * @ApiDoc(
     *   section = "Archivos",
     *   description = "Sube un archivo multipart/form-data y crea un nuevo registro Archivos.",
     *   parameters={
     *      {"name"="idArchivo", "dataType"="integer", "required"=true, "description"="identificador del archivo"},
     *   },
     *   statusCodes = {
     *     201 = "Codigo generado cuando la consulta crea un nuevo Registro",
     *     400 = "Codigo generado cuando la consulta responde con errores."
     *   }
     * )
     * @param Request               $request      the request object
     *
     * @return Response
     */
    public function postTokenAction(Request $request)
    {

        try {
            $idArchivo = $request->request->get('idArchivo');
            $archivo = $this->getOr404($idArchivo);
            $ticket = Ticket::generar( $request->getClientIp(), $archivo->getMd5(), $idArchivo);
            $routeOptions = array(
                'ticket' => $ticket,
                '_format' => $request->attributes->get('_format')
            );
            return $response = new Response(
                json_encode($routeOptions),
                Codes::HTTP_CREATED,
                array('content-type' => 'application/json')
            );
        } catch (InvalidFormException $exception) {
            return $exception->getForm();
        } catch (BaseDatosException $exception) {
            return $exception->getErrors();
        }
    }
    /**
     * Actualiza un registro de Archivos existente.
     *
     * @ApiDoc(
     *   section = "Archivos",
     *   description = "Actualiza un registro de Archivos existente.",
     *   parameters={
     *      {"name"="nombre", "dataType"="string", "required"=true, "description"="nombre archivo"},
     *      {"name"="md5", "dataType"="string", "required"=true, "description"="archivo completo en string"},
     *      {"name"="extencion", "dataType"="string", "required"=false, "description"="extension archivo"},
     *      {"name"="mimeType", "dataType"="string", "required"=false, "description"="mimeType archivo"},
     *      {"name"="path", "dataType"="string", "required"=false, "description"="path archivo"},
     *   },
     *   statusCodes = {
     *     204 = "Codigo generado cuando la consulta actualiza un Registro",
     *     400 = "Codigo generado cuando la consulta responde con errores."
     *   }
     * )
     *
     *
     * @param Request $request the request object
     * @param int     $id      the Archivos id
     *
     * @return Response
     *
     * @throws NotFoundHttpException when Archivos not exist
     */
//    public function patchArchivoAction(Request $request, $id)
//    {
//
//        try {
//            $convenio = $this->container->get('app.entityfile.handler')->patch(
//                $this->getOr404($id),
//                $request->query->all(),
//                self::NOMBRE_ENTIDAD
//            );
//            $routeOptions = array(
//                'id' => $convenio->getId(),
//                '_format' => $request->get('_format')
//            );
//            return $response = new Response(
//                json_encode($routeOptions),
//                Codes::HTTP_OK,
//                array('content-type' => 'application/json')
//            );
//        } catch (InvalidFormException $exception) {
//            return $exception->getForm();
//        } catch (BaseDatosException $exception) {
//            return $exception->getErrors();
//        }
//    }

    /**
     * Elimina un registro de Archivos existente.
     *
     * @ApiDoc(
     *   section = "Archivos",
     *   description = "Elimina un registro de Archivos existente. Si su archivo ya no es usado por otro registro Archivos tambien lo elimina.",
     *   statusCodes = {
     *     204 = "Codigo generado cuando la consulta elimina un Registro",
     *     404 = "Codigo generado cuando no se ha encontrado el recurso"
     *   }
     * )
     *
     *
     * @param int     $id      the Archivos id
     *
     * @return Response
     *
     * @throws NotFoundHttpException when Archivos not exist
     */
    public function deleteArchivoAction($id)
{
    try {
            if($this->container->get('app.entityfile.handler')->delete($this->getOr404($id),self::NOMBRE_ENTIDAD))
            {
                return $response = new Response(
                    '',
                    Codes::HTTP_NO_CONTENT,
                    array('content-type' => 'application/json')
                );
            }

        } catch (InvalidFormException $exception) {
             return $exception->getForm();
        } catch (BaseDatosException $exception) {
           return $exception->getErrors();
        }

        return $response = new Response(
              '',
            Codes::HTTP_I_AM_A_TEAPOT,
            array('content-type' => 'application/json')
             );
    }

    /**
     * Busca un registro de Archivos o lanza una excepción 404.
     *
     * @param mixed $id
     *
     * @return Archivos
     *
     * @throws NotFoundHttpException
     */
    protected function getOr404($id)
   {

       if (!($convenio = $this->container->get('app.entityfile.handler')->get($id, self::NOMBRE_ENTIDAD))) {
        throw new NotFoundHttpException(sprintf('El recurso \'%s\' no fue encontrado.',$id));
    }

       return $convenio;
   }

    protected function recuperarArchivo(Request $request)
    {

        $parameters = [];
            if(count($files = $request->files->all()) > 0)
            {
                $file =  end($files);
                $parameters['file'] = $file;
            }

        return $parameters;

    }

         //Vuelve transparente una firma png quitando el fondo blanco y la guarda en pathFirmaDestino
    //Requiere habilitar libreria grafica gd2 en php ini
    public static function transparentarImagenFirma($pathFirmaOrigen, $pathFirmaDestino){

        try{
            //Checa que el archivo no este corrompido o no se pueda cargar
         $image =  imagecreatefromstring(file_get_contents($pathFirmaOrigen));
         imagedestroy($image);
        }
        catch(Exception $e){
            return $this->retornarErrorCode(Codes::HTTP_NOT_FOUND, "La imagen no se puede cargar o el archivo esta corrompido");
        }

        $image = imagecreatefrompng($pathFirmaOrigen); 

        //Elimina el fondo blanco exterior de la firma
        imagealphablending($image, true);
        $whiteColor = imagecolorclosest($image, 255,255,255);
        imagecolortransparent($image, $whiteColor);
        $alpha = imagecolorallocatealpha($image, 255, 255, 255, 127);
        imagefill($image, 0, 0, $alpha);
        $transparentcolour = imagecolorallocate($image, 255,255,255);
        imagecolortransparent($image, $whiteColor);

        $imageSize = getimagesize($pathFirmaOrigen);
        $imageWidth = $imageSize[0];
        $imageHeight = $imageSize[1];

        //Elimina el color blanco de los espacios interiores de la firma
        for ($x=0; $x < $imageWidth; $x++) { 
            for ($y=0; $y < $imageHeight; $y++) { 
               if(imagecolorat($image, $x, $y) == $whiteColor){
                    imagefill($image, $x, $y, $alpha);
               }
            }
        }
        imagesavealpha($image, true);
        imagepng($image, $pathFirmaDestino);
        imagedestroy($image);
    }

    /**
     * Crea y retorna un objeto response con un mensaje de error
     *
     * @param int $code
     *
     * @param string $message
     *
     * @return Response
     *
     * @throws NotFoundHttpException
     */
    public static function retornarErrorCode($code, $message)
    {
        if(!$code){
            $code = Codes::HTTP_NOT_FOUND;
        }

        return $response = new Response(
                json_encode(["code" => $code, "message" => $message]),
                $code,
                array('content-type' => 'application/json')
                );
    }

     public static function getCalificacionConLetra($calificacion) {
        $calif = '';
       
            switch ($calificacion) {
                case 0:
                    $calif = 'Cero';
                    break;
                case 100:
                    $calif = 'Cien';
                    break;
                default:
                    $calif = self::decenas($calificacion);
                    break;
            }
       
        return $calif;
    }
    
    private static function unidades($num, $decenas) {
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
    private static function decenas($num) {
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
                    default: return 'Dieci' . self::unidades($unidad, true);
                }
                break;
            case 2:
                switch ($unidad) {
                    case 0: return 'Veinte';
                    default: return 'Veinti' . self::unidades($unidad, true);
                }
                break;
            case 3: return self::decenasY('Treinta', $unidad);
            case 4: return self::decenasY('Cuarenta', $unidad);
            case 5: return self::decenasY('Cincuenta', $unidad);
            case 6: return self::decenasY('Sesenta', $unidad);
            case 7: return self::decenasY('Setenta', $unidad);
            case 8: return self::decenasY('Ochenta', $unidad);
            case 9: return self::decenasY('Noventa', $unidad);
            case 0: return self::unidades($unidad, false);
        }
        //return '';
    }

    private static function decenasY($decenas, $num) {
        if ($num > 0)
            return $decenas . ' y ' . self::unidades($num, true);
        return $decenas;
    }
}
