<?php
namespace AppBundle\Controller;

use AppBundle\Entity\ComiteTutorial;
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
use AppBundle\Util\Ticket;

class ComiteTutorialController extends FOSRestController
{
    const NOMBRE_ENTIDAD = 'ComiteTutorial';
    const ENTIDAD_PUESTOS = 'Puestos';
    const ENTIDAD_USUARIOS_ROLES = 'UsuariosRoles';
    const ENTIDAD_PROFESORES = 'Profesores';
    const ENTIDAD_MIEMBROS_JURADO = 'MiembrosJurado';
    const ENTIDAD_DATOS_INFORMACION_COLSAN = 'DatosInformacionColsan';
    const ENTIDAD_ESTUDIANTE_TUTOR = 'EstudianteTutor';
    /**
     * Lista de registros de ComiteTutorial.
     *
     * @ApiDoc(
     *   section = "ComiteTutorial",
     *   description = "Lista de registros de ComiteTutorial.",
     *   statusCodes = {
     *     200 = "Codigo generado cuando la consulta fue correcta",
     *   }
     * )
     *
     * @Annotations\QueryParam(name="pagina", requirements="d+", nullable=true, description="Pagina desde la cual comienza la lista de ComiteTutorial")
     * @Annotations\QueryParam(name="limit", requirements="d+", nullable=true, description="Cuantos registros debe regresar por pagina")
     * @Annotations\QueryParam(name="criterios", nullable=true, description="Criterios de busqueda(campo~valor:IGUAL,campo2~valor:LIKE)")
     * @Annotations\QueryParam(name="ordenamiento", nullable=true, description="Criterios de ordenamiento(campo:ASC,campo2:DESC)")
     *
     * @param Request $request      the request object
     *
     * @return array
     */
    public function getComitesTutorialesAction(Request $request)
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
     * Obtiene un registro de un registro ComiteTutorial con un identificador($id)
     *
     * @ApiDoc(
     *   section = "ComiteTutorial",
     *   description = "Obtiene un registro de un registro ComiteTutorial con un identificador($id)",
     *   output = "AppBundle\Entity\ComiteTutorial",
     *   statusCodes = {
     *     200 = "Codigo generado cuando la consulta fue correcta",
     *     404 = "Codigo generado cuando la consulta no encontrada registros"
     *   }
     * )
     *
     *
     * @param int $id Identificador del ComiteTutorial
     *
     * @return Response
     *
     * @throws NotFoundHttpException cuando no existe el registro
     */
    public function getComiteTutorialAction($id)
    {
        $comiteTutorial = $this->getOr404($id);
        $serializer = SerializerBuilder::create()->build();
        $jsonContent = $serializer->serialize($comiteTutorial, 'json',
            SerializationContext::create()->enableMaxDepthChecks());
        return json_decode($jsonContent, true);
    }

    /**
     * Crea un nuevo registro ComiteTutorial.
     *
     * @ApiDoc(
     *   section = "ComiteTutorial",
     *   description = "Crea un nuevo registro ComiteTutorial.",
     *   parameters={
     *      {"name"="tituloTesis", "dataType"="string", "required"=true, "description"="Titulo de tesis"},
     *      {"name"="idProfersorLectorDos", "dataType"="integer", "required"=true, "description"="Profesor lector dos"},
     *      {"name"="idProfesorLectorUno", "dataType"="integer", "required"=true, "description"="Profesor lector uno"},
     *      {"name"="idEstudiante", "dataType"="integer", "required"=true, "description"="Estudiante"},
     *      {"name"="idExamenGrado", "dataType"="integer", "required"=true, "description"="Grado"},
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
    public function postComiteTutorialAction(Request $request)
    {
        try {
            $newComiteTutorial = $this->container->get('app.entity.handler')->post(
                $request->request->all(),
                self::NOMBRE_ENTIDAD
            );
            $routeOptions = array(
                    'id' => $newComiteTutorial->getId(),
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
     * Actualiza una registro de ComiteTutorial existente o Crea un nuevo registro de ComiteTutorial.
     *
     * @ApiDoc(
     *   section = "ComiteTutorial",
     *   description = "Actualiza una registro de ComiteTutorial existente o Crea un nuevo registro de ComiteTutorial.",
     *   parameters={
     *      {"name"="tituloTesis", "dataType"="string", "required"=true, "description"="Titulo de tesis"},
     *      {"name"="idProfersorLectorDos", "dataType"="integer", "required"=true, "description"="Profesor lector dos"},
     *      {"name"="idProfesorLectorUno", "dataType"="integer", "required"=true, "description"="Profesor lector uno"},
     *      {"name"="idEstudiante", "dataType"="integer", "required"=true, "description"="Estudiante"},
     *      {"name"="idExamenGrado", "dataType"="integer", "required"=true, "description"="Grado"},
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
     * @param int     $id      the ComiteTutorial id
     *
     * @return Response
     *
     * @throws NotFoundHttpException when  not exist
     */
    public function putComiteTutorialAction(Request $request, $id)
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
     * Actualiza un registro de ComiteTutorial existente.
     *
     * @ApiDoc(
     *   section = "ComiteTutorial",
     *   description = "Actualiza un registro de ComiteTutorial existente.",
     *   parameters={
     *      {"name"="tituloTesis", "dataType"="string", "required"=true, "description"="Titulo de tesis"},
     *      {"name"="idProfersorLectorDos", "dataType"="integer", "required"=true, "description"="Profesor lector dos"},
     *      {"name"="idProfesorLectorUno", "dataType"="integer", "required"=true, "description"="Profesor lector uno"},
     *      {"name"="idEstudiante", "dataType"="integer", "required"=true, "description"="Estudiante"},
     *      {"name"="idExamenGrado", "dataType"="integer", "required"=true, "description"="Grado"},
     *   },
     *   statusCodes = {
     *     204 = "Codigo generado cuando la consulta actualiza un Registro",
     *     400 = "Codigo generado cuando la consulta responde con errores."
     *   }
     * )
     *
     *
     * @param Request $request the request object
     * @param int     $id      the ComiteTutorial id
     *
     * @return Response
     *
     * @throws NotFoundHttpException when ComiteTutorial not exist
     */
    public function patchComiteTutorialAction(Request $request, $id)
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
     * Elimina un registro de ComiteTutorial existente.
     *
     * @ApiDoc(
     *   section = "ComiteTutorial",
     *   description = "Elimina un registro de ComiteTutorial existente.",
     *   statusCodes = {
     *     204 = "Codigo generado cuando la consulta actualiza un Registro",
     *     400 = "Codigo generado cuando la consulta responde con errores."
     *   }
     * )
     *
     *
     * @param int     $id      the ComiteTutorial id
     *
     * @return Response
     *
     * @throws NotFoundHttpException when ComiteTutorial not exist
     */
    public function deleteComiteTutorialAction($id)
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
     *
     * Obtiene formato de Comite Tutorial con un identificador($id)
     *
     * @ApiDoc(
     *   section = "ComiteTutorial",
     *   description = "Obtiene formato de un registro ComiteTutorial con un identificador($id)",
     *   parameters={
     *      {"name"="formato", "dataType"="string", "required"=true, "description"="formato solicitado"},
     *      {"name"="comentarios", "dataType"="string", "required"=true, "description"="comentarios"},
     *   },
     *   statusCodes = {
     *     200 = "Codigo generado cuando la consulta fue correcta",
     *     404 = "Codigo generado cuando la consulta no encontrada registros"
     *   }
     * )
     *
     *
     * @param int $id Identificador del ComiteTutorial
     *
     * @return Response
     *
     * @throws NotFoundHttpException cuando no existe el registro
     */
    public function getFormatoTitulacionPdfAction($id,Request $request)
    {
        $resultadoPDF = '';
        $comiteTutorial = $this->getOr404($id);
        if($comiteTutorial){
            $urlBaseExport = $this->getUrlBaseUrlEntidad($request->getUri());
            $currentUrl = str_replace(strtolower(self::NOMBRE_ENTIDAD), 'exportarentidad', $urlBaseExport);
            $idComiteTutorial = '&id=' . $id;
            $entidad = '&entidad=' . self::NOMBRE_ENTIDAD;
            $token = '&ticket='.Ticket::generarExportar($request->getClientIp(),self::NOMBRE_ENTIDAD);
            $resultadoPDF = $currentUrl . 'exportarentidad=PDF' . $idComiteTutorial. $entidad . $token;

        }

        return $resultadoPDF;
    }

    /**
     * Busca un registro de ComiteTutorial o lanza una excepci�n 404.
     *
     * @param mixed $id
     *
     * @return ComiteTutorial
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

    public function exportEntityPDF($comiteTutorial, $request){
        $html = 'Formato especificado es incorrecto';
        $size = 'Letter';
        $texto ="texto";
        $exportarArray = explode('api/v1', $_SERVER['HTTP_HOST'].$_SERVER['REQUEST_URI']);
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
            ->all(self::ENTIDAD_PUESTOS, $urlBaseExport, 0, 0, $criterios, 0, $request->getClientIp(),array(),$texto);
        $director = null;
        if (sizeof($listaPuestos['lista']) > 0)
            $director = array_pop($listaPuestos['lista'])->getIdUsuario();
        $pathFirmaDirector = null;
        if ($director){
            if ($director->getIdFirma()) {
                $pathFirmaDirector = $this->container->get('app.entityfile.handler')->getPath(
                    $director->getIdFirma());
                if (!file_exists($pathFirmaDirector)) {
                    $pathFirmaDirector = null;
                }
            }
        }
        //Coordinador
        $usrCoordinador = null;
        $coordinador = null;
        if ($comiteTutorial->getIdEstudiante()->getIdPromocion() &&
            $comiteTutorial->getIdEstudiante()->getIdPromocion()->getIdProgramaDocente()) {
            $urlBaseExport = $exportarArray[0] . 'api/v1/usuariosroles';
            $parametros = 'idRol.id~2:IGUAL,idUsuario.idProgramaDocente.id~'.
                $comiteTutorial->getIdEstudiante()->getIdPromocion()->getIdProgramaDocente()->getId().
                ':IGUAL;AND';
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
            $listaUsrsRoles = $this->container->get('app.entity.handler')
                ->all(self::ENTIDAD_USUARIOS_ROLES, $urlBaseExport, 0, 0, $criterios, 0, $request->getClientIp(),array(),$texto);
            if (sizeof($listaUsrsRoles['lista']) > 0) {
                $coordinador = array_pop($listaUsrsRoles['lista'])->getIdUsuario();
            }
        }
        //obtener miembros del jurado
        $miembrosJurado = null;
        $urlBaseExport = $exportarArray[0] . 'api/v1/listamiembrosjurado';
        $parametros = 'idComiteTutorial.id~'.$comiteTutorial->getId().':IGUAL';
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
        $listaJurado = $this->container->get('app.entity.handler')
            ->all(self::ENTIDAD_MIEMBROS_JURADO, $urlBaseExport, 0, 0, $criterios, 0, $request->getClientIp(),array(),$texto);
        $presidente = null;
        $secretario = null;
        $vocal = null;
        foreach ($listaJurado['lista'] as $mj) {
            if ($mj->getIdTipoJurado()) {
                if ($mj->getIdTipoJurado()->getId() == 4) {
                    $presidente = $mj->getIdProfesor();
                }
                if ($mj->getIdTipoJurado()->getId() == 2) {
                    $secretario = $mj->getIdProfesor();
                }
                if ($mj->getIdTipoJurado()->getId() == 1) {
                    $vocal = $mj->getIdProfesor();
                }
            }
        }

        //InfoColsan
        $infoColsan = $this->container->get('app.entity.handler')->get(
            3, self::ENTIDAD_DATOS_INFORMACION_COLSAN);

        //------------------------------------------formato oficio confirmacion
        if ($request->get('formato') == 'OficioConfirmacion') {
            $html = $this->renderView(
                'formatos/oficio_confirmacion_tesis.html.twig',
                array(
                    'comiteTutorial' => $comiteTutorial,
                    'director' => $director,
                    'firmaDirector' => $pathFirmaDirector,
                    'coordinador' => $coordinador,
                    'infoColsan' => $infoColsan
                )
            );
        }

        //-------------------------------------------formato criterios evaluacion y reconocimiento
        if ($request->get('formato') == 'CriteriosEvaluacion') {
            //obtener promedio, parte del metodo utilizado en estudiantes controller porque solo se ocupa el promedio
            $promedio = null;
            $em = $this->getDoctrine()->getEntityManager();

            //Se buscan todas las materias inscritas del estudiante
            $query = $em->createQuery("SELECT emi.calificacionOrdinaria ordinaria, emi.calificacionRevision revision, m.creditos creditos 
                    FROM AppBundle\Entity\EstudianteMateriaImpartida emi 
                    JOIN emi.idMateriaImpartida mi 
                    JOIN mi.idMateria m 
                    WHERE emi.idEstudiante=".$comiteTutorial->getIdEstudiante()->getId());

            $listaEstudianteMateriaImpartida = $query->getResult();

            $sumaCalificaciones = 0;
            $contador = 0;
            foreach ($listaEstudianteMateriaImpartida as $emi) {
                if ($emi['revision'] or $emi['revision'] === 0) {
                    $sumaCalificaciones +=  $emi['revision'];
                    $contador += 1;
                }
                else{
                    //Suma solo si existe un registro de su calificacion ordinaria
                    if ($emi['ordinaria'] or $emi['ordinaria'] === 0) {
                        $sumaCalificaciones +=  $emi['ordinaria'];
                        $contador += 1;
                    }
                }

            }
            if($contador != 0){
                $promedio = $sumaCalificaciones/$contador;
                $promedio = intval($promedio);
            }

            $html = $this->renderView(
                'formatos/criterios_evaluacion_reconocimiento.html.twig',
                array(
                    'comiteTutorial' => $comiteTutorial,
                    'promedio' => $promedio
                )
            );
        }
        //-----------------------------------------formato acta examen
        if ($request->get('formato') == 'ActaExamen') {

            $html = $this->renderView(
                'formatos/acta_examen.html.twig',
                array(
                    'comiteTutorial' => $comiteTutorial,
                    'presidente' => $presidente,
                    'secretario' => $secretario,
                    'vocal' => $vocal,
                    'director' => $director,
                    'firmaDirector' => $pathFirmaDirector,
                    'infoColsan' => $infoColsan
                )
            );
        }

        //------------------------------------------formato protesta graduados
        if ($request->get('formato') == 'ProtestaGraduados') {

            $html = $this->renderView(
                'formatos/protesta_graduados.html.twig',
                array(
                    'comiteTutorial' => $comiteTutorial
                )
            );
        }

        //------------------------------------------formatos constancia para cada miembro del jurado
        if ($request->get('formato') == 'Constancia') {
            $participante = null;
            $papel = null;
            switch ($request->get('comentarios')) {
                case 'Presidente':
                    $participante = $presidente;
                    if ($participante->getIdSexo()) {
                        $papel = ($participante->getIdSexo()->getId() == 2) ?
                            'Directora de tesis y Presidente' : 'Director de tesis y Presidente';
                    }else {
                        $papel = 'Director de tesis y Presidente';
                    }
                    break;
                case 'Secretario':
                    $participante = $secretario;
                    $papel = 'Sinodal Secretario';
                    break;
                case 'Vocal':
                    $participante = $vocal;
                    $papel = 'Sinodal Vocal';
                    break;
                case 'CoDirector':
                    //Codirector
                    $urlBaseExport = $exportarArray[0].'api/v1/estudiantetutor';
                    $parametros='idEstudiante.id~'.$comiteTutorial->getIdEstudiante()->getId().':IGUAL,idTutor.idTipo.id~3:IGUAL;AND';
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
                    $parametrosOrdenamiento = 'id:DESC';
                    $ordenamiento = null;
                    if($parametrosOrdenamiento){
                        foreach (explode(',', $parametrosOrdenamiento) as $parametro) {
                            $parametroArray = explode(':', $parametro);
                            $ordenamiento[$parametroArray[0]] = (count($parametroArray) > 1)? $parametroArray[1] : 'ASC';
                        }
                    }
                    $listaCodirectores = $this->container->get('app.entity.handler')
                        ->all(self::ENTIDAD_ESTUDIANTE_TUTOR,$urlBaseExport, 0, 0, $criterios, $ordenamiento, $request->getClientIp(),array(),$texto);
                    if (sizeof($listaCodirectores['lista']) > 0)
                        $participante = array_pop($listaCodirectores['lista'])->getIdTutor()->getIdProfesor();
                    if ($participante && $participante->getIdSexo()) {
                        $papel = ($participante->getIdSexo()->getId() == 2) ?
                            'Co-Directora' : 'Co-Director';
                    }else {
                        $papel = 'Co-Director';
                    }
                    break;
            }

            $html = $this->renderView(
                'formatos/constancia_sinodal.html.twig',
                array(
                    'comiteTutorial' => $comiteTutorial,
                    'participante' => $participante,
                    'papel' => $papel,
                    'director' => $director,
                    'firmaDirector' => $pathFirmaDirector
                )
            );
        }
        //-----------------------------------------------formato invitacion examen
        if ($request->get('formato') == 'Invitacion') {

            $size = array(216, 245);

            $html = $this->renderView(
                'formatos/invitacion_examen.html.twig',
                array(
                    'comiteTutorial' => $comiteTutorial,
                    'presidente' => $presidente,
                    'secretario' => $secretario,
                    'vocal' => $vocal,
                    'infoColsan' => $infoColsan
                )
            );
        }

        $pdf_filename = tempnam(sys_get_temp_dir(), "pdf");
        $pdf = new TCPDF('L', 'mm', $size, true, 'UTF-8', false);
        $pdf->SetFillColor(255, 255, 200);

        $pdf->setCreator('COLSAN');
        $pdf->setPrintHeader(false);
        $pdf->setPrintFooter(false);
        $pdf->SetMargins(PDF_MARGIN_LEFT, PDF_MARGIN_TOP, PDF_MARGIN_RIGHT);
        $pdf->SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);
        $pdf->AddPage('P',$size);
        if ($request->get('formato') == 'Constancia') {
            $bMargin = $pdf->getBreakMargin();
            $auto_page_break = $pdf->getAutoPageBreak();
            $pdf->SetAutoPageBreak(false, 0);
            $pdf->Image('img/formatos/background_constancia.png', 0, 0, $pdf->getPageWidth(), $pdf->getPageHeight(),
                '', '', '', false, 300, '', false, false, 0);
            $pdf->SetAutoPageBreak($auto_page_break, $bMargin);
        }
        if ($request->get('formato') == 'Invitacion') {
            $bMargin = $pdf->getBreakMargin();
            $auto_page_break = $pdf->getAutoPageBreak();
            $pdf->SetAutoPageBreak(false, 0);
            $pdf->Image('img/formatos/background_invitacion_examen.png', 0, 0, $pdf->getPageWidth(), $pdf->getPageHeight(),
                '', '', '', false, 300, '', false, false, 0);
            $pdf->SetAutoPageBreak($auto_page_break, $bMargin);
        }
        
        $pdf->writeHTMLCell($w = 180, $h = 0, $x = '', $y = 10, $html, $border = 0, $ln = 0, $fill = 0, $reseth = true, $align = '', $autopadding = true);
        $pdf->Output(str_replace('.tmp','.pdf',$pdf_filename),'FI');

        $response = new BinaryFileResponse(str_replace('.tmp','.pdf',$pdf_filename));
        $response->trustXSendfileTypeHeader();
        $response->headers->set('Content-Type', 'application/pdf');
        $response->headers->set('Content-Disposition','attachment; filename='.'Lista-'.self::NOMBRE_ENTIDAD.'.pdf');
    }
}

