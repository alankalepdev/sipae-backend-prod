<?php
namespace AppBundle\Controller;

use AppBundle\Entity\Boletas;
use AppBundle\Entity\EstudianteMateriaImpartida;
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
use AppBundle\Util\Ticket;
use JMS\Serializer\SerializationContext;
use JMS\Serializer\SerializerBuilder;

class BoletasController extends FOSRestController
{
    const NOMBRE_ENTIDAD = 'Boletas';
    const ENTIDAD_ESTUDIANTE_MATERIA = 'EstudianteMateriaImpartida';
    const ENTIDAD_PROMOCION_PERIODO_ESCOLAR = 'PromocionPeriodoEscolar';
    const ENTIDAD_PUESTOS = 'Puestos';
    /**
     * Lista de registros de Boletas.
     *
     * @ApiDoc(
     *   section = "Boletas",
     *   description = "Lista de registros de Boletas.",
     *   statusCodes = {
     *     200 = "Codigo generado cuando la consulta fue correcta",
     *   }
     * )
     *
     * @Annotations\QueryParam(name="pagina", requirements="d+", nullable=true, description="Pagina desde la cual comienza la lista de Boletas")
     * @Annotations\QueryParam(name="limit", requirements="d+", nullable=true, description="Cuantos registros debe regresar por pagina")
     * @Annotations\QueryParam(name="criterios", nullable=true, description="Criterios de busqueda(campo~valor:IGUAL,campo2~valor:LIKE)")
     * @Annotations\QueryParam(name="ordenamiento", nullable=true, description="Criterios de ordenamiento(campo:ASC,campo2:DESC)")
     *
     * @param Request $request      the request object
     *
     * @return array
     */
    public function getBoletasAction(Request $request)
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
     * Obtiene un registro de un registro Boletas con un identificador($id)
     *
     * @ApiDoc(
     *   section = "Boletas",
     *   description = "Obtiene un registro de un registro Boletas con un identificador($id)",
     *   output = "AppBundle\Entity\Boletas",
     *   statusCodes = {
     *     200 = "Codigo generado cuando la consulta fue correcta",
     *     404 = "Codigo generado cuando la consulta no encontrada registros"
     *   }
     * )
     *
     *
     * @param int $id Identificador del Boletas
     *
     * @return Response
     *
     * @throws NotFoundHttpException cuando no existe el registro
     */
    public function getBoletaAction($id,Request $request)
    {
        $resultados = array();
        $boleta = $this->getOr404($id);
        if($boleta){
            $urlBaseExport = $this->getUrlBaseUrlEntidad($request->getUri());
            $currentUrl = str_replace(strtolower(self::NOMBRE_ENTIDAD), 'exportarentidad', $urlBaseExport);
            $idBoleta = '&id=' . $id;
            $entidad = '&entidad=' . self::NOMBRE_ENTIDAD;
            $token = '&ticket='.Ticket::generarExportar($request->getClientIp(),self::NOMBRE_ENTIDAD);
            $resultadoPDF = $currentUrl . 'exportarentidad=PDF' . $idBoleta. $entidad . $token;
        }
        $resultados['boleta']=$boleta;
        $resultados['exportarPDF']=$resultadoPDF;

        $serializer = SerializerBuilder::create()->build();
        $jsonContent = $serializer->serialize($resultados, 'json',
            SerializationContext::create()->enableMaxDepthChecks());
        return json_decode($jsonContent, true);
    }

    /**
     * Crea un nuevo registro Boletas.
     *
     * @ApiDoc(
     *   section = "Boletas",
     *   description = "Crea un nuevo registro Boletas.",
     *   parameters={
     *      {"name"="expedida", "dataType"="boolean", "required"=true, "description"="expedida Boletas"},
     *      {"name"="fechaExpedicion", "dataType"="DateTime", "required"=false, "description"="fechaExpedicion de la Boleta"},
     *      {"name"="idPeriodoEscolar", "dataType"="integer", "required"=true, "description"="idPeriodoEscolar Boletas"},
     *      {"name"="idEstudiante", "dataType"="integer", "required"=true, "description"="idEstudiante Boletas"},
     *      {"name"="idEstudianteMovilidad", "dataType"="integer", "required"=true, "description"="idEstudianteMovilidad Boletas"},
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
    public function postBoletaAction(Request $request)
    {
        try {
            $newBoletas = $this->container->get('app.entity.handler')->post(
                $request->request->all(),
                self::NOMBRE_ENTIDAD
            );
            $routeOptions = array(
                    'id' => $newBoletas->getId(),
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
     * Actualiza una registro de Boletas existente o Crea un nuevo registro de Boletas.
     *
     * @ApiDoc(
     *   section = "Boletas",
     *   description = "Actualiza una registro de Boletas existente o Crea un nuevo registro de Boletas.",
     *   parameters={
     *      {"name"="expedida", "dataType"="boolean", "required"=true, "description"="expedida Boletas"},
     *      {"name"="fechaExpedicion", "dataType"="DateTime", "required"=false, "description"="fechaExpedicion de la Boleta"},
     *      {"name"="idPeriodoEscolar", "dataType"="integer", "required"=true, "description"="idPeriodoEscolar Boletas"},
     *      {"name"="idEstudiante", "dataType"="integer", "required"=true, "description"="idEstudiante Boletas"},
     *      {"name"="idEstudianteMovilidad", "dataType"="integer", "required"=true, "description"="idEstudianteMovilidad Boletas"},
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
     * @param int     $id      the Boletas id
     *
     * @return Response
     *
     * @throws NotFoundHttpException when  not exist
     */
    public function putBoletaAction(Request $request, $id)
    {
        try {
            if (!($boletas = $this->container->get('app.entity.handler')->get($id, self::NOMBRE_ENTIDAD))) {
                $statusCode = Codes::HTTP_CREATED;
                $boletas = $this->container->get('app.entity.handler')->post(
                    $request->request->all(),
                    self::NOMBRE_ENTIDAD
                );
            } else {
                $statusCode = Codes::HTTP_NO_CONTENT;
                $boletas = $this->container->get('app.entity.handler')->put(
                    $boletas,
                    $request->request->all(),
                    self::NOMBRE_ENTIDAD
                );
            }
            $routeOptions = array(
                'id' => $boletas->getId(),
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
     * Actualiza un registro de Boletas existente.
     *
     * @ApiDoc(
     *   section = "Boletas",
     *   description = "Actualiza un registro de Boletas existente.",
     *   parameters={
     *      {"name"="expedida", "dataType"="boolean", "required"=true, "description"="expedida Boletas"},
     *      {"name"="fechaExpedicion", "dataType"="DateTime", "required"=false, "description"="fechaExpedicion de la Boleta"},
     *      {"name"="idPeriodoEscolar", "dataType"="integer", "required"=true, "description"="idPeriodoEscolar Boletas"},
     *      {"name"="idEstudiante", "dataType"="integer", "required"=true, "description"="idEstudiante Boletas"},
     *      {"name"="idEstudianteMovilidad", "dataType"="integer", "required"=true, "description"="idEstudianteMovilidad Boletas"},
     *   },
     *   statusCodes = {
     *     204 = "Codigo generado cuando la consulta actualiza un Registro",
     *     400 = "Codigo generado cuando la consulta responde con errores."
     *   }
     * )
     *
     *
     * @param Request $request the request object
     * @param int     $id      the Boletas id
     *
     * @return Response
     *
     * @throws NotFoundHttpException when Boletas not exist
     */
    public function patchBoletaAction(Request $request, $id)
    {
        try {
            $boletas = $this->container->get('app.entity.handler')->patch(
                $this->getOr404($id),
                $request->request->all(),
                self::NOMBRE_ENTIDAD
            );
            $routeOptions = array(
                'id' => $boletas->getId(),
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
     * Elimina un registro de Boletas existente.
     *
     * @ApiDoc(
     *   section = "Boletas",
     *   description = "Elimina un registro de Boletas existente.",
     *   statusCodes = {
     *     204 = "Codigo generado cuando la consulta actualiza un Registro",
     *     400 = "Codigo generado cuando la consulta responde con errores."
     *   }
     * )
     *
     *
     * @param int     $id      the Boletas id
     *
     * @return Response
     *
     * @throws NotFoundHttpException when Boletas not exist
     */
    public function deleteBoletaAction($id)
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
     * Busca un registro de Boletas o lanza una excepci�n 404.
     *
     * @param mixed $id
     *
     * @return Boletas
     *
     * @throws NotFoundHttpException
     */
    protected function getOr404($id)
    {
        if (!($boletas = $this->container->get('app.entity.handler')->get($id, self::NOMBRE_ENTIDAD))) {
            throw new NotFoundHttpException(sprintf('El recurso \'%s\' no fue encontrado.',$id));
        }
        return $boletas;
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

    public function exportEntityPDF($boleta, $request){
        $exportarPDFDocumento = 'PDF';
        $exportarArray = explode('api/v1', $_SERVER['HTTP_HOST'].$_SERVER['REQUEST_URI']);
        $urlBaseExport = $exportarArray[0].'api/v1/listaestudiantemateriaimpartida';
        $parametros = 'idMateriaImpartida.idPeriodoEscolar.id~' .
            $boleta->getIdPeriodoEscolar()->getId().':IGUAL,idEstudiante.id~'.
            $boleta->getIdEstudiante()->getId().':IGUAL;AND';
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
        $listaEstudiantesPorMateria = $this->container->get('app.entity.handler')
            ->all(self::ENTIDAD_ESTUDIANTE_MATERIA, $urlBaseExport, 0, 0, $criterios, 0, $request->getClientIp(), array(), $exportarPDFDocumento);

        $semestre = null;
        if (sizeof($listaEstudiantesPorMateria['lista']) > 0) {
            $periodo = $listaEstudiantesPorMateria['lista'][0]->getIdMateriaImpartida()->getIdPeriodoEscolar()->getId();
            $promocion = $listaEstudiantesPorMateria['lista'][0]->getIdMateriaImpartida()->getIdPromocion()->getId();
            $urlBaseExport = $exportarArray[0].'api/v1/promocionesperiodoescolar';
            $parametros = 'idPeriodoEscolar.id~' .
                $periodo. ':IGUAL,idPromocion.id~'.$promocion.':IGUAL;AND';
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
            $promosPeriodos = $this->container->get('app.entity.handler')
                ->all(self::ENTIDAD_PROMOCION_PERIODO_ESCOLAR, $urlBaseExport, 0, 0, $criterios, 0, $request->getClientIp(), array(), $exportarPDFDocumento);
            if (sizeof($promosPeriodos['lista']) > 0)
                $semestre = $promosPeriodos['lista'][0]->getNumSemestre();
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
            ->all(self::ENTIDAD_PUESTOS, $urlBaseExport, 0, 0, $criterios, 0, $request->getClientIp(), array(), $exportarPDFDocumento);
        $director = null;
        if (sizeof($listaPuestos['lista']) > 0)
            $director = array_pop($listaPuestos['lista'])->getIdUsuario();

        $pathFirmaDirector = null;
        if ($director)
            if ($director->getIdFirma()) {
                $pathFirmaDirector = $this->container->get('app.entityfile.handler')->getPath(
                    $director->getIdFirma());
                if (!file_exists($pathFirmaDirector)) {
                    $pathFirmaDirector = null;
                }
            }

        $recursoRevision = false;
        if($boleta->getIdEstudiante()){
            $promedio = 0;
            $estudiantesMateriaImpartida = array();
            if($listaEstudiantesPorMateria){
                foreach ($listaEstudiantesPorMateria['lista'] as $estudianteMateria) {
                    if($estudianteMateria->getIdEstudiante()){
                        if ($estudianteMateria->getIdEstudiante()->getId() == $boleta->getIdEstudiante()->getId()) {
                            if ($estudianteMateria->getCalificacionRevision()) {
                                $promedio = $promedio + $estudianteMateria->getCalificacionRevision();
                                $recursoRevision = true;
                            } else {
                                $promedio = $promedio + $estudianteMateria->getCalificacionOrdinaria();
                            }
                            //array_push($estudiantesMateriaImpartida, $estudianteMateria);
                            /*if ($estudianteMateria->getIdMateriaImpartida()->getIdCursoOptativo()) {
                                $estudiantesMateriaImpartida[
                                    $estudianteMateria->getIdMateriaImpartida()->getIdCursoOptativo()->
                                    getClave()] = $estudianteMateria;
                            }else*/if ($estudianteMateria->getIdMateriaImpartida()->getIdMateria()) {
                                $estudiantesMateriaImpartida[
                                $estudianteMateria->getIdMateriaImpartida()->getIdMateria()->
                                getClave()] = $estudianteMateria;
                            }
                        }
                    }
                }
                $promedio=number_format($promedio/count($estudiantesMateriaImpartida), 2, '.', '');
                ksort($estudiantesMateriaImpartida);
            }
            $html = $this->renderView(
                'formatos/boleta.html.twig',
                array(
                    'boleta' => $boleta,
                    'estudiantesMateriaImpartida' => $estudiantesMateriaImpartida,
                    'promedio' => $promedio,
                    'semestre' => $semestre,
                    'recursoRevision' => $recursoRevision,
                    'director' => $director,
                    'firmaDirector' => $pathFirmaDirector
                )
            );
        }else{
            $promedioEstudianteMovilidad = 0;
            $estudiantesMovilidadMateriaImpartida = array();
            if($listaEstudiantesPorMateria){
                foreach ($listaEstudiantesPorMateria['lista'] as $estudianteMateria) {
                    if($estudianteMateria->getIdEstudianteMovilidadExterna()){
                        if ($estudianteMateria->getIdEstudianteMovilidadExterna()->getId() == $boleta->getIdEstudianteMovilidad()->getId()) {
                            if ($estudianteMateria->getCalificacionRevision()) {
                                $promedioEstudianteMovilidad = $promedioEstudianteMovilidad +
                                    $estudianteMateria->getCalificacionRevision();
                                $recursoRevision = true;
                            } else {
                                $promedioEstudianteMovilidad = $promedioEstudianteMovilidad +
                                    $estudianteMateria->getCalificacionOrdinaria();
                            }
                            //array_push($estudiantesMovilidadMateriaImpartida, $estudianteMateria);
                            /*if ($estudianteMateria->getIdMateriaImpartida()->getIdCursoOptativo()) {
                                $estudiantesMateriaImpartida[
                                $estudianteMateria->getIdMateriaImpartida()->getIdCursoOptativo()->
                                getClave()] = $estudianteMateria;
                            }else*/if ($estudianteMateria->getIdMateriaImpartida()->getIdMateria()) {
                                $estudiantesMateriaImpartida[
                                $estudianteMateria->getIdMateriaImpartida()->getIdMateria()->
                                getClave()] = $estudianteMateria;
                            }
                        }
                    }

                }
                $promedioEstudianteMovilidad=number_format(
                    $promedioEstudianteMovilidad/count($estudiantesMovilidadMateriaImpartida), 2, '.', ''
                );
                ksort($estudiantesMateriaImpartida);
            }
            $html = $this->renderView(
                'formatos/boletaEstudianteMovilidad.html.twig',
                array(
                    'boleta' => $boleta,
                    'estudiantesMateriaImpartida' => $estudiantesMovilidadMateriaImpartida,
                    'promedio' => $promedioEstudianteMovilidad,
                    'semestre' => $semestre,
                    'recursoRevision' => $recursoRevision,
                    'director' => $director,
                    'firmaDirector' => $pathFirmaDirector
                )
            );
        }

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
}

