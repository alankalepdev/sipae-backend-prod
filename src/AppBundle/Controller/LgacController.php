<?php
namespace AppBundle\Controller;

use AppBundle\Entity\Lgac;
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

class LgacController extends FOSRestController
{
    const NOMBRE_ENTIDAD = 'Lgac';
    /**
     * Lista de registros de Lgac.
     *
     * @ApiDoc(
     *   section = "Lgac",
     *   description = "Lista de registros de Lgac.",
     *   statusCodes = {
     *     200 = "Codigo generado cuando la consulta fue correcta",
     *   }
     * )
     *
     * @Annotations\QueryParam(name="pagina", requirements="d+", nullable=true, description="Pagina desde la cual comienza la lista de Lgac")
     * @Annotations\QueryParam(name="limit", requirements="d+", nullable=true, description="Cuantos registros debe regresar por pagina")
     * @Annotations\QueryParam(name="criterios", nullable=true, description="Criterios de busqueda(campo~valor:IGUAL,campo2~valor:LIKE)")
     * @Annotations\QueryParam(name="ordenamiento", nullable=true, description="Criterios de ordenamiento(campo:ASC,campo2:DESC)")
     *
     * @param Request $request      the request object
     *
     * @return array
     */
    public function getLgacSAction(Request $request)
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
     * Obtiene un registro de un registro Lgac con un identificador($id)
     *
     * @ApiDoc(
     *   section = "Lgac",
     *   description = "Obtiene un registro de un registro Lgac con un identificador($id)",
     *   output = "AppBundle\Entity\Lgac",
     *   statusCodes = {
     *     200 = "Codigo generado cuando la consulta fue correcta",
     *     404 = "Codigo generado cuando la consulta no encontrada registros"
     *   }
     * )
     *
     *
     * @param int $id Identificador del Lgac
     *
     * @return Response
     *
     * @throws NotFoundHttpException cuando no existe el registro
     */
    public function getLgacAction($id)
    {
        $Lgac = $this->getOr404($id);
        return $Lgac;
    }

    /**
     * Crea un nuevo registro Lgac.
     *
     * @ApiDoc(
     *   section = "Lgac",
     *   description = "Crea un nuevo registro Lgac.",
     *   parameters={
     *      {"name"="denominacion", "dataType"="string", "required"=true, "description"="Denominacion del Lgac"},
     *      {"name"="fechaInicio", "dataType"="datetime", "required"=true, "description"="Fecha Inicio del Lgac"},
     *      {"name"="fechaFin", "dataType"="datetime", "required"=true, "description"="Fecha Final del Lgac"},
     *      {"name"="tematica", "dataType"="text", "required"=false, "description"="Tematica del Lgac"},
     *      {"name"="idProgramaDocente", "dataType"="integer", "required"=true, "description"="ID Programa Docente"},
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
    public function postLgacAction(Request $request)
    {
        try {
            $newLgac = $this->container->get('app.entity.handler')->post(
                $request->request->all(),
                self::NOMBRE_ENTIDAD
            );
            $routeOptions = array(
                    'id' => $newLgac->getId(),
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
     * Actualiza una registro de Lgac existente o Crea un nuevo registro de Lgac.
     *
     * @ApiDoc(
     *   section = "Lgac",
     *   description = "Actualiza una registro de Lgac existente o Crea un nuevo registro de Lgac.",
      *   parameters={
     *      {"name"="denominacion", "dataType"="string", "required"=true, "description"="Denominacion del Lgac"},
     *      {"name"="fechaInicio", "dataType"="datetime", "required"=true, "description"="Fecha Inicio del Lgac"},
     *      {"name"="fechaFin", "dataType"="datetime", "required"=true, "description"="Fecha Final del Lgac"},
     *      {"name"="tematica", "dataType"="text", "required"=false, "description"="Tematica del Lgac"},
     *      {"name"="idProgramaDocente", "dataType"="integer", "required"=true, "description"="ID Programa Docente"},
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
     * @param int     $id      the Lgac id
     *
     * @return Response
     *
     * @throws NotFoundHttpException when  not exist
     */
    public function putLgacAction(Request $request, $id)
    {
        try {
            if (!($Lgac = $this->container->get('app.entity.handler')->get($id, self::NOMBRE_ENTIDAD))) {
                $statusCode = Codes::HTTP_CREATED;
                $Lgac = $this->container->get('app.entity.handler')->post(
                    $request->request->all(),
                    self::NOMBRE_ENTIDAD
                );
            } else {
                $statusCode = Codes::HTTP_NO_CONTENT;
                $Lgac = $this->container->get('app.entity.handler')->put(
                    $Lgac,
                    $request->request->all(),
                    self::NOMBRE_ENTIDAD
                );
            }
            $routeOptions = array(
                'id' => $Lgac->getId(),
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
     * Actualiza un registro de Lgac existente.
     *
     * @ApiDoc(
     *   section = "Lgac",
     *   description = "Actualiza un registro de Lgac existente.",
     *   parameters={
     *      {"name"="denominacion", "dataType"="string", "required"=true, "description"="Denominacion del Lgac"},
     *      {"name"="fechaInicio", "dataType"="datetime", "required"=true, "description"="Fecha Inicio del Lgac"},
     *      {"name"="fechaFin", "dataType"="datetime", "required"=true, "description"="Fecha Final del Lgac"},
     *      {"name"="tematica", "dataType"="text", "required"=false, "description"="Tematica del Lgac"},
     *      {"name"="idProgramaDocente", "dataType"="integer", "required"=true, "description"="ID Programa Docente"},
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
     * @param int     $id      the Lgac id
     *
     * @return Response
     *
     * @throws NotFoundHttpException when Lgac not exist
     */
    public function patchLgacAction(Request $request, $id)
    {
        try {
            $Lgac = $this->container->get('app.entity.handler')->patch(
                $this->getOr404($id),
                $request->request->all(),
                self::NOMBRE_ENTIDAD
            );
            $routeOptions = array(
                'id' => $Lgac->getId(),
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
     * Elimina un registro de Lgac existente.
     *
     * @ApiDoc(
     *   section = "Lgac",
     *   description = "Elimina un registro de Lgac existente.",
     *   statusCodes = {
     *     204 = "Codigo generado cuando la consulta actualiza un Registro",
     *     400 = "Codigo generado cuando la consulta responde con errores."
     *   }
     * )
     *
     *
     * @param int     $id      the Lgac id
     *
     * @return Response
     *
     * @throws NotFoundHttpException when Lgac not exist
     */
    public function deleteLgacAction($id)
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
     * Busca un registro de Lgac o lanza una excepci�n 404.
     *
     * @param mixed $id
     *
     * @return Lgac
     *
     * @throws NotFoundHttpException
     */
    protected function getOr404($id)
    {
        if (!($Lgac = $this->container->get('app.entity.handler')->get($id, self::NOMBRE_ENTIDAD))) {
            throw new NotFoundHttpException(sprintf('El recurso \'%s\' no fue encontrado.',$id));
        }
        return $Lgac;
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
        
        for($col = 'A'; $col !== 'G'; $col++) {
            $activeSheet->getColumnDimension($col)->setAutoSize(true);
        }
        
        $drawingobject->setPath('./img/formatos/logo.png');
        $drawingobject->setCoordinates('A1');
        $drawingobject->setWorksheet($activeSheet);
        
        $activeSheet->setCellValue('B1', 'Lista de Generación y/o Aplicación del Conocimiento');
        $activeSheet->getStyle('B1')->applyFromArray($styleEncabezado); 
        
        $i = 4;
        $activeSheet->getStyle('A'.$i.':F'.$i)->applyFromArray($styleHead);
        $activeSheet->setCellValue('A'.$i, 'Denominación');
        $activeSheet->setCellValue('B'.$i, 'Fecha inicio');
        $activeSheet->setCellValue('C'.$i, 'Fecha fin');
        $activeSheet->setCellValue('D'.$i, 'Temática');
        $activeSheet->setCellValue('E'.$i, 'Programa docente');
        $activeSheet->setCellValue('F'.$i, 'Estatus');
        
        $i++;
        foreach ($listaElementos as $elemento) {
            $activeSheet->setCellValue('A'.$i, $elemento->getDenominacion());
            $activeSheet->setCellValue('B'.$i, $elemento->getFechaInicio()->format('d-m-Y'));
            $activeSheet->setCellValue('C'.$i, $elemento->getFechaFin()->format('d-m-Y'));
            $activeSheet->setCellValue('D'.$i, $elemento->getTematica());
            $activeSheet->setCellValue('E'.$i, ($elemento->getIdProgramaDocente()) ? $elemento->getIdProgramaDocente()->getDescripcion() : '');
            $activeSheet->setCellValue('F'.$i, ($elemento->getIdEstatus()) ? $elemento->getIdEstatus()->getValor() : '');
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

    public function exportPDF($listaElementos, $request){
        $html = $this->renderView(
            'formatos/lgac.html.twig',
            array(
                'ListaLgac' => $listaElementos
            )
        );

        $pdf_filename = tempnam(sys_get_temp_dir(), "pdf");
        $pdf = new TCPDF('L', 'mm', 'Legal', true, 'UTF-8', false);
        $PDF_HEADER_LOGO = "../../../../../web/img/formatos/logo.png";//any image file. check correct path.
        $PDF_HEADER_LOGO_WIDTH = "45";
        $PDF_HEADER_TITLE = "Línea de Generación y/o Aplicación del Conocimiento";
        $PDF_HEADER_STRING = "";
        $pdf->setHeaderFont(Array(PDF_FONT_NAME_MAIN, "", "14"));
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

