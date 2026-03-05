<?php
/**
 * Created by Joe Third.
 * User: joe
 * Date: 28/03/2016
 * Time: 09:05 AM
 */

namespace AppBundle\Controller;

use AppBundle\Entity\EstudiantesMovilidadExterna;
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
use AppBundle\Util\PDF\pdfHeaderFooter;
use AppBundle\Util\Ticket;
use JMS\Serializer\SerializationContext;
use JMS\Serializer\SerializerBuilder;

class EstudiantesMovilidadExternaController extends FOSRestController
{
    const NOMBRE_ENTIDAD = 'EstudiantesMovilidadExterna';
    const ENTIDAD_DIRECCIONES_MOVILIDAD_EXTERNA = 'DireccionesMovilidadExterna';
    const ENTIDAD_PUESTOS = 'Puestos';
    const ENTIDAD_CAT_TIPO_DOCUMENTOS = 'CatTipoDocumentos';
    const ENTIDAD_DOCUMENTOS_MOVILIDAD_EXTERNA = 'DocumentosMovilidadExterna';
    const DIR_ARCHIVOS_TEMP = '\..\tmp\\';
    /**
     * Lista todas las listas EstudianteMovilidadExternaController.
     *
     * @ApiDoc(
     *   section = "EstudianteMovilidadExterna",
     *   description = "Lista todas las listas EstudianteMovilidadExterna.",
     *   statusCodes = {
     *     200 = "Codigo generado cuando la consulta fue correcta",
     *   }
     * )
     *
     * @Annotations\QueryParam(name="pagina", requirements="d+", nullable=true, description="Pagina desde la cual comienza la lista de EstudianteMovilidadExterna")
     * @Annotations\QueryParam(name="limit", requirements="d+", nullable=true, description="Cuantos registros debe regresar por pagina")
     * @Annotations\QueryParam(name="criterios", nullable=true, description="Criterios de busqueda(campo~valor:IGUAL,campo2~valor:LIKE)")
     * @Annotations\QueryParam(name="ordenamiento", nullable=true, description="Criterios de ordenamiento(campo:ASC,campo2:DESC)")
     *
     * @param Request $request      the request object
     *
     * @return array
     */
    public function getEstudiantesMovilidadExternaAction(Request $request)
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
        $urlBaseExport = $this->getUrlBaseUrl($request->getUri());

        $resultados = $this->container->get('app.entity.handler')
            ->all(self::NOMBRE_ENTIDAD,$urlBaseExport, $limit, $pagina, $criterios, $ordenamiento, $request->getClientIp());
        //return $resultados;
        $serializer = SerializerBuilder::create()->build();
        $jsonContent = $serializer->serialize($resultados, 'json', SerializationContext::create()->enableMaxDepthChecks());

        return json_decode($jsonContent, true);
    }

    /**
     *
     * Obtiene un registro de un EstudianteMovilidadExterna,
     *
     * @ApiDoc(
     *   section = "EstudianteMovilidadExterna",
     *   description = "Obtiene un registro de un registro EstudianteMovilidadExterna con un identificador($id)",
     *   output = "AppBundle\Entity\EstudianteMovilidadExterna",
     *   statusCodes = {
     *     200 = "Codigo generado cuando la consulta fue correcta",
     *     404 = "Codigo generado cuando la consulta no encontrada registros"
     *   }
     * )
     *
     *
     * @param int $id Identificador del EstudianteMovilidadExterna
     *
     * @return Response
     *
     * @throws NotFoundHttpException cuando no existe el registro
     */
    public function getEstudianteMovilidadExternaAction($id)
    {
        $estudianteMovilidadExterna = $this->getOr404($id);
        $serializer = SerializerBuilder::create()->build();
        $jsonContent = $serializer->serialize($estudianteMovilidadExterna, 'json', SerializationContext::create()->enableMaxDepthChecks());
        return json_decode($jsonContent, true);
    }

    /**
     * Crea una lista EstudianteMovilidadExterna con el nombre ingresado
     *
     * @ApiDoc(
     *   section = "EstudianteMovilidadExterna",
     *   description = "Crea una lista EstudianteMovilidadExterna con el nombre ingresado.",
     *   parameters={
     *      {"name"="numPeriodoActual", "dataType"="integer", "required"=false, "description"="numero de periodo actual Estudiante"},
     *      {"name"="idInvestigadorAnfitrion", "dataType"="integer", "required"=true, "description"="ID de Investigador Anfitrion"},
     *      {"name"="idEstatus", "dataType"="integer", "required"=true, "description"="ID de Estatus"},
     *      {"name"="idDatosPersonales", "dataType"="integer", "required"=true, "description"="ID de Datos Personales"},
     *      {"name"="idUsuario", "dataType"="integer", "required"=true, "description"="ID de Usuario"},
     *      {"name"="idDatosAcademicos", "dataType"="integer", "required"=true, "description"="ID de Datos Academicos"},
     *      {"name"="idMatricula", "dataType"="integer", "required"=true, "description"="idMatricula de Datos Academicos"},
     *      {"name"="idPromocion", "dataType"="integer", "required"=true, "description"="ID Promocion de Datos Academicos"},
     *      {"name"="idContactoEmergencia", "dataType"="integer", "required"=true, "description"="idContactoEmergencia"},
     *      {"name"="idProgramaDocente", "dataType"="integer", "required"=true, "description"="idProgramaDocente"},
     *      {"name"="idPeriodoActual", "dataType"="integer", "required"=true, "description"="idPeriodoActual Estudiante"},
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
    public function postEstudianteMovilidadExternaAction(Request $request)
    {
        try {
            $newEstudianteMovilidadExterna = $this->container->get('app.entity.handler')->post(
                $request->request->all(),
                self::NOMBRE_ENTIDAD
            );
            $routeOptions = array(
                    'id' => $newEstudianteMovilidadExterna->getId(),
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
     * Actualiza una lista EstudianteMovilidadExterna existente o Crea una lista EstudianteMovilidadExterna con la informacion proporcionada.
     *
     * @ApiDoc(
     *   section = "EstudianteMovilidadExterna",
     *   description = "Actualiza una lista EstudianteMovilidadExterna existente o Crea una lista EstudianteMovilidadExterna con la informacion proporcionada.",
     *   parameters={
     *      {"name"="numPeriodoActual", "dataType"="integer", "required"=false, "description"="numero de periodo actual Estudiante"},
     *      {"name"="idInvestigadorAnfitrion", "dataType"="integer", "required"=true, "description"="ID de Investigador Anfitrion"},
     *      {"name"="idEstatus", "dataType"="integer", "required"=true, "description"="ID de Estatus"},
     *      {"name"="idDatosPersonales", "dataType"="integer", "required"=true, "description"="ID de Datos Personales"},
     *      {"name"="idUsuario", "dataType"="integer", "required"=true, "description"="ID de Usuario"},
     *      {"name"="idDatosAcademicos", "dataType"="integer", "required"=true, "description"="ID de Datos Academicos"},
     *      {"name"="idMatricula", "dataType"="integer", "required"=true, "description"="idMatricula de Datos Academicos"},
     *      {"name"="idPromocion", "dataType"="integer", "required"=true, "description"="ID Promocion de Datos Academicos"},
     *      {"name"="idContactoEmergencia", "dataType"="integer", "required"=true, "description"="idContactoEmergencia"},
     *      {"name"="idProgramaDocente", "dataType"="integer", "required"=true, "description"="idProgramaDocente"},
     *      {"name"="idPeriodoActual", "dataType"="integer", "required"=true, "description"="idPeriodoActual Estudiante"},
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
     * @param int     $id      the EstudianteMovilidadExterna id
     *
     * @return Response
     *
     * @throws NotFoundHttpException when  not exist
     */
    public function putEstudianteMovilidadExternaAction(Request $request, $id)
    {
        try {
            if (!($estudianteMovilidadExterna = $this->container->get('app.entity.handler')->get($id, self::NOMBRE_ENTIDAD))) {
                $statusCode = Codes::HTTP_CREATED;
                $estudianteMovilidadExterna = $this->container->get('app.entity.handler')->post(
                    $request->request->all(),
                    self::NOMBRE_ENTIDAD
                );
            } else {
                $statusCode = Codes::HTTP_NO_CONTENT;
                $estudianteMovilidadExterna = $this->container->get('app.entity.handler')->put(
                    $estudianteMovilidadExterna,
                    $request->request->all(),
                    self::NOMBRE_ENTIDAD
                );
            }
            $routeOptions = array(
                'id' => $estudianteMovilidadExterna->getId(),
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
     * Actualiza una lista EstudianteMovilidadExterna existente con la informacion proporcionada.
     *
     * @ApiDoc(
     *   section = "EstudianteMovilidadExterna",
     *   description = "Actualiza una lista EstudianteMovilidadExterna existente con la informacion proporcionada.",
     *   parameters={
     *      {"name"="numPeriodoActual", "dataType"="integer", "required"=false, "description"="numero de periodo actual Estudiante"},
     *      {"name"="idInvestigadorAnfitrion", "dataType"="integer", "required"=true, "description"="ID de Investigador Anfitrion"},
     *      {"name"="idEstatus", "dataType"="integer", "required"=true, "description"="ID de Estatus"},
     *      {"name"="idDatosPersonales", "dataType"="integer", "required"=true, "description"="ID de Datos Personales"},
     *      {"name"="idUsuario", "dataType"="integer", "required"=true, "description"="ID de Usuario"},
     *      {"name"="idDatosAcademicos", "dataType"="integer", "required"=true, "description"="ID de Datos Academicos"},
     *      {"name"="idMatricula", "dataType"="integer", "required"=true, "description"="idMatricula de Datos Academicos"},
     *      {"name"="idPromocion", "dataType"="integer", "required"=true, "description"="ID Promocion de Datos Academicos"},
     *      {"name"="idContactoEmergencia", "dataType"="integer", "required"=true, "description"="idContactoEmergencia"},
     *      {"name"="idProgramaDocente", "dataType"="integer", "required"=true, "description"="idProgramaDocente"},
     *      {"name"="idPeriodoActual", "dataType"="integer", "required"=true, "description"="idPeriodoActual Estudiante"},
     *   },
     *   statusCodes = {
     *     204 = "Codigo generado cuando la consulta actualiza un Registro",
     *     400 = "Codigo generado cuando la consulta responde con errores."
     *   }
     * )
     *
     *
     * @param Request $request the request object
     * @param int     $id      the EstudianteMovilidadExterna id
     *
     * @return Response
     *
     * @throws NotFoundHttpException when EstudianteMovilidadExterna not exist
     */
    public function patchEstudianteMovilidadExternaAction(Request $request, $id)
    {
        try {
            $estudianteMovilidadExterna = $this->container->get('app.entity.handler')->patch(
                $this->getOr404($id),
                $request->request->all(),
                self::NOMBRE_ENTIDAD
            );
            $routeOptions = array(
                'id' => $estudianteMovilidadExterna->getId(),
                '_format' => $request->get('_format')
            );
            return $response = new Response(
                json_encode($routeOptions),
                Codes::HTTP_NO_CONTENT,
                array('content-type' => 'application/json')
            );
        } catch (InvalidFormException $exception) {
            return $exception->getForm();
        } catch (BaseDatosException $exception) {
            return $exception->getErrors();
        }
    }
    /**
     * Elimina una lista EstudianteMovilidadExterna existente.
     *
     * @ApiDoc(
     *   section = "EstudianteMovilidadExterna",
     *   description = "Elimina una lista EstudianteMovilidadExterna existente",
     *   statusCodes = {
     *     204 = "Codigo generado cuando la consulta actualiza un Registro",
     *     400 = "Codigo generado cuando la consulta responde con errores."
     *   }
     * )
     *
     *
     * @param int     $id      the EstudianteMovilidadExterna id
     *
     * @return Response
     *
     * @throws NotFoundHttpException when EstudianteMovilidadExterna not exist
     */
    public function deleteEstudianteMovilidadExternaAction($id)
{
        try {
            if($this->container->get('app.entity.handler')->delete(
                $this->getOr404($id)
            )){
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
     * Genera un PDF de una credencial
     *
     * @ApiDoc(
     *   section = "EstudianteMovilidadExterna",
     *   description = "Genera un PDF de credencial de estudiante con el id de estudiantesMovilidadExterna",
     *   parameters={
     *      {"name"="fechaInicio", "dataType"="datetime", "required"=true, "description"="fecha inicio validez credencial"},
     *      {"name"="fechaFin", "dataType"="datetime", "required"=true, "description"="fecha fin validez credencial"},
     *      {"name"="ticket", "dataType"="string", "required"=true, "description"="ticket para credencial"}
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
     * @param Request $request
     *
     * @throws NotFoundHttpException when todo not exist
     */
    public function getEstudianteMovilidadExternaCredencialPdfAction($id, Request $request)
    {
        $parametros = $request->query->all();
        $ticket = null;
        if(!array_key_exists("ticket", $parametros)){
            return $response = $this->retornarErrorCode(Codes::HTTP_NOT_FOUND,  
                "No se ha enviado el ticket");
        }else{ $ticket = $parametros['ticket'];}

        $estudiante = $this->getEntidadOr404($id, self::NOMBRE_ENTIDAD);
                if($estudiante instanceof Response){
            return $estudiante;
        }
        $usuario = $estudiante->getIdUsuario();
        if(!$usuario){
            return $this->retornarErrorCode(Codes::HTTP_NOT_FOUND, 'El estudiante no tiene id de usuario');
        }

        try{
            $username = $this->replaceUsername($usuario->getUsername());

             if(!Ticket::validar($request->getClientIp(), 'credencialmovilidadexternapdf', $username, $ticket)){

                  return $response = $this->retornarErrorCode(Codes::HTTP_NOT_FOUND,  
                    "El ticket no es valido");
             }
        }catch(\Exception $e){
            return $response = $this->retornarErrorCode(Codes::HTTP_NOT_FOUND, 
                "El ticket no es valido");
        }

        $parametros = $request->query->all();

        $fechaInicio = $this->parseFecha($parametros, 'fechaInicio');
        if($fechaInicio instanceof Response){
            return $fechaInicio;
        }
        $fechaFin = $this->parseFecha($parametros, 'fechaFin');
        if($fechaFin instanceof Response){
            return $fechaFin;
        }
        
        $pathTempArchivosFirmas = $this->get('kernel')->getRootDir().self::DIR_ARCHIVOS_TEMP;

        $estudiante = $this->getEntidadOr404($id, self::NOMBRE_ENTIDAD);
        if($estudiante instanceof Response){
            return $this->retornarErrorCode(Codes::HTTP_NOT_FOUND, 
                'No existe el estudiante con id '.$id);
        }
        
        //Puesto con catPuesto de id 1 es de Direccion Docencia
        $em = $this->getDoctrine()->getEntityManager();
        $puestoUsuarioAutoriza = $em->getRepository('AppBundle\\Entity\\Puestos')->findOneBy(['idPuesto' => 1]);
      
        $usuarioAutoriza ;
        if($puestoUsuarioAutoriza and $puestoUsuarioAutoriza->getIdUsuario()){
             $usuarioAutoriza = $puestoUsuarioAutoriza->getIdUsuario();
        }else{
            return $this->retornarErrorCode(Codes::HTTP_NOT_FOUND, 
                'No existe un Puesto que tenga un CatPuesto de Direccion de Docencia o el Puesto no tiene un usuario registrado');
        }
        $usuario = $estudiante->getIdUsuario();
        if(!$usuario){
            return $this->retornarErrorCode(Codes::HTTP_NOT_FOUND, 'El estudiante no tiene id de usuario');
        }
 
        $datosPersonales = $estudiante->getIdDatosPersonales();
        if(!$datosPersonales){
            return $this->retornarErrorCode(Codes::HTTP_NOT_FOUND, 'El estudiante no tiene datos personales');
        }

        $promocion = $estudiante->getIdPromocion();
        if(!$promocion){
            return $this->retornarErrorCode(Codes::HTTP_NOT_FOUND, 'El estudiante no tiene promocion');
        }

        $periodoInicioAnio = $promocion->getIdPeriodoEscolarInicio();
        if(!$periodoInicioAnio){
            return $this->retornarErrorCode(Codes::HTTP_NOT_FOUND, 'El estudiante no tiene periodo de inicio');
        }
        else{
            $periodoInicioAnio = $periodoInicioAnio->getAnio();
        }

        $periodoFinAnio = $promocion->getIdPeriodoEscolarFin();
        if(!$periodoFinAnio){
            return $this->retornarErrorCode(Codes::HTTP_NOT_FOUND, 'El estudiante no tiene periodo de fin de estudios');
        }
        else{
            $periodoFinAnio = $periodoFinAnio->getAnio();
        }
 
        $programa = $promocion->getIdProgramaDocente();
        if(!$programa){
            return $this->retornarErrorCode(Codes::HTTP_NOT_FOUND, 'El estudiante no tiene programa de estudios');
        }
 
        $matricula = $estudiante->getIdMatricula();
        if(!$matricula){
            return $this->retornarErrorCode(Codes::HTTP_NOT_FOUND, 'El estudiante no tiene matricula');
        }

        $sexo = $datosPersonales->getIdSexo();
        if(!$sexo){
            return $this->retornarErrorCode(Codes::HTTP_NOT_FOUND, 'No se ha definido el registro sexo de los datos personales');
        }

        $matriculaAbreviaturaPrograma = $programa->getAbreviatura() ?: "";
        $matriculaAnio = $matricula->getAnio() ?: "";
        $matriculaConsecutivo = $matricula->getConsecutivo() ?: "";

        $matriculaExtranjero = $matricula->getExtranjero() ?: "";      
        if($matriculaExtranjero){
            $matriculaExtranjero = "E"; //Si el estudiante es extranjero se agrega una E.
        }
        else{
            $matriculaExtranjero = "";
        }
        $matriculaStr = $matriculaAbreviaturaPrograma.$matriculaExtranjero.$matriculaAnio.$matriculaConsecutivo;
        //Id de datos de colsan es 3
        $datosInformacionColsan = $this->getEntidadOr404(3, 'DatosInformacionColsan');
        if($datosInformacionColsan instanceof Response){
            return $this->retornarErrorCode(Codes::HTTP_NOT_FOUND, 'No existe el registro con id 3 de datos informacion colsan');
        }
        $vialidadPrincipal = $datosInformacionColsan->getVialidadPrincipal() ?: '';
        $numeroExt = $datosInformacionColsan->getNumeroExterior() ?:'';
        $localidad = $datosInformacionColsan->getLocalidad() ?: '';
        $municipio = 'San Luis Potosí';
        $entidadFederativa = 'SLP México.';
        $codigoPostal = $datosInformacionColsan->getCodigoPostal();//'78299'
        $lada = '444';
        $fax = $datosInformacionColsan->getFax() ? 'Fax ('.$lada.')'.$datosInformacionColsan->getFax()  : "";
        $telefono = $datosInformacionColsan->getTelefono() ? "Tel. (".$lada.')'.$datosInformacionColsan->getTelefono()  : ""; 
        
        $direccionColsan = $vialidadPrincipal.' '.$numeroExt.' '.$localidad.' '.$codigoPostal;
        $direccionColsan = $direccionColsan.' '.$municipio.', '.$entidadFederativa.' '.$telefono.' '.$fax; 

        /** @var Archivos $archivo */
        $archivoFirma;
        $archivoFirmaAutorizada ;
        $archivoFotografia;
        $imagenFrente;
        $imagenReverso ;

            if($usuario->getIdFirma()){
                $archivoFirma = $usuario->getIdFirma();
            }
            else{
                return $this->retornarErrorCode(Codes::HTTP_NOT_FOUND, 'No se ha definido el recurso de firma estudiante');
            }
    
            if($usuarioAutoriza->getIdFirma()){
                $archivoFirmaAutorizada = $usuarioAutoriza->getIdFirma();
            }
            else{
                return $this->retornarErrorCode(Codes::HTTP_NOT_FOUND, 
                    'No se ha definido el recurso firma del usuario con puesto de direccion de docencia');
            }
            if($usuario->getIdFoto()){
                $archivoFotografia = $usuario->getIdFoto(); 
            }
            else{
                return $this->retornarErrorCode(Codes::HTTP_NOT_FOUND, 'No se ha definido el recurso fotografia');
            }

            if($datosInformacionColsan->getIdArchivoCredencialFrontalMov()){
                $imagenFrente = $datosInformacionColsan->getIdArchivoCredencialFrontalMov();
            }
            else{
                return $this->retornarErrorCode(Codes::HTTP_NOT_FOUND,
                 'No se ha definido el recurso archivo credencial frontal del registro 3 DatosInformacionColsan');
            }
            if($datosInformacionColsan->getIdArchivoCredencialReversaMov()){
                $imagenReverso = $datosInformacionColsan->getIdArchivoCredencialReversaMov();
            }
            else{
                return $this->retornarErrorCode(Codes::HTTP_NOT_FOUND, 
                    'No se ha definido el recurso archivo credencial reverso del registro 3 DatosInformacionColsan');
            }


        $pathArchivoFirma = $this->container->get('app.entityfile.handler')->getPath($archivoFirma);
        $pathArchivoFirmaAutorizada = $this->container->get('app.entityfile.handler')->getPath($archivoFirmaAutorizada);
        $pathArchivoFotografia = $this->container->get('app.entityfile.handler')->getPath($archivoFotografia);
        $pathImagenFrente = $this->container->get('app.entityfile.handler')->getPath($imagenFrente);
        $pathImagenReverso = $this->container->get('app.entityfile.handler')->getPath($imagenReverso);

        if(!file_exists($pathArchivoFirma)){
            return $this->retornarErrorCode(Codes::HTTP_NOT_FOUND, 'Path incorrecto. Recurso firma estudiante no encontrado');
        }
        if(!file_exists($pathArchivoFirmaAutorizada)){
            return $this->retornarErrorCode(Codes::HTTP_NOT_FOUND, 'Path incorrecto. Recurso firma autoriza no encontrado');
        }
        if(!file_exists($pathArchivoFotografia)){
            return $this->retornarErrorCode(Codes::HTTP_NOT_FOUND, 'Path incorrecto. Recurso foto no encontrado');
        }
        if(!file_exists($pathImagenFrente)){
            return $this->retornarErrorCode(Codes::HTTP_NOT_FOUND, 'Path incorrecto. Recurso fondo frontal no encontrado');
        }
        if(!file_exists($pathImagenReverso)){
            return $this->retornarErrorCode(Codes::HTTP_NOT_FOUND, 'Path incorrecto. Recurso fondo reverso no encontrado');
        }

        if(getimagesize($pathArchivoFirma)[2] != IMAGETYPE_PNG){
            return $this->retornarErrorCode(Codes::HTTP_NOT_FOUND, 'Recurso firma estudiante debe ser png o el archivo esta corrompido');
        }
        if(getimagesize($pathArchivoFirmaAutorizada)[2] != IMAGETYPE_PNG){
            return $this->retornarErrorCode(Codes::HTTP_NOT_FOUND, 'Recurso firma autoriza debe ser png o el archivo esta corrompido');
        }
        if(getimagesize($pathArchivoFotografia)[2] != IMAGETYPE_JPEG){
            return $this->retornarErrorCode(Codes::HTTP_NOT_FOUND, 'Recurso fotografia debe ser jpeg o el archivo esta corrompido');
        }
        if(getimagesize($pathImagenFrente)[2] != IMAGETYPE_JPEG){
            return $this->retornarErrorCode(Codes::HTTP_NOT_FOUND, 
                'Recurso fondo frontal programa docente debe ser jpeg o el archivo esta corrompido');
        }
        if(getimagesize($pathImagenReverso)[2] != IMAGETYPE_JPEG){
            return $this->retornarErrorCode(Codes::HTTP_NOT_FOUND, 
                'Recurso fondo reverso programa docente debe ser jpeg o el archivo esta corrompido');
        }

        $pdf_filename = tempnam(sys_get_temp_dir(), "pdf");
        $cardSize = array(86, 54);
        $pdf = new TCPDF('L', 'mm', $cardSize, true, 'UTF-8', false);
        $pdf->setCreator('COLSAN');
        $pdf->SetAuthor('Docente de COLSAN');
        $pdf->SetTitle('credencial');
        $pdf->SetSubject('Impresion Credencial');

        $fontname = 'helvetica'; //georgia

        $pdf->SetDefaultMonospacedFont($fontname);

        $pdf->setPrintHeader(false);
        $pdf->setPrintFooter(false);


        $pdf->SetMargins(0, 0, 0, true);

        $pdf->SetAutoPageBreak(false, 0);

        $pdf->AddPage();

        $pdf->Image($pathImagenFrente, 0, 0, 86, 54, 'JPG', '', '', true, 300, '', false, false, 0, false, false, true);

        $pdf->Image($pathArchivoFotografia, 4.18, 9.12, 23.3, 26.8, 'JPG', '', '', true, 300, '', false, false, 0, false, false, true);

        $alumno['apellidoPaterno'] = $datosPersonales->getPrimerApellido() ?: "";
        $alumno['apellidoMaterno'] = $datosPersonales->getSegundoApellido() ?: "";
        $alumno['nombre'] = $datosPersonales->getNombre() ?: "";
        $alumno['promocion'] = $promocion->getConsecutivo()."°" ?: "";//'6a.';
        $alumno['periodo'] =  '('.$periodoInicioAnio.'-'.$periodoFinAnio.')';
        $alumno['matricula'] = $matriculaStr; //'LRI13001';
        $alumno['adscripcion'] = $programa->getAbreviatura() ?: "";
        $programa = $programa->getDescripcion() ?: "";

        $pdf->SetFont($fontname, '', 9);
        //$anchoTotal = $pdf->GetStringWidth($objetoStr, $fontname, '', $pdf->getFontSizePt() , false);

        //Checa si el nombre completo del estudiante es muy grande para la credencial y reduce su tamanio
        $nombreCompletoEstudiante = mb_strtoupper($alumno['nombre'].' '.$alumno['apellidoPaterno'].' '.$alumno['apellidoMaterno'],'utf-8');
        
        $anchoNombre;
        $fontPt = 10;
        do{
            $fontPt-=0.5;
            $pdf->SetFont($fontname, '', $fontPt);
            $anchoNombre = $pdf->GetStringWidth($nombreCompletoEstudiante, $fontname, '', $pdf->getFontSizePt() , false);
        }
        while(31.4 + $anchoNombre >= $cardSize[0] - 1);

        //$pdf->Text(31.4, 25.5, $alumno['nombre']); //31,4, 23.5
        $pdf->SetTextColor(238,196,32);
        $pdf->Text(31.4, 21.74, 'ESTUDIANTE HUÉSPED');
        $pdf->SetTextColor(6,5,0);
        $pdf->Text(31.4, 30, $nombreCompletoEstudiante); //31.4, 26.5

        $pdf->SetFont($fontname, '', 7);
        // $pdf->Text(31.4, 33, $programa);

        $pdf->SetFont($fontname, '', 7);
        $pdf->Text(13.5, 41, 'PROGRAMA: Intercambio');
        $pdf->Text(45, 41, 'ADSCRIPCIÓN: '.$alumno['adscripcion']); //43.4

        $pdf->AddPage();

        $pdf->Image($pathImagenReverso, 0, 0, 86, 54, 'JPG', '', '', true, 300, '', false, false, 0, false, false, true);
        $pdf->SetFont($fontname, 'B', 5);
        $pdf->Cell(0, 0, '', 0, 1, 'C', 0, '', 0);
        $pdf->Cell(0, 0, '', 0, 1, 'C', 0, '', 0);
        $pdf->Cell(0, 0, '', 0, 1, 'C', 0, '', 0);
        //$pdf->Cell(0, 0, 'Sistema de Centros Públicos de Investigación CONACYT', 0, 1, 'C', 0, '', 0);
        $pdf->SetFont($fontname, '', 4.5);


        $portador = $sexo->getId() == 2 ? 'a la portadora' :  'al portador';

        // $pdf->Cell(0, 0, 'Esta credencial es propiedad de El Colegio de San Luis, A.C.', 0, 1, 'C', 0, '', 0);
        // //$pdf->Cell(0, 0, 'el mal uso que haga de la misma será responsabilidad única de su titular.', 0, 1, 'C', 0, '', 0);
        // $pdf->Cell(0, 0, 'En caso de perdida se hará un cargo por reposición.', 0, 1, 'C', 0, '', 0);
        // $pdf->Cell(0, 0, 'Su uso es EXCLUSIVAMENTE con fines de IDENTIFICACIÓN.', 0, 1, 'C', 0, '', 0);
        // $pdf->SetFont($fontname, 'B', 5);
        // $pdf->Cell(0, 0, ' ', 0, 1, 'C', 0, '', 0);
        // $pdf->Cell(0, 0, 'Vigencia: '.ucfirst($fechaInicio['month']).'/'.$fechaInicio['year'].' - '.ucfirst($fechaFin['month']).'/'.$fechaFin['year'], 0, 1, 'C', 0, '', 0);

        $pdf->Cell(0, 0, '', 0, 1, 'C', 0, '', 0);
        //$pdf->Cell(0, 0, 'el mal uso que haga de la misma será responsabilidad única de su titular.', 0, 1, 'C', 0, '', 0);
        $pdf->Cell(0, 0, '', 0, 1, 'C', 0, '', 0);
        $pdf->Cell(0, 0, '', 0, 1, 'C', 0, '', 0);
        $pdf->SetFont($fontname, 'B', 5);
        $pdf->Cell(0, 0, ' ', 0, 1, 'C', 0, '', 0);
        $pdf->Cell(0, 0, 'Vigencia: '.ucfirst($fechaInicio['month']).'/'.$fechaInicio['year'].' - '.ucfirst($fechaFin['month']).'/'.$fechaFin['year'], 0, 1, 'C', 0, '', 0);


         //Funcion anonima para obtener X para centrar texto en credencial
        $obtenerX = function($str='', $inicioX=0, $anchoTotal=0, $objetoStr='')use($fontname, $pdf, $cardSize){
            if($anchoTotal == 0){
                $anchoTotal = $cardSize[0];
            }

            if($objetoStr){
               $anchoTotal = $pdf->GetStringWidth($objetoStr, $fontname, '', $pdf->getFontSizePt() , false);
            }

            $anchoObjeto = $pdf->GetStringWidth($str, $fontname, '', $pdf->getFontSizePt() , false);
            $X = ($anchoTotal - $anchoObjeto)/2;
            
            $X += $inicioX;
            //Checa si se sale del borde izquierdo
            if($X <= 0){
                $X = 1;
            }
            //Checa si se salel del borde derecho
            if(($X + $anchoObjeto) >= $cardSize[0]){
                $X = $cardSize[0] - $anchoObjeto - 1;
            }
            return $X;
        };

        $pathFirmaDestino = $pathTempArchivosFirmas.$archivoFirma->getMd5();
        //Se randomiza para evitar eliminar archivos iguales de otros threads
        $pathFirmaDestino = $pathFirmaDestino.rand();
        $errorResponse = $this->transparentarImagenFirma($pathArchivoFirma, $pathFirmaDestino);
        if($errorResponse instanceof Response){
            return $errorResponse;
        }
        $pdf->Image(
            $pathFirmaDestino, //file $archivos_dir.'/firma2.png'
            54, //
            22, //
            25, //Width
            10, //Height
            'PNG', //tipo
            '',//link
            '', //align
            false,//resize
             300, //dpi
             '', //palign
             false,//ismask
            false,//imgmask
            0, //border
            false, //fitbox
            false, //
            true); //

        $mayusculas = function($palabras){
            $palabras = strtoupper($palabras);
            $palabras = str_replace("ú","Ú",$palabras);
            $palabras = str_replace("ü","Ü",$palabras);
            $palabras = str_replace("á","Á",$palabras);
            $palabras = str_replace("é","É",$palabras);
            $palabras = str_replace("í","Í",$palabras);
            $palabras = str_replace("ó","Ó",$palabras);
            return $palabras;
        };

        $pdf->SetFont($fontname, '', 4);
        $pdf->Text(54, 31.5, 'Firma del Estudiante Huésped');
        $pdf->SetFont($fontname, 'B', 4);
        $X = $obtenerX($mayusculas($alumno['nombre'].' '.$alumno['apellidoPaterno'].' '.$alumno['apellidoMaterno']), 54, 0,'Firma del Estudiante Huesped');

        $pdf->Text($X, 33.5, $mayusculas($alumno['nombre'].' '.$alumno['apellidoPaterno'].' '.$alumno['apellidoMaterno']));
        $pdf->SetFont($fontname, '', 4);
        $pathFirmaAutorizaDestino = $pathTempArchivosFirmas.$archivoFirmaAutorizada->getMd5();
        //Se randomiza para evitar eliminar archivos iguales de otros threads
        $pathFirmaAutorizaDestino = $pathFirmaAutorizaDestino.rand();
        $errorResponse = $this->transparentarImagenFirma($pathArchivoFirmaAutorizada, $pathFirmaAutorizaDestino);
        if($errorResponse instanceof Response){
            return $errorResponse;
        }
        $pdf->Image(
            $pathFirmaAutorizaDestino, //file $archivos_dir.'/firma3.png'
            7, //
            22, //
            25, //Width
            10, //Height
            'PNG', //tipo
            '',//link
            '', //align
            false,//resize
             300, //dpi
             '', //palign
             false,//ismask
            false,//imgmask
            0, //border
            false, //fitbox
            false, //
            true); //

        $pdf->SetFont($fontname, '', 4);
        $pdf->Text(13, 31.5, 'Firma Autorizada');
        $pdf->SetFont($fontname, 'B', 4);
        $X = $obtenerX($mayusculas($usuarioAutoriza->getNombreCompleto()), 13, 0,'Firma Autorizada');

        $pdf->Text($X, 33.5, $mayusculas($usuarioAutoriza->getNombreCompleto())); //9.5 ,'MARTA MARTÍNEZ MARTÍNEZ'
        
        $X = $obtenerX('Dirección de Docencia', 13, 0,'Firma Autorizada');
        $pdf->Text($X, 35.5, 'Dirección de Docencia');

        $style = array(
            'position' => '',
            'align' => 'C',
            'stretch' => false,
            'fitwidth' => true,
            'cellfitalign' => '',
            'border' => false,
            'hpadding' => 'auto',
            'vpadding' => 'auto',
            'fgcolor' => array(0,0,0),
            'bgcolor' => false, //array(255,255,255),
            'text' => false,
            'font' => 'georgia',
            'fontsize' => 8,
            'stretchtext' => 4
        );
        //'Parque de Macul 155 Fracc. Colinas del Parque 78299 San Luis Potosí, SLP México. Tel. y Fax (444)811-0101'
       

        //$pdf->Text($obtenerX($direccionColsan) - 1, 39, $direccionColsan);  //5, originales: 13, 39
        $pdf->write1DBarcode($alumno['matricula'], 'C39', 22, 40, 45, 15, 0.4, $style, 'N');

        $pdf->Output($pdf_filename, "F");

        //Se eliminan las imagenes temporales
        if(file_exists($pathFirmaDestino)){
            unlink($pathFirmaDestino);
        } 

        if(file_exists($pathFirmaAutorizaDestino)){
            unlink($pathFirmaAutorizaDestino);
        } 
        
        $response = new BinaryFileResponse($pdf_filename);
        $response->trustXSendfileTypeHeader();
        $response->headers->set('Content-Type', 'application/pdf');
        return $response;
    }

    /**
     *
     * Obtiene promedioGeneral(float), creditosCursados(int), porcentajeCreditos (float), 
     * totalCreditos (int), materiasCursadas (int) con un identificador($id) de estudiantes
     *
     * @ApiDoc(
     *   section = "EstudianteMovilidadExterna",
     *   description = "Obtiene promedio general y creditos con un identificador($id) de estudiantes",
     *   statusCodes = {
     *     200 = "Codigo generado cuando la consulta fue correcta",
     *     404 = "Codigo generado cuando la consulta no encontrada registros",
     *     500 = "Codigo generado cuando se produjeron errores"
     *   }
     * )
     *
     *
     * @param int $id Identificador del Estudiante
     *
     * @return Response
     *
     * @throws NotFoundHttpException cuando no existe el registro
     */
    public function getEstudianteMovilidadExternaPromedioCreditosAction($id)
    {
        $em = $this->getDoctrine()->getEntityManager();

        //Se buscan todas las materias inscritas del estudiante
        $query = $em->createQuery("SELECT emi.calificacionOrdinaria ordinaria, emi.calificacionRevision revision, m.creditos creditos 
                    FROM AppBundle\Entity\EstudianteMateriaImpartida emi 
                    JOIN emi.idMateriaImpartida mi 
                    JOIN mi.idMateria m 
                    WHERE emi.idEstudianteMovilidadExterna=".$id);

        $listaEstudianteMateriaImpartida = $query->getResult();

        $sumaCreditos = 0;
        $sumaCalificaciones = 0;
        $contador = 0;
        //var_dump($listaEstudianteMateriaImpartida);
        //Se revisan las materias inscritas del estudiante que tengan calificacion de revision o ordinaria
        foreach ($listaEstudianteMateriaImpartida as $emi) {
            if ($emi['revision'] or $emi['revision'] === 0) {
              $sumaCalificaciones +=  $emi['revision'];
              $sumaCreditos += $emi['creditos'];
              $contador += 1;
            }
            else{
                //Suma solo si existe un registro de su calificacion ordinaria
                if ($emi['ordinaria'] or $emi['ordinaria'] === 0) {
                 $sumaCalificaciones +=  $emi['ordinaria'];
                 $sumaCreditos += $emi['creditos'];
                 $contador += 1;
                }
            }

        }

       // $urlBaseExport = $this->getUrlBaseUrl($request->getUri());

        //Se obtiene el total de creditos de Plan de Estudios
        $estudiante = $this->getOr404($id);
        $promocion = $estudiante->getIdPromocion(); //$this->getEntidadOr404($estudiante->getIdPromocion(), 'Promociones');
        if(!$promocion){
            return $this->retornarErrorCode(Codes::HTTP_NOT_FOUND, 'El estudiante no tiene asignada una promocion');
        }
        $planEstudios = $promocion->getIdPlanEstudios();
        if(!$planEstudios){
            return $this->retornarErrorCode(Codes::HTTP_NOT_FOUND, 'El estudiante no tiene plan de estudios en su promocion');
        }
        //$idProgramaDocente = $promocion->getIdProgramaDocente();
        // $query = $em->createQuery("SELECT pe.totalCreditos totalCreditos 
        //     FROM AppBundle\Entity\PlanEstudios pe WHERE pe.idProgramaDocente=".$idProgramaDocente->getId());

        // $planEstudios = $query->getResult();
         //$totalCreditos = $planEstudios[0]['totalCreditos'];
        $totalCreditos = $planEstudios->getTotalCreditos();
        //Se calcula el promedio general
        $promedioGeneral = 0;   
        if($contador != 0){
            $promedioGeneral = $sumaCalificaciones/$contador;
        }
        //Se calcula el porcentaje de creditos cursados
        $porcentajeCreditos = 0;
        if($totalCreditos != 0){
            $porcentajeCreditos = ($sumaCreditos /$totalCreditos) * 100;
        }
        
        if($porcentajeCreditos > 100){
            $porcentajeCreditos = 100;
        }

        $resultados = array();
        $resultados['promedioGeneral'] = round($promedioGeneral, 3);
        $resultados['creditosCursados'] = $sumaCreditos;
        $resultados['porcentajeCreditos'] = round($porcentajeCreditos, 3);
        $resultados['totalCreditos'] = $totalCreditos;
        $resultados['materiasCursadas'] = $contador;

        return $resultados;
    }

    /**
     * Crea un registro de usuario ldap con $id de estudiante movilidad externa
     *
     * @ApiDoc(
     *   section = "EstudianteMovilidadExterna",
     *   description = "Crea usuario ldap de estudiante con $id de estudianteMovilidadExterna",
     *   statusCodes = {
     *     201 = "Codigo generado cuando la consulta actualiza un Registro",
     *     404 = "Codigo generado cuando la consulta responde con errores.",
     *   }
     * )
     *
     *
     * @param int     $id      the EstudianteMovilidadExterna id
     *
     * @return Response
     *
     * @throws NotFoundHttpException when Promociones not exist
     */
    public function getEstudianteMovilidadExternaCrearUsuariosLdapAction($id)
    {
        //se verifica que exista la promocion
        $estudiante = $this->getEntidadOr404($id, self::NOMBRE_ENTIDAD);
        if($estudiante instanceof Response){
            return $estudiante;
        }
        $em = $this->getDoctrine()->getEntityManager();
        //metodo que ejecuta una busqueda doctrine
        $ejecutarQuery = function($query, $parametros = [], $singleScalar = false)use($em){
            $query = $em->createQuery($query);
            if(!empty($parametros)){
                $query->setParameters($parametros);
            }
            if($singleScalar){
                return $query->getSingleScalarResult();
            }
            return $query->getResult();
        };

         //Se buscan todas las materias inscritas del estudiante
        if(!$estudiante->getIdUsuario()){
            return $this->retornarErrorCode(Codes::HTTP_NOT_FOUND, 
                "No cuenta con registro de usuario el estudiante movilidad externa ".$id);
        }

        if(!$estudiante->getIdMatricula() ){
            return $this->retornarErrorCode(Codes::HTTP_NOT_FOUND, 
                "No tiene una matricula registrada el estudiante movilidad externa ".$id);
        }

        if(!$estudiante->getIdMatricula()->getMatriculaCompleta()){
            return $this->retornarErrorCode(Codes::HTTP_NOT_FOUND, 
                "No tiene el campo matriculaCompleta en matricula del estudiante movilidad externa ".$id);
        }

        if($estudiante->getIdUsuario()->getLdap()){
            return $this->retornarErrorCode(Codes::HTTP_NOT_FOUND, 
                "Ya existe un usuario ldap para el estudiante movilidad externa ".$id);
        }else{

             $ejecutarQuery("UPDATE AppBundle\Entity\Usuarios u 
                    SET u.username=:username,
                    u.usernameCanonical=:username_canonical,
                    u.emailCanonical=:email_canonical,
                    u.email=:email,
                    u.ldap=1
                    WHERE u.id= :idUsuario", 
                    ['username' => $estudiante->getIdMatricula()->getMatriculaCompleta(),
                     'email' => $estudiante->getIdMatricula()->getMatriculaCompleta()."@colsan.edu.mx", 
                     'username_canonical' => $estudiante->getIdMatricula()->getMatriculaCompleta(),
                     'email_canonical' => $estudiante->getIdMatricula()->getMatriculaCompleta()."@colsan.edu.mx",
                     'idUsuario' => $estudiante->getIdUsuario()->getId()]);
            try{    

            $usuarioLdap = [];
            $usuarioLdap['idUsuario'] = $estudiante->getIdUsuario()->getId();
            $usuarioLdap['username'] = $estudiante->getIdMatricula()->getMatriculaCompleta();
            $usuarioLdap['email'] = $estudiante->getIdMatricula()->getMatriculaCompleta()."@colsan.edu.mx";
    
            $usuarioLdap = $this->container->get('app.entity.handler')->post(
                    $usuarioLdap,
                    'UsuariosLdap'
                );

        } catch(\Exception $e){
                return $this->retornarErrorCode(Codes::HTTP_NOT_FOUND, 
                "Hay errores con el estudiante movilidad externa ".$id);
                
             }
        }

        return $response = new Response(
                json_encode(["code" => Codes::HTTP_CREATED, "message" => 'registro ldap creado']),
                Codes::HTTP_CREATED,
                array('content-type' => 'application/json')
                );        
    }


    /**
     * Obtiene un ticket para descargar una credencial con id de estudianteMovilidadExterna
     *
     * @ApiDoc(
     *   section = "EstudianteMovilidadExterna",
     *   description = "Obtiene un ticket para descargar un reporte",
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
    public function postEstudianteMovilidadExternaCredencialPdfTicketAction($id, Request $request)
    {
        //Comprueba que existen los parametros requeridos del request
        $parametros = $request->request->all();

        $estudiante = $this->getEntidadOr404($id, self::NOMBRE_ENTIDAD);

        if($estudiante instanceof Response){
            return $estudiante;
        }
        $usuario = $estudiante->getIdUsuario();
        if(!$usuario){
            return $this->retornarErrorCode(Codes::HTTP_NOT_FOUND, 'El estudiante no tiene id de usuario');
        }

        $ticket = null;
        $username = $this->replaceUsername($usuario->getUsername());
        $ticket = Ticket::generar($request->getClientIp(), "credencialmovilidadexternapdf", $username);
    
        if(!$ticket){
            return $response = $this->retornarErrorCode(Codes::HTTP_NOT_FOUND, 
                "No se ha podido generar el ticket");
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
     * Busca un registro EstudianteMovilidadExterna o lanza una excepción 404.
     *
     * @param mixed $id
     *
     * @return EstudianteMovilidadExterna
     *
     * @throws NotFoundHttpException
     */
    protected function getOr404($id)
{
    if (!($estudianteMovilidadExterna = $this->container->get('app.entity.handler')->get($id, self::NOMBRE_ENTIDAD))) {
        throw new NotFoundHttpException(sprintf('El recurso \'%s\' no fue encontrado.',$id));
    }
    return $estudianteMovilidadExterna;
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
            return $this->retornarErrorCode(Codes::HTTP_NOT_FOUND, sprintf('El recurso \'%s\' no fue encontrado.',$id));
        }

        return $convenio;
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
    protected function retornarErrorCode($code, $message)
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

    public function exportPDF($listaElementos, $request){
        $html = $this->renderView(
            'formatos/estudiante_movilidad_externa.html.twig',
            array(
                'estudiantesMovilidadExterna' => $listaElementos
            )
        );

        $pdf_filename = tempnam(sys_get_temp_dir(), "pdf");
        $pdf = new TCPDF('L', 'mm', 'Legal', true, 'UTF-8', false);
        $pdf->setCreator('COLSAN');
        $pdf->setPrintHeader(false);
        $pdf->setPrintFooter(false);
        $pdf->SetMargins(PDF_MARGIN_LEFT, PDF_MARGIN_TOP, PDF_MARGIN_RIGHT);
        $pdf->SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);
        $pdf->AddPage('P','Legal');

        $pdf->writeHTMLCell($w = 180, $h = 0, $x = '', $y = 10, $html, $border = 0, $ln = 0, $fill = 0, $reseth = true, $align = '', $autopadding = true);
        $pdf->Output(str_replace('.tmp','.pdf',$pdf_filename),'FI');

        $response = new BinaryFileResponse(str_replace('.tmp','.pdf',$pdf_filename));
        $response->trustXSendfileTypeHeader();
        $response->headers->set('Content-Type', 'application/pdf');
        $response->headers->set('Content-Disposition','attachment; filename='.'Lista-'.self::NOMBRE_ENTIDAD.'.pdf');
    }


    public static function exportExcel($listaElementos, $phpExcel, $request){
        $phpExcelObject = $phpExcel->createPHPExcelObject();
        $activeSheet = $phpExcelObject->setActiveSheetIndex(0);
        $drawingobject = $phpExcel->createPHPExcelWorksheetDrawing();
        $styleEncabezado = [
            'font'  => [
                'bold'  => true,
                'color' => array('rgb' => '8C1612'),
                'size'  => 15
            ],
            'alignment' => [
                'horizontal' => \PHPExcel_Style_Alignment::HORIZONTAL_CENTER,
                'vertical' => \PHPExcel_Style_Alignment::VERTICAL_CENTER
            ]
        ];

        $styleHead = [
            'font'  => [
                'bold'  => true
            ],
            'fill' => [
                'type' => \PHPExcel_Style_Fill::FILL_SOLID,
                'color' => ['rgb' => 'C0C0C0']
            ],
            'alignment' => [
                'horizontal' => \PHPExcel_Style_Alignment::HORIZONTAL_CENTER
            ]
        ];
        
        $activeSheet->getRowDimension('1')->setRowHeight(80);
        $activeSheet->getColumnDimension('A')->setWidth(50);
        for($col = 'B'; $col !== 'E'; $col++) {
            $activeSheet->getColumnDimension($col)->setAutoSize(true);
        }
        
        $drawingobject->setPath('./img/formatos/logo.png');
        $drawingobject->setCoordinates('A1');
        $drawingobject->setWorksheet($activeSheet);
        
        $activeSheet->setCellValue('B1', 'Lista de estudiantes de movilidad externa');
        $activeSheet->getStyle('B1')->applyFromArray($styleEncabezado);
        
        $i = 4;
        $activeSheet->getStyle('A'.$i.':D'.$i)->applyFromArray($styleHead);
        $activeSheet->setCellValue('A'.$i, 'Matrícula');
        $activeSheet->setCellValue('B'.$i, 'Nombre completo');
        $activeSheet->setCellValue('C'.$i, 'Institución');
        $activeSheet->setCellValue('D'.$i, 'Ultima actualización');
        
        $i++;
        foreach ($listaElementos as $elemento) {
            $activeSheet->setCellValue('A'.$i, ($elemento->getIdMatricula()) ? $elemento->getIdMatricula()->getMatriculaCompleta() : '');
            $activeSheet->setCellValue('B'.$i, ($elemento->getIdDatosPersonales()) ? $elemento->getIdDatosPersonales()->getNombreCompleto() : '');
            $activeSheet->setCellValue('C'.$i, ($elemento->getIdDatosAcademicos()) ? $elemento->getIdDatosAcademicos()->getInstitucion() : '');
            $activeSheet->setCellValue('D'.$i, $elemento->getUltimaActualizacion()->format('Y-m-d'));
            $i++;
        }

        $phpExcelObject->getActiveSheet()->setTitle(self::NOMBRE_ENTIDAD);
        $phpExcelObject->setActiveSheetIndex(0);


        $writer = $phpExcel->createWriter($phpExcelObject, 'Excel5');
        $response = $phpExcel->createStreamedResponse($writer);
        // adding headers
        $dispositionHeader = $response->headers->makeDisposition(
            ResponseHeaderBag::DISPOSITION_ATTACHMENT,
            'Lista-'.self::NOMBRE_ENTIDAD.'.xls'
        );
        $response->headers->set('Content-Type', 'text/vnd.ms-excel; charset=utf-8');
        $response->headers->set('Content-Disposition', $dispositionHeader);

        return $response;
    }

    public static function getUrlBaseUrl($currentUrl){
        $exportarArray = explode('api/v1', $currentUrl);
        $urlBaseExport = $exportarArray[0].'api/v1/exportar?';
        $exportarArray2 =  explode('?',$exportarArray[1]);
        if(count($exportarArray2) > 1){
            $parametrosUrlArray = explode('&',$exportarArray2[1]);
            foreach ($parametrosUrlArray as $parametroUrl ) {
                if(!(preg_match('/^limit/', $parametroUrl) || preg_match('/^pagina/', $parametroUrl))){
                    $urlBaseExport = $urlBaseExport . $parametroUrl .'&';
                }
            }
        }
        return $urlBaseExport;
    }

    /**
     *
     * Obtiene el formato pdf solicitado de un estudiante movilidad externa con un identificador($id)
     *
     * @ApiDoc(
     *   section = "EstudianteMovilidadExterna",
     *   description = "Obtiene un formato de un registro EstudiantesMovilidadExterna con un identificador($id)",
     *   parameters={
     *      {"name"="formato", "dataType"="string", "required"=true, "description"="formato solicitado"},
     *   },
     *   statusCodes = {
     *     200 = "Codigo generado cuando la consulta fue correcta",
     *     404 = "Codigo generado cuando la consulta no encontrada registros"
     *   }
     * )
     *
     *
     * @param int $id Identificador del EstudianteMovilidadExterna
     *
     * @return Response
     *
     * @throws NotFoundHttpException cuando no existe el registro
     */
    public function getEstudianteMovilidadExternaFormatoPdfAction($id, Request $request)
    {
        $resultadoPDF = '';
        $estudianteMovExt = $this->getOr404($id);
        if($estudianteMovExt){
            $urlBaseExport = $this->getUrlBaseUrlEntidad($request->getUri());
            $currentUrl = str_replace(strtolower(self::NOMBRE_ENTIDAD), 'exportarentidad', $urlBaseExport);
            $idEstudianteMovExt= '&id=' . $id;
            $entidad = '&entidad=' . self::NOMBRE_ENTIDAD;
            $token = '&ticket='.Ticket::generarExportar($request->getClientIp(),self::NOMBRE_ENTIDAD);
            $resultadoPDF = $currentUrl . 'exportarentidad=PDF' . $idEstudianteMovExt. $entidad . $token;

        }

        return $resultadoPDF;
    }

    public function exportEntityPDF($estudianteMovExt, $request){
        $exportarPDFEntidad = 'PDF';

        $exportarArray = explode('api/v1', $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']);
        $pdf_filename = tempnam(sys_get_temp_dir(), "pdf");
        $pdf = new pdfHeaderFooter('L', 'mm', 'Letter', true, 'UTF-8', false);
        //-------------------formato inscripcion
        if ($request->get('formato') == 'Inscripcion') {
            //verificar foto
            $pathFoto = null;
            if ($estudianteMovExt->getIdUsuario()->getIdFoto()) {
                $pathFoto = $this->container->get('app.entityfile.handler')->getPath(
                    $estudianteMovExt->getIdUsuario()->getIdFoto());
                if (!file_exists($pathFoto)) {
                    $pathFoto = null;
                }
            }

            //DireccionesMovilidadExterna
            $urlBaseExport = $exportarArray[0].'api/v1/direccionesmovilidadexterna';
            $parametros='idEstudiante.id~'.$estudianteMovExt->getId().':IGUAL,idTipo.id~1:IGUAL;AND';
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
                        throw new BaseDatosException('el parametro no puede ir sin especificaciones');
                    }
                }
            }
            $listaDirecciones = $this->container->get('app.entity.handler')
                ->all(self::ENTIDAD_DIRECCIONES_MOVILIDAD_EXTERNA,$urlBaseExport, 0, 0, $criterios, 0, $request->getClientIp(), array(), $exportarPDFEntidad);
            $direccion = array_pop($listaDirecciones['lista']);
            if (!$direccion) {
                $parametros='idEstudiante.id~'.$estudianteMovExt->getId().':IGUAL,idTipo.id~2:IGUAL;AND';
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
                            throw new BaseDatosException('el parametro no puede ir sin especificaciones');
                        }
                    }
                }
                $listaDirecciones = $this->container->get('app.entity.handler')
                    ->all(self::ENTIDAD_DIRECCIONES_MOVILIDAD_EXTERNA,$urlBaseExport, 0, 0, $criterios, 0, $request->getClientIp(), array(), $exportarPDFEntidad);
                $direccion = array_pop($listaDirecciones['lista']);
            }

            $html = $this->renderView(
                'formatos/inscripcion_especiales.html.twig',
                array(
                    'estudiante' => $estudianteMovExt,
                    'foto' => $pathFoto,
                    'direccion' => $direccion
                )
            );

            $footerHtml = '<span style="text-align: right;font-size: 8px;font-weight: bold;
                text-indent: 0px;">'.$pdf->getAliasNumPage().'
                </span><br><span style="text-align: justify;font-size: 8px;font-weight: bold;
                text-indent: 0px;">
                La informaci&oacute;n que contiene este documento forma parte 
                del sistema de datos personales bajo la responsabilidad de la Direcci&oacute;n de
                Docencia de El Colegio de San Luis, A.C. y queda protegida por la Ley de Transparencia
                y Acceso a la Informaci&oacute;n P&uacute;blica Gubernamental, con fundamento en lo
                que establecen los art&iacute;culos 13, 14 y 20 de la Ley y 26 y 37 de su Reglamento.
                </span>';

            $pdf->setPrintHeader(false);
            $pdf->setFooterMargin(20);
            $pdf->setFooterData('', array(128, 0, 0), $footerHtml);
        }
        //---------------------formato formalizacion
        if ($request->get('formato') == 'Formalizacion') {
            //director de docencia
            $urlBaseExport = $exportarArray[0].'api/v1/puestos';
            $parametros='idPuesto.id~1:IGUAL';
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
                        throw new BaseDatosException('el parametro no puede ir sin especificaciones');
                    }
                }
            }
            $listaPuestos = $this->container->get('app.entity.handler')
                ->all(self::ENTIDAD_PUESTOS,$urlBaseExport, 0, 0, $criterios, 0, $request->getClientIp(), array(), $exportarPDFEntidad);
            $directorDocencia = array_pop($listaPuestos['lista']);
            //path firma director
            $pathFirmaDirector = null;
            if ($directorDocencia && $directorDocencia->getIdUsuario())
                if ($directorDocencia->getIdUsuario()->getIdFirma()) {
                    $pathFirmaDirector = $this->container->get('app.entityfile.handler')->getPath(
                        $directorDocencia->getIdUsuario()->getIdFirma());
                    if (!file_exists($pathFirmaDirector)) {
                        $pathFirmaDirector = null;
                    }
                }

            //CatTipoDocumentos
            $urlBaseExport = $exportarArray[0].'api/v1/tipoDocumentos';
            $parametros='idAreaDocumento.id~3:IGUAL,activo~true:IGUAL;AND';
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
                        throw new BaseDatosException('el parametro no puede ir sin especificaciones');
                    }
                }
            }
            $listaTipoDocumentos = $this->container->get('app.entity.handler')
                ->all(self::ENTIDAD_CAT_TIPO_DOCUMENTOS,$urlBaseExport, 0, 0, $criterios, 0, $request->getClientIp(), array(), $exportarPDFEntidad);

            //DocumentoMovilidadExterna
            $urlBaseExport = $exportarArray[0].'api/v1/documentosmovilidadexterna';
            $parametros='idEstudianteMovilidad.id~'.$estudianteMovExt->getId().':IGUAL';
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
                        throw new BaseDatosException('el parametro no puede ir sin especificaciones');
                    }
                }
            }
            $listaDocumentos = $this->container->get('app.entity.handler')
                ->all(self::ENTIDAD_DOCUMENTOS_MOVILIDAD_EXTERNA,$urlBaseExport, 0, 0, $criterios, 0, $request->getClientIp(), array(), $exportarPDFEntidad);

            $html = $this->renderView(
                'formatos/formalizacion_especiales.html.twig',
                array(
                    'estudiante' => $estudianteMovExt,
                    'director' => $directorDocencia->getIdUsuario(),
                    'tiposDocumentos' => $listaTipoDocumentos['lista'],
                    'documentos' => $listaDocumentos['lista'],
                    'firmaDirector' => $pathFirmaDirector
                )
            );

            $pdf->setPrintHeader(false);
            $pdf->setPrintFooter(false);
        }

        $pdf->SetFillColor(255, 255, 200);
        $pdf->setCreator('COLSAN');
        $pdf->SetMargins(PDF_MARGIN_LEFT, PDF_MARGIN_TOP + 10, PDF_MARGIN_RIGHT);
        $pdf->SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);
        $pdf->AddPage('P','Letter');
        $pdf->writeHTMLCell($w = 180, $h = 0, $x = '', $y = 10, $html, $border = 0, $ln = 0, $fill = 0, $reseth = true, $align = '', $autopadding = true);

        $pdf->Output(str_replace('.tmp','.pdf',$pdf_filename),'FI');

        $response = new BinaryFileResponse(str_replace('.tmp','.pdf',$pdf_filename));
        $response->trustXSendfileTypeHeader();
        $response->headers->set('Content-Type', 'application/pdf');
        $response->headers->set('Content-Disposition','attachment; filename='.'Lista-'.self::NOMBRE_ENTIDAD.'.pdf');
    }

    public static function getUrlBaseUrlEntidad($currentUrl){
        $exportarArray = explode('api/v1', $currentUrl);
        $urlBaseExport = $exportarArray[0].'api/v1/exportarentidad?';
        $exportarArray2 =  explode('?',$exportarArray[1]);
        if(count($exportarArray2) > 1){
            $parametrosUrlArray = explode('&',$exportarArray2[1]);
            foreach ($parametrosUrlArray as $parametroUrl ) {
                if(!(preg_match('/^limit/', $parametroUrl) || preg_match('/^pagina/', $parametroUrl))){
                    $urlBaseExport = $urlBaseExport . $parametroUrl .'&';
                }
            }
        }
        return $urlBaseExport;
    }

    //Vuelve transparente una firma png quitando el fondo blanco y la guarda en pathFirmaDestino
    //Requiere habilitar libreria grafica gd2 en php ini
    private function transparentarImagenFirma($pathFirmaOrigen, $pathFirmaDestino){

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

    private function parseFecha($parametros, $nombreParametro, $formatoFecha = 'd/m/Y h:i a'){
  
        if(!array_key_exists($nombreParametro, $parametros)){
            return $this->retornarErrorCode(Codes::HTTP_NOT_FOUND,
             'No se ha pasado el parametro '.$nombreParametro);
        }

        $fecha = $parametros[$nombreParametro];
    
        $fecha = date_parse_from_format($formatoFecha, $fecha);
        //throw new NotFoundHttpException('El parametro '.$nombreParametro.' no tiene el formato correcto dd/mm/yyyy h:m am/pm');
        if($fecha['error_count'] > 0 ){
            $errorFecha = reset($fecha['errors']);
            return $this->retornarErrorCode(Codes::HTTP_NOT_FOUND, 
                'El parametro '.$nombreParametro.' esta fuera de rango o no tiene el formato correcto dd/mm/yyyy h:m am/pm : '.$errorFecha);
        }     

        if($fecha['warning_count'] > 0 ){
            $advertencia = reset($fecha['warnings']);
            return $this->retornarErrorCode(Codes::HTTP_NOT_FOUND,
             'El parametro '.$nombreParametro.' esta fuera de rango o no tiene el formato correcto dd/mm/yyyy h:m am/pm : '.$advertencia);
        }     

        if(strlen($fecha['year']) != 4){

            return $this->retornarErrorCode(Codes::HTTP_NOT_FOUND,
             'El parametro '.$nombreParametro.' esta fuera de rango o no tiene el formato correcto dd/mm/yyyy h:m am/pm : Anio formato incorrecto');
        }     

        $meses = [' ', 'enero', 'febrero', 'marzo', 'abril', 'mayo', 
        'junio', 'julio', 'agosto', 'septiembre', 'octubre', 'noviembre',
        'diciembre'];

        $fecha['month'] = $meses[$fecha['month']];

        return $fecha;
    }

     private function replaceUsername($username){
            if(strpos($username, '@')){
                $username = explode('@', $username)[0];
            }
           // $username = str_replace(array('@', '.', '_'),"a",$username);
         return $username;
    }
}

