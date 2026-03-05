<?php
namespace AppBundle\Controller;

use AppBundle\Entity\Documentos;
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

class DocumentosController extends FOSRestController
{
    const NOMBRE_ENTIDAD = 'Documentos';
    /**
     * Lista de registros de Documento.
     *
     * @ApiDoc(
     *   section = "Documento",
     *   description = "Lista de registros de Documento.",
     *   statusCodes = {
     *     200 = "Codigo generado cuando la consulta fue correcta",
     *   }
     * )
     *
     * @Annotations\QueryParam(name="pagina", requirements="d+", nullable=true, description="Pagina desde la cual comienza la lista de Documentos")
     * @Annotations\QueryParam(name="limit", requirements="d+", nullable=true, description="Cuantos registros debe regresar por pagina")
     * @Annotations\QueryParam(name="criterios", nullable=true, description="Criterios de busqueda(campo~valor:IGUAL,campo2~valor:LIKE)")
     * @Annotations\QueryParam(name="ordenamiento", nullable=true, description="Criterios de ordenamiento(campo:ASC,campo2:DESC)")
     *
     * @param Request $request      the request object
     *
     * @return array
     */
    public function getDocumentosAction(Request $request)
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
     * Obtiene un registro de un registro Documento con un identificador($id)
     *
     * @ApiDoc(
     *   section = "Documento",
     *   description = "Obtiene un registro de un registro Documento con un identificador($id)",
     *   output = "AppBundle\Entity\Documentos",
     *   statusCodes = {
     *     200 = "Codigo generado cuando la consulta fue correcta",
     *     404 = "Codigo generado cuando la consulta no encontrada registros"
     *   }
     * )
     *
     *
     * @param int $id Identificador del Documento
     *
     * @return Response
     *
     * @throws NotFoundHttpException cuando no existe el registro
     */
    public function getDocumentoAction($id)
    {
        $documentos = $this->getOr404($id);
        $serializer = SerializerBuilder::create()->build();
        $jsonContent = $serializer->serialize($documentos, 'json',
            SerializationContext::create()->enableMaxDepthChecks());
        return json_decode($jsonContent, true);
    }

    /**
     * Crea un nuevo registro Documento.
     *
     * @ApiDoc(
     *   section = "Documento",
     *   description = "Crea un nuevo registro Documento.",
     *   parameters={
     *      {"name"="otroTipoDocumento", "dataType"="string", "required"=false, "description"="otroTipoDocumento Documento"},
     *      {"name"="valido", "dataType"="boolean", "required"=false, "description"="valido Documento"},
     *      {"name"="comentarios", "dataType"="string", "required"=false, "description"="comentarios Documento"},
     *      {"name"="descripcion", "dataType"="string", "required"=false, "description"="descripcion Documento"},
     *      {"name"="idLgac", "dataType"="integer", "required"=true, "description"="idLgac Documento"},
     *      {"name"="idArchivo", "dataType"="integer", "required"=true, "description"="idArchivo Documento"},
     *      {"name"="idTipoDocumento", "dataType"="integer", "required"=true, "description"="idTipoDocumento Documento"},
     *      {"name"="idEstudiante", "dataType"="integer", "required"=true, "description"="idEstudiante Documento"},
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
    public function postDocumentoAction(Request $request)
    {
        try {
            $newDocumentos = $this->container->get('app.entity.handler')->post(
                $request->request->all(),
                self::NOMBRE_ENTIDAD
            );
            $routeOptions = array(
                    'id' => $newDocumentos->getId(),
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
     * Actualiza una registro de Documento existente o Crea un nuevo registro de Documento.
     *
     * @ApiDoc(
     *   section = "Documento",
     *   description = "Actualiza una registro de Documento existente o Crea un nuevo registro de Documento.",
     *   parameters={
     *      {"name"="otroTipoDocumento", "dataType"="string", "required"=false, "description"="otroTipoDocumento Documento"},
     *      {"name"="valido", "dataType"="boolean", "required"=false, "description"="valido Documento"},
     *      {"name"="comentarios", "dataType"="string", "required"=false, "description"="comentarios Documento"},
     *      {"name"="descripcion", "dataType"="string", "required"=false, "description"="descripcion Documento"},
     *      {"name"="idLgac", "dataType"="integer", "required"=true, "description"="idLgac Documento"},
     *      {"name"="idArchivo", "dataType"="integer", "required"=true, "description"="idArchivo Documento"},
     *      {"name"="idTipoDocumento", "dataType"="integer", "required"=true, "description"="idTipoDocumento Documento"},
     *      {"name"="idEstudiante", "dataType"="integer", "required"=true, "description"="idEstudiante Documento"},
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
     * @param int     $id      the Documento id
     *
     * @return Response
     *
     * @throws NotFoundHttpException when  not exist
     */
    public function putDocumentoAction(Request $request, $id)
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
     * Actualiza un registro de Documentos existente.
     *
     * @ApiDoc(
     *   section = "Documento",
     *   description = "Actualiza un registro de Documentos existente.",
     *   parameters={
     *      {"name"="otroTipoDocumento", "dataType"="string", "required"=false, "description"="otroTipoDocumento Documento"},
     *      {"name"="valido", "dataType"="boolean", "required"=false, "description"="valido Documento"},
     *      {"name"="comentarios", "dataType"="string", "required"=false, "description"="comentarios Documento"},
     *      {"name"="descripcion", "dataType"="string", "required"=false, "description"="descripcion Documento"},
     *      {"name"="idLgac", "dataType"="integer", "required"=true, "description"="idLgac Documento"},
     *      {"name"="idArchivo", "dataType"="integer", "required"=true, "description"="idArchivo Documento"},
     *      {"name"="idTipoDocumento", "dataType"="integer", "required"=true, "description"="idTipoDocumento Documento"},
     *      {"name"="idEstudiante", "dataType"="integer", "required"=true, "description"="idEstudiante Documento"},
     *   },
     *   statusCodes = {
     *     204 = "Codigo generado cuando la consulta actualiza un Registro",
     *     400 = "Codigo generado cuando la consulta responde con errores."
     *   }
     * )
     *
     *
     * @param Request $request the request object
     * @param int     $id      the Documento id
     *
     * @return Response
     *
     * @throws NotFoundHttpException when Documento not exist
     */
    public function patchDocumentoAction(Request $request, $id)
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
     * Elimina un registro de Documento existente.
     *
     * @ApiDoc(
     *   section = "Documento",
     *   description = "Elimina un registro de Documento existente.",
     *   statusCodes = {
     *     204 = "Codigo generado cuando la consulta actualiza un Registro",
     *     400 = "Codigo generado cuando la consulta responde con errores."
     *   }
     * )
     *
     *
     * @param int     $id      the Documento id
     *
     * @return Response
     *
     * @throws NotFoundHttpException when Documento not exist
     */
    public function deleteDocumentoAction($id)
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
     * Busca un registro de Documento o lanza una excepción 404.
     *
     * @param mixed $id
     *
     * @return Documentos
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
        $activeSheet->setCellValue('A1', 'Nombre del documento');
        $activeSheet->setCellValue('B1', 'Estatus');
        $activeSheet->setCellValue('C1', 'Última actualización');

        $i = 2;
        foreach ($listaElementos as $elemento) {
            $activeSheet->setCellValue('A'.$i, ($elemento->getIdArchivo()) ? $elemento->getIdArchivo()->getNombre() : '');
            $activeSheet->setCellValue('B'.$i, ($elemento->getActivo() == 1) ? 'Activo' : 'Inactivo');
            $activeSheet->setCellValue('C'.$i, getUltimaActualizacion()->format('Y-m-d H:i'));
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

        $pdf->Cell(40, 7, 'Nombre del documento', 1, 0, 'C');
        $pdf->Cell(40, 7, 'Estatus', 1, 0, 'C');
        $pdf->Cell(40, 7, 'Última actualización', 1, 0, 'C');
        $pdf->Ln();

        $i = 2;
        foreach ($listaElementos as $elemento) {
            $pdf->Cell(40, 7, ($elemento->getIdArchivo()) ? $elemento->getIdArchivo()->getNombre() : '', 1, 0, 'C');
            $pdf->Cell(40, 7, ($elemento->getActivo() == 1) ? 'Activo' : 'Inactivo', 1, 0, 'C');
            $pdf->Cell(40, 7, $elemento->getUltimaActualizacion()->format('Y-m-d H:i'), 1, 0, 'C');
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

