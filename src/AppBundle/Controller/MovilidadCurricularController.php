<?php
namespace AppBundle\Controller;

use AppBundle\Entity\MovilidadCurricular;
use AppBundle\Exception\InvalidFormException;
use AppBundle\Exception\BaseDatosException;

use AppBundle\Util\NumeroALetra;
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

class MovilidadCurricularController extends FOSRestController
{
    const NOMBRE_ENTIDAD = 'MovilidadCurricular';
    const ENTIDAD_INFORMACION_COMPLEMENTARIA_MOVILIDAD = 'InformacionComplementariaMovilidad';
    const ENTIDAD_PUESTOS = 'Puestos';
    const ENTIDAD_USUARIOSROLES = 'UsuariosRoles';
    const ENTIDAD_ESTUDIANTE_MATERIA = 'EstudianteMateriaImpartida';
    const ENTIDAD_PROFESOR_MATERIA = 'ProfesorMateria';
    /**
     * Lista de registros de MovilidadCurricular.
     *
     * @ApiDoc(
     *   section = "MovilidadCurricular",
     *   description = "Lista de registros de MovilidadCurricular.",
     *   statusCodes = {
     *     200 = "Codigo generado cuando la consulta fue correcta",
     *   }
     * )
     *
     * @Annotations\QueryParam(name="pagina", requirements="d+", nullable=true, description="Pagina desde la cual comienza la lista de MovilidadCurricular")
     * @Annotations\QueryParam(name="limit", requirements="d+", nullable=true, description="Cuantos registros debe regresar por pagina")
     * @Annotations\QueryParam(name="criterios", nullable=true, description="Criterios de busqueda(campo~valor:IGUAL,campo2~valor:LIKE)")
     * @Annotations\QueryParam(name="ordenamiento", nullable=true, description="Criterios de ordenamiento(campo:ASC,campo2:DESC)")
     *
     * @param Request $request      the request object
     *
     * @return array
     */
    public function getMovilidadesCurricularesAction(Request $request)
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
        $serializer = SerializerBuilder::create()->build();
        $jsonContent = $serializer->serialize($resultados, 'json', SerializationContext::create()->enableMaxDepthChecks());

        return json_decode($jsonContent, true);
    }

    /**
     *
     * Obtiene un registro de un registro MovilidadCurricular con un identificador($id)
     *
     * @ApiDoc(
     *   section = "MovilidadCurricular",
     *   description = "Obtiene un registro de un registro MovilidadCurricular con un identificador($id)",
     *   output = "AppBundle\Entity\MovilidadCurricular",
     *   statusCodes = {
     *     200 = "Codigo generado cuando la consulta fue correcta",
     *     404 = "Codigo generado cuando la consulta no encontrada registros"
     *   }
     * )
     *
     *
     * @param int $id Identificador del MovilidadCurricular
     *
     * @return Response
     *
     * @throws NotFoundHttpException cuando no existe el registro
     */
    public function getMovilidadCurricularAction($id)
    {
        $movilidadCurricular = $this->getOr404($id);
        $serializer = SerializerBuilder::create()->build();
        $jsonContent = $serializer->serialize($movilidadCurricular, 'json',
            SerializationContext::create()->enableMaxDepthChecks());
        return json_decode($jsonContent, true);
    }

    /**
     * Crea un nuevo registro MovilidadCurricular.
     *
     * @ApiDoc(
     *   section = "MovilidadCurricular",
     *   description = "Crea un nuevo registro MovilidadCurricular.",
     *   parameters={
     *      {"name"="materiaCursar", "dataType"="string", "required"=false, "description"="Nombre de la Materia"},
     *      {"name"="nombreContacto", "dataType"="false", "required"=true, "description"="Nombre del Contacto"},
     *      {"name"="puestoContacto", "dataType"="false", "required"=true, "description"="Puesto"},
     *      {"name"="institucionInteres", "dataType"="string", "required"=false, "Institucion"},
     *      {"name"="estancia", "dataType"="string", "required"=false, "estancia"},
     *      {"name"="trabajoCampo", "dataType"="string", "required"=false, "trabajoCampo"},
     *      {"name"="lugar", "dataType"="string", "required"=false, "lugar"},
     *      {"name"="fechaInicio", "dataType"="datetime", "required"=false, "description"="Fecha Inicio"},
     *      {"name"="fechaFin", "dataType"="datetime", "required"=false, "description"="Fecha Fin"},
     *      {"name"="comentario", "dataType"="string", "required"=false, "description"="Comentario de la Movilidad curricular"},
     *      {"name"="comentarioTutor", "dataType"="string", "required"=false, "description"="comentarioTutor de la Movilidad curricular"},
     *      {"name"="idEstatus", "dataType"="integer", "required"=true, "description"="ID de Estatus"},
     *      {"name"="idEstudiante", "dataType"="integer", "required"=true, "description"="ID de Estudiante"},
     *      {"name"="idPais", "dataType"="integer", "required"=true, "description"="ID de Pais"},
     *      {"name"="idConvenio", "dataType"="integer", "required"=true, "description"="ID de Convenio"},
     *      {"name"="idTipoMovilidad", "dataType"="integer", "required"=true, "description"="CatTipoMovilidad de Convenio"},
     *      {"name"="idEstudianteMateriaImpartida", "dataType"="integer", "required"=true, "description"="idEstudianteMateriaImpartida"},
     *      {"name"="idDocumentoMovilidadCurricular", "dataType"="integer", "required"=true, "description"="idDocumentoMovilidadCurricular"},
     *      {"name"="idMateria", "dataType"="integer", "required"=true, "description"="idMateria"},
     *      {"name"="idEstatusTutor", "dataType"="integer", "required"=true, "description"="idEstatusTutor"},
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
    public function postMovilidadCurricularAction(Request $request)
    {
        try {
            $newMovilidadCurricular = $this->container->get('app.entity.handler')->post(
                $request->request->all(),
                self::NOMBRE_ENTIDAD
            );
            $routeOptions = array(
                    'id' => $newMovilidadCurricular->getId(),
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
     * Actualiza una registro de MovilidadCurricular existente o Crea un nuevo registro de MovilidadCurricular.
     *
     * @ApiDoc(
     *   section = "MovilidadCurricular",
     *   description = "Actualiza una registro de MovilidadCurricular existente o Crea un nuevo registro de MovilidadCurricular.",
     *   parameters={
     *      {"name"="materiaCursar", "dataType"="string", "required"=false, "description"="Nombre de la Materia"},
     *      {"name"="nombreContacto", "dataType"="false", "required"=true, "description"="Nombre del Contacto"},
     *      {"name"="puestoContacto", "dataType"="false", "required"=true, "description"="Puesto"},
     *      {"name"="institucionInteres", "dataType"="string", "required"=false, "Institucion"},
     *      {"name"="estancia", "dataType"="string", "required"=false, "estancia"},
     *      {"name"="trabajoCampo", "dataType"="string", "required"=false, "trabajoCampo"},
     *      {"name"="lugar", "dataType"="string", "required"=false, "lugar"},
     *      {"name"="fechaInicio", "dataType"="datetime", "required"=false, "description"="Fecha Inicio"},
     *      {"name"="fechaFin", "dataType"="datetime", "required"=false, "description"="Fecha Fin"},
     *      {"name"="comentario", "dataType"="string", "required"=false, "description"="Comentario de la Movilidad curricular"},
     *      {"name"="comentarioTutor", "dataType"="string", "required"=false, "description"="comentarioTutor de la Movilidad curricular"},
     *      {"name"="idEstatus", "dataType"="integer", "required"=true, "description"="ID de Estatus"},
     *      {"name"="idEstudiante", "dataType"="integer", "required"=true, "description"="ID de Estudiante"},
     *      {"name"="idPais", "dataType"="integer", "required"=true, "description"="ID de Pais"},
     *      {"name"="idConvenio", "dataType"="integer", "required"=true, "description"="ID de Convenio"},
     *      {"name"="idTipoMovilidad", "dataType"="integer", "required"=true, "description"="CatTipoMovilidad de Convenio"},
     *      {"name"="idEstudianteMateriaImpartida", "dataType"="integer", "required"=true, "description"="idEstudianteMateriaImpartida"},
     *      {"name"="idDocumentoMovilidadCurricular", "dataType"="integer", "required"=true, "description"="idDocumentoMovilidadCurricular"},
     *      {"name"="idMateria", "dataType"="integer", "required"=true, "description"="idMateria"},
     *      {"name"="idEstatusTutor", "dataType"="integer", "required"=true, "description"="idEstatusTutor"},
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
     * @param int     $id      the MovilidadCurricular id
     *
     * @return Response
     *
     * @throws NotFoundHttpException when  not exist
     */
    public function putMovilidadCurricularAction(Request $request, $id)
    {
        try {
            if (!($movilidadCurricular = $this->container->get('app.entity.handler')->get($id, self::NOMBRE_ENTIDAD))) {
                $statusCode = Codes::HTTP_CREATED;
                $movilidadCurricular = $this->container->get('app.entity.handler')->post(
                    $request->request->all(),
                    self::NOMBRE_ENTIDAD
                );
            } else {
                $statusCode = Codes::HTTP_NO_CONTENT;
                $movilidadCurricular = $this->container->get('app.entity.handler')->put(
                    $movilidadCurricular,
                    $request->request->all(),
                    self::NOMBRE_ENTIDAD
                );
            }
            $routeOptions = array(
                'id' => $movilidadCurricular->getId(),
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
     * Actualiza un registro de MovilidadCurricular existente.
     *
     * @ApiDoc(
     *   section = "MovilidadCurricular",
     *   description = "Actualiza un registro de MovilidadCurricular existente.",
     *   parameters={
     *      {"name"="materiaCursar", "dataType"="string", "required"=false, "description"="Nombre de la Materia"},
     *      {"name"="nombreContacto", "dataType"="false", "required"=true, "description"="Nombre del Contacto"},
     *      {"name"="puestoContacto", "dataType"="false", "required"=true, "description"="Puesto"},
     *      {"name"="institucionInteres", "dataType"="string", "required"=false, "Institucion"},
     *      {"name"="estancia", "dataType"="string", "required"=false, "estancia"},
     *      {"name"="trabajoCampo", "dataType"="string", "required"=false, "trabajoCampo"},
     *      {"name"="lugar", "dataType"="string", "required"=false, "lugar"},
     *      {"name"="fechaInicio", "dataType"="datetime", "required"=false, "description"="Fecha Inicio"},
     *      {"name"="fechaFin", "dataType"="datetime", "required"=false, "description"="Fecha Fin"},
     *      {"name"="comentario", "dataType"="string", "required"=false, "description"="Comentario de la Movilidad curricular"},
     *      {"name"="comentarioTutor", "dataType"="string", "required"=false, "description"="comentarioTutor de la Movilidad curricular"},
     *      {"name"="idEstatus", "dataType"="integer", "required"=true, "description"="ID de Estatus"},
     *      {"name"="idEstudiante", "dataType"="integer", "required"=true, "description"="ID de Estudiante"},
     *      {"name"="idPais", "dataType"="integer", "required"=true, "description"="ID de Pais"},
     *      {"name"="idConvenio", "dataType"="integer", "required"=true, "description"="ID de Convenio"},
     *      {"name"="idTipoMovilidad", "dataType"="integer", "required"=true, "description"="CatTipoMovilidad de Convenio"},
     *      {"name"="idEstudianteMateriaImpartida", "dataType"="integer", "required"=true, "description"="idEstudianteMateriaImpartida"},
     *      {"name"="idDocumentoMovilidadCurricular", "dataType"="integer", "required"=true, "description"="idDocumentoMovilidadCurricular"},
     *      {"name"="idMateria", "dataType"="integer", "required"=true, "description"="idMateria"},
     *      {"name"="idEstatusTutor", "dataType"="integer", "required"=true, "description"="idEstatusTutor"},
     *   },
     *   statusCodes = {
     *     204 = "Codigo generado cuando la consulta actualiza un Registro",
     *     400 = "Codigo generado cuando la consulta responde con errores."
     *   }
     * )
     *
     *
     * @param Request $request the request object
     * @param int     $id      the MovilidadCurricular id
     *
     * @return Response
     *
     * @throws NotFoundHttpException when MovilidadCurricular not exist
     */
    public function patchMovilidadCurricularAction(Request $request, $id)
    {
        try {
            $movilidadCurricular = $this->container->get('app.entity.handler')->patch(
                $this->getOr404($id),
                $request->request->all(),
                self::NOMBRE_ENTIDAD
            );
            $routeOptions = array(
                'id' => $movilidadCurricular->getId(),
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
     * Elimina un registro de MovilidadCurricular existente.
     *
     * @ApiDoc(
     *   section = "MovilidadCurricular",
     *   description = "Elimina un registro de MovilidadCurricular existente.",
     *   statusCodes = {
     *     204 = "Codigo generado cuando la consulta actualiza un Registro",
     *     400 = "Codigo generado cuando la consulta responde con errores."
     *   }
     * )
     *
     *
     * @param int     $id      the MovilidadCurricular id
     *
     * @return Response
     *
     * @throws NotFoundHttpException when MovilidadCurricular not exist
     */
    public function deleteMovilidadCurricularAction($id)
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
     * Busca un registro de MovilidadCurricular o lanza una excepci�n 404.
     *
     * @param mixed $id
     *
     * @return MovilidadCurricular
     *
     * @throws NotFoundHttpException
     */
    protected function getOr404($id)
    {
        if (!($movilidadCurricular = $this->container->get('app.entity.handler')->get($id, self::NOMBRE_ENTIDAD))) {
            throw new NotFoundHttpException(sprintf('El recurso \'%s\' no fue encontrado.',$id));
        }
        return $movilidadCurricular;
    }

    public function exportPDF($listaElementos, $request){
        $html = $this->renderView(
            'formatos/movilidad-curricular.html.twig',
            array(
                'MovilidadCurricular' => $listaElementos
            )
        );

        $pdf_filename = tempnam(sys_get_temp_dir(), "pdf");
        $pdf = new TCPDF('L', 'mm', 'Legal', true, 'UTF-8', false);
         $PDF_HEADER_LOGO = "../../../../../web/img/formatos/logo.png";//any image file. check correct path.
        $PDF_HEADER_LOGO_WIDTH = "45";
        $PDF_HEADER_TITLE = "Lista de movilidad académica";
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
        for($col = 'B'; $col !== 'H'; $col++) {
            $activeSheet->getColumnDimension($col)->setAutoSize(true);
        }
        
        $drawingobject->setPath('./img/formatos/logo.png');
        $drawingobject->setCoordinates('A1');
        $drawingobject->setWorksheet($activeSheet);
        
        $activeSheet->setCellValue('B1', 'Lista de movilidad académica');
        $activeSheet->getStyle('B1')->applyFromArray($styleEncabezado);
        
        $i = 4;
        $activeSheet->getStyle('A'.$i.':G'.$i)->applyFromArray($styleHead);
        $activeSheet->setCellValue('A'.$i, 'Matricula');
        $activeSheet->setCellValue('B'.$i, 'Nombre del estudiante');
        $activeSheet->setCellValue('C'.$i, 'Programa docente');
        $activeSheet->setCellValue('D'.$i, 'Materia a cursar');
        $activeSheet->setCellValue('E'.$i, 'Institución de interés');
        $activeSheet->setCellValue('F'.$i, 'Estancia');
        $activeSheet->setCellValue('G'.$i, 'Estatus');

        $i++;
        foreach ($listaElementos as $elemento) {
            $activeSheet->setCellValue('A'.$i, ($elemento->getIdEstudiante()) ? $elemento->getIdEstudiante()->getIdMatricula()->getMatriculaCompleta() : '');
            $activeSheet->setCellValue('B'.$i, ($elemento->getIdEstudiante()) ? $elemento->getIdEstudiante()->getIdDatosPersonales()->getNombreCompleto() : '');
            $activeSheet->setCellValue('C'.$i, ($elemento->getIdEstudiante()) ? $elemento->getIdEstudiante()->getIdPromocion()->getIdProgramaDocente()->getAbreviatura() : '');
            $activeSheet->setCellValue('D'.$i, $elemento->getMateriaCursar());
            $activeSheet->setCellValue('E'.$i, $elemento->getInstitucionInteres());
            $activeSheet->setCellValue('F'.$i, $elemento->getEstancia());
            $activeSheet->setCellValue('G'.$i, ($elemento->getIdEstatus()) ? $elemento->getIdEstatus()->getValor() : '');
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

    /**
     *
     * Obtiene formato oficio movilidad de MovilidadCurricular con un identificador($id)
     *
     * @ApiDoc(
     *   section = "MovilidadCurricular",
     *   description = "Obtiene pdf del registro MovilidadCurricular con un identificador($id)",
     *   parameters={
     *      {"name"="formato", "dataType"="string", "required"=true, "description"="formato solicitado"},
     *   },
     *   statusCodes = {
     *     200 = "Codigo generado cuando la consulta fue correcta",
     *     404 = "Codigo generado cuando la consulta no encontrada registros"
     *   }
     * )
     *
     *
     * @param int $id Identificador de la MovilidadCurricular
     *
     * @return Response
     *
     * @throws NotFoundHttpException cuando no existe el registro
     */
    public function getMovilidadCurricularFormatoPdfAction($id,Request $request)
    {
        $resultadoPDF = '';
        $movilidadCurricular = $this->getOr404($id);
        if($movilidadCurricular){
            $urlBaseExport = $this->getUrlBaseUrlEntidad($request->getUri());
            $currentUrl = str_replace(strtolower(self::NOMBRE_ENTIDAD), 'exportarentidad', $urlBaseExport);
            $idMovilidadCurricular = '&id=' . $id;
            $entidad = '&entidad=' . self::NOMBRE_ENTIDAD;
            $token = '&ticket='.Ticket::generarExportar($request->getClientIp(),self::NOMBRE_ENTIDAD);
            $resultadoPDF = $currentUrl . 'exportarentidad=PDF' . $idMovilidadCurricular. $entidad . $token;

        }

        return $resultadoPDF;
    }

    public function exportEntityPDF($movilidadCurricular, $request){
        $exportarAPDF = 'pdf' ;               
        $exportarArray = explode('api/v1', $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']);
        //InformacionComplementariaMovilidad
        $urlBaseExport = $exportarArray[0] . 'api/v1/informacioncomplementariamovilidades';
        $parametros='idMovilidad.id~'.$movilidadCurricular->getId().':IGUAL';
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
                    throw new BaseDatosException('el parametro no puede ir sin especificaciones');
                }
            }
        }
        $listaInfoComplementaria = $this->container->get('app.entity.handler')
            ->all(self::ENTIDAD_INFORMACION_COMPLEMENTARIA_MOVILIDAD,$urlBaseExport, 0, 0, $criterios, 0, $request->getClientIp(), array(), $exportarAPDF);
        $infoComplementaria = array_pop($listaInfoComplementaria['lista']);

        //numero semestre
        $semestre = null;
        if ($movilidadCurricular->getIdEstudiante()) {
            switch ($movilidadCurricular->getIdEstudianteMateriaImpartida()->getIdMateriaImpartida()->getNumeroPeriodo()) {

            // switch ($movilidadCurricular->getIdEstudiante()->getNumPeriodoActual()) {
                case 1: $semestre = 'Primer'; break;
                case 2: $semestre = 'Segundo'; break;
                case 3: $semestre = 'Tercer'; break;
                case 4: $semestre = 'Cuarto'; break;
                case 5: $semestre = 'Quinto'; break;
                case 6: $semestre = 'Sexto'; break;
                case 7: $semestre = 'Séptimo'; break;
                case 8: $semestre = 'Octavo'; break;
                case 9: $semestre = 'Noveno'; break;
                case 10: $semestre = 'Décimo'; break;
            }
        }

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
            ->all(self::ENTIDAD_PUESTOS, $urlBaseExport, 0, 0, $criterios, 0, $request->getClientIp(), array(), $exportarAPDF);
        $director = array_pop($listaPuestos['lista'])->getIdUsuario();
        //verificar firma director docencia
        $pathFirmaDirector = null;
        if ($director)
            if ($director->getIdFirma()) {
                $pathFirmaDirector = $this->container->get('app.entityfile.handler')->getPath(
                    $director->getIdFirma());
                if (!file_exists($pathFirmaDirector)) {
                    $pathFirmaDirector = null;
                }
            }

        //coordinador
        $coordinador = null;
        if ($movilidadCurricular->getIdEstudiante() && $movilidadCurricular->getIdEstudiante()->
            getIdPromocion() && $movilidadCurricular->getIdEstudiante()->getIdPromocion()->
            getIdProgramaDocente()) {
            $urlBaseExport = $exportarArray[0] . 'api/v1/usuariosroles';
            $parametros = 'idRol.id~2:IGUAL,idUsuario.idProgramaDocente.id~' . $movilidadCurricular->
                getIdEstudiante()->getIdPromocion()->getIdProgramaDocente()->getId() . ':IGUAL;AND';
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
            $listaUsuariosRoles = $this->container->get('app.entity.handler')
                ->all(self::ENTIDAD_USUARIOSROLES, $urlBaseExport, 0, 0, $criterios, 0, $request->getClientIp(), array(), $exportarAPDF);
            if ($listaUsuariosRoles['lista'][0])
                $coordinador = array_pop($listaUsuariosRoles['lista'])->getIdUsuario();
        }
        
        //creditos con letra
        $creditos = null;
        if ($movilidadCurricular->getIdMateria()) {
            $creditos = NumeroALetra::convertir($movilidadCurricular->getIdMateria()->getCreditos());
        }

        if ($request->get('formato') == 'ActaCalificacionesFinales') {
            $materiaImpartida=$movilidadCurricular->getIdEstudianteMateriaImpartida()->getIdMateriaImpartida();
            //$materia = strtoupper($movilidadCurricular->getIdMateria()->getDescripcion());
            
            //Coordinador
            $pathFirmaCoordinador = null;
            if ($coordinador)
                if ($coordinador->getIdFirma()) {
                    $pathFirmaCoordinador = $this->container->get('app.entityfile.handler')->getPath(
                        $coordinador->getIdFirma());
                    if (!file_exists($pathFirmaCoordinador)) {
                        $pathFirmaCoordinador = null;
                    }
                }

            //Profesor
            $urlBaseExport = $exportarArray[0] . 'api/v1/profesoresmaterias';
            $parametros='titular~true:IGUAL,idMateriaImpartida.id~'.$materiaImpartida->getId().':IGUAL;AND';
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
                        throw new BaseDatosException('el parametro no puede ir sin especificaciones');
                    }
                }
            }
            $profesoresMaterias = $this->container->get('app.entity.handler')
                ->all(self::ENTIDAD_PROFESOR_MATERIA,$urlBaseExport, 0, 0, $criterios, 0, $request->getClientIp(), array(), $exportarAPDF);
            $profesor = array_pop($profesoresMaterias['lista'])->getIdProfesor();

            $pathFirmaProfesor = null;
            if ($profesor)
                if ($profesor->getIdUsuario()->getIdFirma()) {
                    $pathFirmaProfesor = $this->container->get('app.entityfile.handler')->getPath(
                        $profesor->getIdUsuario()->getIdFirma());
                    if (!file_exists($pathFirmaProfesor)) {
                        $pathFirmaProfesor = null;
                    }
                }


            //Puestos/secretaria
            $urlBaseExport = $exportarArray[0] . 'api/v1/puestos';
            $parametros='idPuesto.id~1:IGUAL,idPuesto.id~4:IGUAL;OR';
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
                        throw new BaseDatosException('el parametro no puede ir sin especificaciones');
                    }
                }
            }
            $puestos = $this->container->get('app.entity.handler')
                ->all(self::ENTIDAD_PUESTOS,$urlBaseExport, 0, 0, $criterios, 0, $request->getClientIp(), array(), $exportarAPDF);
            $director = null;
            $secretaria = null;
            foreach ($puestos['lista'] as $puesto) {
                if ($puesto->getIdPuesto() && $puesto->getIdUsuario()) {
                    if ($puesto->getIdPuesto()->getId() == 1) {
                        $director = $puesto->getIdUsuario();
                    }
                    if ($puesto->getIdPuesto()->getId() == 4) {
                        $secretaria = $puesto->getIdUsuario();
                    }
                }
            }

            $pathFirmaSecretaria = null;
            if ($secretaria)
                if ($secretaria->getIdFirma()) {
                    $pathFirmaSecretaria = $this->container->get('app.entityfile.handler')->getPath(
                        $secretaria->getIdUsuario()->getIdFirma());
                    if (!file_exists($pathFirmaSecretaria)) {
                        $pathFirmaSecretaria = null;
                    }
                }

            $em = $this->getDoctrine()->getEntityManager();
            $docFirmasSimplesActas = $em->getRepository('AppBundle:DocumentoFirmaSimpleActaCalificacion')->findBy(
                array('idActaCalificacion' => $materiaImpartida->getIdActaCalificacion()->getId())
            );

            foreach($docFirmasSimplesActas as $docFirmaSimpleActa)
            {
                switch($docFirmaSimpleActa->getIdRol()->getId())
                {
                    case 1://docencia
                        $pathFirmaDirector = $docFirmaSimpleActa->getIdDocumentoFirmaSimple();
                    break;
                    case 2://coordinador
                        $pathFirmaCoordinador = $docFirmaSimpleActa->getIdDocumentoFirmaSimple();
                    break;
                    case 3://profesor
                        $pathFirmaProfesor = $docFirmaSimpleActa->getIdDocumentoFirmaSimple();
                    break;
                    case 16://secretaria academica
                        $pathFirmaSecretaria = $docFirmaSimpleActa->getIdDocumentoFirmaSimple();
                    break;
                }
            }

            $html = $this->renderView(
                'formatos/acta_calificaciones_movilidad.html.twig',
                array(
                    'movilidadCurricular' => $movilidadCurricular,
                    'semestre' => $semestre,
                    'materiaImpartida' => $materiaImpartida,
                    'coordinador' => $coordinador,
                    'firmaCoordinador' => $pathFirmaCoordinador,
                    'profesor' => $profesor,
                    'firmaProfesor' => $pathFirmaProfesor,
                    'director' => $director,
                    'firmaDirector' => $pathFirmaDirector,
                    'secretaria' => $secretaria,
                    'firmaSecretaria' => $pathFirmaSecretaria,
                    'infoComplementaria' => $infoComplementaria
                )
            );
            
        }else{
            $html = $this->renderView(
                'formatos/oficio_movilidad.html.twig',
                array(
                    'movilidadCurricular' => $movilidadCurricular,
                    'infoComplementaria' => $infoComplementaria,
                    'semestre' => $semestre,
                    'director' => $director,
                    'firmaDirector' => $pathFirmaDirector,
                    'coordinador' => $coordinador,
                    'creditos' => $creditos
                )
            );
        }

        $pdf_filename = tempnam(sys_get_temp_dir(), "pdf");
        $pdf = new TCPDF('L', 'mm', 'LETTER', true, 'UTF-8', false);
        $pdf->SetFillColor(255, 255, 200);


        $pdf->setCreator('COLSAN');
        $pdf->setPrintHeader(false);
        $pdf->setPrintFooter(false);
        $pdf->SetMargins(PDF_MARGIN_LEFT, PDF_MARGIN_TOP, PDF_MARGIN_RIGHT);
        $pdf->SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);
        $pdf->AddPage('P','LETTER');
        $pdf->setCellPaddings(18,0,0,0);
        $pdf->SetMargins(17,0,100,true);
        $pdf->writeHTMLCell($w = 180, $h = 0, $x = '', $y = 10, $html, $border = 0, $ln = 0, $fill = 0, $reseth = true, $align = '', $autopadding = true);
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

    private function NombreCompleto($elemento)
    { 

        // $nombreCompleto = $elemento->getIdEstudiante()->getIdDatosPersonales()->getNombre() . ' ' .
        //     $elemento->getIdEstudiante()->getIdDatosPersonales()->getPrimerApellido() . ' ' .
        //     $elemento->getIdEstudiante()->getIdDatosPersonales()->getSegundoApellido();
        $nombreCompleto = $elemento->getIdEstudiante()->getIdDatosPersonales()->getPrimerApellido() . ' ' .
         $elemento->etIdEstudiante()->getIdDatosPersonales()->getSegundoApellido() . ' ' .
         $elemento->getIdEstudiante()->getIdDatosPersonales()->getNombre();
        return $nombreCompleto;
    }

    private function ProgramaDocente($elemento)
    {
        $programaDocente = $elemento->getIdEstudiante()->getIdPromocion()->getIdProgramaDocente()->getDescripcion();
        return $programaDocente;
    }
}

