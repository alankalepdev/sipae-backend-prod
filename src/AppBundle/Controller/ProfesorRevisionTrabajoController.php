<?php
namespace AppBundle\Controller;

use AppBundle\Entity\ProfesorRevisionTrabajo;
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
use JMS\Serializer\SerializationContext;
use JMS\Serializer\SerializerBuilder;

class ProfesorRevisionTrabajoController extends FOSRestController
{
    const NOMBRE_ENTIDAD = 'ProfesorRevisionTrabajo';
    /**
     * Lista de registros de ProfesorRevisionTrabajo.
     *
     * @ApiDoc(
     *   section = "ProfesorRevisionTrabajo",
     *   description = "Lista de registros de ProfesorRevisionTrabajo.",
     *   statusCodes = {
     *     200 = "Codigo generado cuando la consulta fue correcta",
     *   }
     * )
     *
     * @Annotations\QueryParam(name="pagina", requirements="d+", nullable=true, description="Pagina desde la cual comienza la lista de ProfesorRevisionTrabajo")
     * @Annotations\QueryParam(name="limit", requirements="d+", nullable=true, description="Cuantos registros debe regresar por pagina")
     * @Annotations\QueryParam(name="criterios", nullable=true, description="Criterios de busqueda(campo~valor:IGUAL,campo2~valor:LIKE)")
     * @Annotations\QueryParam(name="ordenamiento", nullable=true, description="Criterios de ordenamiento(campo:ASC,campo2:DESC)")
     *
     * @param Request $request      the request object
     *
     * @return array
     */
    public function getProfesoresRevisionesTrabajosAction(Request $request)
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
     * Obtiene un registro de un registro ProfesorRevisionTrabajo con un identificador($id)
     *
     * @ApiDoc(
     *   section = "ProfesorRevisionTrabajo",
     *   description = "Obtiene un registro de un registro ProfesorRevisionTrabajo con un identificador($id)",
     *   output = "AppBundle\Entity\ProfesorRevisionTrabajo",
     *   statusCodes = {
     *     200 = "Codigo generado cuando la consulta fue correcta",
     *     404 = "Codigo generado cuando la consulta no encontrada registros"
     *   }
     * )
     *
     *
     * @param int $id Identificador del ProfesorRevisionTrabajo
     *
     * @return Response
     *
     * @throws NotFoundHttpException cuando no existe el registro
     */
    public function getProfesorRevisionTrabajoAction($id)
    {
        $planEstudiosMateria = $this->getOr404($id);
        $serializer = SerializerBuilder::create()->build();
        $jsonContent = $serializer->serialize($planEstudiosMateria, 'json',
            SerializationContext::create()->enableMaxDepthChecks());
        return json_decode($jsonContent, true);
    }

    /**
     * Crea un nuevo registro ProfesorRevisionTrabajo.
     *
     * @ApiDoc(
     *   section = "ProfesorRevisionTrabajo",
     *   description = "Crea un nuevo registro ProfesorRevisionTrabajo.",
     *   parameters={
     *      {"name"="idSolicitudExamenTrabajo", "dataType"="integer", "required"=true, "description"="idSolicitudExamenTrabajo ProfesorRevisionTrabajo"},
     *      {"name"="idProfesor", "dataType"="integer", "required"=true, "description"="idProfesor ProfesorRevisionTrabajo"},
     *      {"name"="calificacionDefinitiva", "dataType"="integer", "required"=false, "description"="calificacionDefinitiva ProfesorRevisionTrabajo"},
     *      {"name"="idRecursoRevision", "dataType"="integer", "required"=true, "description"="idRecursoRevision ProfesorRevisionTrabajo"},
     *      {"name"="comentariosEvaluacion", "dataType"="string", "required"=true, "description"="comentariosEvaluacion ProfesorRevisionTrabajo"},
     *      {"name"="idEstatus", "dataType"="integer", "required"=true, "description"="idEstatus de ProfesorRevisionTrabajo"},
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
    public function postProfesorRevisionTrabajoAction(Request $request)
    {
        try {
            $newProfesorRevisionTrabajo = $this->container->get('app.entity.handler')->post(
                $request->request->all(),
                self::NOMBRE_ENTIDAD
            );
            $routeOptions = array(
                    'id' => $newProfesorRevisionTrabajo->getId(),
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
     * Actualiza una registro de ProfesorRevisionTrabajo existente o Crea un nuevo registro de ProfesorRevisionTrabajo.
     *
     * @ApiDoc(
     *   section = "ProfesorRevisionTrabajo",
     *   description = "Actualiza una registro de ProfesorRevisionTrabajo existente o Crea un nuevo registro de ProfesorRevisionTrabajo.",
     *   parameters={
     *      {"name"="idSolicitudExamenTrabajo", "dataType"="integer", "required"=true, "description"="idSolicitudExamenTrabajo ProfesorRevisionTrabajo"},
     *      {"name"="idProfesor", "dataType"="integer", "required"=true, "description"="idProfesor ProfesorRevisionTrabajo"},
     *      {"name"="calificacionDefinitiva", "dataType"="integer", "required"=false, "description"="calificacionDefinitiva ProfesorRevisionTrabajo"},
     *      {"name"="idRecursoRevision", "dataType"="integer", "required"=true, "description"="idRecursoRevision ProfesorRevisionTrabajo"},
     *      {"name"="comentariosEvaluacion", "dataType"="string", "required"=true, "description"="comentariosEvaluacion ProfesorRevisionTrabajo"},
     *      {"name"="idEstatus", "dataType"="integer", "required"=true, "description"="idEstatus de ProfesorRevisionTrabajo"},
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
     * @param int     $id      the ProfesorRevisionTrabajo id
     *
     * @return Response
     *
     * @throws NotFoundHttpException when  not exist
     */
    public function putProfesorRevisionTrabajoAction(Request $request, $id)
    {
        try {
            if (!($profesorRevisionTrabajo = $this->container->get('app.entity.handler')->get($id, self::NOMBRE_ENTIDAD))) {
                $statusCode = Codes::HTTP_CREATED;
                $profesorRevisionTrabajo = $this->container->get('app.entity.handler')->post(
                    $request->request->all(),
                    self::NOMBRE_ENTIDAD
                );
            } else {
                $statusCode = Codes::HTTP_NO_CONTENT;
                $profesorRevisionTrabajo = $this->container->get('app.entity.handler')->put(
                    $profesorRevisionTrabajo,
                    $request->request->all(),
                    self::NOMBRE_ENTIDAD
                );
            }
            $routeOptions = array(
                'id' => $profesorRevisionTrabajo->getId(),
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
     * Actualiza un registro de ProfesorRevisionTrabajo existente.
     *
     * @ApiDoc(
     *   section = "ProfesorRevisionTrabajo",
     *   description = "Actualiza un registro de ProfesorRevisionTrabajo existente.",
     *   parameters={
     *      {"name"="idSolicitudExamenTrabajo", "dataType"="integer", "required"=true, "description"="idSolicitudExamenTrabajo ProfesorRevisionTrabajo"},
     *      {"name"="idProfesor", "dataType"="integer", "required"=true, "description"="idProfesor ProfesorRevisionTrabajo"},
     *      {"name"="calificacionDefinitiva", "dataType"="integer", "required"=false, "description"="calificacionDefinitiva ProfesorRevisionTrabajo"},
     *      {"name"="idRecursoRevision", "dataType"="integer", "required"=true, "description"="idRecursoRevision ProfesorRevisionTrabajo"},
     *      {"name"="comentariosEvaluacion", "dataType"="string", "required"=true, "description"="comentariosEvaluacion ProfesorRevisionTrabajo"},
     *      {"name"="idEstatus", "dataType"="integer", "required"=true, "description"="idEstatus de ProfesorRevisionTrabajo"},
     *   },
     *   statusCodes = {
     *     204 = "Codigo generado cuando la consulta actualiza un Registro",
     *     400 = "Codigo generado cuando la consulta responde con errores."
     *   }
     * )
     *
     *
     * @param Request $request the request object
     * @param int     $id      the ProfesorRevisionTrabajo id
     *
     * @return Response
     *
     * @throws NotFoundHttpException when ProfesorRevisionTrabajo not exist
     */
    public function patchProfesorRevisionTrabajoAction(Request $request, $id)
    {
        try {
            $profesorRevisionTrabajo = $this->container->get('app.entity.handler')->patch(
                $this->getOr404($id),
                $request->request->all(),
                self::NOMBRE_ENTIDAD
            );
            $routeOptions = array(
                'id' => $profesorRevisionTrabajo->getId(),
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
     * Elimina un registro de ProfesorRevisionTrabajo existente.
     *
     * @ApiDoc(
     *   section = "ProfesorRevisionTrabajo",
     *   description = "Elimina un registro de ProfesorRevisionTrabajo existente.",
     *   statusCodes = {
     *     204 = "Codigo generado cuando la consulta actualiza un Registro",
     *     400 = "Codigo generado cuando la consulta responde con errores."
     *   }
     * )
     *
     *
     * @param int     $id      the ProfesorRevisionTrabajo id
     *
     * @return Response
     *
     * @throws NotFoundHttpException when ProfesorRevisionTrabajo not exist
     */
    public function deleteProfesorRevisionTrabajoAction($id)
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
     * Busca un registro de ProfesorRevisionTrabajo o lanza una excepci�n 404.
     *
     * @param mixed $id
     *
     * @return ProfesorRevisionTrabajo
     *
     * @throws NotFoundHttpException
     */
    protected function getOr404($id)
    {
        if (!($profesorRevisionTrabajo = $this->container->get('app.entity.handler')->get($id, self::NOMBRE_ENTIDAD))) {
            throw new NotFoundHttpException(sprintf('El recurso \'%s\' no fue encontrado.',$id));
        }
        return $profesorRevisionTrabajo;
    }

    public static function exportExcel($listaElementos, $phpExcel, $request){
        $phpExcelObject = $phpExcel->createPHPExcelObject();

        $activeSheet = $phpExcelObject->setActiveSheetIndex(0);
        $activeSheet->setCellValue('A1', 'Identificador');
        $activeSheet->setCellValue('B1', 'Valor');
        $activeSheet->setCellValue('C1', 'ACTIVO');

        $i = 2;
        foreach ($listaElementos as $elemento) {
            $activeSheet->setCellValue('A'.$i, $elemento->getId());
            $activeSheet->setCellValue('B'.$i, $elemento->getValor());
            $activeSheet->setCellValue('C'.$i, $elemento->getActivo());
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
        $pdf->Cell(40, 7, 'Valor', 1, 0, 'C');
        $pdf->Cell(40, 7, 'ACTIVO', 1, 0, 'C');
        $pdf->Ln();

        $i = 2;
        foreach ($listaElementos as $elemento) {
            $pdf->Cell(40, 7, $elemento->getId(), 1, 0, 'C');
            $pdf->Cell(40, 7, $elemento->getValor(), 1, 0, 'C');
            $pdf->Cell(40, 7, $elemento->getActivo(), 1, 0, 'C');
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

