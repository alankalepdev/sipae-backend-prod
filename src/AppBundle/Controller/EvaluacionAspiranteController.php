<?php
/**
 * Created by Joe Third.
 * User: joe
 * Date: 28/03/2016
 * Time: 08:10 PM
 */

namespace AppBundle\Controller;

use AppBundle\Entity\EvaluacionAspirante;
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
use JMS\Serializer\SerializationContext;
use JMS\Serializer\SerializerBuilder;

class EvaluacionAspiranteController extends FOSRestController
{
    const NOMBRE_ENTIDAD = 'EvaluacionAspirante';
    /**
     * Lista todas las listas EvaluacionAspirante.
     *
     * @ApiDoc(
     *   section = "EvaluacionAspirante",
     *   description = "Lista todas las listas EvaluacionAspirante.",
     *   statusCodes = {
     *     200 = "Codigo generado cuando la consulta fue correcta",
     *   }
     * )
     *
     * @Annotations\QueryParam(name="pagina", requirements="d+", nullable=true, description="Pagina desde la cual comienza la lista de EvaluacionAspirante")
     * @Annotations\QueryParam(name="limit", requirements="d+", nullable=true, description="Cuantos registros debe regresar por pagina")
     * @Annotations\QueryParam(name="criterios", nullable=true, description="Criterios de busqueda(campo~valor:IGUAL,campo2~valor:LIKE)")
     * @Annotations\QueryParam(name="ordenamiento", nullable=true, description="Criterios de ordenamiento(campo:ASC,campo2:DESC)")
     *
     * @param Request $request      the request object
     *
     * @return array
     */
    public function getEvaluacionAspirantesAction(Request $request)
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
     * Obtiene un registro de un EvaluacionAspirante,
     *
     * @ApiDoc(
     *   section = "EvaluacionAspirante",
     *   description = "Obtiene un registro de un registro EvaluacionAspirante con un identificador($id)",
     *   output = "AppBundle\Entity\EvaluacionAspirante",
     *   statusCodes = {
     *     200 = "Codigo generado cuando la consulta fue correcta",
     *     404 = "Codigo generado cuando la consulta no encontrada registros"
     *   }
     * )
     *
     *
     * @param int $id Identificador del EvaluacionAspirante
     *
     * @return Response
     *
     * @throws NotFoundHttpException cuando no existe el registro
     */
    public function getEvaluacionAspiranteAction($id)
    {
        $evaluacionAspirante = $this->getOr404($id);
        $serializer = SerializerBuilder::create()->build();
        $jsonContent = $serializer->serialize($evaluacionAspirante, 'json',
            SerializationContext::create()->enableMaxDepthChecks());
        return json_decode($jsonContent, true);
    }

    /**
     * Crea una lista EvaluacionAspirante con el nombre ingresado
     *
     * @ApiDoc(
     *   section = "EvaluacionAspirante",
     *   description = "Crea una lista EvaluacionAspirante con el nombre ingresado.",
     *   parameters={
     *      {"name"="consideraciones", "dataType"="string", "required"=true, "description"="Consideraciones"},
     *      {"name"="prioridad", "dataType"="integer", "required"=true, "description"="Prioridad"},
     *      {"name"="dictamen", "dataType"="boolean", "required"=true, "description"="Dictamen"},
     *      {"name"="calificacionEntrevista", "dataType"="float", "required"=false, "description"="calificacionEntrevista"},
     *      {"name"="calificacionCeneval", "dataType"="integer", "required"=false, "description"="calificacionCENEVAL"},
     *      {"name"="calificacionFinal", "dataType"="float", "required"=false, "description"="calificacionFinal"},
     *      {"name"="entrevista", "dataType"="boolean", "required"=true, "description"="entrevista de EvaluacionCurricular"},
     *      {"name"="coordinador", "dataType"="boolean", "required"=true, "description"="coordinador de EvaluacionCurricular"},
     *      {"name"="idEstudiante", "dataType"="integer", "required"=true, "description"="ID del EStudiante"},
     *      {"name"="idProfesor", "dataType"="integer", "required"=true, "description"="idProfesor de EvaluacionCurricular"},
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
    public function postEvaluacionAspiranteAction(Request $request)
    {
        try {
            $newEvaluacionAspirante = $this->container->get('app.entity.handler')->post(
                $request->request->all(),
                self::NOMBRE_ENTIDAD
            );
            $routeOptions = array(
                    'id' => $newEvaluacionAspirante->getId(),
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
     * Actualiza una lista EvaluacionAspirante existente o Crea una lista EvaluacionAspirante con la informacion proporcionada.
     *
     * @ApiDoc(
     *   section = "EvaluacionAspirante",
     *   description = "Actualiza una lista EvaluacionAspirante existente o Crea una lista EvaluacionAspirante con la informacion proporcionada.",
     *   parameters={
     *      {"name"="consideraciones", "dataType"="string", "required"=true, "description"="Consideraciones"},
     *      {"name"="prioridad", "dataType"="integer", "required"=true, "description"="Prioridad"},
     *      {"name"="dictamen", "dataType"="boolean", "required"=true, "description"="Dictamen"},
     *      {"name"="calificacionEntrevista", "dataType"="float", "required"=false, "description"="calificacionEntrevista"},
     *      {"name"="calificacionCeneval", "dataType"="integer", "required"=false, "description"="calificacionCENEVAL"},
     *      {"name"="calificacionFinal", "dataType"="float", "required"=false, "description"="calificacionFinal"},
     *      {"name"="entrevista", "dataType"="boolean", "required"=true, "description"="entrevista de EvaluacionCurricular"},
     *      {"name"="coordinador", "dataType"="boolean", "required"=true, "description"="coordinador de EvaluacionCurricular"},
     *      {"name"="idEstudiante", "dataType"="integer", "required"=true, "description"="ID del EStudiante"},
     *      {"name"="idProfesor", "dataType"="integer", "required"=true, "description"="idProfesor de EvaluacionCurricular"},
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
     * @param int     $id      the EvaluacionAspirante id
     *
     * @return Response
     *
     * @throws NotFoundHttpException when  not exist
     */
    public function putEvaluacionAspiranteAction(Request $request, $id)
    {
        try {
            if (!($evaluacionAspirante = $this->container->get('app.entity.handler')->get($id, self::NOMBRE_ENTIDAD))) {
                $statusCode = Codes::HTTP_CREATED;
                $evaluacionAspirante = $this->container->get('app.entity.handler')->post(
                    $request->request->all(),
                    self::NOMBRE_ENTIDAD
                );
            } else {
                $statusCode = Codes::HTTP_NO_CONTENT;
                $evaluacionAspirante = $this->container->get('app.entity.handler')->put(
                    $evaluacionAspirante,
                    $request->request->all(),
                    self::NOMBRE_ENTIDAD
                );
            }
            $routeOptions = array(
                'id' => $evaluacionAspirante->getId(),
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
     * Actualiza una lista EvaluacionAspirante existente con la informacion proporcionada.
     *
     * @ApiDoc(
     *   section = "EvaluacionAspirante",
     *   description = "Actualiza una lista EvaluacionAspirante existente con la informacion proporcionada.",
     *   parameters={
     *      {"name"="consideraciones", "dataType"="string", "required"=true, "description"="Consideraciones"},
     *      {"name"="prioridad", "dataType"="integer", "required"=true, "description"="Prioridad"},
     *      {"name"="dictamen", "dataType"="boolean", "required"=true, "description"="Dictamen"},
     *      {"name"="calificacionEntrevista", "dataType"="float", "required"=false, "description"="calificacionEntrevista"},
     *      {"name"="calificacionCeneval", "dataType"="integer", "required"=false, "description"="calificacionCENEVAL"},
     *      {"name"="calificacionFinal", "dataType"="float", "required"=false, "description"="calificacionFinal"},
     *      {"name"="entrevista", "dataType"="boolean", "required"=true, "description"="entrevista de EvaluacionCurricular"},
     *      {"name"="coordinador", "dataType"="boolean", "required"=true, "description"="coordinador de EvaluacionCurricular"},
     *      {"name"="idEstudiante", "dataType"="integer", "required"=true, "description"="ID del EStudiante"},
     *      {"name"="idProfesor", "dataType"="integer", "required"=true, "description"="idProfesor de EvaluacionCurricular"},
     *   },
     *   statusCodes = {
     *     204 = "Codigo generado cuando la consulta actualiza un Registro",
     *     400 = "Codigo generado cuando la consulta responde con errores."
     *   }
     * )
     *
     *
     * @param Request $request the request object
     * @param int     $id      the EvaluacionAspirante id
     *
     * @return Response
     *
     * @throws NotFoundHttpException when EvaluacionAspirante not exist
     */
    public function patchEvaluacionAspiranteAction(Request $request, $id)
    {
        try {
            $evaluacionAspirante = $this->container->get('app.entity.handler')->patch(
                $this->getOr404($id),
                $request->request->all(),
                self::NOMBRE_ENTIDAD
            );
            $routeOptions = array(
                'id' => $evaluacionAspirante->getId(),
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
     * Elimina una lista EvaluacionAspirante existente.
     *
     * @ApiDoc(
     *   section = "EvaluacionAspirante",
     *   description = "Elimina una lista EvaluacionAspirante existente",
     *   statusCodes = {
     *     204 = "Codigo generado cuando la consulta actualiza un Registro",
     *     400 = "Codigo generado cuando la consulta responde con errores."
     *   }
     * )
     *
     *
     * @param int     $id      the EvaluacionAspirante id
     *
     * @return Response
     *
     * @throws NotFoundHttpException when EvaluacionAspirante not exist
     */
    public function deleteEvaluacionAspiranteAction($id)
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
     * Obtiene los resultados de la evaluacion de EvaluacionAspirante para un id de promocion
     *
     * @ApiDoc(
     *   section = "EvaluacionAspirante",
     *   description = "Genera y actualiza entidades para evaluacion aspirante con id de promocion",
     *   statusCodes = {
     *     200 = "Codigo generado cuando la consulta se ejecuto correctamente",
     *     404 = "Codigo generado cuando la consulta responde con errores."
     *   }
     * )
     * @param int $id Identificador de la promocion
     *
     * @return Response
     * 
     * @throws NotFoundHttpException when EvaluacionAspirante not exist
     *
     */
    public function getEvaluacionAspiranteResultadosAction($id)
    {
        $this->getEntidadOr404($id, 'Promociones');
        //Este closure retorna codigo de error con code y message especificado
        $errorEvaluacion = function($code=null, $message){
            if(!$code){
                $code = Codes::HTTP_NOT_FOUND;
            }

            return $response = new Response(
                json_encode(["code" => $code, "message" => $message]),
                $code,
                array('content-type' => 'application/json')
            );
        };

        $calificacionSuma = function($calificacionesArray){
            $calificacionSuma = 0;
           foreach ($calificacionesArray as $calificacion) {
                $calificacionSuma +=  $calificacion;
           }
           if($calificacionSuma >= 100){
                $calificacionSuma = 100;
           }
            return round($calificacionSuma, 2); //Redondeo a 2 decimales
        };

        $calificacionPorcentaje = function($calificacion, $porcentaje, $rango = 10){
            if($rango !== 0){
                return ($calificacion/$rango)*$porcentaje;
            }
            else{
                return 0;
            }
        };

        $em = $this->getDoctrine()->getEntityManager();

        $ejecutarQuery = function($query, $parametros = [], $singleScalar = false)use($em){
            $query = $em->createQuery($query);
            if(!empty($parametros)){
                $query->setParameters($parametros);
            }
            if($singleScalar){
                return $query->getSingleScalarResult();
            }
            return $query->getResult();
        };
        //Se buscan las calificaciones de cada evaluacion aspirante
        $listaResultadosEvaluacion  = $ejecutarQuery("SELECT 
                        ea.id idEvaluacionAspirante,
                        e.id idEstudiante,
                        ea.calificacionEntrevista calificacionEntrevista, 
                        ea.calificacionCeneval calificacionCeneval
                    FROM AppBundle\Entity\EvaluacionAspirante ea
                    JOIN ea.idEstudiante e
                    WHERE e.idPromocion=:idPromocion AND e.idEstatus=:idEstatus AND ea.idEstudiante=e.id AND ea.coordinador=:coordinador", 
                    ['idPromocion' => $id, 'idEstatus' => 1103, 'coordinador' => true]);
      
        if(empty($listaResultadosEvaluacion)){
            return $response = $errorEvaluacion(Codes::HTTP_NOT_FOUND, "No existen registros de evaluacion aspirante con la promocion ".$id." y con el idEstatus 1103 de estudiante");
        }

        //Se buscan las calificaciones de cada evaluacion curricular aspirante
        $listaResultadosEvaluacionCurricular = $ejecutarQuery("SELECT 
                        e.id idEstudiante,
                        ec.calificacionEnsayo calificacionEnsayo 
                    FROM AppBundle\Entity\EvaluacionCurricular ec
                    JOIN ec.idEstudiante e
                    WHERE e.idPromocion=:idPromocion AND e.idEstatus= :idEstatus AND ec.idEstudiante=e.id  AND ec.coordinador = :coordinador", 
                    ['idPromocion' => $id, 'idEstatus' => 1103, 'coordinador' => true]);

        $calificacionMaximaCeneval = $ejecutarQuery("SELECT 
                        MAX(ea.calificacionCeneval) calificacionMaxima
                    FROM AppBundle\Entity\EvaluacionAspirante ea
                    JOIN ea.idEstudiante e
                    WHERE e.idPromocion= :idPromocion AND e.idEstatus= :idEstatus AND ea.idEstudiante=e.id  AND ea.coordinador = :coordinador", 
                    ['idPromocion' => $id, 'idEstatus' => 1103, 'coordinador' => true], true);
        
        $listaResultadosCalificacionEnsayo = [];
        foreach($listaResultadosEvaluacionCurricular as $resultados){
            $listaResultadosCalificacionEnsayo[$resultados['idEstudiante']] = $resultados['calificacionEnsayo'];
        }

        $listaResultados = [];
        $listaResultadosOriginal = []; //Lista que tendra todos los id de evaluacion aspirante con su calificacion final
        foreach ($listaResultadosEvaluacion as $resultados) {
            $calificacionPorcentajeEnsayo = 0;
            
            if(!array_key_exists($resultados['idEstudiante'], $listaResultadosCalificacionEnsayo)){
                return $response = $errorEvaluacion(Codes::HTTP_NOT_FOUND, "No existe una evaluacion curricular con el id de estudiante:".$resultados['idEstudiante']);
            }
                $calificacionPorcentajeEnsayo = $listaResultadosCalificacionEnsayo[$resultados['idEstudiante']]; //$calificacionPorcentaje($resultados['calificacionEnsayo'],35);
                $calificacionPorcentajeEnsayo = $calificacionPorcentaje($calificacionPorcentajeEnsayo, 35);
            
            if(is_null($calificacionPorcentajeEnsayo)){
                return $response = $errorEvaluacion(Codes::HTTP_NOT_FOUND, "El estudiante no tiene calificacion de ensayo registrada en su evaluacion curricular con idEstudiante:".$resultados['idEstudiante'] );
            }

            if(is_null($resultados['calificacionEntrevista'])){
                return $response = $errorEvaluacion(Codes::HTTP_NOT_FOUND, "El estudiante no tiene calificacion de entrevista registrada en su evaluacion aspirante con idEstudiante:".$resultados['idEstudiante']);
            }
             if(is_null($resultados['calificacionCeneval'])){
                return $response = $errorEvaluacion(Codes::HTTP_NOT_FOUND, "El estudiante no tiene calificacion ceneval registrada en su evaluacion aspirante con IdEstudiante:".$resultados['idEstudiante']);
            }
            $calificacionPorcentajeEntrevista = $calificacionPorcentaje($resultados['calificacionEntrevista'], 30);
            $calificacionPorcentajeCeneval = $calificacionPorcentaje($resultados['calificacionCeneval'], 35, $calificacionMaximaCeneval);

            $calificacionFinal = $calificacionSuma([
                $calificacionPorcentajeEnsayo,
                $calificacionPorcentajeEntrevista,
                $calificacionPorcentajeCeneval]);

            $idEstudiante = $resultados['idEstudiante'];
            $listaResultados[$idEstudiante] = $calificacionFinal;
            $listaResultadosOriginal[$resultados['idEvaluacionAspirante']] = $calificacionFinal;
        }

        //Obtiene el cupo maximo de la convocatoria de la promocion
        $cupoMaximo = $ejecutarQuery("SELECT 
                        c.cupoMaximo cupoMaximo
                    FROM AppBundle\Entity\Convocatoria c
                    WHERE c.idPromocion=:idPromocion", ['idPromocion' => $id]);

        if(empty($cupoMaximo)){
           return $response = $errorEvaluacion(Codes::HTTP_NOT_FOUND, "No existe un registro de convocatoria con la promocion especificada");
        }
        else{
            $cupoMaximo = reset($cupoMaximo)['cupoMaximo'];//Obtiene el primer elemento de lista cupoMaximo
            if($cupoMaximo == null or $cupoMaximo === 0){
                return $response = $errorEvaluacion(Codes::HTTP_NOT_FOUND, "La convocatoria tiene un cupoMaximo de 0 o no tiene cupoMaximo");
            }
        }
        //Ordena de mayor a menor segun calificacion final y obtiene maxima cantidad para inscripciones
        arsort($listaResultados);
        arsort($listaResultadosOriginal);
        $listaResultados = array_slice($listaResultados, 0, $cupoMaximo, true);

        $prioridad = 1;
        //Actualiza todos los registros EvaluacionAspirante y les pone prioridad y calificacion final
        foreach($listaResultadosOriginal as $idEvaluacionAspirante => $calificacionFinal){
            $ejecutarQuery("UPDATE AppBundle\Entity\EvaluacionAspirante ea
                    SET ea.prioridad = :prioridad,
                     ea.calificacionFinal = :calificacionFinal
                    WHERE ea.id = :idEvaluacionAspirante", 
                    ['prioridad' => $prioridad, 
                     'calificacionFinal' => $calificacionFinal,
                     'idEvaluacionAspirante' => $idEvaluacionAspirante]);
            $prioridad +=1;
        }

        //Se actualizan estatus de solo los estudiantes que estuvieron dentro del cupo maximo
        foreach ($listaResultados as $idEstudiante => $calificacion) {
         $ejecutarQuery("UPDATE AppBundle\Entity\Estudiantes e 
                    SET e.idEstatus=1002
                    WHERE e.id= :idEstudiante", ['idEstudiante' => $idEstudiante]);
        }

        // $ejecutarQuery("UPDATE AppBundle\Entity\Estudiantes e 
        //             SET e.idEstatus=1002
        //             WHERE e.id IN (:ids) AND e.idPromocion = :idPromocion", ['ids' => array_keys($listaResultados), 'idPromocion' => $id]);
       
         $listaPrioridades = $ejecutarQuery("SELECT 
                        e.id idEstudiante,
                        ea.prioridad prioridad,
                        ea.calificacionFinal calif 
                    FROM AppBundle\Entity\EvaluacionAspirante ea
                    JOIN ea.idEstudiante e
                    WHERE e.idPromocion=:idPromocion AND e.idEstatus= :idEstatus AND ea.idEstudiante=e.id  AND ea.coordinador = :coordinador", 
                    ['idPromocion' => $id, 'idEstatus' => 1002, 'coordinador' => true]);


        return $response = new Response(
                json_encode(['Code' => Codes::HTTP_OK,
                            'message:' => 'los registros se han actualizado', 
                            'cupoMaximo' => $cupoMaximo,
                            'calificacionMaximaCeneval' => $calificacionMaximaCeneval,
                            'listaPrioridades' => $listaPrioridades]),
                Codes::HTTP_OK,
                array('content-type' => 'application/json')
            );
    }

    /**
     * Busca un registro EvaluacionAspirante o lanza una excepci�n 404.
     *
     * @param mixed $id
     *
     * @return EvaluacionAspirante
     *
     * @throws NotFoundHttpException
     */
    protected function getOr404($id)
{
    if (!($evaluacionAspirante = $this->container->get('app.entity.handler')->get($id, self::NOMBRE_ENTIDAD))) {
        throw new NotFoundHttpException(sprintf('El recurso \'%s\' no fue encontrado.',$id));
    }
    return $evaluacionAspirante;
}

    /**
     * Busca un registro o lanza una excepción 404.
     *
     * @param mixed $id
     *
     * @param string $nombreEntidad
     *
     * @return Estudiantes
     *
     * @throws NotFoundHttpException
     */
    protected function getEntidadOr404($id, $nombreEntidad)
    {
        if (!($convenio = $this->container->get('app.entity.handler')->get($id, $nombreEntidad))) {
            throw new NotFoundHttpException(sprintf('El recurso \'%s\' no fue encontrado.',$id));
        }

        return $convenio;
    }

    public function exportPDF($listaElementos, $request){
        $html = $this->renderView(
            'formatos/evaluacion_aspirante.html.twig',
            array(
                'evaluacionAspirantes' => $listaElementos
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
        $activeSheet->setCellValue('A1', 'consideraciones');
        $activeSheet->setCellValue('B1', 'prioridad ');
        $activeSheet->setCellValue('C1', 'dictamen');
        $activeSheet->setCellValue('D1', 'coordinador');
        $activeSheet->setCellValue('E1', 'idEstudiante');
        $activeSheet->setCellValue('F1', 'idProfesor');

        $i = 2;
        foreach ($listaElementos as $elemento) {
            $activeSheet->setCellValue('A'.$i, $elemento->getConsideraciones());
            $activeSheet->setCellValue('B'.$i, $elemento->getPrioridad());
            $activeSheet->setCellValue('C'.$i, $elemento->getDictamen());
            $activeSheet->setCellValue('D'.$i, $elemento->getCoordinador());
            $activeSheet->setCellValue('B'.$i, ($elemento->getIdEstudiante()) ? $elemento->getIdDatosPersonales()->getNombreCompleto() : '');
            $activeSheet->setCellValue('F'.$i, ($elemento->getIdProfesor()) ? $elemento->getIdProfesor()->getNombreCompleto() : '');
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

    private function FolioSolicitud($elemento)
    {       ($elemento->getIdEstudiante())?
            $folioSolicitud = 'C'. 
            $this->ValidacionAnio($elemento).
            '/'.
            $this->ValidacionAbreviatura($elemento).
            '-'.
            $this->ValidacionConsecutivo($elemento).
            $this->ValidacionExtranjero($elemento):
            $folioSolicitud='';
        return $folioSolicitud;

    }

    private function ValidacionConsecutivo($elemento){
        return ($elemento->getIdEstudiante()->getIdFolioSolicitud())?
            $elemento->getIdEstudiante()->getIdFolioSolicitud()->getConsecutivo():
            '';
    }

    private function ValidacionAnio($elemento){
        return ($elemento->getIdEstudiante()->getIdFolioSolicitud())?
            $elemento->getIdEstudiante()->getIdFolioSolicitud()->getAnio():
            '';
    }

    private function ValidacionAbreviatura($elemento){
        return ($elemento->getIdEstudiante()->getIdFolioSolicitud())?
            $elemento->getIdEstudiante()->getIdFolioSolicitud()->getIdProgramaDocente()->getAbreviatura():
            '';
    }

    private function ValidacionExtranjero($elemento){
        return ($elemento->getIdEstudiante()->getIdDatosPersonales()->getIdNacionalidad())?
            $elemento->getIdEstudiante()->getIdDatosPersonales()->getIdNacionalidad()->getValor()=='Extranjero' ? 'E': '':
            '';
    }

    private function NombreCompleto($elemento)
    {
        ($elemento->getIdEstudiante()->getIdDatosPersonales())?
            $nombreCompleto = $elemento->getIdEstudiante()->getIdDatosPersonales()->getNombre() . ' ' .
            $elemento->getIdEstudiante()->getIdDatosPersonales()->getPrimerApellido() . ' ' .
            $elemento->getIdEstudiante()->getIdDatosPersonales()->getSegundoApellido():
            $nombreCompleto='';
        return $nombreCompleto;
    }
    
    private function UltimaActualizacion($elemento){
        return ($elemento->getIdEstudiante()->getIdFolioSolicitud())?
            $elemento->getIdEstudiante()->getIdFolioSolicitud()->getUltimaActualizacion()->format('Y-m-d H:i'):
            '';
    }
}

