<?php
/**
 * Created by PhpStorm.
 * User: estelavelazquezhernandez
 * Date: 18/05/16
 * Time: 7:05 PM
 */
namespace AppBundle\Controller;

use AppBundle\Entity\DatosInformacionColsan;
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

class DatosInformacionColsanController extends FOSRestController
{
    const NOMBRE_ENTIDAD = 'DatosInformacionColsan';
    /**
     * Lista todas las listas DatosInformacionColsan.
     *
     * @ApiDoc(
     *   section = "DatosInformacionColsan",
     *   description = "Lista todas las listas DatosInformacionColsan.",
     *   statusCodes = {
     *     200 = "Codigo generado cuando la consulta fue correcta",
     *   }
     * )
     *
     * @Annotations\QueryParam(name="pagina", requirements="d+", nullable=true, description="Pagina desde la cual comienza la lista de DatosInformacionColsan")
     * @Annotations\QueryParam(name="limit", requirements="d+", nullable=true, description="Cuantos registros debe regresar por pagina")
     * @Annotations\QueryParam(name="criterios", nullable=true, description="Criterios de busqueda(campo~valor:IGUAL,campo2~valor:LIKE)")
     * @Annotations\QueryParam(name="ordenamiento", nullable=true, description="Criterios de ordenamiento(campo:ASC,campo2:DESC)")
     *
     * @param Request $request      the request object
     *
     * @return array
     */
    public function getDatosInformacionsColsanAction(Request $request)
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
     * Obtiene un registro de un DatosInformacionColsan,
     *
     * @ApiDoc(
     *   section = "DatosInformacionColsan",
     *   description = "Obtiene un registro de un registro DatosInformacionColsan con un identificador($id)",
     *   output = "AppBundle\Entity\DatosInformacionColsan",
     *   statusCodes = {
     *     200 = "Codigo generado cuando la consulta fue correcta",
     *     404 = "Codigo generado cuando la consulta no encontrada registros"
     *   }
     * )
     *
     *
     * @param int $id Identificador del DatosInformacionColsan
     *
     * @return Response
     *
     * @throws NotFoundHttpException cuando no existe el registro
     */
    public function getDatosInformacionColsanAction($id)
    {
        $DatosInformacionColsan = $this->getOr404($id);
        return $DatosInformacionColsan;
    }

    /**
     * Crea una lista DatosInformacionColsan con el nombre ingresado
     *
     * @ApiDoc(
     *   section = "DatosInformacionColsan",
     *   description = "Crea una lista DatosInformacionColsan con el nombre ingresado.",
     *   parameters={
     *     {"name"="claveInstitucion", "dataType"="string", "required"=true, "description"="claveInstitucion"},
     *     {"name"="claveEscuela", "dataType"="string", "required"=true, "description"="claveEscuela"},
     *     {"name"="nombreInstitucion", "dataType"="string", "required"=true, "description"="nombreInstitucion"},
     *     {"name"="vialidadPrincipal", "dataType"="string", "required"=true, "description"="vialidadPrincipal"},
     *     {"name"="numeroExterior", "dataType"="string", "required"=true, "description"="numeroExterior"},
     *     {"name"="numeroInterior", "dataType"="string", "required"=false, "description"="numeroInterior"},
     *     {"name"="codigoPostal", "dataType"="integer", "required"=true, "description"="codigoPostal"},
     *     {"name"="vialidadDerecha", "dataType"="string", "required"=true, "description"="vialidadDerecha"},
     *     {"name"="vialidadIzquierda", "dataType"="string", "required"=true, "description"="vialidadIzquierda"},
     *     {"name"="vialidadPosterior", "dataType"="string", "required"=true, "description"="vialidadPosterior"},
     *     {"name"="asentamientoHumano", "dataType"="string", "required"=false, "description"="asentamientoHumano"},
     *     {"name"="localidad", "dataType"="string", "required"=false, "description"="localidad"},
     *     {"name"="idMunicipio", "dataType"="integer", "required"=true, "description"="idMunicipio"},
     *     {"name"="idEntidadFederativa", "dataType"="integer", "required"=true, "description"="idEntidadFederativa"},
     *     {"name"="telefono", "dataType"="string", "required"=true, "description"="telefono"},
     *     {"name"="extencion", "dataType"="string", "required"=true, "description"="extencion"},
     *     {"name"="extencionFax", "dataType"="string", "required"=true, "description"="extencionFax"},
     *     {"name"="fax", "dataType"="string", "required"=true, "description"="fax"},
     *     {"name"="dependenciaNormativa", "dataType"="string", "required"=true, "description"="dependenciaNormativa"},
     *     {"name"="nombreInstitucionPertenece", "dataType"="string", "required"=true, "description"="nombreInstitucionPertenece"},
     *     {"name"="nombreDirectorEscuela", "dataType"="string", "required"=true, "description"="nombreDirectorEscuela"},
     *     {"name"="paginaWeb", "dataType"="string", "required"=true, "description"="paginaWeb"},
     *     {"name"="email", "dataType"="string", "required"=true, "description"="email"},
     *     {"name"="idArchivoCredencialFrontalMov", "dataType"="integer", "required"=true, "description"="idArchivoCredencialFrontal"},
     *     {"name"="idArchivoCredencialReversaMov", "dataType"="integer", "required"=true, "description"="idArchivoCredencialReversa"},
     *     {"name"="idEstatus", "dataType"="integer", "required"=true, "description"="idEstatus"},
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
    public function postDatosInformacionColsanAction(Request $request)
    {
        try {
            $newDatosInformacionColsan = $this->container->get('app.entity.handler')->post(
                $request->request->all(),
                self::NOMBRE_ENTIDAD
            );
            $routeOptions = array(
                'id' => $newDatosInformacionColsan->getId(),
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
     * Actualiza una lista DatosInformacionColsan existente o Crea una lista DatosInformacionColsan con la informacion proporcionada.
     *
     * @ApiDoc(
     *   section = "DatosInformacionColsan",
     *   description = "Actualiza una lista DatosInformacionColsan existente o Crea una lista DatosInformacionColsan con la informacion proporcionada.",
     *   parameters={
     *     {"name"="claveInstitucion", "dataType"="string", "required"=true, "description"="claveInstitucion"},
     *     {"name"="claveEscuela", "dataType"="string", "required"=true, "description"="claveEscuela"},
     *     {"name"="nombreInstitucion", "dataType"="string", "required"=true, "description"="nombreInstitucion"},
     *     {"name"="vialidadPrincipal", "dataType"="string", "required"=true, "description"="vialidadPrincipal"},
     *     {"name"="numeroExterior", "dataType"="string", "required"=true, "description"="numeroExterior"},
     *     {"name"="numeroInterior", "dataType"="string", "required"=false, "description"="numeroInterior"},
     *     {"name"="codigoPostal", "dataType"="integer", "required"=true, "description"="codigoPostal"},
     *     {"name"="vialidadDerecha", "dataType"="string", "required"=true, "description"="vialidadDerecha"},
     *     {"name"="vialidadIzquierda", "dataType"="string", "required"=true, "description"="vialidadIzquierda"},
     *     {"name"="vialidadPosterior", "dataType"="string", "required"=true, "description"="vialidadPosterior"},
     *     {"name"="asentamientoHumano", "dataType"="string", "required"=false, "description"="asentamientoHumano"},
     *     {"name"="localidad", "dataType"="string", "required"=false, "description"="localidad"},
     *     {"name"="idMunicipio", "dataType"="integer", "required"=true, "description"="idMunicipio"},
     *     {"name"="idEntidadFederativa", "dataType"="integer", "required"=true, "description"="idEntidadFederativa"},
     *     {"name"="telefono", "dataType"="string", "required"=true, "description"="telefono"},
     *     {"name"="extencion", "dataType"="string", "required"=true, "description"="extencion"},
     *     {"name"="extencionFax", "dataType"="string", "required"=true, "description"="extencionFax"},
     *     {"name"="fax", "dataType"="string", "required"=true, "description"="fax"},
     *     {"name"="dependenciaNormativa", "dataType"="string", "required"=true, "description"="dependenciaNormativa"},
     *     {"name"="nombreInstitucionPertenece", "dataType"="string", "required"=true, "description"="nombreInstitucionPertenece"},
     *     {"name"="nombreDirectorEscuela", "dataType"="string", "required"=true, "description"="nombreDirectorEscuela"},
     *     {"name"="paginaWeb", "dataType"="string", "required"=true, "description"="paginaWeb"},
     *     {"name"="email", "dataType"="string", "required"=true, "description"="email"},
     *     {"name"="idArchivoCredencialFrontalMov", "dataType"="integer", "required"=true, "description"="idArchivoCredencialFrontal"},
     *     {"name"="idArchivoCredencialReversaMov", "dataType"="integer", "required"=true, "description"="idArchivoCredencialReversa"},
     *     {"name"="idEstatus", "dataType"="integer", "required"=true, "description"="idEstatus"},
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
     * @param int     $id      the DatosInformacionColsan id
     *
     * @return Response
     *
     * @throws NotFoundHttpException when  not exist
     */
    public function putDatosInformacionColsanAction(Request $request, $id)
    {
        try {
            if (!($DatosInformacionColsan = $this->container->get('app.entity.handler')->get($id, self::NOMBRE_ENTIDAD))) {
                $statusCode = Codes::HTTP_CREATED;
                $DatosInformacionColsan = $this->container->get('app.entity.handler')->post(
                    $request->request->all(),
                    self::NOMBRE_ENTIDAD
                );
            } else {
                $statusCode = Codes::HTTP_NO_CONTENT;
                $DatosInformacionColsan = $this->container->get('app.entity.handler')->put(
                    $DatosInformacionColsan,
                    $request->request->all(),
                    self::NOMBRE_ENTIDAD
                );
            }
            $routeOptions = array(
                'id' => $DatosInformacionColsan->getId(),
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
     * Actualiza una lista DatosInformacionColsan existente con la informacion proporcionada.
     *
     * @ApiDoc(
     *   section = "DatosInformacionColsan",
     *   description = "Actualiza una lista DatosInformacionColsan existente con la informacion proporcionada.",
     *   parameters={
     *     {"name"="claveInstitucion", "dataType"="string", "required"=true, "description"="claveInstitucion"},
     *     {"name"="claveEscuela", "dataType"="string", "required"=true, "description"="claveEscuela"},
     *     {"name"="nombreInstitucion", "dataType"="string", "required"=true, "description"="nombreInstitucion"},
     *     {"name"="vialidadPrincipal", "dataType"="string", "required"=true, "description"="vialidadPrincipal"},
     *     {"name"="numeroExterior", "dataType"="string", "required"=true, "description"="numeroExterior"},
     *     {"name"="numeroInterior", "dataType"="string", "required"=false, "description"="numeroInterior"},
     *     {"name"="codigoPostal", "dataType"="integer", "required"=true, "description"="codigoPostal"},
     *     {"name"="vialidadDerecha", "dataType"="string", "required"=true, "description"="vialidadDerecha"},
     *     {"name"="vialidadIzquierda", "dataType"="string", "required"=true, "description"="vialidadIzquierda"},
     *     {"name"="vialidadPosterior", "dataType"="string", "required"=true, "description"="vialidadPosterior"},
     *     {"name"="asentamientoHumano", "dataType"="string", "required"=false, "description"="asentamientoHumano"},
     *     {"name"="localidad", "dataType"="string", "required"=false, "description"="localidad"},
     *     {"name"="idMunicipio", "dataType"="integer", "required"=true, "description"="idMunicipio"},
     *     {"name"="idEntidadFederativa", "dataType"="integer", "required"=true, "description"="idEntidadFederativa"},
     *     {"name"="telefono", "dataType"="string", "required"=true, "description"="telefono"},
     *     {"name"="extencion", "dataType"="string", "required"=true, "description"="extencion"},
     *     {"name"="extencionFax", "dataType"="string", "required"=true, "description"="extencionFax"},
     *     {"name"="fax", "dataType"="string", "required"=true, "description"="fax"},
     *     {"name"="dependenciaNormativa", "dataType"="string", "required"=true, "description"="dependenciaNormativa"},
     *     {"name"="nombreInstitucionPertenece", "dataType"="string", "required"=true, "description"="nombreInstitucionPertenece"},
     *     {"name"="nombreDirectorEscuela", "dataType"="string", "required"=true, "description"="nombreDirectorEscuela"},
     *     {"name"="paginaWeb", "dataType"="string", "required"=true, "description"="paginaWeb"},
     *     {"name"="email", "dataType"="string", "required"=true, "description"="email"},
     *     {"name"="idArchivoCredencialFrontalMov", "dataType"="integer", "required"=true, "description"="idArchivoCredencialFrontal"},
     *     {"name"="idArchivoCredencialReversaMov", "dataType"="integer", "required"=true, "description"="idArchivoCredencialReversa"},
     *     {"name"="idEstatus", "dataType"="integer", "required"=true, "description"="idEstatus"},
     *   },
     *   statusCodes = {
     *     204 = "Codigo generado cuando la consulta actualiza un Registro",
     *     400 = "Codigo generado cuando la consulta responde con errores."
     *   }
     * )
     *
     *
     * @param Request $request the request object
     * @param int     $id      the DatosInformacionColsan id
     *
     * @return Response
     *
     * @throws NotFoundHttpException when DatosInformacionColsan not exist
     */
    public function patchDatosInformacionColsanAction(Request $request, $id)
    {
        try {
            $DatosInformacionColsan = $this->container->get('app.entity.handler')->patch(
                $this->getOr404($id),
                $request->request->all(),
                self::NOMBRE_ENTIDAD
            );
            $routeOptions = array(
                'id' => $DatosInformacionColsan->getId(),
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
     * Elimina una lista DatosInformacionColsan existente.
     *
     * @ApiDoc(
     *   section = "DatosInformacionColsan",
     *   description = "Elimina una lista DatosInformacionColsan existente",
     *   statusCodes = {
     *     204 = "Codigo generado cuando la consulta actualiza un Registro",
     *     400 = "Codigo generado cuando la consulta responde con errores."
     *   }
     * )
     *
     *
     * @param int     $id      the DatosInformacionColsan id
     *
     * @return Response
     *
     * @throws NotFoundHttpException when DatosInformacionColsan not exist
     */
    public function deleteDatosInformacionColsanAction($id)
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
     * Busca un registro DatosInformacionColsan o lanza una excepci�n 404.
     *
     * @param mixed $id
     *
     * @return DatosInformacionColsan
     *
     * @throws NotFoundHttpException
     */
    protected function getOr404($id)
    {
        if (!($DatosInformacionColsan = $this->container->get('app.entity.handler')->get($id, self::NOMBRE_ENTIDAD))) {
            throw new NotFoundHttpException(sprintf('El recurso \'%s\' no fue encontrado.',$id));
        }
        return $DatosInformacionColsan;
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

