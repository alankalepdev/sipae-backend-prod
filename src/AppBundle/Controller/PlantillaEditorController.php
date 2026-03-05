<?php
/**
 * Created by PhpStorm.
 * User: mapaxe
 * Date: 24/03/2016
 * Time: 01:08 PM
 */

namespace AppBundle\Controller;

use AppBundle\Entity\PlantillaEditor;
use AppBundle\Exception\InvalidFormException;
use AppBundle\Exception\BaseDatosException;

use AppBundle\Handler\ArchivosHandler;
use AppBundle\Util\NumeroALetra;
use FOS\RestBundle\Controller\FOSRestController;
use FOS\RestBundle\Controller\Annotations;
use FOS\RestBundle\Request\ParamFetcherInterface;
use FOS\RestBundle\Util\Codes;

use Nelmio\ApiDocBundle\Annotation\ApiDoc;

use Symfony\Component\Config\Definition\Exception\Exception;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\File\File;
use Symfony\Component\HttpFoundation\File\UploadedFile;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\ResponseHeaderBag;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use \TCPDF;
use AppBundle\Util\Ticket;

class PlantillaEditorController extends FOSRestController
{
    const NOMBRE_ENTIDAD = 'PlantillaEditor';
    const ENTIDAD_EXPEDIENTE = 'Expediente';
    const ENTIDAD_ARCHIVOS = 'Archivos';
    const ENTIDAD_PROMOCION_PERIODO_ESCOLAR = 'PromocionPeriodoEscolar';
    const ENTIDAD_ESTUDIANTE_MATERIA_IMPARTIDA = 'EstudianteMateriaImpartida';
    const ENTIDAD_PUESTOS = 'Puestos';
    const ENTIDAD_ESTUDIANTES = 'Estudiantes';
    /**
     * Lista todas las listas PlantillaEditor.
     *
     * @ApiDoc(
     *   section = "PlantillaEditor",
     *   description = "Lista todas las listas PlantillaEditor.",
     *   statusCodes = {
     *     200 = "Codigo generado cuando la consulta fue correcta",
     *   }
     * )
     *
     * @Annotations\QueryParam(name="pagina", requirements="d+", nullable=true, description="Pagina desde la cual comienza la lista de PlantillaEditor")
     * @Annotations\QueryParam(name="limit", requirements="d+", nullable=true, description="Cuantos registros debe regresar por pagina")
     * @Annotations\QueryParam(name="criterios", nullable=true, description="Criterios de busqueda(campo~valor:IGUAL,campo2~valor:LIKE)")
     * @Annotations\QueryParam(name="ordenamiento", nullable=true, description="Criterios de ordenamiento(campo:ASC,campo2:DESC)")
     *
     * @param Request $request      the request object
     *
     * @return array
     */
    public function getPlantillasEditoresAction(Request $request)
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
     * Obtiene un registro de un PlantillaEditor,
     *
     * @ApiDoc(
     *   section = "PlantillaEditor",
     *   description = "Obtiene un registro de un registro PlantillaEditor con un identificador($id)",
     *   output = "AppBundle\Entity\PlantillaEditor",
     *   statusCodes = {
     *     200 = "Codigo generado cuando la consulta fue correcta",
     *     404 = "Codigo generado cuando la consulta no encontrada registros"
     *   }
     * )
     *
     *
     * @param int $id Identificador del PlantillaEditor
     *
     * @return Response
     *
     * @throws NotFoundHttpException cuando no existe el registro
     */
    public function getPlantillaEditorAction($id)
    {
        $plantillaEditor = $this->getOr404($id);
        return $plantillaEditor;
    }

    /**
     *
     * Obtiene un registro de un PlantillaEditor,
     *
     * @ApiDoc(
     *   section = "PlantillaEditor",
     *   description = "Obtiene un registro de un registro PlantillaEditor con un identificador($id)",
     *   statusCodes = {
     *     200 = "Codigo generado cuando la consulta fue correcta",
     *     404 = "Codigo generado cuando la consulta no encontrada registros"
     *   }
     * )
     *
     *
     * @param int $id Identificador del PlantillaEditor
     *
     * @return Response
     *
     * @throws NotFoundHttpException cuando no existe el registro
     */
    public function getPDFPlantillaEditorAction($id, Request $request)
    {
        $resultados = array();
        $plantillaEditor = $this->getOr404($id);
        if($plantillaEditor){
            $urlBaseExport = $this->getUrlBaseUrlEntidad($request->getUri());
            $currentUrl = str_replace(strtolower(self::NOMBRE_ENTIDAD), 'exportarentidad', $urlBaseExport);
            $idBoleta = '&id=' . $id;
            $entidad = '&entidad=' . self::NOMBRE_ENTIDAD;
            $token = '&ticket='.Ticket::generarExportar($request->getClientIp(),self::NOMBRE_ENTIDAD);
            $resultadoPDF = $currentUrl . 'exportarentidad=PDF' . $idBoleta. $entidad . $token;
        }
        $resultados['exportarPDF']=$resultadoPDF;

        return $resultados;
    }

    /**
     * Crea un nuevo registro PlanEstudio.
     *
     * @ApiDoc(
     *   section = "PlantillaEditor",
     *   description = "Crea un nuevo registro PlanEstudio.",
     *   parameters={
     *      {"name"="nombre", "dataType"="string", "required"=false, "description"="nombre"},
     *      {"name"="isHtml", "dataType"="boolean", "required"=false, "description"="isHtml"},
     *      {"name"="htmlPlantilla", "dataType"="string", "required"=false, "description"="htmlPlantilla"},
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
    public function postPlantillaEditorAction(Request $request)
    {
        try {
            $newPlantillaEditor = $this->container->get('app.entity.handler')->post(
                $request->request->all(),
                self::NOMBRE_ENTIDAD
            );
            $routeOptions = array(
                'id' => $newPlantillaEditor->getId(),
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
//    public function postPlantillaEditorsAction(Request $request)
//    {
//        try {
//            $parametros = $request->request->all();
//
//            if (!isset($parametros['idPlantillaEditor'])) {
//                throw new Exception('Falta parametro idPlantillaEditor');
//            }
//
//            /*if (!isset($parametros['entidad'])) {
//                throw new Exception('Falta la o las entidades para obtener la plantilla');
//            }*/
//
//            $entityHandler = $this->get('app.entity.handler');
//            $platillaEditor = $entityHandler->get($parametros['idPlantillaEditor'], self::NOMBRE_ENTIDAD);
//
//            var_dump($this->obtenerPlantilla($parametros, $platillaEditor->getPath()));
//
//
//            $bodyResponse = array(
//                'code' => Codes::HTTP_CREATED,
//                'message' => 'Respuesta' . $request->request->get('destinatario'),
//                'resultado' => $plantilla
//            );
//            return $response = new Response(
//                json_encode($bodyResponse),
//                Codes::HTTP_CREATED,
//                array('content-type' => 'application/json')
//            );
//        } catch (Exception $e) {
//            $errorBodyResponse = array(
//                'code' => Codes::HTTP_UNPROCESSABLE_ENTITY,
//                'message' => $e->getMessage()
//            );
//            return $response = new Response(
//                json_encode($errorBodyResponse),
//                Codes::HTTP_UNPROCESSABLE_ENTITY,
//                array('content-type' => 'application/json')
//            );
//        }
//    }

    private function obtenerPlantilla($parametros, $pathPlantilla){
        $arrayPlatilla = array();
        if(isset($parametros['entidad'])) {
            $arrayEntidades = $parametros['entidad'];

            foreach ($arrayEntidades as $k => $v) {
                $entidad = $this->container->get('app.entity.handler')->get($v, $k);
                if (!($entidad)) {
                    throw new Exception(sprintf('El recurso \'%s\' no fue encontrado.', $v));
                } else {
                    $arrayPlatilla[lcfirst($k)] = $entidad;
                }
            }

            //Si trae comentarios aqui se agregan
            //$arrayPlatilla['comentarios'] = (isset($parametros['comentarios']) ? $parametros['comentarios'] : null);
            $arrayPlatilla['duracion'] = (isset($parametros['duracion']) ? $parametros['duracion'] : null);
            $arrayPlatilla['listaMaterias'] = (isset($parametros['listaMaterias']) ? $parametros['listaMaterias'] : null);
            $arrayPlatilla['director'] = (isset($parametros['director']) ? $parametros['director'] : null);
            $arrayPlatilla['diaLetra'] = (isset($parametros['diaLetra']) ? $parametros['diaLetra'] : null);
            $arrayPlatilla['anioLetra'] = (isset($parametros['anioLetra']) ? $parametros['anioLetra'] : null);
            $arrayPlatilla['promedioGeneral'] = (isset($parametros['promedioGeneral']) ? $parametros['promedioGeneral'] : null);
            $arrayPlatilla['promedioAnterior'] = (isset($parametros['promedioAnterior']) ? $parametros['promedioAnterior'] : null);
            $arrayPlatilla['promedioGeneralLetra'] = (isset($parametros['promedioGeneralLetra']) ? $parametros['promedioGeneralLetra'] : null);
        }

        $html = $this->renderView(
            $pathPlantilla,
            $arrayPlatilla);

        return $html;
    }

/**
     * Actualiza una lista PlantillaEditor existente o Crea una lista PlantillaEditor con la informacion proporcionada.
     *
     * @ApiDoc(
     *   section = "PlantillaEditor",
     *   description = "Actualiza una lista PlantillaEditor existente o Crea una lista PlantillaEditor con la informacion proporcionada.",
     *   parameters={
     *      {"name"="path", "dataType"="string", "required"=false, "description"="path"},
     *      {"name"="nombre", "dataType"="string", "required"=false, "description"="nombre"},
     *      {"name"="isHtml", "dataType"="boolean", "required"=true, "description"="isHtml"},
     *      {"name"="htmlPlantilla", "dataType"="string", "required"=true, "description"="htmlPlantilla"},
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
     * @param int     $id      the PlantillaEditor id
     *
     * @return Response
     *
     * @throws NotFoundHttpException when  not exist
     */
    public function putPlantillaEditorAction(Request $request, $id)
    {
        try {
            if (!($PlantillaEditor = $this->container->get('app.entity.handler')->get($id, self::NOMBRE_ENTIDAD))) {
                $statusCode = Codes::HTTP_CREATED;
                $PlantillaEditor = $this->container->get('app.entity.handler')->post(
                    $request->request->all(),
                    self::NOMBRE_ENTIDAD
                );
            } else {
                $statusCode = Codes::HTTP_NO_CONTENT;
                $PlantillaEditor = $this->container->get('app.entity.handler')->put(
                    $PlantillaEditor,
                    $request->request->all(),
                    self::NOMBRE_ENTIDAD
                );
            }
            $routeOptions = array(
                'id' => $PlantillaEditor->getId(),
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
     * Actualiza una lista PlantillaEditor existente con la informacion proporcionada.
     *
     * @ApiDoc(
     *   section = "PlantillaEditor",
     *   description = "Actualiza una lista PlantillaEditor existente con la informacion proporcionada.",
     *   parameters={
     *      {"name"="path", "dataType"="string", "required"=false, "description"="path"},
     *      {"name"="nombre", "dataType"="string", "required"=false, "description"="nombre"},
     *      {"name"="isHtml", "dataType"="boolean", "required"=true, "description"="isHtml"},
     *      {"name"="htmlPlantilla", "dataType"="string", "required"=true, "description"="htmlPlantilla"},
     *   },
     *   statusCodes = {
     *     204 = "Codigo generado cuando la consulta actualiza un Registro",
     *     400 = "Codigo generado cuando la consulta responde con errores."
     *   }
     * )
     *
     *
     * @param Request $request the request object
     * @param int     $id      the PlantillaEditor id
     *
     * @return Response
     *
     * @throws NotFoundHttpException when PlantillaEditor not exist
     */
    public function patchPlantillaEditorAction(Request $request, $id)
    {
        try {
            $PlantillaEditor = $this->container->get('app.entity.handler')->patch(
                $this->getOr404($id),
                $request->request->all(),
                self::NOMBRE_ENTIDAD
            );
            $routeOptions = array(
                'id' => $PlantillaEditor->getId(),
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
     * Elimina una lista PlantillaEditor existente.
     *
     * @ApiDoc(
     *   section = "PlantillaEditor",
     *   description = "Elimina una lista PlantillaEditor existente",
     *   statusCodes = {
     *     204 = "Codigo generado cuando la consulta actualiza un Registro",
     *     400 = "Codigo generado cuando la consulta responde con errores."
     *   }
     * )
     *
     *
     * @param int     $id      the PlantillaEditor id
     *
     * @return Response
     *
     * @throws NotFoundHttpException when PlantillaEditor not exist
     */
    public function deletePlantillaEditorAction($id)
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
     * Busca un registro PlantillaEditor o lanza una excepci�n 404.
     *
     * @param mixed $id
     *
     * @return PlantillaEditor
     *
     * @throws NotFoundHttpException
     */
    protected function getOr404($id)
    {
        if (!($PlantillaEditor = $this->container->get('app.entity.handler')->get($id, self::NOMBRE_ENTIDAD))) {
            throw new NotFoundHttpException(sprintf('El recurso \'%s\' no fue encontrado.',$id));
        }
        return $PlantillaEditor;
    }

    public static function exportExcel($listaElementos, $phpExcel, $request){
        $phpExcelObject = $phpExcel->createPHPExcelObject();

        $activeSheet = $phpExcelObject->setActiveSheetIndex(0);
        $activeSheet->setCellValue('A1', 'PlantillaEditor');
        $activeSheet->setCellValue('B1', 'Lengua índigena');
        $activeSheet->setCellValue('C1', 'Última actualización');
        $activeSheet->setCellValue('D1', 'Estatus');

        $i = 2;
        foreach ($listaElementos as $elemento) {
            $activeSheet->setCellValue('A'.$i, $elemento->getDescripcion());
            $activeSheet->setCellValue('B'.$i, ($elemento->getIndigena() == 1) ? 'Índigena' : '');
            $activeSheet->setCellValue('C'.$i, $elemento->getUltimaActualizacion()->format('Y-m-d H:i'));
            $activeSheet->setCellValue('C'.$i, ($elemento->getIdEstatus()) ? $elemento->getIdEstatus()->getValor() : '');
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

    public static function exportPDF($listaElementos, $request){

        $pdf_filename = tempnam(sys_get_temp_dir(), "pdf");
        $pdf = new TCPDF('L', 'mm', 'LETTER', true, 'UTF-8', false);
        $pdf->setCreator('COLSAN');
        $fontname = 'georgia';
        $pdf->SetDefaultMonospacedFont($fontname);
        $pdf->setPrintHeader(false);
        $pdf->setPrintFooter(false);
        $pdf->SetMargins(PDF_MARGIN_LEFT, PDF_MARGIN_TOP, PDF_MARGIN_RIGHT);
        $pdf->SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);
        $pdf->AddPage();

        $pdf->Cell(40, 7, 'PlantillaEditor', 1, 0, 'C');
        $pdf->Cell(40, 7, 'Lengua índigena', 1, 0, 'C');
        $pdf->Cell(40, 7, 'Última actualización', 1, 0, 'C');
        $pdf->Cell(40, 7, 'Estatus', 1, 0, 'C');
        $pdf->Ln();

        $i = 2;
        foreach ($listaElementos as $elemento) {
            $pdf->Cell(40, 7, $elemento->getDescripcion(), 1, 0, 'C');
            $pdf->Cell(40, 7, ($elemento->getIndigena() == 1) ? 'Índigena' : '', 1, 0, 'C');
            $pdf->Cell(40, 7, $elemento->getUltimaActualizacion()->format('Y-m-d H:i'), 1, 0, 'C');
            $pdf->Cell(40, 7, ($elemento->getIdEstatus()) ? $elemento->getIdEstatus()->getValor() : '', 1, 0, 'C');
            $pdf->Ln();
            $i++;
        }
        $pdf->Cell(120, 0, '', 'T');

        $pdf->Output(str_replace('.tmp','.pdf',$pdf_filename), "FI");

        $response = new BinaryFileResponse(str_replace('.tmp','.pdf',$pdf_filename));
        $response->trustXSendfileTypeHeader();
        $response->headers->set('Content-Type', 'application/pdf');
        $response->headers->set('Content-Disposition','attachment; filename='.'Lista-'.self::NOMBRE_ENTIDAD.'.pdf');

        return $response;
    }

    public function exportEntityPDF($plantillaEditor, $request){

        $html = $this->render(
            $plantillaEditor->getHtmlPlantilla(),
            array(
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

    /**
     *
     * Crea registro en expediente utilizando el html sustituido de PlantillaEditor,
     *
     * @ApiDoc(
     *   section = "PlantillaEditor",
     *   description = "Crea el pdf y lo registra en expediente",
     *   parameters={
     *      {"name"="idPlantillaEditor", "dataType"="integer", "required"=false, "description"="id"},
     *   },
     *   statusCodes = {
     *     200 = "Codigo generado cuando la consulta fue correcta",
     *     404 = "Codigo generado cuando la consulta no encontrada registros"
     *   }
     * )
     *
     *
     * @param Request               $request      the request object
     *
     * @return Response
     *
     * @throws NotFoundHttpException cuando no existe el registro
     */
    public function postConstanciaPlantillaEditorAction(Request $request)
    {
        try {
            $parametros = $request->request->all();
            $html = $parametros['html'];

            //obtener idEstudiante
            $estudiantes = $parametros['idEstudiante'];

            //obtener idSolicitudConstancia
            $idSolicitud = $parametros['idSolicitudConstancia'];

            //generar pdf
            $pdfFile = $this->generarPdfConstancia($html);

            //crear registro en Archivos y archivo con hash
            $archivo = $this->guardarArchivoConstancia($pdfFile);

            //parametros para crear registro en Expediente
            $expParams = ['idEstudiante' => $estudiantes,
                'html' => $html, 'idArchivo' => $archivo->getId(),
                'idSolicitudConstancia' => $idSolicitud];
            //crear registro en Expediente
            $newExpediente = $this->container->get('app.entity.handler')->post(
                $expParams, self::ENTIDAD_EXPEDIENTE);

            $routeOptions = array(
                'id' => $newExpediente->getId(),
                'id_archivo' => $newExpediente->getIdArchivo()->getId(),
                '_format' => $request->attributes->get('_format')
            );
            return $response = new Response(
                json_encode($routeOptions),
                Codes::HTTP_CREATED,
                array('content-type' => 'application/json')
            );
            //return $pdfFile;
        } catch(Exception $e){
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
     *
     * Obtiene el html de un registro de un PlantillaEditor,
     *
     * @ApiDoc(
     *   section = "PlantillaEditor",
     *   description = "Sustituye entidades en html de PlantillaEditor",
     *   parameters={
     *      {"name"="idPlantillaEditor", "dataType"="integer", "required"=false, "description"="id"},
     *   },
     *   statusCodes = {
     *     200 = "Codigo generado cuando la consulta fue correcta",
     *     404 = "Codigo generado cuando la consulta no encontrada registros"
     *   }
     * )
     *
     *
     * @param Request               $request      the request object
     *
     * @return String el html sustituido
     *
     * @throws NotFoundHttpException cuando no existe el registro
     */
    public function postHtmlEntidadesAction(Request $request) {
         $exportarPDFEntidad = 'PDF';
        try {
            $parametros = $request->request->all();
            if (isset($parametros['idPlantillaEditor']))
                $plantillaEditor = $this->getOr404($parametros['idPlantillaEditor']);
            else
                throw new Exception('No se indico idPlantillaEditor');
            if ($plantillaEditor) {
                $parametros = $request->request->all();
                $exportarArray = explode('api/v1', $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']);
                //Director docencia
                $urlBaseExport = $exportarArray[0] . 'api/v1/puestos';
                $consultaParams = 'idPuesto.id~1:IGUAL';
                $criterios = array();
                if ($consultaParams) {
                    foreach (explode(',', $consultaParams) as $parametro) {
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
                    ->all(self::ENTIDAD_PUESTOS, $urlBaseExport, 0, 0, $criterios, 0, $request->getClientIp(), array(), $exportarPDFEntidad);
                $parametros['director'] = array_pop($listaPuestos['lista'])->getIdUsuario();
                //obtener idEstudiante
                $idEstudiante = $this->obtenerIdEntidad($parametros, 'Estudiantes');
                //obtener estudiante
                $urlBaseExport = $exportarArray[0] . 'api/v1/estudiantes';
                $consultaParams = 'id~' . $idEstudiante . ':IGUAL';
                $criterios = array();
                if ($consultaParams) {
                    foreach (explode(',', $consultaParams) as $parametro) {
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
                $listaEstudiantes = $this->container->get('app.entity.handler')
                    ->all(self::ENTIDAD_ESTUDIANTES, $urlBaseExport, 0, 0, $criterios, 0, $request->getClientIp(), array(), $exportarPDFEntidad);
                $estudiante = array_pop($listaEstudiantes['lista']);
                //identificar plantilla
                if ($plantillaEditor->getNombre() == 'Inscritos' ||
                    $plantillaEditor->getNombre() == 'Periodo con promedio general' ||
                    $plantillaEditor->getNombre() == 'Con fecha de inicio y fin de curso' ||
                    $plantillaEditor->getNombre() == 'Visa'
                ) {
                    //obtener lista de PromocionPeriodoEscolar
                    $urlBaseExport = $exportarArray[0] . 'api/v1/promocionesperiodoescolar';
                    $consultaParams = 'idPromocion.id~' . $estudiante->getIdPromocion()->getId() . ':IGUAL';
                    $criterios = array();
                    if ($consultaParams) {
                        foreach (explode(',', $consultaParams) as $parametro) {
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
                    $listaPromocionPeriodoEscolar = $this->container->get('app.entity.handler')
                        ->all(self::ENTIDAD_PROMOCION_PERIODO_ESCOLAR, $urlBaseExport, 0, 0, $criterios, 0, $request->getClientIp(), array(), $exportarPDFEntidad);
                    $parametros['duracion'] = NumeroALetra::convertir(sizeof($listaPromocionPeriodoEscolar['lista']));
                }
                if ($plantillaEditor->getNombre() == 'Boletur') {
                    //obtener lista de EstudianteMateriaImpartida
                    $urlBaseExport = $exportarArray[0] . 'api/v1/listaestudiantemateriaimpartida';
                    $consultaParams = 'idMateriaImpartida.idPeriodoEscolar.id~' .
                        $estudiante->getIdPeriodoActual()->getId() . ':IGUAL;AND,idEstudiante.id~' .
                        $idEstudiante . ':IGUAL;AND';
                    $criterios = array();
                    if ($consultaParams) {
                        foreach (explode(',', $consultaParams) as $parametro) {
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
                    $listaEstudianteMateria = $this->container->get('app.entity.handler')
                        ->all(self::ENTIDAD_ESTUDIANTE_MATERIA_IMPARTIDA, $urlBaseExport, 0, 0, $criterios, 0, $request->getClientIp(), array(), $exportarPDFEntidad);
                    $parametros['listaMaterias'] = $listaEstudianteMateria['lista'];
                }
                if ($plantillaEditor->getNombre() == 'Periodo con promedio general' ||
                    $plantillaEditor->getNombre() == 'Término de cursos con promedio'
                ) {
                    //promedio general
                    //obtener lista de EstudianteMateriaImpartida
                    $urlBaseExport = $exportarArray[0] . 'api/v1/listaestudiantemateriaimpartida';
                    $consultaParams = 'idEstudiante.id~' . $idEstudiante . ':IGUAL;AND';
                    $criterios = array();
                    if ($consultaParams) {
                        foreach (explode(',', $consultaParams) as $parametro) {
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
                    $listaEstudianteMaterias = $this->container->get('app.entity.handler')
                        ->all(self::ENTIDAD_ESTUDIANTE_MATERIA_IMPARTIDA, $urlBaseExport, 0, 0, $criterios, 0, $request->getClientIp(), array(), $exportarPDFEntidad);
                    $materiasTodas = $listaEstudianteMaterias['lista'];
                    $promedioGeneral = 0;
                    $materiasActConCalif = array();
                    foreach ($materiasTodas as $matActual) {
                        if ($matActual->getCalificacionRevision()) {
                            $promedioGeneral += $matActual->getCalificacionRevision();
                            array_push($materiasActConCalif, $matActual);
                        } else if ($matActual->getCalificacionOrdinaria()) {
                            $promedioGeneral += $matActual->getCalificacionOrdinaria();
                            array_push($materiasActConCalif, $matActual);
                        }
                    }
                    if (count($materiasActConCalif) > 0) {
                        $promedioGeneral = number_format($promedioGeneral / count($materiasActConCalif), 0, '.', '');
                    } else {
                        $promedioGeneral = '';
                    }
                    $parametros['promedioGeneral'] = $promedioGeneral;
                    $parametros['promedioGeneralLetra'] = NumeroALetra::convertir($promedioGeneral);
                }
                if ($plantillaEditor->getNombre() == 'Periodo con promedio general') {
                    //obtener promedio del periodo anterior
                    //obtener numero de semestre actual
                    $urlBaseExport = $exportarArray[0] . 'api/v1/promocionesperiodoescolar';
                    $consultaParams = 'idPromocion.id~' . $estudiante->getIdPromocion()->getId() . ':IGUAL,idPeriodoEscolar.id~' .
                        $estudiante->getIdPeriodoActual()->getId() . ':IGUAL;AND';
                    $criterios = array();
                    if ($consultaParams) {
                        foreach (explode(',', $consultaParams) as $parametro) {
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
                    $listaPromocionPeriodoEscolar = $this->container->get('app.entity.handler')
                        ->all(self::ENTIDAD_PROMOCION_PERIODO_ESCOLAR, $urlBaseExport, 0, 0, $criterios, 0, $request->getClientIp(), array(), $exportarPDFEntidad);
                    $promoPeriodoActual = array_pop($listaPromocionPeriodoEscolar['lista']);
                    //obtener idPeriodoEscolarAnterior
                    $urlBaseExport = $exportarArray[0] . 'api/v1/promocionesperiodoescolar';
                    $consultaParams = 'idPromocion.id~' . $estudiante->getIdPromocion()->getId() . ':IGUAL,numSemestre~' . ($promoPeriodoActual->getNumSemestre() - 1) .
                        ':IGUAL;AND';
                    $criterios = array();
                    if ($consultaParams) {
                        foreach (explode(',', $consultaParams) as $parametro) {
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
                    $listaPromocionPeriodoEscolar = $this->container->get('app.entity.handler')
                        ->all(self::ENTIDAD_PROMOCION_PERIODO_ESCOLAR, $urlBaseExport, 0, 0, $criterios, 0, $request->getClientIp(), array(), $exportarPDFEntidad);
                    $promoPeriodoAnterior = array_pop($listaPromocionPeriodoEscolar['lista']);


                    //obtener lista de EstudianteMateriaImpartida
                    $urlBaseExport = $exportarArray[0] . 'api/v1/listaestudiantemateriaimpartida';
                    $consultaParams = 'idMateriaImpartida.idPeriodoEscolar.id~' . $promoPeriodoAnterior->getIdPeriodoEscolar()->getId() .
                        ':IGUAL;AND,idEstudiante.id~' . $idEstudiante . ':IGUAL;AND';
                    $criterios = array();
                    if ($consultaParams) {
                        foreach (explode(',', $consultaParams) as $parametro) {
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
                    $listaEstudianteMateria = $this->container->get('app.entity.handler')
                        ->all(self::ENTIDAD_ESTUDIANTE_MATERIA_IMPARTIDA, $urlBaseExport, 0, 0, $criterios, 0, $request->getClientIp(), array(), $exportarPDFEntidad);
                    $materiasAnteriores = $listaEstudianteMateria['lista'];
                    $promedioAnterior = 0;
                    $materiasAntConCalif = array();
                    foreach ($materiasAnteriores as $matAnterior) {
                        if ($matAnterior->getCalificacionRevision()) {
                            $promedioAnterior += $matAnterior->getCalificacionRevision();
                            array_push($materiasAntConCalif, $matAnterior);
                        } else if ($matAnterior->getCalificacionOrdinaria()) {
                            $promedioAnterior += $matAnterior->getCalificacionOrdinaria();
                            array_push($materiasAntConCalif, $matAnterior);
                        }
                    }
                    if (count($materiasAntConCalif) > 0) {
                        $promedioAnterior = number_format($promedioAnterior / count($materiasAntConCalif), 0, '.', '');
                    } else {
                        $promedioAnterior = '';
                    }
                    $parametros['promedioAnterior'] = $promedioAnterior;
                }
                if ($plantillaEditor->getNombre() == 'Con fecha de inicio y fin de curso' ||
                    $plantillaEditor->getNombre() == 'Periodo con promedio general' ||
                    $plantillaEditor->getNombre() == 'Visa' ||
                    $plantillaEditor->getNombre() == 'Término de cursos con promedio' ||
                    $plantillaEditor->getNombre() == 'Título en trámite'
                ) {
                    $parametros['diaLetra'] = NumeroALetra::convertir(date('d'), false);
                    $parametros['anioLetra'] = NumeroALetra::convertir(date('Y'));
                }

                //obtener html con entidades sustituidas
                return $this->obtenerPlantilla($parametros, $plantillaEditor->getPath());
            }
        } catch(Exception $e){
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

    /*obtener id de la entidad*/
    private function obtenerIdEntidad($parametros, $entidad) {
        $idEntidad = '';
        foreach ($parametros['entidad'] as $k => $v) {
            if ($k == $entidad)
                $idEntidad = $v;
        }
        return $idEntidad;
    }

    /*recibe el html con las sustitucion de entidades y otros datos y genera el pdf en directorio
    temporal
    regresa el fullpath del pdf generado*/
    private function generarPdfConstancia($html) {
        //generar pdf
        //$path = $this->get('kernel')->getRootDir().'\..\web\uploads'; //sys_get_temp_dir()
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
        $pdfFile = str_replace('.tmp', '.pdf', $pdf_filename);
        $pdf->Output($pdfFile,'F');

        return $pdfFile;
    }
    /*recibe el fullpath del archivo a guardar, realiza el procedimiento para guardarlo en la
    carpeta de uploads con un nombre como hash md5 y crea un registro de Archivos
    regresa una instancia de Archivos*/
    private function guardarArchivoConstancia($pdfFile) {
        $path = $this->get('kernel')->getRootDir().'\..\web\uploads';
        $file = new File($pdfFile);
        $nombreArchivo = $file->getFilename();
        $nombreArchivo = utf8_encode($nombreArchivo);
        $extencion = $file->guessExtension();
        $hashKey = md5_file($file->getPathname());
        $fileObject = $file->move($path, $hashKey);

        $parameters = [];
        $parameters['nombre'] = $nombreArchivo;
        $parameters['md5'] = $hashKey;
        $parameters['extencion'] = $extencion;
        $parameters['mimeType'] = $fileObject->getMimeType();

        $archivo = $this->container->get('app.entity.handler')->post($parameters,
            self::ENTIDAD_ARCHIVOS);

        return $archivo;
    }
}

