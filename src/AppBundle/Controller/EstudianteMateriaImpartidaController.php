<?php
namespace AppBundle\Controller;

use AppBundle\Entity\EstudianteMateriaImpartida;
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

class EstudianteMateriaImpartidaController extends FOSRestController
{
    const NOMBRE_ENTIDAD = 'EstudianteMateriaImpartida';
    /**
     * Lista de registros de EstudianteMateriaImpartida.
     *
     * @ApiDoc(
     *   section = "EstudianteMateriaImpartida",
     *   description = "Lista de registros de EstudianteMateriaImpartida.",
     *   statusCodes = {
     *     200 = "Codigo generado cuando la consulta fue correcta",
     *   }
     * )
     *
     * @Annotations\QueryParam(name="pagina", requirements="d+", nullable=true, description="Pagina desde la cual comienza la lista de EstudianteMateriaImpartida")
     * @Annotations\QueryParam(name="limit", requirements="d+", nullable=true, description="Cuantos registros debe regresar por pagina")
     * @Annotations\QueryParam(name="criterios", nullable=true, description="Criterios de busqueda(campo~valor:IGUAL,campo2~valor:LIKE)")
     * @Annotations\QueryParam(name="ordenamiento", nullable=true, description="Criterios de ordenamiento(campo:ASC,campo2:DESC)")
     *
     * @param Request $request      the request object
     *
     * @return array
     */
    public function getListaEstudianteMateriaImpartidaAction(Request $request)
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
     * Obtiene un registro de un registro EstudianteMateriaImpartida con un identificador($id)
     *
     * @ApiDoc(
     *   section = "EstudianteMateriaImpartida",
     *   description = "Obtiene un registro de un registro EstudianteMateriaImpartida con un identificador($id)",
     *   output = "AppBundle\Entity\EstudianteMateriaImpartida",
     *   statusCodes = {
     *     200 = "Codigo generado cuando la consulta fue correcta",
     *     404 = "Codigo generado cuando la consulta no encontrada registros"
     *   }
     * )
     *
     *
     * @param int $id Identificador del EstudianteMateriaImpartida
     *
     * @return Response
     *
     * @throws NotFoundHttpException cuando no existe el registro
     */
    public function getEstudianteMateriaImpartidaAction($id)
    {
        $estudianteMateriaImpartida = $this->getOr404($id);
        $serializer = SerializerBuilder::create()->build();
        $jsonContent = $serializer->serialize($estudianteMateriaImpartida, 'json',
            SerializationContext::create()->enableMaxDepthChecks());
        return json_decode($jsonContent, true);
    }

    /**
     * Crea un nuevo registro EstudianteMateriaImpartida.
     *
     * @ApiDoc(
     *   section = "EstudianteMateriaImpartida",
     *   description = "Crea un nuevo registro EstudianteMateriaImpartida.",
     *   parameters={
     *      {"name"="calificacionOrdinaria", "dataType"="float", "required"=false, "description"="calificacionOrdinaria EstudianteMateriaImpartida"},
     *      {"name"="calificacionIncompleta", "dataType"="float", "required"=false, "description"="calificacionIncompleta EstudianteMateriaImpartida"},
     *      {"name"="huboCalifIncompleta", "dataType"="boolean", "required"=false, "description"="huboCalifIncompleta EstudianteMateriaImpartida"},
     *      {"name"="calificacionRevision", "dataType"="float", "required"=false, "description"="calificacionRevision EstudianteMateriaImpartida"},
     *      {"name"="asistencia", "dataType"="boolean", "required"=false, "description"="asistencia EstudianteMateriaImpartida"},
     *      {"name"="comentarioAsistencia", "dataType"="integer", "required"=false, "description"="comentarioAsistencia EstudianteMateriaImpartida"},
     *      {"name"="fechaCaptura", "dataType"="Date", "required"=false, "description"="fechaCaptura EstudianteMateriaImpartida"},
     *      {"name"="fechaCulminacion", "dataType"="Date", "required"=false, "description"="fechaCulminacion EstudianteMateriaImpartida"},
     *      {"name"="idTipoMovilidad", "dataType"="integer", "required"=true, "description"="idTipoMovilidad entidad Estudiante"},
     *      {"name"="idEstudiante", "dataType"="integer", "required"=true, "description"="idEstudiante entidad Estudiante"},
     *      {"name"="idEstudianteMovilidadExterna", "dataType"="integer", "required"=true, "description"="idEstudiante entidad EstudiantesMovilidadExterna"},
     *      {"name"="idMateriaImpartida", "dataType"="integer", "required"=true, "description"="idMateriaImpartida"},
     *      {"name"="idMateriaInterprograma", "dataType"="integer", "required"=true, "description"="idMateriaInterprograma EstudianteMateriaImpartida"},
     *      {"name"="interprograma", "dataType"="boolean", "required"=false, "description"="interprograma EstudianteMateriaImpartida"},
     *      {"name"="idBoleta", "dataType"="integer", "required"=true, "description"="idBoleta EstudianteMateriaImpartida"},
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
    public function postEstudianteMateriaImpartidaAction(Request $request)
    {
        try {
            $newEstudianteMateriaImpartida = $this->container->get('app.entity.handler')->post(
                $request->request->all(),
                self::NOMBRE_ENTIDAD
            );
            $routeOptions = array(
                    'id' => $newEstudianteMateriaImpartida->getId(),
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
     * Actualiza una registro de EstudianteMateriaImpartida existente o Crea un nuevo registro de EstudianteMateriaImpartida.
     *
     * @ApiDoc(
     *   section = "EstudianteMateriaImpartida",
     *   description = "Actualiza una registro de EstudianteMateriaImpartida existente o Crea un nuevo registro de EstudianteMateriaImpartida.",
     *   parameters={
     *      {"name"="calificacionOrdinaria", "dataType"="float", "required"=false, "description"="calificacionOrdinaria EstudianteMateriaImpartida"},
     *      {"name"="calificacionIncompleta", "dataType"="float", "required"=false, "description"="calificacionIncompleta EstudianteMateriaImpartida"},
     *      {"name"="huboCalifIncompleta", "dataType"="boolean", "required"=false, "description"="huboCalifIncompleta EstudianteMateriaImpartida"},
     *      {"name"="calificacionRevision", "dataType"="float", "required"=false, "description"="calificacionRevision EstudianteMateriaImpartida"},
     *      {"name"="asistencia", "dataType"="boolean", "required"=false, "description"="asistencia EstudianteMateriaImpartida"},
     *      {"name"="comentarioAsistencia", "dataType"="integer", "required"=false, "description"="comentarioAsistencia EstudianteMateriaImpartida"},
     *      {"name"="fechaCaptura", "dataType"="Date", "required"=false, "description"="fechaCaptura EstudianteMateriaImpartida"},
     *      {"name"="fechaCulminacion", "dataType"="Date", "required"=false, "description"="fechaCulminacion EstudianteMateriaImpartida"},
     *      {"name"="idTipoMovilidad", "dataType"="integer", "required"=true, "description"="idTipoMovilidad entidad Estudiante"},
     *      {"name"="idEstudiante", "dataType"="integer", "required"=true, "description"="idEstudiante entidad Estudiante"},
     *      {"name"="idEstudianteMovilidadExterna", "dataType"="integer", "required"=true, "description"="idEstudiante entidad EstudiantesMovilidadExterna"},
     *      {"name"="idMateriaImpartida", "dataType"="integer", "required"=true, "description"="idMateriaImpartida"},
     *      {"name"="idMateriaInterprograma", "dataType"="integer", "required"=true, "description"="idMateriaInterprograma EstudianteMateriaImpartida"},
     *      {"name"="interprograma", "dataType"="boolean", "required"=false, "description"="interprograma EstudianteMateriaImpartida"},
     *      {"name"="idBoleta", "dataType"="integer", "required"=true, "description"="idBoleta EstudianteMateriaImpartida"},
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
     * @param int     $id      the EstudianteMateriaImpartida id
     *
     * @return Response
     *
     * @throws NotFoundHttpException when  not exist
     */
    public function putEstudianteMateriaImpartidaAction(Request $request, $id)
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
     * Actualiza un registro de EstudianteMateriaImpartida existente.
     *
     * @ApiDoc(
     *   section = "EstudianteMateriaImpartida",
     *   description = "Actualiza un registro de EstudianteMateriaImpartida existente.",
     *   parameters={
     *      {"name"="calificacionOrdinaria", "dataType"="float", "required"=false, "description"="calificacionOrdinaria EstudianteMateriaImpartida"},
     *      {"name"="calificacionIncompleta", "dataType"="float", "required"=false, "description"="calificacionIncompleta EstudianteMateriaImpartida"},
     *      {"name"="huboCalifIncompleta", "dataType"="boolean", "required"=false, "description"="huboCalifIncompleta EstudianteMateriaImpartida"},
     *      {"name"="calificacionRevision", "dataType"="float", "required"=false, "description"="calificacionRevision EstudianteMateriaImpartida"},
     *      {"name"="asistencia", "dataType"="boolean", "required"=false, "description"="asistencia EstudianteMateriaImpartida"},
     *      {"name"="comentarioAsistencia", "dataType"="integer", "required"=false, "description"="comentarioAsistencia EstudianteMateriaImpartida"},
     *      {"name"="fechaCaptura", "dataType"="Date", "required"=false, "description"="fechaCaptura EstudianteMateriaImpartida"},
     *      {"name"="fechaCulminacion", "dataType"="Date", "required"=false, "description"="fechaCulminacion EstudianteMateriaImpartida"},
     *      {"name"="idTipoMovilidad", "dataType"="integer", "required"=true, "description"="idTipoMovilidad entidad Estudiante"},
     *      {"name"="idEstudiante", "dataType"="integer", "required"=true, "description"="idEstudiante entidad Estudiante"},
     *      {"name"="idEstudianteMovilidadExterna", "dataType"="integer", "required"=true, "description"="idEstudiante entidad EstudiantesMovilidadExterna"},
     *      {"name"="idMateriaImpartida", "dataType"="integer", "required"=true, "description"="idMateriaImpartida"},
     *      {"name"="idMateriaInterprograma", "dataType"="integer", "required"=true, "description"="idMateriaInterprograma EstudianteMateriaImpartida"},
     *      {"name"="interprograma", "dataType"="boolean", "required"=false, "description"="interprograma EstudianteMateriaImpartida"},
     *      {"name"="idBoleta", "dataType"="integer", "required"=true, "description"="idBoleta EstudianteMateriaImpartida"},
     *   },
     *   statusCodes = {
     *     204 = "Codigo generado cuando la consulta actualiza un Registro",
     *     400 = "Codigo generado cuando la consulta responde con errores."
     *   }
     * )
     *
     *
     * @param Request $request the request object
     * @param int     $id      the EstudianteMateriaImpartida id
     *
     * @return Response
     *
     * @throws NotFoundHttpException when EstudianteMateriaImpartida not exist
     */
    public function patchEstudianteMateriaImpartidaAction(Request $request, $id)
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
     * Elimina un registro de EstudianteMateriaImpartida existente.
     *
     * @ApiDoc(
     *   section = "EstudianteMateriaImpartida",
     *   description = "Elimina un registro de EstudianteMateriaImpartida existente.",
     *   statusCodes = {
     *     204 = "Codigo generado cuando la consulta actualiza un Registro",
     *     400 = "Codigo generado cuando la consulta responde con errores."
     *   }
     * )
     *
     *
     * @param int     $id      the EstudianteMateriaImpartida id
     *
     * @return Response
     *
     * @throws NotFoundHttpException when EstudianteMateriaImpartida not exist
     */
    public function deleteEstudianteMateriaImpartidaAction($id)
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
     * Busca un registro de EstudianteMateriaImpartida o lanza una excepción 404.
     *
     * @param mixed $id
     *
     * @return EstudianteMateriaImpartida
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

    public function exportPDF($listaElementos, $request){
        $html = $this->renderView(
            'formatos/lista-asistencia.html.twig',
            array(
                'asistencias' => $listaElementos,
                'idiomas' => false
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
        $activeSheet->setCellValue('A1', 'No.');
        $activeSheet->setCellValue('B1', 'Nombre del Alumno');


        $i = 2;
        foreach ($listaElementos as $elemento) {
            $activeSheet->setCellValue('A'.$i, $i-1);
            if($elemento->getIdEstudiante()){
                $activeSheet->setCellValue('B'.$i, ($elemento->getIdEstudiante()) ?
                    $elemento->getIdEstudiante()->getIdDatosPersonales()->getNombreCompleto() : ''
                );
            }else{
                $activeSheet->setCellValue('B'.$i, ($elemento->getIdEstudianteMovilidadExterna()) ?
                    $elemento->getIdEstudianteMovilidadExterna()->getIdDatosPersonales()->getNombreCompleto() : ''
                );
                $activeSheet->getStyle('B'.$i)->getFont()->setBold(true);
            }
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

    /**
     * Lista de calificaciones
     *
     * @ApiDoc(
     *   section = "EstudianteMateriaImpartida",
     *   description = "Lista de calificaciones de unamateria impartida con el idMateriaImpartida",
     *   parameters={
     *      {"name"="idProfesor", "dataType"="integer", "required"=false, "description"="idProfesor en caso de que la materia sea tutorial"}
     *   },
     *   statusCodes = {
     *     201 = "Codigo generado cuando la consulta crea un pdf",
     *     500 = "Codigo generado cuando la consulta responde con errores.",
     *     404 = "Codigo generado cuando la consulta responde con error de formato de fecha"
     *   }
     * )
     *
     *
     * @param int    $idMateriaImpartida      the todo idMateriaImpartida
     * @param Request $request
     *
     * @throws NotFoundHttpException when todo not exist
     */
    public function getListaEstudianteMateriaImpartidaCalificacionAction($idMateriaImpartida, Request $request)
    {

        $jsonContent;
        $idProfesor = $request->get('idProfesor');

        if(count(self::obtenerOptativasMultiples($idMateriaImpartida)) >= 2) {
            $jsonContent = self::obtenerAlumnosMaterisOptativasJson($idMateriaImpartida);

        } else { /// lista de asitencia normal
            $jsonContent = self::obtenerEstudiantesMateriaRegularJson($idMateriaImpartida, $idProfesor);

        }        
    
        return json_decode($jsonContent, true);  
    }

    public function obtenerEstudiantesMateriaRegularJson($idMateriaImpartida, $idProfesor) {

        $em = $this->getDoctrine()->getEntityManager();
        $query = $em->createQuery("SELECT mi FROM AppBundle\Entity\MateriaImpartida as mi
                        where mi.id= ".$idMateriaImpartida);
        $materiaImpartida['lista'] = $query->getResult();
        $resultados = array();

        $queryEMI;
        $queryEstudiantesMovilidad;

        $estudianteMateriaImpartida = array();
        $estudiantesMovilidadExternaMateriaImpartida = array();

        foreach ($materiaImpartida['lista'] as $mi) {

            if ($mi->getIdMateria()->getIdTipo()->getId() == 3) {
 
                $queryEMI = $em->createQuery("SELECT esmi
                        FROM AppBundle\Entity\EstudianteMateriaImpartida as esmi, 
                        AppBundle\Entity\Estudiantes as es,
                        AppBundle\Entity\DatosPersonales as dp,
                        AppBundle\Entity\MateriaImpartida as mi,
                        AppBundle\Entity\PeriodoEscolar as periodo,
                        AppBundle\Entity\PromocionPeriodoEscolar as promoperiodo,
                        AppBundle\Entity\Tutores as t, 
                        AppBundle\Entity\Profesores as prof
                        where esmi.idEstudiante = es.id and
                        esmi.idMateriaImpartida = mi.id and
                        es.idTutor = t.id and
                        es.idDatosPersonales = dp.id and
                        mi.idPeriodoEscolar = periodo.id and
                        promoperiodo.idPeriodoEscolar = periodo.id and
                        promoperiodo.idPromocion = es.idPromocion and
                        promoperiodo.numSemestre <= es.numPeriodoActual and
                        prof.id = t.idProfesor and
                        mi.id = ".$idMateriaImpartida." AND prof.id = ".$idProfesor.
                        " order by dp.primerApellido asc, dp.segundoApellido asc, dp.nombre asc");

                $resultados['lista'] = $queryEMI->getResult();        
            } 
            else {

                $queryEMI = $em->createQuery("SELECT esmi
                        FROM AppBundle\Entity\EstudianteMateriaImpartida as esmi, 
                        AppBundle\Entity\Estudiantes as es,
                        AppBundle\Entity\DatosPersonales as dp,
                        AppBundle\Entity\MateriaImpartida as mi,
                        AppBundle\Entity\PeriodoEscolar as periodo,
                        AppBundle\Entity\PromocionPeriodoEscolar as promoperiodo
                        where esmi.idEstudiante = es.id and
                        (esmi.idMateriaImpartida = mi.id or 
                            esmi.idMateriaInterprograma = mi.id) and
                        es.idDatosPersonales = dp.id and
                        mi.idPeriodoEscolar = periodo.id and
                        promoperiodo.idPeriodoEscolar = periodo.id and
                        promoperiodo.idPromocion = es.idPromocion and
                        promoperiodo.numSemestre <= es.numPeriodoActual and
                        mi.id = ".$idMateriaImpartida.
                        " order by dp.primerApellido asc, dp.segundoApellido asc, dp.nombre asc");


                $queryEstudiantesMovilidad = $em->createQuery("SELECT esmi
                        FROM AppBundle\Entity\EstudianteMateriaImpartida as esmi, 
                        AppBundle\Entity\EstudiantesMovilidadExterna as esm,
                        AppBundle\Entity\DatosPersonales as dp,
                        AppBundle\Entity\MateriaImpartida as mi
                        where esmi.idEstudianteMovilidadExterna = esm.id and
                        esmi.idMateriaImpartida = mi.id and
                        esm.idDatosPersonales = dp.id and
                        mi.id = ".$idMateriaImpartida.
                        " order by dp.primerApellido asc, dp.segundoApellido asc, dp.nombre asc");

                $estudianteMateriaImpartida = $queryEMI->getResult();
                $estudiantesMovilidadExternaMateriaImpartida = $queryEstudiantesMovilidad->getResult();

                $resultados['lista'] = array_merge($estudianteMateriaImpartida, 
                    $estudiantesMovilidadExternaMateriaImpartida);                    

            }
        }

        $serializer = SerializerBuilder::create()->build();
        $jsonContent = $serializer->serialize($resultados, 'json',
            SerializationContext::create()->enableMaxDepthChecks());

        return $jsonContent;    

    }

    public function obtenerAlumnosMaterisOptativasJson($idMateriaImpartida) {

        $arregloMateriasImpartidas = self::obtenerOptativasMultiples($idMateriaImpartida);
        $arregloFinal = array();

        $em = $this->getDoctrine()->getEntityManager();


        $listaEstudiante = array();
        $arregloFinal = array();

        foreach ($arregloMateriasImpartidas as $materiaImpartida) {
            
            $query = $em->createQuery("SELECT esmi
                        FROM AppBundle\Entity\EstudianteMateriaImpartida as esmi, 
                        AppBundle\Entity\Estudiantes as es,
                        AppBundle\Entity\DatosPersonales as dp,
                        AppBundle\Entity\MateriaImpartida as mi,
                        AppBundle\Entity\PeriodoEscolar as periodo,
                        AppBundle\Entity\PromocionPeriodoEscolar as promoperiodo
                        where esmi.idEstudiante = es.id and
                        es.idDatosPersonales = dp.id and
                        esmi.idMateriaImpartida = mi.id and
                        mi.idPeriodoEscolar = periodo.id and
                        promoperiodo.idPeriodoEscolar = periodo.id and
                        promoperiodo.idPromocion = es.idPromocion and
                        promoperiodo.numSemestre <= es.numPeriodoActual and
                        mi.id = ".$materiaImpartida -> getId().
                        "order by TRIM(dp.primerApellido) asc, TRIM(dp.segundoApellido) asc, TRIM(dp.nombre) asc");


            $estudiantes['lista'] = $query->getResult();

            foreach ($estudiantes['lista'] as $estudiante) {

                if ($estudiante->getIdEstudianteMovilidadExterna() && $estudiante->getIdEstudianteMovilidadExterna()->getIdDatosPersonales()) {
                    array_push($listaEstudiante, $estudiante);
                }
                    
                if ($estudiante->getIdEstudiante() && $estudiante->getIdEstudiante()->getIdDatosPersonales()) {
                    array_push($listaEstudiante, $estudiante);
                }
            }

        }
        
        $arregloFinal['lista'] = $listaEstudiante;
        $serializer = SerializerBuilder::create()->build();
        $jsonContent = $serializer->serialize($arregloFinal, 'json',
            SerializationContext::create()->enableMaxDepthChecks());

        return $jsonContent;    

    }

    public function obtenerOptativasMultiples($idMateriaImpartida) {
        $em = $this->getDoctrine()->getEntityManager();
        $tipoMateria = 0;

        $query = $em->createQuery("SELECT mi from
                        AppBundle\Entity\MateriaImpartida as mi
                        where  mi.id = ".$idMateriaImpartida);
        $materiaImpartida = $query->getResult();

        // var_dump($materiaImpartida[0]->getIdMateria()->getIdTipo()->getId());
        $tipoMateria = $materiaImpartida[0]->getIdMateria()->getIdTipo()->getId();
        
        if ($tipoMateria == 1 || $tipoMateria == 2) {
            return self::buscarCursosOptativos($materiaImpartida);
        } else {
            return array();
        }
    }

    public function buscarCursosOptativos($materiaImpartida) {
        $em = $this->getDoctrine()->getEntityManager();
        $materiasCursosRepetidos = array();
        $tipoMateria = 0;
        $idMateriaImpartida = $materiaImpartida[0]->getId();
        $nombreDelCurso = $materiaImpartida[0]->getIdCursoOptativo()->getDescripcion();
        $idPromocion = $materiaImpartida[0]->getIdPromocion()->getId();
        $idPeriodoEscolar = $materiaImpartida[0]->getIdPeriodoEscolar()->getId();
        $idProfesor = 0;
        $query = $em->createQuery("SELECT (pm.idProfesor) idProfesor 
                        from
                        AppBundle\Entity\ProfesorMateria as pm
                        where  pm.idMateriaImpartida = ".$idMateriaImpartida.
                        " and pm.titular = true");
        $idProfesorTitular = $query->getResult();
        $idProfesor = $idProfesorTitular[0]['idProfesor'];

        // echo self::eliminarAcentos($nombreDelCurso);


        $query = $em->createQuery("SELECT mi 
                        from
                        AppBundle\Entity\MateriaImpartida as mi,
                        AppBundle\Entity\Materias as mat,
                        AppBundle\Entity\ProfesorMateria as prm 
                        where 
                        mi.idCursoOptativo = mat.id and
                        prm.idMateriaImpartida = mi.id and
                        mi.idPromocion = ".$idPromocion.
                        " and mi.idPeriodoEscolar = ".$idPeriodoEscolar.
                        " and mat.descripcion like '%$nombreDelCurso%'".
                        " and prm.idProfesor = ".$idProfesor.
                        " and prm.titular = true");

        $cursosOptativosRepetidos = $query->getResult();
        $numeroDeRegistros = 0;

        $numeroDeRegistros = count($cursosOptativosRepetidos);

        return $cursosOptativosRepetidos;
    }
}

