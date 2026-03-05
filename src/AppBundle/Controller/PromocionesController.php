<?php
namespace AppBundle\Controller;

use AppBundle\Entity\Promociones;
use AppBundle\Entity\ViewModel\Shared\SelectView;
use AppBundle\Exception\InvalidFormException;
use AppBundle\Exception\BaseDatosException;

use AppBundle\Util\PDF\pdfHeaderFooter;
use FOS\RestBundle\Controller\Annotations\Get;
use FOS\RestBundle\Controller\FOSRestController;
use FOS\RestBundle\Controller\Annotations;
use FOS\RestBundle\Util\Codes;

use Nelmio\ApiDocBundle\Annotation\ApiDoc;

use PhpCollection\Map;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\ResponseHeaderBag;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use \TCPDF;
use AppBundle\Util\Ticket;
use JMS\Serializer\SerializationContext;
use JMS\Serializer\SerializerBuilder;

class PromocionesController extends FOSRestController
{
    const NOMBRE_ENTIDAD = 'Promociones';
    const ENTIDAD_CONVOCATORIA = 'Convocatoria';
    const ENTIDAD_ESTUDIANTES = 'Estudiantes';
    const ENTIDAD_NAB = 'NucleoAcademicoBasico';
    const ENTIDAD_DATOS_INFORMACION_COLSAN = 'DatosInformacionColsan';
    const ENTIDAD_INTEGRANTES_NUCLEO_ACADEMICO = 'IntegrantesNucleoAcademico';
    const ENTIDAD_EVALUACION_ASPIRANTE = 'EvaluacionAspirante';
    const ENTIDAD_TUTORES = 'Tutores';
    const ENTIDAD_USUARIOS_ROLES = 'UsuariosRoles';


    /**
     * @Get("/promocion/select/programa-docente/{id}")
     * @param int $id
     * @return Response
     */
    public function getPromocionesSelectProgramaDocenteAction($id){
        $em = $this->getDoctrine()->getEntityManager();
        $promociones = $em->getRepository('AppBundle:Promociones')->findBy(
            array('idProgramaDocente' => $id)
        );
        $promocionesSelect = array();
        foreach ($promociones as &$promocion) {
            $promocionSelect = new SelectView();
            $promocionSelect->setId($promocion->getId());
            $promocionSelect->setDescripcion($promocion->getAbreviatura().' - '.$promocion->getConsecutivo().'° '.$promocion->getIdPeriodoEscolarInicio()->getAnio().' - '.$promocion->getIdPeriodoEscolarFin()->getAnio());
            array_push($promocionesSelect, $promocionSelect);
        }

        $serializedEntity = $this->container->get('serializer')->serialize($promocionesSelect, 'json');
        return new Response($serializedEntity);
    }
    /**
     * Lista de registros de Promocion.
     *
     * @ApiDoc(
     *   section = "Promocion",
     *   description = "Lista de registros de Promocion.",
     *   statusCodes = {
     *     200 = "Codigo generado cuando la consulta fue correcta",
     *   }
     * )
     *
     * @Annotations\QueryParam(name="pagina", requirements="d+", nullable=true, description="Pagina desde la cual comienza la lista de Promociones")
     * @Annotations\QueryParam(name="limit", requirements="d+", nullable=true, description="Cuantos registros debe regresar por pagina")
     * @Annotations\QueryParam(name="criterios", nullable=true, description="Criterios de busqueda(campo~valor:IGUAL,campo2~valor:LIKE)")
     * @Annotations\QueryParam(name="ordenamiento", nullable=true, description="Criterios de ordenamiento(campo:ASC,campo2:DESC)")
     *
     * @param Request $request      the request object
     *
     * @return array
     */
    public function getPromocionesAction(Request $request)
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
     * Obtiene un registro de un registro Promocion con un identificador($id)
     *
     * @ApiDoc(
     *   section = "Promocion",
     *   description = "Obtiene un registro de un registro Promocion con un identificador($id)",
     *   output = "AppBundle\Entity\Promociones",
     *   statusCodes = {
     *     200 = "Codigo generado cuando la consulta fue correcta",
     *     404 = "Codigo generado cuando la consulta no encontrada registros"
     *   }
     * )
     *
     *
     * @param int $id Identificador del Promocion
     *
     * @return Response
     *
     * @throws NotFoundHttpException cuando no existe el registro
     */
    public function getPromocionAction($id)
    {
        $promocion = $this->getOr404($id);
        $serializer = SerializerBuilder::create()->build();
        $jsonContent = $serializer->serialize($promocion, 'json',
            SerializationContext::create()->enableMaxDepthChecks());
        return json_decode($jsonContent, true);
    }

    /**
     * Crea un nuevo registro Promocion.
     *
     * @ApiDoc(
     *   section = "Promocion",
     *   description = "Crea un nuevo registro Promocion.",
     *   parameters={
     *      {"name"="abreviatura", "dataType"="string", "required"=true, "description"="abreviatura de la Promocion"},
     *      {"name"="planEstudiosInicio", "dataType"="DateTime", "required"=true, "description"="planEstudiosInicio de la Promocion"},
     *      {"name"="planEstudiosFin", "dataType"="DateTime", "required"=true, "description"="planEstudiosFin de la Promocion"},
     *      {"name"="cohorte", "dataType"="DateTime", "required"=true, "description"="cohorte de la Promocion"},
     *      {"name"="consecutivo", "dataType"="integer", "required"=true, "description"="consecutivo de la Promocion"},
     *      {"name"="idPeriodoEscolarInicio", "dataType"="integer", "required"=true, "description"="ID PeriodoEscolar de la Promocion"},
     *      {"name"="idPeriodoEscolarFin", "dataType"="integer", "required"=true, "description"="ID PeriodoEscolar de la Promocion"},
     *      {"name"="idProgramaDocente", "dataType"="integer", "required"=true, "description"="ID ProgramaDocente de la Promocion"},
     *      {"name"="idEstatus", "dataType"="integer", "required"=true, "description"="idEstatus de la Promocion"},
     *      {"name"="idPlanEstudios", "dataType"="integer", "required"=true, "description"="ID PlanEstudios de la Promocion"},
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
    public function postPromocionAction(Request $request)
    {
        try {
            $newPromociones = $this->container->get('app.entity.handler')->post(
                $request->request->all(),
                self::NOMBRE_ENTIDAD
            );
            $routeOptions = array(
                    'id' => $newPromociones->getId(),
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
     * Actualiza una registro de Promocion existente o Crea un nuevo registro de Promocion.
     *
     * @ApiDoc(
     *   section = "Promocion",
     *   description = "Actualiza una registro de Promocion existente o Crea un nuevo registro de Promocion.",
     *   parameters={
     *      {"name"="abreviatura", "dataType"="string", "required"=true, "description"="abreviatura de la Promocion"},
     *      {"name"="planEstudiosInicio", "dataType"="DateTime", "required"=true, "description"="planEstudiosInicio de la Promocion"},
     *      {"name"="planEstudiosFin", "dataType"="DateTime", "required"=true, "description"="planEstudiosFin de la Promocion"},
     *      {"name"="cohorte", "dataType"="DateTime", "required"=true, "description"="cohorte de la Promocion"},
     *      {"name"="consecutivo", "dataType"="integer", "required"=true, "description"="consecutivo de la Promocion"},
     *      {"name"="idPeriodoEscolarInicio", "dataType"="integer", "required"=true, "description"="ID PeriodoEscolar de la Promocion"},
     *      {"name"="idPeriodoEscolarFin", "dataType"="integer", "required"=true, "description"="ID PeriodoEscolar de la Promocion"},
     *      {"name"="idProgramaDocente", "dataType"="integer", "required"=true, "description"="ID ProgramaDocente de la Promocion"},
     *      {"name"="idEstatus", "dataType"="integer", "required"=true, "description"="idEstatus de la Promocion"},
     *      {"name"="idPlanEstudios", "dataType"="integer", "required"=true, "description"="ID PlanEstudios de la Promocion"},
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
     * @param int     $id      the Promocion id
     *
     * @return Response
     *
     * @throws NotFoundHttpException when  not exist
     */
    public function putPromocionAction(Request $request, $id)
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
     * Actualiza un registro de Promociones existente.
     *
     * @ApiDoc(
     *   section = "Promocion",
     *   description = "Actualiza un registro de Promociones existente.",
     *   parameters={
     *      {"name"="abreviatura", "dataType"="string", "required"=true, "description"="abreviatura de la Promocion"},
     *      {"name"="planEstudiosInicio", "dataType"="DateTime", "required"=true, "description"="planEstudiosInicio de la Promocion"},
     *      {"name"="planEstudiosFin", "dataType"="DateTime", "required"=true, "description"="planEstudiosFin de la Promocion"},
     *      {"name"="cohorte", "dataType"="DateTime", "required"=true, "description"="cohorte de la Promocion"},
     *      {"name"="consecutivo", "dataType"="integer", "required"=true, "description"="consecutivo de la Promocion"},
     *      {"name"="idPeriodoEscolarInicio", "dataType"="integer", "required"=true, "description"="ID PeriodoEscolar de la Promocion"},
     *      {"name"="idPeriodoEscolarFin", "dataType"="integer", "required"=true, "description"="ID PeriodoEscolar de la Promocion"},
     *      {"name"="idProgramaDocente", "dataType"="integer", "required"=true, "description"="ID ProgramaDocente de la Promocion"},
     *      {"name"="idEstatus", "dataType"="integer", "required"=true, "description"="idEstatus de la Promocion"},
     *      {"name"="idPlanEstudios", "dataType"="integer", "required"=true, "description"="ID PlanEstudios de la Promocion"},
     *   },
     *   statusCodes = {
     *     204 = "Codigo generado cuando la consulta actualiza un Registro",
     *     400 = "Codigo generado cuando la consulta responde con errores."
     *   }
     * )
     *
     *
     * @param Request $request the request object
     * @param int     $id      the Promocion id
     *
     * @return Response
     *
     * @throws NotFoundHttpException when Promocion not exist
     */
    public function patchPromocionAction(Request $request, $id)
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
     * Elimina un registro de Promocion existente.
     *
     * @ApiDoc(
     *   section = "Promocion",
     *   description = "Elimina un registro de Promocion existente.",
     *   statusCodes = {
     *     204 = "Codigo generado cuando la consulta actualiza un Registro",
     *     400 = "Codigo generado cuando la consulta responde con errores."
     *   }
     * )
     *
     *
     * @param int     $id      the Promocion id
     *
     * @return Response
     *
     * @throws NotFoundHttpException when Promocion not exist
     */
    public function deletePromocionAction($id)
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
     * Busca un registro de Promocion o lanza una excepci�n 404.
     *
     * @param mixed $id
     *
     * @return Promociones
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

    public static function exportExcel($listaElementos, $phpExcel, $request)
    {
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
        
        for($col = 'A'; $col !== 'L'; $col++) {
            $activeSheet->getColumnDimension($col)->setAutoSize(true);
        }
        
        $drawingobject->setPath('./img/formatos/logo.png');
        $drawingobject->setCoordinates('A1');
        $drawingobject->setWorksheet($activeSheet);
        
        $activeSheet->setCellValue('B1', 'Lista de promociones');
        $activeSheet->getStyle('B1')->applyFromArray($styleEncabezado);        

        $i = 4;
        $activeSheet->getStyle('A'.$i.':K'.$i)->applyFromArray($styleHead);
        $activeSheet->setCellValue('A'.$i, 'Programa docente');
        $activeSheet->setCellValue('B'.$i, 'Abreviatura');
        $activeSheet->setCellValue('C'.$i, 'Consecutivo');
        $activeSheet->setCellValue('D'.$i, 'Plan de estudios');
        $activeSheet->setCellValue('E'.$i, 'Plan de estudios inicio');
        $activeSheet->setCellValue('F'.$i, 'Plan de estudios fin');
        $activeSheet->setCellValue('G'.$i, 'Cohorte');
        $activeSheet->setCellValue('H'.$i, 'Periodo inicio');
        $activeSheet->setCellValue('I'.$i, 'Periodo fin');
        $activeSheet->setCellValue('J'.$i, 'Última actualización');
        $activeSheet->setCellValue('K'.$i, 'Estatus');

        $i++;
        foreach ($listaElementos as $elemento) {
           $activeSheet->setCellValue('A'.$i, ($elemento->getIdProgramaDocente()) ? $elemento->getIdProgramaDocente()->getDescripcion() : '');
           $activeSheet->setCellValue('B'.$i, $elemento->getAbreviatura());
           $activeSheet->setCellValue('C'.$i, $elemento->getConsecutivo());
           $activeSheet->setCellValue('D'.$i, ($elemento->getIdPlanEstudios()) ? $elemento->getIdPlanEstudios()->getDescripcion() : '');
           $activeSheet->setCellValue('E'.$i, $elemento->getPlanEstudiosInicio()->format('d-m-Y'));
           $activeSheet->setCellValue('F'.$i, $elemento->getPlanEstudiosFin()->format('d-m-Y'));
           $activeSheet->setCellValue('G'.$i, $elemento->getCohorte()->format('d-m-Y'));
           $activeSheet->setCellValue('H'.$i, ($elemento->getIdPeriodoEscolarInicio()) ? $elemento->getIdPeriodoEscolarInicio()->getAnio() .'-'. $elemento->getIdPeriodoEscolarInicio()->getPeriodo() : '');
           $activeSheet->setCellValue('I'.$i, ($elemento->getIdPeriodoEscolarFin()) ? $elemento->getIdPeriodoEscolarFin()->getAnio() .'-'. $elemento->getIdPeriodoEscolarFin()->getPeriodo() : '');


           $activeSheet->setCellValue('J'.$i, $elemento->getUltimaActualizacion()->format('d-m-Y'));
           $activeSheet->setCellValue('K'.$i, ($elemento->getIdEstatus()) ? $elemento->getIdEstatus()->getValor() : '');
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
            'formatos/promociones.html.twig',
            array(
                'promociones' => $listaElementos
            )
        );

        $pdf_filename = tempnam(sys_get_temp_dir(), "pdf");
        $pdf = new TCPDF('L', 'mm', 'Legal', true, 'UTF-8', false);
        $pdf->setCreator('COLSAN');
        $pdf->setPrintHeader(false);
        $pdf->setPrintFooter(false);
        $pdf->SetMargins(PDF_MARGIN_LEFT, PDF_MARGIN_TOP, PDF_MARGIN_RIGHT);
        $pdf->SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);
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

    /**
     *
     * Obtiene el pdf de resultados finales de una promocion con un identificador($id)
     *
     * @ApiDoc(
     *   section = "Promocion",
     *   description = "Obtiene un registro de un registro Promocion con un identificador($id)",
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
     * @param int $id Identificador de la Promocion
     *
     * @return Response
     *
     * @throws NotFoundHttpException cuando no existe el registro
     */
    public function getFormatoPdfAction($id, Request $request)
    {
        $resultadoPDF = '';
        $promocion = $this->getOr404($id);
        if($promocion){
            $urlBaseExport = $this->getUrlBaseUrlEntidad($request->getUri());
            $currentUrl = str_replace(strtolower(self::NOMBRE_ENTIDAD), 'exportarentidad', $urlBaseExport);
            $idPromocion= '&id=' . $id;
            $entidad = '&entidad=' . self::NOMBRE_ENTIDAD;
            $token = '&ticket='.Ticket::generarExportar($request->getClientIp(),self::NOMBRE_ENTIDAD);
            $resultadoPDF = $currentUrl . 'exportarentidad=PDF' . $idPromocion. $entidad . $token;

        }

        return $resultadoPDF;
    }

    public function exportEntityPDF($promocion, $request)
    {
        $exportarAPDF = 'PDF';
        $exportarArray = explode('api/v1', $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']);
        $pdf_filename = tempnam(sys_get_temp_dir(), "pdf");
        $pdf = new pdfHeaderFooter('L', 'mm', 'Letter', true, 'UTF-8', false);
        $yHtml = '';
        //-------------------formato resultados finales
        if ($request->get('formato') == 'ResultadosFinales') {
            //Convocatoria
            $convocatoria = null;
            $urlBaseExport = $exportarArray[0].'api/v1/convocatorias';
            $parametros='idPromocion.id~'.$promocion->getId().':IGUAL';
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
            $listaConvocatorias = $this->container->get('app.entity.handler')
                ->all(self::ENTIDAD_CONVOCATORIA,$urlBaseExport, 0, 0, $criterios, 0, $request->getClientIp(), array(), $exportarAPDF);
            $convocatoria = array_pop($listaConvocatorias['lista']);

            //Estudiantes
            $urlBaseExport = $exportarArray[0].'api/v1/estudiantes';
            $parametros='idPromocion.id~'.$promocion->getId().':IGUAL,idEstatus.id~1002:IGUAL;AND';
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
            $listaEstudiantes = $this->container->get('app.entity.handler')
                ->all(self::ENTIDAD_ESTUDIANTES,$urlBaseExport, 0, 0, $criterios, 0, $request->getClientIp(), array(), $exportarAPDF);
            $html = $this->renderView(
                'formatos/resultados_finales.html.twig',
                array(
                    'promocion' => $promocion,
                    'convocatoria' => $convocatoria,
                    'estudiantes' => $listaEstudiantes['lista']
                )
            );

            $pdf->setHeaderMargin(10);
            $pdf->setHeaderData('logo.jpg', 50, '', '', '', array(255, 255, 255));
            $pdf->setFooterMargin(20);
            $pdf->setFooterData('', array(128, 0, 0));
            $yHtml = 30;
        }
        //-----------------formato acta comite admision
        if ($request->get('formato') == 'ActaComiteAdmision') {
            //NucleoAcademicoBasico
            $urlBaseExport = $exportarArray[0].'api/v1/nucleosacademicosbasicos';
            $parametros='idProgramaDocente.id~'.$promocion->getIdProgramaDocente()->getId().':IGUAL';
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
            $listaNAB = $this->container->get('app.entity.handler')
                ->all(self::ENTIDAD_NAB,$urlBaseExport, 0, 0, $criterios, 0, $request->getClientIp(), array(), $exportarAPDF);
            $nucleoAcademico = array_pop($listaNAB['lista']);

            //IntegrantesNucleoAcademico
            $urlBaseExport = $exportarArray[0].'api/v1/integrantesnucleoacademico';
            $parametros='idNucleoAcademico.id~'.$nucleoAcademico->getId().':IGUAL';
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
            $listaIntegrantes = $this->container->get('app.entity.handler')
                ->all(self::ENTIDAD_INTEGRANTES_NUCLEO_ACADEMICO,$urlBaseExport, 0, 0, $criterios, 0, $request->getClientIp(), array(), $exportarAPDF);

            //EvaluacionAspirante
            $urlBaseExport = $exportarArray[0].'api/v1/evaluacionaspirantes';
            $parametros='idEstudiante.idPromocion.id~'.$promocion->getId().':IGUAL,coordinador~true:IGUAL;AND';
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
            $listaAspirantes = $this->container->get('app.entity.handler')
                ->all(self::ENTIDAD_EVALUACION_ASPIRANTE,$urlBaseExport, 0, 0, $criterios, 0, $request->getClientIp(), array(), $exportarAPDF);

            //DatosInformacionColsan
            $infoColsan = $this->container->get('app.entity.handler')->get(
                3, self::ENTIDAD_DATOS_INFORMACION_COLSAN);

            $programa = strtoupper($promocion->getIdProgramaDocente()->getDescripcion());

            //Verificar firmas
            $firmas = new Map();
            foreach ($listaIntegrantes['lista'] as $integrante) {
                if ($integrante->getIdProfesor()->getIdUsuario()->getIdFirma()) {
                    $pathFirma = $this->container->get('app.entityfile.handler')->getPath(
                        $integrante->getIdProfesor()->getIdUsuario()->getIdFirma());
                    if (file_exists($pathFirma)) {
                        $firmas->set($integrante->getIdProfesor()->getId(), $pathFirma);
                    }
                }
            }

            //repartir firmas
            $mitad = floor(sizeof($listaIntegrantes['lista']) / 2);
            if (fmod(sizeof($listaIntegrantes['lista']), 2) == 0) {
                $integrantesFirmas1 = array_slice($listaIntegrantes['lista'], 0, $mitad);
                $integrantesFirmas2 = array_slice($listaIntegrantes['lista'], $mitad);
            }else {
                $integrantesFirmas1 = array_slice($listaIntegrantes['lista'], 0, $mitad + 1);
                $integrantesFirmas2 = array_slice($listaIntegrantes['lista'], $mitad + 1);
            }

            //coordinador id
            $coordinadorId = null;
            foreach ($listaIntegrantes['lista'] as $integrante) {
                $urlBaseExport = $exportarArray[0].'api/v1/usuariosroles';
                $parametros='idUsuario.id~'.$integrante->getIdProfesor()->getIdUsuario()->getId().':IGUAL';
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
                $listaUsuarioRoles = $this->container->get('app.entity.handler')
                    ->all(self::ENTIDAD_USUARIOS_ROLES,$urlBaseExport, 0, 0, $criterios, 0, $request->getClientIp(), array(), $exportarAPDF);
                foreach ($listaUsuarioRoles['lista'] as $usuarioRol) {
                    if ($usuarioRol->getIdRol()->getId() == 2) {
                        $coordinadorId = $usuarioRol->getIdUsuario()->getId();
                    }
                }
            }

            $html = $this->renderView(
                'formatos/acta_comite_admision.html.twig',
                array(
                    'promocion' => $promocion,
                    'programa' => $programa,
                    'infoColsan' => $infoColsan,
                    'integrantes' => $listaIntegrantes['lista'],
                    'aspirantes' => $listaAspirantes['lista'],
                    'firmas' => $firmas,
                    'integrantesFirmas1' => $integrantesFirmas1,
                    'integrantesFirmas2' => $integrantesFirmas2,
                    'coordinadorId' => $coordinadorId
                )
            );

            $pdf->setPrintHeader(false);
            $pdf->setPrintFooter(false);
            //$pdf->SetAutoPageBreak(false, PDF_MARGIN_BOTTOM);
            $yHtml = 10;
        }

        $pdf->SetFillColor(255, 255, 200);
        $pdf->setCreator('COLSAN');
        $pdf->SetMargins(PDF_MARGIN_LEFT, PDF_MARGIN_TOP + 10, PDF_MARGIN_RIGHT);
        $pdf->SetAutoPageBreak(TRUE, 28);
        $pdf->AddPage('P','Letter');
        $pdf->writeHTMLCell($w = 180, $h = 0, $x = '', $y = $yHtml, $html, $border = 0, $ln = 0, $fill = 0, $reseth = true, $align = '', $autopadding = true);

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
}

