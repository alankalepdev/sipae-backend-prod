<?php
namespace AppBundle\Controller;

use AppBundle\Entity\EstudiantesGrupoIdioma;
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

class EstudiantesGrupoIdiomaController extends FOSRestController
{
    const NOMBRE_ENTIDAD = 'EstudiantesGrupoIdioma';
    /**
     * Lista de registros de EstudiantesGrupoIdioma.
     *
     * @ApiDoc(
     *   section = "EstudiantesGrupoIdioma",
     *   description = "Lista de registros de EstudiantesGrupoIdioma.",
     *   statusCodes = {
     *     200 = "Codigo generado cuando la consulta fue correcta",
     *   }
     * )
     *
     * @Annotations\QueryParam(name="pagina", requirements="d+", nullable=true, description="Pagina desde la cual comienza la lista de EstudiantesGrupoIdioma")
     * @Annotations\QueryParam(name="limit", requirements="d+", nullable=true, description="Cuantos registros debe regresar por pagina")
     * @Annotations\QueryParam(name="criterios", nullable=true, description="Criterios de busqueda(campo~valor:IGUAL,campo2~valor:LIKE)")
     * @Annotations\QueryParam(name="ordenamiento", nullable=true, description="Criterios de ordenamiento(campo:ASC,campo2:DESC)")
     *
     * @param Request $request      the request object
     *
     * @return array
     */
    public function getListaEstudiantesGrupoIdiomaAction(Request $request)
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
     * Obtiene un registro de un registro EstudiantesGrupoIdioma con un identificador($id)
     *
     * @ApiDoc(
     *   section = "EstudiantesGrupoIdioma",
     *   description = "Obtiene un registro de un registro EstudiantesGrupoIdioma con un identificador($id)",
     *   output = "AppBundle\Entity\EstudiantesGrupoIdioma",
     *   statusCodes = {
     *     200 = "Codigo generado cuando la consulta fue correcta",
     *     404 = "Codigo generado cuando la consulta no encontrada registros"
     *   }
     * )
     *
     *
     * @param int $id Identificador del EstudiantesGrupoIdioma
     *
     * @return Response
     *
     * @throws NotFoundHttpException cuando no existe el registro
     */
    public function getEstudiantesGrupoIdiomaAction($id)
    {
        $estudiantesGrupoIdioma = $this->getOr404($id);
        $serializer = SerializerBuilder::create()->build();
        $jsonContent = $serializer->serialize($estudiantesGrupoIdioma, 'json',
            SerializationContext::create()->enableMaxDepthChecks());
        return json_decode($jsonContent, true);
    }

    /**
     * Crea un nuevo registro EstudiantesGrupoIdioma.
     *
     * @ApiDoc(
     *   section = "EstudiantesGrupoIdioma",
     *   description = "Crea un nuevo registro EstudiantesGrupoIdioma.",
     *   parameters={
     *      {"name"="calificacion", "dataType"="float", "required"=false, "description"="calificacion"},
     *      {"name"="idGrupoIdioma", "dataType"="integer", "required"=true, "description"="idGrupoIdioma EstudiantesGrupoIdioma"},
     *      {"name"="idEstudiante", "dataType"="integer", "required"=true, "description"="idEstudiante EstudiantesGrupoIdioma"},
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
    public function postEstudiantesGrupoIdiomaAction(Request $request)
    {
        try {
            $newEstudiantesGrupoIdioma = $this->container->get('app.entity.handler')->post(
                $request->request->all(),
                self::NOMBRE_ENTIDAD
            );
            $routeOptions = array(
                    'id' => $newEstudiantesGrupoIdioma->getId(),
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
     * Actualiza una registro de EstudiantesGrupoIdioma existente o Crea un nuevo registro de EstudiantesGrupoIdioma.
     *
     * @ApiDoc(
     *   section = "EstudiantesGrupoIdioma",
     *   description = "Actualiza una registro de EstudiantesGrupoIdioma existente o Crea un nuevo registro de EstudiantesGrupoIdioma.",
     *   parameters={
     *      {"name"="calificacion", "dataType"="float", "required"=false, "description"="calificacion"},
     *      {"name"="idGrupoIdioma", "dataType"="integer", "required"=true, "description"="idGrupoIdioma EstudiantesGrupoIdioma"},
     *      {"name"="idEstudiante", "dataType"="integer", "required"=true, "description"="idEstudiante EstudiantesGrupoIdioma"},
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
     * @param int     $id      the EstudiantesGrupoIdioma id
     *
     * @return Response
     *
     * @throws NotFoundHttpException when  not exist
     */
    public function putEstudiantesGrupoIdiomaAction(Request $request, $id)
    {
        try {
            if (!($estudiantesGrupoIdioma = $this->container->get('app.entity.handler')->get($id, self::NOMBRE_ENTIDAD))) {
                $statusCode = Codes::HTTP_CREATED;
                $estudiantesGrupoIdioma = $this->container->get('app.entity.handler')->post(
                    $request->request->all(),
                    self::NOMBRE_ENTIDAD
                );
            } else {
                $statusCode = Codes::HTTP_NO_CONTENT;
                $estudiantesGrupoIdioma = $this->container->get('app.entity.handler')->put(
                    $estudiantesGrupoIdioma,
                    $request->request->all(),
                    self::NOMBRE_ENTIDAD
                );
            }
            $routeOptions = array(
                'id' => $estudiantesGrupoIdioma->getId(),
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
     * Actualiza un registro de EstudiantesGrupoIdioma existente.
     *
     * @ApiDoc(
     *   section = "EstudiantesGrupoIdioma",
     *   description = "Actualiza un registro de EstudiantesGrupoIdioma existente.",
     *   parameters={
     *      {"name"="calificacion", "dataType"="float", "required"=false, "description"="calificacion"},
     *      {"name"="idGrupoIdioma", "dataType"="integer", "required"=true, "description"="idGrupoIdioma EstudiantesGrupoIdioma"},
     *      {"name"="idEstudiante", "dataType"="integer", "required"=true, "description"="idEstudiante EstudiantesGrupoIdioma"},
     *   },
     *   statusCodes = {
     *     204 = "Codigo generado cuando la consulta actualiza un Registro",
     *     400 = "Codigo generado cuando la consulta responde con errores."
     *   }
     * )
     *
     *
     * @param Request $request the request object
     * @param int     $id      the EstudiantesGrupoIdioma id
     *
     * @return Response
     *
     * @throws NotFoundHttpException when EstudiantesGrupoIdioma not exist
     */
    public function patchEstudiantesGrupoIdiomaAction(Request $request, $id)
    {
        try {
            $estudiantesGrupoIdioma = $this->container->get('app.entity.handler')->patch(
                $this->getOr404($id),
                $request->request->all(),
                self::NOMBRE_ENTIDAD
            );
            $routeOptions = array(
                'id' => $estudiantesGrupoIdioma->getId(),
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
     * Elimina un registro de EstudiantesGrupoIdioma existente.
     *
     * @ApiDoc(
     *   section = "EstudiantesGrupoIdioma",
     *   description = "Elimina un registro de EstudiantesGrupoIdioma existente.",
     *   statusCodes = {
     *     204 = "Codigo generado cuando la consulta actualiza un Registro",
     *     400 = "Codigo generado cuando la consulta responde con errores."
     *   }
     * )
     *
     *
     * @param int     $id      the EstudiantesGrupoIdioma id
     *
     * @return Response
     *
     * @throws NotFoundHttpException when EstudiantesGrupoIdioma not exist
     */
    public function deleteEstudiantesGrupoIdiomaAction($id)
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
     * Busca un registro de EstudiantesGrupoIdioma o lanza una excepci�n 404.
     *
     * @param mixed $id
     *
     * @return EstudiantesGrupoIdioma
     *
     * @throws NotFoundHttpException
     */
    protected function getOr404($id)
    {
        if (!($estudiantesGrupoIdioma = $this->container->get('app.entity.handler')->get($id, self::NOMBRE_ENTIDAD))) {
            throw new NotFoundHttpException(sprintf('El recurso \'%s\' no fue encontrado.',$id));
        }
        return $estudiantesGrupoIdioma;
    }

    public static function exportExcel($listaElementos, $phpExcel, $request){
        $phpExcelObject = $phpExcel->createPHPExcelObject();

        $activeSheet = $phpExcelObject->setActiveSheetIndex(0);
        $activeSheet->setCellValue('A1', 'No.');
        $activeSheet->setCellValue('B1', 'Matrícula');
        $activeSheet->setCellValue('C1', 'Nombre del Alumno');
        
        $i = 2;

        $elementosOrdenados = [];
        foreach ($listaElementos as $key => $elemento) {
            $arrayElemento = [];
            $arrayElemento['nombre'] = $elemento->getIdEstudiante()->getIdDatosPersonales()->getPrimerApellido().' '.
            $elemento->getIdEstudiante()->getIdDatosPersonales()->getSegundoApellido().' '.
            $elemento->getIdEstudiante()->getIdDatosPersonales()->getNombre();  

            $arrayElemento['matricula'] = $elemento->getIdEstudiante()->getIdMatricula()->getMatriculaCompleta();

            $elementosOrdenados[$elemento->getIdEstudiante()->getIdDatosPersonales()->getPrimerApellido().' '.
            $elemento->getIdEstudiante()->getIdDatosPersonales()->getSegundoApellido().' '.
            $elemento->getIdEstudiante()->getIdDatosPersonales()->getNombre()] = $arrayElemento;
        }

        ksort($elementosOrdenados);
        $cont = 1;
        foreach ($elementosOrdenados as $elemento) {
            $activeSheet->setCellValue('A'.$i, $cont);
            $activeSheet->setCellValue('B'.$i, $elemento['matricula']);
            $activeSheet->setCellValue('C'.$i, $elemento['nombre']);
            $i++;
            $cont++;
        }

        for($col = 'A'; $col !== 'C'; $col++) {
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

    public function exportPDF($listaElementos, $request){
        $grupoIdioma = null;
        if (sizeof($listaElementos) > 0) {
            $grupoIdioma = $listaElementos[0]->getIdGrupoIdioma();
        }

        $elementosOrdenados = [];
        $cont = 1;
        foreach ($listaElementos as $key => $elemento) {
            $arrayElemento = [];
            $arrayElemento['nombre'] = $elemento->getIdEstudiante()->getIdDatosPersonales()->getPrimerApellido().' '.
            $elemento->getIdEstudiante()->getIdDatosPersonales()->getSegundoApellido().' '.
            $elemento->getIdEstudiante()->getIdDatosPersonales()->getNombre();  

           // $arrayElemento['numero'] = $cont;

            $arrayElemento['matricula'] = $elemento->getIdEstudiante()->getIdMatricula()->getMatriculaCompleta();

            $elementosOrdenados[$elemento->getIdEstudiante()->getIdDatosPersonales()->getPrimerApellido().' '.
            $elemento->getIdEstudiante()->getIdDatosPersonales()->getSegundoApellido().' '.
            $elemento->getIdEstudiante()->getIdDatosPersonales()->getNombre()] = $arrayElemento;
            $cont++;
        }

        ksort($elementosOrdenados);

        $html = $this->renderView(
            'formatos/lista-asistencia-grupos-idiomas.html.twig',
            array(
                'asistencias' => $elementosOrdenados,
                'idiomas' => true,
                'grupoIdioma' => $grupoIdioma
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

