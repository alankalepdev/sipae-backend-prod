<?php
namespace AppBundle\Controller;

use AppBundle\Entity\Interesados;
use AppBundle\Exception\InvalidFormException;
use AppBundle\Exception\BaseDatosException;

use FOS\RestBundle\Controller\FOSRestController;
use FOS\RestBundle\Controller\Annotations;
use FOS\RestBundle\Request\ParamFetcherInterface;
use FOS\RestBundle\Util\Codes;

use Nelmio\ApiDocBundle\Annotation\ApiDoc;

use Symfony\Component\Config\Definition\Exception\Exception;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\ResponseHeaderBag;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use \TCPDF;

class InteresadosController extends FOSRestController
{
    const NOMBRE_ENTIDAD = 'Interesados';
    /**
     * Lista de registros de Interesados.
     *
     * @ApiDoc(
     *   section = "Interesado",
     *   description = "Lista de registros de Interesados.",
     *   statusCodes = {
     *     200 = "Codigo generado cuando la consulta fue correcta",
     *   }
     * )
     *
     * @Annotations\QueryParam(name="pagina", requirements="d+", nullable=true, description="Pagina desde la cual comienza la lista de Interesados")
     * @Annotations\QueryParam(name="limit", requirements="d+", nullable=true, description="Cuantos registros debe regresar por pagina")
     * @Annotations\QueryParam(name="criterios", nullable=true, description="Criterios de busqueda(campo~valor:IGUAL,campo2~valor:LIKE)")
     * @Annotations\QueryParam(name="ordenamiento", nullable=true, description="Criterios de ordenamiento(campo:ASC,campo2:DESC)")
     *
     * @param Request $request      the request object
     *
     * @return array
     */
    public function getInteresadosAction(Request $request)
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
     * Obtiene un registro de un registro Interesados con un identificador($id)
     *
     * @ApiDoc(
     *   section = "Interesado",
     *   description = "Obtiene un registro de un registro Interesados con un identificador($id)",
     *   output = "AppBundle\Entity\Interesados",
     *   statusCodes = {
     *     200 = "Codigo generado cuando la consulta fue correcta",
     *     404 = "Codigo generado cuando la consulta no encontrada registros"
     *   }
     * )
     *
     *
     * @param int $id Identificador del Interesados
     *
     * @return Response
     *
     * @throws NotFoundHttpException cuando no existe el registro
     */
    public function getInteresadoAction($id)
    {
        $interesado = $this->getOr404($id);
        return $interesado;
    }

    /**
     * Crea un nuevo registro Interesados.
     *
     * @ApiDoc(
     *   section = "Interesado",
     *   description = "Crea un nuevo registro Interesados.",
     *   parameters={
     *      {"name"="nombre", "dataType"="string", "required"=true, "description"="Nombre del Interesado"},
     *      {"name"="primerApellido", "dataType"="string", "required"=true, "description"="Primer apellido del Interesado"},
     *      {"name"="segundoApellido", "dataType"="string", "required"=true, "description"="Segundo apellido del Interesado"},
     *      {"name"="email", "dataType"="string", "required"=true, "description"="Email del Interesado"},
     *      {"name"="telefono", "dataType"="string", "required"=true, "description"="Telefono del Interesado"},
     *      {"name"="celular", "dataType"="string", "required"=true, "description"="Celular del Interesado"},
     *      {"name"="institucion", "dataType"="string", "required"=true, "description"="Nombre de la institucion del Interesado"},
     *      {"name"="comentarios", "dataType"="string", "required"=true, "description"="Comentarios"},
     *      {"name"="otroMedio", "dataType"="string", "required"=true, "description"="Otros Medios de Contacto a Interesado"},
     *      {"name"="fechaSolicitud", "dataType"="DateTime", "required"=true, "description"="Fecha de Solicitud"},
     *      {"name"="idPromocion", "dataType"="integer", "required"=true, "description"="ID Promocion"},
     *      {"name"="idProgramaDocente", "dataType"="integer", "required"=true, "description"="ID Programa Docente"},
     *      {"name"="idPais", "dataType"="integer", "required"=true, "description"="ID Pais"},
     *      {"name"="idEstatus", "dataType"="integer", "required"=true, "description"="ID Estatus"},
     *      {"name"="idMedioDifucion", "dataType"="integer", "required"=true, "description"="ID Medio Difusion"},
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
    public function postInteresadoAction(Request $request)
    {
        try {
            $newInteresados = $this->container->get('app.entity.handler')->post(
                $request->request->all(),
                self::NOMBRE_ENTIDAD
            );
            $routeOptions = array(
                    'id' => $newInteresados->getId(),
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
        }  catch(Exception $e){
            $errorBodyResponse = array(
                'code' => Codes::HTTP_UNPROCESSABLE_ENTITY,
                'message' => $e->getMessage()
            );
            return $response = new Response(
                json_encode($errorBodyResponse),
                Codes::HTTP_UNPROCESSABLE_ENTITY,
                array('content-type' => 'application/json')
            );
        }
    }
    /**
     * Actualiza una registro de Interesados existente o Crea un nuevo registro de Interesados.
     *
     * @ApiDoc(
     *   section = "Interesado",
     *   description = "Actualiza una registro de Interesados existente o Crea un nuevo registro de Interesados.",
     *   parameters={
     *      {"name"="nombre", "dataType"="string", "required"=true, "description"="Nombre del Interesado"},
     *      {"name"="primerApellido", "dataType"="string", "required"=true, "description"="Primer apellido del Interesado"},
     *      {"name"="segundoApellido", "dataType"="string", "required"=true, "description"="Segundo apellido del Interesado"},
     *      {"name"="email", "dataType"="string", "required"=true, "description"="Email del Interesado"},
     *      {"name"="telefono", "dataType"="string", "required"=true, "description"="Telefono del Interesado"},
     *      {"name"="celular", "dataType"="string", "required"=true, "description"="Celular del Interesado"},
     *      {"name"="institucion", "dataType"="string", "required"=true, "description"="Nombre de la institucion del Interesado"},
     *      {"name"="comentarios", "dataType"="string", "required"=true, "description"="Comentarios"},
     *      {"name"="otroMedio", "dataType"="string", "required"=true, "description"="Otros Medios de Contacto a Interesado"},
     *      {"name"="fechaSolicitud", "dataType"="DateTime", "required"=true, "description"="Fecha de Solicitud"},
     *      {"name"="idPromocion", "dataType"="integer", "required"=true, "description"="ID Promocion"},
     *      {"name"="idProgramaDocente", "dataType"="integer", "required"=true, "description"="ID Programa Docente"},
     *      {"name"="idPais", "dataType"="integer", "required"=true, "description"="ID Pais"},
     *      {"name"="idEstatus", "dataType"="integer", "required"=true, "description"="ID Estatus"},
     *      {"name"="idMedioDifucion", "dataType"="integer", "required"=true, "description"="ID Medio Difusion"},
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
     * @param int     $id      the Interesados id
     *
     * @return Response
     *
     * @throws NotFoundHttpException when  not exist
     */
    public function putInteresadoAction(Request $request, $id)
    {
        try {
            if (!($interesado = $this->container->get('app.entity.handler')->get($id, self::NOMBRE_ENTIDAD))) {
                $statusCode = Codes::HTTP_CREATED;
                $interesado = $this->container->get('app.entity.handler')->post(
                    $request->request->all(),
                    self::NOMBRE_ENTIDAD
                );
            } else {
                $statusCode = Codes::HTTP_NO_CONTENT;
                $interesado = $this->container->get('app.entity.handler')->put(
                    $interesado,
                    $request->request->all(),
                    self::NOMBRE_ENTIDAD
                );
            }
            $routeOptions = array(
                'id' => $interesado->getId(),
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
     * Actualiza un registro de Interesados existente.
     *
     * @ApiDoc(
     *   section = "Interesado",
     *   description = "Actualiza un registro de Interesados existente.",
     *   parameters={
     *      {"name"="nombre", "dataType"="string", "required"=true, "description"="Nombre del Interesado"},
     *      {"name"="primerApellido", "dataType"="string", "required"=true, "description"="Primer apellido del Interesado"},
     *      {"name"="segundoApellido", "dataType"="string", "required"=true, "description"="Segundo apellido del Interesado"},
     *      {"name"="email", "dataType"="string", "required"=true, "description"="Email del Interesado"},
     *      {"name"="telefono", "dataType"="string", "required"=true, "description"="Telefono del Interesado"},
     *      {"name"="celular", "dataType"="string", "required"=true, "description"="Celular del Interesado"},
     *      {"name"="institucion", "dataType"="string", "required"=true, "description"="Nombre de la institucion del Interesado"},
     *      {"name"="comentarios", "dataType"="string", "required"=true, "description"="Comentarios"},
     *      {"name"="otroMedio", "dataType"="string", "required"=true, "description"="Otros Medios de Contacto a Interesado"},
     *      {"name"="fechaSolicitud", "dataType"="DateTime", "required"=true, "description"="Fecha de Solicitud"},
     *      {"name"="idPromocion", "dataType"="integer", "required"=true, "description"="ID Promocion"},
     *      {"name"="idProgramaDocente", "dataType"="integer", "required"=true, "description"="ID Programa Docente"},
     *      {"name"="idPais", "dataType"="integer", "required"=true, "description"="ID Pais"},
     *      {"name"="idEstatus", "dataType"="integer", "required"=true, "description"="ID Estatus"},
     *      {"name"="idMedioDifucion", "dataType"="integer", "required"=true, "description"="ID Medio Difusion"},
     *   },
     *   statusCodes = {
     *     204 = "Codigo generado cuando la consulta actualiza un Registro",
     *     400 = "Codigo generado cuando la consulta responde con errores."
     *   }
     * )
     *
     *
     * @param Request $request the request object
     * @param int     $id      the Interesados id
     *
     * @return Response
     *
     * @throws NotFoundHttpException when Interesados not exist
     */
    public function patchInteresadoAction(Request $request, $id)
    {
        try {
            $interesado = $this->container->get('app.entity.handler')->patch(
                $this->getOr404($id),
                $request->request->all(),
                self::NOMBRE_ENTIDAD
            );
            $routeOptions = array(
                'id' => $interesado->getId(),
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
     * Elimina un registro de Interesados existente.
     *
     * @ApiDoc(
     *   section = "Interesado",
     *   description = "Elimina un registro de Interesados existente.",
     *   statusCodes = {
     *     204 = "Codigo generado cuando la consulta actualiza un Registro",
     *     400 = "Codigo generado cuando la consulta responde con errores."
     *   }
     * )
     *
     *
     * @param int     $id      the Interesados id
     *
     * @return Response
     *
     * @throws NotFoundHttpException when Interesados not exist
     */
    public function deleteInteresadoAction($id)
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
     * Busca un registro de Interesados o lanza una excepci�n 404.
     *
     * @param mixed $id
     *
     * @return Interesados
     *
     * @throws NotFoundHttpException
     */
    protected function getOr404($id)
{
    if (!($interesado = $this->container->get('app.entity.handler')->get($id, self::NOMBRE_ENTIDAD))) {
        throw new NotFoundHttpException(sprintf('El recurso \'%s\' no fue encontrado.',$id));
    }
    return $interesado;
}






    public function exportPDF($listaElementos, $request){





        $html = $this->renderView(
            'formatos/interesados.html.twig',
            array(
                'interesados' => $listaElementos
            )
        );
        
        $pdf_filename = tempnam(sys_get_temp_dir(), "pdf");
        $pdf = new TCPDF('L', 'mm', 'Legal', true, 'UTF-8', false);

        $PDF_HEADER_LOGO = "../../../../../web/img/formatos/logo.png";//any image file. check correct path.
        $PDF_HEADER_LOGO_WIDTH = "45";
        $PDF_HEADER_TITLE = "Lista de interesados";
        $PDF_HEADER_STRING = "";


        $pdf->setHeaderFont(Array(PDF_FONT_NAME_MAIN, "right", "18"));
       $pdf->SetHeaderData($PDF_HEADER_LOGO, $PDF_HEADER_LOGO_WIDTH, $PDF_HEADER_TITLE, $PDF_HEADER_STRING,array(0,0,0),array(255,255,255));
        $pdf->SetHeaderMargin(10);

        $pdf->setCreator('COLSAN');
        $pdf->setPrintHeader(true);
        $pdf->setPrintFooter(false);
        $pdf->SetMargins(PDF_MARGIN_LEFT, "35", PDF_MARGIN_RIGHT);
        $pdf->SetAutoPageBreak(TRUE, 35);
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
        
        $drawingobject->setPath('./img/formatos/logo.png');
        $drawingobject->setCoordinates('A1');
        $drawingobject->setWorksheet($activeSheet);
        
        $activeSheet->setCellValue('B1', 'Lista de interesados');
        $activeSheet->getStyle('B1')->applyFromArray($styleEncabezado);        

        $i = 4;
        $activeSheet->getStyle('A'.$i.':L'.$i)->applyFromArray($styleHead);
        $activeSheet->setCellValue('A'.$i, 'Nombre');
        $activeSheet->setCellValue('B'.$i, 'Correo electrónico');
        $activeSheet->setCellValue('C'.$i, 'Programa Docente');
        $activeSheet->setCellValue('D'.$i, 'Teléfono');
        $activeSheet->setCellValue('E'.$i, 'Celular');
        $activeSheet->setCellValue('F'.$i, 'Institución');
        $activeSheet->setCellValue('G'.$i, 'Otro medio');
        $activeSheet->setCellValue('H'.$i, 'Fecha solicitud');
        $activeSheet->setCellValue('I'.$i, 'País');
        $activeSheet->setCellValue('J'.$i, 'Medio difusión');;
        $activeSheet->setCellValue('K'.$i, 'Estatus');
        $activeSheet->setCellValue('L'.$i, 'Comentarios');

        $i++;
        foreach ($listaElementos as $elemento) {
            $activeSheet->setCellValue('A'.$i, $elemento->getNombreCompleto());
            $activeSheet->setCellValue('B'.$i, $elemento->getEmail());
            $activeSheet->setCellValue('C'.$i, ($elemento->getIdProgramaDocente()) ? $elemento->getIdProgramaDocente()->getDescripcion() : '');
            $activeSheet->setCellValue('D'.$i, $elemento->getTelefono());
            $activeSheet->setCellValue('E'.$i, $elemento->getCelular());
            $activeSheet->setCellValue('F'.$i, $elemento->getInstitucion());
            $activeSheet->setCellValue('G'.$i, $elemento->getOtroMedio());
            $activeSheet->setCellValue('H'.$i, $elemento->getFechaSolicitud()->format('Y-m-d'));
            $activeSheet->setCellValue('I'.$i, ($elemento->getIdPais()) ? $elemento->getIdPais()->getValor() : '');
            $activeSheet->setCellValue('J'.$i, ($elemento->getIdMedioDifucion()) ? $elemento->getIdMedioDifucion()->getValor() : '');
            $activeSheet->setCellValue('K'.$i, ($elemento->getIdEstatus()) ? $elemento->getIdEstatus()->getValor() : '');
            $activeSheet->setCellValue('L'.$i, $elemento->getComentarios());
            $i++;
        }

        for($col = 'A'; $col !== 'M'; $col++) {
            $activeSheet->getColumnDimension($col)->setAutoSize(true);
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

