<?php
namespace AppBundle\Controller;

use AppBundle\Entity\ServiciosSociales;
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

class ServiciosSocialesController extends FOSRestController
{
    const NOMBRE_ENTIDAD = 'ServiciosSociales';
    const ENTIDAD_USUARIOS_ROLES = 'UsuariosRoles';
    const ENTIDAD_PUESTOS = 'Puestos';
    /**
     * Lista de registros de ServicioSocial.
     *
     * @ApiDoc(
     *   section = "ServicioSocial",
     *   description = "Lista de registros de ServicioSocial.",
     *   statusCodes = {
     *     200 = "Codigo generado cuando la consulta fue correcta",
     *   }
     * )
     *
     * @Annotations\QueryParam(name="pagina", requirements="d+", nullable=true, description="Pagina desde la cual comienza la lista de ServiciosSociales")
     * @Annotations\QueryParam(name="limit", requirements="d+", nullable=true, description="Cuantos registros debe regresar por pagina")
     * @Annotations\QueryParam(name="criterios", nullable=true, description="Criterios de busqueda(campo~valor:IGUAL,campo2~valor:LIKE)")
     * @Annotations\QueryParam(name="ordenamiento", nullable=true, description="Criterios de ordenamiento(campo:ASC,campo2:DESC)")
     *
     * @param Request $request      the request object
     *
     * @return array
     */
    public function getServiciosSocialesAction(Request $request)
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
     * Obtiene un registro de un registro ServicioSocial con un identificador($id)
     *
     * @ApiDoc(
     *   section = "ServicioSocial",
     *   description = "Obtiene un registro de un registro ServicioSocial con un identificador($id)",
     *   output = "AppBundle\Entity\ServiciosSociales",
     *   statusCodes = {
     *     200 = "Codigo generado cuando la consulta fue correcta",
     *     404 = "Codigo generado cuando la consulta no encontrada registros"
     *   }
     * )
     *
     *
     * @param int $id Identificador del ServicioSocial
     *
     * @return Response
     *
     * @throws NotFoundHttpException cuando no existe el registro
     */
    public function getServicioSocialAction($id)
    {
        $servicioSocial= $this->getOr404($id);
        $serializer = SerializerBuilder::create()->build();
        $jsonContent = $serializer->serialize($servicioSocial, 'json',
            SerializationContext::create()->enableMaxDepthChecks());
        return json_decode($jsonContent, true);
    }

    /**
     *
     * Obtiene un registro de una constancia de ServicioSocial con un identificador($id)
     *
     * @ApiDoc(
     *   section = "ServicioSocial",
     *   description = "Obtiene una constancia de un registro ServicioSocial con un identificador($id)",
     *   output = "AppBundle\Entity\ServiciosSociales",
     *   statusCodes = {
     *     200 = "Codigo generado cuando la consulta fue correcta",
     *     404 = "Codigo generado cuando la consulta no encontrada registros"
     *   }
     * )
     *
     *
     * @param int $id Identificador del ServicioSocial
     *
     * @return Response
     *
     * @throws NotFoundHttpException cuando no existe el registro
     */
    public function getConstanciaServicioSocialAction($id,Request $request)
    {
        $servicioSocial = $this->getOr404($id);
        if($servicioSocial){
            $urlBaseExport = $this->getUrlBaseUrlEntidad($request->getUri());
            $currentUrl = str_replace(strtolower(self::NOMBRE_ENTIDAD), 'exportarentidad', $urlBaseExport);
            $idServicioSocial = '&id=' . $id;
            $entidad = '&entidad=' . self::NOMBRE_ENTIDAD;
            $token = '&ticket='.Ticket::generarExportar($request->getClientIp(),self::NOMBRE_ENTIDAD);
            $resultadoPDF = $currentUrl . 'exportarentidad=PDF' . $idServicioSocial. $entidad . $token;
        }

        $serializer = SerializerBuilder::create()->build();
        $jsonContent = $serializer->serialize($resultadoPDF, 'json',
            SerializationContext::create()->enableMaxDepthChecks());
        return json_decode($jsonContent, true);
    }



    /**
     * Crea un nuevo registro ServicioSocial.
     *
     * @ApiDoc(
     *   section = "ServicioSocial",
     *   description = "Crea un nuevo registro ServicioSocial.",
     *   parameters={
     *      {"name"="proyecto", "dataType"="string", "required"=true, "description"="proyecto ServicioSocial"},
     *      {"name"="actividades", "dataType"="string", "required"=true, "description"="actividades ServicioSocial"},
     *      {"name"="fechaInicio", "dataType"="DateTime", "required"=true, "description"="fechaInicio ServicioSocial"},
     *      {"name"="fechaFin", "dataType"="DateTime", "required"=true, "description"="fechaFin ServicioSocial"},
     *      {"name"="resoluciones", "dataType"="string", "required"=true, "description"="resoluciones ServicioSocial"},
     *      {"name"="area", "dataType"="string", "required"=false, "description"="area ServicioSocial"},
     *      {"name"="observaciones", "dataType"="string", "required"=true, "description"="observaciones ServicioSocial"},
     *      {"name"="idSolicitudServicio", "dataType"="integer", "required"=true, "description"="idSolicitudServicio ServicioSocial"},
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
    public function postServicioSocialAction(Request $request)
    {
        try {
            $newServiciosSociales = $this->container->get('app.entity.handler')->post(
                $request->request->all(),
                self::NOMBRE_ENTIDAD
            );
            $routeOptions = array(
                    'id' => $newServiciosSociales->getId(),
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
     * Actualiza una registro de ServicioSocial existente o Crea un nuevo registro de ServicioSocial.
     *
     * @ApiDoc(
     *   section = "ServicioSocial",
     *   description = "Actualiza una registro de ServicioSocial existente o Crea un nuevo registro de ServicioSocial.",
     *   parameters={
     *      {"name"="proyecto", "dataType"="string", "required"=true, "description"="proyecto ServicioSocial"},
     *      {"name"="actividades", "dataType"="string", "required"=true, "description"="actividades ServicioSocial"},
     *      {"name"="fechaInicio", "dataType"="DateTime", "required"=true, "description"="fechaInicio ServicioSocial"},
     *      {"name"="fechaFin", "dataType"="DateTime", "required"=true, "description"="fechaFin ServicioSocial"},
     *      {"name"="resoluciones", "dataType"="string", "required"=true, "description"="resoluciones ServicioSocial"},
     *      {"name"="area", "dataType"="string", "required"=false, "description"="area ServicioSocial"},
     *      {"name"="observaciones", "dataType"="string", "required"=true, "description"="observaciones ServicioSocial"},
     *      {"name"="idSolicitudServicio", "dataType"="integer", "required"=true, "description"="idSolicitudServicio ServicioSocial"},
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
     * @param int     $id      the ServicioSocial id
     *
     * @return Response
     *
     * @throws NotFoundHttpException when  not exist
     */
    public function putServicioSocialAction(Request $request, $id)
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
     * Actualiza un registro de ServiciosSociales existente.
     *
     * @ApiDoc(
     *   section = "ServicioSocial",
     *   description = "Actualiza un registro de ServiciosSociales existente.",
     *   parameters={
     *      {"name"="proyecto", "dataType"="string", "required"=true, "description"="proyecto ServicioSocial"},
     *      {"name"="actividades", "dataType"="string", "required"=true, "description"="actividades ServicioSocial"},
     *      {"name"="fechaInicio", "dataType"="DateTime", "required"=true, "description"="fechaInicio ServicioSocial"},
     *      {"name"="fechaFin", "dataType"="DateTime", "required"=true, "description"="fechaFin ServicioSocial"},
     *      {"name"="resoluciones", "dataType"="string", "required"=true, "description"="resoluciones ServicioSocial"},
     *      {"name"="area", "dataType"="string", "required"=false, "description"="area ServicioSocial"},
     *      {"name"="observaciones", "dataType"="string", "required"=true, "description"="observaciones ServicioSocial"},
     *      {"name"="idSolicitudServicio", "dataType"="integer", "required"=true, "description"="idSolicitudServicio ServicioSocial"},
     *   },
     *   statusCodes = {
     *     204 = "Codigo generado cuando la consulta actualiza un Registro",
     *     400 = "Codigo generado cuando la consulta responde con errores."
     *   }
     * )
     *
     *
     * @param Request $request the request object
     * @param int     $id      the ServicioSocial id
     *
     * @return Response
     *
     * @throws NotFoundHttpException when ServicioSocial not exist
     */
    public function patchServicioSocialAction(Request $request, $id)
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
     * Elimina un registro de ServicioSocial existente.
     *
     * @ApiDoc(
     *   section = "ServicioSocial",
     *   description = "Elimina un registro de ServicioSocial existente.",
     *   statusCodes = {
     *     204 = "Codigo generado cuando la consulta actualiza un Registro",
     *     400 = "Codigo generado cuando la consulta responde con errores."
     *   }
     * )
     *
     *
     * @param int     $id      the ServicioSocial id
     *
     * @return Response
     *
     * @throws NotFoundHttpException when ServicioSocial not exist
     */
    public function deleteServicioSocialAction($id)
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
     * Busca un registro de ServicioSocial o lanza una excepción 404.
     *
     * @param mixed $id
     *
     * @return ServiciosSociales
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

    public function exportPDF($listaElementos, $request)
    {
        $html = $this->renderView(
            'formatos/servicio-social.html.twig',
            array(
               'servicioSociales' => $listaElementos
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
        
        for($col = 'B'; $col !== 'F'; $col++) {
            $activeSheet->getColumnDimension($col)->setAutoSize(true);
        }

        $drawingobject->setPath('./img/formatos/logo.png');
        $drawingobject->setCoordinates('A1');
        $drawingobject->setWorksheet($activeSheet);

        $activeSheet->setCellValue('B1', 'Lista de solicitudes de servicio social');
        $activeSheet->getStyle('B1')->applyFromArray($styleEncabezado);        

        $i = 4;
        $activeSheet->getStyle('A'.$i.':E'.$i)->applyFromArray($styleHead); 
        $activeSheet->setCellValue('A'.$i, 'Matrícula');
        $activeSheet->setCellValue('B'.$i, 'Nombre del estudiante');
        $activeSheet->setCellValue('C'.$i, 'Tipo de servicio');
        $activeSheet->setCellValue('D'.$i, 'Fecha de solicitud');
        $activeSheet->setCellValue('E'.$i, 'Estatus');

        $i++;
        foreach ($listaElementos as $elemento) {
           $activeSheet->setCellValue('A'.$i, ($elemento->getIdSolicitudServicio()) ? $elemento->getIdSolicitudServicio()->getIdEstudiante()->getIdMatricula()->getMatriculaCompleta() : '');
           $activeSheet->setCellValue('B'.$i, ($elemento->getIdSolicitudServicio()) ? $elemento->getIdSolicitudServicio()->getIdEstudiante()->getIdDatosPersonales()->getNombreCompleto() : '');
           $activeSheet->setCellValue('C'.$i, ($elemento->getIdSolicitudServicio()) ? $elemento->getIdSolicitudServicio()->getInstitucion() : '');
           $activeSheet->setCellValue('D'.$i, ($elemento->getIdSolicitudServicio()) ? $elemento->getIdSolicitudServicio()->getFechaSolicitud()->format('d-m-Y') : '');
           $activeSheet->setCellValue('E'.$i, ($elemento->getIdSolicitudServicio()) ? $elemento->getIdSolicitudServicio()->getIdEstatus()->getValor() : '');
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

    public function exportEntityPDF($servicioSocial, $request)
    {
        $exportarAPDF = 'PDF';
        $exportarArray = explode('api/v1', $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']);
        //Director docencia
        $urlBaseExport = $exportarArray[0] . 'api/v1/puestos';
        $parametros = 'idPuesto.id~1:IGUAL';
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
                    throw new BaseDatosException('el parametro no puede ir sin especificaciones');
                }
            }
        }
        $listaPuestos = $this->container->get('app.entity.handler')
            ->all(self::ENTIDAD_PUESTOS, $urlBaseExport, 0, 0, $criterios, 0, $request->getClientIp(), array(), $exportarAPDF );
        $coordinador = null;
        if ($listaPuestos['lista'][0])
            $coordinador = array_pop($listaPuestos['lista'])->getIdUsuario();
            
        $pathFirmaCoordinador = null;
        if ($coordinador)
            if ($coordinador->getIdFirma()) {
                $pathFirmaCoordinador = $this->container->get('app.entityfile.handler')->getPath(
                        $coordinador->getIdFirma());
                if (!file_exists($pathFirmaCoordinador)) {
                    $pathFirmaCoordinador = null;
                }
            }

        $html = $this->renderView(
            'formatos/constancia-servicio-social.html.twig',
            array(
                'servicioSocial'=>$servicioSocial,
                'coordinador' => $coordinador,
                'firmaCoordinador' => $pathFirmaCoordinador
            )
        );

        $pdf_filename = tempnam(sys_get_temp_dir(), "pdf");
        $pdf = new TCPDF('L', 'mm', 'Legal', true, 'UTF-8', false);
        $pdf->SetFillColor(255, 255, 200);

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

    public static function getUrlBaseUrlEntidad($currentUrl)
    {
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

