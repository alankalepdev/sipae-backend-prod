<?php
namespace AppBundle\Controller;

use AppBundle\Entity\CatTipoDocumentos;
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

class CatTipoDocumentosController extends FOSRestController
{
    const NOMBRE_ENTIDAD = 'CatTipoDocumentos';
    /**
     * Lista de registros de CatTipoDocumentos.
     *
     * @ApiDoc(
     *   section = "CatTipoDocumento",
     *   description = "Lista de registros de CatTipoDocumentos.",
     *   statusCodes = {
     *     200 = "Codigo generado cuando la consulta fue correcta",
     *   }
     * )
     *
     * @Annotations\QueryParam(name="pagina", requirements="d+", nullable=true, description="Pagina desde la cual comienza la lista de CatTipoDocumentos")
     * @Annotations\QueryParam(name="limit", requirements="d+", nullable=true, description="Cuantos registros debe regresar por pagina")
     * @Annotations\QueryParam(name="criterios", nullable=true, description="Criterios de busqueda(campo~valor:IGUAL,campo2~valor:LIKE)")
     * @Annotations\QueryParam(name="ordenamiento", nullable=true, description="Criterios de ordenamiento(campo:ASC,campo2:DESC)")
     *
     * @param Request $request      the request object
     *
     * @return array
     */
    public function getCatTipoDocumentosAction(Request $request)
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
     * Obtiene un registro de un registro CatTipoDocumentos con un identificador($id)
     *
     * @ApiDoc(
     *   section = "CatTipoDocumento",
     *   description = "Obtiene un registro de un registro CatTipoDocumentos con un identificador($id)",
     *   output = "AppBundle\Entity\CatTipoDocumentos",
     *   statusCodes = {
     *     200 = "Codigo generado cuando la consulta fue correcta",
     *     404 = "Codigo generado cuando la consulta no encontrada registros"
     *   }
     * )
     *
     *
     * @param int $id Identificador del CatTipoDocumentos
     *
     * @return Response
     *
     * @throws NotFoundHttpException cuando no existe el registro
     */
    public function getCatTipoDocumentoAction($id)
    {
        $catTipoDocumento = $this->getOr404($id);
        return $catTipoDocumento;
    }

    /**
     * Crea un nuevo registro CatTipoDocumentos.
     *
     * @ApiDoc(
     *   section = "CatTipoDocumento",
     *   description = "Crea un nuevo registro CatTipoDocumentos.",
     *   parameters={
     *      {"name"="valor", "dataType"="string", "required"=true, "description"="Valor de Tipo de Documento"},
     *      {"name"="activo", "dataType"="boolean", "required"=true, "description"="Activo de Tipo de Documento"},
     *      {"name"="descripcion", "dataType"="string", "required"=false, "description"="Descripcion de Tipo de Documento"},
     *      {"name"="idAreaDocumento", "dataType"="integer", "required"=true, "description"="idAreaDocumento de Documento"},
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
    public function postCatTipoDocumentoAction(Request $request)
    {
        try {
            $newCatTipoDocumentos = $this->container->get('app.entity.handler')->post(
                $request->request->all(),
                self::NOMBRE_ENTIDAD
            );
            $routeOptions = array(
                    'id' => $newCatTipoDocumentos->getId(),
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
     * Actualiza una registro de CatTipoDocumentos existente o Crea un nuevo registro de CatTipoDocumentos.
     *
     * @ApiDoc(
     *   section = "CatTipoDocumento",
     *   description = "Actualiza una registro de CatTipoDocumentos existente o Crea un nuevo registro de CatTipoDocumentos.",
     *   parameters={
     *      {"name"="valor", "dataType"="string", "required"=true, "description"="Valor de Tipo de Documento"},
     *      {"name"="activo", "dataType"="boolean", "required"=true, "description"="Activo de Tipo de Documento"},
     *      {"name"="descripcion", "dataType"="string", "required"=false, "description"="Descripcion de Tipo de Documento"},
     *      {"name"="idAreaDocumento", "dataType"="integer", "required"=true, "description"="idAreaDocumento de Documento"},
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
     * @param int     $id      the CatTipoDocumentos id
     *
     * @return Response
     *
     * @throws NotFoundHttpException when  not exist
     */
    public function putCatTipoDocumentoAction(Request $request, $id)
    {
        try {
            if (!($catTipoDocumento = $this->container->get('app.entity.handler')->get($id, self::NOMBRE_ENTIDAD))) {
                $statusCode = Codes::HTTP_CREATED;
                $catTipoDocumento = $this->container->get('app.entity.handler')->post(
                    $request->request->all(),
                    self::NOMBRE_ENTIDAD
                );
            } else {
                $statusCode = Codes::HTTP_NO_CONTENT;
                $catTipoDocumento = $this->container->get('app.entity.handler')->put(
                    $catTipoDocumento,
                    $request->request->all(),
                    self::NOMBRE_ENTIDAD
                );
            }
            $routeOptions = array(
                'id' => $catTipoDocumento->getId(),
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
     * Actualiza un registro de CatTipoDocumentos existente.
     *
     * @ApiDoc(
     *   section = "CatTipoDocumento",
     *   description = "Actualiza un registro de CatTipoDocumentos existente.",
     *   parameters={
     *      {"name"="valor", "dataType"="string", "required"=true, "description"="Valor de Tipo de Documento"},
     *      {"name"="activo", "dataType"="boolean", "required"=true, "description"="Activo de Tipo de Documento"},
     *      {"name"="descripcion", "dataType"="string", "required"=false, "description"="Descripcion de Tipo de Documento"},
     *      {"name"="idAreaDocumento", "dataType"="integer", "required"=true, "description"="idAreaDocumento de Documento"},
     *   },
     *   statusCodes = {
     *     204 = "Codigo generado cuando la consulta actualiza un Registro",
     *     400 = "Codigo generado cuando la consulta responde con errores."
     *   }
     * )
     *
     *
     * @param Request $request the request object
     * @param int     $id      the CatTipoDocumentos id
     *
     * @return Response
     *
     * @throws NotFoundHttpException when CatTipoDocumentos not exist
     */
    public function patchCatTipoDocumentoAction(Request $request, $id)
    {
        try {
            $catTipoDocumento = $this->container->get('app.entity.handler')->patch(
                $this->getOr404($id),
                $request->request->all(),
                self::NOMBRE_ENTIDAD
            );
            $routeOptions = array(
                'id' => $catTipoDocumento->getId(),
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
     * Elimina un registro de CatTipoDocumentos existente.
     *
     * @ApiDoc(
     *   section = "CatTipoDocumento",
     *   description = "Elimina un registro de CatTipoDocumentos existente.",
     *   statusCodes = {
     *     204 = "Codigo generado cuando la consulta actualiza un Registro",
     *     400 = "Codigo generado cuando la consulta responde con errores."
     *   }
     * )
     *
     *
     * @param int     $id      the CatTipoDocumentos id
     *
     * @return Response
     *
     * @throws NotFoundHttpException when CatTipoDocumentos not exist
     */
    public function deleteCatTipoDocumentoAction($id)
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
     * Busca un registro de CatTipoDocumentos o lanza una excepci�n 404.
     *
     * @param mixed $id
     *
     * @return CatTipoDocumentos
     *
     * @throws NotFoundHttpException
     */
    protected function getOr404($id)
{
    if (!($catTipoDocumento = $this->container->get('app.entity.handler')->get($id, self::NOMBRE_ENTIDAD))) {
        throw new NotFoundHttpException(sprintf('El recurso \'%s\' no fue encontrado.',$id));
    }
    return $catTipoDocumento;
}

    public function exportPDF($listaElementos, $request){
        $html = $this->renderView(
            'formatos/tipo_documento.html.twig',
            array(
                'areaDocs' => $listaElementos
            )
        );

        $pdf_filename = tempnam(sys_get_temp_dir(), "pdf");
        $pdf = new TCPDF('L', 'mm', 'Legal', true, 'UTF-8', false);

         $PDF_HEADER_LOGO = "../../../../../web/img/formatos/logo.png";//any image file. check correct path.
        $PDF_HEADER_LOGO_WIDTH = "45";
        $PDF_HEADER_TITLE = "Lista de tipo de documentos";
        $PDF_HEADER_STRING = "";
        $pdf->setHeaderFont(Array(PDF_FONT_NAME_MAIN, "right", "18"));
       $pdf->SetHeaderData($PDF_HEADER_LOGO, $PDF_HEADER_LOGO_WIDTH, $PDF_HEADER_TITLE, $PDF_HEADER_STRING,array(0,0,0),array(255,255,255));
        $pdf->SetHeaderMargin(10);


        $pdf->setCreator('COLSAN');
        $pdf->setPrintHeader(true);
        $pdf->setPrintFooter(false);
        $pdf->SetMargins(PDF_MARGIN_LEFT, 35, PDF_MARGIN_RIGHT);
        $pdf->SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);
        $pdf->AddPage('P','Legal');

        $pdf->writeHTMLCell($w = 180, $h = 0, $x = '', $y = 10, $html, $border = 0, $ln = 0, $fill = 0, $reseth = true, $align = '', $autopadding = true);
        $pdf->Output(str_replace('.tmp','.pdf',$pdf_filename),'FI');

        $response = new BinaryFileResponse(str_replace('.tmp','.pdf',$pdf_filename));
        $response->trustXSendfileTypeHeader();
        $response->headers->set('Content-Type', 'application/pdf');
        $response->headers->set('Content-Disposition','attachment; filename='.'Lista-'.self::NOMBRE_ENTIDAD.'.pdf');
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
        
        for($col = 'A'; $col !== 'F'; $col++) {
            $activeSheet->getColumnDimension($col)->setAutoSize(true);
        }
        
        $drawingobject->setPath('./img/formatos/logo.png');
        $drawingobject->setCoordinates('A1');
        $drawingobject->setWorksheet($activeSheet);
        
        $activeSheet->setCellValue('B1', 'Lista de tipo de documentos');
        $activeSheet->getStyle('B1')->applyFromArray($styleEncabezado);        

        $i = 4;
        $activeSheet->getStyle('A'.$i.':E'.$i)->applyFromArray($styleHead);
        $activeSheet->setCellValue('A'.$i, 'Nombre del documento');
        $activeSheet->setCellValue('B'.$i, 'Descripción');
        $activeSheet->setCellValue('C'.$i, 'Estatus');
        $activeSheet->setCellValue('D'.$i, 'Área');
        $activeSheet->setCellValue('E'.$i, 'Última actualizacion');

        $i++;
        foreach ($listaElementos as $elemento) {
            $activeSheet->setCellValue('A'.$i, $elemento->getValor());
            $activeSheet->setCellValue('B'.$i, $elemento->getDescripcion());
            $activeSheet->setCellValue('C'.$i, $elemento->getActivo()? 'Activo':'Inactivo');
            $activeSheet->setCellValue('D'.$i, ($elemento->getIdAreaDocumento()) ? $elemento->getIdAreaDocumento()->getValor() : '');
            $activeSheet->setCellValue('E'.$i, $elemento->getUltimaActualizacion()->format('d-m-Y'));

            $i++;
        }

        $phpExcelObject->getActiveSheet()->setTitle(self::NOMBRE_ENTIDAD);
        $phpExcelObject->setActiveSheetIndex(0);


        $writer = $phpExcel->createWriter($phpExcelObject, 'Excel2007');
        $response = $phpExcel->createStreamedResponse($writer);
        // adding headers
        $dispositionHeader = $response->headers->makeDisposition(
            ResponseHeaderBag::DISPOSITION_ATTACHMENT,
            'Lista-'.self::NOMBRE_ENTIDAD.'.xlsx'
        );
        $response->headers->set('Content-Type', 'text/vnd.ms-excel; charset=utf-8');
        $response->headers->set('Content-Disposition', $dispositionHeader);

        return $response;
    }

    public static function getUrlBaseUrl($currentUrl)
    {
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

