<?php

namespace AppBundle\Controller;

use AppBundle\Entity\Dummy;
use AppBundle\Exception\InvalidFormException;
use AppBundle\Exception\BaseDatosException;

use FOS\RestBundle\Controller\FOSRestController;
use FOS\RestBundle\Controller\Annotations;
use FOS\RestBundle\Util\Codes;

use Nelmio\ApiDocBundle\Annotation\ApiDoc;

use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\ResponseHeaderBag;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use \TCPDF;
use WhiteOctober\TCPDFBundle\Controller\TCPDFController;

class ShowCaseController extends FOSRestController
{
    const NOMBRE_ENTIDAD = 'Dummy';
    /**
     * Lista de registros de Dummy.
     *
     * @ApiDoc(
     *   section = "Dummy",
     *   description = "Lista de registros de Dummy.",
     *   statusCodes = {
     *     200 = "Codigo generado cuando la consulta fue correcta",
     *   }
     * )
     *
     * @Annotations\QueryParam(name="pagina", requirements="d+", nullable=true, description="Pagina desde la cual comienza la lista de Dummy")
     * @Annotations\QueryParam(name="limit", requirements="d+", nullable=true, description="Cuantos registros debe regresar por pagina")
     * @Annotations\QueryParam(name="criterios", nullable=true, description="Criterios de busqueda(campo~valor:IGUAL,campo2~valor:LIKE)")
     * @Annotations\QueryParam(name="ordenamiento", nullable=true, description="Criterios de ordenamiento(campo:ASC,campo2:DESC)")
     *
     * @param Request $request      the request object
     *
     * @return array
     */
    public function getShowCasesAction(Request $request)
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
     * Obtiene un registro de un Dummy,
     *
     * @ApiDoc(
     *   section = "Dummy",
     *   description = "Obtiene un registro de un registro Dummy con un identificador($id)",
     *   output = "AppBundle\Entity\Dummy",
     *   statusCodes = {
     *     200 = "Codigo generado cuando la consulta fue correcta",
     *     404 = "Codigo generado cuando la consulta no encontrada registros"
     *   }
     * )
     *
     *
     * @param int     $id      the Dummy id
     *
     * @return Response
     *
     * @throws NotFoundHttpException when Dummy not exist
     */
    public function getShowCaseAction($id)
    {
        $dummy = $this->getOr404($id);
        return $dummy;
    }

    /**
     * Crea una lista Dummy con el nombre ingresado
     *
     * @ApiDoc(
     *   section = "Dummy",
     *   description = "Crea una lista Dummy con el nombre ingresado.",
     *   parameters={
     *      {"name"="nombre", "dataType"="string", "required"=true, "description"="nombre del Usuario"},
     *      {"name"="primerApellido", "dataType"="string", "required"=true, "description"="primerApellido del Usuario"},
     *      {"name"="segundoApellido", "dataType"="string", "required"=false, "description"="segundoApellido del Usuario"},
     *      {"name"="activo", "dataType"="boolean", "required"=true, "description"="activo del Usuario"},
     *      {"name"="idEstatus", "dataType"="integer", "required"=true, "description"="idEstatus del Usuario"},
     *      {"name"="idArchivoFotografia", "dataType"="integer", "required"=true, "description"="idArchivoFotografia del Usuario"},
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
    public function postShowCaseAction(Request $request)
    {
        try {
            $newDummy = $this->container->get('app.entity.handler')->post(
                $request->request->all(),
                self::NOMBRE_ENTIDAD
            );
            $routeOptions = array(
                'id' => $newDummy->getId(),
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
     * Actualiza una lista Dummy existente o Crea una lista Dummy con la informacion proporcionada.
     *
     * @ApiDoc(
     *   section = "Dummy",
     *   description = "Actualiza una lista Dummy existente o Crea una lista Dummy con la informacion proporcionada.",
     *   parameters={
     *      {"name"="nombre", "dataType"="string", "required"=true, "description"="nombre del Usuario"},
     *      {"name"="primerApellido", "dataType"="string", "required"=true, "description"="primerApellido del Usuario"},
     *      {"name"="segundoApellido", "dataType"="string", "required"=false, "description"="segundoApellido del Usuario"},
     *      {"name"="activo", "dataType"="boolean", "required"=true, "description"="activo del Usuario"},
     *      {"name"="idEstatus", "dataType"="integer", "required"=true, "description"="idEstatus del Usuario"},
     *      {"name"="idArchivoFotografia", "dataType"="integer", "required"=true, "description"="idArchivoFotografia del Usuario"},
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
     * @param int     $id      the Dummy id
     *
     * @return Response
     *
     * @throws NotFoundHttpException when  not exist
     */
    public function putShowCaseAction(Request $request, $id)
    {
        try {
            if (!($dummy = $this->container->get('app.entity.handler')->get($id, self::NOMBRE_ENTIDAD))) {
                $statusCode = Codes::HTTP_CREATED;
                $dummy = $this->container->get('app.entity.handler')->post(
                    $request->request->all(),
                    self::NOMBRE_ENTIDAD
                );
            } else {
                $statusCode = Codes::HTTP_NO_CONTENT;
                $dummy = $this->container->get('app.entity.handler')->put(
                    $dummy,
                    $request->request->all(),
                    self::NOMBRE_ENTIDAD
                );
            }
            $routeOptions = array(
                'id' => $dummy->getId(),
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
     * Actualiza una lista Dummy existente con la informacion proporcionada.
     *
     * @ApiDoc(
     *   section = "Dummy",
     *   description = "Actualiza una lista Dummy existente con la informacion proporcionada.",
     *   parameters={
     *      {"name"="nombre", "dataType"="string", "required"=true, "description"="nombre del Usuario"},
     *      {"name"="primerApellido", "dataType"="string", "required"=true, "description"="primerApellido del Usuario"},
     *      {"name"="segundoApellido", "dataType"="string", "required"=false, "description"="segundoApellido del Usuario"},
     *      {"name"="activo", "dataType"="boolean", "required"=true, "description"="activo del Usuario"},
     *      {"name"="idEstatus", "dataType"="integer", "required"=true, "description"="idEstatus del Usuario"},
     *      {"name"="idArchivoFotografia", "dataType"="integer", "required"=true, "description"="idArchivoFotografia del Usuario"},
     *   },
     *   statusCodes = {
     *     204 = "Codigo generado cuando la consulta actualiza un Registro",
     *     400 = "Codigo generado cuando la consulta responde con errores."
     *   }
     * )
     *
     *
     * @param Request $request the request object
     * @param int     $id      the Dummy id
     *
     * @return Response
     *
     * @throws NotFoundHttpException when Dummy not exist
     */
    public function patchShowCaseAction(Request $request, $id)
    {
        try {
            $dummy = $this->container->get('app.entity.handler')->patch(
                $this->getOr404($id),
                $request->request->all(),
                self::NOMBRE_ENTIDAD
            );
            $routeOptions = array(
                'id' => $dummy->getId(),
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
     * Elimina una lista Dummy existente.
     *
     * @ApiDoc(
     *   section = "Dummy",
     *   description = "Elimina una lista Dummy existente",
     *   statusCodes = {
     *     204 = "Codigo generado cuando la consulta actualiza un Registro",
     *     400 = "Codigo generado cuando la consulta responde con errores."
     *   }
     * )
     *
     *
     * @param int     $id      the Dummy id
     *
     * @return Response
     *
     * @throws NotFoundHttpException when Dummy not exist
     */
    public function deleteShowCaseAction($id)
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
     * Busca un registro Dummy o lanza una excepci�n 404.
     *
     * @param mixed $id
     *
     * @return Dummy
     *
     * @throws NotFoundHttpException
     */
    protected function getOr404($id)
    {
        if (!($dummy = $this->container->get('app.entity.handler')->get($id, self::NOMBRE_ENTIDAD))) {
            throw new NotFoundHttpException(sprintf('El recurso \'%s\' no fue encontrado.',$id));
        }
        return $dummy;
    }

    /**
     * Dummy PDF
     *
     * @ApiDoc(
     *   section = "Dummy",
     *   description = "Actualiza una lista Dummy existente con la informacion proporcionada.",
     *   parameters={
     *      {"name"="nombre", "dataType"="string", "required"=true, "description"="nombre del Usuario"},
     *      {"name"="primerApellido", "dataType"="string", "required"=true, "description"="primerApellido del Usuario"},
     *      {"name"="segundoApellido", "dataType"="string", "required"=false, "description"="segundoApellido del Usuario"},
     *      {"name"="activo", "dataType"="boolean", "required"=true, "description"="activo del Usuario"},
     *      {"name"="idEstatus", "dataType"="integer", "required"=true, "description"="idEstatus del Usuario"},
     *      {"name"="idArchivoFotografia", "dataType"="integer", "required"=true, "description"="idArchivoFotografia del Usuario"},
     *   },
     *   statusCodes = {
     *     204 = "Codigo generado cuando la consulta actualiza un Registro",
     *     400 = "Codigo generado cuando la consulta responde con errores."
     *   }
     * )
     *
     *
     * @param Request $request the request object
     * @param int     $id      the Dummy id
     *
     * @return Response
     *
     * @throws NotFoundHttpException when Dummy not exist
     */
    public function getDummyPDFAction(){
        $html = $this->renderView(
            'formatos/acta_calificaciones.html.twig',
            array(
                'estudiantesPorMateria' => []
            )
        );

        $this->returnPDFResponseFromHTML($html, $this->get("white_october.tcpdf"));
    }

    /**
     * @param string $html
     * @param TCPDFController $whiteOctober
     */

    public function returnPDFResponseFromHTML($html, $whiteOctober){
        //set_time_limit(30); uncomment this line according to your needs
        // If you are not in a controller, retrieve of some way the service container and then retrieve it
        //$pdf = $this->container->get("white_october.tcpdf")->create('vertical', PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);
        //if you are in a controlller use :
        $pdf = $whiteOctober->create('vertical', PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);
        $pdf->SetAuthor('Our Code World');
        $pdf->SetTitle(('Our Code World Title'));
        $pdf->SetSubject('Our Code World Subject');
        $pdf->setFontSubsetting(true);
        $pdf->SetFont('helvetica', '', 11, '', true);
        //$pdf->SetMargins(20,20,40, true);
        $pdf->AddPage();

        $filename = 'ourcodeworld_pdf_demo';

        $pdf->writeHTMLCell($w = 0, $h = 0, $x = '', $y = '', $html, $border = 0, $ln = 1, $fill = 0, $reseth = true, $align = '', $autopadding = true);
        $pdf->Output($filename.".pdf",'I'); // This will output the PDF as a response directly
    }

    public static function exportExcel($listaElementos, $phpExcel, $request){
        $phpExcelObject = $phpExcel->createPHPExcelObject();

        $activeSheet = $phpExcelObject->setActiveSheetIndex(0);
        $activeSheet->setCellValue('A1', 'Identificador');
        $activeSheet->setCellValue('B1', 'Nombre');
        $activeSheet->setCellValue('C1', 'Primer Apellido');
        $activeSheet->setCellValue('D1', 'Segundo Apellido');
        $activeSheet->setCellValue('E1', 'Estatus Catalogo');
        $activeSheet->setCellValue('F1', 'ACTIVO');

        $i = 2;
        foreach ($listaElementos as $elemento) {
            $activeSheet->setCellValue('A'.$i, $elemento->getId());
            $activeSheet->setCellValue('B'.$i, $elemento->getPrimerApellido());
            $activeSheet->setCellValue('C'.$i, $elemento->getSegundoApellido());
            $activeSheet->setCellValue('D'.$i, $elemento->getNombre());
            $activeSheet->setCellValue('E'.$i, $elemento->getIdEstatus()->getValor());
            $activeSheet->setCellValue('F'.$i, ($elemento->getActivo() == 1) ? 'Activo' : 'Inactivo');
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

        $pdf->Cell(40, 7, 'Identificador', 1, 0, 'C');
        $pdf->Cell(40, 7, 'Nombre', 1, 0, 'C');
        $pdf->Cell(40, 7, 'Primer Apellido', 1, 0, 'C');
        $pdf->Cell(40, 7, 'Segundo Apellido', 1, 0, 'C');
        $pdf->Cell(40, 7, 'Estatus Catalogo', 1, 0, 'C');
        $pdf->Cell(40, 7, 'ACTIVO', 1, 0, 'C');
        $pdf->Ln();

        $i = 2;
        foreach ($listaElementos as $elemento) {
            $pdf->Cell(40, 7, $elemento->getId(), 1, 0, 'C');
            $pdf->Cell(40, 7, $elemento->getPrimerApellido(), 1, 0, 'C');
            $pdf->Cell(40, 7, $elemento->getSegundoApellido(), 1, 0, 'C');
            $pdf->Cell(40, 7, $elemento->getNombre(), 1, 0, 'C');
            $pdf->Cell(40, 7, $elemento->getIdEstatus()->getValor(), 1, 0, 'C');
            $pdf->Cell(40, 7, ($elemento->getActivo() == 1) ? 'Activo' : 'Inactivo', 1, 0, 'C');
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

