<?php
namespace AppBundle\Controller;

use AppBundle\Entity\Matriculas;
use AppBundle\Exception\InvalidFormException;
use AppBundle\Exception\BaseDatosException;

use FOS\RestBundle\Controller\FOSRestController;
use FOS\RestBundle\Controller\Annotations;
use FOS\RestBundle\Request\ParamFetcherInterface;
use FOS\RestBundle\Util\Codes;

use Nelmio\ApiDocBundle\Annotation\ApiDoc;

use Symfony\Component\Config\Definition\Exception\Exception;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\ResponseHeaderBag;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use \TCPDF;

class MatriculasController extends FOSRestController
{
    const NOMBRE_ENTIDAD = 'Matriculas';
    const ENTIDAD_ESTUDIANTE = 'Estudiantes';
    /**
     * Lista de registros de Matriculas.
     *
     * @ApiDoc(
     *   section = "Matricula",
     *   description = "Lista de registros de Matriculas.",
     *   statusCodes = {
     *     200 = "Codigo generado cuando la consulta fue correcta",
     *   }
     * )
     *
     * @Annotations\QueryParam(name="pagina", requirements="d+", nullable=true, description="Pagina desde la cual comienza la lista de Matriculas")
     * @Annotations\QueryParam(name="limit", requirements="d+", nullable=true, description="Cuantos registros debe regresar por pagina")
     * @Annotations\QueryParam(name="criterios", nullable=true, description="Criterios de busqueda(campo~valor:IGUAL,campo2~valor:LIKE)")
     * @Annotations\QueryParam(name="ordenamiento", nullable=true, description="Criterios de ordenamiento(campo:ASC,campo2:DESC)")
     *
     * @param Request $request      the request object
     *
     * @return array
     */
    public function getMatriculasAction(Request $request)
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
     * Obtiene un registro de un registro Matriculas con un identificador($id)
     *
     * @ApiDoc(
     *   section = "Matricula",
     *   description = "Obtiene un registro de un registro Matriculas con un identificador($id)",
     *   output = "AppBundle\Entity\Matriculas",
     *   statusCodes = {
     *     200 = "Codigo generado cuando la consulta fue correcta",
     *     404 = "Codigo generado cuando la consulta no encontrada registros"
     *   }
     * )
     *
     *
     * @param int $id Identificador del Matriculas
     *
     * @return Response
     *
     * @throws NotFoundHttpException cuando no existe el registro
     */
    public function getMatriculaAction($id)
    {
        $matricula = $this->getOr404($id);
        return $matricula;
    }

    /**
     * Crea un nuevo registro Matriculas.
     *
     * @ApiDoc(
     *   section = "Matricula",
     *   description = "Crea un nuevo registro Matriculas.",
     *   parameters={
     *      {"name"="anio", "dataType"="string", "required"=true, "description"="Anio de Matricula"},
     *      {"name"="consecutivo", "dataType"="string", "required"=true, "description"="Consecutivo de Matricula"},
     *      {"name"="extranjero", "dataType"="boolean", "required"=true, "description"="extranjero de Matricula"},
     *      {"name"="matriculaCompleta", "dataType"="string", "required"=true, "description"="matriculaCompleta"},
     *      {"name"="idProgramaDocente", "dataType"="integer", "required"=true, "description"="Id Programa Docente"},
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
    public function postMatriculaAction(Request $request)
    {
        try {
            $newMatriculas = $this->container->get('app.entity.handler')->post(
                $request->request->all(),
                self::NOMBRE_ENTIDAD
            );
            $routeOptions = array(
                    'id' => $newMatriculas->getId(),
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
     * Crea un grupo de Matriculas asociadas a una promocion
     *
     * @ApiDoc(
     *   section = "Matricula",
     *   description = "Crea un grupo de Matriculas asociadas a una promocion.",
     *   parameters={
     *      {"name"="idPromocion", "dataType"="integer", "required"=true, "description"="id de la promocion para generar matriculas"}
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
    public function postGenerarMatriculasPromocionAction(Request $request)
    {
        try {
            $parametros = $request->request->all();

            if (!isset($parametros['idPromocion']))
                throw new Exception('Debe difinir el id de la promocion');

            $this->container->get('app.entity.handler')->
                execMatriculas($parametros);

            $routeOptions = array();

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
     * Genera una Matricula para un estudiante
     *
     * @ApiDoc(
     *   section = "Matricula",
     *   description = "Genera una Matricula para un estudiante.",
     *   parameters={
     *      {"name"="idEstudiante", "dataType"="integer", "required"=true, "description"="id de estudiante para la generacion de la matricula"}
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
    public function postGenerarMatriculaEstudianteAction(Request $request)
    {
        try {
            $parametros = $request->request->all();

            if (!isset($parametros['idEstudiante']))
                throw new Exception('Debe difinir el id del estudiante');

            $this->container->get('app.entity.handler')->
                execMatriculaEstudiante($parametros);

            $routeOptions = array();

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
     * Actualiza una registro de Matriculas existente o Crea un nuevo registro de Matriculas.
     *
     * @ApiDoc(
     *   section = "Matricula",
     *   description = "Actualiza una registro de Matriculas existente o Crea un nuevo registro de Matriculas.",
     *   parameters={
     *      {"name"="anio", "dataType"="string", "required"=true, "description"="Anio de Matricula"},
     *      {"name"="consecutivo", "dataType"="string", "required"=true, "description"="Consecutivo de Matricula"},
     *      {"name"="extranjero", "dataType"="boolean", "required"=true, "description"="extranjero de Matricula"},
     *      {"name"="matriculaCompleta", "dataType"="string", "required"=true, "description"="matriculaCompleta"},
     *      {"name"="idProgramaDocente", "dataType"="integer", "required"=true, "description"="Id Programa Docente"},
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
     * @param int     $id      the Matriculas id
     *
     * @return Response
     *
     * @throws NotFoundHttpException when  not exist
     */
    public function putMatriculaAction(Request $request, $id)
    {
        try {
            if (!($matricula = $this->container->get('app.entity.handler')->get($id, self::NOMBRE_ENTIDAD))) {
                $statusCode = Codes::HTTP_CREATED;
                $matricula = $this->container->get('app.entity.handler')->post(
                    $request->request->all(),
                    self::NOMBRE_ENTIDAD
                );
            } else {
                $statusCode = Codes::HTTP_NO_CONTENT;
                $matricula = $this->container->get('app.entity.handler')->put(
                    $matricula,
                    $request->request->all(),
                    self::NOMBRE_ENTIDAD
                );
            }
            $routeOptions = array(
                'id' => $matricula->getId(),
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
     * Actualiza un registro de Matriculas existente.
     *
     * @ApiDoc(
     *   section = "Matricula",
     *   description = "Actualiza un registro de Matriculas existente.",
     *   parameters={
     *      {"name"="anio", "dataType"="string", "required"=true, "description"="Anio de Matricula"},
     *      {"name"="consecutivo", "dataType"="string", "required"=true, "description"="Consecutivo de Matricula"},
     *      {"name"="extranjero", "dataType"="boolean", "required"=true, "description"="extranjero de Matricula"},
     *      {"name"="matriculaCompleta", "dataType"="string", "required"=true, "description"="matriculaCompleta"},
     *      {"name"="idProgramaDocente", "dataType"="integer", "required"=true, "description"="Id Programa Docente"},
     *   },
     *   statusCodes = {
     *     204 = "Codigo generado cuando la consulta actualiza un Registro",
     *     400 = "Codigo generado cuando la consulta responde con errores."
     *   }
     * )
     *
     *
     * @param Request $request the request object
     * @param int     $id      the Matriculas id
     *
     * @return Response
     *
     * @throws NotFoundHttpException when Matriculas not exist
     */
    public function patchMatriculaAction(Request $request, $id)
    {
        try {
            $matricula = $this->container->get('app.entity.handler')->patch(
                $this->getOr404($id),
                $request->request->all(),
                self::NOMBRE_ENTIDAD
            );
            $routeOptions = array(
                'id' => $matricula->getId(),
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
     * Elimina un registro de Matriculas existente.
     *
     * @ApiDoc(
     *   section = "Matricula",
     *   description = "Elimina un registro de Matriculas existente.",
     *   statusCodes = {
     *     204 = "Codigo generado cuando la consulta actualiza un Registro",
     *     400 = "Codigo generado cuando la consulta responde con errores."
     *   }
     * )
     *
     *
     * @param int     $id      the Matriculas id
     *
     * @return Response
     *
     * @throws NotFoundHttpException when Matriculas not exist
     */
    public function deleteMatriculaAction($id)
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
     * Crea un nuevo registro Matriculas.
     *
     * @ApiDoc(
     *   section = "Matricula",
     *   description = "Crea una Matricula con el id Estudiante.",
     *   parameters={
     *      {"name"="idEstudiante", "dataType"="integer", "required"=true, "description"="idEstudiante"},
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
    public function postMatriculaEstudianteAction(Request $request)
    {
        try {
            $idEstudiante= $request->get('idEstudiante');
            $estudiante = $this->getOr404Estudiante($idEstudiante);
            $programaDocente = $this->programaDocenteMatricula($estudiante);
            $anio = $this->anioMatricula($estudiante);

            $urlBaseExport = $this->getUrlBaseUrl($request->getUri());
            $matriculas = $this->container->get('app.entity.handler')->all(self::NOMBRE_ENTIDAD,$urlBaseExport);
            $consecutivo = $this->consecutivoMatricula($matriculas);
            $extranjero = $this->extranjeroMatricula($estudiante);

            $matricula = $this->entidadMatricula($programaDocente, $anio, $consecutivo, $extranjero);

            $newMatricula = $this->getDoctrine()->getManager();
            $newMatricula->persist($matricula);
            $newMatricula->flush();

            $routeOptions = array(
                'id' => $matricula->getId()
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

    public function programaDocenteMatricula($estudiante)
    {
        return $estudiante->getIdPromocion() ? $estudiante->getIdPromocion()->getIdProgramaDocente() : '';
    }
    public function anioMatricula($estudiante)
    {
        return $estudiante->getIdPromocion() ?
            substr($estudiante->getIdPromocion()->getIdPeriodoEscolarInicio()->getAnio(), -2) : '16';

    }
    public function consecutivoMatricula($listaMatriculas)
    {
        if($listaMatriculas){
            $matricula = array_pop($listaMatriculas['lista']);
            $consecutivo = intval($matricula->getConsecutivo() + 1);
        }
        return $consecutivo;
    }
    public function extranjeroMatricula($estudiante){
        return ($estudiante->getIdDatosPersonales()->getIdNacionalidad())?
            $estudiante->getIdDatosPersonales()->getIdNacionalidad()->getValor()=='Extranjero' ? 1: 0:
            '';
    }
    public function entidadMatricula($programaDocente, $anio, $consecutivo, $extranjero)
    {
        $matricula = new Matriculas();
        $matricula->setIdProgramaDocente($programaDocente);
        $matricula->setAnio($anio);
        $matricula->setConsecutivo($consecutivo);
        $matricula->setExtranjero($extranjero);
        return $matricula;
    }


    /**
     * Busca un registro de Matriculas o lanza una excepci�n 404.
     *
     * @param mixed $id
     *
     * @return Matriculas
     *
     * @throws NotFoundHttpException
     */
    protected function getOr404($id)
    {
        if (!($matricula = $this->container->get('app.entity.handler')->get($id, self::NOMBRE_ENTIDAD))) {
            throw new NotFoundHttpException(sprintf('El recurso \'%s\' no fue encontrado.',$id));
        }
        return $matricula;
    }
    protected function getOr404Estudiante($id){
        if (!($estudiante = $this->container->get('app.entity.handler')->get($id, self::ENTIDAD_ESTUDIANTE))) {
            throw new NotFoundHttpException(sprintf('El recurso \'%s\' no fue encontrado.',$id));
        }
        return $estudiante;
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

