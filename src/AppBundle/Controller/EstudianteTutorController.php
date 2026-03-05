<?php
/**
 * Created by Joe Third.
 * User: joe
 * Date: 29/03/2016
 * Time: 11:29 AM
 */

namespace AppBundle\Controller;

use AppBundle\Entity\EstudianteTutor;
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
use JMS\Serializer\SerializationContext;
use JMS\Serializer\SerializerBuilder;
use AppBundle\Util\Ticket;

class EstudianteTutorController extends FOSRestController
{
    const NOMBRE_ENTIDAD = 'EstudianteTutor';
    const PROMOCIONES = 'Promociones';
    /**
     * Lista todas las listas EstudianteTutor.
     *
     * @ApiDoc(
     *   section = "EstudianteTutor",
     *   description = "Lista todas las listas EstudianteTutor.",
     *   statusCodes = {
     *     200 = "Codigo generado cuando la consulta fue correcta",
     *   }
     * )
     *
     * @Annotations\QueryParam(name="pagina", requirements="d+", nullable=true, description="Pagina desde la cual comienza la lista de EstudianteTutor")
     * @Annotations\QueryParam(name="limit", requirements="d+", nullable=true, description="Cuantos registros debe regresar por pagina")
     * @Annotations\QueryParam(name="criterios", nullable=true, description="Criterios de busqueda(campo~valor:IGUAL,campo2~valor:LIKE)")
     * @Annotations\QueryParam(name="ordenamiento", nullable=true, description="Criterios de ordenamiento(campo:ASC,campo2:DESC)")
     *
     * @param Request $request      the request object
     *
     * @return array
     */
    public function getEstudianteTutorAction(Request $request)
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
     * Obtiene un registro de un EstudianteTutor,
     *
     * @ApiDoc(
     *   section = "EstudianteTutor",
     *   description = "Obtiene un registro de un registro EstudianteTutor con un identificador($id)",
     *   output = "AppBundle\Entity\EstudianteTutor",
     *   statusCodes = {
     *     200 = "Codigo generado cuando la consulta fue correcta",
     *     404 = "Codigo generado cuando la consulta no encontrada registros"
     *   }
     * )
     *
     *
     * @param int $id Identificador del EstudianteTutor
     *
     * @return Response
     *
     * @throws NotFoundHttpException cuando no existe el registro
     */
    public function getEntidadEstudianteTutorAction($id)
    {
        $estudianteTutor = $this->getOr404($id);
        $serializer = SerializerBuilder::create()->build();
        $jsonContent = $serializer->serialize($estudianteTutor, 'json', SerializationContext::create()->enableMaxDepthChecks());
        return json_decode($jsonContent, true);
    }

    /**
     * Crea una lista EstudianteTutor con el nombre ingresado
     *
     * @ApiDoc(
     *   section = "EstudianteTutor",
     *   description = "Crea una lista EstudianteTutor con el nombre ingresado.",
     *   parameters={
     *      {"name"="idEstudiante", "dataType"="integer", "required"=true, "description"="idEstudiante"},
     *      {"name"="idTutor", "dataType"="integer", "required"=true, "description"="idTutor"},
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
    public function postEstudianteTutorAction(Request $request)
    {
        try {
            $newEstudianteTutor = $this->container->get('app.entity.handler')->post(
                $request->request->all(),
                self::NOMBRE_ENTIDAD
            );
            $routeOptions = array(
                    'id' => $newEstudianteTutor->getId(),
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
     * Actualiza una lista EstudianteTutor existente o Crea una lista EstudianteTutor con la informacion proporcionada.
     *
     * @ApiDoc(
     *   section = "EstudianteTutor",
     *   description = "Actualiza una lista EstudianteTutor existente o Crea una lista EstudianteTutor con la informacion proporcionada.",
     *   parameters={
     *      {"name"="idEstudiante", "dataType"="integer", "required"=true, "description"="idEstudiante"},
     *      {"name"="idTutor", "dataType"="integer", "required"=true, "description"="idTutor"},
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
     * @param int     $id      the EstudianteTutor id
     *
     * @return Response
     *
     * @throws NotFoundHttpException when  not exist
     */
    public function putEstudianteTutorAction(Request $request, $id)
    {
        try {
            if (!($estudianteTutor = $this->container->get('app.entity.handler')->get($id, self::NOMBRE_ENTIDAD))) {
                $statusCode = Codes::HTTP_CREATED;
                $estudianteTutor = $this->container->get('app.entity.handler')->post(
                    $request->request->all(),
                    self::NOMBRE_ENTIDAD
                );
            } else {
                $statusCode = Codes::HTTP_NO_CONTENT;
                $estudianteTutor = $this->container->get('app.entity.handler')->put(
                    $estudianteTutor,
                    $request->request->all(),
                    self::NOMBRE_ENTIDAD
                );
            }
            $routeOptions = array(
                'id' => $estudianteTutor->getId(),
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
     * Actualiza una lista EstudianteTutor existente con la informacion proporcionada.
     *
     * @ApiDoc(
     *   section = "EstudianteTutor",
     *   description = "Actualiza una lista EstudianteTutor existente con la informacion proporcionada.",
     *   parameters={
     *      {"name"="idEstudiante", "dataType"="integer", "required"=true, "description"="idEstudiante"},
     *      {"name"="idTutor", "dataType"="integer", "required"=true, "description"="idTutor"},
     *   },
     *   statusCodes = {
     *     204 = "Codigo generado cuando la consulta actualiza un Registro",
     *     400 = "Codigo generado cuando la consulta responde con errores."
     *   }
     * )
     *
     *
     * @param Request $request the request object
     * @param int     $id      the EstudianteTutor id
     *
     * @return Response
     *
     * @throws NotFoundHttpException when EstudianteTutor not exist
     */
    public function patchEstudianteTutorAction(Request $request, $id)
    {
        try {
            $estudianteTutor = $this->container->get('app.entity.handler')->patch(
                $this->getOr404($id),
                $request->request->all(),
                self::NOMBRE_ENTIDAD
            );
            $routeOptions = array(
                'id' => $estudianteTutor->getId(),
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
     * Elimina una lista EstudianteTutor existente.
     *
     * @ApiDoc(
     *   section = "EstudianteTutor",
     *   description = "Elimina una lista EstudianteTutor existente",
     *   statusCodes = {
     *     204 = "Codigo generado cuando la consulta actualiza un Registro",
     *     400 = "Codigo generado cuando la consulta responde con errores."
     *   }
     * )
     *
     *
     * @param int     $id      the EstudianteTutor id
     *
     * @return Response
     *
     * @throws NotFoundHttpException when EstudianteTutor not exist
     */
    public function deleteEstudianteTutorAction($id)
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
     * Busca un registro EstudianteTutor o lanza una excepci�n 404.
     *
     * @param mixed $id
     *
     * @return EstudianteTutor
     *
     * @throws NotFoundHttpException
     */
    protected function getOr404($id)
{
    if (!($estudianteTutor = $this->container->get('app.entity.handler')->get($id, self::NOMBRE_ENTIDAD))) {
        throw new NotFoundHttpException(sprintf('El recurso \'%s\' no fue encontrado.',$id));
    }
    return $estudianteTutor;
}

    /**
     *
     * Obtiene el pdf del acta de lista de trabajos a con un identificador($id)
     *
     * @ApiDoc(
     *   section = "EstudianteTutor",
     *   description = "Obtiene un pdf con id de promociones",
     *   parameters={
     *      {"name"="idPromocion", "dataType"="integer", "required"=true, "description"="id de la promocion"}
     *   },
     *   statusCodes = {
     *     200 = "Codigo generado cuando la consulta fue correcta",
     *     404 = "Codigo generado cuando la consulta no encontrada registros"
     *   }
     * )
     *
     *
     *
     * @return Response
     *
     * @throws NotFoundHttpException cuando no existe el registro
     */
    public function getEstudianteTutorFormatoListaTrabajosAction(Request $request)
    {
        $idPromocion = $request->query->get('idPromocion');
        $promocion = $this->getEntidadOr404($idPromocion, self::PROMOCIONES);
        
        if($promocion){
            $urlBaseExport = $this->getUrlBaseUrlEntidad($request->getUri());
            $currentUrl = str_replace(strtolower(self::NOMBRE_ENTIDAD), 'exportarentidad', $urlBaseExport);
            $idConvenio = '&id=1';
            $entidad = '&entidad=' . self::NOMBRE_ENTIDAD;
            $token = '&ticket='.Ticket::generarExportar($request->getClientIp(),self::NOMBRE_ENTIDAD);
            $formato = '&formato=formatoTutorias';
            $promocion = '&promocion='.$idPromocion;
            $resultadoPDF = $currentUrl . 'exportarentidad=PDF' .$formato.$promocion.$idConvenio. $entidad . $token;
        }

        return $resultadoPDF;
    }

    /**
     *
     * Obtiene el pdf del acta de lista de trabajos en excel a con un identificador($id)
     *
     * @ApiDoc(
     *   section = "EstudianteTutor",
     *   description = "Obtiene un pdf con id de promociones",
     *   parameters={
     *      {"name"="idPromocion", "dataType"="integer", "required"=true, "description"="id de la promocion"}
     *   },
     *   statusCodes = {
     *     200 = "Codigo generado cuando la consulta fue correcta",
     *     404 = "Codigo generado cuando la consulta no encontrada registros"
     *   }
     * )
     *
     *
     *
     * @return Response
     *
     * @throws NotFoundHttpException cuando no existe el registro
     */
    public function getEstudianteTutorFormatoListaTrabajosExcelAction(Request $request)
    {
        $idPromocion = $request->query->get('idPromocion');
        $promocion = $this->getEntidadOr404($idPromocion, self::PROMOCIONES);
        
        if($promocion){
            $urlBaseExport = $this->getUrlBaseUrlEntidad($request->getUri());
            $currentUrl = str_replace(strtolower(self::NOMBRE_ENTIDAD), 'exportarentidad', $urlBaseExport);
            $idConvenio = '&id=1';
            $entidad = '&entidad=' . self::NOMBRE_ENTIDAD;
            $token = '&ticket='.Ticket::generarExportar($request->getClientIp(),self::NOMBRE_ENTIDAD);
            $formato = '&formato=formatoTutorias';
            $promocion = '&promocion='.$idPromocion;
            $resultadoPDF = $currentUrl . 'exportarentidad=EXCEL' .$formato.$promocion.$idConvenio. $entidad . $token;
        }

        return $resultadoPDF;
    }

    public function exportPDF($listaElementos, $request){
        
        $html = $this->renderView(
            'formatos/lista_trabajos_estudiante_tutor.html.twig',
            array(
                'estudianteTutores' => $listaElementos
            )
        );

        $pdf_filename = tempnam(sys_get_temp_dir(), "pdf");
        $pdf = new TCPDF('L', 'mm', 'LETTER', true, 'UTF-8', false);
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
        $activeSheet->setCellValue('A1', 'Promoción');
        $activeSheet->setCellValue('B1', 'Programa docente');
        $activeSheet->setCellValue('C1', 'Tramite');
        $activeSheet->setCellValue('D1', 'Descripción');
        $activeSheet->setCellValue('E1', 'Fecha registro');
        $activeSheet->setCellValue('F1', 'Fecha resolucion de dictamen');
        $activeSheet->setCellValue('G1', 'vigencia');

        $i = 2;
        foreach ($listaElementos as $elemento) {
            $activeSheet->setCellValue('A'.$i, ($elemento->getIdPromocion()) ? $elemento->getIdPromocion()->getAbreviatura() : '');
            $activeSheet->setCellValue('B'.$i, ($elemento->getIdProgramaDocente()) ? $elemento->getIdProgramaDocente()->getAbreviatura() : '');
            $activeSheet->setCellValue('C'.$i, $elemento->getTramite());
            $activeSheet->setCellValue('D'.$i, $elemento->getDescripcion());
            $activeSheet->setCellValue('E'.$i, $elemento->getFechaRegistro()->format('Y-m-d H:i'));
            $activeSheet->setCellValue('F'.$i, $elemento->getFechaResolucionDictamen()->format('Y-m-d H:i'));
            $activeSheet->setCellValue('G'.$i, $elemento->getVigencia());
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

    public function exportEntityPDF($estudianteTutor, $request){
        
        $pdf_filename = tempnam(sys_get_temp_dir(), "pdf");
        $pdf = new TCPDF('L', 'mm', 'Letter', true, 'UTF-8', false);
        $pdf->SetFillColor(255, 255, 200);

        $pdf->setCreator('COLSAN');
        $pdf->setPrintHeader(false);
        $pdf->setPrintFooter(false);
        $pdf->SetMargins(PDF_MARGIN_LEFT, PDF_MARGIN_TOP, PDF_MARGIN_RIGHT);
        $pdf->SetAutoPageBreak(FALSE, PDF_MARGIN_BOTTOM);

        if ($request->get('formato') == 'formatoTutorias') {
            $idPromocion = $request->get('promocion');
            $promocion = $this->container->get('app.entity.handler')->get($idPromocion, self::PROMOCIONES);
            $em = $this->getDoctrine()->getEntityManager();
            
            $query = $em->createQuery("SELECT dp.nombre as nombreEstudiante, dp.primerApellido as apellidoPaterno,
                    dp.segundoApellido as apellidoMaterno, t.nombreTrabajo as nombreTrabajo,
                    t.fechaAsignacion as fechaAsignacion, IDENTITY(t.idTipo) as tipoTutor,
                    IDENTITY(prof.idGradoAcademico) as idGradoAcademico, IDENTITY(prof.idSexo) as idSexo,
                    prof.nombre as nombreProfesor, prof.primerApellido as primerApellidoProfesor,
                    prof.segundoApellido as segundoApellidoProfesor
                    FROM 
                    AppBundle\Entity\EstudianteTutor AS estt, 
                    AppBundle\Entity\Estudiantes as es, 
                    AppBundle\Entity\DatosPersonales AS dp, 
                    AppBundle\Entity\Tutores as t,
                    AppBundle\Entity\Profesores  as prof, 
                    AppBundle\Entity\Promociones as prom
                    WHERE
                    estt.idEstudiante = es.id and
                    estt.idTutor = t.id and
                    es.idDatosPersonales = dp.id and
                    t.idProfesor = prof.id and
                    es.idPromocion = prom.id and
                    (es.idEstatus = 1006 or es.idEstatus = 1107) and
                    prom.id = ".$idPromocion." and(
                    estt.id in (select max(est_t.id) 
                                    FROM 
                                    AppBundle\Entity\EstudianteTutor AS est_t, 
                                    AppBundle\Entity\Tutores as tut
                                    WHERE est_t.idTutor = tut.id and
                                    (tut.idTipo = 1 or tut.idTipo = 2)
                                    group by est_t.idEstudiante) )".
                    "order by dp.primerApellido asc, dp.segundoApellido asc, dp.nombre asc");        

            $listaEstudiantesQuery = $query->getResult();
            $orientacion = 'P';
            $width = 180;

            $listaEstudiante = array();
            foreach ($listaEstudiantesQuery as $estudiante) {
                        $listaEstudiante[$estudiante['apellidoPaterno'].' '.$estudiante['apellidoMaterno'].' '.$estudiante['nombreEstudiante']] =
                        $estudiante;
            }

            // Segunda consulta para obtener los codirectores
            // de los alumnos

            $emCodirector = $this->getDoctrine()->getEntityManager();
            
            $query = $emCodirector->createQuery("SELECT dp.nombre as nombreEstudiante, dp.primerApellido as apellidoPaterno,
                    dp.segundoApellido as apellidoMaterno, t.nombreTrabajo as nombreTrabajo,
                    t.fechaAsignacion as fechaAsignacion, IDENTITY(t.idTipo) as tipoTutor,
                    IDENTITY(prof.idGradoAcademico) as idGradoAcademico, IDENTITY(prof.idSexo) as idSexo,
                    prof.nombre as nombreProfesor, prof.primerApellido as primerApellidoProfesor,
                    prof.segundoApellido as segundoApellidoProfesor
                    FROM 
                    AppBundle\Entity\EstudianteTutor AS estt, 
                    AppBundle\Entity\Estudiantes as es, 
                    AppBundle\Entity\DatosPersonales AS dp, 
                    AppBundle\Entity\Tutores as t,
                    AppBundle\Entity\Profesores  as prof, 
                    AppBundle\Entity\Promociones as prom
                    WHERE
                    estt.idEstudiante = es.id and
                    estt.idTutor = t.id and
                    es.idDatosPersonales = dp.id and
                    t.idProfesor = prof.id and
                    es.idPromocion = prom.id and
                    (es.idEstatus = 1006 or es.idEstatus = 1107) and
                    prom.id = ".$idPromocion."and(
                    estt.id in (select max(est_t.id) 
                                    FROM 
                                    AppBundle\Entity\EstudianteTutor AS est_t, 
                                    AppBundle\Entity\Tutores as tut
                                    WHERE est_t.idTutor = tut.id and
                                    (tut.idTipo = 3)
                                    group by est_t.idEstudiante) )".
                    "order by dp.primerApellido asc, dp.segundoApellido asc, dp.nombre asc");        

            $listaEstudiantesCodirectorQuery = $query->getResult();
            // fin de la segunda consulta para obtener
            // los codirectores de los alumnos

            $orientacion = 'P';
            $width = 180;

            $listaEstudianteCoDir = array();
            foreach ($listaEstudiantesCodirectorQuery as $estudiante) {
                         $listaEstudianteCoDir[$estudiante['apellidoPaterno'].' '.$estudiante['apellidoMaterno'].' '.$estudiante['nombreEstudiante']] =
                         $estudiante;
             }

            $htmlTwig = 'formatos/lista_trabajos_estudiante_tutor.html.twig';

            $orientacion = 'L';
            $width = 225;
            $imprimirTitulo = true;
            $alumnosPorPagina = 5;


            $listaEstudiante = array_chunk($listaEstudiante, $alumnosPorPagina, true);

            $arrayIndex = 1;

            if (empty($listaEstudiante)) {

                // echo $estavaciaputo;
                 $html = $this->renderView(
                        $htmlTwig,  
                        array(
                            'estudiantes' => $listaEstudiante,
                            'promocion' => $promocion,
                            'programaDocente' => $promocion->getIdProgramaDocente()->getDescripcion(),
                            'imprimirTitulo' => $imprimirTitulo,
                            'arrayIndex' => $arrayIndex,
                            'listaCodirector' => false
                        )
                );

                $pdf->AddPage($orientacion,'Letter');

                $fontname = 'helvetica'; //georgia
                $pdf->SetFont($fontname, '', 12);
                $pdf->writeHTMLCell($w = $width, $h = 0, $x = '', $y = 10, $html, $border = 0, $ln = 0, $fill = 0, $reseth = true, $align = '', $autopadding = true);
                $pdf->SetFont($fontname, '', 8);
                    
                    
                $arrayIndex += $alumnosPorPagina;

            } else {

                foreach ($listaEstudiante as $arrayEstudiante) {
                    $html = $this->renderView(
                        $htmlTwig,  
                        array(
                            'estudiantes' => $arrayEstudiante,
                            'promocion' => $promocion,
                            'programaDocente' => $promocion->getIdProgramaDocente()->getDescripcion(),
                            'imprimirTitulo' => $imprimirTitulo,
                            'arrayIndex' => $arrayIndex,
                            'listaCodirector' => false
                        )
                    );
                    
                    $pdf->AddPage($orientacion,'Letter');
                    $fontname = 'helvetica'; //georgia
                    $pdf->SetFont($fontname, '', 12);
                    $pdf->writeHTMLCell($w = $width, $h = 0, $x = '', $y = 10, $html, $border = 0, $ln = 0, $fill = 0, $reseth = true, $align = '', $autopadding = true);
                    $pdf->SetFont($fontname, '', 8);
                    
                    
                    $arrayIndex += $alumnosPorPagina;
                }

            }

            // se agrega el resultado de los codirectores 
            // de los estudiantes a la lista
            $listaEstudianteCoDir = array_chunk($listaEstudianteCoDir, $alumnosPorPagina, true);

            $arrayIndex = 1;

            if (empty($listaEstudianteCoDir)) {
                // echo $estavaciaputo;
                 $html = $this->renderView(
                        $htmlTwig,  
                        array(
                            'estudiantes' => $listaEstudianteCoDir,
                            'promocion' => $promocion,
                            'programaDocente' => $promocion->getIdProgramaDocente()->getDescripcion(),
                            'imprimirTitulo' => $imprimirTitulo,
                            'arrayIndex' => $arrayIndex,
                            'listaCodirector' => true
                        )
                );

                $pdf->AddPage($orientacion,'Letter');
                $fontname = 'helvetica'; //georgia
                $pdf->SetFont($fontname, '', 12);
                $pdf->writeHTMLCell($w = $width, $h = 0, $x = '', $y = 10, $html, $border = 0, $ln = 0, $fill = 0, $reseth = true, $align = '', $autopadding = true);
                $pdf->SetFont($fontname, '', 8);
                    
                $arrayIndex += $alumnosPorPagina;

            } else {
                foreach ($listaEstudianteCoDir as $arrayEstudiante) {
                    $html = $this->renderView(
                        $htmlTwig,  
                        array(
                            'estudiantes' => $arrayEstudiante,
                            'promocion' => $promocion,
                            'programaDocente' => $promocion->getIdProgramaDocente()->getDescripcion(),
                            'imprimirTitulo' => $imprimirTitulo,
                            'arrayIndex' => $arrayIndex,
                            'listaCodirector' => true
                        )
                    );
                    
                    $pdf->AddPage($orientacion,'Letter');
                    $fontname = 'helvetica'; //georgia
                    $pdf->SetFont($fontname, '', 12);
                    $pdf->writeHTMLCell($w = $width, $h = 0, $x = '', $y = 10, $html, $border = 0, $ln = 0, $fill = 0, $reseth = true, $align = '', $autopadding = true);
                    $pdf->SetFont($fontname, '', 8);
                    
                    $arrayIndex += $alumnosPorPagina;
                }    

            }
        
        }

        $pdf->Output(str_replace('.tmp','.pdf',$pdf_filename),'FI');

        $response = new BinaryFileResponse(str_replace('.tmp','.pdf',$pdf_filename));
        $response->trustXSendfileTypeHeader();
        $response->headers->set('Content-Type', 'application/pdf');
        $response->headers->set('Content-Disposition','attachment; filename='.'Lista-'.self::NOMBRE_ENTIDAD.'.pdf');

        return $response;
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

    public function exportEntityEXCEL($materiaImpartida, $phpExcel, $request){

        $exportarArray = explode('api/v1', $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']);
        //EstudiantesMateria
        $urlBaseExport = $exportarArray[0] . 'api/v1/estudiantemateriaimpartida';
        $parametros='idMateriaImpartida.id~'.$materiaImpartida->getId().':IGUAL';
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
    
        
        $phpExcelObject = $phpExcel->createPHPExcelObject();

        if ($request->get('formato') == 'formatoTutorias') {
            $idPromocion = $request->get('promocion');
            $promocion = $this->container->get('app.entity.handler')->get($idPromocion, self::PROMOCIONES);
            $em = $this->getDoctrine()->getEntityManager();
            $query = $em->createQuery("SELECT dp.nombre as nombreEstudiante, dp.primerApellido as apellidoPaterno,
                    dp.segundoApellido as apellidoMaterno, t.nombreTrabajo as nombreTrabajo,
                    t.fechaAsignacion as fechaAsignacion, IDENTITY(t.idTipo) as tipoTutor,
                    IDENTITY(prof.idGradoAcademico) as idGradoAcademico, IDENTITY(prof.idSexo) as idSexo,
                    prof.nombre as nombreProfesor, prof.primerApellido as primerApellidoProfesor,
                    prof.segundoApellido as segundoApellidoProfesor
                    FROM 
                    AppBundle\Entity\EstudianteTutor AS estt, 
                    AppBundle\Entity\Estudiantes as es, 
                    AppBundle\Entity\DatosPersonales AS dp, 
                    AppBundle\Entity\Tutores as t,
                    AppBundle\Entity\Profesores  as prof, 
                    AppBundle\Entity\Promociones as prom
                    WHERE
                    estt.idEstudiante = es.id and
                    estt.idTutor = t.id and
                    es.idDatosPersonales = dp.id and
                    t.idProfesor = prof.id and
                    es.idPromocion = prom.id and
                    (es.idEstatus = 1006 or es.idEstatus = 1107) and
                    prom.id = ".$idPromocion." and(
                    estt.id in (select max(est_t.id) 
                                    FROM 
                                    AppBundle\Entity\EstudianteTutor AS est_t, 
                                    AppBundle\Entity\Tutores as tut
                                    WHERE est_t.idTutor = tut.id and
                                    (tut.idTipo = 1 or tut.idTipo = 2)
                                    group by est_t.idEstudiante) )".
                    "order by dp.primerApellido asc, dp.segundoApellido asc, dp.nombre asc");       

            $listaEstudiantesQuery = $query->getResult();
            // var_dump($listaEstudiantesQuery);
            // throw new BaseDatosException(500);
            $orientacion = 'P';
            $width = 180;

            $listaEstudiante = array();
            foreach ($listaEstudiantesQuery as $estudiante) {
                        $listaEstudiante[$estudiante['apellidoPaterno'].' '.$estudiante['apellidoMaterno'].' '.$estudiante['nombreEstudiante']] =
                        $estudiante;
            }
            ksort($listaEstudiante);

            //// segunda consulta para obtener los codirectores de los estudiantes
            $emCodirector = $this->getDoctrine()->getEntityManager();
            
            $query = $emCodirector->createQuery("SELECT dp.nombre as nombreEstudiante, dp.primerApellido as apellidoPaterno,
                    dp.segundoApellido as apellidoMaterno, t.nombreTrabajo as nombreTrabajo,
                    t.fechaAsignacion as fechaAsignacion, IDENTITY(t.idTipo) as tipoTutor,
                    IDENTITY(prof.idGradoAcademico) as idGradoAcademico, IDENTITY(prof.idSexo) as idSexo,
                    prof.nombre as nombreProfesor, prof.primerApellido as primerApellidoProfesor,
                    prof.segundoApellido as segundoApellidoProfesor
                    FROM 
                    AppBundle\Entity\EstudianteTutor AS estt, 
                    AppBundle\Entity\Estudiantes as es, 
                    AppBundle\Entity\DatosPersonales AS dp, 
                    AppBundle\Entity\Tutores as t,
                    AppBundle\Entity\Profesores  as prof, 
                    AppBundle\Entity\Promociones as prom
                    WHERE
                    estt.idEstudiante = es.id and
                    estt.idTutor = t.id and
                    es.idDatosPersonales = dp.id and
                    t.idProfesor = prof.id and
                    es.idPromocion = prom.id and
                    (es.idEstatus = 1006 or es.idEstatus = 1107) and
                    prom.id = ".$idPromocion."and(
                    estt.id in (select max(est_t.id) 
                                    FROM 
                                    AppBundle\Entity\EstudianteTutor AS est_t, 
                                    AppBundle\Entity\Tutores as tut
                                    WHERE est_t.idTutor = tut.id and
                                    (tut.idTipo = 3)
                                    group by est_t.idEstudiante) )".
                    "order by dp.primerApellido asc, dp.segundoApellido asc, dp.nombre asc");        

            $listaEstudiantesCodirectorQuery = $query->getResult();
            //// fin de la segunda consulta para obtener los codirectores de los estudiantes

            // agregar la segunda consulta a un arreglo
            $listaEstudianteCodirectores = array();
            foreach ($listaEstudiantesCodirectorQuery as $estudiante) {
                        $listaEstudianteCodirectores[$estudiante['apellidoPaterno'].' '.$estudiante['apellidoMaterno'].' '.$estudiante['nombreEstudiante']] =
                        $estudiante;
            }
            ksort($listaEstudianteCodirectores);
            // fin de agregar la segunda consulta a un arreglo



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
            for($col = 'A'; $col !== 'G'; $col++) {
                $activeSheet->getColumnDimension($col)->setAutoSize(true);
            }
            $activeSheet->getColumnDimension('B')->setWidth(50);

            $drawingobject->setPath('./img/formatos/logo.png');
            $drawingobject->setCoordinates('B1');
            $drawingobject->setWorksheet($activeSheet);

            $activeSheet->setCellValue('C1', 'Lista de estudiantes Designación Tutor/Director');
            $activeSheet->getStyle('C1')->applyFromArray($styleEncabezado);
            
            $programaDocenteTexto = mb_strtoupper($promocion->getIdProgramaDocente()->getDescripcion());
            $promocionTexto =  $promocion->getConsecutivo().'a. Promoción';
            
            $activeSheet->getStyle('C2')->applyFromArray($styleEncabezado);
            $activeSheet->getStyle('C3')->applyFromArray($styleEncabezado);
            $activeSheet->setCellValue('C2', $programaDocenteTexto);
            $activeSheet->setCellValue('C3', $promocionTexto);
            
            $i = 6;
            $activeSheet->getStyle('A'.$i.':F'.$i)->applyFromArray($styleHead);
            $activeSheet->setCellValue('A'.$i, 'No.');
            $activeSheet->setCellValue('B'.$i, 'Nombre del estudiante');
            $activeSheet->setCellValue('C'.$i, 'Título del proyecto de Investigación/Tesis');
            $activeSheet->setCellValue('D'.$i, 'Fecha de asignación');
            $activeSheet->setCellValue('E'.$i, 'Tutor/Director');
            $activeSheet->setCellValue('F'.$i, 'Codirector');

            // arreglo para primera consulta
            $estudiantes['lista'] = $listaEstudiante;

            // arrelgo para segunda consulta
            $estudintesCodir['lista'] = $listaEstudianteCodirectores;

            $i++;
            $index = 1;
            $arrayEstudidanteColumna = array();
            foreach ($estudiantes['lista'] as $indexElemento => $elemento) {
                $gradoAcademico = '';
                $activeSheet->setCellValue('A'.$i, $index);
                $activeSheet->setCellValue('B'.$i, $indexElemento);
                $activeSheet->setCellValue('C'.$i, $elemento['nombreTrabajo']);
                $activeSheet->setCellValue('D'.$i, $elemento['fechaAsignacion']->format('Y-m-d'));
                if ($elemento['idGradoAcademico'] == 1) {
                        if ($elemento['idSexo'] == 2) {
                             $gradoAcademico = 'Dra.';
                        } else {
                             $gradoAcademico = 'Dr.';
                        }
                } else if ($elemento['idGradoAcademico'] == 2) {
                        if ($elemento['idSexo'] == 2) {
                             $gradoAcademico = 'Mtra.';
                        } else {
                             $gradoAcademico = 'Mtro.';
                        }
                } else if ($elemento['idGradoAcademico'] == 4) {
                         $gradoAcademico = 'Lic.';
                }
                $activeSheet->setCellValue('E'.$i, 
                    $gradoAcademico.' '.$elemento['nombreProfesor'].' '.$elemento['primerApellidoProfesor'].' '
                        .$elemento['segundoApellidoProfesor']);
                $arrayEstudidanteColumna[$indexElemento] = $i;
                $i++;
                $index++;
            }

            // se agrega los coodirectores de cada alumno si es que hay
            foreach($estudintesCodir['lista'] as $indexElementoCo => $elementoCo) {
                if ($arrayEstudidanteColumna[$indexElementoCo]) {
                    $gradoAcademico = '';

                    if ($elementoCo['idGradoAcademico'] == 1) {
                            if ($elementoCo['idSexo'] == 2) {
                                $gradoAcademico = 'Dra.';
                            } else {
                                $gradoAcademico = 'Dr.';
                            }
                    } else if ($elementoCo['idGradoAcademico'] == 2) {
                            if ($elementoCo['idSexo'] == 2) {
                                $gradoAcademico = 'Mtra.';
                            } else {
                                $gradoAcademico = 'Mtro.';
                            }
                    } else if ($elementoCo['idGradoAcademico'] == 4) {
                            $gradoAcademico = 'Lic.';
                    }

                    $fila = $arrayEstudidanteColumna[$indexElementoCo];

                    $activeSheet->setCellValue('F'.$fila, $gradoAcademico.' '.$elementoCo['nombreProfesor'].' '
                        .$elementoCo['primerApellidoProfesor'].' '.$elementoCo['segundoApellidoProfesor']);
                }
            }

        } else {
            $activeSheet = $phpExcelObject->setActiveSheetIndex(0);
            $activeSheet->setCellValue('A1', 'No.');
            $activeSheet->setCellValue('B1', 'Nombre del Alumno');

            $i = 2;
            $index = 1;
            foreach ($estudiantes['lista'] as $elemento) {
                $activeSheet->setCellValue('A'.$i, $index);
                $activeSheet->setCellValue('B'.$i, $elemento->getIdEstudiante() ?
                    $elemento->getIdEstudiante()->getIdDatosPersonales()->getNombreCompleto() : '');
                $i++;
                $index++;
            }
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
    
}

