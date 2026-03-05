<?php
/**
 * Created by Joe Third.
 * User: joe
 * Date: 28/03/2016
 * Time: 08:00 PM
 */

namespace AppBundle\Controller;

use AppBundle\Entity\CartaNoAdeudo;
use AppBundle\Entity\DocumentoFirmaSimple;
use AppBundle\Entity\FirmaSimple;
use AppBundle\Exception\InvalidFormException;
use AppBundle\Exception\BaseDatosException;

use FOS\RestBundle\Controller\FOSRestController;
use FOS\RestBundle\Controller\Annotations;
use FOS\RestBundle\Controller\Annotations\Put;
use FOS\RestBundle\Controller\Annotations\Patch;
use FOS\RestBundle\Controller\Annotations\Post;
use FOS\RestBundle\Controller\Annotations\Get;
use FOS\RestBundle\Request\ParamFetcherInterface;
use FOS\RestBundle\Util\Codes;

use Nelmio\ApiDocBundle\Annotation\ApiDoc;

use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\ResponseHeaderBag;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\Validator\Constraints\Date;
use Symfony\Component\Validator\Constraints\DateTime;
use \TCPDF;
use AppBundle\Util\Ticket;
use JMS\Serializer\SerializationContext;
use JMS\Serializer\SerializerBuilder;


class CartaNoAdeudoController extends FOSRestController
{
    const NOMBRE_ENTIDAD = 'CartaNoAdeudo';
    const ENTIDAD_USUARIOS = 'Usuarios';
    const ENTIDAD_FIRMA_SIMPLE = 'FirmaSimple';
    const ENTIDAD_USUARIOS_ROLES = 'UsuariosRoles';
    const ENTIDAD_DOCUMENTO_FS_CARTA = 'DocumentoFirmaSimpleCartaNoAdeudo';
    
    /**
     * Lista todas las listas CartaNoAdeudo.
     *
     * @ApiDoc(
     *   section = "CartaNoAdeudo",
     *   description = "Lista todas las listas CartaNoAdeudo.",
     *   statusCodes = {
     *     200 = "Codigo generado cuando la consulta fue correcta",
     *   }
     * )
     *
     * @Annotations\QueryParam(name="pagina", requirements="d+", nullable=true, description="Pagina desde la cual comienza la lista de CartaNoAdeudo")
     * @Annotations\QueryParam(name="limit", requirements="d+", nullable=true, description="Cuantos registros debe regresar por pagina")
     * @Annotations\QueryParam(name="criterios", nullable=true, description="Criterios de busqueda(campo~valor:IGUAL,campo2~valor:LIKE)")
     * @Annotations\QueryParam(name="ordenamiento", nullable=true, description="Criterios de ordenamiento(campo:ASC,campo2:DESC)")
     *
     * @param Request $request      the request object
     *
     * @return array
     */
    public function getCartasNoAdeudoAction(Request $request)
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
     * Obtiene un registro de un CartaNoAdeudo,
     *
     * @ApiDoc(
     *   section = "CartaNoAdeudo",
     *   description = "Obtiene un registro de un registro CartaNoAdeudo con un identificador($id)",
     *   output = "AppBundle\Entity\CartaNoAdeudo",
     *   statusCodes = {
     *     200 = "Codigo generado cuando la consulta fue correcta",
     *     404 = "Codigo generado cuando la consulta no encontrada registros"
     *   }
     * )
     *
     *
     * @param int $id Identificador del CartaNoAdeudo
     *
     * @return Response
     *
     * @throws NotFoundHttpException cuando no existe el registro
     */
    public function getCartaNoAdeudoAction($id)
    {
        $cartaNoAdeudo = $this->getOr404($id);
        $serializer = SerializerBuilder::create()->build();
        $jsonContent = $serializer->serialize($cartaNoAdeudo, 'json',
            SerializationContext::create()->enableMaxDepthChecks());
        return json_decode($jsonContent, true);
    }

    /**
     * Crea una lista CartaNoAdeudo con el nombre ingresado
     *
     * @ApiDoc(
     *   section = "CartaNoAdeudo",
     *   description = "Crea una lista CartaNoAdeudo con el nombre ingresado.",
     *   parameters={
     *      {"name"="idSolicitud", "dataType"="integer", "required"=true, "description"="ID de Solicitud"},
     *      {"name"="idEstatus", "dataType"="integer", "required"=true, "description"="ID de Estatus"},
     *      {"name"="idTipo", "dataType"="integer", "required"=true, "description"="ID de Tipo"},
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
    public function postCartaNoAdeudoAction(Request $request)
    {
        try {
            $newCartaNoAdeudo = $this->container->get('app.entity.handler')->post(
                $request->request->all(),
                self::NOMBRE_ENTIDAD
            );
            $routeOptions = array(
                    'id' => $newCartaNoAdeudo->getId(),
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
     * Actualiza una lista CartaNoAdeudo existente o Crea una lista CartaNoAdeudo con la informacion proporcionada.
     *
     * @ApiDoc(
     *   section = "CartaNoAdeudo",
     *   description = "Actualiza una lista CartaNoAdeudo existente o Crea una lista CartaNoAdeudo con la informacion proporcionada.",
     *   parameters={
     *      {"name"="idSolicitud", "dataType"="integer", "required"=true, "description"="ID de Solicitud"},
     *      {"name"="idEstatus", "dataType"="integer", "required"=true, "description"="ID de Estatus"},
     *      {"name"="idTipo", "dataType"="integer", "required"=true, "description"="ID de Tipo"},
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
     * @param int     $id      the CartaNoAdeudo id
     *
     * @return Response
     *
     * @throws NotFoundHttpException when  not exist
     */
    public function putCartaNoAdeudoAction(Request $request, $id)
    {
        try {
            if (!($cartaNoAdeudo = $this->container->get('app.entity.handler')->get($id, self::NOMBRE_ENTIDAD))) {
                $statusCode = Codes::HTTP_CREATED;
                $cartaNoAdeudo = $this->container->get('app.entity.handler')->post(
                    $request->request->all(),
                    self::NOMBRE_ENTIDAD
                );
            } else {
                $statusCode = Codes::HTTP_NO_CONTENT;
                $cartaNoAdeudo = $this->container->get('app.entity.handler')->put(
                    $cartaNoAdeudo,
                    $request->request->all(),
                    self::NOMBRE_ENTIDAD
                );
            }
            $routeOptions = array(
                'id' => $cartaNoAdeudo->getId(),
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
     * Actualiza una lista CartaNoAdeudo existente con la informacion proporcionada.
     *
     * @ApiDoc(
     *   section = "CartaNoAdeudo",
     *   description = "Actualiza una lista CartaNoAdeudo existente con la informacion proporcionada.",
     *   parameters={
     *      {"name"="idSolicitud", "dataType"="integer", "required"=true, "description"="ID de Solicitud"},
     *      {"name"="idEstatus", "dataType"="integer", "required"=true, "description"="ID de Estatus"},
     *      {"name"="idTipo", "dataType"="integer", "required"=true, "description"="ID de Tipo"},
     *   },
     *   statusCodes = {
     *     204 = "Codigo generado cuando la consulta actualiza un Registro",
     *     400 = "Codigo generado cuando la consulta responde con errores."
     *   }
     * )
     *
     *
     * @param Request $request the request object
     * @param int     $id      the CartaNoAdeudo id
     *
     * @return Response
     *
     * @throws NotFoundHttpException when CartaNoAdeudo not exist
     */
    public function patchCartaNoAdeudoAction(Request $request, $id)
    {
        try {
            $cartaNoAdeudo = $this->container->get('app.entity.handler')->patch(
                $this->getOr404($id),
                $request->request->all(),
                self::NOMBRE_ENTIDAD
            );
            $routeOptions = array(
                'id' => $cartaNoAdeudo->getId(),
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
     * Elimina una lista CartaNoAdeudo existente.
     *
     * @ApiDoc(
     *   section = "CartaNoAdeudo",
     *   description = "Elimina una lista CartaNoAdeudo existente",
     *   statusCodes = {
     *     204 = "Codigo generado cuando la consulta actualiza un Registro",
     *     400 = "Codigo generado cuando la consulta responde con errores."
     *   }
     * )
     *
     *
     * @param int     $id      the CartaNoAdeudo id
     *
     * @return Response
     *
     * @throws NotFoundHttpException when CartaNoAdeudo not exist
     */
    public function deleteCartaNoAdeudoAction($id)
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
     * Busca un registro CartaNoAdeudo o lanza una excepci�n 404.
     *
     * @param mixed $id
     *
     * @return CartaNoAdeudo
     *
     * @throws NotFoundHttpException
     */
    protected function getOr404($id)
    {
    if (!($cartaNoAdeudo = $this->container->get('app.entity.handler')->get($id, self::NOMBRE_ENTIDAD))) {
        throw new NotFoundHttpException(sprintf('El recurso \'%s\' no fue encontrado.',$id));
    }
    return $cartaNoAdeudo;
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

    /**
     *
     * Obtiene PDF de CartaNoAdeudo,
     *
     * @ApiDoc(
     *   section = "CartaNoAdeudo",
     *   description = "Obtiene PDF de un registro CartaNoAdeudo con un identificador($id)",
     *   statusCodes = {
     *     200 = "Codigo generado cuando la consulta fue correcta",
     *     404 = "Codigo generado cuando la consulta no encontrada registros"
     *   }
     * )
     *
     *
     * @param int $id Identificador del CartaNoAdeudo
     *
     * @return Response
     *
     * @throws NotFoundHttpException cuando no existe el registro
     */
    public function getPdfCartaNoAdeudoAction($id,Request $request)
    {
        $resultadoPDF = '';
        $cartaNoAdeudo = $this->getOr404($id);
        if($cartaNoAdeudo){
            $urlBaseExport = $this->getUrlBaseUrlEntidad($request->getUri());
            $currentUrl = str_replace(strtolower(self::NOMBRE_ENTIDAD), 'exportarentidad', $urlBaseExport);
            $idConvenio = '&id=' . $id;
            $entidad = '&entidad=' . self::NOMBRE_ENTIDAD;
            $token = '&ticket='.Ticket::generarExportar($request->getClientIp(),self::NOMBRE_ENTIDAD);
            $resultadoPDF = $currentUrl . 'exportarentidad=PDF' . $idConvenio. $entidad . $token;
        }

        return $resultadoPDF;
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

    public function exportEntityPDF($cartaNoAdeudo, $request){

        $texto_exportar_pdf = "PDF";

        $exportarArray = explode('api/v1', $_SERVER['HTTP_HOST'].$_SERVER['REQUEST_URI']);

        $biblioteca = null;
        $utic = null;
        $rms = null;
        $finanzas = null;
        $docencia = null;
        $usrBiblioteca = null;
        $usrUtic = null;
        $usrRms = null;
        $usrFinanzas = null;
        $usrDocencia = null;

        //obtener documentos firma simple carta no adeudo
        $urlBaseExport = $exportarArray[0].'api/v1/documentosfirmassimplescartanoadeudo';
        $parametros='idCartaNoAdeudo.id~'.$cartaNoAdeudo->getId().':IGUAL';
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
        $listaFirmas = $this->container->get('app.entity.handler')
            ->all(self::ENTIDAD_DOCUMENTO_FS_CARTA,$urlBaseExport, 0, 0, $criterios, 0, $request->getClientIp(), array(), $texto_exportar_pdf);

        foreach ($listaFirmas['lista'] as $firma) {
            //UsuariosRoles
            $usuario = $firma->getIdDocumentoFirmaSimple()->getIdFirmaSimple()->getIdUsuario();
            $firmaSimple = $firma->getIdDocumentoFirmaSimple();
            $urlBaseExport = $exportarArray[0].'api/v1/usuariosroles';
            $parametros='idUsuario.id~'.$usuario->getId().':IGUAL';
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
            $listaUsrsRls = $this->container->get('app.entity.handler')
                ->all(self::ENTIDAD_USUARIOS_ROLES,$urlBaseExport, 0, 0, $criterios, 0, $request->getClientIp(), array(), $texto_exportar_pdf);

            foreach ($listaUsrsRls['lista'] as $usrRol) {
                if ($usrRol->getIdUsuario()->getId() == $usuario->getId()) {
                    switch ($usrRol->getIdRol()->getId()) {
                        case 7:
                            $biblioteca = $firmaSimple;
                            $usrBiblioteca = $usuario;
                            break;
                        case 8:
                            $utic = $firmaSimple;
                            $usrUtic = $usuario;
                            break;
                        case 12:
                            $rms = $firmaSimple;
                            $usrRms = $usuario;
                            break;
                        case 4:
                            $finanzas = $firmaSimple;
                            $usrFinanzas = $usuario;
                            break;
                        case 1:
                            $docencia = $firmaSimple;
                            $usrDocencia = $usuario;
                            break;
                    }
                }
            }
        }

        $html = $this->renderView(
            'formatos/no_adeudos.html.twig',
            array(
                'cartaNoAdeudo' => $cartaNoAdeudo,
                'biblioteca' => $biblioteca,
                'utic' => $utic,
                'rms' => $rms,
                'finanzas' => $finanzas,
                'docencia' => $docencia,
                'usrBiblioteca' => $usrBiblioteca,
                'usrUtic' => $usrUtic,
                'usrRms' => $usrRms,
                'usrFinanzas' => $usrFinanzas,
                'usrDocencia' => $usrDocencia
            )
        );

        $pdf_filename = tempnam(sys_get_temp_dir(), "pdf");
        $pdf = new TCPDF('L', 'mm', 'Letter', true, 'UTF-8', false);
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

