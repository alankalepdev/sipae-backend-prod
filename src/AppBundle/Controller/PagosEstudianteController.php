<?php
namespace AppBundle\Controller;

use AppBundle\Entity\PagosEstudiante;
use AppBundle\Exception\InvalidFormException;
use AppBundle\Exception\BaseDatosException;

use FOS\RestBundle\Controller\FOSRestController;
use FOS\RestBundle\Controller\Annotations;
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

class PagosEstudianteController extends FOSRestController
{
    const NOMBRE_ENTIDAD = 'PagosEstudiante';
    /**
     * Lista de registros de PagoEstudiante.
     *
     * @ApiDoc(
     *   section = "PagoEstudiante",
     *   description = "Lista de registros de PagoEstudiante.",
     *   statusCodes = {
     *     200 = "Codigo generado cuando la consulta fue correcta",
     *   }
     * )
     *
     * @Annotations\QueryParam(name="pagina", requirements="d+", nullable=true, description="Pagina desde la cual comienza la lista de PagosEstudiante")
     * @Annotations\QueryParam(name="limit", requirements="d+", nullable=true, description="Cuantos registros debe regresar por pagina")
     * @Annotations\QueryParam(name="criterios", nullable=true, description="Criterios de busqueda(campo~valor:IGUAL,campo2~valor:LIKE)")
     * @Annotations\QueryParam(name="ordenamiento", nullable=true, description="Criterios de ordenamiento(campo:ASC,campo2:DESC)")
     *
     * @param Request $request      the request object
     *
     * @return array
     */
    public function getPagosEstudianteAction(Request $request)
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
     * Obtiene un registro de un registro PagoEstudiante con un identificador($id)
     *
     * @ApiDoc(
     *   section = "PagoEstudiante",
     *   description = "Obtiene un registro de un registro PagoEstudiante con un identificador($id)",
     *   output = "AppBundle\Entity\PagosEstudiante",
     *   statusCodes = {
     *     200 = "Codigo generado cuando la consulta fue correcta",
     *     404 = "Codigo generado cuando la consulta no encontrada registros"
     *   }
     * )
     *
     *
     * @param int $id Identificador del PagoEstudiante
     *
     * @return Response
     *
     * @throws NotFoundHttpException cuando no existe el registro
     */
    public function getPagoEstudianteAction($id)
    {
        $pagoEstudiante = $this->getOr404($id);
        $serializer = SerializerBuilder::create()->build();
        $jsonContent = $serializer->serialize($pagoEstudiante, 'json',
            SerializationContext::create()->enableMaxDepthChecks());
        return json_decode($jsonContent, true);
    }

    /**
     * Crea un nuevo registro PagoEstudiante.
     *
     * @ApiDoc(
     *   section = "PagoEstudiante",
     *   description = "Crea un nuevo registro PagoEstudiante.",
     *   parameters={
     *      {"name"="monto", "dataType"="string", "required"=false, "description"="monto del Pago del Estudiante"},
     *      {"name"="comentarios", "dataType"="string", "required"=true, "description"="comentarios del Pago del Estudiante"},
     *      {"name"="fecha", "dataType"="DateTime", "required"=true, "description"="fecha del Pago del Estudiante"},
     *      {"name"="idEstudiante", "dataType"="integer", "required"=true, "description"="ID del Estudiante"},
     *      {"name"="idTipo", "dataType"="integer", "required"=true, "description"="ID del Tipo de Pago"},
     *      {"name"="idForma", "dataType"="integer", "required"=true, "description"="ID de la Forma del Pago del Estudiante"},
     *      {"name"="idEstatus", "dataType"="integer", "required"=true, "description"="ID de Estatus Catalogos"},
     *      {"name"="idPeriodo", "dataType"="integer", "required"=true, "description"="ID de Periodo escolar"},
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
    public function postPagoEstudianteAction(Request $request)
    {
        try {
            $newPagosEstudiante = $this->container->get('app.entity.handler')->post(
                $request->request->all(),
                self::NOMBRE_ENTIDAD
            );
            $routeOptions = array(
                    'id' => $newPagosEstudiante->getId(),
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
     * Actualiza una registro de PagoEstudiante existente o Crea un nuevo registro de PagoEstudiante.
     *
     * @ApiDoc(
     *   section = "PagoEstudiante",
     *   description = "Actualiza una registro de PagoEstudiante existente o Crea un nuevo registro de PagoEstudiante.",
     *   parameters={
     *      {"name"="monto", "dataType"="string", "required"=false, "description"="monto del Pago del Estudiante"},
     *      {"name"="comentarios", "dataType"="string", "required"=true, "description"="comentarios del Pago del Estudiante"},
     *      {"name"="fecha", "dataType"="DateTime", "required"=true, "description"="fecha del Pago del Estudiante"},
     *      {"name"="idEstudiante", "dataType"="integer", "required"=true, "description"="ID del Estudiante"},
     *      {"name"="idTipo", "dataType"="integer", "required"=true, "description"="ID del Tipo de Pago"},
     *      {"name"="idForma", "dataType"="integer", "required"=true, "description"="ID de la Forma del Pago del Estudiante"},
     *      {"name"="idEstatus", "dataType"="integer", "required"=true, "description"="ID de Estatus Catalogos"},
     *      {"name"="idPeriodo", "dataType"="integer", "required"=true, "description"="ID de Periodo escolar"},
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
     * @param int     $id      the PagoEstudiante id
     *
     * @return Response
     *
     * @throws NotFoundHttpException when  not exist
     */
    public function putPagoEstudianteAction(Request $request, $id)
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
     * Actualiza un registro de PagosEstudiante existente.
     *
     * @ApiDoc(
     *   section = "PagoEstudiante",
     *   description = "Actualiza un registro de PagosEstudiante existente.",
     *   parameters={
     *      {"name"="monto", "dataType"="string", "required"=false, "description"="monto del Pago del Estudiante"},
     *      {"name"="comentarios", "dataType"="string", "required"=true, "description"="comentarios del Pago del Estudiante"},
     *      {"name"="fecha", "dataType"="DateTime", "required"=true, "description"="fecha del Pago del Estudiante"},
     *      {"name"="idEstudiante", "dataType"="integer", "required"=true, "description"="ID del Estudiante"},
     *      {"name"="idTipo", "dataType"="integer", "required"=true, "description"="ID del Tipo de Pago"},
     *      {"name"="idForma", "dataType"="integer", "required"=true, "description"="ID de la Forma del Pago del Estudiante"},
     *      {"name"="idEstatus", "dataType"="integer", "required"=true, "description"="ID de Estatus Catalogos"},
     *      {"name"="idPeriodo", "dataType"="integer", "required"=true, "description"="ID de Periodo escolar"},
     *   },
     *   statusCodes = {
     *     204 = "Codigo generado cuando la consulta actualiza un Registro",
     *     400 = "Codigo generado cuando la consulta responde con errores."
     *   }
     * )
     *
     *
     * @param Request $request the request object
     * @param int     $id      the PagoEstudiante id
     *
     * @return Response
     *
     * @throws NotFoundHttpException when PagoEstudiante not exist
     */
    public function patchPagoEstudianteAction(Request $request, $id)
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
     * Elimina un registro de PagoEstudiante existente.
     *
     * @ApiDoc(
     *   section = "PagoEstudiante",
     *   description = "Elimina un registro de PagoEstudiante existente.",
     *   statusCodes = {
     *     204 = "Codigo generado cuando la consulta actualiza un Registro",
     *     400 = "Codigo generado cuando la consulta responde con errores."
     *   }
     * )
     *
     *
     * @param int     $id      the PagoEstudiante id
     *
     * @return Response
     *
     * @throws NotFoundHttpException when PagoEstudiante not exist
     */
    public function deletePagoEstudianteAction($id)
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
     * Busca un registro de PagoEstudiante o lanza una excepci�n 404.
     *
     * @param mixed $id
     *
     * @return PagosEstudiante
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

    public function exportPDF($listaElementos, $request){
        $html = $this->renderView(
            'formatos/pagos_estudiantes.html.twig',
            array(
                'pagosEstudiantes' => $listaElementos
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
        for($col = 'B'; $col !== 'I'; $col++) {
            $activeSheet->getColumnDimension($col)->setAutoSize(true);
        }
        
        $drawingobject->setPath('./img/formatos/logo.png');
        $drawingobject->setCoordinates('A1');
        $drawingobject->setWorksheet($activeSheet);
        
        $activeSheet->setCellValue('B1', 'Lista de pagos de estudiantes');
        $activeSheet->getStyle('B1')->applyFromArray($styleEncabezado);
        
        $i = 4;
        $activeSheet->getStyle('A'.$i.':H'.$i)->applyFromArray($styleHead);
        $activeSheet->setCellValue('A'.$i, 'Folio');
        $activeSheet->setCellValue('B'.$i, 'Nombre del estudiante');
        $activeSheet->setCellValue('C'.$i, 'Forma de pago');
        $activeSheet->setCellValue('D'.$i, 'Tipo de pago');
        $activeSheet->setCellValue('E'.$i, 'Monto');
        $activeSheet->setCellValue('F'.$i, 'Comentarios');
        $activeSheet->setCellValue('G'.$i, 'Fecha');
        $activeSheet->setCellValue('H'.$i, 'Estatus');

        $i++;
        foreach ($listaElementos as $elemento) {
            $activeSheet->setCellValue('A'.$i, ($elemento->getIdEstudiante()) ? $elemento->getIdEstudiante()->getIdFolioSolicitud()->getFolioCompleto() : '');
            $activeSheet->setCellValue('B'.$i, ($elemento->getIdEstudiante()) ? $elemento->getIdEstudiante()->getIdDatosPersonales()->getNombreCompleto() : '');
            $activeSheet->setCellValue('C'.$i, ($elemento->getIdForma()) ? $elemento->getIdForma()->getValor() : '');
            $activeSheet->setCellValue('D'.$i, ($elemento->getIdTipo()) ? $elemento->getIdTipo()->getValor() : '');
            $activeSheet->setCellValue('E'.$i, $elemento->getMonto());
            $activeSheet->setCellValue('F'.$i, $elemento->getComentarios());
            $activeSheet->setCellValue('G'.$i, $elemento->getFecha()->format('Y-m-d'));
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
     * Genera una cartera de pagos para los estudiantes pertenecientes a una promocion y con estatus 1006
     *
     * @ApiDoc(
     *   section = "PagoEstudiante",
     *   description = "Genera una cartera de pagos para los estudiantes pertenecientes a una promocion y con estatus 1006.",
     *   parameters={
     *      {"name"="idPromocion", "dataType"="integer", "required"=true, "description"="id de la promocion para generar la cartera de pagos"}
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
    public function postGenerarCarteraPagosAction(Request $request)
    {
        try {
            $parametros = $request->request->all();

            if (!isset($parametros['idPromocion']))
                throw new Exception('Debe difinir el id de la promocion');

            $this->container->get('app.entity.handler')->
            execCarteraPagos($parametros);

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
}

