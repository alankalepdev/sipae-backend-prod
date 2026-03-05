<?php
namespace AppBundle\Controller;

use AppBundle\Entity\RegistroTitulo;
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

class RegistroTituloController extends FOSRestController
{
    const NOMBRE_ENTIDAD = 'RegistroTitulo';

    /**
     * Lista de registros de RegistroTitulo.
     *
     * @ApiDoc(
     *   section = "RegistroTitulo",
     *   description = "Lista de registros de RegistroTitulo.",
     *   statusCodes = {
     *     200 = "Codigo generado cuando la consulta fue correcta",
     *   }
     * )
     *
     * @Annotations\QueryParam(name="pagina", requirements="d+", nullable=true, description="Pagina desde la cual comienza la lista de RegistroTitulo")
     * @Annotations\QueryParam(name="limit", requirements="d+", nullable=true, description="Cuantos registros debe regresar por pagina")
     * @Annotations\QueryParam(name="criterios", nullable=true, description="Criterios de busqueda(campo~valor:IGUAL,campo2~valor:LIKE)")
     * @Annotations\QueryParam(name="ordenamiento", nullable=true, description="Criterios de ordenamiento(campo:ASC,campo2:DESC)")
     *
     * @param Request $request the request object
     *
     * @return array
     */
    public function getRegistrosTitulosAction(Request $request)
    {
        $pagina = $request->query->get('pagina');
        $pagina = (null == $pagina || $pagina <= 0) ? 1 : $pagina;

        $limit = $request->query->get('limit');

        $parametros = $request->query->get('criterios');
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
                    throw new BaseDatosException('el parametro no puede ir sin expecificaciones');
                }
            }
        }

        $parametrosOrdenamiento = $request->query->get('ordenamiento');
        $ordenamiento = null;
        if ($parametrosOrdenamiento) {
            foreach (explode(',', $parametrosOrdenamiento) as $parametro) {
                $parametroArray = explode(':', $parametro);
                $ordenamiento[$parametroArray[0]] = (count($parametroArray) > 1) ? $parametroArray[1] : 'ASC';
            }
        }
        $urlBaseExport = $this->getUrlBaseUrl($request->getUri());

        $resultados = $this->container->get('app.entity.handler')
            ->all(self::NOMBRE_ENTIDAD, $urlBaseExport, $limit, $pagina, $criterios, $ordenamiento, $request->getClientIp());
        //return $resultados;
        $serializer = SerializerBuilder::create()->build();
        $jsonContent = $serializer->serialize($resultados, 'json', SerializationContext::create()->enableMaxDepthChecks());

        return json_decode($jsonContent, true);
    }

    /**
     *
     * Obtiene un registro de un registro RegistroTitulo con un identificador($id)
     *
     * @ApiDoc(
     *   section = "RegistroTitulo",
     *   description = "Obtiene un registro de un registro RegistroTitulo con un identificador($id)",
     *   output = "AppBundle\Entity\RegistroTitulo",
     *   statusCodes = {
     *     200 = "Codigo generado cuando la consulta fue correcta",
     *     404 = "Codigo generado cuando la consulta no encontrada registros"
     *   }
     * )
     *
     *
     * @param int $id Identificador del RegistroTitulo
     *
     * @return Response
     *
     * @throws NotFoundHttpException cuando no existe el registro
     */
    public function getRegistroTituloAction($id)
    {
        $registroTitulo = $this->getOr404($id);
        $serializer = SerializerBuilder::create()->build();
        $jsonContent = $serializer->serialize($registroTitulo, 'json',
            SerializationContext::create()->enableMaxDepthChecks());
        return json_decode($jsonContent, true);
    }

    /**
     * Crea un nuevo registro RegistroTitulo.
     *
     * @ApiDoc(
     *   section = "RegistroTitulo",
     *   description = "Crea un nuevo registro RegistroTitulo.",
     *   parameters={
     *      {"name"="fechaExamen", "dataType"="DateTime", "required"=true, "description"="fechaExamen RegistroTitulo"},
     *      {"name"="grado", "dataType"="string", "required"=true, "description"="grado RegistroTitulo"},
     *      {"name"="fechaExpedicion", "dataType"="DateTime", "required"=false, "description"="fechaExpedicion RegistroTitulo"},
     *      {"name"="fechaEnvioImpresor", "dataType"="DateTime", "required"=false, "description"="fechaEnvioImpresor RegistroTitulo"},
     *      {"name"="fechaEntregaImpresor", "dataType"="DateTime", "required"=false, "description"="fechaEntregaImpresor RegistroTitulo"},
     *      {"name"="idEstudiante", "dataType"="integer", "required"=true, "description"="idEstudiante RegistroTitulo"},
     *      {"name"="idEstatus", "dataType"="integer", "required"=true, "description"="idEstatus RegistroTitulo"},
     *   },
     *   statusCodes = {
     *     201 = "Codigo generado cuando la consulta crea un nuevo Registro",
     *     400 = "Codigo generado cuando la consulta responde con errores."
     *   }
     * )
     * @param Request $request the request object
     *
     * @return Response
     */
    public function postRegistroTituloAction(Request $request)
    {
        try {
            $newRegistroTitulo = $this->container->get('app.entity.handler')->post(
                $request->request->all(),
                self::NOMBRE_ENTIDAD
            );
            $routeOptions = array(
                'id' => $newRegistroTitulo->getId(),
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
     * Actualiza una registro de RegistroTitulo existente o Crea un nuevo registro de RegistroTitulo.
     *
     * @ApiDoc(
     *   section = "RegistroTitulo",
     *   description = "Actualiza una registro de RegistroTitulo existente o Crea un nuevo registro de RegistroTitulo.",
     *   parameters={
     *      {"name"="fechaExamen", "dataType"="DateTime", "required"=true, "description"="fechaExamen RegistroTitulo"},
     *      {"name"="grado", "dataType"="string", "required"=true, "description"="grado RegistroTitulo"},
     *      {"name"="fechaExpedicion", "dataType"="DateTime", "required"=false, "description"="fechaExpedicion RegistroTitulo"},
     *      {"name"="fechaEnvioImpresor", "dataType"="DateTime", "required"=false, "description"="fechaEnvioImpresor RegistroTitulo"},
     *      {"name"="fechaEntregaImpresor", "dataType"="DateTime", "required"=false, "description"="fechaEntregaImpresor RegistroTitulo"},
     *      {"name"="idEstudiante", "dataType"="integer", "required"=true, "description"="idEstudiante RegistroTitulo"},
     *      {"name"="idEstatus", "dataType"="integer", "required"=true, "description"="idEstatus RegistroTitulo"},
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
     * @param int $id the RegistroTitulo id
     *
     * @return Response
     *
     * @throws NotFoundHttpException when  not exist
     */
    public function putRegistroTituloAction(Request $request, $id)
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
     * Actualiza un registro de RegistroTitulo existente.
     *
     * @ApiDoc(
     *   section = "RegistroTitulo",
     *   description = "Actualiza un registro de RegistroTitulo existente.",
     *   parameters={
     *      {"name"="fechaExamen", "dataType"="DateTime", "required"=true, "description"="fechaExamen RegistroTitulo"},
     *      {"name"="grado", "dataType"="string", "required"=true, "description"="grado RegistroTitulo"},
     *      {"name"="fechaExpedicion", "dataType"="DateTime", "required"=false, "description"="fechaExpedicion RegistroTitulo"},
     *      {"name"="fechaEnvioImpresor", "dataType"="DateTime", "required"=false, "description"="fechaEnvioImpresor RegistroTitulo"},
     *      {"name"="fechaEntregaImpresor", "dataType"="DateTime", "required"=false, "description"="fechaEntregaImpresor RegistroTitulo"},
     *      {"name"="idEstudiante", "dataType"="integer", "required"=true, "description"="idEstudiante RegistroTitulo"},
     *      {"name"="idEstatus", "dataType"="integer", "required"=true, "description"="idEstatus RegistroTitulo"},
     *   },
     *   statusCodes = {
     *     204 = "Codigo generado cuando la consulta actualiza un Registro",
     *     400 = "Codigo generado cuando la consulta responde con errores."
     *   }
     * )
     *
     *
     * @param Request $request the request object
     * @param int $id the RegistroTitulo id
     *
     * @return Response
     *
     * @throws NotFoundHttpException when RegistroTitulo not exist
     */
    public function patchRegistroTituloAction(Request $request, $id)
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
     * Elimina un registro de RegistroTitulo existente.
     *
     * @ApiDoc(
     *   section = "RegistroTitulo",
     *   description = "Elimina un registro de RegistroTitulo existente.",
     *   statusCodes = {
     *     204 = "Codigo generado cuando la consulta actualiza un Registro",
     *     400 = "Codigo generado cuando la consulta responde con errores."
     *   }
     * )
     *
     *
     * @param int $id the RegistroTitulo id
     *
     * @return Response
     *
     * @throws NotFoundHttpException when RegistroTitulo not exist
     */
    public function deleteRegistroTituloAction($id)
    {
        try {
            if ($this->container->get('app.entity.handler')->delete(
                $this->getOr404($id)
            )
            ) {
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
     * Busca un registro de RegistroTitulo o lanza una excepción 404.
     *
     * @param mixed $id
     *
     * @return RegistroTitulo
     *
     * @throws NotFoundHttpException
     */
    protected function getOr404($id)
    {
        if (!($convenio = $this->container->get('app.entity.handler')->get($id, self::NOMBRE_ENTIDAD))) {
            throw new NotFoundHttpException(sprintf('El recurso \'%s\' no fue encontrado.', $id));
        }
        return $convenio;
    }

    public function exportPDF($listaElementos)
    {
        $html = $this->renderView(
            'formatos/registros_titulo.html.twig',
            array(
                'registrosTitulos' => $listaElementos
            )
        );

        $pdf_filename = tempnam(sys_get_temp_dir(), "pdf");
        $pdf = new TCPDF('L', 'mm', 'Legal', true, 'UTF-8', false);
        $pdf->setCreator('COLSAN');
        $pdf->setPrintHeader(false);
        $pdf->setPrintFooter(false);
        $pdf->SetMargins(PDF_MARGIN_LEFT, PDF_MARGIN_TOP, PDF_MARGIN_RIGHT);
        $pdf->SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);
        $pdf->AddPage('P', 'Legal');

        $pdf->writeHTMLCell($w = 180, $h = 0, $x = '', $y = 10, $html, $border = 0, $ln = 0, $fill = 0, $reseth = true, $align = '', $autopadding = true);
        $pdf->Output(str_replace('.tmp','.pdf',$pdf_filename), 'FI');

        $response = new BinaryFileResponse(str_replace('.tmp','.pdf',$pdf_filename));
        $response->trustXSendfileTypeHeader();
        $response->headers->set('Content-Type', 'application/pdf');
        $response->headers->set('Content-Disposition', 'attachment; filename=' . 'Lista-' . self::NOMBRE_ENTIDAD . '.pdf');
    }


    public static function exportExcel($listaElementos, $phpExcel)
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
        $activeSheet->getColumnDimension('B')->setWidth(50);
        
        for($col = 'A'; $col !== 'F'; $col++) {
            $activeSheet->getColumnDimension($col)->setAutoSize(true);
        }
        
        $drawingobject->setPath('./img/formatos/logo.png');
        $drawingobject->setCoordinates('B1');
        $drawingobject->setWorksheet($activeSheet);
        
        $activeSheet->setCellValue('C1', 'Solicitud de títulos y grados académicos');
        $activeSheet->getStyle('C1')->applyFromArray($styleEncabezado);

        $phpExcelObject->getActiveSheet()->setTitle("Posgrado");

        $i = 4;
        $activeSheet->getStyle('A'.$i.':E'.$i)->applyFromArray($styleHead);
        $activeSheet->setCellValue('A'.$i, 'No.');
        $activeSheet->setCellValue('B'.$i, 'Nombre del graduado');
        $activeSheet->setCellValue('C'.$i, 'Fecha de examen de grado');
        $activeSheet->setCellValue('D'.$i, 'Grado de');
        $activeSheet->setCellValue('E'.$i, 'Fecha de expedición');

        $i++;
        $index = 1;
        foreach ($listaElementos as $elemento) {
            if($elemento->getIdEstudiante()->getIdPromocion()->getIdProgramaDocente()->getIdNivelEstudios()->getId() != 1){
                $activeSheet->setCellValue('A' . $i, $index);
                $activeSheet->setCellValue('B' . $i, ($elemento->getIdEstudiante()) ? $elemento->getIdEstudiante()->getIdDatosPersonales()->getNombreCompleto() : '');
                $activeSheet->setCellValue('C' . $i, $elemento->getFechaExamen()->format('d-m-Y'));
                if($elemento->getIdEstudiante()->getIdDatosPersonales()->getIdSexo()->getValor() == "Femenino"){
                                $activeSheet->setCellValue('D' . $i, str_replace(array("Maestría","Doctorado"),array("Maestra","Doctora"),$elemento->getIdEstudiante()->getIdPromocion()->getIdProgramaDocente()->getDescripcion()));
                            }
                            else{
                                $activeSheet->setCellValue('D' . $i, str_replace(array("Maestría","Doctorado"),array("Maestro","Doctor"),$elemento->getIdEstudiante()->getIdPromocion()->getIdProgramaDocente()->getDescripcion()));
                            }
                if($elemento->getFechaExpedicion() != null){
                    $activeSheet->setCellValue('E' . $i, $elemento->getFechaExpedicion()->format('d-m-Y'));

                }
                $i++;
                $index++;
            }
        }

        $activeSheet = $phpExcelObject->createSheet(1);
        $activeSheet = $phpExcelObject->setActiveSheetIndex(1);
        
        $activeSheet->getRowDimension('1')->setRowHeight(80);
        $activeSheet->getColumnDimension('B')->setWidth(50);
        
        for($col = 'A'; $col !== 'F'; $col++) {
            $activeSheet->getColumnDimension($col)->setAutoSize(true);
        }
        
        $drawingobject2 = $phpExcel->createPHPExcelWorksheetDrawing();
        $drawingobject2->setPath('./img/formatos/logo.png');
        $drawingobject2->setCoordinates('B1');
        $drawingobject2->setWorksheet($activeSheet);
        
        $activeSheet->setCellValue('C1', 'Solicitud de títulos y grados académicos');
        $activeSheet->getStyle('C1')->applyFromArray($styleEncabezado);

        $i = 4;
        $activeSheet->getStyle('A'.$i.':E'.$i)->applyFromArray($styleHead);
        $activeSheet->setCellValue('A'.$i, 'No.');
        $activeSheet->setCellValue('B'.$i, 'Nombre del graduado');
        $activeSheet->setCellValue('C'.$i, 'Fecha de examen profesional');
        $activeSheet->setCellValue('D'.$i, 'Título de');
        $activeSheet->setCellValue('E'.$i, 'Fecha de expedición');

        $i++;
        $index = 1;
        foreach ($listaElementos as $elemento) {
            if($elemento->getIdEstudiante()->getIdPromocion()->getIdProgramaDocente()->getIdNivelEstudios()->getId() == 1){
                $activeSheet->setCellValue('A' . $i, $i-1);
                $activeSheet->setCellValue('B' . $i, ($elemento->getIdEstudiante()) ? $elemento->getIdEstudiante()->getIdDatosPersonales()->getNombreCompleto() : '');
                $activeSheet->setCellValue('C' . $i, $elemento->getFechaExamen()->format('d-m-Y'));
                if($elemento->getIdEstudiante()->getIdDatosPersonales()->getIdSexo()->getValor() == "Femenino"){
                    $activeSheet->setCellValue('D' . $i, str_replace("Licenciatura","Licenciada",$elemento->getIdEstudiante()->getIdPromocion()->getIdProgramaDocente()->getDescripcion()));
                } else {
                    $activeSheet->setCellValue('D' . $i, str_replace("Licenciatura","Licenciado",$elemento->getIdEstudiante()->getIdPromocion()->getIdProgramaDocente()->getDescripcion()));
                }
                if($elemento->getFechaExpedicion() != null) {
                    $activeSheet->setCellValue('E' . $i, $elemento->getFechaExpedicion()->format('d-m-Y'));
                }
                $i++;
                $index++;
            }
        }

        $phpExcelObject->getActiveSheet()->setTitle("Licenciatura");

        $phpExcelObject->setActiveSheetIndex(0);

        $writer = $phpExcel->createWriter($phpExcelObject, 'Excel5');
        $response = $phpExcel->createStreamedResponse($writer);
        // adding headers
        $dispositionHeader = $response->headers->makeDisposition(
            ResponseHeaderBag::DISPOSITION_ATTACHMENT,
            'Lista-' . self::NOMBRE_ENTIDAD . '.xls'
        );
        $response->headers->set('Content-Type', 'text/vnd.ms-excel; charset=utf-8');
        $response->headers->set('Content-Disposition', $dispositionHeader);

        return $response;
    }

    public static function getUrlBaseUrl($currentUrl)
    {
        $exportarArray = explode('api/v1', $currentUrl);
        $urlBaseExport = $exportarArray[0] . 'api/v1/exportar?';
        $exportarArray2 = explode('?', $exportarArray[1]);
        if (count($exportarArray2) > 1) {
            $parametrosUrlArray = explode('&', $exportarArray2[1]);
            foreach ($parametrosUrlArray as $parametroUrl) {
                if (!(preg_match('/^limit/', $parametroUrl) || preg_match('/^pagina/', $parametroUrl))) {
                    $urlBaseExport = $urlBaseExport . $parametroUrl . '&';
                }
            }
        }
        return $urlBaseExport;
    }
}

