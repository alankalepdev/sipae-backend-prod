<?php
namespace AppBundle\Controller;

use AppBundle\Entity\Profesores;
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

class ProfesoresController extends FOSRestController
{
    const NOMBRE_ENTIDAD = 'Profesores';
    /**
     * Lista de registros de Profesor.
     *
     * @ApiDoc(
     *   section = "Profesor",
     *   description = "Lista de registros de Profesor.",
     *   statusCodes = {
     *     200 = "Codigo generado cuando la consulta fue correcta",
     *   }
     * )
     *
     * @Annotations\QueryParam(name="pagina", requirements="d+", nullable=true, description="Pagina desde la cual comienza la lista de Profesores")
     * @Annotations\QueryParam(name="limit", requirements="d+", nullable=true, description="Cuantos registros debe regresar por pagina")
     * @Annotations\QueryParam(name="criterios", nullable=true, description="Criterios de busqueda(campo~valor:IGUAL,campo2~valor:LIKE)")
     * @Annotations\QueryParam(name="ordenamiento", nullable=true, description="Criterios de ordenamiento(campo:ASC,campo2:DESC)")
     *
     * @param Request $request      the request object
     *
     * @return array
     */
    public function getProfesoresAction(Request $request)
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
     * Obtiene un registro de un registro Profesor con un identificador($id)
     *
     * @ApiDoc(
     *   section = "Profesor",
     *   description = "Obtiene un registro de un registro Profesor con un identificador($id)",
     *   output = "AppBundle\Entity\Profesores",
     *   statusCodes = {
     *     200 = "Codigo generado cuando la consulta fue correcta",
     *     404 = "Codigo generado cuando la consulta no encontrada registros"
     *   }
     * )
     *
     *
     * @param int $id Identificador del Profesor
     *
     * @return Response
     *
     * @throws NotFoundHttpException cuando no existe el registro
     */
    public function getProfesorAction($id)
    {
        $convenio = $this->getOr404($id);
        return $convenio;
    }

    /**
     * Crea un nuevo registro Profesor.
     *
     * @ApiDoc(
     *   section = "Profesor",
     *   description = "Crea un nuevo registro Profesor.",
     *   parameters={
     *      {"name"="nombre", "dataType"="string", "required"=true, "description"="nombre del Profesor"},
     *      {"name"="telefono", "dataType"="string", "required"=true, "description"="telefono del Profesor"},
     *      {"name"="email", "dataType"="string", "required"=true, "description"="email del Profesor"},
     *      {"name"="celular", "dataType"="string", "required"=true, "description"="celular del Profesor"},
     *      {"name"="datosAcademicos", "dataType"="string", "required"=true, "description"="datosAcademicos del Profesor"},
     *      {"name"="experiencia", "dataType"="string", "required"=true, "description"="experiencia del Profesor"},
     *      {"name"="fechaNacimiento", "dataType"="string", "required"=true, "description"="fechaNacimiento del Profesor"},
     *      {"name"="curp", "dataType"="string", "required"=true, "description"="curp del Profesor"},
     *      {"name"="fechaIngreso", "dataType"="string", "required"=true, "description"="fechaIngreso del Profesor"},
     *      {"name"="activo", "dataType"="boolean", "required"=true, "description"="activo del Profesor"},
     *      {"name"="ciudad", "dataType"="string", "required"=true, "description"="ciudad del Profesor"},
     *      {"name"="municipio", "dataType"="string", "required"=true, "description"="municipio del Profesor"},
     *      {"name"="colonia", "dataType"="string", "required"=true, "description"="colonia del Profesor"},
     *      {"name"="codigoPostal", "dataType"="string", "required"=true, "description"="codigoPostal del Profesor"},
     *      {"name"="numExterior", "dataType"="string", "required"=true, "description"="numExterior del Profesor"},
     *      {"name"="numInterior", "dataType"="string", "required"=true, "description"="numInterior del Profesor"},
     *      {"name"="primerApellido", "dataType"="string", "required"=true, "description"="primer apellido"},
     *      {"name"="segundoApellido", "dataType"="string", "required"=false, "description"="segundoapellido"},
     *      {"name"="discapacidad", "dataType"="boolean", "required"=true, "description"="discapacidad"},
     *      {"name"="lugarNacimiento", "dataType"="string", "required"=false, "description"="lugar de nacimiento del profesor"},
     *      {"name"="idTipoTiempoTrabajo", "dataType"="integer", "required"=true, "description"="ID tipo de tiempo de trabajo de profesor"},
     *      {"name"="idEstatus", "dataType"="integer", "required"=true, "description"="idEstatus del Profesor"},
     *      {"name"="idClasificacion", "dataType"="integer", "required"=true, "description"="idClasificacion del Profesor"},
     *      {"name"="idTipo", "dataType"="integer", "required"=true, "description"="idTipo del Profesor"},
     *      {"name"="idSexo", "dataType"="integer", "required"=true, "description"="idSexo del Profesor"},
     *      {"name"="idSni", "dataType"="integer", "required"=true, "description"="idSni del Profesor"},
     *      {"name"="idGradoAcademico", "dataType"="integer", "required"=true, "description"="idGradoAcademico del Profesor"},
     *      {"name"="idEstadoCivil", "dataType"="integer", "required"=true, "description"="idEstadoCivil del Profesor"},
     *      {"name"="idClasificacionEspecifica", "dataType"="integer", "required"=true, "description"="idClasificacion especifica del Profesor"},
     *      {"name"="idPais", "dataType"="integer", "required"=true, "description"="idTiempoTrabajo del Profesor"},
     *      {"name"="idEntidadFederativa", "dataType"="integer", "required"=true, "description"="idEntidadFederativa del Profesor"},
     *      {"name"="idUsuario", "dataType"="integer", "required"=false, "description"="idUsuario del Profesor"},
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
    public function postProfesorAction(Request $request)
    {
        try {
            $newProfesores = $this->container->get('app.entity.handler')->post(
                $request->request->all(),
                self::NOMBRE_ENTIDAD
            );
            $routeOptions = array(
                    'id' => $newProfesores->getId(),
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
     * Actualiza una registro de Profesor existente o Crea un nuevo registro de Profesor.
     *
     * @ApiDoc(
     *   section = "Profesor",
     *   description = "Actualiza una registro de Profesor existente o Crea un nuevo registro de Profesor.",
     *   parameters={
     *      {"name"="nombre", "dataType"="string", "required"=true, "description"="nombre del Profesor"},
     *      {"name"="telefono", "dataType"="string", "required"=true, "description"="telefono del Profesor"},
     *      {"name"="email", "dataType"="string", "required"=true, "description"="email del Profesor"},
     *      {"name"="celular", "dataType"="string", "required"=true, "description"="celular del Profesor"},
     *      {"name"="datosAcademicos", "dataType"="string", "required"=true, "description"="datosAcademicos del Profesor"},
     *      {"name"="experiencia", "dataType"="string", "required"=true, "description"="experiencia del Profesor"},
     *      {"name"="fechaNacimiento", "dataType"="string", "required"=true, "description"="fechaNacimiento del Profesor"},
     *      {"name"="curp", "dataType"="string", "required"=true, "description"="curp del Profesor"},
     *      {"name"="fechaIngreso", "dataType"="string", "required"=true, "description"="fechaIngreso del Profesor"},
     *      {"name"="activo", "dataType"="boolean", "required"=true, "description"="activo del Profesor"},
     *      {"name"="ciudad", "dataType"="string", "required"=true, "description"="ciudad del Profesor"},
     *      {"name"="municipio", "dataType"="string", "required"=true, "description"="municipio del Profesor"},
     *      {"name"="colonia", "dataType"="string", "required"=true, "description"="colonia del Profesor"},
     *      {"name"="codigoPostal", "dataType"="string", "required"=true, "description"="codigoPostal del Profesor"},
     *      {"name"="numExterior", "dataType"="string", "required"=true, "description"="numExterior del Profesor"},
     *      {"name"="numInterior", "dataType"="string", "required"=true, "description"="numInterior del Profesor"},
     *      {"name"="primerApellido", "dataType"="string", "required"=true, "description"="primer apellido"},
     *      {"name"="segundoApellido", "dataType"="string", "required"=false, "description"="segundoapellido"},
     *      {"name"="discapacidad", "dataType"="boolean", "required"=true, "description"="discapacidad"},
     *      {"name"="lugarNacimiento", "dataType"="string", "required"=false, "description"="lugar de nacimiento del profesor"},
     *      {"name"="idTipoTiempoTrabajo", "dataType"="integer", "required"=true, "description"="ID tipo de tiempo de trabajo de profesor"},
     *      {"name"="idEstatus", "dataType"="integer", "required"=true, "description"="idEstatus del Profesor"},
     *      {"name"="idClasificacion", "dataType"="integer", "required"=true, "description"="idClasificacion del Profesor"},
     *      {"name"="idTipo", "dataType"="integer", "required"=true, "description"="idTipo del Profesor"},
     *      {"name"="idSexo", "dataType"="integer", "required"=true, "description"="idSexo del Profesor"},
     *      {"name"="idSni", "dataType"="integer", "required"=true, "description"="idSni del Profesor"},
     *      {"name"="idGradoAcademico", "dataType"="integer", "required"=true, "description"="idGradoAcademico del Profesor"},
     *      {"name"="idEstadoCivil", "dataType"="integer", "required"=true, "description"="idEstadoCivil del Profesor"},
     *      {"name"="idClasificacionEspecifica", "dataType"="integer", "required"=true, "description"="idClasificacion especifica del Profesor"},
     *      {"name"="idPais", "dataType"="integer", "required"=true, "description"="idTiempoTrabajo del Profesor"},
     *      {"name"="idEntidadFederativa", "dataType"="integer", "required"=true, "description"="idEntidadFederativa del Profesor"},
     *      {"name"="idUsuario", "dataType"="integer", "required"=false, "description"="idUsuario del Profesor"},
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
     * @param int     $id      the Profesor id
     *
     * @return Response
     *
     * @throws NotFoundHttpException when  not exist
     */
    public function putProfesorAction(Request $request, $id)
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
     * Actualiza un registro de Profesores existente.
     *
     * @ApiDoc(
     *   section = "Profesor",
     *   description = "Actualiza un registro de Profesores existente.",
     *   parameters={
     *      {"name"="nombre", "dataType"="string", "required"=true, "description"="nombre del Profesor"},
     *      {"name"="telefono", "dataType"="string", "required"=true, "description"="telefono del Profesor"},
     *      {"name"="email", "dataType"="string", "required"=true, "description"="email del Profesor"},
     *      {"name"="celular", "dataType"="string", "required"=true, "description"="celular del Profesor"},
     *      {"name"="datosAcademicos", "dataType"="string", "required"=true, "description"="datosAcademicos del Profesor"},
     *      {"name"="experiencia", "dataType"="string", "required"=true, "description"="experiencia del Profesor"},
     *      {"name"="fechaNacimiento", "dataType"="string", "required"=true, "description"="fechaNacimiento del Profesor"},
     *      {"name"="curp", "dataType"="string", "required"=true, "description"="curp del Profesor"},
     *      {"name"="fechaIngreso", "dataType"="string", "required"=true, "description"="fechaIngreso del Profesor"},
     *      {"name"="activo", "dataType"="boolean", "required"=true, "description"="activo del Profesor"},
     *      {"name"="ciudad", "dataType"="string", "required"=true, "description"="ciudad del Profesor"},
     *      {"name"="municipio", "dataType"="string", "required"=true, "description"="municipio del Profesor"},
     *      {"name"="colonia", "dataType"="string", "required"=true, "description"="colonia del Profesor"},
     *      {"name"="codigoPostal", "dataType"="string", "required"=true, "description"="codigoPostal del Profesor"},
     *      {"name"="numExterior", "dataType"="string", "required"=true, "description"="numExterior del Profesor"},
     *      {"name"="numInterior", "dataType"="string", "required"=true, "description"="numInterior del Profesor"},
     *      {"name"="primerApellido", "dataType"="string", "required"=true, "description"="primer apellido"},
     *      {"name"="segundoApellido", "dataType"="string", "required"=false, "description"="segundoapellido"},
     *      {"name"="discapacidad", "dataType"="boolean", "required"=true, "description"="discapacidad"},
     *      {"name"="lugarNacimiento", "dataType"="string", "required"=false, "description"="lugar de nacimiento del profesor"},
     *      {"name"="idTipoTiempoTrabajo", "dataType"="integer", "required"=true, "description"="ID tipo de tiempo de trabajo de profesor"},
     *      {"name"="idEstatus", "dataType"="integer", "required"=true, "description"="idEstatus del Profesor"},
     *      {"name"="idClasificacion", "dataType"="integer", "required"=true, "description"="idClasificacion del Profesor"},
     *      {"name"="idTipo", "dataType"="integer", "required"=true, "description"="idTipo del Profesor"},
     *      {"name"="idSexo", "dataType"="integer", "required"=true, "description"="idSexo del Profesor"},
     *      {"name"="idSni", "dataType"="integer", "required"=true, "description"="idSni del Profesor"},
     *      {"name"="idGradoAcademico", "dataType"="integer", "required"=true, "description"="idGradoAcademico del Profesor"},
     *      {"name"="idEstadoCivil", "dataType"="integer", "required"=true, "description"="idEstadoCivil del Profesor"},
     *      {"name"="idClasificacionEspecifica", "dataType"="integer", "required"=true, "description"="idClasificacion especifica del Profesor"},
     *      {"name"="idPais", "dataType"="integer", "required"=true, "description"="idTiempoTrabajo del Profesor"},
     *      {"name"="idEntidadFederativa", "dataType"="integer", "required"=true, "description"="idEntidadFederativa del Profesor"},
     *      {"name"="idUsuario", "dataType"="integer", "required"=false, "description"="idUsuario del Profesor"},
     *   },
     *   statusCodes = {
     *     204 = "Codigo generado cuando la consulta actualiza un Registro",
     *     400 = "Codigo generado cuando la consulta responde con errores."
     *   }
     * )
     *
     *
     * @param Request $request the request object
     * @param int     $id      the Profesor id
     *
     * @return Response
     *
     * @throws NotFoundHttpException when Profesor not exist
     */
    public function patchProfesorAction(Request $request, $id)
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
     * Elimina un registro de Profesor existente.
     *
     * @ApiDoc(
     *   section = "Profesor",
     *   description = "Elimina un registro de Profesor existente.",
     *   statusCodes = {
     *     204 = "Codigo generado cuando la consulta actualiza un Registro",
     *     400 = "Codigo generado cuando la consulta responde con errores."
     *   }
     * )
     *
     *
     * @param int     $id      the Profesor id
     *
     * @return Response
     *
     * @throws NotFoundHttpException when Profesor not exist
     */
    public function deleteProfesorAction($id)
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
     * Busca un registro de Profesor o lanza una excepci�n 404.
     *
     * @param mixed $id
     *
     * @return Profesores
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
        
        for($col = 'A'; $col !== 'AE'; $col++) {
            $activeSheet->getColumnDimension($col)->setAutoSize(true);
        }
        
        $drawingobject->setPath('./img/formatos/logo.png');
        $drawingobject->setCoordinates('A1');
        $drawingobject->setWorksheet($activeSheet);
        
        $activeSheet->setCellValue('B1', 'Lista de profesores');
        $activeSheet->getStyle('B1')->applyFromArray($styleEncabezado);        

        $i = 4;
        $activeSheet->getStyle('A'.$i.':AD'.$i)->applyFromArray($styleHead);
        $activeSheet->setCellValue('A'.$i, 'Nombre');
        $activeSheet->setCellValue('B'.$i, 'Teléfono');
        $activeSheet->setCellValue('C'.$i, 'Correo electrónico');
        $activeSheet->setCellValue('D'.$i, 'Celular');
        $activeSheet->setCellValue('E'.$i, 'Datos académicos');
        $activeSheet->setCellValue('F'.$i, 'Experiencia');
        $activeSheet->setCellValue('G'.$i, 'Fecha de nacimiento');
        $activeSheet->setCellValue('H'.$i, 'Curp');
        $activeSheet->setCellValue('I'.$i, 'Fecha de ingreso');
        $activeSheet->setCellValue('J'.$i, 'Activo ');;
        $activeSheet->setCellValue('K'.$i, 'Ciudad');
        $activeSheet->setCellValue('L'.$i, 'Municipio');
        $activeSheet->setCellValue('M'.$i, 'Colonia');
        $activeSheet->setCellValue('N'.$i, 'Codigo postal');
        $activeSheet->setCellValue('O'.$i, 'Número exterior');
        $activeSheet->setCellValue('P'.$i, 'Número interior');
        $activeSheet->setCellValue('Q'.$i, 'Discapacidad');
        $activeSheet->setCellValue('R'.$i, 'Lugar de nacimiento');
        $activeSheet->setCellValue('S'.$i, 'Tipo de tiempo trabajo');
        $activeSheet->setCellValue('T'.$i, 'Estatus');
        $activeSheet->setCellValue('U'.$i, 'Clasificación');
        $activeSheet->setCellValue('V'.$i, 'Tipo');
        $activeSheet->setCellValue('W'.$i, 'Sexo');
        $activeSheet->setCellValue('X'.$i, 'Sni');
        $activeSheet->setCellValue('Y'.$i, 'Grado académico');
        $activeSheet->setCellValue('Z'.$i, 'Estado civil');
        $activeSheet->setCellValue('AA'.$i, 'Clasificación especifica');
        $activeSheet->setCellValue('AB'.$i, 'País');
        $activeSheet->setCellValue('AC'.$i, 'Entidad federativa');
        $activeSheet->setCellValue('AD'.$i, 'Usuario');


        $i++;
        foreach ($listaElementos as $elemento) {
            $activeSheet->setCellValue('A'.$i, $elemento->getNombreCompleto());
            $activeSheet->setCellValue('B'.$i, $elemento->getTelefono());
            $activeSheet->setCellValue('C'.$i, $elemento->getEmail());
            $activeSheet->setCellValue('D'.$i, $elemento->getCelular());
            $activeSheet->setCellValue('E'.$i, $elemento->getDatosAcademicos());
            $activeSheet->setCellValue('F'.$i, $elemento->getExperiencia());
            $activeSheet->setCellValue('G'.$i, $elemento->getFechaNacimiento());
            $activeSheet->setCellValue('H'.$i, $elemento->getCurp());
            $activeSheet->setCellValue('I'.$i, $elemento->getFechaIngreso());
            $activeSheet->setCellValue('J'.$i, $elemento->getActivo()? 'Si' : 'No');
            $activeSheet->setCellValue('K'.$i, $elemento->getCiudad());
            $activeSheet->setCellValue('L'.$i, $elemento->getMunicipio());
            $activeSheet->setCellValue('M'.$i, $elemento->getColonia());
            $activeSheet->setCellValue('N'.$i, $elemento->getCodigoPostal());
            $activeSheet->setCellValue('O'.$i, $elemento->getNumExterior());
            $activeSheet->setCellValue('P'.$i, $elemento->getNumInterior());
            $activeSheet->setCellValue('Q'.$i, $elemento->getDiscapacidad()? 'Si' : 'No');
            $activeSheet->setCellValue('R'.$i, $elemento->getLugarNacimiento());
            $activeSheet->setCellValue('S'.$i, ($elemento->getIdTipoTiempoTrabajo()) ? $elemento->getIdTipoTiempoTrabajo()->getValor() : '');
            $activeSheet->setCellValue('T'.$i, ($elemento->getIdEstatus()) ? $elemento->getIdEstatus()->getValor() : '');
            $activeSheet->setCellValue('U'.$i, ($elemento->getIdClasificacion()) ? $elemento->getIdClasificacion()->getValor() : '');
            $activeSheet->setCellValue('V'.$i, ($elemento->getIdTipo()) ? $elemento->getIdTipo()->getValor() : '');
            $activeSheet->setCellValue('W'.$i, ($elemento->getIdSexo()) ? $elemento->getIdSexo()->getValor() : '');
            $activeSheet->setCellValue('X'.$i, ($elemento->getIdSni()) ? $elemento->getIdSni()->getValor() : '');
            $activeSheet->setCellValue('Y'.$i, ($elemento->getIdGradoAcademico()) ? $elemento->getIdGradoAcademico()->getValor() : '');
            $activeSheet->setCellValue('Z'.$i, ($elemento->getIdEstadoCivil()) ? $elemento->getIdEstadoCivil()->getValor() : '');
            $activeSheet->setCellValue('AA'.$i, ($elemento->getIdClasificacionEspecifica()) ? $elemento->getIdClasificacionEspecifica()->getValor() : '');
            $activeSheet->setCellValue('AB'.$i, ($elemento->getIdPais()) ? $elemento->getIdPais()->getValor() : '');
            $activeSheet->setCellValue('AC'.$i, ($elemento->getIdEntidadFederativa()) ? $elemento->getIdEntidadFederativa()->getValor() : '');
            $activeSheet->setCellValue('AD'.$i, ($elemento->getIdUsuario()) ? $elemento->getIdUsuario()->getUsername() : '');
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
            'formatos/profesor.html.twig',
            array(
                'profesores' => $listaElementos
            )
        );

        $pdf_filename = tempnam(sys_get_temp_dir(), "pdf");
        $pdf = new TCPDF('L', 'mm', 'Legal', true, 'UTF-8', false);

          $PDF_HEADER_LOGO = "../../../../../web/img/formatos/logo.png";//any image file. check correct path.
        $PDF_HEADER_LOGO_WIDTH = "45";
        $PDF_HEADER_TITLE = "Lista de profesores";
        $PDF_HEADER_STRING = "";


        $pdf->setHeaderFont(Array(PDF_FONT_NAME_MAIN, "right", "18"));
       $pdf->SetHeaderData($PDF_HEADER_LOGO, $PDF_HEADER_LOGO_WIDTH, $PDF_HEADER_TITLE, $PDF_HEADER_STRING,array(0,0,0),array(255,255,255));
        $pdf->SetHeaderMargin(10);


        $pdf->setCreator('COLSAN');
        $pdf->setPrintHeader(true);
        $pdf->setPrintFooter(false);
        $pdf->SetMargins(PDF_MARGIN_LEFT, 35, PDF_MARGIN_RIGHT);
        $pdf->SetAutoPageBreak(TRUE, 35);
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

