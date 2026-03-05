<?php
namespace AppBundle\Controller;

use AppBundle\Entity\ModalidadCalificaciones;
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

class ModalidadCalificacionesController extends FOSRestController
{
    const NOMBRE_ENTIDAD = 'ModalidadCalificaciones';
    /**
     * Lista de registros de ModalidadCalificaciones.
     *
     * @ApiDoc(
     *   section = "ModalidadCalificacion",
     *   description = "Lista de registros de ModalidadCalificaciones.",
     *   statusCodes = {
     *     200 = "Codigo generado cuando la consulta fue correcta",
     *   }
     * )
     *
     * @Annotations\QueryParam(name="pagina", requirements="d+", nullable=true, description="Pagina desde la cual comienza la lista de ModalidadCalificaciones")
     * @Annotations\QueryParam(name="limit", requirements="d+", nullable=true, description="Cuantos registros debe regresar por pagina")
     * @Annotations\QueryParam(name="criterios", nullable=true, description="Criterios de busqueda(campo~valor:IGUAL,campo2~valor:LIKE)")
     * @Annotations\QueryParam(name="ordenamiento", nullable=true, description="Criterios de ordenamiento(campo:ASC,campo2:DESC)")
     *
     * @param Request $request      the request object
     *
     * @return array
     */
    public function getModalidadCalificacionesAction(Request $request)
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
     * Obtiene un registro de un registro ModalidadCalificaciones con un identificador($id)
     *
     * @ApiDoc(
     *   section = "ModalidadCalificacion",
     *   description = "Obtiene un registro de un registro ModalidadCalificaciones con un identificador($id)",
     *   output = "AppBundle\Entity\ModalidadCalificaciones",
     *   statusCodes = {
     *     200 = "Codigo generado cuando la consulta fue correcta",
     *     404 = "Codigo generado cuando la consulta no encontrada registros"
     *   }
     * )
     *
     *
     * @param int $id Identificador del ModalidadCalificaciones
     *
     * @return Response
     *
     * @throws NotFoundHttpException cuando no existe el registro
     */
    public function getModalidadCalificacionAction($id)
    {
        $modalidadCalificacion = $this->getOr404($id);
        $serializer = SerializerBuilder::create()->build();
        $jsonContent = $serializer->serialize($modalidadCalificacion, 'json',
            SerializationContext::create()->enableMaxDepthChecks());
        return json_decode($jsonContent, true);
    }

    /**
     * Crea un nuevo registro ModalidadCalificaciones.
     *
     * @ApiDoc(
     *   section = "ModalidadCalificacion",
     *   description = "Crea un nuevo registro ModalidadCalificaciones.",
     *   parameters={
     *      {"name"="descripcion", "dataType"="string", "required"=true, "description"="Descripcion del Modalidad Calificaciones"},
     *      {"name"="calificacionMaxima", "dataType"="integer", "required"=true, "description"="Calificacion Maxima Modalidad Calificaciones"},
     *      {"name"="calificacionMinima", "dataType"="integer", "required"=true, "description"="Calificacion Minima Modalidad Calificaciones"},
     *      {"name"="calificacionMinimaAprobatoria", "dataType"="integer", "required"=true, "description"="Calificacion Minima Aprobatoria Modalidad Calificaciones"},
     *      {"name"="promedioMinimo", "dataType"="integer", "required"=true, "description"="promedio minimo de Modalidad Calificaciones"},
     *      {"name"="idPromocion", "dataType"="integer", "required"=true, "description"="ID Promocion"},
     *      {"name"="idEstatus", "dataType"="integer", "required"=true, "description"="ID Estatus"},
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
    public function postModalidadCalificacionAction(Request $request)
    {
        try {
            $newModalidadCalificaciones = $this->container->get('app.entity.handler')->post(
                $request->request->all(),
                self::NOMBRE_ENTIDAD
            );
            $routeOptions = array(
                    'id' => $newModalidadCalificaciones->getId(),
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
     * Actualiza una registro de ModalidadCalificaciones existente o Crea un nuevo registro de ModalidadCalificaciones.
     *
     * @ApiDoc(
     *   section = "ModalidadCalificacion",
     *   description = "Actualiza una registro de ModalidadCalificaciones existente o Crea un nuevo registro de ModalidadCalificaciones.",
     *   parameters={
     *      {"name"="descripcion", "dataType"="string", "required"=true, "description"="Descripcion del Modalidad Calificaciones"},
     *      {"name"="calificacionMaxima", "dataType"="integer", "required"=true, "description"="Calificacion Maxima Modalidad Calificaciones"},
     *      {"name"="calificacionMinima", "dataType"="integer", "required"=true, "description"="Calificacion Minima Modalidad Calificaciones"},
     *      {"name"="calificacionMinimaAprobatoria", "dataType"="integer", "required"=true, "description"="Calificacion Minima Aprobatoria Modalidad Calificaciones"},
     *      {"name"="promedioMinimo", "dataType"="integer", "required"=true, "description"="promedio minimo de Modalidad Calificaciones"},
     *      {"name"="idPromocion", "dataType"="integer", "required"=true, "description"="ID Promocion"},
     *      {"name"="idEstatus", "dataType"="integer", "required"=true, "description"="ID Estatus"},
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
     * @param int     $id      the ModalidadCalificaciones id
     *
     * @return Response
     *
     * @throws NotFoundHttpException when  not exist
     */
    public function putModalidadCalificacionAction(Request $request, $id)
    {
        try {
            if (!($modalidadCalificacion = $this->container->get('app.entity.handler')->get($id, self::NOMBRE_ENTIDAD))) {
                $statusCode = Codes::HTTP_CREATED;
                $modalidadCalificacion = $this->container->get('app.entity.handler')->post(
                    $request->request->all(),
                    self::NOMBRE_ENTIDAD
                );
            } else {
                $statusCode = Codes::HTTP_NO_CONTENT;
                $modalidadCalificacion = $this->container->get('app.entity.handler')->put(
                    $modalidadCalificacion,
                    $request->request->all(),
                    self::NOMBRE_ENTIDAD
                );
            }
            $routeOptions = array(
                'id' => $modalidadCalificacion->getId(),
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
     * Actualiza un registro de ModalidadCalificaciones existente.
     *
     * @ApiDoc(
     *   section = "ModalidadCalificacion",
     *   description = "Actualiza un registro de ModalidadCalificaciones existente.",
     *   parameters={
     *      {"name"="descripcion", "dataType"="string", "required"=true, "description"="Descripcion del Modalidad Calificaciones"},
     *      {"name"="calificacionMaxima", "dataType"="integer", "required"=true, "description"="Calificacion Maxima Modalidad Calificaciones"},
     *      {"name"="calificacionMinima", "dataType"="integer", "required"=true, "description"="Calificacion Minima Modalidad Calificaciones"},
     *      {"name"="calificacionMinimaAprobatoria", "dataType"="integer", "required"=true, "description"="Calificacion Minima Aprobatoria Modalidad Calificaciones"},
     *      {"name"="promedioMinimo", "dataType"="integer", "required"=true, "description"="promedio minimo de Modalidad Calificaciones"},
     *      {"name"="idPromocion", "dataType"="integer", "required"=true, "description"="ID Promocion"},
     *      {"name"="idEstatus", "dataType"="integer", "required"=true, "description"="ID Estatus"},
     *   },
     *   statusCodes = {
     *     204 = "Codigo generado cuando la consulta actualiza un Registro",
     *     400 = "Codigo generado cuando la consulta responde con errores."
     *   }
     * )
     *
     *
     * @param Request $request the request object
     * @param int     $id      the ModalidadCalificaciones id
     *
     * @return Response
     *
     * @throws NotFoundHttpException when ModalidadCalificaciones not exist
     */
    public function patchModalidadCalificacionAction(Request $request, $id)
    {
        try {
            $modalidadCalificacion = $this->container->get('app.entity.handler')->patch(
                $this->getOr404($id),
                $request->request->all(),
                self::NOMBRE_ENTIDAD
            );
            $routeOptions = array(
                'id' => $modalidadCalificacion->getId(),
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
     * Elimina un registro de ModalidadCalificaciones existente.
     *
     * @ApiDoc(
     *   section = "ModalidadCalificacion",
     *   description = "Elimina un registro de ModalidadCalificaciones existente.",
     *   statusCodes = {
     *     204 = "Codigo generado cuando la consulta actualiza un Registro",
     *     400 = "Codigo generado cuando la consulta responde con errores."
     *   }
     * )
     *
     *
     * @param int     $id      the ModalidadCalificaciones id
     *
     * @return Response
     *
     * @throws NotFoundHttpException when ModalidadCalificaciones not exist
     */
    public function deleteModalidadCalificacionAction($id)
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
     * Busca un registro de ModalidadCalificaciones o lanza una excepci�n 404.
     *
     * @param mixed $id
     *
     * @return ModalidadCalificaciones
     *
     * @throws NotFoundHttpException
     */
    protected function getOr404($id)
{
    if (!($modalidadCalificacion = $this->container->get('app.entity.handler')->get($id, self::NOMBRE_ENTIDAD))) {
        throw new NotFoundHttpException(sprintf('El recurso \'%s\' no fue encontrado.',$id));
    }
    return $modalidadCalificacion;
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
        
        for($col = 'A'; $col !== 'I'; $col++) {
            $activeSheet->getColumnDimension($col)->setAutoSize(true);
        }
        
        $drawingobject->setPath('./img/formatos/logo.png');
        $drawingobject->setCoordinates('A1');
        $drawingobject->setWorksheet($activeSheet);
        
        $activeSheet->setCellValue('B1', 'Lista de modalidad de calificaciones');
        $activeSheet->getStyle('B1')->applyFromArray($styleEncabezado);        

        $i = 4;
        $activeSheet->getStyle('A'.$i.':H'.$i)->applyFromArray($styleHead);
        $activeSheet->setCellValue('A'.$i, 'Descripción');
        $activeSheet->setCellValue('B'.$i, 'Calificación máxima');
        $activeSheet->setCellValue('C'.$i, 'Calificación mínima');
        $activeSheet->setCellValue('D'.$i, 'Calificación mínima aprobatoria');
        $activeSheet->setCellValue('E'.$i, 'Promedio mínimo');
        $activeSheet->setCellValue('F'.$i, 'Promoción');
        $activeSheet->setCellValue('G'.$i, 'Estatus');
        $activeSheet->setCellValue('H'.$i, 'Última actualización');

        $i++;
        foreach ($listaElementos as $elemento) {
            $activeSheet->setCellValue('A'.$i, $elemento->getDescripcion());
            $activeSheet->setCellValue('B'.$i, $elemento->getCalificacionMaxima());
            $activeSheet->setCellValue('C'.$i, $elemento->getCalificacionMinima());
            $activeSheet->setCellValue('D'.$i, $elemento->getCalificacionMinimaAprobatoria());
            $activeSheet->setCellValue('E'.$i, $elemento->getPromedioMinimo());
            $activeSheet->setCellValue('F'.$i, ($elemento->getIdPromocion()) ? $elemento->getIdPromocion()->getAbreviatura().'-'.
                $elemento->getIdPromocion()->getConsecutivo().'°': '');
            $activeSheet->setCellValue('G'.$i, ($elemento->getIdEstatus()) ? $elemento->getIdEstatus()->getValor() : '');
            $activeSheet->setCellValue('H'.$i, $elemento->getUltimaActualizacion()->format('Y-m-d H:i'));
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
            'formatos/modalidad_calificaciones.html.twig',
            array(
                'MCs' => $listaElementos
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
}

