<?php
namespace AppBundle\Controller;

use AppBundle\Entity\Estudiantes;
use AppBundle\Entity\MiembrosJurado;
use AppBundle\Exception\InvalidFormException;
use AppBundle\Exception\BaseDatosException;

use AppBundle\Util\NumeroALetra;
use FOS\RestBundle\Controller\FOSRestController;
use FOS\RestBundle\Controller\Annotations;
use FOS\RestBundle\Request\ParamFetcherInterface;
use FOS\RestBundle\Util\Codes;

use JMS\Serializer\SerializationContext;
use JMS\Serializer\SerializerBuilder;
use Nelmio\ApiDocBundle\Annotation\ApiDoc;

use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\ResponseHeaderBag;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use \TCPDF;
use AppBundle\Util\Ticket;
use AppBundle\Util\PDF\pdfHeaderFooter;
use PhpCollection\Map;
use DateTime;
class EstudiantesController extends FOSRestController
{
    const NOMBRE_ENTIDAD = 'Estudiantes';
    const ENTIDAD_ESTUDIANTE_DOCUMENTO = 'EstudianteDocumentosEntregados';
    const ENTIDAD_TUTORES = 'Tutores';
    const ENTIDAD_PROMOCION_PERIODO = 'PromocionPeriodoEscolar';
    const ENTIDAD_DATOS_INFORMACION_COLSAN = 'DatosInformacionColsan';
    const ENTIDAD_PUESTOS = 'Puestos';
    const ENTIDAD_DIRECCIONES = 'Direcciones';
    const ENTIDAD_DATOS_ACADEMICOS = 'DatosAcademicos';
    const ENTIDAD_IDIOMAS_ESTUDIANTE = 'IdiomasEstudiante';
    const ENTIDAD_RECOMENDANTES_ACADEMICOS = 'RecomendantesAcademicos';
    const ENTIDAD_CAT_MEDIOS_DIFUSION = 'CatMediosDifusion';
    const ENTIDAD_DEPENDIENTES_ECONOMICOS = 'DependientesEconomicos';
    const ENTIDAD_EXPERIENCIA_PROFESIONAL = 'ExperienciaProfesional';
    const ENTIDAD_USUARIOS_ROLES = 'UsuariosRoles';
    const ENTIDAD_EVALUACION_ASPIRANTE = 'EvaluacionAspirante';
    const ENTIDAD_COMITE_TUTORIAL = 'ComiteTutorial';
    const ENTIDAD_MIEMBROS_JURADO = 'MiembrosJurado';
    const ENTIDAD_ESTUDIANTE_MATERIA_IMPARTIDA = 'EstudianteMateriaImpartida';
    const ENTIDAD_PROFESOR_MATERIA = 'ProfesorMateria';
    const ENTIDAD_ESTUDIANTE_TUTOR = 'EstudianteTutor';
    const ESTATUS = 'CatEstatusCatalogos';
    const DIR_ARCHIVOS_TEMP = '\..\tmp\\';

    /**
     * Lista de registros de Estudiante.
     *
     * @ApiDoc(
     *   section = "Estudiante",
     *   description = "Lista de registros de Estudiante.",
     *   statusCodes = {
     *     200 = "Codigo generado cuando la consulta fue correcta",
     *   }
     * )
     *
     * @Annotations\QueryParam(name="pagina", requirements="d+", nullable=true, description="Pagina desde la cual comienza la lista de Estudiantes")
     * @Annotations\QueryParam(name="limit", requirements="d+", nullable=true, description="Cuantos registros debe regresar por pagina")
     * @Annotations\QueryParam(name="criterios", nullable=true, description="Criterios de busqueda(campo~valor:IGUAL,campo2~valor:LIKE)")
     * @Annotations\QueryParam(name="ordenamiento", nullable=true, description="Criterios de ordenamiento(campo:ASC,campo2:DESC)")
     * @Annotations\QueryParam(name="campos", nullable=true, description="Recuperar solo campos requeridos(campo1, campo2)")
     *
     * @param Request $request      the request object
     *
     * @return array
     */
    public function getEstudiantesAction(Request $request)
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
        $parametrosOrdenamiento =  str_replace("\\"," ", $parametrosOrdenamiento);
        if($parametrosOrdenamiento){
            foreach (explode(',', $parametrosOrdenamiento) as $parametro) {
                $parametroArray = explode(':', $parametro);
                $ordenamiento[$parametroArray[0]] = (count($parametroArray) > 1)? $parametroArray[1] : 'ASC';
            }
        }

        $parametrosCampos = $request->query->get('campos');
        $parametrosCampos =  str_replace("\\"," ", $parametrosCampos);
        $campos = null;
        
        if($parametrosCampos){
            $campos = [];
            foreach (explode(',', $parametrosCampos) as $parametro) {
                $parametroArray = explode(':', $parametro);
                $campos[$parametroArray[0]] = (count($parametroArray) > 1)? trim($parametroArray[1]) : null;
              
             // $campos[] = trim($parametro);
            }
        }

        $urlBaseExport = $this->getUrlBaseUrl($request->getUri());

        $resultados = $this->container->get('app.entity.handler')
            ->all(self::NOMBRE_ENTIDAD,$urlBaseExport, $limit, $pagina, $criterios, $ordenamiento, $request->getClientIp(), $campos);
        //return $resultados;
        $serializer = SerializerBuilder::create()->build();
        $jsonContent = $serializer->serialize($resultados, 'json', SerializationContext::create()->enableMaxDepthChecks());

        return json_decode($jsonContent, true);
    }

    /**
     *
     * Obtiene un registro de un registro Estudiante con un identificador($id)
     *
     * @ApiDoc(
     *   section = "Estudiante",
     *   description = "Obtiene un registro de un registro Estudiante con un identificador($id)",
     *   output = "AppBundle\Entity\Estudiantes",
     *   statusCodes = {
     *     200 = "Codigo generado cuando la consulta fue correcta",
     *     404 = "Codigo generado cuando la consulta no encontrada registros"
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
    public function getEstudianteAction($id)
    {
        $estudiante = $this->getOr404($id);
        $serializer = SerializerBuilder::create()->build();
        $jsonContent = $serializer->serialize($estudiante, 'json', SerializationContext::create()->enableMaxDepthChecks());
        return json_decode($jsonContent, true);
    }

    /**
     *
     * Obtiene un registro de un registro Estudiante con un identificador($id)
     *
     * @ApiDoc(
     *   section = "Estudiante",
     *   description = "Genera la carga academica del estudiante con id del estudiante ($id)",
     *   parameters={
     *      {"name"="idEstudiante", "dataType"="integer", "required"=true, "description"="identificador del Estudiante"},
     *   },
     *   statusCodes = {
     *     200 = "Codigo generado cuando la consulta fue correcta",
     *     404 = "Codigo generado cuando la consulta no encontrada registros"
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
    public function postGenerarCargaAcademicaAction(Request $request)
    {
        try {
            $parametros = $request->request->all();
            if (!isset($parametros['idEstudiante']))
                throw new Exception('Debe difinir el id del estudiante');

            $this->container->get('app.entity.handler')->
                generarCargaAcademica($parametros);
            $routeOptions = array();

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
     * Crea un nuevo registro Estudiante.
     *
     * @ApiDoc(
     *   section = "Estudiante",
     *   description = "Crea un nuevo registro Estudiante.",
     *   parameters={
     *      {"name"="actividadActual", "dataType"="string", "required"=true, "description"="actividadActual Estudiante"},
     *      {"name"="numPeriodoActual", "dataType"="integer", "required"=false, "description"="numero de periodo actual Estudiante"},
     *      {"name"="exposicionMotivos", "dataType"="string", "required"=false, "description"="exposicionMotivos Estudiante"},
     *      {"name"="valido", "dataType"="boolean", "required"=true, "description"="valido Estudiante"},
     *      {"name"="terminos", "dataType"="boolean", "required"=false, "description"="termino Estudiante"},
     *      {"name"="terminosPlan", "dataType"="boolean", "required"=false, "description"="terminosPlan Estudiante"},
     *      {"name"="terminosPrograma", "dataType"="boolean", "required"=false, "description"="terminosPrograma Estudiante"},
     *      {"name"="idFolioSolicitud", "dataType"="integer", "required"=true, "description"="idFolioSolicitud Estudiante"},
     *      {"name"="idArchivoFotografia", "dataType"="integer", "required"=true, "description"="idArchivoFotografia Estudiante"},
     *      {"name"="idArchivoFirma", "dataType"="integer", "required"=true, "description"="idArchivoFirma Estudiante"},
     *      {"name"="idArchivoAutoriza", "dataType"="integer", "required"=true, "description"="idArchivoAutoriza Estudiante"},
     *      {"name"="idUsuario", "dataType"="integer", "required"=true, "description"="idUsuario Estudiante"},
     *      {"name"="idDatosPersonales", "dataType"="integer", "required"=true, "description"="idDatosPersonales Estudiante"},
     *      {"name"="idContactoEmergencia", "dataType"="integer", "required"=true, "description"="idContactoEmergencia Estudiante"},
     *      {"name"="idComplementaria", "dataType"="integer", "required"=true, "description"="idComplementaria Estudiante"},
     *      {"name"="idEstatus", "dataType"="integer", "required"=true, "description"="idEstatus Estudiante"},
     *      {"name"="idGrupo", "dataType"="integer", "required"=true, "description"="idGrupo Estudiante"},
     *      {"name"="idConvocatoria", "dataType"="integer", "required"=true, "description"="idPromocion Estudiante"},
     *      {"name"="idPromocion", "dataType"="integer", "required"=true, "description"="idPromocion Estudiante"},
     *      {"name"="idMatricula", "dataType"="integer", "required"=true, "description"="idMatricula Estudiante"},
     *      {"name"="idPeriodoActual", "dataType"="integer", "required"=true, "description"="idPeriodoActual Estudiante"},
     *      {"name"="idLgac", "dataType"="integer", "required"=true, "description"="idLgac Estudiante"},
     *      {"name"="idTutor", "dataType"="integer", "required"=true, "description"="idTutor Estudiante"},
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
    public function postEstudianteAction(Request $request)
    {
        try {
            $newEstudiantes = $this->container->get('app.entity.handler')->post(
                $request->request->all(),
                self::NOMBRE_ENTIDAD
            );
            $routeOptions = array(
                    'id' => $newEstudiantes->getId(),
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
     * Actualiza una registro de Estudiante existente o Crea un nuevo registro de Estudiante.
     *
     * @ApiDoc(
     *   section = "Estudiante",
     *   description = "Actualiza una registro de Estudiante existente o Crea un nuevo registro de Estudiante.",
     *   parameters={
     *      {"name"="actividadActual", "dataType"="string", "required"=true, "description"="actividadActual Estudiante"},
     *      {"name"="numPeriodoActual", "dataType"="integer", "required"=false, "description"="numero de periodo actual Estudiante"},
     *      {"name"="exposicionMotivos", "dataType"="string", "required"=false, "description"="exposicionMotivos Estudiante"},
     *      {"name"="valido", "dataType"="boolean", "required"=true, "description"="valido Estudiante"},
     *      {"name"="terminos", "dataType"="boolean", "required"=false, "description"="termino Estudiante"},
     *      {"name"="terminosPlan", "dataType"="boolean", "required"=false, "description"="terminosPlan Estudiante"},
     *      {"name"="terminosPrograma", "dataType"="boolean", "required"=false, "description"="terminosPrograma Estudiante"},
     *      {"name"="idFolioSolicitud", "dataType"="integer", "required"=true, "description"="idFolioSolicitud Estudiante"},
     *      {"name"="idArchivoFotografia", "dataType"="integer", "required"=true, "description"="idArchivoFotografia Estudiante"},
     *      {"name"="idArchivoFirma", "dataType"="integer", "required"=true, "description"="idArchivoFirma Estudiante"},
     *      {"name"="idArchivoAutoriza", "dataType"="integer", "required"=true, "description"="idArchivoAutoriza Estudiante"},
     *      {"name"="idUsuario", "dataType"="integer", "required"=true, "description"="idUsuario Estudiante"},
     *      {"name"="idDatosPersonales", "dataType"="integer", "required"=true, "description"="idDatosPersonales Estudiante"},
     *      {"name"="idContactoEmergencia", "dataType"="integer", "required"=true, "description"="idContactoEmergencia Estudiante"},
     *      {"name"="idComplementaria", "dataType"="integer", "required"=true, "description"="idComplementaria Estudiante"},
     *      {"name"="idEstatus", "dataType"="integer", "required"=true, "description"="idEstatus Estudiante"},
     *      {"name"="idGrupo", "dataType"="integer", "required"=true, "description"="idGrupo Estudiante"},
     *      {"name"="idConvocatoria", "dataType"="integer", "required"=true, "description"="idPromocion Estudiante"},
     *      {"name"="idPromocion", "dataType"="integer", "required"=true, "description"="idPromocion Estudiante"},
     *      {"name"="idMatricula", "dataType"="integer", "required"=true, "description"="idMatricula Estudiante"},
     *      {"name"="idPeriodoActual", "dataType"="integer", "required"=true, "description"="idPeriodoActual Estudiante"},
     *      {"name"="idLgac", "dataType"="integer", "required"=true, "description"="idLgac Estudiante"},
     *      {"name"="idTutor", "dataType"="integer", "required"=true, "description"="idTutor Estudiante"},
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
     * @param int     $id      the Estudiante id
     *
     * @return Response
     *
     * @throws NotFoundHttpException when  not exist
     */
    public function putEstudianteAction(Request $request, $id)
    {
        try {
            if (!($convenio = $this->container->get('app.entity.handler')->get($id, self::NOMBRE_ENTIDAD))) {
                $statusCode = Codes::HTTP_CREATED;
                $convenio = $this->container->get('app.entity.handler')->post(
                    $request->request->all(),
                    self::NOMBRE_ENTIDAD
                );
            } else {
                $statusCode = Codes::HTTP_NO_CONTENT;
                $convenio = $this->container->get('app.entity.handler')->put(
                    $convenio,
                    $request->request->all(),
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
     * Actualiza un registro de Estudiantes existente.
     *
     * @ApiDoc(
     *   section = "Estudiante",
     *   description = "Actualiza un registro de Estudiantes existente.",
     *   parameters={
     *      {"name"="actividadActual", "dataType"="string", "required"=true, "description"="actividadActual Estudiante"},
     *      {"name"="numPeriodoActual", "dataType"="integer", "required"=false, "description"="numero de periodo actual Estudiante"},
     *      {"name"="exposicionMotivos", "dataType"="string", "required"=false, "description"="exposicionMotivos Estudiante"},
     *      {"name"="valido", "dataType"="boolean", "required"=true, "description"="valido Estudiante"},
     *      {"name"="terminos", "dataType"="boolean", "required"=false, "description"="termino Estudiante"},
     *      {"name"="terminosPlan", "dataType"="boolean", "required"=false, "description"="terminosPlan Estudiante"},
     *      {"name"="terminosPrograma", "dataType"="boolean", "required"=false, "description"="terminosPrograma Estudiante"},
     *      {"name"="idFolioSolicitud", "dataType"="integer", "required"=true, "description"="idFolioSolicitud Estudiante"},
     *      {"name"="idArchivoFotografia", "dataType"="integer", "required"=true, "description"="idArchivoFotografia Estudiante"},
     *      {"name"="idArchivoFirma", "dataType"="integer", "required"=true, "description"="idArchivoFirma Estudiante"},
     *      {"name"="idArchivoAutoriza", "dataType"="integer", "required"=true, "description"="idArchivoAutoriza Estudiante"},
     *      {"name"="idUsuario", "dataType"="integer", "required"=true, "description"="idUsuario Estudiante"},
     *      {"name"="idDatosPersonales", "dataType"="integer", "required"=true, "description"="idDatosPersonales Estudiante"},
     *      {"name"="idContactoEmergencia", "dataType"="integer", "required"=true, "description"="idContactoEmergencia Estudiante"},
     *      {"name"="idComplementaria", "dataType"="integer", "required"=true, "description"="idComplementaria Estudiante"},
     *      {"name"="idEstatus", "dataType"="integer", "required"=true, "description"="idEstatus Estudiante"},
     *      {"name"="idGrupo", "dataType"="integer", "required"=true, "description"="idGrupo Estudiante"},
     *      {"name"="idConvocatoria", "dataType"="integer", "required"=true, "description"="idPromocion Estudiante"},
     *      {"name"="idPromocion", "dataType"="integer", "required"=true, "description"="idPromocion Estudiante"},
     *      {"name"="idMatricula", "dataType"="integer", "required"=true, "description"="idMatricula Estudiante"},
     *      {"name"="idPeriodoActual", "dataType"="integer", "required"=true, "description"="idPeriodoActual Estudiante"},
     *      {"name"="idLgac", "dataType"="integer", "required"=true, "description"="idLgac Estudiante"},
     *      {"name"="idTutor", "dataType"="integer", "required"=true, "description"="idTutor Estudiante"},
     *   },
     *   statusCodes = {
     *     204 = "Codigo generado cuando la consulta actualiza un Registro",
     *     400 = "Codigo generado cuando la consulta responde con errores."
     *   }
     * )
     *
     *
     * @param Request $request the request object
     * @param int     $id      the Estudiante id
     *
     * @return Response
     *
     * @throws NotFoundHttpException when Estudiante not exist
     */
    public function patchEstudianteAction(Request $request, $id)
    {
        try {
            $convenio = $this->container->get('app.entity.handler')->patch(
                $this->getOr404($id),
                $request->request->all(),
                self::NOMBRE_ENTIDAD
            );
            $routeOptions = array(
                'id' => $convenio->getId(),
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
     * Elimina un registro de Estudiante existente.
     *
     * @ApiDoc(
     *   section = "Estudiante",
     *   description = "Elimina un registro de Estudiante existente.",
     *   statusCodes = {
     *     204 = "Codigo generado cuando la consulta actualiza un Registro",
     *     400 = "Codigo generado cuando la consulta responde con errores."
     *   }
     * )
     *
     *
     * @param int     $id      the Estudiante id
     *
     * @return Response
     *
     * @throws NotFoundHttpException when Estudiante not exist
     */
    public function deleteEstudianteAction($id)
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
     *   section = "Estudiante",
     *   description = "Genera un PDF de credencial de estudiante con el id de estudiantes",
     *   parameters={
     *      {"name"="fechaInicio", "dataType"="datetime", "required"=true, "description"="fecha inicio validez credencial"},
     *      {"name"="fechaFin", "dataType"="datetime", "required"=true, "description"="fecha fin validez credencial"},
     *      {"name"="ticket", "dataType"="string", "required"=true, "description"="ticket para descargar credencial"}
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
    public function getEstudianteCredencialPdfAction($id, Request $request)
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
             if(!Ticket::validar($request->getClientIp(), 'credencialpdf', $username, $ticket)){

                  return $response = $this->retornarErrorCode(Codes::HTTP_NOT_FOUND,  
                    "El ticket no es valido");
             }
        }catch(\Exception $e){
            return $response = $this->retornarErrorCode(Codes::HTTP_NOT_FOUND, 
                "El ticket no es valido");
        }

        //Closure que retorna un objeto response con codigo y mensaje de error
        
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

            if($programa->getIdArchivoCredencialFrontal()){
                $imagenFrente = $programa->getIdArchivoCredencialFrontal(); 
            }
            else{
                return $this->retornarErrorCode(Codes::HTTP_NOT_FOUND, 'No se ha definido el recurso fondo frontal del programa docente');
            }
            if($programa->getIdArchivoCredencialReversa()){
                $imagenReverso = $programa->getIdArchivoCredencialReversa();
            }
            else{
                return $this->retornarErrorCode(Codes::HTTP_NOT_FOUND, 'No se ha definido el recurso fondo reverso del programa docente');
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
        $pdf->Text(31.4, 27, $nombreCompletoEstudiante); //31.4, 26.5

        $pdf->SetFont($fontname, '', 7);
        $pdf->Text(31.4, 33, $programa);

        $pdf->SetFont($fontname, '', 7);
        $pdf->Text(6.4, 41, $alumno['promocion'].' PROMOCIÓN '.$alumno['periodo']);
        $pdf->Text(43.4, 41, 'MATRÍCULA: '.$alumno['matricula']);

        $pdf->AddPage();

        $pdf->Image($pathImagenReverso, 0, 0, 86, 54, 'JPG', '', '', true, 300, '', false, false, 0, false, false, true);
        $pdf->SetFont($fontname, 'B', 5);
        $pdf->Cell(0, 0, '', 0, 1, 'C', 0, '', 0);
        $pdf->Cell(0, 0, '', 0, 1, 'C', 0, '', 0);
        $pdf->Cell(0, 0, '', 0, 1, 'C', 0, '', 0);
        $pdf->Cell(0, 0, 'Sistema de Centros Públicos de Investigación CONACYT', 0, 1, 'C', 0, '', 0);
        $pdf->SetFont($fontname, '', 5);


        $portador = $sexo->getId() == 2 ? 'a la portadora' :  'al portador';

        $pdf->Cell(0, 0, 'Esta credencial acredita '.$portador.' como estudiante de la institucion,', 0, 1, 'C', 0, '', 0);
        $pdf->Cell(0, 0, 'el mal uso que haga de la misma será responsabilidad única de su titular.', 0, 1, 'C', 0, '', 0);
        $pdf->Cell(0, 0, 'Esta credencial es propiedad de El Colegio de San Luis, A.C.,', 0, 1, 'C', 0, '', 0);
        $pdf->Cell(0, 0, 'en caso de pérdida se hará un cargo por reposición', 0, 1, 'C', 0, '', 0);
        $pdf->SetFont($fontname, 'B', 5);
        $pdf->Cell(0, 0, 'Vigencia: '.$fechaInicio['month'].' '.$fechaInicio['year'].' - '.$fechaFin['month'].' '.$fechaFin['year'], 0, 1, 'C', 0, '', 0);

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
        $pdf->SetFont($fontname, '', 4);
        $pdf->Text(58, 31.5, 'Firma del Estudiante');

        $pdf->SetFont($fontname, 'B', 4);
        $nombreAlumno = mb_strtoupper($alumno['nombre'].' '.$alumno['apellidoPaterno'].' '.$alumno['apellidoMaterno'],'utf-8');
        $X = $obtenerX($nombreAlumno, 58, 0,'Firma del Estudiante');
        $pdf->Text($X, 33.5, $nombreAlumno);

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
        $nombreUsuarioAutoriza = mb_strtoupper($usuarioAutoriza->getNombreCompleto(), 'utf-8');
        $X = $obtenerX($nombreUsuarioAutoriza, 13, 0,'Firma Autorizada');
        $pdf->Text($X, 33.5, $nombreUsuarioAutoriza); //9.5 ,'MARTA MARTÍNEZ MARTÍNEZ'
        
        $pdf->SetFont($fontname, '', 4);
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
       

        $pdf->Text($obtenerX($direccionColsan) - 1, 39, $direccionColsan);  //5, originales: 13, 39
        $pdf->write1DBarcode($alumno['matricula'], 'C39', 22, 40, 45, 14, 0.4, $style, 'N');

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
     *   section = "Estudiante",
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
    public function getEstudiantePromedioCreditosAction($id)
    {
        $em = $this->getDoctrine()->getEntityManager();

        //Se buscan todas las materias inscritas del estudiante
        $query = $em->createQuery("SELECT emi.calificacionOrdinaria ordinaria, emi.calificacionRevision revision, m.creditos creditos 
                    FROM AppBundle\Entity\EstudianteMateriaImpartida emi 
                    JOIN emi.idMateriaImpartida mi 
                    JOIN mi.idMateria m 
                    WHERE emi.idEstudiante=".$id);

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

        $hoy = date('Y-m-d');
        // print_r($hoy);

        $fecha_fin_periodo    = $estudiante->getIdPeriodoActual()->getFinCurso();
        // print_r($fecha_fin_periodo->format('Y-m-d'));
        /*
        * Se actualiza condicion, anteriormente si solo tenia estatus 1006 y tenia creditos igual p mayor a 100 se actualizaba su
        * estatus a agresados. Se agrega una condicion para ferificar las fechas, esto en caso de que el alumnos este vigente.
         * y aun no sea necesario cambiar su estatus
        */

        if($porcentajeCreditos >= 100 && $estudiante->getIdEstatus()->getId() == 1006 &&
            date('Y-m-d') >= $fecha_fin_periodo->format('Y-m-d')){
            // echo('Cumple todas la validaciones');
            $idEstatus = $this->getEntidadOr404(1107, self::ESTATUS);
            $estudiante->setIdEstatus($idEstatus);
            $em->persist($estudiante);
            $em->flush();
        }

        $resultados = array();
        $resultados['promedioGeneral'] = round($promedioGeneral, 2);
        $resultados['creditosCursados'] = $sumaCreditos;
        $resultados['porcentajeCreditos'] = round($porcentajeCreditos, 2);
        $resultados['totalCreditos'] = $totalCreditos;
        $resultados['materiasCursadas'] = $contador;

        return $resultados;
    }

    /**
     * Crea registros de usuarios ldap de estudiantes de una promocion, agrega su correo y username con $id de promocion
     *
     * @ApiDoc(
     *   section = "Estudiante",
     *   description = "Crea usuarios ldap de estudiantes con $id de promocion",
     *   statusCodes = {
     *     201 = "Codigo generado cuando la consulta actualiza un Registro",
     *     404 = "Codigo generado cuando la consulta responde con errores.",
     *   }
     * )
     *
     *
     * @param int     $id      the Promociones id
     *
     * @return Response
     *
     * @throws NotFoundHttpException when Promociones not exist
     */
    public function getCrearUsuariosLdapAction($id)
    {
        //se verifica que exista la promocion
        $promocion = $this->getEntidadOr404($id, 'Promociones');
        if($promocion instanceof Response){
            return $promocion;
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
        $listaEstudiantes = $ejecutarQuery("SELECT e.id as idEstudiante,
                    u.id as idUsuario, 
                    m.matriculaCompleta as matricula
                    FROM AppBundle\Entity\Estudiantes e 
                    JOIN e.idMatricula m
                    JOIN e.idUsuario u
                    WHERE u.ldap = 0 AND e.idPromocion=:idPromocion", ['idPromocion'=>$id]);
        if(empty($listaEstudiantes)){
            return $this->retornarErrorCode(Codes::HTTP_NOT_FOUND, 
                "No existen estudiantes con la promocion ".$id);
        }

        $errorIdEstudiante = [];
        foreach ($listaEstudiantes as $estudiante) {

            $ejecutarQuery("UPDATE AppBundle\Entity\Usuarios u 
                    SET u.username=:username,
                    u.usernameCanonical=:username_canonical,
                    u.emailCanonical=:email_canonical,
                    u.email=:email,
                    u.ldap=1
                    WHERE u.id= :idUsuario", 
                    ['username' => $estudiante['matricula'],
                     'email' => strtolower($estudiante['matricula'])."@colsan.edu.mx", 
                     'username_canonical' => $estudiante['matricula'],
                     'email_canonical' => strtolower($estudiante['matricula'])."@colsan.edu.mx",
                     'idUsuario' => $estudiante['idUsuario']]);
            try{    

            $usuarioLdap = [];
            $usuarioLdap['idUsuario'] = $estudiante['idUsuario'];
            $usuarioLdap['username'] = $estudiante['matricula'];
            $usuarioLdap['email'] = strtolower($estudiante['matricula'])."@colsan.edu.mx";
    
            $usuarioLdap = $this->container->get('app.entity.handler')->post(
                    $usuarioLdap,
                    'UsuariosLdap'
                );

            if(empty($usuarioLdap)){
                $errorIdEstudiante[] = $estudiante['idEstudiante'];
            }

        } catch(\Exception $e){
                $errorIdEstudiante[] = $estudiante['idEstudiante'];
                
             }
        }

        return $response = new Response(
                json_encode(["code" => Codes::HTTP_CREATED, "message" => 'registros creados', 'estudiantesConErrores'=> $errorIdEstudiante]),
                Codes::HTTP_CREATED,
                array('content-type' => 'application/json')
                );        
    }


    /**
     * Obtiene un ticket para descargar una credencial con id de estudiante
     *
     * @ApiDoc(
     *   section = "Estudiante",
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
    public function postEstudianteCredencialPdfTicketAction($id, Request $request)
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
        $ticket = Ticket::generar($request->getClientIp(), "credencialpdf", $username);
    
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
     * Busca un registro de Estudiante o lanza una excepción 404.
     *
     * @param mixed $id
     *
     * @return Estudiantes
     *
     * @throws NotFoundHttpException
     */
    protected function getOr404($id)
    {
        if (!($convenio = $this->container->get('app.entity.handler')->get($id, self::NOMBRE_ENTIDAD))) {
            throw new NotFoundHttpException(sprintf('El recurso \'%s\' no fue encontrado.',$id));
        }
        return $convenio;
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
     *
     * Obtiene un registro la Inscripcion del Estudiante con un identificador($id)
     *
     * @ApiDoc(
     *   section = "Estudiante",
     *   description = "Obtiene un registro de un registro Estudiante con un identificador($id)",
     *   parameters={
     *      {"name"="formato", "dataType"="string", "required"=true, "description"="formato solicitado"},
     *      {"name"="comentarios", "dataType"="string", "required"=true, "description"="comentarios"},
     *   },
     *   statusCodes = {
     *     200 = "Codigo generado cuando la consulta fue correcta",
     *     404 = "Codigo generado cuando la consulta no encontrada registros"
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
    public function getEstudianteFormatoPdfAction($id,Request $request)
    {
        $resultadoPDF = '';
        $estudiante = $this->getOr404($id);
        if($estudiante){
            $urlBaseExport = $this->getUrlBaseUrlEntidad($request->getUri());
            $currentUrl = str_replace(strtolower(self::NOMBRE_ENTIDAD), 'exportarentidad', $urlBaseExport);
            $idEstudiante = '&id=' . $id;
            $entidad = '&entidad=' . self::NOMBRE_ENTIDAD;
            $token = '&ticket='.Ticket::generarExportar($request->getClientIp(),self::NOMBRE_ENTIDAD);
            $resultadoPDF = $currentUrl . 'exportarentidad=PDF' . $idEstudiante. $entidad . $token;

        }

        return $resultadoPDF;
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
        for($col = 'B'; $col !== 'I'; $col++) {
            $activeSheet->getColumnDimension($col)->setAutoSize(true);
        }
        
        $drawingobject->setPath('./img/formatos/logo.png');
        $drawingobject->setCoordinates('A1');
        $drawingobject->setWorksheet($activeSheet);
        
        $activeSheet->setCellValue('B1', 'Lista de estudiantes');
        $activeSheet->getStyle('B1')->applyFromArray($styleEncabezado);
        
        $i = 4;
        $activeSheet->getStyle('A'.$i.':H'.$i)->applyFromArray($styleHead);
        $activeSheet->setCellValue('A'.$i, 'Folio COLSAN');
        $activeSheet->setCellValue('B'.$i, 'Nombre');
        $activeSheet->setCellValue('C'.$i, 'Programa Docente');
        $activeSheet->setCellValue('D'.$i, 'Promoción');
        $activeSheet->setCellValue('E'.$i, 'País');
        $activeSheet->setCellValue('F'.$i, 'Correo');
        $activeSheet->setCellValue('G'.$i, 'Última actualización');
        $activeSheet->setCellValue('H'.$i, 'Solicitud de admisión');

        $i++;
        foreach ($listaElementos as $elemento) {
            $activeSheet->setCellValue('A'.$i, ($elemento->getIdFolioSolicitud()) ? $elemento->getFolioSolicitud() : '');
            $activeSheet->setCellValue('B'.$i, ($elemento->getIdDatosPersonales()) ? $elemento->getIdDatosPersonales()->getNombreCompletoApellidos() : '');
            $activeSheet->setCellValue('C'.$i, ($elemento->getIdPromocion()) ?
                $elemento->getIdPromocion()->getIdProgramaDocente()->getDescripcion() : '');
            $activeSheet->setCellValue('D'.$i, ($elemento->getIdPromocion()) ?
                $elemento->getIdPromocion()->getAbreviatura().'-'.$elemento->getIdPromocion()->getConsecutivo().'°' : '');
            $activeSheet->setCellValue('E'.$i, ($elemento->getIdDatosPersonales()) ?
                $elemento->getIdDatosPersonales()->getIdPaisOrigen()->getValor() : '');
            $activeSheet->setCellValue('F'.$i, ($elemento->getIdDatosPersonales()) ?
                $elemento->getIdDatosPersonales()->getEmail() : '');
            $activeSheet->setCellValue('G'.$i, $elemento->getUltimaActualizacion()->format('Y-m-d'));
            $activeSheet->setCellValue('H'.$i, ($elemento->getIdEstatus()) ? $elemento->getIdEstatus()->getValor() : '');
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


    public function exportPDF($listaElementos, $request){

                  $html = $this->renderView(
                'formatos/estudiantes.html.twig',
                array(
                    'estudiantes' => $listaElementos
                )
            ); 




            $pdf_filename = tempnam(sys_get_temp_dir(), "pdf");
        $pdf = new TCPDF('L', 'mm', 'Legal', true, 'UTF-8', false);

         $PDF_HEADER_LOGO = "../../../../../web/img/formatos/logo.png";//any image file. check correct path.
        $PDF_HEADER_LOGO_WIDTH = "45";
        $PDF_HEADER_TITLE = "Lista de estudiantes";
        $PDF_HEADER_STRING = "";


        $pdf->setHeaderFont(Array(PDF_FONT_NAME_MAIN, "right", "18"));
       $pdf->SetHeaderData($PDF_HEADER_LOGO, $PDF_HEADER_LOGO_WIDTH, $PDF_HEADER_TITLE, $PDF_HEADER_STRING,array(0,0,0),array(255,255,255));
        $pdf->SetHeaderMargin(10);


        $pdf->setCreator('COLSAN');
        $pdf->setPrintHeader(true);
        $pdf->setPrintFooter(false);
        $pdf->SetMargins(PDF_MARGIN_LEFT, 35, PDF_MARGIN_RIGHT);
        $pdf->SetAutoPageBreak(TRUE, 30);
        //$alumnosPorPagina = 11;
        //$listaElementos = array_chunk($listaElementos, $alumnosPorPagina, true);

           
                   
                 

        $pdf->AddPage();
        $pdf->writeHTMLCell($w = 270, $h = 0, $x = '', $y = 10, $html, $border = 0, $ln = 0, $fill = 0, $reseth = true, $align = '', $autopadding = true);

             
        
        $pdf->Output(str_replace('.tmp','.pdf',$pdf_filename),'FI');

        $response = new BinaryFileResponse(str_replace('.tmp','.pdf',$pdf_filename));
        $response->trustXSendfileTypeHeader();
        $response->headers->set('Content-Type', 'application/pdf');
        $response->headers->set('Content-Disposition','attachment; filename='.'Lista-'.self::NOMBRE_ENTIDAD.'.pdf');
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

    public function exportEntityPDF($estudiante, $request){
        $exportarPDFEntidad = 'PDF';

        $exportarArray = explode('api/v1', $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']);

        $pdf_filename = tempnam(sys_get_temp_dir(), "pdf");
        $pdf = new pdfHeaderFooter('L', 'mm', 'LETTER', true, 'UTF-8', false);
        $orientacionPagina = 'P';
        $widthP = 180;
        //InfoColsan
        $infoColsan = $this->container->get('app.entity.handler')->get(
            3, self::ENTIDAD_DATOS_INFORMACION_COLSAN);
        //Director docencia
        $urlBaseExport = $exportarArray[0] . 'api/v1/puestos';
        $parametros = 'idPuesto.id~1:IGUAL';
        $criterios = array();
        if ($parametros) {
            foreach (explode(',', $parametros) as $parametro) {
                $parametroArray = explode('~', $parametro);
                if (count($parametroArray) > 1) {
                    if (isset($criterios[$parametroArray[0]])) {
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
            ->all(self::ENTIDAD_PUESTOS, $urlBaseExport, 0, 0, $criterios, 0, $request->getClientIp(), array(), $exportarPDFEntidad);
        $director = null;
        if ($listaPuestos['lista'][0])
            $director = array_pop($listaPuestos['lista'])->getIdUsuario();
        //Coordinador
        $pathFirmaCoordinador = null;
        $coordinador = null;
        if ($estudiante->getIdPromocion() && $estudiante->getIdPromocion()->getIdProgramaDocente()) {
            $urlBaseExport = $exportarArray[0] . 'api/v1/usuariosroles';
            $parametros = 'idRol.id~2:IGUAL,idUsuario.idProgramaDocente.id~' .
                $estudiante->getIdPromocion()->getIdProgramaDocente()->getId(). ':IGUAL;AND';
            $criterios = array();
            if ($parametros) {
                foreach (explode(',', $parametros) as $parametro) {
                    $parametroArray = explode('~', $parametro);
                    if (count($parametroArray) > 1) {
                        if (isset($criterios[$parametroArray[0]])) {
                            array_push($criterios[$parametroArray[0]], $parametroArray[1]);
                        } else {
                            $criterios[$parametroArray[0]] = array($parametroArray[1]);
                        }
                    } else {
                        throw new BaseDatosException('el parametro no puede ir sin especificaciones');
                    }
                }
            }
            $listaUsrsRoles = $this->container->get('app.entity.handler')
                ->all(self::ENTIDAD_USUARIOS_ROLES, $urlBaseExport, 0, 0, $criterios, 0, $request->getClientIp(), array(), $exportarPDFEntidad);
            if ($listaUsrsRoles['lista'][0])
                $coordinador = array_pop($listaUsrsRoles['lista'])->getIdUsuario();
            if ($coordinador)
                if ($coordinador->getIdFirma()) {
                    $pathFirmaCoordinador = $this->container->get('app.entityfile.handler')->getPath(
                        $coordinador->getIdFirma());
                    if (!file_exists($pathFirmaCoordinador)) {
                        $pathFirmaCoordinador = null;
                    }
                }
        }

        //----------------------formato documentos entregados
        if ($request->get('formato') == 'DocumentosEntregados') {
            //EstudianteDocumentosEntregados
            $urlBaseExport = $exportarArray[0] . 'api/v1/estudiantedocumentoentregado';
            $parametros = 'idEstudiante.id~' . $estudiante->getId() . ':IGUAL';
            $criterios = array();
            if ($parametros) {
                foreach (explode(',', $parametros) as $parametro) {
                    $parametroArray = explode('~', $parametro);
                    if (count($parametroArray) > 1) {
                        if (isset($criterios[$parametroArray[0]])) {
                            array_push($criterios[$parametroArray[0]], $parametroArray[1]);
                        } else {
                            $criterios[$parametroArray[0]] = array($parametroArray[1]);
                        }
                    } else {
                        throw new BaseDatosException('el parametro no puede ir sin especificaciones');
                    }
                }
            }
            $estudianteDocumentos = $this->container->get('app.entity.handler')
                ->all(self::ENTIDAD_ESTUDIANTE_DOCUMENTO, $urlBaseExport, 0, 0, $criterios, 0, $request->getClientIp(), array(), $exportarPDFEntidad);

            $programa = strtoupper($estudiante->getIdPromocion()->getIdProgramaDocente()->getDescripcion());

            $html = $this->renderView(
                'formatos/insc_recep_docs_nuevo.html.twig',
                array(
                    'estudiante' => $estudiante,
                    'programa' => $programa,
                    'estudianteDocumentos' => $estudianteDocumentos['lista']
                )
            );

            $pdf->setPrintFooter(false);
        }
        //------------------------formatos dictamen aceptacion y dictamen no aceptacion
        if ($request->get('formato') == 'DictamenAceptacion' || $request->get('formato') == 'DictamenNoAceptacion') {
            if ($request->get('formato') == 'DictamenAceptacion')
                $formato = 'formatos/dictamen_aceptacion.html.twig';
            else
                $formato = 'formatos/dictamen_no_aceptacion.html.twig';
            $comentarios = $request->get('comentarios');

            $duracion = null;
            //PromocionesPeriodoEscolar
            $urlBaseExport = $exportarArray[0] . 'api/v1/promocionesperiodoescolar';
            $parametros = 'idPromocion.id~' . $estudiante->getIdPromocion()->getId() . ':IGUAL';
            $criterios = array();
            if ($parametros) {
                foreach (explode(',', $parametros) as $parametro) {
                    $parametroArray = explode('~', $parametro);
                    if (count($parametroArray) > 1) {
                        if (isset($criterios[$parametroArray[0]])) {
                            array_push($criterios[$parametroArray[0]], $parametroArray[1]);
                        } else {
                            $criterios[$parametroArray[0]] = array($parametroArray[1]);
                        }
                    } else {
                        throw new BaseDatosException('el parametro no puede ir sin especificaciones');
                    }
                }
            }
            $promocionesPeriodos = $this->container->get('app.entity.handler')
                ->all(self::ENTIDAD_PROMOCION_PERIODO, $urlBaseExport, 0, 0, $criterios, 0, $request->getClientIp(), array(), $exportarPDFEntidad);
            $numPromoPer = sizeof($promocionesPeriodos['lista']);

            $duracion = NumeroALetra::convertir($numPromoPer);

            if ($duracion == 'UNO '){
                $duracion = 'UN';
            }

            //var_dump($duracion);

            $gradoAcademico = null;
            $nombramientoProfesor = null;

            if($estudiante->getIdTutor()) {

                if (!empty($estudiante->getIdTutor()->getIdProfesor()->getIdGradoAcademico())) {
                $gradoAcademico = $estudiante -> getIdTutor() -> getIdProfesor() ->getIdGradoAcademico() -> getId();
                }

                switch($gradoAcademico){
                    case 1: //Doctorado
                    $nombramientoProfesor = $estudiante -> getIdTutor() -> getIdProfesor() ->getIdSexo()->getId()  ==  1 ? 'Dr.' :  'Dra.';
                    break;
                    case 2: //Maestria
                    $nombramientoProfesor = $estudiante -> getIdTutor() -> getIdProfesor() -> getIdSexo()->getId()  ==  1 ? 'Mtro.' :  'Mtra.';
                        case 4: //Licenciatura
                        $nombramientoProfesor = 'Lic.';
                    break;
                    default:
                    break;
                }

            }


            //$loquesea->$si;
            //EvaluacionAspirante
            $urlBaseExport = $exportarArray[0] . 'api/v1/evaluacionaspirantes';
            $parametros = 'idEstudiante.id~' . $estudiante->getId() . ':IGUAL,coordinador~true:IGUAL;AND';
            $criterios = array();
            if ($parametros) {
                foreach (explode(',', $parametros) as $parametro) {
                    $parametroArray = explode('~', $parametro);
                    if (count($parametroArray) > 1) {
                        if (isset($criterios[$parametroArray[0]])) {
                            array_push($criterios[$parametroArray[0]], $parametroArray[1]);
                        } else {
                            $criterios[$parametroArray[0]] = array($parametroArray[1]);
                        }
                    } else {
                        throw new BaseDatosException('el parametro no puede ir sin especificaciones');
                    }
                }
            }
            $listaEvaluacionAspirante = $this->container->get('app.entity.handler')
                ->all(self::ENTIDAD_EVALUACION_ASPIRANTE, $urlBaseExport, 0, 0, $criterios, 0, $request->getClientIp(), array(), $exportarPDFEntidad);
            $evaluacionAspirante = array_pop($listaEvaluacionAspirante['lista']);

            $pathFirmaDirector = null;
            if ($director)
                if ($director->getIdFirma()) {
                    $pathFirmaDirector = $this->container->get('app.entityfile.handler')->getPath(
                        $director->getIdFirma());
                    if (!file_exists($pathFirmaDirector)) {
                        $pathFirmaDirector = null;
                    }
                }

            $html = $this->renderView(
                $formato,
                array(
                    'estudiante' => $estudiante,
                    'duracion' => $duracion,
                    'infoColsan' => $infoColsan,
                    'director' => $director,
                    'firmaDirector' => $pathFirmaDirector,
                    'coordinador' => $coordinador,
                    'firmaCoordinador' => $pathFirmaCoordinador,
                    'comentarios' => $comentarios,
                    'evaluacionAspirante' => $evaluacionAspirante,
                    'nombramientoProfesor' => $nombramientoProfesor
                )
            );

            $footerHtml = $this->renderView(
                'formatos/footer_dictamen.html.twig',
                array(
                    'infoColsan' => $infoColsan
                )
            );

            $pdf->setFooterMargin(20);
            $pdf->setFooterData('',array(128,0,0),$footerHtml);
        }
        //------------------------formato solicitud admision
        if ($request->get('formato') == 'SolicitudAdmision') {
            //verificar foto
            $pathFoto = null;
            if ($estudiante->getIdUsuario()->getIdFoto()) {
                $pathFoto = $this->container->get('app.entityfile.handler')->getPath(
                    $estudiante->getIdUsuario()->getIdFoto());
                if (!file_exists($pathFoto)) {
                    $pathFoto = null;
                }
            }

            //obtener nivel estudios programa
            $nivelPrograma = null;
            if ($estudiante->getIdPromocion() && $estudiante->getIdPromocion()->getIdProgramaDocente()
                    && $estudiante->getIdPromocion()->getIdProgramaDocente()->getIdNivelEstudios()) {
                $nivelPrograma = $estudiante->getIdPromocion()->getIdProgramaDocente()->
                    getIdNivelEstudios()->getId();
            }

            //Direcciones
            $urlBaseExport = $exportarArray[0].'api/v1/direcciones';
            $parametros='idEstudiante.id~'.$estudiante->getId().':IGUAL';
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
                ->all(self::ENTIDAD_DIRECCIONES,$urlBaseExport, 0, 0, $criterios, 0, $request->getClientIp(), array(), $exportarPDFEntidad);
            $direccionActual = null;
            $direccionAlterna = null;
            foreach ($listaDirecciones['lista'] as $direccion) {
                if ($direccion->getIdTipo()) {
                    if ($direccion->getIdTipo()->getId() == 1) {
                        $direccionActual = $direccion;
                    }
                    if ($direccion->getIdTipo()->getId() == 2) {
                        $direccionAlterna = $direccion;
                    }
                }
            }

            //DatosAcademicos
            $urlBaseExport = $exportarArray[0].'api/v1/datosacademicos';
            $parametros='idEstudiante.id~'.$estudiante->getId().':IGUAL';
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
            $listaDatosAcademicos = $this->container->get('app.entity.handler')
                ->all(self::ENTIDAD_DATOS_ACADEMICOS,$urlBaseExport, 0, 0, $criterios, 0, $request->getClientIp(), array(), $exportarPDFEntidad);

            //IdiomasEstudiante
            $urlBaseExport = $exportarArray[0].'api/v1/idiomasestudiantes';
            $parametros='idEstudiante.id~'.$estudiante->getId().':IGUAL';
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
            $listaIdiomas = $this->container->get('app.entity.handler')
                ->all(self::ENTIDAD_IDIOMAS_ESTUDIANTE,$urlBaseExport, 0, 0, $criterios, 0, $request->getClientIp(), array(), $exportarPDFEntidad);

            //RecomendantesAcademicos
            $urlBaseExport = $exportarArray[0].'api/v1/recomendantesacademicos';
            $parametros='idEstudiante.id~'.$estudiante->getId().':IGUAL';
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
            $listaRecomendantes = $this->container->get('app.entity.handler')
                ->all(self::ENTIDAD_RECOMENDANTES_ACADEMICOS,$urlBaseExport, 0, 0, $criterios, 0, $request->getClientIp(), array(), $exportarPDFEntidad);

            //CatMediosDifusion
            $urlBaseExport = $exportarArray[0].'api/v1/mediosdifusion';
            $parametros='activo~true:IGUAL';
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
            $listaMediosDifusion = $this->container->get('app.entity.handler')
                ->all(self::ENTIDAD_CAT_MEDIOS_DIFUSION,$urlBaseExport, 0, 0, $criterios, 0, $request->getClientIp(), array(), $exportarPDFEntidad);
            $otroMedioDifusion = null;
            foreach ($listaMediosDifusion['lista'] as $medioDifusion) {
                if ($medioDifusion->getValor() == 'Otro') {
                    $otroMedioDifusion = $medioDifusion;
                }
            }
            $idxOtroMedio = array_search($otroMedioDifusion, $listaMediosDifusion['lista']);
            unset($listaMediosDifusion['lista'][$idxOtroMedio]);
            $medios1 = array_slice($listaMediosDifusion['lista'], 0, 4);
            $medios2 = array_slice($listaMediosDifusion['lista'], 4, 4);

            //DependientesEconomicos
            $urlBaseExport = $exportarArray[0].'api/v1/dependienteseconomicos';
            $parametros='idEstudiante.id~'.$estudiante->getId().':IGUAL';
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
            $listaDependientes = $this->container->get('app.entity.handler')
                ->all(self::ENTIDAD_DEPENDIENTES_ECONOMICOS,$urlBaseExport, 0, 0, $criterios, 0, $request->getClientIp(), array(), $exportarPDFEntidad);

            //Experiencia profesional - investigacion
            $urlBaseExport = $exportarArray[0].'api/v1/experienciasprofesionales';
            //investigacion
            $parametros='idEstudiante.id~'.$estudiante->getId().':IGUAL,idTipoExperiencia.id~2:IGUAL;AND';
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
            $listaExpInvestigacion = $this->container->get('app.entity.handler')
                ->all(self::ENTIDAD_EXPERIENCIA_PROFESIONAL,$urlBaseExport, 0, 0, $criterios, 0, $request->getClientIp(), array(), $exportarPDFEntidad);
            //profesional
            $parametros='idEstudiante.id~'.$estudiante->getId().':IGUAL,idTipoExperiencia.id~1:IGUAL;AND';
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
            $listaExpProfesional = $this->container->get('app.entity.handler')
                ->all(self::ENTIDAD_EXPERIENCIA_PROFESIONAL,$urlBaseExport, 0, 0, $criterios, 0, $request->getClientIp(), array(), $exportarPDFEntidad);

            $html = $this->renderView(
                'formatos/solicitud_admision.html.twig',
                array(
                    'estudiante' => $estudiante,
                    'foto' => $pathFoto,
                    'direccion' => $direccionActual,
                    'direccionAlterna' => $direccionAlterna,
                    'datosAcademicos' => $listaDatosAcademicos['lista'],
                    'idiomas' => $listaIdiomas['lista'],
                    'recomendantes' => $listaRecomendantes['lista'],
                    'mediosDifusion1' => $medios1,
                    'mediosDifusion2' => $medios2,
                    'otroMedio' => $otroMedioDifusion,
                    'nivelPrograma' => $nivelPrograma,
                    'dependientes' => $listaDependientes['lista'],
                    'expInvestigacion' => $listaExpInvestigacion['lista'],
                    'expProfesional' => $listaExpProfesional['lista']
                )
            );

            $footerHtml = '<span style="text-align: right;font-size: 8px;font-weight: bold;
                text-indent: 0px;">'.$pdf->getAliasNumPage().'
                </span><br><span style="text-align: justify;font-size: 8px;font-weight: bold;
                text-indent: 0px;">La informaci&oacute;n que contiene este documento forma parte 
                del sistema de datos personales bajo la responsabilidad de la Direcci&oacute;n de
                Docencia de El Colegio de San Luis, A.C. y queda protegida por la Ley de Transparencia
                y Acceso a la Informaci&oacute;n P&uacute;blica Gubernamental, con fundamento en lo
                que establecen los art&iacute;culos 13, 14 y 20 de la Ley y 26 y 37 de su Reglamento.
                </span>';

            $pdf->setPrintHeader(false);
            $pdf->setFooterMargin(20);
            $pdf->setFooterData('', array(128, 0, 0), $footerHtml);
        }
        //------------------------------formato asignacion tutor
        if ($request->get('formato') == 'AsignacionTutor') {

            $html = $this->renderView(
                'formatos/asignacion_tutor.html.twig',
                array(
                    'estudiante' => $estudiante,
                    'firmaCoordinador' => $pathFirmaCoordinador,
                    'coordinador' => $coordinador,
                    'director' => $director
                )
            );

            $footerHtml = $this->renderView(
                'formatos/footer_dictamen.html.twig',
                array(
                    'estudiante' => $estudiante,
                    'infoColsan' => $infoColsan
                )
            );

            $pdf->setPrintHeader(false);
            $pdf->setFooterMargin(20);
            $pdf->setFooterData('', array(128, 0, 0), $footerHtml);
        }
        //-------------------formato oficio comite tutorial
        if ($request->get('formato') == 'ComiteTutorial') {
            //ComiteTutorial
            $urlBaseExport = $exportarArray[0].'api/v1/comitestutoriales';
            $parametros='idEstudiante.id~'.$estudiante->getId().':IGUAL';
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
            $listaComitesTutoriales = $this->container->get('app.entity.handler')
                ->all(self::ENTIDAD_COMITE_TUTORIAL,$urlBaseExport, 0, 0, $criterios, 0, $request->getClientIp(), array(), $exportarPDFEntidad);
            $comiteTutorial = array_pop($listaComitesTutoriales['lista']);

            //MiembrosJurado
            /*$listaMiembrosJurado = $this->container->get('app.entity.handler')->
                getMiembrosJurado($comiteTutorial->getId());*/
            $urlBaseExport = $exportarArray[0].'api/v1/listamiembrosjurado';
            $parametros='idComiteTutorial.id~'.$comiteTutorial->getId().':IGUAL';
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
            $miembrosJurado = $this->container->get('app.entity.handler')
                ->all(self::ENTIDAD_MIEMBROS_JURADO,$urlBaseExport, 0, 0, $criterios, 0, $request->getClientIp(), array(), $exportarPDFEntidad);
            $jurado = array();
            foreach ($miembrosJurado['lista'] as $miembroJurado) {
                $jurado[$miembroJurado->getIdTipoJurado()->getId()] = $miembroJurado;
            }
            $listaMiembrosJurado = Array();
            if ($jurado[4])
                array_push($listaMiembrosJurado, $jurado[4]);
            if ($jurado[2])
                array_push($listaMiembrosJurado, $jurado[2]);
            if ($jurado[1])
                array_push($listaMiembrosJurado, $jurado[1]);
            if ($jurado[3])
                array_push($listaMiembrosJurado, $jurado[3]);
            if ($jurado[5])
                array_push($listaMiembrosJurado, $jurado[5]);


            //Codirector
            $urlBaseExport = $exportarArray[0].'api/v1/estudiantetutor';
            $parametros='idEstudiante.id~'.$estudiante->getId().':IGUAL,idTutor.idTipo.id~3:IGUAL;AND';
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
            $parametrosOrdenamiento = 'id:DESC';
            $ordenamiento = null;
            if($parametrosOrdenamiento){
                foreach (explode(',', $parametrosOrdenamiento) as $parametro) {
                    $parametroArray = explode(':', $parametro);
                    $ordenamiento[$parametroArray[0]] = (count($parametroArray) > 1)? $parametroArray[1] : 'ASC';
                }
            }
            $listaCodirectores = $this->container->get('app.entity.handler')
                ->all(self::ENTIDAD_ESTUDIANTE_TUTOR,$urlBaseExport, 0, 0, $criterios, $ordenamiento, $request->getClientIp(), array(), $exportarPDFEntidad);
            $codirector = null;
            if (sizeof($listaCodirectores['lista']) > 0)
                $codirector = array_pop($listaCodirectores['lista']);

            $html = $this->renderView(
                'formatos/oficio_comite_tutorial.html.twig',
                array(
                    'estudiante' => $estudiante,
                    'director' => $director,
                    'comiteTutorial' => $comiteTutorial,
                    'miembrosJurado' => $listaMiembrosJurado,
                    'coordinador' => $coordinador,
                    'firmaCoordinador' => $pathFirmaCoordinador,
                    'codirector' => $codirector
                )
            );

            $footerHtml = '<span style="font-size: 7px;color: #a41e22;text-align: center;">'.
                strtoupper($infoColsan->getVialidadPrincipal()).' &#35; '.$infoColsan->getNumeroExterior().
                ' '.strtoupper($infoColsan->getLocalidad()).' TEL: '.$infoColsan->getTelefono().
                ' FAX: EXT. '.$infoColsan->getExtencionFax().' '.($infoColsan->getIdEntidadFederativa() ?
                $infoColsan->getIdEntidadFederativa()->getValor() : '').', S.L.P.,'.
                'M&Eacute;XICO C.P. '.$infoColsan->getCodigoPostal().' A.P. 3-87'.
                '<br>'.$infoColsan->getPaginaWeb().'</span>';

            $pdf->setPrintHeader(false);
            $pdf->setFooterMargin(20);
            $pdf->setFooterData('', array(128, 0, 0), $footerHtml);
        }
        //------------------formato kardex
        if ($request->get('formato') == 'Kardex' || $request->get('formato') == 'Certificado') {
            if ($request->get('formato') == 'Kardex')
                $formato = 'kardex.html.twig';
            else
                $formato = 'certificado.html.twig';

            // estatus del estudiante
            $idEstatusEstudiante = $estudiante->getIdEstatus()->getId();
            //obtener lista de materias
            $urlBaseExport = $exportarArray[0].'api/v1/listaestudiantemateriaimpartida';

            // si el estudiante es egresado, titulado o baja se indica que busque todas las materias
            if ($idEstatusEstudiante == 1106 || $idEstatusEstudiante == 1107 || $idEstatusEstudiante == 1105 ) {
                $parametros='idEstudiante.id~'.$estudiante->getId().':IGUAL';
            } else { //lo contrario busca todas las materias de un semestre anterior
                $parametros='idEstudiante.id~'.$estudiante->getId().':IGUAL'.
                    ',idMateriaImpartida.idPeriodoEscolar~'.$estudiante->getIdPeriodoActual()->getId().':MENOR';
            }
            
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
            $parametrosOrdenamiento='id:ASC';
            $ordenamiento = null;
            if($parametrosOrdenamiento){
                foreach (explode(',', $parametrosOrdenamiento) as $parametro) {
                    $parametroArray = explode(':', $parametro);
                    $ordenamiento[$parametroArray[0]] = (count($parametroArray) > 1)? $parametroArray[1] : 'ASC';
                }
            }
            $listaEstudianteMateria = $this->container->get('app.entity.handler')
                ->all(self::ENTIDAD_ESTUDIANTE_MATERIA_IMPARTIDA,$urlBaseExport, 0, 0, $criterios, $ordenamiento, $request->getClientIp(), array(), $exportarPDFEntidad);
            $periodo = null;
            if (sizeof($listaEstudianteMateria['lista']) > 0) {
                $periodo = $listaEstudianteMateria['lista'][0]->getIdMateriaImpartida()->getNumeroPeriodo();
            }
            $materiasPeriodos = Array();
            $matPer = Array();

            //promedio y creditos
            $sumaCreditos = 0;
            $sumaCalificaciones = 0;
            $contador = 0;
            $tieneCalRevision = false;
            //Se revisan las materias inscritas del estudiante que tengan calificacion de revision o ordinaria
            foreach ($listaEstudianteMateria['lista'] as $emi) {
                if ($emi->getCalificacionRevision() or $emi->getCalificacionRevision() === 0) {
                  $sumaCalificaciones +=  $emi->getCalificacionRevision();
                  $sumaCreditos += $emi->getIdMateriaImpartida()->getIdMateria()->getCreditos();
                  $contador += 1;
                  $tieneCalRevision = true;
                }
                else{
                    //Suma solo si existe un registro de su calificacion ordinaria
                    if ($emi->getCalificacionOrdinaria() or $emi->getCalificacionOrdinaria() === 0) {
                     $sumaCalificaciones +=  $emi->getCalificacionOrdinaria();
                     $sumaCreditos += $emi->getIdMateriaImpartida()->getIdMateria()->getCreditos();
                     $contador += 1;
                    }
                }
                //agrupar materias por periodo para mostrar en formato
                if ($emi->getIdMateriaImpartida()->getNumeroPeriodo() != $periodo) {
                    ksort($matPer);
                    if(array_key_exists($periodo, $materiasPeriodos)){
                        $materiasPeriodos[$periodo] = array_merge($materiasPeriodos[$periodo], $matPer);
                        ksort($materiasPeriodos[$periodo]);
                    }else{
                        $materiasPeriodos[$periodo] = $matPer;
                    }
                    $periodo = $emi->getIdMateriaImpartida()->getNumeroPeriodo();
                    $matPer = Array();
                }
                $matPer[$emi->getIdMateriaImpartida()->getIdMateria()->getClave()] = $emi;
            }
            ksort($matPer);
            if(array_key_exists($periodo, $materiasPeriodos)){
                        $materiasPeriodos[$periodo] = array_merge($materiasPeriodos[$periodo], $matPer);
                        ksort($materiasPeriodos[$periodo]);
            }else{
                        $materiasPeriodos[$periodo] = $matPer;
            }
            ksort($materiasPeriodos);
            //Se obtiene el total de creditos de Plan de Estudios
            $totalCreditos = $estudiante->getIdPromocion()->getIdPlanEstudios()->getTotalCreditos();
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
           // $porcentajeCreditos = round($porcentajeCreditos, 2);
            if($porcentajeCreditos > 100){
                $porcentajeCreditos = 100;
            }

            $pathFoto = null;
            if ($request->get('formato') == 'Certificado') {
                if ($estudiante->getIdUsuario()->getIdFoto()) {
                    $pathFoto = $this->container->get('app.entityfile.handler')->getPath(
                        $estudiante->getIdUsuario()->getIdFoto());
                    if (!file_exists($pathFoto)) {
                        $pathFoto = null;
                    }
                }
            }
            
            if ($request->get('formato') == 'Kardex')
                $arreglo = array(
                    'estudiante' => $estudiante,
                    'promedioGeneral' => round($promedioGeneral, 2),
                    'creditosCursados' => $sumaCreditos,
                    'porcentajeCreditos' => round($porcentajeCreditos),
                    'materiasPeriodos' => $materiasPeriodos,
                    'tieneCalRevision' => $tieneCalRevision
                );
            else
                $arreglo = array(
                    'estudiante' => $estudiante,
                    'promedioGeneral' => round($promedioGeneral, 0),
                    'materiasPeriodos' => $materiasPeriodos,
                    'foto' => $pathFoto,
                    'director' => $director
                );

            $html = $this->renderView(
              'formatos/'.$formato,
            $arreglo
            );

            $pdf->setPrintHeader(false);
            $pdf->setPrintFooter(false);
        }
        if ($request->get('formato') == 'ConstanciaTerminacionEstudios') {
            
            $orientacionPagina = 'L';
            $widthP = 250;

            $formato = 'constancia_terminacion_estudios.html.twig';

            if ($estudiante->getIdUsuario()->getIdFoto()) {
                    $pathFoto = $this->container->get('app.entityfile.handler')->getPath(
                        $estudiante->getIdUsuario()->getIdFoto());
                    if (!file_exists($pathFoto)) {
                        $pathFoto = null;
                    }
            }
            $nombreEstudiante = $estudiante->getIdDatosPersonales()->getPrimerApellido().
                    ' '.$estudiante->getIdDatosPersonales()->getSegundoApellido().' '.$estudiante->getIdDatosPersonales()->getNombre();
            
            //estudiante.fechaAsignacion.format('Y-m-d')
            $fechaConstancia = new DateTime();
            $arreglo = array(
                    'estudiante' => $estudiante,
                    'nombreEstudiante' => $nombreEstudiante,
                    'promocion' => $estudiante->getIdPromocion(),
                    'fechaConstancia' => $fechaConstancia,
                    'programaDocente' => $estudiante->getIdPromocion()->getIdProgramaDocente()->getDescripcion(),
                    'colorProgramaDocente' => $estudiante->getIdPromocion()->getIdProgramaDocente()->getColorRgb(),
                    'pathFoto' => $pathFoto,
                    'director' => $director
                );

            $html = $this->renderView(
              'formatos/'.$formato,
            $arreglo
            );

            $pdf->setPrintHeader(false);
            $pdf->setPrintFooter(false);
            $pdf->SetAutoPageBreak(false, PDF_MARGIN_BOTTOM);
        }
        //------------------formato horario
        if ($request->get('formato') == 'Horario') {
            //obtener lista de EstudianteMateriaImpartida
            $urlBaseExport = $exportarArray[0].'api/v1/listaestudiantemateriaimpartida';
            $parametros='idEstudiante.id~'.$estudiante->getId().':IGUAL,idMateriaImpartida.idPeriodoEscolar.id~'.
                $estudiante->getIdPeriodoActual()->getId().':IGUAL;AND';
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
            $listaEstudianteMateria = $this->container->get('app.entity.handler')
                ->all(self::ENTIDAD_ESTUDIANTE_MATERIA_IMPARTIDA,$urlBaseExport, 0, 0, $criterios, 0, $request->getClientIp(), array(), $exportarPDFEntidad);

            //obtener lista de profesores titulares
            $urlBaseExport = $exportarArray[0].'api/v1/listaprofesoresmaterias';
            $profesoresTitulares = new Map();
            foreach ($listaEstudianteMateria['lista'] as $estudianteMateria) {
                $parametros='idMateriaImpartida.id~'.$estudianteMateria->getIdMateriaImpartida()->getId().
                    ':IGUAL,titular~true:IGUAL;AND';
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
                $listaProfesorMateria = $this->container->get('app.entity.handler')
                    ->all(self::ENTIDAD_PROFESOR_MATERIA,$urlBaseExport, 0, 0, $criterios, 0, $request->getClientIp(), array(), $exportarPDFEntidad);
                if (sizeof($listaProfesorMateria['lista']) > 0)
                    $profesoresTitulares->set($estudianteMateria->getIdMateriaImpartida()->getId(),
                        array_pop($listaProfesorMateria['lista'])->getIdProfesor()->getNombreCompleto());
            }

            $html = $this->renderView(
                'formatos/horario.html.twig',
                array(
                    'estudiante' => $estudiante,
                    'listaMaterias' => $listaEstudianteMateria['lista'],
                    'profesoresTitulares' => $profesoresTitulares
                )
            );

            $pdf->setPrintHeader(false);
            $pdf->setPrintFooter(false);
            $orientacionPagina = 'L';
            $widthP = 270;
        }


        $pdf->SetFillColor(255, 255, 200);


        $pdf->setCreator('COLSAN');
        $pdf->setPrintHeader(false);
        $pdf->SetMargins(PDF_MARGIN_LEFT, PDF_MARGIN_TOP, PDF_MARGIN_RIGHT);
        $pdf->SetAutoPageBreak(TRUE, 30);
        $pdf->AddPage($orientacionPagina,'Letter');
        
        $fontname = 'helvetica'; //georgia
        $pdf->SetFont($fontname, '', 12);
        $pdf->writeHTMLCell($w = $widthP, $h = 0, $x = '', $y = 10, $html, $border = 0, $ln = 0, $fill = 0, $reseth = true, $align = '', $autopadding = true);
        $pdf->SetFont($fontname, 'B', 8);
        // $pdf->SetAutoPageBreak(false, PDF_MARGIN_BOTTOM);
        //$pdf->Text(10, 275, "ESTE DOCUMENTO NO REQUIERE TRÁMITES DE LEGALIZACIÓN DE CONFORMIDAD CON LO ESTABLECIDO EN EL ARTÍCULO 52 DE LA");
        //$pdf->Text(10, 278, "LEY DE CIENCIA Y TECNOLOGÍA.");
        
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

    private function replaceUsername($username){
            if(strpos($username, '@')){
                $username = explode('@', $username)[0];
            }
           // $username = str_replace(array('@', '.', '_'),"a",$username);
         return $username;
    }
}

