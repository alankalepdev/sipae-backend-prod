<?php
/**
 * Created by Joe Third.
 * User: joe
 * Date: 29/03/2016
 * Time: 12:29 PM
 */

namespace AppBundle\Controller;

use AppBundle\Entity\GruposIdiomas;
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

class GruposIdiomasController extends FOSRestController
{
    const NOMBRE_ENTIDAD = 'GruposIdiomas';
    const ENTIDAD_ESTUDIANTE_IDIOMA = 'EstudiantesGrupoIdioma';
    const ENTIDAD_PROFESOR_MATERIA = 'ProfesorMateria';
    const ENTIDAD_PUESTOS = 'Puestos';
    /**
     * Lista todas las listas GrupoIdioma.
     *
     * @ApiDoc(
     *   section = "GrupoIdioma",
     *   description = "Lista todas las listas GrupoIdioma.",
     *   statusCodes = {
     *     200 = "Codigo generado cuando la consulta fue correcta",
     *   }
     * )
     *
     * @Annotations\QueryParam(name="pagina", requirements="d+", nullable=true, description="Pagina desde la cual comienza la lista de GrupoIdioma")
     * @Annotations\QueryParam(name="limit", requirements="d+", nullable=true, description="Cuantos registros debe regresar por pagina")
     * @Annotations\QueryParam(name="criterios", nullable=true, description="Criterios de busqueda(campo~valor:IGUAL,campo2~valor:LIKE)")
     * @Annotations\QueryParam(name="ordenamiento", nullable=true, description="Criterios de ordenamiento(campo:ASC,campo2:DESC)")
     *
     * @param Request $request      the request object
     *
     * @return array
     */
    public function getGruposIdiomasAction(Request $request)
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
     * Obtiene un registro de un GrupoIdioma,
     *
     * @ApiDoc(
     *   section = "GrupoIdioma",
     *   description = "Obtiene un registro de un registro GrupoIdioma con un identificador($id)",
     *   output = "AppBundle\Entity\GruposIdiomas",
     *   statusCodes = {
     *     200 = "Codigo generado cuando la consulta fue correcta",
     *     404 = "Codigo generado cuando la consulta no encontrada registros"
     *   }
     * )
     *
     *
     * @param int $id Identificador del GrupoIdioma
     *
     * @return Response
     *
     * @throws NotFoundHttpException cuando no existe el registro
     */
    public function getGrupoIdiomaAction($id)
    {
        $grupoIdioma = $this->getOr404($id);
        return $grupoIdioma;
    }

    /**
     * Crea una lista GrupoIdioma con el nombre ingresado
     *
     * @ApiDoc(
     *   section = "GrupoIdioma",
     *   description = "Crea una lista GrupoIdioma con el nombre ingresado.",
     *   parameters={
     *      {"name"="horario", "dataType"="string", "required"=true, "description"="Horario"},
     *      {"name"="fechaInicio", "dataType"="DateTime", "required"=true, "description"="Fecha de Inicio"},
     *      {"name"="fechaFin", "dataType"="DateTime", "required"=true, "description"="Fecha de Fin"},
     *      {"name"="diasSemana", "dataType"="string", "required"=true, "description"="Dias de la semana"},
     *      {"name"="institucion", "dataType"="string", "required"=true, "description"="Instituci�n"},
     *      {"name"="profesor", "dataType"="string", "required"=false, "description"="profesor"},
     *      {"name"="idPeriodo", "dataType"="integer", "required"=true, "description"="ID del Periodo"},
     *      {"name"="idIdioma", "dataType"="integer", "required"=true, "description"="ID de Idioma"},
     *      {"name"="idArchivoPrograma", "dataType"="integer", "required"=true, "description"="ID de Archivo de Programa"},
     *      {"name"="idNivel", "dataType"="integer", "required"=true, "description"="ID de Nivel"},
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
    public function postGrupoIdiomaAction(Request $request)
    {
        try {
            $newGrupoIdioma = $this->container->get('app.entity.handler')->post(
                $request->request->all(),
                self::NOMBRE_ENTIDAD
            );
            $routeOptions = array(
                    'id' => $newGrupoIdioma->getId(),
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
     * Actualiza una lista GrupoIdioma existente o Crea una lista GrupoIdioma con la informacion proporcionada.
     *
     * @ApiDoc(
     *   section = "GrupoIdioma",
     *   description = "Actualiza una lista GrupoIdioma existente o Crea una lista GrupoIdioma con la informacion proporcionada.",
     *   parameters={
     *       {"name"="horario", "dataType"="string", "required"=true, "description"="Horario"},
     *      {"name"="fechaInicio", "dataType"="DateTime", "required"=true, "description"="Fecha de Inicio"},
     *      {"name"="fechaFin", "dataType"="DateTime", "required"=true, "description"="Fecha de Fin"},
     *      {"name"="diasSemana", "dataType"="string", "required"=true, "description"="Dias de la semana"},
     *      {"name"="institucion", "dataType"="string", "required"=true, "description"="Instituci�n"},
     *      {"name"="profesor", "dataType"="string", "required"=false, "description"="profesor"},
     *      {"name"="idPeriodo", "dataType"="integer", "required"=true, "description"="ID del Periodo"},
     *      {"name"="idIdioma", "dataType"="integer", "required"=true, "description"="ID de Idioma"},
     *      {"name"="idArchivoPrograma", "dataType"="integer", "required"=true, "description"="ID de Archivo de Programa"},
     *      {"name"="idNivel", "dataType"="integer", "required"=true, "description"="ID de Nivel"},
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
     * @param int     $id      the GrupoIdioma id
     *
     * @return Response
     *
     * @throws NotFoundHttpException when  not exist
     */
    public function putGrupoIdiomaAction(Request $request, $id)
    {
        try {
            if (!($grupoIdioma = $this->container->get('app.entity.handler')->get($id, self::NOMBRE_ENTIDAD))) {
                $statusCode = Codes::HTTP_CREATED;
                $grupoIdioma = $this->container->get('app.entity.handler')->post(
                    $request->request->all(),
                    self::NOMBRE_ENTIDAD
                );
            } else {
                $statusCode = Codes::HTTP_NO_CONTENT;
                $grupoIdioma = $this->container->get('app.entity.handler')->put(
                    $grupoIdioma,
                    $request->request->all(),
                    self::NOMBRE_ENTIDAD
                );
            }
            $routeOptions = array(
                'id' => $grupoIdioma->getId(),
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
     * Actualiza una lista GrupoIdioma existente con la informacion proporcionada.
     *
     * @ApiDoc(
     *   section = "GrupoIdioma",
     *   description = "Actualiza una lista GrupoIdioma existente con la informacion proporcionada.",
     *   parameters={
     *       {"name"="horario", "dataType"="string", "required"=true, "description"="Horario"},
     *      {"name"="fechaInicio", "dataType"="DateTime", "required"=true, "description"="Fecha de Inicio"},
     *      {"name"="fechaFin", "dataType"="DateTime", "required"=true, "description"="Fecha de Fin"},
     *      {"name"="diasSemana", "dataType"="string", "required"=true, "description"="Dias de la semana"},
     *      {"name"="institucion", "dataType"="string", "required"=true, "description"="Instituci�n"},
     *      {"name"="profesor", "dataType"="string", "required"=false, "description"="profesor"},
     *      {"name"="idPeriodo", "dataType"="integer", "required"=true, "description"="ID del Periodo"},
     *      {"name"="idIdioma", "dataType"="integer", "required"=true, "description"="ID de Idioma"},
     *      {"name"="idArchivoPrograma", "dataType"="integer", "required"=true, "description"="ID de Archivo de Programa"},
     *      {"name"="idNivel", "dataType"="integer", "required"=true, "description"="ID de Nivel"},
     *   },
     *   statusCodes = {
     *     204 = "Codigo generado cuando la consulta actualiza un Registro",
     *     400 = "Codigo generado cuando la consulta responde con errores."
     *   }
     * )
     *
     *
     * @param Request $request the request object
     * @param int     $id      the GrupoIdioma id
     *
     * @return Response
     *
     * @throws NotFoundHttpException when GrupoIdioma not exist
     */
    public function patchGrupoIdiomaAction(Request $request, $id)
    {
        try {
            $grupoIdioma = $this->container->get('app.entity.handler')->patch(
                $this->getOr404($id),
                $request->request->all(),
                self::NOMBRE_ENTIDAD
            );
            $routeOptions = array(
                'id' => $grupoIdioma->getId(),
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
     * Elimina una lista GrupoIdioma existente.
     *
     * @ApiDoc(
     *   section = "GrupoIdioma",
     *   description = "Elimina una lista GrupoIdioma existente",
     *   statusCodes = {
     *     204 = "Codigo generado cuando la consulta actualiza un Registro",
     *     400 = "Codigo generado cuando la consulta responde con errores."
     *   }
     * )
     *
     *
     * @param int     $id      the GrupoIdioma id
     *
     * @return Response
     *
     * @throws NotFoundHttpException when GrupoIdioma not exist
     */
    public function deleteGrupoIdiomaAction($id)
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
     * Busca un registro GrupoIdioma o lanza una excepci�n 404.
     *
     * @param mixed $id
     *
     * @return GrupoIdioma
     *
     * @throws NotFoundHttpException
     */
    protected function getOr404($id)
    {
        if (!($grupoIdioma = $this->container->get('app.entity.handler')->get($id, self::NOMBRE_ENTIDAD))) {
            throw new NotFoundHttpException(sprintf('El recurso \'%s\' no fue encontrado.',$id));
        }
        return $grupoIdioma;
    }

    /**
     *
     * Obtiene el pdf del acta del GrupoIdioma un identificador($id)
     *
     * @ApiDoc(
     *   section = "GrupoIdioma",
     *   description = "Obtiene un registro de un registro GrupoIdioma con un identificador($id)",
     *   statusCodes = {
     *     200 = "Codigo generado cuando la consulta fue correcta",
     *     404 = "Codigo generado cuando la consulta no encontrada registros"
     *   }
     * )
     *
     *
     * @param int $id Identificador del GrupoIdioma
     *
     * @return Response
     *
     * @throws NotFoundHttpException cuando no existe el registro
     */
    public function getGrupoIdiomaActaPdfAction($id,Request $request)
    {
        $resultadoPDF = '';
        $estudianteGrupo = $this->getOr404($id);
        if($estudianteGrupo){
            $urlBaseExport = $this->getUrlBaseUrlEntidad($request->getUri());
            $currentUrl = str_replace(strtolower(self::NOMBRE_ENTIDAD), 'exportarentidad', $urlBaseExport);
            $idEstudianteGrupo = '&id=' . $id;
            $entidad = '&entidad=' . self::NOMBRE_ENTIDAD;
            $token = '&ticket='.Ticket::generarExportar($request->getClientIp(),self::NOMBRE_ENTIDAD);
            $resultadoPDF = $currentUrl . 'exportarentidad=PDF' . $idEstudianteGrupo. $entidad . $token;

        }

        return $resultadoPDF;
    }

    public function exportPDF($listaElementos, $request){
        $html = $this->renderView(
            'formatos/grupo_idioma.html.twig',
            array(
                'gruposIdiomas' => $listaElementos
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
        
        $drawingobject->setPath('./img/formatos/logo.png');
        $drawingobject->setCoordinates('A1');
        $drawingobject->setWorksheet($activeSheet);
        
        $activeSheet->setCellValue('B1', 'Lista de grupo de idiomas');
        $activeSheet->getStyle('B1')->applyFromArray($styleEncabezado); 
        
        $i = 4;
        $activeSheet->getStyle('A'.$i.':J'.$i)->applyFromArray($styleHead);
        $activeSheet->setCellValue('A'.$i, 'Horario');
        $activeSheet->setCellValue('B'.$i, 'Fecha inicio');
        $activeSheet->setCellValue('C'.$i, 'Fecha fin');
        $activeSheet->setCellValue('D'.$i, 'Días de semana');
        $activeSheet->setCellValue('E'.$i, 'Institución');
        $activeSheet->setCellValue('F'.$i, 'Período escolar');
        $activeSheet->setCellValue('G'.$i, 'Idioma');
        $activeSheet->setCellValue('H'.$i, 'Archivo del programa');
        $activeSheet->setCellValue('I'.$i, 'Nivel');
        $activeSheet->setCellValue('J'.$i, 'Profesor');

        $i++;
        foreach ($listaElementos as $elemento) {
            $activeSheet->setCellValue('A'.$i, $elemento->getHorario());
            $activeSheet->setCellValue('B'.$i, $elemento->getFechaInicio()->format('Y-m-d'));
            $activeSheet->setCellValue('C'.$i, $elemento->getFechaFin()->format('Y-m-d'));
            $activeSheet->setCellValue('D'.$i, $elemento->getDiasSemana());
            $activeSheet->setCellValue('E'.$i, $elemento->getInstitucion());
            $activeSheet->setCellValue('F'.$i, ($elemento->getIdPeriodo()) ? $elemento->getIdPeriodo()->getAnio().' - '.$elemento->getIdPeriodo()->getPeriodo() : '');
            $activeSheet->setCellValue('G'.$i, ($elemento->getIdIdioma()) ? $elemento->getIdIdioma()->getDescripcion() : '');
            $activeSheet->setCellValue('H'.$i, ($elemento->getIdArchivoPrograma()) ? $elemento->getIdArchivoPrograma()->getNombre() : '');
            $activeSheet->setCellValue('I'.$i, ($elemento->getIdNivel()) ? $elemento->getIdNivel()->getValor() : '');
            $activeSheet->setCellValue('J'.$i, ($elemento->getProfesor()) ? $elemento->getProfesor() : '');
            $i++;
        }

        for($col = 'A'; $col !== 'K'; $col++) {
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

    public function exportEntityPDF($grupoIdioma, $request){
        $exportarAPDF = 'PDF';
        $exportarArray = explode('api/v1', $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']);
        //EstudiantesMateria
        $urlBaseExport = $exportarArray[0] . 'api/v1/listaestudiantesgrupoidioma';
        $parametros='idGrupoIdioma.id~'.$grupoIdioma->getId().':IGUAL';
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
        $estudiantes = $this->container->get('app.entity.handler')
            ->all(self::ENTIDAD_ESTUDIANTE_IDIOMA,$urlBaseExport, 0, 0, $criterios, 0, $request->getClientIp(), array(), $exportarAPDF);

        //Puestos
        $urlBaseExport = $exportarArray[0] . 'api/v1/puestos';
        $parametros='idPuesto.id~1:IGUAL,idPuesto.id~4:IGUAL;OR';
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
        $puestos = $this->container->get('app.entity.handler')
            ->all(self::ENTIDAD_PUESTOS,$urlBaseExport, 0, 0, $criterios, 0, $request->getClientIp(), array(), $exportarAPDF);
        $director = null;
        $secretaria = null;
        foreach ($puestos['lista'] as $puesto) {
            if ($puesto->getIdPuesto() && $puesto->getIdUsuario()) {
                if ($puesto->getIdPuesto()->getId() == 1) {
                    $director = $puesto->getIdUsuario();
                }
                if ($puesto->getIdPuesto()->getId() == 4) {
                    $secretaria = $puesto->getIdUsuario();
                }
            }
        }
        $pathFirmaDirector = null;
        if ($director)
            if ($director->getIdFirma()) {
                $pathFirmaDirector = $this->container->get('app.entityfile.handler')->getPath(
                    $director->getIdFirma());
                if (!file_exists($pathFirmaDirector)) {
                    $pathFirmaDirector = null;
                }
            }
        $pathFirmaSecretaria = null;
        if ($secretaria)
            if ($secretaria->getIdFirma()) {
                $pathFirmaSecretaria = $this->container->get('app.entityfile.handler')->getPath(
                    $secretaria->getIdUsuario()->getIdFirma());
                if (!file_exists($pathFirmaSecretaria)) {
                    $pathFirmaSecretaria = null;
                }
            }
          //  $dateTimeZone = new DateTimeZone('');
            $fechaFormato = date_create();
            $fechaFormato = $fechaFormato->format('d-m-Y');

            $listaEstudiante = [];
            foreach ($estudiantes['lista'] as $estudiante) {
                if($estudiante->getIdEstudiante()){
                    $datosPersonales = $estudiante->getIdEstudiante()->getIdDatosPersonales();
                    $arrayEstudiante = [];
                    $arrayEstudiante['calificacion'] = $estudiante->getCalificacion();
                    $arrayEstudiante['calificacionConLetra'] = empty($estudiante->getCalificacion()) ? null : $this->getCalificacionConLetra($estudiante->getCalificacion());
                    $listaEstudiante[$datosPersonales->getPrimerApellido().' '.$datosPersonales->getSegundoApellido().' '.$datosPersonales->getNombre()] = $arrayEstudiante;
                }
            }
            ksort($listaEstudiante);

            $orientacion = 'P';
            $width = 180;
            $imprimirTitulo = true;
            $alumnosPorPagina = 20;
            $listaEstudiante = array_chunk($listaEstudiante, $alumnosPorPagina, true);
            
            $arrayIndex = 1;

            $pdf_filename = tempnam(sys_get_temp_dir(), "pdf");
            $pdf = new TCPDF('L', 'mm', 'Letter', true, 'UTF-8', false);
            $pdf->SetFillColor(255, 255, 200);


            $pdf->setCreator('COLSAN');
            $pdf->setPrintHeader(false);
            $pdf->setPrintFooter(false);
            $pdf->SetMargins(PDF_MARGIN_LEFT, PDF_MARGIN_TOP, PDF_MARGIN_RIGHT);
            $pdf->SetAutoPageBreak(false, PDF_MARGIN_BOTTOM);
            

            foreach ($listaEstudiante as $arrayEstudiante) {
                $html = $this->renderView(
                'formatos/acta_calificaciones_idioma.html.twig',
                array(
                    'grupoIdioma' => $grupoIdioma,
                    'estudiantes' => $arrayEstudiante,
                    'director' => $director,
                    'firmaDirector' => $pathFirmaDirector,
                    'secretaria' => $secretaria,
                    'firmaSecretaria' => $pathFirmaSecretaria,
                    'fechaFormato' => $fechaFormato,
                    'imprimirTitulo' => $imprimirTitulo,
                    'arrayIndex' => $arrayIndex
                )
            );

            $htmlFirmas = $this->renderView(
                'formatos/acta_calificaciones_idioma_footerfirmas.html.twig',
                array(
                    'grupoIdioma' => $grupoIdioma,
                    'estudiantes' => $arrayEstudiante,
                    'director' => $director,
                    'firmaDirector' => $pathFirmaDirector,
                    'secretaria' => $secretaria,
                    'firmaSecretaria' => $pathFirmaSecretaria,
                    'fechaFormato' => $fechaFormato,
                    'imprimirTitulo' => $imprimirTitulo,
                    'arrayIndex' => $arrayIndex
                )
            );

            $pdf->AddPage($orientacion,'Letter');
            $fontname = 'helvetica'; //georgia
            $pdf->SetFont($fontname, '', 12);
            $pdf->writeHTMLCell($w = $width, $h = 0, $x = '', $y = 10, $html, $border = 0, $ln = 0, $fill = 0, $reseth = false, $align = '', $autopadding = true);
            $pdf->writeHTMLCell($w = $width, $h = 0, $x = '', $y = -120, $htmlFirmas, $border = 0, $ln = 0, $fill = 0, $reseth = false, $align = '', $autopadding = true);
            $pdf->SetFont($fontname, '', 8);
            $pdf->Text(15, 270, "NOTA: Las calificaciones se registran con base en la escala autorizada, de 0 a 100 y la calificación mínima aprobatoria es de 80.");
            $pdf->Text(15, 273, "Esta acta no es válida si presenta borraduras o enmendaduras.");
            $imprimirTitulo = false;
            $arrayIndex += $alumnosPorPagina ;

            }   

        $pdf->Output(str_replace('.tmp','.pdf',$pdf_filename),'FI');

        $response = new BinaryFileResponse(str_replace('.tmp','.pdf',$pdf_filename));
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

   
}

