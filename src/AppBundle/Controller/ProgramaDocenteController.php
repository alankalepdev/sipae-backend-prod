<?php
namespace AppBundle\Controller;

use AppBundle\Entity\ProgramaDocente;
use AppBundle\Entity\ViewModel\ProgramaDocente\SelectProgramaDocenteActivoView;
use AppBundle\Entity\ViewModel\Shared\SelectView;
use AppBundle\Exception\InvalidFormException;
use AppBundle\Exception\BaseDatosException;

use FOS\RestBundle\Controller\Annotations\Get;
use FOS\RestBundle\Controller\FOSRestController;
use FOS\RestBundle\Controller\Annotations;
use FOS\RestBundle\Util\Codes;

use Nelmio\ApiDocBundle\Annotation\ApiDoc;

use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\ResponseHeaderBag;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\Serializer\Encoder\JsonEncoder;
use Symfony\Component\Serializer\Encoder\XmlEncoder;
use Symfony\Component\Serializer\Normalizer\ObjectNormalizer;
use Symfony\Component\Serializer\Serializer;
use \TCPDF;

class ProgramaDocenteController extends FOSRestController
{
    const NOMBRE_ENTIDAD = 'ProgramaDocente';

    /**
     * @Get("/programadocente/select")
     * @return Response
     */
    public function getProgramaDocenteSelectAction(){
        $em = $this->getDoctrine()->getEntityManager();
        $programasDocentes = $em->getRepository('AppBundle:ProgramaDocente')->findAll();
        $programasDocentesSelect = array();
        foreach ($programasDocentes as &$programaDocente) {
            $programaDocenteSelect = new SelectView();
            $programaDocenteSelect->setId($programaDocente->getId());
            $programaDocenteSelect->setDescripcion($programaDocente->getDescripcion());
            array_push($programasDocentesSelect, $programaDocenteSelect);
        }

        $encoders = array(new XmlEncoder(), new JsonEncoder());
        $normalizers = array(new ObjectNormalizer());

        $serializer = new Serializer($normalizers, $encoders);
        $serializedEntity = $serializer->serialize($programasDocentesSelect, 'json');
        return new Response($serializedEntity);
    }

    /**
     * @Get("/programadocente/select/activos")
     * @return Response
     */
    public function getProgramaDocenteSelectActivosAction(){
        $em = $this->getDoctrine()->getEntityManager();
        // 1007 id del catalogo de estatus solo activos
        $programasDocentes = $em->getRepository('AppBundle:ProgramaDocente')->findBy(
            array('idEstatus'=> 1007)
        );

        $programasDocentesSelect = array();
        foreach ($programasDocentes as &$programaDocente) {
            $programaDocenteSelect = new SelectView();
            $programaDocenteSelect->setId($programaDocente->getId());
            $programaDocenteSelect->setDescripcion($programaDocente->getDescripcion());
            array_push($programasDocentesSelect, $programaDocenteSelect);
        }

        $encoders = array(new XmlEncoder(), new JsonEncoder());
        $normalizers = array(new ObjectNormalizer());

        $serializer = new Serializer($normalizers, $encoders);
        $serializedEntity = $serializer->serialize($programasDocentesSelect, 'json');
        return new Response($serializedEntity);
    }

    /**
     * @Get("/programadocente/select/usuario")
     * @return Response
     */
    public function getProgramaDocenteSelectUsuarioAction(){
        $user = $this->getUser();
        $em = $this->getDoctrine()->getEntityManager();
        $programasDocentes = $em->getRepository('AppBundle:ProgramaDocente')->getByUsuario($user->getId());
        $programasDocentesSelect = array();
        foreach ($programasDocentes as &$programaDocente) {
            $programaDocenteSelect = new SelectView();
            $programaDocenteSelect->setId($programaDocente->getId());
            $programaDocenteSelect->setDescripcion($programaDocente->getDescripcion());
            array_push($programasDocentesSelect, $programaDocenteSelect);
        }

        $encoders = array(new XmlEncoder(), new JsonEncoder());
        $normalizers = array(new ObjectNormalizer());

        $serializer = new Serializer($normalizers, $encoders);
        $serializedEntity = $serializer->serialize($programasDocentesSelect, 'json');
        return new Response($serializedEntity);
    }
    /**
     * Lista de registros de ProgramaDocente.
     *
     * @ApiDoc(
     *   section = "ProgramaDocente",
     *   description = "Lista de registros de ProgramaDocente.",
     *   statusCodes = {
     *     200 = "Codigo generado cuando la consulta fue correcta",
     *   }
     * )
     *
     * @Annotations\QueryParam(name="pagina", requirements="d+", nullable=true, description="Pagina desde la cual comienza la lista de ProgramaDocente")
     * @Annotations\QueryParam(name="limit", requirements="d+", nullable=true, description="Cuantos registros debe regresar por pagina")
     * @Annotations\QueryParam(name="criterios", nullable=true, description="Criterios de busqueda(campo~valor:IGUAL,campo2~valor:LIKE)")
     * @Annotations\QueryParam(name="ordenamiento", nullable=true, description="Criterios de ordenamiento(campo:ASC,campo2:DESC)")
     *
     * @param Request $request      the request object
     *
     * @return array
     */
    public function getProgramasDocentesAction(Request $request)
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
     * Obtiene un registro de un registro ProgramaDocente con un identificador($id)
     *
     * @ApiDoc(
     *   section = "ProgramaDocente",
     *   description = "Obtiene un registro de un registro ProgramaDocente con un identificador($id)",
     *   output = "AppBundle\Entity\ProgramaDocente",
     *   statusCodes = {
     *     200 = "Codigo generado cuando la consulta fue correcta",
     *     404 = "Codigo generado cuando la consulta no encontrada registros"
     *   }
     * )
     *
     *
     * @param int $id Identificador del ProgramaDocente
     *
     * @return Response
     *
     * @throws NotFoundHttpException cuando no existe el registro
     */
    public function getProgramaDocenteAction($id)
    {
        $convenio = $this->getOr404($id);
        return $convenio;
    }

    /**
     * Crea un nuevo registro ProgramaDocente.
     *
     * @ApiDoc(
     *   section = "ProgramaDocente",
     *   description = "Crea un nuevo registro ProgramaDocente.",
     *   parameters={
     *      {"name"="abreviatura", "dataType"="string", "required"=true, "description"="abreviatura del Programa Docente"},
     *      {"name"="nomenclatura", "dataType"="string", "required"=true, "description"="nomenclatura del Programa Docente"},
     *      {"name"="descripcion", "dataType"="string", "required"=true, "description"="descripcion del Programa Docente"},
     *      {"name"="consecutivo", "dataType"="string", "required"=true, "description"="consecutivo del Programa Docente"},
     *      {"name"="claveDgp", "dataType"="string", "required"=true, "description"="claveDgp del Programa Docente"},
     *      {"name"="mesAnioPrimerPeriodo", "dataType"="DateTime", "required"=true, "description"="mesAnioPrimerPeriodo del ProgramaDocente"},
     *      {"name"="campus", "dataType"="string", "required"=true, "description"="campus del Programa Docente"},
     *      {"name"="modalidad", "dataType"="string", "required"=true, "description"="modalidad del Programa Docente"},
     *      {"name"="numeroRegistroSege", "dataType"="string", "required"=true, "description"="numeroRegistroSege del Programa Docente"},
     *      {"name"="fechaRegistroPnpc", "dataType"="DateTime", "required"=true, "description"="fechaRegistroPnpc del Programa Docente"},
     *      {"name"="numeroReferenciaPnpc", "dataType"="string", "required"=true, "description"="numeroReferenciaPnpc del Programa Docente"},
     *      {"name"="requierePago", "dataType"="boolean", "required"=true, "description"="requiere Pago del Programa Docente"},
     *      {"name"="colorRgb", "dataType"="string", "required"=true, "description"="colorRgb del Programa Docente"},
     *      {"name"="idArchivoCredencialFrontal", "dataType"="integer", "required"=true, "description"="idArchivoCredencialFrontal del ProgramaDocente"},
     *      {"name"="idArchivoCredencialReversa", "dataType"="integer", "required"=true, "description"="idArchivoCredencialReversa del ProgramaDocente"},
     *      {"name"="idNivelEstudios", "dataType"="integer", "required"=true, "description"="idNivelEstudios del ProgramaDocente"},
     *      {"name"="idEstatus", "dataType"="integer", "required"=true, "description"="idEstatus del ProgramaDocente"},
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
    public function postProgramaDocenteAction(Request $request)
    {
        try {
            $newProgramaDocente = $this->container->get('app.entity.handler')->post(
                $request->request->all(),
                self::NOMBRE_ENTIDAD
            );
            $routeOptions = array(
                    'id' => $newProgramaDocente->getId(),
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
     * Actualiza una registro de ProgramaDocente existente o Crea un nuevo registro de ProgramaDocente.
     *
     * @ApiDoc(
     *   section = "ProgramaDocente",
     *   description = "Actualiza una registro de ProgramaDocente existente o Crea un nuevo registro de ProgramaDocente.",
     *    parameters={
     *      {"name"="abreviatura", "dataType"="string", "required"=true, "description"="abreviatura del Programa Docente"},
     *      {"name"="nomenclatura", "dataType"="string", "required"=true, "description"="nomenclatura del Programa Docente"},
     *      {"name"="descripcion", "dataType"="string", "required"=true, "description"="descripcion del Programa Docente"},
     *      {"name"="consecutivo", "dataType"="string", "required"=true, "description"="consecutivo del Programa Docente"},
     *      {"name"="claveDgp", "dataType"="string", "required"=true, "description"="claveDgp del Programa Docente"},
     *      {"name"="mesAnioPrimerPeriodo", "dataType"="DateTime", "required"=true, "description"="mesAnioPrimerPeriodo del ProgramaDocente"},
     *      {"name"="campus", "dataType"="string", "required"=true, "description"="campus del Programa Docente"},
     *      {"name"="modalidad", "dataType"="string", "required"=true, "description"="modalidad del Programa Docente"},
     *      {"name"="numeroRegistroSege", "dataType"="string", "required"=true, "description"="numeroRegistroSege del Programa Docente"},
     *      {"name"="fechaRegistroPnpc", "dataType"="DateTime", "required"=true, "description"="fechaRegistroPnpc del Programa Docente"},
     *      {"name"="numeroReferenciaPnpc", "dataType"="string", "required"=true, "description"="numeroReferenciaPnpc del Programa Docente"},
     *      {"name"="requierePago", "dataType"="boolean", "required"=true, "description"="requiere Pago del Programa Docente"},
     *      {"name"="colorRgb", "dataType"="string", "required"=true, "description"="colorRgb del Programa Docente"},
     *      {"name"="idArchivoCredencialFrontal", "dataType"="integer", "required"=true, "description"="idArchivoCredencialFrontal del ProgramaDocente"},
     *      {"name"="idArchivoCredencialReversa", "dataType"="integer", "required"=true, "description"="idArchivoCredencialReversa del ProgramaDocente"},
     *      {"name"="idNivelEstudios", "dataType"="integer", "required"=true, "description"="idNivelEstudios del ProgramaDocente"},
     *      {"name"="idEstatus", "dataType"="integer", "required"=true, "description"="idEstatus del ProgramaDocente"},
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
     * @param int     $id      the ProgramaDocente id
     *
     * @return Response
     *
     * @throws NotFoundHttpException when  not exist
     */
    public function putProgramaDocenteAction(Request $request, $id)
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
     * Actualiza un registro de ProgramaDocente existente.
     *
     * @ApiDoc(
     *   section = "ProgramaDocente",
     *   description = "Actualiza un registro de ProgramaDocente existente.",
     *    parameters={
     *      {"name"="abreviatura", "dataType"="string", "required"=true, "description"="abreviatura del Programa Docente"},
     *      {"name"="nomenclatura", "dataType"="string", "required"=true, "description"="nomenclatura del Programa Docente"},
     *      {"name"="descripcion", "dataType"="string", "required"=true, "description"="descripcion del Programa Docente"},
     *      {"name"="consecutivo", "dataType"="string", "required"=true, "description"="consecutivo del Programa Docente"},
     *      {"name"="claveDgp", "dataType"="string", "required"=true, "description"="claveDgp del Programa Docente"},
     *      {"name"="mesAnioPrimerPeriodo", "dataType"="DateTime", "required"=true, "description"="mesAnioPrimerPeriodo del ProgramaDocente"},
     *      {"name"="campus", "dataType"="string", "required"=true, "description"="campus del Programa Docente"},
     *      {"name"="modalidad", "dataType"="string", "required"=true, "description"="modalidad del Programa Docente"},
     *      {"name"="numeroRegistroSege", "dataType"="string", "required"=true, "description"="numeroRegistroSege del Programa Docente"},
     *      {"name"="fechaRegistroPnpc", "dataType"="DateTime", "required"=true, "description"="fechaRegistroPnpc del Programa Docente"},
     *      {"name"="numeroReferenciaPnpc", "dataType"="string", "required"=true, "description"="numeroReferenciaPnpc del Programa Docente"},
     *      {"name"="requierePago", "dataType"="boolean", "required"=true, "description"="requiere Pago del Programa Docente"},
     *      {"name"="colorRgb", "dataType"="string", "required"=true, "description"="colorRgb del Programa Docente"},
     *      {"name"="idNivelEstudios", "dataType"="integer", "required"=true, "description"="idNivelEstudios del ProgramaDocente"},
     *      {"name"="idArchivoCredencialFrontal", "dataType"="integer", "required"=true, "description"="idArchivoCredencialFrontal del ProgramaDocente"},
     *      {"name"="idArchivoCredencialReversa", "dataType"="integer", "required"=true, "description"="idArchivoCredencialReversa del ProgramaDocente"},
     *      {"name"="idEstatus", "dataType"="integer", "required"=true, "description"="idEstatus del ProgramaDocente"},
     *   },
     *   statusCodes = {
     *     204 = "Codigo generado cuando la consulta actualiza un Registro",
     *     400 = "Codigo generado cuando la consulta responde con errores."
     *   }
     * )
     *
     *
     * @param Request $request the request object
     * @param int     $id      the ProgramaDocente id
     *
     * @return Response
     *
     * @throws NotFoundHttpException when ProgramaDocente not exist
     */
    public function patchProgramaDocenteAction(Request $request, $id)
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
     * Elimina un registro de ProgramaDocente existente.
     *
     * @ApiDoc(
     *   section = "ProgramaDocente",
     *   description = "Elimina un registro de ProgramaDocente existente.",
     *   statusCodes = {
     *     204 = "Codigo generado cuando la consulta actualiza un Registro",
     *     400 = "Codigo generado cuando la consulta responde con errores."
     *   }
     * )
     *
     *
     * @param int     $id      the ProgramaDocente id
     *
     * @return Response
     *
     * @throws NotFoundHttpException when ProgramaDocente not exist
     */
    public function deleteProgramaDocenteAction($id)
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
     * Busca un registro de ProgramaDocente o lanza una excepci�n 404.
     *
     * @param mixed $id
     *
     * @return ProgramaDocente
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
        
        for($col = 'B'; $col !== 'R'; $col++) {
            $activeSheet->getColumnDimension($col)->setAutoSize(true);
        }
        
        $drawingobject->setPath('./img/formatos/logo.png');
        $drawingobject->setCoordinates('A1');
        $drawingobject->setWorksheet($activeSheet);
        
        $activeSheet->setCellValue('B1', 'Lista de programa docente');
        $activeSheet->getStyle('B1')->applyFromArray($styleEncabezado);        

        $i = 4;
        $activeSheet->getStyle('A'.$i.':Q'.$i)->applyFromArray($styleHead);
        $activeSheet->setCellValue('A'.$i, 'Abreviatura');
        $activeSheet->setCellValue('B'.$i, 'Nomenclatura');
        $activeSheet->setCellValue('C'.$i, 'Descripción');
        $activeSheet->setCellValue('D'.$i, 'Concecutivo');
        $activeSheet->setCellValue('E'.$i, 'Clave Dgp');
        $activeSheet->setCellValue('F'.$i, 'Mes-año de primer periodo');
        $activeSheet->setCellValue('G'.$i, 'Campus');
        $activeSheet->setCellValue('H'.$i, 'Modalidad');
        $activeSheet->setCellValue('I'.$i, 'Número registro Sege');
        $activeSheet->setCellValue('J'.$i, 'Fecha registro Pnpc');
        $activeSheet->setCellValue('K'.$i, 'Número referencia Pnpc');
        $activeSheet->setCellValue('L'.$i, 'Requiere pago');
        $activeSheet->setCellValue('M'.$i, 'colorRgb');
        $activeSheet->setCellValue('N'.$i, 'Nivel');
        $activeSheet->setCellValue('O'.$i, 'Año de primer período');
        $activeSheet->setCellValue('P'.$i, 'Última actualización');
        $activeSheet->setCellValue('Q'.$i, 'Estatus');

        $i++;
        foreach ($listaElementos as $elemento) 
        {
            $activeSheet->setCellValue('A'.$i, $elemento->getAbreviatura());
            $activeSheet->setCellValue('B'.$i, $elemento->getNomenclatura());
            $activeSheet->setCellValue('C'.$i, $elemento->getDescripcion());
            $activeSheet->setCellValue('D'.$i, $elemento->getConsecutivo());
            $activeSheet->setCellValue('E'.$i, $elemento->getClaveDgp());
            $activeSheet->setCellValue('F'.$i, $elemento->getMesAnioPrimerPeriodo()->format('m-Y'));
            $activeSheet->setCellValue('G'.$i, $elemento->getCampus());
            $activeSheet->setCellValue('H'.$i, $elemento->getModalidad());
            $activeSheet->setCellValue('I'.$i, $elemento->getNumeroregistroSege());
            $activeSheet->setCellValue('J'.$i, $elemento->getFecharegistroPnpc()->format('d-m-Y'));
            $activeSheet->setCellValue('K'.$i, $elemento->getNumeroReferenciaPnpc());
            $activeSheet->setCellValue('L'.$i, $elemento->getRequierePago()? 'Si' : 'No' );
            $activeSheet->setCellValue('M'.$i, $elemento->getcolorRgb());
            $activeSheet->setCellValue('N'.$i, ($elemento->getIdNivelEstudios()) ? $elemento->getIdNivelEstudios()->getDescripcion() : '');
            $activeSheet->setCellValue('O'.$i, $elemento->getMesAnioPrimerPeriodo()->format('d-m-Y'));
            $activeSheet->setCellValue('P'.$i, $elemento->getUltimaActualizacion()->format('d-m-Y'));
            $activeSheet->setCellValue('Q'.$i, ($elemento->getIdEstatus()) ? $elemento->getIdEstatus()->getValor() : '');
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

    public function exportPDF($listaElementos, $request){

        $html = $this->renderView(
            'formatos/programa-docente.html.twig',
            array(
                'programasDocentes' => $listaElementos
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

