<?php
namespace AppBundle\Controller;

use AppBundle\Entity\Materias;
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

class MateriasController extends FOSRestController
{
    const NOMBRE_ENTIDAD = 'Materias';
    /**
     * Lista de registros de Materias.
     *
     * @ApiDoc(
     *   section = "Materia",
     *   description = "Lista de registros de Materias.",
     *   statusCodes = {
     *     200 = "Codigo generado cuando la consulta fue correcta",
     *   }
     * )
     *
     * @Annotations\QueryParam(name="pagina", requirements="d+", nullable=true, description="Pagina desde la cual comienza la lista de Materias")
     * @Annotations\QueryParam(name="limit", requirements="d+", nullable=true, description="Cuantos registros debe regresar por pagina")
     * @Annotations\QueryParam(name="criterios", nullable=true, description="Criterios de busqueda(campo~valor:IGUAL,campo2~valor:LIKE)")
     * @Annotations\QueryParam(name="ordenamiento", nullable=true, description="Criterios de ordenamiento(campo:ASC,campo2:DESC)")
     *
     * @param Request $request      the request object
     *
     * @return array
     */
    public function getMateriasAction(Request $request)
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
     * Obtiene un registro de un registro Materias con un identificador($id)
     *
     * @ApiDoc(
     *   section = "Materia",
     *   description = "Obtiene un registro de un registro Materias con un identificador($id)",
     *   output = "AppBundle\Entity\Materias",
     *   statusCodes = {
     *     200 = "Codigo generado cuando la consulta fue correcta",
     *     404 = "Codigo generado cuando la consulta no encontrada registros"
     *   }
     * )
     *
     *
     * @param int $id Identificador del Materias
     *
     * @return Response
     *
     * @throws NotFoundHttpException cuando no existe el registro
     */
    public function getMateriaAction($id)
    {
        $materia = $this->getOr404($id);
        return $materia;
    }

    /**
     * Crea un nuevo registro Materias.
     *
     * @ApiDoc(
     *   section = "Materia",
     *   description = "Crea un nuevo registro Materias.",
     *   parameters={
     *      {"name"="clave", "dataType"="string", "required"=true, "description"="Clave de la Materia"},
     *      {"name"="descripcion", "dataType"="string", "required"=true, "description"="Descripcion de la Materia"},
     *      {"name"="creditos", "dataType"="integer", "required"=true, "description"="Creditos de la Materia"},
     *      {"name"="horasDocente", "dataType"="integer", "required"=true, "description"="Horas Docente de la Materia"},
     *      {"name"="horasIndependiente", "dataType"="integer", "required"=true, "description"="Horas Independiente de la Materia"},
     *      {"name"="totalHoras", "dataType"="integer", "required"=true, "description"="Total Horas de la Materia"},
     *      {"name"="modalidad", "dataType"="string", "required"=true, "description"="Modalidad de la Materia"},
     *      {"name"="objectivo", "dataType"="string", "required"=true, "description"="Objetivo de la Materia"},
     *      {"name"="sesiones", "dataType"="integer", "required"=true, "description"="Sesiones de la Materia"},
     *      {"name"="idArchivoTemasDesarrollar", "dataType"="integer", "required"=true, "description"="ID Temas a Desarrollar"},
     *      {"name"="idTipo", "dataType"="integer", "required"=true, "description"="ID Tipo"},
     *      {"name"="idEstatus", "dataType"="integer", "required"=true, "description"="ID Estatus"},
     *      {"name"="idArchivoProgramaBase", "dataType"="integer", "required"=true, "description"="idArchivoProgramaBase de la Materia"},
     *      {"name"="idProgramaDocente", "dataType"="integer", "required"=true, "description"="idProgramaDocente"},
     *      {"name"="idSeriacion", "dataType"="integer", "required"=true, "description"="idSeriacion"},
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
    public function postMateriaAction(Request $request)
    {
        try {
            $newMaterias = $this->container->get('app.entity.handler')->post(
                $request->request->all(),
                self::NOMBRE_ENTIDAD
            );
            $routeOptions = array(
                    'id' => $newMaterias->getId(),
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
     * Actualiza una registro de Materias existente o Crea un nuevo registro de Materias.
     *
     * @ApiDoc(
     *   section = "Materia",
     *   description = "Actualiza una registro de Materias existente o Crea un nuevo registro de Materias.",
     *   parameters={
     *      {"name"="clave", "dataType"="string", "required"=true, "description"="Clave de la Materia"},
     *      {"name"="descripcion", "dataType"="string", "required"=true, "description"="Descripcion de la Materia"},
     *      {"name"="creditos", "dataType"="integer", "required"=true, "description"="Creditos de la Materia"},
     *      {"name"="horasDocente", "dataType"="integer", "required"=true, "description"="Horas Docente de la Materia"},
     *      {"name"="horasIndependiente", "dataType"="integer", "required"=true, "description"="Horas Independiente de la Materia"},
     *      {"name"="totalHoras", "dataType"="integer", "required"=true, "description"="Total Horas de la Materia"},
     *      {"name"="modalidad", "dataType"="string", "required"=true, "description"="Modalidad de la Materia"},
     *      {"name"="objectivo", "dataType"="string", "required"=true, "description"="Objetivo de la Materia"},
     *      {"name"="sesiones", "dataType"="integer", "required"=true, "description"="Sesiones de la Materia"},
     *      {"name"="idArchivoTemasDesarrollar", "dataType"="integer", "required"=true, "description"="ID Temas a Desarrollar"},
     *      {"name"="idTipo", "dataType"="integer", "required"=true, "description"="ID Tipo"},
     *      {"name"="idEstatus", "dataType"="integer", "required"=true, "description"="ID Estatus"},
     *      {"name"="idArchivoProgramaBase", "dataType"="integer", "required"=true, "description"="idArchivoProgramaBase de la Materia"},
     *      {"name"="idProgramaDocente", "dataType"="integer", "required"=true, "description"="idProgramaDocente"},
     *      {"name"="idSeriacion", "dataType"="integer", "required"=true, "description"="idSeriacion"},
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
     * @param int     $id      the Materias id
     *
     * @return Response
     *
     * @throws NotFoundHttpException when  not exist
     */
    public function putMateriaAction(Request $request, $id)
    {
        try {
            if (!($materia = $this->container->get('app.entity.handler')->get($id, self::NOMBRE_ENTIDAD))) {
                $statusCode = Codes::HTTP_CREATED;
                $materia = $this->container->get('app.entity.handler')->post(
                    $request->request->all(),
                    self::NOMBRE_ENTIDAD
                );
            } else {
                $statusCode = Codes::HTTP_NO_CONTENT;
                $materia = $this->container->get('app.entity.handler')->put(
                    $materia,
                    $request->request->all(),
                    self::NOMBRE_ENTIDAD
                );
            }
            $routeOptions = array(
                'id' => $materia->getId(),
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
     * Actualiza un registro de Materias existente.
     *
     * @ApiDoc(
     *   section = "Materia",
     *   description = "Actualiza un registro de Materias existente.",
     *   parameters={
     *      {"name"="clave", "dataType"="string", "required"=true, "description"="Clave de la Materia"},
     *      {"name"="descripcion", "dataType"="string", "required"=true, "description"="Descripcion de la Materia"},
     *      {"name"="creditos", "dataType"="integer", "required"=true, "description"="Creditos de la Materia"},
     *      {"name"="horasDocente", "dataType"="integer", "required"=true, "description"="Horas Docente de la Materia"},
     *      {"name"="horasIndependiente", "dataType"="integer", "required"=true, "description"="Horas Independiente de la Materia"},
     *      {"name"="totalHoras", "dataType"="integer", "required"=true, "description"="Total Horas de la Materia"},
     *      {"name"="modalidad", "dataType"="string", "required"=true, "description"="Modalidad de la Materia"},
     *      {"name"="objectivo", "dataType"="string", "required"=true, "description"="Objetivo de la Materia"},
     *      {"name"="sesiones", "dataType"="integer", "required"=true, "description"="Sesiones de la Materia"},
     *      {"name"="idArchivoTemasDesarrollar", "dataType"="integer", "required"=true, "description"="ID Temas a Desarrollar"},
     *      {"name"="idTipo", "dataType"="integer", "required"=true, "description"="ID Tipo"},
     *      {"name"="idEstatus", "dataType"="integer", "required"=true, "description"="ID Estatus"},
     *      {"name"="idArchivoProgramaBase", "dataType"="integer", "required"=true, "description"="idArchivoProgramaBase de la Materia"},
     *      {"name"="idProgramaDocente", "dataType"="integer", "required"=true, "description"="idProgramaDocente"},
     *      {"name"="idSeriacion", "dataType"="integer", "required"=true, "description"="idSeriacion"},
     *   },
     *   statusCodes = {
     *     204 = "Codigo generado cuando la consulta actualiza un Registro",
     *     400 = "Codigo generado cuando la consulta responde con errores."
     *   }
     * )
     *
     *
     * @param Request $request the request object
     * @param int     $id      the Materias id
     *
     * @return Response
     *
     * @throws NotFoundHttpException when Materias not exist
     */
    public function patchMateriaAction(Request $request, $id)
    {
        try {
            $materia = $this->container->get('app.entity.handler')->patch(
                $this->getOr404($id),
                $request->request->all(),
                self::NOMBRE_ENTIDAD
            );
            $routeOptions = array(
                'id' => $materia->getId(),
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
     * Elimina un registro de Materias existente.
     *
     * @ApiDoc(
     *   section = "Materia",
     *   description = "Elimina un registro de Materias existente.",
     *   statusCodes = {
     *     204 = "Codigo generado cuando la consulta actualiza un Registro",
     *     400 = "Codigo generado cuando la consulta responde con errores."
     *   }
     * )
     *
     *
     * @param int     $id      the Materias id
     *
     * @return Response
     *
     * @throws NotFoundHttpException when Materias not exist
     */
    public function deleteMateriaAction($id)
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
     * Busca un registro de Materias o lanza una excepci�n 404.
     *
     * @param mixed $id
     *
     * @return Materias
     *
     * @throws NotFoundHttpException
     */
    protected function getOr404($id)
    {
        if (!($materia = $this->container->get('app.entity.handler')->get($id, self::NOMBRE_ENTIDAD))) {
            throw new NotFoundHttpException(sprintf('El recurso \'%s\' no fue encontrado.',$id));
        }
        return $materia;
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
        
        for($col = 'B'; $col !== 'O'; $col++) {
            $activeSheet->getColumnDimension($col)->setAutoSize(true);
        }
        
        $drawingobject->setPath('./img/formatos/logo.png');
        $drawingobject->setCoordinates('A1');
        $drawingobject->setWorksheet($activeSheet);
        
        $activeSheet->setCellValue('B1', 'Lista de Materias');
        $activeSheet->getStyle('B1')->applyFromArray($styleEncabezado); 
        
        $i = 4;
        $activeSheet->getStyle('A'.$i.':N'.$i)->applyFromArray($styleHead);
        $activeSheet->setCellValue('A'.$i, 'Clave');
        $activeSheet->setCellValue('B'.$i, 'Descripción');
        $activeSheet->setCellValue('C'.$i, 'Créditos');
        $activeSheet->setCellValue('D'.$i, 'Sesiones');
        $activeSheet->setCellValue('E'.$i, 'Horas docente');
        $activeSheet->setCellValue('F'.$i, 'Horas independientes');
        $activeSheet->setCellValue('G'.$i, 'Total de horas');
        $activeSheet->setCellValue('H'.$i, 'Modalidad');
        $activeSheet->setCellValue('I'.$i, 'Objetivo');
        $activeSheet->setCellValue('J'.$i, 'Archivos de tema a desarrollar');
        $activeSheet->setCellValue('K'.$i, 'Tipo de materia');
        $activeSheet->setCellValue('L'.$i, 'Programa docente');
        $activeSheet->setCellValue('M'.$i, 'Estatus');
        $activeSheet->setCellValue('N'.$i, 'Última actualización');
        
        $i++;
        foreach ($listaElementos as $elemento) {
            $activeSheet->setCellValue('A'.$i, $elemento->getClave());
            $activeSheet->setCellValue('B'.$i, $elemento->getDescripcion());
            $activeSheet->setCellValue('C'.$i, $elemento->getCreditos());
            $activeSheet->setCellValue('D'.$i, $elemento->getSesiones());
            $activeSheet->setCellValue('E'.$i, $elemento->getHorasDocente());
            $activeSheet->setCellValue('F'.$i, $elemento->getHorasIndependiente());
            $activeSheet->setCellValue('G'.$i, $elemento->getTotalHoras());
            $activeSheet->setCellValue('H'.$i, $elemento->getModalidad());
            $activeSheet->setCellValue('I'.$i, $elemento->getObjectivo());
            $activeSheet->setCellValue('J'.$i, ($elemento->getIdArchivoTemasDesarrollar()) ? $elemento->getIdArchivoTemasDesarrollar()->getNombre() : '');
            $activeSheet->setCellValue('K'.$i, ($elemento->getIdTipo()) ? $elemento->getIdTipo()->getValor() : '');
            $activeSheet->setCellValue('L'.$i, ($elemento->getIdProgramaDocente()) ? $elemento->getIdProgramaDocente()->getAbreviatura() : '');
            $activeSheet->setCellValue('M'.$i, ($elemento->getIdEstatus()) ? $elemento->getIdEstatus()->getValor() : '');
            $activeSheet->setCellValue('N'.$i, $elemento->getUltimaActualizacion()->format('d-m-Y'));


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

    public function exportPDF($listaElementos, $request)
    {
        $html = $this->renderView(
            'formatos/materias.html.twig',
            array(
                'materias' => $listaElementos
            )
        );

        $pdf_filename = tempnam(sys_get_temp_dir(), "pdf");
        $pdf = new TCPDF('L', 'mm', 'Legal', true, 'UTF-8', false);
        $PDF_HEADER_LOGO = "../../../../../web/img/formatos/logo.png";//any image file. check correct path.
        $PDF_HEADER_LOGO_WIDTH = "55";
        $PDF_HEADER_TITLE = "Lista de materias ";
        $PDF_HEADER_STRING = "";
        $pdf->setHeaderFont(Array(PDF_FONT_NAME_MAIN, '', "20"));
        $pdf->SetHeaderData($PDF_HEADER_LOGO, $PDF_HEADER_LOGO_WIDTH, $PDF_HEADER_TITLE, $PDF_HEADER_STRING,array(0,0,0),array(255,255,255));
        $pdf->SetHeaderMargin(10);
        $pdf->setCreator('COLSAN');
        $pdf->setPrintHeader(true);
        $pdf->setPrintFooter(false);
        $pdf->SetMargins(PDF_MARGIN_LEFT, 35, PDF_MARGIN_RIGHT);
        $pdf->SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);
        $pdf->AddPage();

        $pdf->writeHTMLCell($w = 270, $h = 0, $x = '', $y = 10, $html, $border = 0, $ln = 0, $fill = 0, $reseth = true, $align = '', $autopadding = true);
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
}

