<?php
namespace AppBundle\Controller;

use AppBundle\Entity\ProfesorMateria;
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
use AppBundle\Util\Ticket;
use JMS\Serializer\SerializationContext;
use JMS\Serializer\SerializerBuilder;

class ProfesorMateriaController extends FOSRestController
{
    const NOMBRE_ENTIDAD = 'ProfesorMateria';
    const ENTIDAD_DATOS_INFORMACION_COLSAN = 'DatosInformacionColsan';
    const ENTIDAD_PUESTOS = 'Puestos';
    const DIR_ARCHIVOS_TEMP = '\..\tmp';
    const ARCHIVOS_DIR = '\..\web\uploads';

    /**
     * Lista de registros de ProfesorMateria.
     *
     * @ApiDoc(
     *   section = "ProfesorMateria",
     *   description = "Lista de registros de ProfesorMateria.",
     *   statusCodes = {
     *     200 = "Codigo generado cuando la consulta fue correcta",
     *   }
     * )
     *
     * @Annotations\QueryParam(name="pagina", requirements="d+", nullable=true, description="Pagina desde la cual comienza la lista de ProfesorMateria")
     * @Annotations\QueryParam(name="limit", requirements="d+", nullable=true, description="Cuantos registros debe regresar por pagina")
     * @Annotations\QueryParam(name="criterios", nullable=true, description="Criterios de busqueda(campo~valor:IGUAL,campo2~valor:LIKE)")
     * @Annotations\QueryParam(name="ordenamiento", nullable=true, description="Criterios de ordenamiento(campo:ASC,campo2:DESC)")
     *
     * @param Request $request      the request object
     *
     * @return array
     */
    public function getListaProfesoresMateriasAction(Request $request)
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
     * Obtiene un registro de un registro ProfesorMateria con un identificador($id)
     *
     * @ApiDoc(
     *   section = "ProfesorMateria",
     *   description = "Obtiene un registro de un registro ProfesorMateria con un identificador($id)",
     *   output = "AppBundle\Entity\ProfesorMateria",
     *   statusCodes = {
     *     200 = "Codigo generado cuando la consulta fue correcta",
     *     404 = "Codigo generado cuando la consulta no encontrada registros"
     *   }
     * )
     *
     *
     * @param int $id Identificador del ProfesorMateria
     *
     * @return Response
     *
     * @throws NotFoundHttpException cuando no existe el registro
     */
    public function getProfesorMateriaAction($id)
    {
        $profesorMateria = $this->getOr404($id);
        $serializer = SerializerBuilder::create()->build();
        $jsonContent = $serializer->serialize($profesorMateria, 'json',
            SerializationContext::create()->enableMaxDepthChecks());
        return json_decode($jsonContent, true);
    }

    /**
     * Crea un nuevo registro ProfesorMateria.
     *
     * @ApiDoc(
     *   section = "ProfesorMateria",
     *   description = "Crea un nuevo registro ProfesorMateria.",
     *   parameters={
     *      {"name"="horasAsignadas", "dataType"="string", "required"=true, "description"="Horas asignadas de la Materia"},
     *      {"name"="idProfesor", "dataType"="integer", "required"=true, "description"="profesor de la MateriaImpartida"},
     *      {"name"="titular", "dataType"="boolean", "required"=false, "description"="Es el profesor el titular de la materia"},
     *      {"name"="idMateriaImpartida", "dataType"="integer", "required"=true, "description"="MateriaImpartida"},
     *      {"name"="idEstatus", "dataType"="integer", "required"=true, "description"="ID Estatus"},
     *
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
    public function postProfesorMateriaAction(Request $request)
    {
        try {
            $newProfesorMateria = $this->container->get('app.entity.handler')->post(
                $request->request->all(),
                self::NOMBRE_ENTIDAD
            );
            $routeOptions = array(
                    'id' => $newProfesorMateria->getId(),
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
     * Actualiza una registro de ProfesorMateria existente o Crea un nuevo registro de ProfesorMateria.
     *
     * @ApiDoc(
     *   section = "ProfesorMateria",
     *   description = "Actualiza una registro de ProfesorMateria existente o Crea un nuevo registro de ProfesorMateria.",
     *   parameters={
     *      {"name"="horasAsignadas", "dataType"="string", "required"=true, "description"="Horas asignadas de la Materia"},
     *      {"name"="idProfesor", "dataType"="integer", "required"=true, "description"="profesor de la MateriaImpartida"},
     *      {"name"="titular", "dataType"="boolean", "required"=false, "description"="Es el profesor el titular de la materia"},
     *      {"name"="idMateriaImpartida", "dataType"="integer", "required"=true, "description"="MateriaImpartida"},
     *      {"name"="idEstatus", "dataType"="integer", "required"=true, "description"="ID Estatus"},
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
     * @param int     $id      the ProfesorMateria id
     *
     * @return Response
     *
     * @throws NotFoundHttpException when  not exist
     */
    public function putProfesorMateriaAction(Request $request, $id)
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
     * Actualiza un registro de ProfesorMateria existente.
     *
     * @ApiDoc(
     *   section = "ProfesorMateria",
     *   description = "Actualiza un registro de ProfesorMateria existente.",
     *   parameters={
     *      {"name"="horasAsignadas", "dataType"="string", "required"=true, "description"="Horas asignadas de la Materia"},
     *      {"name"="idProfesor", "dataType"="integer", "required"=true, "description"="profesor de la MateriaImpartida"},
     *      {"name"="titular", "dataType"="boolean", "required"=false, "description"="Es el profesor el titular de la materia"},
     *      {"name"="idMateriaImpartida", "dataType"="integer", "required"=true, "description"="MateriaImpartida"},
     *      {"name"="idEstatus", "dataType"="integer", "required"=true, "description"="ID Estatus"},
     *   },
     *   statusCodes = {
     *     204 = "Codigo generado cuando la consulta actualiza un Registro",
     *     400 = "Codigo generado cuando la consulta responde con errores."
     *   }
     * )
     *
     *
     * @param Request $request the request object
     * @param int     $id      the ProfesorMateria id
     *
     * @return Response
     *
     * @throws NotFoundHttpException when ProfesorMateria not exist
     */
    public function patchProfesorMateriaAction(Request $request, $id)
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
     * Elimina un registro de ProfesorMateria existente.
     *
     * @ApiDoc(
     *   section = "ProfesorMateria",
     *   description = "Elimina un registro de ProfesorMateria existente.",
     *   statusCodes = {
     *     204 = "Codigo generado cuando la consulta actualiza un Registro",
     *     400 = "Codigo generado cuando la consulta responde con errores."
     *   }
     * )
     *
     *
     * @param int     $id      the ProfesorMateria id
     *
     * @return Response
     *
     * @throws NotFoundHttpException when ProfesorMateria not exist
     */
    public function deleteProfesorMateriaAction($id)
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
     * Busca un registro de ProfesorMateria o lanza una excepción 404.
     *
     * @param mixed $id
     *
     * @return ProfesorMateria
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

    /**
     *
     * Obtiene PDF de Constancia Profesor,
     *
     * @ApiDoc(
     *   section = "ProfesorMateria",
     *   description = "Obtiene PDF de un registro ProfesorMateria con un identificador($id)",
     *   statusCodes = {
     *     200 = "Codigo generado cuando la consulta fue correcta",
     *     404 = "Codigo generado cuando la consulta no encontrada registros"
     *   }
     * )
     *
     *
     * @param int $id Identificador del ProfesorMateria
     *
     * @return Response
     *
     * @throws NotFoundHttpException cuando no existe el registro
     */
    public function getConstanciaProfesorAction($id,Request $request)
    {
        $resultadoPDF = null;
        $profesorMateria = $this->getOr404($id);
        if($profesorMateria){
            $urlBaseExport = $this->getUrlBaseUrlEntidad($request->getUri());
            $currentUrl = str_replace(strtolower(self::NOMBRE_ENTIDAD), 'exportarentidad', $urlBaseExport);
            $idConvenio = '&id=' . $id;
            $entidad = '&entidad=' . self::NOMBRE_ENTIDAD;
            $token = '&ticket='.Ticket::generarExportar($request->getClientIp(),self::NOMBRE_ENTIDAD);
            $resultadoPDF = $currentUrl . 'exportarentidad=PDF' . $idConvenio. $entidad . $token;
        }

        return $resultadoPDF;
    }

    /**
     *
     * Obtiene PDF de Constancia Profesor de tutoria,
     *
     * @ApiDoc(
     *   section = "ProfesorMateria",
     *   description = "Obtiene PDF de un registro ProfesorMateria con idEstudiante e idTutor",
     *   parameters={
     *      {"name"="idEstudiante", "dataType"="string", "required"=true, "description"="id del Estudiante"},
     *      {"name"="idTutor", "dataType"="integer", "required"=true, "description"="id tutor"},
     *      {"name"="idMateriaImpartida", "dataType"="integer", "required"=true, "description"="id materia impartida"}
     *   },
     *   statusCodes = {
     *     200 = "Codigo generado cuando la consulta fue correcta",
     *     404 = "Codigo generado cuando la consulta no encontrada registros"
     *   }
     * )
     *
     *
     *
     * @return Response
     *
     * @throws NotFoundHttpException cuando no existe el registro
     */
    public function getConstanciaProfesorTutoriaAction(Request $request)
    {
        $idEstudiante = $request->query->get('idEstudiante');
        $idTutor = $request->query->get('idTutor');
        $idMateriaImpartida = $request->query->get('idMateriaImpartida');

            $urlBaseExport = $this->getUrlBaseUrlEntidad($request->getUri());
            $currentUrl = str_replace(strtolower(self::NOMBRE_ENTIDAD), 'exportarentidad', $urlBaseExport);
            $idConvenio = '&id=1';
            $entidad = '&entidad=' . self::NOMBRE_ENTIDAD;
            $token = '&ticket='.Ticket::generarExportar($request->getClientIp(),self::NOMBRE_ENTIDAD);
            $idEstudiante = '&idEstudiante='.$idEstudiante;
            $idTutor = '&idTutor='.$idTutor;
            $idMateriaImpartida = '&=idMateriaImpartida'.$idMateriaImpartida;
            $formato = '&formato=constanciaProfesorTutoria';
            $resultadoPDF = $currentUrl . 'exportarentidad=PDF' . $formato . $idTutor . 
            $idMateriaImpartida . $idEstudiante . $idConvenio. $entidad . $token;

        return $resultadoPDF;
    }

    public static function exportExcel($listaElementos, $phpExcel, $request){
        $phpExcelObject = $phpExcel->createPHPExcelObject();

        $activeSheet = $phpExcelObject->setActiveSheetIndex(0);
        $activeSheet->setCellValue('A1', 'Nombre del profesorMateria');
        $activeSheet->setCellValue('B1', 'Ubicación');
        $activeSheet->setCellValue('C1', 'Última actualización');
        $activeSheet->setCellValue('D1', 'Estatus');

        $i = 2;
        foreach ($listaElementos as $elemento) {
            $activeSheet->setCellValue('A'.$i, $elemento->getDescripcion());
            $activeSheet->setCellValue('B'.$i, $elemento->getUbicacion());
            $activeSheet->setCellValue('C'.$i, $elemento->getUltimaActualizacion()->format('Y-m-d H:i'));
            $activeSheet->setCellValue('D'.$i, ($elemento->getIdEstatus()) ? $elemento->getIdEstatus()->getValor() : '');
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

        $pdf->Cell(40, 7, 'Nombre del profesorMateria', 1, 0, 'C');
        $pdf->Cell(40, 7, 'Ubicación', 1, 0, 'C');
        $pdf->Cell(40, 7, 'Última actualización', 1, 0, 'C');
        $pdf->Cell(40, 7, 'Estatus', 1, 0, 'C');
        $pdf->Ln();

        $i = 2;
        foreach ($listaElementos as $elemento) {
            $pdf->Cell(40, 7, $elemento->getDescripcion(), 1, 0, 'C');
            $pdf->Cell(40, 7, $elemento->getUbicacion(), 1, 0, 'C');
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

    public function exportEntityPDF($profesorMateria, $request){
        $exportarPDFEntidad = 'PDF';
        if($request->query->get('formato') == 'constanciaProfesorTutoria'){
            $idEstudiante = $request->query->get('idEstudiante');
            $idTutor = $request->query->get('idTutor');
            $idMateriaImpartida = $request->query->get('idMateriaImpartida');

            $em = $this->getDoctrine()->getEntityManager();
            $query = $em->createQuery("SELECT emi
                        FROM AppBundle\Entity\EstudianteMateriaImpartida emi 
                        INNER JOIN AppBundle\Entity\Estudiantes e WITH e.id = emi.idEstudiante
                        INNER JOIN AppBundle\Entity\Tutores t WITH t.id = e.idTutor
                        INNER JOIN AppBundle\Entity\Profesores p WITH p.id = t.idProfesor
                        INNER JOIN AppBundle\Entity\MateriaImpartida mi WITH mi.id = emi.idMateriaImpartida 
                        WHERE e.id=".$idEstudiante." AND t.id=".$idTutor." AND mi.id=".$idMateriaImpartida);

            //$query->setParameters($parametros)
            $estudianteMateriaImpartida = $query->getResult();
            $estudianteMateriaImpartida = empty($estudianteMateriaImpartida) ? null : reset($estudianteMateriaImpartida);
            $tutor = $this->container->get('app.entity.handler')->get($idTutor, 'Tutores');

            $semestre = null;
            switch ($estudianteMateriaImpartida->getIdMateriaImpartida()->getNumeroPeriodo()) {
                case 1: $semestre = 'primer'; break;
                case 2: $semestre = 'segundo'; break;
                case 3: $semestre = 'tercer'; break;
                case 4: $semestre = 'cuarto'; break;
                case 5: $semestre = 'quinto'; break;
                case 6: $semestre = 'sexto'; break;
                case 7: $semestre = 'séptimo'; break;
                case 8: $semestre = 'octavo'; break;
                case 9: $semestre = 'noveno'; break;
                case 10: $semestre = 'décimo'; break;
            }

            $exportarArray = explode('api/v1', $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']);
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
                ->all(self::ENTIDAD_PUESTOS, $urlBaseExport, 0, 0, $criterios, 0, $request->getClientIp(), array(), $exportarPDFEntidad);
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


            $pathFirmaDestino = $this->get('kernel')->getRootDir().self::DIR_ARCHIVOS_TEMP.'\\'.rand().rand();

            if(file_exists($pathFirmaDirector)){
                $this->transparentarImagenFirma($pathFirmaDirector, $pathFirmaDestino);
                
            }
            if(file_exists($pathFirmaDestino)){
                $pathFirmaDirector = $pathFirmaDestino;
            }

            
            $profesor = $tutor->getIdProfesor();
            $gradoAcademicoProfesor = null;
            if(!empty($profesor->getIdGradoAcademico())){
                $gradoAcademicoProfesor = $profesor->getIdGradoAcademico()->getId();
            }

                $nombramientoProfesor = null;
                
                if ($gradoAcademicoProfesor == 1) {
                    $nombramientoProfesor = ((($profesor->getIdSexo()->getId()) ==  1) ? 'Dr.' :  'Dra.');
                } elseif ($gradoAcademicoProfesor == 2) {
                    $nombramientoProfesor = ((($profesor->getIdSexo()->getId()) ==  1) ? 'Mtro.' :  'Mtra.');
                } else{
                    $nombramientoProfesor = 'Lic.';
                }

                // switch($gradoAcademicoProfesor){
                //     case 1: //Doctorado
                //     $nombramientoProfesor = (($profesor->getIdSexo()->getId()  ==  1) ? 'Dr.' :  'Dra.');
                //     break;
                //     case 2: //Maestria
                //     $nombramientoProfesor = (($profesor->getIdSexo()->getId()  ==  1) ? 'Mtro.' :  'Mtra.');
                //     break;
                //     case 4: //Licenciatura
                //         $nombramientoProfesor = 'Lic.';
                //     break;
                //     default:
                //     break;
                // }

            $html = $this->renderView(
                'formatos/constancia_profesor_tutorial.html.twig',
                array(
                    'materiaImpartida' => $estudianteMateriaImpartida->getIdMateriaImpartida(),
                    'semestre' => $semestre,
                    'director' => $director,
                    'tutor' => $tutor,
                    'firmaDirector' => $pathFirmaDirector,
                    'nombramientoProfesor' => $nombramientoProfesor
                )
            );

        }else{

            $semestre = null;
            switch ($profesorMateria->getIdMateriaImpartida()->getNumeroPeriodo()) {
                case 1: $semestre = 'primer'; break;
                case 2: $semestre = 'segundo'; break;
                case 3: $semestre = 'tercer'; break;
                case 4: $semestre = 'cuarto'; break;
                case 5: $semestre = 'quinto'; break;
                case 6: $semestre = 'sexto'; break;
                case 7: $semestre = 'séptimo'; break;
                case 8: $semestre = 'octavo'; break;
                case 9: $semestre = 'noveno'; break;
                case 10: $semestre = 'décimo'; break;
            }

            $exportarArray = explode('api/v1', $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']);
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
                ->all(self::ENTIDAD_PUESTOS, $urlBaseExport, 0, 0, $criterios, 0, $request->getClientIp(), array(), $exportarPDFEntidad);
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


            $pathFirmaDestino = $this->get('kernel')->getRootDir().self::DIR_ARCHIVOS_TEMP.'\\'.rand().rand();

            if(file_exists($pathFirmaDirector)){
                $this->transparentarImagenFirma($pathFirmaDirector, $pathFirmaDestino);
                
            }
            if(file_exists($pathFirmaDestino)){
                $pathFirmaDirector = $pathFirmaDestino;
            }

            
            $profesor = $profesorMateria->getIdProfesor();
            $gradoAcademicoProfesor = null;
            if(!empty($profesor->getIdGradoAcademico())){
                $gradoAcademicoProfesor = $profesor->getIdGradoAcademico()->getId();
            }

                $nombramientoProfesor = null;

                if ($gradoAcademicoProfesor == 1) {
                    $nombramientoProfesor = ((($profesor->getIdSexo()->getId()) ==  1) ? 'Dr.' :  'Dra.');
                } elseif ($gradoAcademicoProfesor == 2) {
                    $nombramientoProfesor = ((($profesor->getIdSexo()->getId()) ==  1) ? 'Mtro.' :  'Mtra.');
                } else{
                    $nombramientoProfesor = 'Lic.';
                }

                // switch($gradoAcademicoProfesor){
                //     case 1: //Doctorado
                //     $nombramientoProfesor = ((($profesor->getIdSexo()->getId()) ==  1) ? 'Dr.' :  'Dra.');
                //     break;
                //     case 2: //Maestria
                //     $nombramientoProfesor = ((($profesor->getIdSexo()->getId()) ==  1) ? 'Mtro.' :  'Mtra.');
                //     case 4: //Licenciatura
                //         $nombramientoProfesor = $gradoAcademicoProfesor;
                //     break;
                //     default:
                //     break;
                // }

            $html = $this->renderView(
                'formatos/constancia_profesor.html.twig',
                array(
                    'profesorMateria' => $profesorMateria,
                    'semestre' => $semestre,
                    'director' => $director,
                    'firmaDirector' => $pathFirmaDirector,
                    'nombramientoProfesor' => $nombramientoProfesor
                )
            );


        }
        
        $pdf_filename = tempnam(sys_get_temp_dir(), "pdf");
        $pdf = new TCPDF('L', 'mm', 'Letter', true, 'UTF-8', false);
        $pdf->SetFillColor(255, 255, 200);

        $pdf->setCreator('COLSAN');
        $pdf->setPrintHeader(false);
        $pdf->setPrintFooter(false);
        $pdf->SetMargins(PDF_MARGIN_LEFT, PDF_MARGIN_TOP, PDF_MARGIN_RIGHT);
        $pdf->SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);
        $pdf->AddPage('P','Letter');
        $bMargin = $pdf->getBreakMargin();
        $auto_page_break = $pdf->getAutoPageBreak();
        $pdf->SetAutoPageBreak(false, 0);
        $pdf->Image('img/formatos/background_constancia.png', 0, 0, $pdf->getPageWidth(), $pdf->getPageHeight(),
            '', '', '', false, 300, '', false, false, 0);
        $pdf->SetAutoPageBreak($auto_page_break, $bMargin);

        $pdf->writeHTMLCell($w = 180, $h = 0, $x = '', $y = 10, $html, $border = 0, $ln = 0, $fill = 0, $reseth = true, $align = '', $autopadding = true);
        $pdf->Output(str_replace('.tmp','.pdf',$pdf_filename),'FI');

        $response = new BinaryFileResponse(str_replace('.tmp','.pdf',$pdf_filename));

        if(file_exists($pathFirmaDestino) ){
            unlink($pathFirmaDestino);
        }
        
        
        $response->trustXSendfileTypeHeader();
        $response->headers->set('Content-Type', 'application/pdf');
        $response->headers->set('Content-Disposition','attachment; filename='.'Lista-'.self::NOMBRE_ENTIDAD.'.pdf');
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
     * Crea y retorna un objeto response de tipo json
     *
     * @param int $code
     *
     * @param string $message
     *
     * @param array $extraParameters
     *
     * @return Response
     *
     * @throws NotFoundHttpException
     */
    protected function jsonResponse($code, $message = null, $extraParameters = [])
    {
        $parameters = [];

        $code = $code ?: Codes::HTTP_NOT_FOUND;
        if($message){
            $parameters = ["code" => $code, "message" => $message];
        }else{
            $parameters = ["code" => $code];
        }
        
        if(!empty($extraParameters)){
            $parameters = array_merge($parameters, $extraParameters);
        }
        return $response = new Response(
                json_encode($parameters),
                $code,
                array('content-type' => 'application/json')
                );
    }


}

