<?php
namespace AppBundle\Controller;

use AppBundle\Entity\Usuarios;
use AppBundle\Exception\InvalidFormException;
use AppBundle\Exception\BaseDatosException;

use AppBundle\Entity\PasswordReset;

use FOS\RestBundle\Controller\FOSRestController;
use FOS\RestBundle\Controller\Annotations;
use FOS\RestBundle\Util\Codes;

use Nelmio\ApiDocBundle\Annotation\ApiDoc;

use DateTime;

use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\ResponseHeaderBag;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use \TCPDF;

use JMS\Serializer\SerializationContext;
use JMS\Serializer\SerializerBuilder;

class UsuariosController extends FOSRestController
{
    const NOMBRE_ENTIDAD = 'Usuarios';
    const ENTIDAD_USUARIOS_ROLES = 'UsuariosRoles';
    const ENTIDAD_PASSWORD_RESET = 'PasswordReset';
    const ENTIDAD_ROLES = 'Roles';
    /**
     * Lista de registros de Usuario.
     *
     * @ApiDoc(
     *   section = "Usuario",
     *   description = "Lista de registros de Usuario.",
     *   statusCodes = {
     *     200 = "Codigo generado cuando la consulta fue correcta",
     *   }
     * )
     *
     * @Annotations\QueryParam(name="pagina", requirements="d+", nullable=true, description="Pagina desde la cual comienza la lista de Usuarios")
     * @Annotations\QueryParam(name="limit", requirements="d+", nullable=true, description="Cuantos registros debe regresar por pagina")
     * @Annotations\QueryParam(name="criterios", nullable=true, description="Criterios de busqueda(campo~valor:IGUAL,campo2~valor:LIKE)")
     * @Annotations\QueryParam(name="ordenamiento", nullable=true, description="Criterios de ordenamiento(campo:ASC,campo2:DESC)")
     *
     * @param Request $request      the request object
     *
     * @return array
     */
    public function getUsuariosAction(Request $request)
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
     * Obtiene un registro de un registro Usuario con un identificador($id)
     *
     * @ApiDoc(
     *   section = "Usuario",
     *   description = "Obtiene un registro de un registro Usuario con un identificador($id)",
     *   output = "AppBundle\Entity\Usuarios",
     *   statusCodes = {
     *     200 = "Codigo generado cuando la consulta fue correcta",
     *     404 = "Codigo generado cuando la consulta no encontrada registros"
     *   }
     * )
     *
     *
     * @param int $id Identificador del Usuario
     *
     * @return Response
     *
     * @throws NotFoundHttpException cuando no existe el registro
     */
    public function getUsuarioAction($id)
    {
        $convenio = $this->getOr404($id);
        return $convenio;
    }

    /**
     * Crea un nuevo registro Usuario.
     *
     * @ApiDoc(
     *   section = "Usuario",
     *   description = "Crea un nuevo registro Usuario.",
     *   parameters={
     *      {"name"="nombre", "dataType"="string", "required"=true, "description"="nombre del Usuario"},
     *      {"name"="primerApellido", "dataType"="string", "required"=true, "description"="primerApellido del Usuario"},
     *      {"name"="segundoApellido", "dataType"="string", "required"=false, "description"="segundoApellido del Usuario"},
     *      {"name"="email", "dataType"="string", "required"=true, "description"="email del Usuario"},
     *      {"name"="password", "dataType"="string", "required"=true, "description"="password del Usuario"},
     *      {"name"="username", "dataType"="string", "required"=true, "description"="username del Usuario"},
     *      {"name"="enabled", "dataType"="boolean", "required"=true, "description"="activo del Usuario"},
     *      {"name"="idProgramaDocente", "dataType"="integer", "required"=true, "description"="idProgramaDocente del Usuario"},
     *      {"name"="idPais", "dataType"="integer", "required"=true, "description"="idPais del Usuario"},
     *      {"name"="idFirma", "dataType"="integer", "required"=true, "description"="idFirma de tipo Archivo del Usuario"},
     *      {"name"="idFoto", "dataType"="integer", "required"=true, "description"="idFoto de tipo Archivo del Usuario"},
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
    public function postUsuarioAction(Request $request)
    {
        try {
            $newUsuarios = $this->container->get('app.entity.handler')->post(
                $request->request->all(),
                self::NOMBRE_ENTIDAD
            );
            $routeOptions = array(
                    'id' => $newUsuarios->getId(),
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
     * Actualiza una registro de Usuario existente o Crea un nuevo registro de Usuario.
     *
     * @ApiDoc(
     *   section = "Usuario",
     *   description = "Actualiza una registro de Usuario existente o Crea un nuevo registro de Usuario.",
     *   parameters={
     *      {"name"="nombre", "dataType"="string", "required"=true, "description"="nombre del Usuario"},
     *      {"name"="primerApellido", "dataType"="string", "required"=true, "description"="primerApellido del Usuario"},
     *      {"name"="segundoApellido", "dataType"="string", "required"=false, "description"="segundoApellido del Usuario"},
     *      {"name"="email", "dataType"="string", "required"=true, "description"="email del Usuario"},
     *      {"name"="password", "dataType"="string", "required"=true, "description"="password del Usuario"},
     *      {"name"="username", "dataType"="string", "required"=true, "description"="username del Usuario"},
     *      {"name"="enabled", "dataType"="boolean", "required"=true, "description"="activo del Usuario"},
     *      {"name"="idProgramaDocente", "dataType"="integer", "required"=true, "description"="idProgramaDocente del Usuario"},
     *      {"name"="idPais", "dataType"="integer", "required"=true, "description"="idPais del Usuario"},
     *      {"name"="idFirma", "dataType"="integer", "required"=true, "description"="idFirma de tipo Archivo del Usuario"},
     *      {"name"="idFoto", "dataType"="integer", "required"=true, "description"="idFoto de tipo Archivo del Usuario"},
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
     * @param int     $id      the Usuario id
     *
     * @return Response
     *
     * @throws NotFoundHttpException when  not exist
     */
    public function putUsuarioAction(Request $request, $id)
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
     * Actualiza un registro de Usuarios existente.
     *
     * @ApiDoc(
     *   section = "Usuario",
     *   description = "Actualiza un registro de Usuarios existente.",
     *   parameters={
     *      {"name"="nombre", "dataType"="string", "required"=true, "description"="nombre del Usuario"},
     *      {"name"="primerApellido", "dataType"="string", "required"=true, "description"="primerApellido del Usuario"},
     *      {"name"="segundoApellido", "dataType"="string", "required"=false, "description"="segundoApellido del Usuario"},
     *      {"name"="email", "dataType"="string", "required"=true, "description"="email del Usuario"},
     *      {"name"="password", "dataType"="string", "required"=true, "description"="password del Usuario"},
     *      {"name"="username", "dataType"="string", "required"=true, "description"="username del Usuario"},
     *      {"name"="enabled", "dataType"="boolean", "required"=true, "description"="activo del Usuario"},
     *      {"name"="idProgramaDocente", "dataType"="integer", "required"=true, "description"="idProgramaDocente del Usuario"},
     *      {"name"="idPais", "dataType"="integer", "required"=true, "description"="idPais del Usuario"},
     *      {"name"="idFirma", "dataType"="integer", "required"=true, "description"="idFirma de tipo Archivo del Usuario"},
     *      {"name"="idFoto", "dataType"="integer", "required"=true, "description"="idFoto de tipo Archivo del Usuario"},
     *   },
     *   statusCodes = {
     *     204 = "Codigo generado cuando la consulta actualiza un Registro",
     *     400 = "Codigo generado cuando la consulta responde con errores."
     *   }
     * )
     *
     *
     * @param Request $request the request object
     * @param int     $id      the Usuario id
     *
     * @return Response
     *
     * @throws NotFoundHttpException when Usuario not exist
     */
    public function patchUsuarioAction(Request $request, $id)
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
     * Elimina un registro de Usuario existente.
     *
     * @ApiDoc(
     *   section = "Usuario",
     *   description = "Elimina un registro de Usuario existente.",
     *   statusCodes = {
     *     204 = "Codigo generado cuando la consulta actualiza un Registro",
     *     400 = "Codigo generado cuando la consulta responde con errores."
     *   }
     * )
     *
     *
     * @param int     $id      the Usuario id
     *
     * @return Response
     *
     * @throws NotFoundHttpException when Usuario not exist
     */
    public function deleteUsuarioAction($id)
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
     * Busca un registro de Usuario o lanza una excepción 404.
     *
     * @param mixed $id
     *
     * @return Usuarios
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
     * Crea un nuevo registro Passord Reset.
     *
     * @ApiDoc(
     *   section = "Usuario",
     *   description = "Crea un nuevo registro PasswordReset.",
     *   parameters={
     *      {"name"="correo", "dataType"="string", "required"=true, "description"="correo del Usuario"},
     *
     *   },
     *   statusCodes = {
     *     201 = "Codigo generado cuando la consulta crea un nuevo Registro",
     *     400 = "Codigo generado cuando la consulta responde con errores."
     *   }
     * )
     * @param Request $request      the request object
     *
     * @return Response
     */
    public function postPassworResetAction(Request $request)
    {
        try {

            if (self::obtenerUsuarioPorCorreo($request->get('correo')) != null) {
                $em = $this->getDoctrine()->getEntityManager();
                $em->getConnection()->beginTransaction();

                $password_reset = new PasswordReset();
                $password_reset->setHash(hash('sha256', $request->get('correo') , false));
                $password_reset->setFechaSolicitada(new DateTime());
                $password_reset->setUsername($request->get('correo'));
                $em->persist($password_reset);
                $em->flush();

                $resultado =  array('id' => $password_reset->getId());

                return $response = new Response(
                    json_encode($resultado),
                    Codes::HTTP_CREATED,
                    array('content-type' => 'application/json')
                );
            } else {
                throw new NotFoundHttpException(sprintf('El recurso \'%s\' no fue encontrado.',$request->get('correo')));
            }
            
        } catch (InvalidFormException $exception) {
            return $exception->getForm();
        } catch (BaseDatosException $exception) {
            return $exception->getErrors();
        }
    }

    public function obtenerUsuarioPorCorreo($correo) {

        $em = $em = $this->getDoctrine()->getEntityManager();
        $usuarioRecuperado = null;

        $query = $em->createQuery("SELECT u.username FROM AppBundle\Entity\Usuarios as u
                        where u.ldap = 0 and u.email like '".$correo."'");
        $usuarioRecuperado = $query->getResult();

        if ($usuarioRecuperado != null) {
            return $usuarioRecuperado[0]['username'];
        } else {
            return $usuarioRecuperado;
        }
    }

    public function exportPDF($listaElementos, $request){
        $html = $this->renderView(
            'formatos/usuario.html.twig',
            array(
                'usuarios' => $listaElementos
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
        $activeSheet->setCellValue('A1', 'Nombre de usuario');
        $activeSheet->setCellValue('B1', 'Nombre completo');
        $activeSheet->setCellValue('C1', 'Correo electrónico');

        $i = 2;
        foreach ($listaElementos as $elemento) {
            $activeSheet->setCellValue('A'.$i, $elemento->getUsername());
            $activeSheet->setCellValue('B'.$i, $elemento->getNombreCompleto());
            $activeSheet->setCellValue('C'.$i, $elemento->getEmail());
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

    /* public function exportEntityPDF($usuariosRoles, $request){
                 $exportarArray = explode('api/v1', $_SERVER['HTTP_HOST'].$_SERVER['REQUEST_URI']);
                 $urlBaseExport = $exportarArray[0].'api/v1/usuariosroles';
                  $usuariosRoles = $this->container->get('app.entity.handler')->all(
                      self::ENTIDAD_USUARIOS_ROLES, $urlBaseExport
                      );
                }*/

}

