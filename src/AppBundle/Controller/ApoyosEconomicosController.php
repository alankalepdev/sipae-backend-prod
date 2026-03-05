<?php
namespace AppBundle\Controller;

use AppBundle\Entity\ApoyosEconomicos;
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

class ApoyosEconomicosController extends FOSRestController
{
    const NOMBRE_ENTIDAD = 'ApoyosEconomicos';
    /**
     * Lista de registros de ApoyoEconomico.
     *
     * @ApiDoc(
     *   section = "ApoyoEconomico",
     *   description = "Lista de registros de ApoyoEconomico.",
     *   statusCodes = {
     *     200 = "Codigo generado cuando la consulta fue correcta",
     *   }
     * )
     *
     * @Annotations\QueryParam(name="pagina", requirements="d+", nullable=true, description="Pagina desde la cual comienza la lista de ApoyosEconomicos")
     * @Annotations\QueryParam(name="limit", requirements="d+", nullable=true, description="Cuantos registros debe regresar por pagina")
     * @Annotations\QueryParam(name="criterios", nullable=true, description="Criterios de busqueda(campo~valor:IGUAL,campo2~valor:LIKE)")
     * @Annotations\QueryParam(name="ordenamiento", nullable=true, description="Criterios de ordenamiento(campo:ASC,campo2:DESC)")
     *
     * @param Request $request      the request object
     *
     * @return array
     */
    public function getApoyosEconomicosAction(Request $request)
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
     * Obtiene un registro de un registro ApoyoEconomico con un identificador($id)
     *
     * @ApiDoc(
     *   section = "ApoyoEconomico",
     *   description = "Obtiene un registro de un registro ApoyoEconomico con un identificador($id)",
     *   output = "AppBundle\Entity\ApoyosEconomicos",
     *   statusCodes = {
     *     200 = "Codigo generado cuando la consulta fue correcta",
     *     404 = "Codigo generado cuando la consulta no encontrada registros"
     *   }
     * )
     *
     *
     * @param int $id Identificador del ApoyoEconomico
     *
     * @return Response
     *
     * @throws NotFoundHttpException cuando no existe el registro
     */
    public function getApoyoEconomicoAction($id)
    {
        $apoyosEconomicos = $this->getOr404($id);
        $serializer = SerializerBuilder::create()->build();
        $jsonContent = $serializer->serialize($apoyosEconomicos, 'json',
            SerializationContext::create()->enableMaxDepthChecks());
        return json_decode($jsonContent, true);
    }

    /**
     * Crea un nuevo registro ApoyoEconomico.
     *
     * @ApiDoc(
     *   section = "ApoyoEconomico",
     *   description = "Crea un nuevo registro ApoyoEconomico.",
     *   parameters={
     *      {"name"="fuenteApoyo", "dataType"="string", "required"=true, "description"="fuenteApoyo ApoyoEconomico"},
     *      {"name"="conceptoApoyo", "dataType"="string", "required"=false, "description"="conceptoApoyo ApoyoEconomico"},
     *      {"name"="cantidad", "dataType"="string", "required"=false, "description"="cantidad ApoyoEconomico"},
     *      {"name"="fecha", "dataType"="DateTime", "required"=false, "description"="fecha ApoyoEconomico"},
     *      {"name"="numeroBeca", "dataType"="string", "required"=false, "description"="numeroBeca ApoyoEconomico"},
     *      {"name"="numeroApoyo", "dataType"="string", "required"=false, "description"="numeroApoyo ApoyoEconomico"},
     *      {"name"="cvuConacyt", "dataType"="string", "required"=false, "description"="cvuConacyt ApoyoEconomico"},
     *      {"name"="observaciones", "dataType"="string", "required"=false, "description"="observaciones ApoyoEconomico"},
     *      {"name"="idEstudiante", "dataType"="integer", "required"=true, "description"="idEstudiante ApoyoEconomico"},
     *      {"name"="idBeca", "dataType"="integer", "required"=true, "description"="idBeca ApoyoEconomico"},
     *      {"name"="idFuenteApoyo", "dataType"="integer", "required"=true, "description"="idFuenteApoyo ApoyoEconomico"},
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
    public function postApoyoEconomicoAction(Request $request)
    {
        try {
            $newApoyosEconomicos = $this->container->get('app.entity.handler')->post(
                $request->request->all(),
                self::NOMBRE_ENTIDAD
            );
            $routeOptions = array(
                    'id' => $newApoyosEconomicos->getId(),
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
     * Actualiza una registro de ApoyoEconomico existente o Crea un nuevo registro de ApoyoEconomico.
     *
     * @ApiDoc(
     *   section = "ApoyoEconomico",
     *   description = "Actualiza una registro de ApoyoEconomico existente o Crea un nuevo registro de ApoyoEconomico.",
     *   parameters={
     *      {"name"="fuenteApoyo", "dataType"="string", "required"=true, "description"="fuenteApoyo ApoyoEconomico"},
     *      {"name"="conceptoApoyo", "dataType"="string", "required"=false, "description"="conceptoApoyo ApoyoEconomico"},
     *      {"name"="cantidad", "dataType"="string", "required"=false, "description"="cantidad ApoyoEconomico"},
     *      {"name"="fecha", "dataType"="DateTime", "required"=false, "description"="fecha ApoyoEconomico"},
     *      {"name"="numeroBeca", "dataType"="string", "required"=false, "description"="numeroBeca ApoyoEconomico"},
     *      {"name"="numeroApoyo", "dataType"="string", "required"=false, "description"="numeroApoyo ApoyoEconomico"},
     *      {"name"="cvuConacyt", "dataType"="string", "required"=false, "description"="cvuConacyt ApoyoEconomico"},
     *      {"name"="observaciones", "dataType"="string", "required"=false, "description"="observaciones ApoyoEconomico"},
     *      {"name"="idEstudiante", "dataType"="integer", "required"=true, "description"="idEstudiante ApoyoEconomico"},
     *      {"name"="idBeca", "dataType"="integer", "required"=true, "description"="idBeca ApoyoEconomico"},
     *      {"name"="idFuenteApoyo", "dataType"="integer", "required"=true, "description"="idFuenteApoyo ApoyoEconomico"},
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
     * @param int     $id      the ApoyoEconomico id
     *
     * @return Response
     *
     * @throws NotFoundHttpException when  not exist
     */
    public function putApoyoEconomicoAction(Request $request, $id)
    {
        try {
            if (!($apoyosEconomicos = $this->container->get('app.entity.handler')->get($id, self::NOMBRE_ENTIDAD))) {
                $statusCode = Codes::HTTP_CREATED;
                $apoyosEconomicos = $this->container->get('app.entity.handler')->post(
                    $request->request->all(),
                    self::NOMBRE_ENTIDAD
                );
            } else {
                $statusCode = Codes::HTTP_NO_CONTENT;
                $apoyosEconomicos = $this->container->get('app.entity.handler')->put(
                    $apoyosEconomicos,
                    $request->request->all(),
                    self::NOMBRE_ENTIDAD
                );
            }
            $routeOptions = array(
                'id' => $apoyosEconomicos->getId(),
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
     * Actualiza un registro de ApoyosEconomicos existente.
     *
     * @ApiDoc(
     *   section = "ApoyoEconomico",
     *   description = "Actualiza un registro de ApoyosEconomicos existente.",
     *   parameters={
     *      {"name"="fuenteApoyo", "dataType"="string", "required"=true, "description"="fuenteApoyo ApoyoEconomico"},
     *      {"name"="conceptoApoyo", "dataType"="string", "required"=false, "description"="conceptoApoyo ApoyoEconomico"},
     *      {"name"="cantidad", "dataType"="string", "required"=false, "description"="cantidad ApoyoEconomico"},
     *      {"name"="fecha", "dataType"="DateTime", "required"=false, "description"="fecha ApoyoEconomico"},
     *      {"name"="numeroBeca", "dataType"="string", "required"=false, "description"="numeroBeca ApoyoEconomico"},
     *      {"name"="numeroApoyo", "dataType"="string", "required"=false, "description"="numeroApoyo ApoyoEconomico"},
     *      {"name"="cvuConacyt", "dataType"="string", "required"=false, "description"="cvuConacyt ApoyoEconomico"},
     *      {"name"="observaciones", "dataType"="string", "required"=false, "description"="observaciones ApoyoEconomico"},
     *      {"name"="idEstudiante", "dataType"="integer", "required"=true, "description"="idEstudiante ApoyoEconomico"},
     *      {"name"="idBeca", "dataType"="integer", "required"=true, "description"="idBeca ApoyoEconomico"},
     *      {"name"="idFuenteApoyo", "dataType"="integer", "required"=true, "description"="idFuenteApoyo ApoyoEconomico"},
     *   },
     *   statusCodes = {
     *     204 = "Codigo generado cuando la consulta actualiza un Registro",
     *     400 = "Codigo generado cuando la consulta responde con errores."
     *   }
     * )
     *
     *
     * @param Request $request the request object
     * @param int     $id      the ApoyoEconomico id
     *
     * @return Response
     *
     * @throws NotFoundHttpException when ApoyoEconomico not exist
     */
    public function patchApoyoEconomicoAction(Request $request, $id)
    {
        try {
            $apoyosEconomicos = $this->container->get('app.entity.handler')->patch(
                $this->getOr404($id),
                $request->request->all(),
                self::NOMBRE_ENTIDAD
            );
            $routeOptions = array(
                'id' => $apoyosEconomicos->getId(),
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
     * Elimina un registro de ApoyoEconomico existente.
     *
     * @ApiDoc(
     *   section = "ApoyoEconomico",
     *   description = "Elimina un registro de ApoyoEconomico existente.",
     *   statusCodes = {
     *     204 = "Codigo generado cuando la consulta actualiza un Registro",
     *     400 = "Codigo generado cuando la consulta responde con errores."
     *   }
     * )
     *
     *
     * @param int     $id      the ApoyoEconomico id
     *
     * @return Response
     *
     * @throws NotFoundHttpException when ApoyoEconomico not exist
     */
    public function deleteApoyoEconomicoAction($id)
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
     * Busca un registro de ApoyoEconomico o lanza una excepción 404.
     *
     * @param mixed $id
     *
     * @return ApoyosEconomicos
     *
     * @throws NotFoundHttpException
     */
    protected function getOr404($id)
{
    if (!($apoyosEconomicos = $this->container->get('app.entity.handler')->get($id, self::NOMBRE_ENTIDAD))) {
        throw new NotFoundHttpException(sprintf('El recurso \'%s\' no fue encontrado.',$id));
    }
    return $apoyosEconomicos;
}

    public function exportPDF($listaElementos, $request){
        $html = $this->renderView(
            'formatos/apoyos_economicos.html.twig',
            array(
                'apoyosEconomicos' => $listaElementos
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
        for($col = 'B'; $col !== 'K'; $col++) {
            $activeSheet->getColumnDimension($col)->setAutoSize(true);
        }
        
        $drawingobject->setPath('./img/formatos/logo.png');
        $drawingobject->setCoordinates('A1');
        $drawingobject->setWorksheet($activeSheet);
        
        $activeSheet->setCellValue('B1', 'Lista de Apoyos económicos');
        $activeSheet->getStyle('B1')->applyFromArray($styleEncabezado);
        
        $i = 4;
        $activeSheet->getStyle('A'.$i.':J'.$i)->applyFromArray($styleHead);
        $activeSheet->setCellValue('A'.$i, 'Fuente de apoyo');
        $activeSheet->setCellValue('B'.$i, 'Concepto de apoyo');
        $activeSheet->setCellValue('C'.$i, 'Cantidad');
        $activeSheet->setCellValue('D'.$i, 'Número de beca');
        $activeSheet->setCellValue('E'.$i, 'Número de apoyo');
        $activeSheet->setCellValue('F'.$i, 'CvuConacyt');
        $activeSheet->setCellValue('G'.$i, 'Observaciones');
        $activeSheet->setCellValue('H'.$i, 'Nombre del estudiante');
        $activeSheet->setCellValue('I'.$i, 'Beca');;
        $activeSheet->setCellValue('J'.$i, 'Fuente de apoyo');

        $i++;
        foreach ($listaElementos as $elemento) {
            $activeSheet->setCellValue('A'.$i, $elemento->getFuenteApoyo());
            $activeSheet->setCellValue('B'.$i, $elemento->getConceptoApoyo());
            $activeSheet->setCellValue('C'.$i, $elemento->getCantidad());
            $activeSheet->setCellValue('D'.$i, $elemento->getNumeroBeca());
            $activeSheet->setCellValue('E'.$i, $elemento->getNumeroApoyo());
            $activeSheet->setCellValue('F'.$i, $elemento->getCvuConacyt());
            $activeSheet->setCellValue('G'.$i, $elemento->getObservaciones());
            $activeSheet->setCellValue('H'.$i, ($elemento->getIdEstudiante()) ? $elemento->getIdEstudiante()->getIdDatosPersonales()->getNombreCompleto() : '');
            $activeSheet->setCellValue('I'.$i, ($elemento->getIdBeca()) ? $elemento->getIdBeca()->getDescripcion() : '');
            $activeSheet->setCellValue('J'.$i, ($elemento->getIdFuenteApoyo()) ? $elemento->getIdFuenteApoyo()->getValor() : '');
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
}

