<?php
namespace AppBundle\Controller;

use AppBundle\Entity\PlanEstudios;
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

class PlanEstudiosController extends FOSRestController
{
    const NOMBRE_ENTIDAD = 'PlanEstudios';
    /**
     * Lista de registros de PlanEstudio.
     *
     * @ApiDoc(
     *   section = "PlanEstudio",
     *   description = "Lista de registros de PlanEstudio.",
     *   statusCodes = {
     *     200 = "Codigo generado cuando la consulta fue correcta",
     *   }
     * )
     *
     * @Annotations\QueryParam(name="pagina", requirements="d+", nullable=true, description="Pagina desde la cual comienza la lista de PlanEstudios")
     * @Annotations\QueryParam(name="limit", requirements="d+", nullable=true, description="Cuantos registros debe regresar por pagina")
     * @Annotations\QueryParam(name="criterios", nullable=true, description="Criterios de busqueda(campo~valor:IGUAL,campo2~valor:LIKE)")
     * @Annotations\QueryParam(name="ordenamiento", nullable=true, description="Criterios de ordenamiento(campo:ASC,campo2:DESC)")
     *
     * @param Request $request      the request object
     *
     * @return array
     */
    public function getPlanesEstudiosAction(Request $request)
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
     * Obtiene un registro de un registro PlanEstudio con un identificador($id)
     *
     * @ApiDoc(
     *   section = "PlanEstudio",
     *   description = "Obtiene un registro de un registro PlanEstudio con un identificador($id)",
     *   output = "AppBundle\Entity\PlanEstudios",
     *   statusCodes = {
     *     200 = "Codigo generado cuando la consulta fue correcta",
     *     404 = "Codigo generado cuando la consulta no encontrada registros"
     *   }
     * )
     *
     *
     * @param int $id Identificador del PlanEstudio
     *
     * @return Response
     *
     * @throws NotFoundHttpException cuando no existe el registro
     */
    public function getPlanEstudioAction($id)
    {
        $convenio = $this->getOr404($id);
        return $convenio;
    }

    /**
     * Crea un nuevo registro PlanEstudio.
     *
     * @ApiDoc(
     *   section = "PlanEstudio",
     *   description = "Crea un nuevo registro PlanEstudio.",
     *   parameters={
     *      {"name"="clave", "dataType"="string", "required"=true, "description"="clave del Plan de Estudio"},
     *      {"name"="descripcion", "dataType"="string", "required"=true, "description"="descripcion del Plan de Estudio"},
     *      {"name"="fechaAprobacion", "dataType"="DateTime", "required"=true, "description"="fechaAprobacion del Plan de Estudio"},
     *      {"name"="anioInicio", "dataType"="string", "required"=true, "description"="anio de Inicio del Plan de Estudio"},
     *      {"name"="anioFin", "dataType"="string", "required"=true, "description"="anio de Fin del Plan de Estudio"},
     *      {"name"="modalidad", "dataType"="string", "required"=true, "description"="modalidad del Plan de Estudio"},
     *      {"name"="duracionCiclo", "dataType"="string", "required"=true, "description"="duracion del Ciclo del Plan de Estudio"},
     *      {"name"="objectivos", "dataType"="string", "required"=true, "description"="objectivos del Plan de Estudio"},
     *      {"name"="perfilEgresado", "dataType"="string", "required"=true, "description"="perfil del Egresado del Plan de Estudio"},
     *      {"name"="horasDocente", "dataType"="integer", "required"=true, "description"="horasDocente del Plan de Estudio"},
     *      {"name"="horasIndependiente", "dataType"="integer", "required"=true, "description"="horasIndependiente del Plan de Estudio"},
     *      {"name"="numeroAsignaturas", "dataType"="integer", "required"=true, "description"="numeroAsignaturas del Plan de Estudio"},
     *      {"name"="sumaCreditos", "dataType"="integer", "required"=true, "description"="sumaCreditos del Plan de Estudio"},
     *      {"name"="creditosTesis", "dataType"="integer", "required"=true, "description"="creditosTesis del Plan de Estudio"},
     *      {"name"="totalCreditos", "dataType"="integer", "required"=true, "description"="totalCreditos del Plan de Estudio"},
     *      {"name"="minimaAprobatoria", "dataType"="integer", "required"=false, "description"="minimaAprobatoria del Plan de Estudio"},
     *      {"name"="idProgramaDocente", "dataType"="integer", "required"=true, "description"="ID programa docente del Plan de Estudios"},
     *      {"name"="idArchivoCertificado", "dataType"="integer", "required"=true, "description"="idArchivoCertificado del Plan de Estudios"},
     *      {"name"="idArchivoDictamen", "dataType"="integer", "required"=true, "description"="idArchivoDictamen del Plan de Estudios"},
     *      {"name"="idArchivoEstructura", "dataType"="integer", "required"=true, "description"="idArchivoEstructura del Plan de Estudios"},
     *      {"name"="idArchivoEvaluacion", "dataType"="integer", "required"=true, "description"="idArchivoEvaluacion del Plan de Estudios"},
     *      {"name"="idArchivoMapa", "dataType"="integer", "required"=true, "description"="idArchivoMapa del Plan de Estudios"},
     *      {"name"="idEstatus", "dataType"="CatEstatusCatalogos", "required"=true, "description"="ID tipo estatus"},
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
    public function postPlanEstudioAction(Request $request)
    {
        try {
            $newPlanEstudios = $this->container->get('app.entity.handler')->post(
                $request->request->all(),
                self::NOMBRE_ENTIDAD
            );
            $routeOptions = array(
                    'id' => $newPlanEstudios->getId(),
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
     * Actualiza una registro de PlanEstudio existente o Crea un nuevo registro de PlanEstudio.
     *
     * @ApiDoc(
     *   section = "PlanEstudio",
     *   description = "Actualiza una registro de PlanEstudio existente o Crea un nuevo registro de PlanEstudio.",
     *   parameters={
     *      {"name"="clave", "dataType"="string", "required"=true, "description"="clave del Plan de Estudio"},
     *      {"name"="descripcion", "dataType"="string", "required"=true, "description"="descripcion del Plan de Estudio"},
     *      {"name"="fechaAprobacion", "dataType"="DateTime", "required"=true, "description"="fechaAprobacion del Plan de Estudio"},
     *      {"name"="anioInicio", "dataType"="string", "required"=true, "description"="anio de Inicio del Plan de Estudio"},
     *      {"name"="anioFin", "dataType"="string", "required"=true, "description"="anio de Fin del Plan de Estudio"},
     *      {"name"="modalidad", "dataType"="string", "required"=true, "description"="modalidad del Plan de Estudio"},
     *      {"name"="duracionCiclo", "dataType"="string", "required"=true, "description"="duracion del Ciclo del Plan de Estudio"},
     *      {"name"="objectivos", "dataType"="string", "required"=true, "description"="objectivos del Plan de Estudio"},
     *      {"name"="perfilEgresado", "dataType"="string", "required"=true, "description"="perfil del Egresado del Plan de Estudio"},
     *      {"name"="horasDocente", "dataType"="integer", "required"=true, "description"="horasDocente del Plan de Estudio"},
     *      {"name"="horasIndependiente", "dataType"="integer", "required"=true, "description"="horasIndependiente del Plan de Estudio"},
     *      {"name"="numeroAsignaturas", "dataType"="integer", "required"=true, "description"="numeroAsignaturas del Plan de Estudio"},
     *      {"name"="sumaCreditos", "dataType"="integer", "required"=true, "description"="sumaCreditos del Plan de Estudio"},
     *      {"name"="creditosTesis", "dataType"="integer", "required"=true, "description"="creditosTesis del Plan de Estudio"},
     *      {"name"="totalCreditos", "dataType"="integer", "required"=true, "description"="totalCreditos del Plan de Estudio"},
     *      {"name"="minimaAprobatoria", "dataType"="integer", "required"=false, "description"="minimaAprobatoria del Plan de Estudio"},
     *      {"name"="idProgramaDocente", "dataType"="integer", "required"=true, "description"="ID programa docente del Plan de Estudios"},
     *      {"name"="idArchivoCertificado", "dataType"="integer", "required"=true, "description"="idArchivoCertificado del Plan de Estudios"},
     *      {"name"="idArchivoDictamen", "dataType"="integer", "required"=true, "description"="idArchivoDictamen del Plan de Estudios"},
     *      {"name"="idArchivoEstructura", "dataType"="integer", "required"=true, "description"="idArchivoEstructura del Plan de Estudios"},
     *      {"name"="idArchivoEvaluacion", "dataType"="integer", "required"=true, "description"="idArchivoEvaluacion del Plan de Estudios"},
     *      {"name"="idArchivoMapa", "dataType"="integer", "required"=true, "description"="idArchivoMapa del Plan de Estudios"},
     *      {"name"="idEstatus", "dataType"="CatEstatusCatalogos", "required"=true, "description"="ID tipo estatus"},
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
     * @param int     $id      the PlanEstudio id
     *
     * @return Response
     *
     * @throws NotFoundHttpException when  not exist
     */
    public function putPlanEstudioAction(Request $request, $id)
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
     * Actualiza un registro de PlanEstudios existente.
     *
     * @ApiDoc(
     *   section = "PlanEstudio",
     *   description = "Actualiza un registro de PlanEstudios existente.",
     *   parameters={
     *      {"name"="clave", "dataType"="string", "required"=true, "description"="clave del Plan de Estudio"},
     *      {"name"="descripcion", "dataType"="string", "required"=true, "description"="descripcion del Plan de Estudio"},
     *      {"name"="fechaAprobacion", "dataType"="DateTime", "required"=true, "description"="fechaAprobacion del Plan de Estudio"},
     *      {"name"="anioInicio", "dataType"="string", "required"=true, "description"="anio de Inicio del Plan de Estudio"},
     *      {"name"="anioFin", "dataType"="string", "required"=true, "description"="anio de Fin del Plan de Estudio"},
     *      {"name"="modalidad", "dataType"="string", "required"=true, "description"="modalidad del Plan de Estudio"},
     *      {"name"="duracionCiclo", "dataType"="string", "required"=true, "description"="duracion del Ciclo del Plan de Estudio"},
     *      {"name"="objectivos", "dataType"="string", "required"=true, "description"="objectivos del Plan de Estudio"},
     *      {"name"="perfilEgresado", "dataType"="string", "required"=true, "description"="perfil del Egresado del Plan de Estudio"},
     *      {"name"="horasDocente", "dataType"="integer", "required"=true, "description"="horasDocente del Plan de Estudio"},
     *      {"name"="horasIndependiente", "dataType"="integer", "required"=true, "description"="horasIndependiente del Plan de Estudio"},
     *      {"name"="numeroAsignaturas", "dataType"="integer", "required"=true, "description"="numeroAsignaturas del Plan de Estudio"},
     *      {"name"="sumaCreditos", "dataType"="integer", "required"=true, "description"="sumaCreditos del Plan de Estudio"},
     *      {"name"="creditosTesis", "dataType"="integer", "required"=true, "description"="creditosTesis del Plan de Estudio"},
     *      {"name"="totalCreditos", "dataType"="integer", "required"=true, "description"="totalCreditos del Plan de Estudio"},
     *      {"name"="minimaAprobatoria", "dataType"="integer", "required"=false, "description"="minimaAprobatoria del Plan de Estudio"},
     *      {"name"="idProgramaDocente", "dataType"="integer", "required"=true, "description"="ID programa docente del Plan de Estudios"},
     *      {"name"="idArchivoCertificado", "dataType"="integer", "required"=true, "description"="idArchivoCertificado del Plan de Estudios"},
     *      {"name"="idArchivoDictamen", "dataType"="integer", "required"=true, "description"="idArchivoDictamen del Plan de Estudios"},
     *      {"name"="idArchivoEstructura", "dataType"="integer", "required"=true, "description"="idArchivoEstructura del Plan de Estudios"},
     *      {"name"="idArchivoEvaluacion", "dataType"="integer", "required"=true, "description"="idArchivoEvaluacion del Plan de Estudios"},
     *      {"name"="idArchivoMapa", "dataType"="integer", "required"=true, "description"="idArchivoMapa del Plan de Estudios"},
     *      {"name"="idEstatus", "dataType"="CatEstatusCatalogos", "required"=true, "description"="ID tipo estatus"},
     *   },
     *   statusCodes = {
     *     204 = "Codigo generado cuando la consulta actualiza un Registro",
     *     400 = "Codigo generado cuando la consulta responde con errores."
     *   }
     * )
     *
     *
     * @param Request $request the request object
     * @param int     $id      the PlanEstudio id
     *
     * @return Response
     *
     * @throws NotFoundHttpException when PlanEstudio not exist
     */
    public function patchPlanEstudioAction(Request $request, $id)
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
     * Elimina un registro de PlanEstudio existente.
     *
     * @ApiDoc(
     *   section = "PlanEstudio",
     *   description = "Elimina un registro de PlanEstudio existente.",
     *   statusCodes = {
     *     204 = "Codigo generado cuando la consulta actualiza un Registro",
     *     400 = "Codigo generado cuando la consulta responde con errores."
     *   }
     * )
     *
     *
     * @param int     $id      the PlanEstudio id
     *
     * @return Response
     *
     * @throws NotFoundHttpException when PlanEstudio not exist
     */
    public function deletePlanEstudioAction($id)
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
     * Busca un registro de PlanEstudio o lanza una excepción 404.
     *
     * @param mixed $id
     *
     * @return PlanEstudios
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

    public static function exportExcel($listaElementos, $phpExcel, $request)
    {
        $phpExcelObject = $phpExcel->createPHPExcelObject();
        $activeSheet = $phpExcelObject->setActiveSheetIndex(0);
        $drawingobject = $phpExcel->createPHPExcelWorksheetDrawing();
        $styleEncabezado = [
            'font'  => [
                'bold'  => true,
                'color' => array('rgb' => '8C1612'),
                'size'  => 15
            ],
            'alignment' => [
                'horizontal' => \PHPExcel_Style_Alignment::HORIZONTAL_CENTER,
                'vertical' => \PHPExcel_Style_Alignment::VERTICAL_CENTER
            ]
        ];

        $styleHead = [
            'font'  => [
                'bold'  => true
            ],
            'fill' => [
                'type' => \PHPExcel_Style_Fill::FILL_SOLID,
                'color' => ['rgb' => 'C0C0C0']
            ],
            'alignment' => [
                'horizontal' => \PHPExcel_Style_Alignment::HORIZONTAL_CENTER
            ]
        ];
        
        $activeSheet->getRowDimension('1')->setRowHeight(80);
        $activeSheet->getColumnDimension('A')->setWidth(50);
        
        for($col = 'B'; $col !== 'X'; $col++) {
            $activeSheet->getColumnDimension($col)->setAutoSize(true);
        }
        
        $drawingobject->setPath('./img/formatos/logo.png');
        $drawingobject->setCoordinates('A1');
        $drawingobject->setWorksheet($activeSheet);
        
        $activeSheet->setCellValue('B1', 'Lista de plan de estudios');
        $activeSheet->getStyle('B1')->applyFromArray($styleEncabezado);        

        $i = 4;
        $activeSheet->getStyle('A'.$i.':W'.$i)->applyFromArray($styleHead);
        $activeSheet->setCellValue('A'.$i, 'Clave');
        $activeSheet->setCellValue('B'.$i, 'Descripción');
        $activeSheet->setCellValue('C'.$i, 'Fecha de aprobación');
        $activeSheet->setCellValue('D'.$i, 'año de inicio');
        $activeSheet->setCellValue('E'.$i, 'año de fin');
        $activeSheet->setCellValue('F'.$i, 'Modalidad');
        $activeSheet->setCellValue('G'.$i, 'Duración del ciclo');
        $activeSheet->setCellValue('H'.$i, 'Objetivo');
        $activeSheet->setCellValue('I'.$i, 'Perfil del egresado');
        $activeSheet->setCellValue('J'.$i, 'Horas docente');;
        $activeSheet->setCellValue('K'.$i, 'Horas independiente');
        $activeSheet->setCellValue('L'.$i, 'Número de asignaturas');
        $activeSheet->setCellValue('M'.$i, 'Suma de creditos');
        $activeSheet->setCellValue('N'.$i, 'Creditos de tesis');
        $activeSheet->setCellValue('O'.$i, 'Total de creditos');
        $activeSheet->setCellValue('P'.$i, 'Mínima aprobatoria');
        $activeSheet->setCellValue('Q'.$i, 'Programa docente');
        $activeSheet->setCellValue('R'.$i, 'Archivo de certificado');
        $activeSheet->setCellValue('S'.$i, 'Archivo del dictamen');
        $activeSheet->setCellValue('T'.$i, 'Archivo de estructura');
        $activeSheet->setCellValue('U'.$i, 'Archivo de evaluación');
        $activeSheet->setCellValue('V'.$i, 'Archivo mapa');
        $activeSheet->setCellValue('W'.$i, 'Estatus');

        $i++;
        foreach ($listaElementos as $elemento) {
            $activeSheet->setCellValue('A'.$i, $elemento->getClave());
            $activeSheet->setCellValue('B'.$i, $elemento->getDescripcion());
            $activeSheet->setCellValue('C'.$i, $elemento->getFechaAprobacion()->format('d-m-Y'));
            $activeSheet->setCellValue('D'.$i, $elemento->getAnioInicio());
            $activeSheet->setCellValue('E'.$i, $elemento->getAnioFin());
            $activeSheet->setCellValue('F'.$i, $elemento->getModalidad());
            $activeSheet->setCellValue('G'.$i, $elemento->getDuracionCiclo());
            $activeSheet->setCellValue('H'.$i, $elemento->getObjectivos());
            $activeSheet->setCellValue('I'.$i, $elemento->getPerfilEgresado());
            $activeSheet->setCellValue('J'.$i, $elemento->getHorasDocente());
            $activeSheet->setCellValue('K'.$i, $elemento->getHorasIndependiente());
            $activeSheet->setCellValue('L'.$i, $elemento->getNumeroAsignaturas());
            $activeSheet->setCellValue('M'.$i, $elemento->getSumaCreditos());
            $activeSheet->setCellValue('N'.$i, $elemento->getCreditosTesis());
            $activeSheet->setCellValue('O'.$i, $elemento->getTotalCreditos());
            $activeSheet->setCellValue('P'.$i, $elemento->getMinimaAprobatoria());
            $activeSheet->setCellValue('Q'.$i, ($elemento->getIdProgramaDocente()) ? $elemento->getIdProgramaDocente()->getDescripcion() : '');
            $activeSheet->setCellValue('R'.$i, ($elemento->getIdArchivoCertificado()) ? $elemento->getIdArchivoCertificado()->getNombre() : '');
            $activeSheet->setCellValue('S'.$i, ($elemento->getIdArchivoDictamen()) ? $elemento->getIdArchivoDictamen()->getNombre() : '');
            $activeSheet->setCellValue('T'.$i, ($elemento->getIdArchivoEstructura()) ? $elemento->getIdArchivoEstructura()->getNombre() : '');
            $activeSheet->setCellValue('U'.$i, ($elemento->getIdArchivoEvaluacion()) ? $elemento->getIdArchivoEvaluacion()->getNombre() : '');
            $activeSheet->setCellValue('V'.$i, ($elemento->getIdArchivoMapa()) ? $elemento->getIdArchivoMapa()->getNombre() : '');
            $activeSheet->setCellValue('W'.$i, ($elemento->getIdEstatus()) ? $elemento->getIdEstatus()->getValor() : '');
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

   public function exportPDF($listaElementos, $request)
   {
       $html = $this->renderView(
           'formatos/plan_estudios.html.twig',
           array(
               'planEstudios' => $listaElementos
           )
       );

       $pdf_filename = tempnam(sys_get_temp_dir(), "pdf");
       $pdf = new TCPDF('L', 'mm', 'Legal', true, 'UTF-8', false);
       $pdf->setCreator('COLSAN');
       $pdf->setPrintHeader(false);
       $pdf->setPrintFooter(false);
       $pdf->SetMargins(PDF_MARGIN_LEFT, PDF_MARGIN_TOP, PDF_MARGIN_RIGHT);
       $pdf->SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);
       $pdf->AddPage();

       $pdf->writeHTMLCell($w = 270, $h = 0, $x = '', $y = 10, $html, $border = 0, $ln = 0, $fill = 0, $reseth = true, $align = '', $autopadding = true);
       $pdf->Output(str_replace('.tmp','.pdf',$pdf_filename),'FI');

       $response = new BinaryFileResponse(str_replace('.tmp','.pdf',$pdf_filename));
       $response->trustXSendfileTypeHeader();
       $response->headers->set('Content-Type', 'application/pdf');
       $response->headers->set('Content-Disposition','attachment; filename='.'Lista-'.self::NOMBRE_ENTIDAD.'.pdf');
   }

    public static function getUrlBaseUrl($currentUrl)
    {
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

