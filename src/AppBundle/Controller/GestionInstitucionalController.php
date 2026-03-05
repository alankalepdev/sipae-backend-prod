<?php
/**
 * Created by Joe Third.
 * User: joe
 * Date: 29/03/2016
 * Time: 11:29 AM
 */

namespace AppBundle\Controller;

use AppBundle\Entity\GestionInstitucional;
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

class GestionInstitucionalController extends FOSRestController
{
    const NOMBRE_ENTIDAD = 'GestionInstitucional';
    /**
     * Lista todas las listas GestionInstitucional.
     *
     * @ApiDoc(
     *   section = "GestionInstitucional",
     *   description = "Lista todas las listas GestionInstitucional.",
     *   statusCodes = {
     *     200 = "Codigo generado cuando la consulta fue correcta",
     *   }
     * )
     *
     * @Annotations\QueryParam(name="pagina", requirements="d+", nullable=true, description="Pagina desde la cual comienza la lista de GestionInstitucional")
     * @Annotations\QueryParam(name="limit", requirements="d+", nullable=true, description="Cuantos registros debe regresar por pagina")
     * @Annotations\QueryParam(name="criterios", nullable=true, description="Criterios de busqueda(campo~valor:IGUAL,campo2~valor:LIKE)")
     * @Annotations\QueryParam(name="ordenamiento", nullable=true, description="Criterios de ordenamiento(campo:ASC,campo2:DESC)")
     *
     * @param Request $request      the request object
     *
     * @return array
     */
    public function getGestionesInstitucionalesAction(Request $request)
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
     * Obtiene un registro de un GestionInstitucional,
     *
     * @ApiDoc(
     *   section = "GestionInstitucional",
     *   description = "Obtiene un registro de un registro GestionInstitucional con un identificador($id)",
     *   output = "AppBundle\Entity\GestionInstitucional",
     *   statusCodes = {
     *     200 = "Codigo generado cuando la consulta fue correcta",
     *     404 = "Codigo generado cuando la consulta no encontrada registros"
     *   }
     * )
     *
     *
     * @param int $id Identificador del GestionInstitucional
     *
     * @return Response
     *
     * @throws NotFoundHttpException cuando no existe el registro
     */
    public function getGestionInstitucionalAction($id)
    {
        $gestionInstitucional = $this->getOr404($id);
        return $gestionInstitucional;
    }

    /**
     * Crea una lista GestionInstitucional con el nombre ingresado
     *
     * @ApiDoc(
     *   section = "GestionInstitucional",
     *   description = "Crea una lista GestionInstitucional con el nombre ingresado.",
     *   parameters={
     *      {"name"="tramite", "dataType"="string", "required"=true, "description"="Tramite de Gestion Institucional"},
     *      {"name"="descripcion", "dataType"="string", "required"=true, "description"="Descripcion de Gestion Institucional"},
     *      {"name"="fechaRegistro", "dataType"="DateTime", "required"=true, "description"="Fecha de Registro de Gestion Institucional"},
     *      {"name"="fechaResolucionDictamen", "dataType"="DateTime", "required"=true, "description"="Fecha de Resolucion de Dictamen"},
     *      {"name"="vigencia", "dataType"="string", "required"=true, "description"="Vigencia de Gestion Institucional"},
     *      {"name"="idPromocion", "dataType"="integer", "required"=true, "description"="ID de Promocion"},
     *      {"name"="idProgramaDocente", "dataType"="integer", "required"=true, "description"="ID del Programa Docente"},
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
    public function postGestionInstitucionalAction(Request $request)
    {
        try {
            $newGestionInstitucional = $this->container->get('app.entity.handler')->post(
                $request->request->all(),
                self::NOMBRE_ENTIDAD
            );
            $routeOptions = array(
                    'id' => $newGestionInstitucional->getId(),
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
     * Actualiza una lista GestionInstitucional existente o Crea una lista GestionInstitucional con la informacion proporcionada.
     *
     * @ApiDoc(
     *   section = "GestionInstitucional",
     *   description = "Actualiza una lista GestionInstitucional existente o Crea una lista GestionInstitucional con la informacion proporcionada.",
     *   parameters={
     *      {"name"="tramite", "dataType"="string", "required"=true, "description"="Tramite de Gestion Institucional"},
     *      {"name"="descripcion", "dataType"="string", "required"=true, "description"="Descripcion de Gestion Institucional"},
     *      {"name"="fechaRegistro", "dataType"="DateTime", "required"=true, "description"="Fecha de Registro de Gestion Institucional"},
     *      {"name"="fechaResolucionDictamen", "dataType"="DateTime", "required"=true, "description"="Fecha de Resolucion de Dictamen"},
     *      {"name"="vigencia", "dataType"="string", "required"=true, "description"="Vigencia de Gestion Institucional"},
     *      {"name"="idPromocion", "dataType"="integer", "required"=true, "description"="ID de Promocion"},
     *      {"name"="idProgramaDocente", "dataType"="integer", "required"=true, "description"="ID del Programa Docente"},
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
     * @param int     $id      the GestionInstitucional id
     *
     * @return Response
     *
     * @throws NotFoundHttpException when  not exist
     */
    public function putGestionInstitucionalAction(Request $request, $id)
    {
        try {
            if (!($gestionInstitucional = $this->container->get('app.entity.handler')->get($id, self::NOMBRE_ENTIDAD))) {
                $statusCode = Codes::HTTP_CREATED;
                $gestionInstitucional = $this->container->get('app.entity.handler')->post(
                    $request->request->all(),
                    self::NOMBRE_ENTIDAD
                );
            } else {
                $statusCode = Codes::HTTP_NO_CONTENT;
                $gestionInstitucional = $this->container->get('app.entity.handler')->put(
                    $gestionInstitucional,
                    $request->request->all(),
                    self::NOMBRE_ENTIDAD
                );
            }
            $routeOptions = array(
                'id' => $gestionInstitucional->getId(),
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
     * Actualiza una lista GestionInstitucional existente con la informacion proporcionada.
     *
     * @ApiDoc(
     *   section = "GestionInstitucional",
     *   description = "Actualiza una lista GestionInstitucional existente con la informacion proporcionada.",
     *   parameters={
     *      {"name"="tramite", "dataType"="string", "required"=true, "description"="Tramite de Gestion Institucional"},
     *      {"name"="descripcion", "dataType"="string", "required"=true, "description"="Descripcion de Gestion Institucional"},
     *      {"name"="fechaRegistro", "dataType"="DateTime", "required"=true, "description"="Fecha de Registro de Gestion Institucional"},
     *      {"name"="fechaResolucionDictamen", "dataType"="DateTime", "required"=true, "description"="Fecha de Resolucion de Dictamen"},
     *      {"name"="vigencia", "dataType"="string", "required"=true, "description"="Vigencia de Gestion Institucional"},
     *      {"name"="idPromocion", "dataType"="integer", "required"=true, "description"="ID de Promocion"},
     *      {"name"="idProgramaDocente", "dataType"="integer", "required"=true, "description"="ID del Programa Docente"},
     *   },
     *   statusCodes = {
     *     204 = "Codigo generado cuando la consulta actualiza un Registro",
     *     400 = "Codigo generado cuando la consulta responde con errores."
     *   }
     * )
     *
     *
     * @param Request $request the request object
     * @param int     $id      the GestionInstitucional id
     *
     * @return Response
     *
     * @throws NotFoundHttpException when GestionInstitucional not exist
     */
    public function patchGestionInstitucionalAction(Request $request, $id)
    {
        try {
            $gestionInstitucional = $this->container->get('app.entity.handler')->patch(
                $this->getOr404($id),
                $request->request->all(),
                self::NOMBRE_ENTIDAD
            );
            $routeOptions = array(
                'id' => $gestionInstitucional->getId(),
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
     * Elimina una lista GestionInstitucional existente.
     *
     * @ApiDoc(
     *   section = "GestionInstitucional",
     *   description = "Elimina una lista GestionInstitucional existente",
     *   statusCodes = {
     *     204 = "Codigo generado cuando la consulta actualiza un Registro",
     *     400 = "Codigo generado cuando la consulta responde con errores."
     *   }
     * )
     *
     *
     * @param int     $id      the GestionInstitucional id
     *
     * @return Response
     *
     * @throws NotFoundHttpException when GestionInstitucional not exist
     */
    public function deleteGestionInstitucionalAction($id)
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
     * Busca un registro GestionInstitucional o lanza una excepci�n 404.
     *
     * @param mixed $id
     *
     * @return GestionInstitucional
     *
     * @throws NotFoundHttpException
     */
    protected function getOr404($id)
{
    if (!($gestionInstitucional = $this->container->get('app.entity.handler')->get($id, self::NOMBRE_ENTIDAD))) {
        throw new NotFoundHttpException(sprintf('El recurso \'%s\' no fue encontrado.',$id));
    }
    return $gestionInstitucional;
}

   public static function exportExcel($listaElementos, $phpExcel, $request){
           $phpExcelObject = $phpExcel->createPHPExcelObject();

           $activeSheet = $phpExcelObject->setActiveSheetIndex(0);
                   $activeSheet->setCellValue('A1', 'Promoción');
                   $activeSheet->setCellValue('B1', 'Programa docente');
                   $activeSheet->setCellValue('C1', 'Tramite');
                   $activeSheet->setCellValue('D1', 'Descripción');
                   $activeSheet->setCellValue('E1', 'Fecha registro');
                   $activeSheet->setCellValue('F1', 'Fecha resolución de dictamen');
                   $activeSheet->setCellValue('G1', 'Notas');

                   $i = 2;
                   foreach ($listaElementos as $elemento) {
                       $activeSheet->setCellValue('A'.$i, ($elemento->getIdPromocion()) ?
                                               (!is_null($elemento->getIdPromocion()->getIdPeriodoEscolarInicio()) && !is_null($elemento->getIdPromocion()->getIdPeriodoEscolarFin())?
                                                   $elemento->getIdPromocion()->getAbreviatura() . '-' .
                                                   $elemento->getIdPromocion()->getConsecutivo() . '° (' .
                                                   $elemento->getIdPromocion()->getIdPeriodoEscolarInicio()->getAnio() . '-' .
                                                   $elemento->getIdPromocion()->getIdPeriodoEscolarFin()->getAnio() . ')'
                                                   : ''):'');
                       $activeSheet->setCellValue('B'.$i, ($elemento->getIdProgramaDocente()) ? $elemento->getIdProgramaDocente()->getAbreviatura() : '');
                       $activeSheet->setCellValue('C'.$i, $elemento->getTramite());
                       $activeSheet->setCellValue('D'.$i, $elemento->getDescripcion());
                       $activeSheet->setCellValue('E'.$i, $elemento->getFechaRegistro()->format('d-m-Y'));
                       $activeSheet->setCellValue('F'.$i, $elemento->getFechaResolucionDictamen()->format('d-m-Y'));
                       $activeSheet->setCellValue('G'.$i, $elemento->getVigencia());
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
               'formatos/gestion_institucional.html.twig',
               array(
                   'gestionInstitucionales' => $listaElementos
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

