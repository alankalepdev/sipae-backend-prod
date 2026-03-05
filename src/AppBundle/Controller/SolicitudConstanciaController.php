<?php
namespace AppBundle\Controller;

use AppBundle\Entity\SolicitudConstancia;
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
use AppBundle\Util\Ticket;
use JMS\Serializer\SerializationContext;
use JMS\Serializer\SerializerBuilder;

class SolicitudConstanciaController extends FOSRestController
{
    const NOMBRE_ENTIDAD = 'SolicitudConstancia';
    const ENTIDAD_DATOS_INFORMACION_COLSAN = 'DatosInformacionColsan';
    /**
     * Lista de registros de SolicitudConstancia.
     *
     * @ApiDoc(
     *   section = "SolicitudConstancia",
     *   description = "Lista de registros de SolicitudConstancia.",
     *   statusCodes = {
     *     200 = "Codigo generado cuando la consulta fue correcta",
     *   }
     * )
     *
     * @Annotations\QueryParam(name="pagina", requirements="d+", nullable=true, description="Pagina desde la cual comienza la lista de SolicitudConstancia")
     * @Annotations\QueryParam(name="limit", requirements="d+", nullable=true, description="Cuantos registros debe regresar por pagina")
     * @Annotations\QueryParam(name="criterios", nullable=true, description="Criterios de busqueda(campo~valor:IGUAL,campo2~valor:LIKE)")
     * @Annotations\QueryParam(name="ordenamiento", nullable=true, description="Criterios de ordenamiento(campo:ASC,campo2:DESC)")
     *
     * @param Request $request      the request object
     *
     * @return array
     */
    public function getSolicitudConstanciasAction(Request $request)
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
     * Obtiene un registro de un registro SolicitudConstancia con un identificador($id)
     *
     * @ApiDoc(
     *   section = "SolicitudConstancia",
     *   description = "Obtiene un registro de un registro SolicitudConstancia con un identificador($id)",
     *   output = "AppBundle\Entity\SolicitudConstancia",
     *   statusCodes = {
     *     200 = "Codigo generado cuando la consulta fue correcta",
     *     404 = "Codigo generado cuando la consulta no encontrada registros"
     *   }
     * )
     *
     *
     * @param int $id Identificador del SolicitudConstancia
     *
     * @return Response
     *
     * @throws NotFoundHttpException cuando no existe el registro
     */
    public function getSolicitudConstanciaAction($id)
    {
        $solicitudConstancia = $this->getOr404($id);
        $serializer = SerializerBuilder::create()->build();
        $jsonContent = $serializer->serialize($solicitudConstancia, 'json',
            SerializationContext::create()->enableMaxDepthChecks());
        return json_decode($jsonContent, true);
    }

    /**
     * Crea un nuevo registro SolicitudConstancia.
     *
     * @ApiDoc(
     *   section = "SolicitudConstancia",
     *   description = "Crea un nuevo registro SolicitudConstancia.",
     *   parameters={
     *      {"name"="dirigida", "dataType"="string", "required"=true, "description"="dirigida SolicitudConstancia"},
     *      {"name"="proposito", "dataType"="string", "required"=true, "description"="proposito SolicitudConstancia"},
     *      {"name"="consideraciones", "dataType"="string", "required"=true, "description"="consideraciones SolicitudConstancia"},
     *      {"name"="fechaCreacion", "dataType"="DateTime", "required"=true, "description"="fechaCreacion SolicitudConstancia"},
     *      {"name"="constancia", "dataType"="string", "required"=true, "description"="constancia SolicitudConstancia"},
     *      {"name"="idEstatus", "dataType"="integer", "required"=true, "description"="idEstatus SolicitudConstancia"},
     *      {"name"="idTipoConstancia", "dataType"="integer", "required"=true, "description"="idTipoConstancia SolicitudConstancia"},
     *      {"name"="idEstudiante", "dataType"="integer", "required"=true, "description"="idEstudiante SolicitudConstancia"},
     *      {"name"="html", "dataType"="string", "required"=false, "description"="Html"},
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
    public function postSolicitudConstanciaAction(Request $request)
    {
        try {
            $newSolicitudConstancia = $this->container->get('app.entity.handler')->post(
                $request->request->all(),
                self::NOMBRE_ENTIDAD
            );
            $routeOptions = array(
                    'id' => $newSolicitudConstancia->getId(),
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
     * Actualiza una registro de SolicitudConstancia existente o Crea un nuevo registro de SolicitudConstancia.
     *
     * @ApiDoc(
     *   section = "SolicitudConstancia",
     *   description = "Actualiza una registro de SolicitudConstancia existente o Crea un nuevo registro de SolicitudConstancia.",
     *   parameters={
     *      {"name"="dirigida", "dataType"="string", "required"=true, "description"="dirigida SolicitudConstancia"},
     *      {"name"="proposito", "dataType"="string", "required"=true, "description"="proposito SolicitudConstancia"},
     *      {"name"="consideraciones", "dataType"="string", "required"=true, "description"="consideraciones SolicitudConstancia"},
     *      {"name"="fechaCreacion", "dataType"="DateTime", "required"=true, "description"="fechaCreacion SolicitudConstancia"},
     *      {"name"="constancia", "dataType"="string", "required"=true, "description"="constancia SolicitudConstancia"},
     *      {"name"="idEstatus", "dataType"="integer", "required"=true, "description"="idEstatus SolicitudConstancia"},
     *      {"name"="idTipoConstancia", "dataType"="integer", "required"=true, "description"="idTipoConstancia SolicitudConstancia"},
     *      {"name"="idEstudiante", "dataType"="integer", "required"=true, "description"="idEstudiante SolicitudConstancia"},
     *      {"name"="html", "dataType"="string", "required"=false, "description"="Html"},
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
     * @param int     $id      the SolicitudConstancia id
     *
     * @return Response
     *
     * @throws NotFoundHttpException when  not exist
     */
    public function putSolicitudConstanciaAction(Request $request, $id)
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
     * Actualiza un registro de SolicitudConstancia existente.
     *
     * @ApiDoc(
     *   section = "SolicitudConstancia",
     *   description = "Actualiza un registro de SolicitudConstancia existente.",
     *   parameters={
     *      {"name"="dirigida", "dataType"="string", "required"=true, "description"="dirigida SolicitudConstancia"},
     *      {"name"="proposito", "dataType"="string", "required"=true, "description"="proposito SolicitudConstancia"},
     *      {"name"="consideraciones", "dataType"="string", "required"=true, "description"="consideraciones SolicitudConstancia"},
     *      {"name"="fechaCreacion", "dataType"="DateTime", "required"=true, "description"="fechaCreacion SolicitudConstancia"},
     *      {"name"="constancia", "dataType"="string", "required"=true, "description"="constancia SolicitudConstancia"},
     *      {"name"="idEstatus", "dataType"="integer", "required"=true, "description"="idEstatus SolicitudConstancia"},
     *      {"name"="idTipoConstancia", "dataType"="integer", "required"=true, "description"="idTipoConstancia SolicitudConstancia"},
     *      {"name"="idEstudiante", "dataType"="integer", "required"=true, "description"="idEstudiante SolicitudConstancia"},
     *      {"name"="html", "dataType"="string", "required"=false, "description"="Html"},
     *   },
     *   statusCodes = {
     *     204 = "Codigo generado cuando la consulta actualiza un Registro",
     *     400 = "Codigo generado cuando la consulta responde con errores."
     *   }
     * )
     *
     *
     * @param Request $request the request object
     * @param int     $id      the SolicitudConstancia id
     *
     * @return Response
     *
     * @throws NotFoundHttpException when SolicitudConstancia not exist
     */
    public function patchSolicitudConstanciaAction(Request $request, $id)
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
     * Elimina un registro de SolicitudConstancia existente.
     *
     * @ApiDoc(
     *   section = "SolicitudConstancia",
     *   description = "Elimina un registro de SolicitudConstancia existente.",
     *   statusCodes = {
     *     204 = "Codigo generado cuando la consulta actualiza un Registro",
     *     400 = "Codigo generado cuando la consulta responde con errores."
     *   }
     * )
     *
     *
     * @param int     $id      the SolicitudConstancia id
     *
     * @return Response
     *
     * @throws NotFoundHttpException when SolicitudConstancia not exist
     */
    public function deleteSolicitudConstanciaAction($id)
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
     * Busca un registro de SolicitudConstancia o lanza una excepción 404.
     *
     * @param mixed $id
     *
     * @return SolicitudConstancia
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

    public static function exportExcel($listaElementos, $phpExcel, $request){
        $phpExcelObject = $phpExcel->createPHPExcelObject();

        $activeSheet = $phpExcelObject->setActiveSheetIndex(0);
        $activeSheet->setCellValue('A1', 'Matricula');
        $activeSheet->setCellValue('B1', 'Nombre');
        $activeSheet->setCellValue('C1', 'Fecha Solicitud');
        $activeSheet->setCellValue('D1', 'Estatus');

        $i = 2;
        foreach ($listaElementos as $elemento) {
            $activeSheet->setCellValue('A'.$i, ($elemento->getIdEstudiante()) ?
                $elemento->getIdEstudiante()->getIdMatricula()->getMatriculaCompleta() : ''
            );
            $activeSheet->setCellValue('B'.$i, ($elemento->getIdEstudiante()) ?
                $elemento->getIdEstudiante()->getIdDatosPersonales()->getNombreCompleto() : ''
            );
            $activeSheet->setCellValue('C'.$i, $elemento->getFechaCreacion()->format('Y-m-d'));
            $activeSheet->setCellValue('D'.$i, ($elemento->getIdEstatus()) ? $elemento->getIdEstatus()->getValor() : '');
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
            'formatos/solicitud-constancia.html.twig',
            array(
                'solicitudesConstancia' => $listaElementos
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

    /**
     *
     * Obtiene el pdf para pago de la SolicitudConstancia con un identificador($id)
     *
     * @ApiDoc(
     *   section = "SolicitudConstancia",
     *   description = "Obtiene un registro de un registro SolicitudConstancia con un identificador($id)",
     *   statusCodes = {
     *     200 = "Codigo generado cuando la consulta fue correcta",
     *     404 = "Codigo generado cuando la consulta no encontrada registros"
     *   }
     * )
     *
     *
     * @param int $id Identificador de la SolicitudConstancia
     *
     * @return Response
     *
     * @throws NotFoundHttpException cuando no existe el registro
     */
    public function getPdfPagoAction($id, Request $request)
    {
        $resultadoPDF = '';
        $solicitudConstancia = $this->getOr404($id);
        if($solicitudConstancia){
            $urlBaseExport = $this->getUrlBaseUrlEntidad($request->getUri());
            $currentUrl = str_replace(strtolower(self::NOMBRE_ENTIDAD), 'exportarentidad', $urlBaseExport);
            $idSolicitudConstancia = '&id=' . $id;
            $entidad = '&entidad=' . self::NOMBRE_ENTIDAD;
            $token = '&ticket='.Ticket::generarExportar($request->getClientIp(),self::NOMBRE_ENTIDAD);
            $resultadoPDF = $currentUrl . 'exportarentidad=PDF' . $idSolicitudConstancia. $entidad . $token;

        }

        return $resultadoPDF;
    }

    public function exportEntityPDF($solicitudConstancia, $request){
        //InfoColsan
        $infoColsan = $this->container->get('app.entity.handler')->get(
            3, self::ENTIDAD_DATOS_INFORMACION_COLSAN);


        $htmlLeft = $this->renderView(
            'formatos/pago_constancia_estudios.html.twig',
            array(
                'solicitudConstancia' => $solicitudConstancia,
                'infoColsan' => $infoColsan
            )
        );
        $htmlRigth = '<p style="font-size: 13px;font-family: Helvetica;font-weight: bold;">Sello de Docencia</p>';

        $pdf_filename = tempnam(sys_get_temp_dir(), "pdf");
        $pdf = new TCPDF('L', 'mm', 'MEMO', true, 'UTF-8', false);
        $pdf->SetFillColor(255, 255, 200);

        $pdf->setCreator('COLSAN');
        $pdf->setPrintHeader(false);
        $pdf->setPrintFooter(false);
        $pdf->SetAutoPageBreak(true, PDF_MARGIN_BOTTOM - 15);
        $pdf->SetMargins(PDF_MARGIN_LEFT - 5, PDF_MARGIN_TOP, PDF_MARGIN_RIGHT - 5);
        $pdf->SetAutoPageBreak(TRUE, 0);
        $pdf->AddPage('L','MEMO');

        $pdf->SetLineStyle(array('width' => 0.2, 'color' => array(0,0,0)));
        $pdf->Line(107, 9, $pdf->getPageWidth() - (PDF_MARGIN_RIGHT - 5), 9);
        $pdf->Line(107, 9, 107, $pdf->getPageHeight() - (PDF_MARGIN_BOTTOM - 10));
        $pdf->Line(107, $pdf->getPageHeight() - (PDF_MARGIN_BOTTOM - 10), $pdf->getPageWidth() - (PDF_MARGIN_RIGHT - 5), $pdf->getPageHeight() - (PDF_MARGIN_BOTTOM - 10));
        $pdf->Line($pdf->getPageWidth() - (PDF_MARGIN_RIGHT - 5), 9, $pdf->getPageWidth() - (PDF_MARGIN_RIGHT - 5), $pdf->getPageHeight() - (PDF_MARGIN_BOTTOM - 10));

        $pdf->writeHTMLCell($w = 97, $h = 0, $x = '', $y = 10, $htmlLeft, $border = 0, $ln = 0, $fill = 0, $reseth = true, $align = 'C', $autopadding = true);
        $pdf->writeHTMLCell($w = 0, $h = 0, $x = '', $y = '', $htmlRigth, $border = 0, $ln = 1, $fill = 0, $reseth = true, $align = 'C', $autopadding = true);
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

