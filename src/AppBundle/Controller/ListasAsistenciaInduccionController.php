<?php
namespace AppBundle\Controller;

use AppBundle\Entity\ListasAsistenciaInduccion;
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

class ListasAsistenciaInduccionController extends FOSRestController
{
    const NOMBRE_ENTIDAD = 'ListasAsistenciaInduccion';
    /**
     * Lista de registros de ListasAsistenciaInduccion.
     *
     * @ApiDoc(
     *   section = "AsistenciaInduccion",
     *   description = "Lista de registros de ListasAsistenciaInduccion.",
     *   statusCodes = {
     *     200 = "Codigo generado cuando la consulta fue correcta",
     *   }
     * )
     *
     * @Annotations\QueryParam(name="pagina", requirements="d+", nullable=true, description="Pagina desde la cual comienza la lista de ListasAsistenciaInduccion")
     * @Annotations\QueryParam(name="limit", requirements="d+", nullable=true, description="Cuantos registros debe regresar por pagina")
     * @Annotations\QueryParam(name="criterios", nullable=true, description="Criterios de busqueda(campo~valor:IGUAL,campo2~valor:LIKE)")
     * @Annotations\QueryParam(name="ordenamiento", nullable=true, description="Criterios de ordenamiento(campo:ASC,campo2:DESC)")
     *
     * @param Request $request      the request object
     *
     * @return array
     */
    public function getListasAsistenciaInduccionAction(Request $request)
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
        return $resultados;
    }

    /**
     *
     * Obtiene un registro de un registro ListasAsistenciaInduccion con un identificador($id)
     *
     * @ApiDoc(
     *   section = "AsistenciaInduccion",
     *   description = "Obtiene un registro de un registro ListasAsistenciaInduccion con un identificador($id)",
     *   output = "AppBundle\Entity\ListasAsistenciaInduccion",
     *   statusCodes = {
     *     200 = "Codigo generado cuando la consulta fue correcta",
     *     404 = "Codigo generado cuando la consulta no encontrada registros"
     *   }
     * )
     *
     *
     * @param int $id Identificador del ListasAsistenciaInduccion
     *
     * @return Response
     *
     * @throws NotFoundHttpException cuando no existe el registro
     */
    public function getAsistenciaInduccionAction($id)
    {
        $asistenciaInduccion = $this->getOr404($id);
        return $asistenciaInduccion;
    }

    /**
     * Crea un nuevo registro ListasAsistenciaInduccion.
     *
     * @ApiDoc(
     *   section = "AsistenciaInduccion",
     *   description = "Crea un nuevo registro ListasAsistenciaInduccion.",
     *   parameters={
     *      {"name"="horario", "dataType"="datetime", "required"=true, "description"="Horario de la Induccion"},
     *      {"name"="idSala", "dataType"="integer", "required"=true, "description"="Id Sala de la Induccion"},
     *      {"name"="idTipo", "dataType"="integer", "required"=true, "description"="Id Tipo de la Induccion"},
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
    public function postAsistenciaInduccionAction(Request $request)
    {
        try {
            $newListasAsistenciaInduccion = $this->container->get('app.entity.handler')->post(
                $request->request->all(),
                self::NOMBRE_ENTIDAD
            );
            $routeOptions = array(
                    'id' => $newListasAsistenciaInduccion->getId(),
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
     * Actualiza una registro de ListasAsistenciaInduccion existente o Crea un nuevo registro de ListasAsistenciaInduccion.
     *
     * @ApiDoc(
     *   section = "AsistenciaInduccion",
     *   description = "Actualiza una registro de ListasAsistenciaInduccion existente o Crea un nuevo registro de ListasAsistenciaInduccion.",
     *   parameters={
     *      {"name"="horario", "dataType"="datetime", "required"=true, "description"="Horario de la Induccion"},
     *      {"name"="idSala", "dataType"="integer", "required"=true, "description"="Id Sala de la Induccion"},
     *      {"name"="idTipo", "dataType"="integer", "required"=true, "description"="Id Tipo de la Induccion"},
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
     * @param int     $id      the ListasAsistenciaInduccion id
     *
     * @return Response
     *
     * @throws NotFoundHttpException when  not exist
     */
    public function putAsistenciaInduccionAction(Request $request, $id)
    {
        try {
            if (!($asistenciaInduccion = $this->container->get('app.entity.handler')->get($id, self::NOMBRE_ENTIDAD))) {
                $statusCode = Codes::HTTP_CREATED;
                $asistenciaInduccion = $this->container->get('app.entity.handler')->post(
                    $request->request->all(),
                    self::NOMBRE_ENTIDAD
                );
            } else {
                $statusCode = Codes::HTTP_NO_CONTENT;
                $asistenciaInduccion = $this->container->get('app.entity.handler')->put(
                    $asistenciaInduccion,
                    $request->request->all(),
                    self::NOMBRE_ENTIDAD
                );
            }
            $routeOptions = array(
                'id' => $asistenciaInduccion->getId(),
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
     * Actualiza un registro de ListasAsistenciaInduccion existente.
     *
     * @ApiDoc(
     *   section = "AsistenciaInduccion",
     *   description = "Actualiza un registro de ListasAsistenciaInduccion existente.",
     *   parameters={
     *      {"name"="horario", "dataType"="datetime", "required"=true, "description"="Horario de la Induccion"},
     *      {"name"="idSala", "dataType"="integer", "required"=true, "description"="Id Sala de la Induccion"},
     *      {"name"="idTipo", "dataType"="integer", "required"=true, "description"="Id Tipo de la Induccion"},
     *   },
     *   statusCodes = {
     *     204 = "Codigo generado cuando la consulta actualiza un Registro",
     *     400 = "Codigo generado cuando la consulta responde con errores."
     *   }
     * )
     *
     *
     * @param Request $request the request object
     * @param int     $id      the ListasAsistenciaInduccion id
     *
     * @return Response
     *
     * @throws NotFoundHttpException when ListasAsistenciaInduccion not exist
     */
    public function patchAsistenciaInduccionAction(Request $request, $id)
    {
        try {
            $asistenciaInduccion = $this->container->get('app.entity.handler')->patch(
                $this->getOr404($id),
                $request->request->all(),
                self::NOMBRE_ENTIDAD
            );
            $routeOptions = array(
                'id' => $asistenciaInduccion->getId(),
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
     * Elimina un registro de ListasAsistenciaInduccion existente.
     *
     * @ApiDoc(
     *   section = "AsistenciaInduccion",
     *   description = "Elimina un registro de ListasAsistenciaInduccion existente.",
     *   statusCodes = {
     *     204 = "Codigo generado cuando la consulta actualiza un Registro",
     *     400 = "Codigo generado cuando la consulta responde con errores."
     *   }
     * )
     *
     *
     * @param int     $id      the ListasAsistenciaInduccion id
     *
     * @return Response
     *
     * @throws NotFoundHttpException when ListasAsistenciaInduccion not exist
     */
    public function deleteAsistenciaInduccionAction($id)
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
     * Busca un registro de ListasAsistenciaInduccion o lanza una excepci�n 404.
     *
     * @param mixed $id
     *
     * @return ListasAsistenciaInduccion
     *
     * @throws NotFoundHttpException
     */
    protected function getOr404($id)
    {
        if (!($asistenciaInduccion = $this->container->get('app.entity.handler')->get($id, self::NOMBRE_ENTIDAD))) {
            throw new NotFoundHttpException(sprintf('El recurso \'%s\' no fue encontrado.',$id));
        }
        return $asistenciaInduccion;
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
        
        $activeSheet->setCellValue('B1', 'Lista de asistencia inducción');
        $activeSheet->getStyle('B1')->applyFromArray($styleEncabezado);
        
        
        $i = 4;
        $activeSheet->getStyle('A'.$i.':L'.$i)->applyFromArray($styleHead);
        $activeSheet->setCellValue('A'.$i, 'Sala');
        $activeSheet->setCellValue('B'.$i, 'Fecha');
        $activeSheet->setCellValue('C'.$i, 'Horario');
        $activeSheet->setCellValue('D'.$i, 'Departamento');

        $i++;
        foreach ($listaElementos as $elemento) {
            $activeSheet->setCellValue('A'.$i, ($elemento->getIdSala()) ? $elemento->getIdSala()->getDescripcion() : '');
            $activeSheet->setCellValue('B'.$i, $elemento->getHorario()->format('d-m-Y'));
            $activeSheet->setCellValue('C'.$i, $elemento->getHorario()->format('H:i'));
            $activeSheet->setCellValue('D'.$i, ($elemento->getIdTipo()) ? $elemento->getIdTipo()->getValor() : '');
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
            'formatos/lista-asistencia-induccion.html.twig',
            array(
                'listaAsistenciaInduccion' => $listaElementos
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

