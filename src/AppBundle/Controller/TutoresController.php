<?php
namespace AppBundle\Controller;

use AppBundle\Entity\Tutores;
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

class TutoresController extends FOSRestController
{
    const NOMBRE_ENTIDAD = 'Tutores';
    /**
     * Lista de registros de Tutor.
     *
     * @ApiDoc(
     *   section = "Tutor",
     *   description = "Lista de registros de Tutor.",
     *   statusCodes = {
     *     200 = "Codigo generado cuando la consulta fue correcta",
     *   }
     * )
     *
     * @Annotations\QueryParam(name="pagina", requirements="d+", nullable=true, description="Pagina desde la cual comienza la lista de Tutores")
     * @Annotations\QueryParam(name="limit", requirements="d+", nullable=true, description="Cuantos registros debe regresar por pagina")
     * @Annotations\QueryParam(name="criterios", nullable=true, description="Criterios de busqueda(campo~valor:IGUAL,campo2~valor:LIKE)")
     * @Annotations\QueryParam(name="ordenamiento", nullable=true, description="Criterios de ordenamiento(campo:ASC,campo2:DESC)")
     *
     * @param Request $request      the request object
     *
     * @return array
     */
    public function getTutoresAction(Request $request)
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
     * Obtiene un registro de un registro Tutor con un identificador($id)
     *
     * @ApiDoc(
     *   section = "Tutor",
     *   description = "Obtiene un registro de un registro Tutor con un identificador($id)",
     *   output = "AppBundle\Entity\Tutores",
     *   statusCodes = {
     *     200 = "Codigo generado cuando la consulta fue correcta",
     *     404 = "Codigo generado cuando la consulta no encontrada registros"
     *   }
     * )
     *
     *
     * @param int $id Identificador del Tutor
     *
     * @return Response
     *
     * @throws NotFoundHttpException cuando no existe el registro
     */
    public function getTutorAction($id)
    {
        $tutor = $this->getOr404($id);
        return $tutor;
    }

    /**
     * Crea un nuevo registro Tutor.
     *
     * @ApiDoc(
     *   section = "Tutor",
     *   description = "Crea un nuevo registro Tutor.",
     *   parameters={
     *      {"name"="nombreTrabajo", "dataType"="string", "required"=true, "description"="nombre del trabajo"},
     *      {"name"="calificacion", "dataType"="string", "required"=true, "description"="calificacion Tutor"},
     *      {"name"="fechaAsignacion", "dataType"="dateTime", "required"=true, "description"="fecha asignacion Tutor"},
     *      {"name"="idLgac", "dataType"="integer", "required"=true, "description"="idLgac Tutor"},
     *      {"name"="idTipoTesis", "dataType"="integer", "required"=true, "description"="idTipoTesis Tutor"},
     *      {"name"="idTipo", "dataType"="integer", "required"=true, "description"="Tipo Asignacion Tutor"},
     *      {"name"="idProfesor", "dataType"="integer", "required"=true, "description"="idProfesor Tutor"},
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
    public function postTutorAction(Request $request)
    {
        try {
            $newTutores = $this->container->get('app.entity.handler')->post(
                $request->request->all(),
                self::NOMBRE_ENTIDAD
            );
            $routeOptions = array(
                    'id' => $newTutores->getId(),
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
     * Actualiza una registro de Tutor existente o Crea un nuevo registro de Tutor.
     *
     * @ApiDoc(
     *   section = "Tutor",
     *   description = "Actualiza una registro de Tutor existente o Crea un nuevo registro de Tutor.",
     *   parameters={
     *      {"name"="nombreTrabajo", "dataType"="string", "required"=true, "description"="nombre del trabajo"},
     *      {"name"="calificacion", "dataType"="string", "required"=true, "description"="calificacion Tutor"},
     *      {"name"="fechaAsignacion", "dataType"="dateTime", "required"=true, "description"="fecha asignacion Tutor"},
     *      {"name"="idLgac", "dataType"="integer", "required"=true, "description"="idLgac Tutor"},
     *      {"name"="idTipoTesis", "dataType"="integer", "required"=true, "description"="idTipoTesis Tutor"},
     *      {"name"="idTipo", "dataType"="integer", "required"=true, "description"="Tipo Asignacion Tutor"},
     *      {"name"="idProfesor", "dataType"="integer", "required"=true, "description"="idProfesor Tutor"},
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
     * @param int     $id      the Tutor id
     *
     * @return Response
     *
     * @throws NotFoundHttpException when  not exist
     */
    public function putTutorAction(Request $request, $id)
    {
        try {
            if (!($tutor = $this->container->get('app.entity.handler')->get($id, self::NOMBRE_ENTIDAD))) {
                $statusCode = Codes::HTTP_CREATED;
                $tutor = $this->container->get('app.entity.handler')->post(
                    $request->request->all(),
                    self::NOMBRE_ENTIDAD
                );
            } else {
                $statusCode = Codes::HTTP_NO_CONTENT;
                $tutor = $this->container->get('app.entity.handler')->put(
                    $tutor,
                    $request->request->all(),
                    self::NOMBRE_ENTIDAD
                );
            }
            $routeOptions = array(
                'id' => $tutor->getId(),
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
     * Actualiza un registro de Tutores existente.
     *
     * @ApiDoc(
     *   section = "Tutor",
     *   description = "Actualiza un registro de Tutores existente.",
     *   parameters={
     *      {"name"="nombreTrabajo", "dataType"="string", "required"=true, "description"="nombre del trabajo"},
     *      {"name"="calificacion", "dataType"="string", "required"=true, "description"="calificacion Tutor"},
     *      {"name"="fechaAsignacion", "dataType"="dateTime", "required"=true, "description"="fecha asignacion Tutor"},
     *      {"name"="idLgac", "dataType"="integer", "required"=true, "description"="idLgac Tutor"},
     *      {"name"="idTipoTesis", "dataType"="integer", "required"=true, "description"="idTipoTesis Tutor"},
     *      {"name"="idTipo", "dataType"="integer", "required"=true, "description"="Tipo Asignacion Tutor"},
     *      {"name"="idProfesor", "dataType"="integer", "required"=true, "description"="idProfesor Tutor"},
     *   },
     *   statusCodes = {
     *     204 = "Codigo generado cuando la consulta actualiza un Registro",
     *     400 = "Codigo generado cuando la consulta responde con errores."
     *   }
     * )
     *
     *
     * @param Request $request the request object
     * @param int     $id      the Tutor id
     *
     * @return Response
     *
     * @throws NotFoundHttpException when Tutor not exist
     */
    public function patchTutorAction(Request $request, $id)
    {
        try {
            $tutor = $this->container->get('app.entity.handler')->patch(
                $this->getOr404($id),
                $request->request->all(),
                self::NOMBRE_ENTIDAD
            );
            $routeOptions = array(
                'id' => $tutor->getId(),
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
     * Elimina un registro de Tutor existente.
     *
     * @ApiDoc(
     *   section = "Tutor",
     *   description = "Elimina un registro de Tutor existente.",
     *   statusCodes = {
     *     204 = "Codigo generado cuando la consulta actualiza un Registro",
     *     400 = "Codigo generado cuando la consulta responde con errores."
     *   }
     * )
     *
     *
     * @param int     $id      the Tutor id
     *
     * @return Response
     *
     * @throws NotFoundHttpException when Tutor not exist
     */
    public function deleteTutorAction($id)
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
     * Busca un registro de Tutor o lanza una excepción 404.
     *
     * @param mixed $id
     *
     * @return Tutores
     *
     * @throws NotFoundHttpException
     */
    protected function getOr404($id)
    {
        if (!($tutor = $this->container->get('app.entity.handler')->get($id, self::NOMBRE_ENTIDAD))) {
            throw new NotFoundHttpException(sprintf('El recurso \'%s\' no fue encontrado.',$id));
        }
        return $tutor;
    }

    public function exportPDF($listaElementos, $request){
        $html = $this->renderView(
            'formatos/tutores.html.twig',
            array(
                'tutores' => $listaElementos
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


    public static function exportExcel($listaElementos, $phpExcel, $request){
        $phpExcelObject = $phpExcel->createPHPExcelObject();

        $activeSheet = $phpExcelObject->setActiveSheetIndex(0);
        $activeSheet->setCellValue('A1', 'Nombre del trabajo');
        $activeSheet->setCellValue('B1', 'Calificación');
        $activeSheet->setCellValue('C1', 'Fecha de asignación');
        $activeSheet->setCellValue('D1', 'Lgac');
        $activeSheet->setCellValue('E1', 'Tipo de tesis');
        $activeSheet->setCellValue('F1', 'Tipo');
        $activeSheet->setCellValue('G1', 'Profesor');


        $i = 2;
        foreach ($listaElementos as $elemento) {
            $activeSheet->setCellValue('A'.$i, $elemento->getNombreTrabajo());
            $activeSheet->setCellValue('B'.$i, $elemento->getCalificacion());
            $activeSheet->setCellValue('C'.$i, $elemento->getFechaAsignacion()->format('Y-m-d'));
            $activeSheet->setCellValue('D'.$i, ($elemento->getIdLgac()) ? $elemento->getIdLgac()->getDenominacion() : '');
            $activeSheet->setCellValue('E'.$i, ($elemento->getIdTipoTesis()) ? $elemento->getIdTipoTesis()->getValor() : '');
            $activeSheet->setCellValue('F'.$i, ($elemento->getIdTipo()) ? $elemento->getIdTipo()->getValor() : '');
            $activeSheet->setCellValue('G'.$i, ($elemento->getIdProfesor()) ? $elemento->getIdProfesor()->getNombreCompleto() : '');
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

