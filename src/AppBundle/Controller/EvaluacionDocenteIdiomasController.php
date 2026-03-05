<?php
/**
 * Created by Joe Third.
 * User: joe
 * Date: 29/03/2016
 * Time: 10:44 AM
 */

namespace AppBundle\Controller;

use AppBundle\Entity\Folios;
use AppBundle\Entity\CatEstatusCatalogos;
use AppBundle\Entity\Estudiantes;
use AppBundle\Entity\ProgramaDocente;
use AppBundle\Entity\Promociones;
use AppBundle\Exception\InvalidFormException;
use AppBundle\Exception\BaseDatosException;
use AppBundle\Util\Ticket;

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

class EvaluacionDocenteIdiomasController extends FOSRestController
{
    const NOMBRE_ENTIDAD = 'EvaluacionDocenteIdiomas';
    const ENTIDAD_GRUPO_IDIOMA = 'GruposIdiomas';
    const ENTIDAD_ESTUDIANTE = 'Estudiantes';
    const ENTIDAD_ESTATUS = 'CatEstatusCatalogos';

    /**
     * Lista todas las listas EvaluacionDocenteIdiomas.
     *
     * @ApiDoc(
     *   section = "EvaluacionDocenteIdiomas",
     *   description = "Lista todas las listas EvaluacionDocenteIdiomas.",
     *   statusCodes = {
     *     200 = "Codigo generado cuando la consulta fue correcta",
     *   }
     * )
     *
     * @Annotations\QueryParam(name="pagina", requirements="d+", nullable=true, description="Pagina desde la cual comienza la lista de FolioSolicitud")
     * @Annotations\QueryParam(name="limit", requirements="d+", nullable=true, description="Cuantos registros debe regresar por pagina")
     * @Annotations\QueryParam(name="criterios", nullable=true, description="Criterios de busqueda(campo~valor:IGUAL,campo2~valor:LIKE)")
     * @Annotations\QueryParam(name="ordenamiento", nullable=true, description="Criterios de ordenamiento(campo:ASC,campo2:DESC)")
     *
     * @param Request $request      the request object
     *
     * @return array
     */
    public function getEvaluacionesDocenteIdiomasAction(Request $request)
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
        //$urlBaseExport = $this->getUrlBaseUrl($request->getUri());
        $urlBaseExport = null;
        $resultados = $this->container->get('app.entity.handler')
            ->all(self::NOMBRE_ENTIDAD,$urlBaseExport, $limit, $pagina, $criterios, $ordenamiento);
        return $resultados;
    }

    /**
     *
     * Obtiene un registro de un EvaluacionDocenteIdiomas,
     *
     * @ApiDoc(
     *   section = "EvaluacionDocenteIdiomas",
     *   description = "Obtiene un registro de un registro EvaluacionDocenteIdiomas con un identificador($id)",
     *   output = "AppBundle\Entity\EvaluacionDocenteIdiomas",
     *   statusCodes = {
     *     200 = "Codigo generado cuando la consulta fue correcta",
     *     404 = "Codigo generado cuando la consulta no encontrada registros"
     *   }
     * )
     *
     *
     * @param int $id Identificador de EvaluacionDocenteIdiomas
     *
     * @return Response
     *
     * @throws NotFoundHttpException cuando no existe el registro
     */
    public function getEvaluacionDocenteIdiomasAction($id)
    {
        $folios = $this->getOr404($id);
        return $folios;
    }

    /**
     * Crea un EvaluacionDocenteIdiomas con el nombre ingresado
     *
     * @ApiDoc(
     *   section = "EvaluacionDocenteIdiomas",
     *   description = "Crea un EvaluacionDocenteIdiomas con el nombre ingresado.",
     *   parameters={
     *      {"name"="idEvaluacionDocenteIdiomasAlumno", "dataType"="integer", "required"=true, "description"="id evaluacion docente idiomas"},
     *      {"name"="idEstudianteGrupoIdioma", "dataType"="integer", "required"=false, "description"="id estudiante grupo idiomas"},
     *      {"name"="profesor", "dataType"="string", "required"=true, "description"="profesor"},
     *      {"name"="observaciones", "dataType"="string", "required"=false, "description"="observaciones"}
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
    public function postEvaluacionDocenteIdiomasAction(Request $request)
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
     * Actualiza una lista EvaluacionDocenteIdiomas existente con la informacion proporcionada.
     *
     * @ApiDoc(
     *   section = "EvaluacionDocenteIdiomas",
     *   description = "Actualiza una lista EvaluacionDocenteIdiomas existente con la informacion proporcionada.",
     *   parameters={
     *      {"name"="idEvaluacionDocenteIdiomasAlumno", "dataType"="integer", "required"=true, "description"="id evaluacion docente idiomas"},
     *      {"name"="profesor", "dataType"="string", "required"=true, "description"="profesor"},
     *      {"name"="observaciones", "dataType"="string", "required"=false, "description"="observaciones"}
     *   },
     *   statusCodes = {
     *     204 = "Codigo generado cuando la consulta actualiza un Registro",
     *     400 = "Codigo generado cuando la consulta responde con errores."
     *   }
     * )
     *
     *
     * @param Request $request the request object
     * @param int     $id      the EvaluacionDocenteIdiomas id
     *
     * @return Response
     *
     * @throws NotFoundHttpException when EvaluacionDocenteIdiomas not exist
     */
    public function patchEvaluacionDocenteIdiomasAction(Request $request, $id)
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
     * Elimina una lista EvaluacionDocenteIdiomas existente.
     *
     * @ApiDoc(
     *   section = "EvaluacionDocenteIdiomas",
     *   description = "Elimina una lista EvaluacionDocenteIdiomas existente",
     *   statusCodes = {
     *     204 = "Codigo generado cuando la consulta actualiza un Registro",
     *     400 = "Codigo generado cuando la consulta responde con errores."
     *   }
     * )
     *
     *
     * @param int     $id      the EvaluacionDocenteIdiomas id
     *
     * @return Response
     *
     * @throws NotFoundHttpException when EvaluacionDocenteIdiomas not exist
     */
    public function deleteEvaluacionDocenteIdiomasAction($id)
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
     * Actualiza una lista EvaluacionDocenteIdiomas existente o Crea una lista EvaluacionDocenteIdiomas con la informacion proporcionada.
     *
     * @ApiDoc(
     *   section = "EvaluacionDocenteIdiomas",
     *   description = "Actualiza una lista EvaluacionDocenteIdiomas existente o Crea una lista EvaluacionDocenteIdiomas con la informacion proporcionada.",
     *   parameters={
     *      {"name"="idEvaluacionDocenteIdiomasAlumno", "dataType"="integer", "required"=true, "description"="id evaluacion docente idiomas"},
     *      {"name"="idEstudianteGrupoIdioma", "dataType"="integer", "required"=false, "description"="id estudiante grupo idiomas"},
     *      {"name"="profesor", "dataType"="string", "required"=true, "description"="profesor"},
     *      {"name"="observaciones", "dataType"="string", "required"=false, "description"="observaciones"}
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
     * @param int     $id      the EvaluacionDocenteIdiomas id
     *
     * @return Response
     *
     * @throws NotFoundHttpException when  not exist
     */
    public function putEvaluacionDocenteIdiomasAction(Request $request, $id)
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
     * Busca un registro EvaluacionDocenteIdiomas o lanza una excepci�n 404.
     *
     * @param mixed $id
     *
     * @return Folios
     *
     * @throws NotFoundHttpException
     */
    protected function getOr404($id)
    {
        if (!($folio = $this->container->get('app.entity.handler')->get($id, self::NOMBRE_ENTIDAD))) {
            throw new NotFoundHttpException(sprintf('El recurso \'%s\' no fue encontrado.',$id));
        }
        return $folio;
    }
    protected function getOr404Estudiante($id){
        if (!($estudiante = $this->container->get('app.entity.handler')->get($id, self::ENTIDAD_ESTUDIANTE))) {
            throw new NotFoundHttpException(sprintf('El recurso \'%s\' no fue encontrado.',$id));
        }
        return $estudiante;
    }

    protected function getOr404GrupoIdioma($id){
        if (!($estudiante = $this->container->get('app.entity.handler')->get($id, self::ENTIDAD_GRUPO_IDIOMA))) {
            throw new NotFoundHttpException(sprintf('El recurso \'%s\' no fue encontrado.',$id));
        }
        return $estudiante;
    }

    /**
     *
     * Obtiene un grafico en pdf de una EvaluacionDocente,
     *
     * @ApiDoc(
     *   section = "EvaluacionDocenteIdiomas",
     *   description = "Obtiene un registro de un registro EvaluacionDocenteIdiomas con un identificador($id)",
     *   parameters={
     *      {"name"="idGrupoIdioma", "dataType"="integer", "required"=true, "description"="ID grupo idioma"},
     *   },
     *   statusCodes = {
     *     200 = "Codigo generado cuando la consulta fue correcta",
     *     404 = "Codigo generado cuando la consulta no encontrada registros"
     *   }
     * )
     *
     *
     *
     * @return Response
     *
     * @throws NotFoundHttpException cuando no existe el registro
     */
    public function getEvaluacionDocenteIdiomaGraficoPdfAction(Request $request)
    {
        $resultadoPDF = '';
        $idGrupoIdioma = $request->get('idGrupoIdioma');  
        $estudianteMateria = $this->getOr404GrupoIdioma($idGrupoIdioma);
        if($estudianteMateria){
            $urlBaseExport = $this->getUrlBaseUrlEntidad($request->getUri());
            $currentUrl = str_replace(strtolower(self::NOMBRE_ENTIDAD), 'exportarentidad', $urlBaseExport);
            $idEstudianteMateria = '&id=1';
            $entidad = '&entidad=' . self::NOMBRE_ENTIDAD;
            $token = '&ticket='.Ticket::generarExportar($request->getClientIp(),self::NOMBRE_ENTIDAD);
            $grupoIdioma = '&grupoIdioma='. $idGrupoIdioma;
            $resultadoPDF = $currentUrl . 'exportarentidad=PDF' . $idEstudianteMateria .$grupoIdioma .$entidad . $token ;

        }

        return $resultadoPDF;

    }

    public function exportEntityPDF($evaluacionDocenteIdioma, $request){

        $orientacion = 'P';
        $width = 180;
        
        $idGrupoIdioma = $request->get('idGrupoIdioma');

        $em = $this->getDoctrine()->getEntityManager();
        $query = $em->createQuery("SELECT (egi.id) idEstudianteGrupoIdioma, 
            IDENTITY(egi.idGrupoIdioma)  idGrupoIdioma, 
            (edi.id)  idEvaluacionDocenteIdioma,
            (credi.id) idRespuestaEvaluacionIdioma, 
            (credi.valor)  valorRespuesta, 
            (cpedi.id)  idPreguntaEvaluacionIdioma,
            (edi.observaciones)  observaciones
            FROM AppBundle\Entity\RespuestaEvaluacionDocenteIdiomas as redi,
            AppBundle\Entity\EvaluacionDocenteIdiomas as edi,
            AppBundle\Entity\EvaluacionDocenteIdiomasAlumno as edia,
            AppBundle\Entity\EstudiantesGrupoIdioma as egi , 
            AppBundle\Entity\CatRespuestaEvaluacionDocenteIdiomas as credi,
            AppBundle\Entity\CatPreguntaEvaluacionDocenteIdiomas as cpedi
            where redi.idEvaluacionDocenteIdiomas = edi.id
            and edi.idEvaluacionDocenteIdiomasAlumno = edia.id
            and edia.idEstudianteGrupoIdioma = egi.id
            and redi.idPreguntaEvaluacionDocenteIdiomas = cpedi.id
            and redi.idRespuestaEvaluacionDocenteIdiomas = credi.id
            and egi.idGrupoIdioma=".$idGrupoIdioma);

        $respuestasEvaluacionDocente = $query->getResult();


        $queryTotalAlumnos = $em->createQuery(" SELECT COUNT(egm.id)
            FROM AppBundle\Entity\EstudiantesGrupoIdioma egm
            WHERE egm.idGrupoIdioma=".$idGrupoIdioma);

        $numeroTotalAlumnos = $queryTotalAlumnos->getSingleScalarResult();

        $numeroPreguntasPorAlumno = 0;
        $arregloTemporal;

        $numeroAlumnos = 0;
        $numeroAlumnosPregunta15 = 0;
        $respuestas = [];
        $respuestaPregunta15Si = 0;
        $respuestaPregunta15No = 0;
        $numeroAlumnosMax = 0;
        for($x = 1; $x <= 9; $x++){
            $respuestas[$x] = [];
                $respuestas[$x][0] = 0;
                $respuestas[$x][1] = 0;
                $respuestas[$x][2] = 0;
                $respuestas[$x][3] = 0;
                $respuestas[$x][4] = 0;
        }
        $totalAlunos;
        $arregloIdEstuidanteMateriaImpartida = [];
        foreach ($respuestasEvaluacionDocente as $respuesta) {
            $numeroAlumnos ++;
            $numeroPreguntasPorAlumno++;
            $arregloTemporal = $arregloIdEstuidanteMateriaImpartida; 
            if($respuesta['idPreguntaEvaluacionIdioma'] != 10 && !(in_array($respuesta['idEstudianteGrupoIdioma'], $arregloTemporal))){
                switch ($respuesta['idRespuestaEvaluacionIdioma']) {
                    case 1:
                        $respuestas[$respuesta['idPreguntaEvaluacionIdioma']][0]++;
                        $numeroAlumnosMax = max($respuestas[$respuesta['idPreguntaEvaluacionIdioma']][0], $numeroAlumnosMax) ;
                        break;
                    case 2:
                        $respuestas[$respuesta['idPreguntaEvaluacionIdioma']][1]++;
                        $numeroAlumnosMax = max($respuestas[$respuesta['idPreguntaEvaluacionIdioma']][1], $numeroAlumnosMax) ;
                        break;
                    case 3:
                        $respuestas[$respuesta['idPreguntaEvaluacionIdioma']][2]++;
                        $numeroAlumnosMax = max($respuestas[$respuesta['idPreguntaEvaluacionIdioma']][2], $numeroAlumnosMax) ;
                        break;
                    case 4:
                        $respuestas[$respuesta['idPreguntaEvaluacionIdioma']][3]++;
                        $numeroAlumnosMax = max($respuestas[$respuesta['idPreguntaEvaluacionIdioma']][3], $numeroAlumnosMax) ;
                        break;
                    case 5:
                        $respuestas[$respuesta['idPreguntaEvaluacionIdioma']][4]++;
                        $numeroAlumnosMax = max($respuestas[$respuesta['idPreguntaEvaluacionIdioma']][4], $numeroAlumnosMax) ;
                        break;
        
                }
            }else if($respuesta['idPreguntaEvaluacionIdioma'] == 10 && !(in_array($respuesta['idEstudianteGrupoIdioma'], $arregloTemporal))){
                //$arregloIdEstuidanteMateriaImpartida[] = $respuesta['idEstudianteMateriaImpartida'];

                    if($respuesta['idRespuestaEvaluacionIdioma'] == 6){ //id cat respuesta evaluacion
                        //$arregloIdEstuidanteMateriaImpartida[$respuesta['idEstudianteMateriaImpartida']] = $numeroPreguntasPorAlumno++;
                        $respuestaPregunta15Si++;
                        $numeroAlumnosPregunta15++;
                    }
                     if($respuesta['idRespuestaEvaluacionIdioma'] == 7){ //id cat respuesta evaluacion
                        //$arregloIdEstuidanteMateriaImpartida[$respuesta['idEstudianteMateriaImpartida']] = $numeroPreguntasPorAlumno++;
                        $respuestaPregunta15No++;
                        $numeroAlumnosPregunta15++;
                    }
            }

            if ($numeroPreguntasPorAlumno == 10) {
                $arregloIdEstuidanteMateriaImpartida[] = $respuesta['idEstudianteGrupoIdioma'];
                $numeroPreguntasPorAlumno = 0;
            }
        }


        //datos de graficosj
        $tamanioHorizontal = 150;
        $tamanioVertical = 70;
        $relacionAlumnosPorPixel = 0;
        if($numeroAlumnosPregunta15 > 0){
            $relacionAlumnosPorPixel = $tamanioVertical/$numeroAlumnosPregunta15; 
        }
        
        $tamanioHorizontalPorBarra = $tamanioHorizontal / 70;

        $pdf_filename = tempnam(sys_get_temp_dir(), "pdf");
        $pdf = new TCPDF('L', 'mm', 'Letter', true, 'UTF-8', false);
        $pdf->setCreator('COLSAN');
        $pdf->setPrintHeader(false);
        $pdf->setPrintFooter(false);
        $pdf->SetMargins(PDF_MARGIN_LEFT, PDF_MARGIN_TOP, PDF_MARGIN_RIGHT);
        $pdf->SetAutoPageBreak(FALSE, PDF_MARGIN_BOTTOM);
        $pdf->AddPage($orientacion,'Letter');


        
      //  $evaluacionDocente = $this->getOr404($id);
        $grupoIdioma = $this->container->get('app.entity.handler')->get($idGrupoIdioma, 'GruposIdiomas');
        $profesor = $grupoIdioma -> getProfesor();

        //var_dump($grupoIdioma);

        $idioma = $grupoIdioma -> getIdIdioma() -> getDescripcion();
        $nivelIdioma = $grupoIdioma ->getIdNivel() -> getValor();


        $arregloPreguntasEvaluacion = array(
            1 => "1.- ¿Presentó los objetivos y el contenido del programa al inicio del curso?",
            2 => "      2.- ¿Prepara sus clases?",
            3 => "3.- ¿Utilizó ejercicios y actividades orales y escritas?",
            4 => "4.- ¿Ofrece y usa con frecuencia el ".$idioma." ".$nivelIdioma." ?",
            5 => "5.- ¿Utilizó materiales curriculares y ofreció actividades interesantes?",
            6 => "6.- ¿Se interesa por los alumnos y reciben un trato adecuado?",
            7 => "7.- ¿Estimula la participación?",
            8 => "8.- ¿Utilizó variedad de técnicas para la evaluación?",
            9 => "9.- ¿Domina la materia?"
        );


        $xc = 45;
        $yc = 100;
        $r = 25;
        $indexPregunta = 1;

        foreach ($respuestas as $respuesta) {
            $pdf->Text($xc, $yc, 'Respuestas:');
            $respuetaOpcion1 = 0;
            $respuetaOpcion2 = 0;
            $respuetaOpcion3 = 0;
            $respuetaOpcion4 = 0;
            $respuetaOpcion5 = 0;

            $porcentajeRespuetaOpcion1 = 0;
            $porcentajeRespuetaOpcion2 = 0;
            $porcentajeRespuetaOpcion3 = 0;
            $porcentajeRespuetaOpcion4 = 0;
            $porcentajeRespuetaOpcion5 = 0;

            $porcentajeNoconstestoPreguntas = 0;

            if($indexPregunta != 7) {
                if ($respuesta) {
                    $respuetaOpcion1 = ( $respuesta[0]/$numeroTotalAlumnos) * 360;
                    $respuetaOpcion2 = ( $respuesta[1]/$numeroTotalAlumnos) * 360;
                    $respuetaOpcion3 = ( $respuesta[2]/$numeroTotalAlumnos) * 360;
                    $respuetaOpcion4 = ( $respuesta[3]/$numeroTotalAlumnos) * 360;
                    $respuetaOpcion5 = ( $respuesta[4]/$numeroTotalAlumnos) * 360;

                    $porcentajeRespuetaOpcion1 = round(($respuesta[0]/$numeroTotalAlumnos)* 100.0, 0);
                    $porcentajeRespuetaOpcion2 = round(($respuesta[1]/$numeroTotalAlumnos)* 100.0, 0);
                    $porcentajeRespuetaOpcion3 = round(($respuesta[2]/$numeroTotalAlumnos)* 100.0, 0);
                    $porcentajeRespuetaOpcion4 = round(($respuesta[3]/$numeroTotalAlumnos)* 100.0, 0);
                    $porcentajeRespuetaOpcion5 = round(($respuesta[4]/$numeroTotalAlumnos)* 100.0, 0);
                    $porcentajeNoconstestoPreguntas = 100 - ($porcentajeRespuetaOpcion1 + $porcentajeRespuetaOpcion2 + $porcentajeRespuetaOpcion3
                    + $porcentajeRespuetaOpcion4 + $porcentajeRespuetaOpcion5);
                }   

                $pdf->SetFillColor(0, 204,0);
                $pdf->PieSector($xc, $yc, $r, 0, $respuetaOpcion1, 'FD', true, 90);

                $pdf->SetFillColor(149, 214, 216);
                $pdf->PieSector($xc, $yc, $r, $respuetaOpcion1, $respuetaOpcion1 + $respuetaOpcion2, 'FD',  true, 90);

                $pdf->SetFillColor(160, 160, 160);
                $pdf->PieSector($xc, $yc, $r, $respuetaOpcion1 + $respuetaOpcion2, $respuetaOpcion1 + $respuetaOpcion2 + $respuetaOpcion3, 'FD', true, 90);

                $pdf->SetFillColor(204, 204, 0);
                $pdf->PieSector($xc, $yc, $r, $respuetaOpcion1 + $respuetaOpcion2 + $respuetaOpcion3, $respuetaOpcion1 + $respuetaOpcion2 + $respuetaOpcion3 + $respuetaOpcion4,'FD', true, 90);

                $pdf->SetFillColor(204, 0, 0);
                $pdf->PieSector($xc, $yc, $r, $respuetaOpcion1 + $respuetaOpcion2 + $respuetaOpcion3 + $respuetaOpcion4, $respuetaOpcion1 + $respuetaOpcion2 + $respuetaOpcion3 + $respuetaOpcion4 + $respuetaOpcion5, 'FD',  true, 90);
                
                $pdf->SetFillColor(8, 91, 117);
                $pdf->PieSector($xc, $yc, $r, $respuetaOpcion1 + $respuetaOpcion2 + $respuetaOpcion3 + $respuetaOpcion4 + $respuetaOpcion5, 0, 'FD',  true, 90);


                // write labels
                $pdf->SetTextColor(0, 0, 0);
                $pdf->SetFont('helvetica', 'B', 8);
                $pdf->Text($xc + ($r /2) + 15, ($yc - 10) - ($r/2), 'Respuestas:');
                $pdf->SetFont('helvetica', '', 8);
                $pdf->SetFillColor(0, 204, 0); 
                $pdf->Rect($xc + ($r /2) + 15, ($yc - 10) - ($r/2) + 5, 3, 3, 'B',array(153, 255, 51),  array(153, 255, 51)   );
                $pdf->Text($xc + ($r /2) + 20, ($yc - 10) - ($r/2) + 5, 'Excelente '.$porcentajeRespuetaOpcion1.'%');
                $pdf->SetFillColor(149, 214, 216); 
                $pdf->Rect($xc + ($r /2) + 15, ($yc - 10) - ($r/2) + 10, 3, 3, 'B',array(149, 214, 216),  array(149, 214, 216) );
                $pdf->Text($xc + ($r /2) + 20, ($yc - 10) - ($r/2) + 10, 'Muy Bien '.$porcentajeRespuetaOpcion2.'%');
                $pdf->SetFillColor(160, 160, 160); 
                $pdf->Rect($xc + ($r /2) + 15, ($yc - 10) - ($r/2) + 15, 3, 3, 'B',array(160, 160, 160),  array(160, 160, 160) );
                $pdf->Text($xc + ($r /2) + 20, ($yc - 10) - ($r/2) + 15, 'Bien '.$porcentajeRespuetaOpcion3.'%');
                $pdf->SetFillColor(204, 204, 0); 
                $pdf->Rect($xc + ($r /2) + 15, ($yc - 10) - ($r/2) + 20, 3, 3, 'B',array(204, 204, 0),  array(204, 204, 0) );
                $pdf->Text($xc + ($r /2) + 20, ($yc - 10) - ($r/2) + 20, 'Regular '.$porcentajeRespuetaOpcion4.'%');
                $pdf->SetFillColor(204, 0, 0); 
                $pdf->Rect($xc + ($r /2) + 15, ($yc - 10) - ($r/2) + 25, 3, 3, 'B',array(204, 0, 0),  array(204, 0, 0) );
                $pdf->Text($xc + ($r /2) + 20, ($yc - 10) - ($r/2) + 25, 'Mal '.$porcentajeRespuetaOpcion5.'%');
                $pdf->SetFillColor(8, 91, 117); 
                $pdf->Rect($xc + ($r /2) + 15, ($yc - 10) - ($r/2) + 30, 3, 3, 'B',array(8, 91, 117),  array(8, 91, 117) );
                $pdf->Text($xc + ($r /2) + 20, ($yc - 10) - ($r/2) + 30, 'No Contesto '.$porcentajeNoconstestoPreguntas.'%');
                
                $pdf->Text($xc - 20, $yc + 30, $arregloPreguntasEvaluacion[$indexPregunta]);

                $indexPregunta++;

                if (($indexPregunta % 2) != 0) {
                    $xc = 45;
                    $yc = $yc + 70;
                } else {
                    $xc = $xc * 3;
                }

            }

        }

        
        $html = $this->renderView(
                'formatos/evaluacion_docente_idioma.html.twig',  
                array(
                    'grupoIdioma' => $grupoIdioma,
                    'profesor' => $profesor
                )
            );

        $pdf->writeHTMLCell($w = $width, $h = 0, $x = '', $y = 10, $html, $border = 0, $ln = 0, $fill = 0, $reseth = false, $align = '', $autopadding = true);

        $pdf->AddPage($orientacion,'Letter');
        $xc = 45;
        $yc = 100;
        $r = 25;
        $indexPregunta = 1;

        foreach ($respuestas as $respuesta) {
            $pdf->Text($xc, $yc, 'Respuestas:');
            $respuetaOpcion1 = 0;
            $respuetaOpcion2 = 0;
            $respuetaOpcion3 = 0;
            $respuetaOpcion4 = 0;
            $respuetaOpcion5 = 0;

            $porcentajeRespuetaOpcion1 = 0;
            $porcentajeRespuetaOpcion2 = 0;
            $porcentajeRespuetaOpcion3 = 0;
            $porcentajeRespuetaOpcion4 = 0;
            $porcentajeRespuetaOpcion5 = 0;

            $porcentajeNoconstestoPreguntas = 0;

            if($indexPregunta >= 7) {
                if ($respuesta) {
                    $respuetaOpcion1 = ( $respuesta[0]/$numeroTotalAlumnos) * 360;
                    $respuetaOpcion2 = ( $respuesta[1]/$numeroTotalAlumnos) * 360;
                    $respuetaOpcion3 = ( $respuesta[2]/$numeroTotalAlumnos) * 360;
                    $respuetaOpcion4 = ( $respuesta[3]/$numeroTotalAlumnos) * 360;
                    $respuetaOpcion5 = ( $respuesta[4]/$numeroTotalAlumnos) * 360;

                    $porcentajeRespuetaOpcion1 = round(($respuesta[0]/$numeroTotalAlumnos)* 100.0, 0);
                    $porcentajeRespuetaOpcion2 = round(($respuesta[1]/$numeroTotalAlumnos)* 100.0, 0);
                    $porcentajeRespuetaOpcion3 = round(($respuesta[2]/$numeroTotalAlumnos)* 100.0, 0);
                    $porcentajeRespuetaOpcion4 = round(($respuesta[3]/$numeroTotalAlumnos)* 100.0, 0);
                    $porcentajeRespuetaOpcion5 = round(($respuesta[4]/$numeroTotalAlumnos)* 100.0, 0);
                    $porcentajeNoconstestoPreguntas = 100 - ($porcentajeRespuetaOpcion1 + $porcentajeRespuetaOpcion2 + $porcentajeRespuetaOpcion3
                    + $porcentajeRespuetaOpcion4 + $porcentajeRespuetaOpcion5);
                }   

                $pdf->SetFillColor(0, 204,0);
                $pdf->PieSector($xc, $yc, $r, 0, $respuetaOpcion1, 'FD', true, 90);

                $pdf->SetFillColor(149, 214, 216);
                $pdf->PieSector($xc, $yc, $r, $respuetaOpcion1, $respuetaOpcion1 + $respuetaOpcion2, 'FD',  true, 90);

                $pdf->SetFillColor(160, 160, 160);
                $pdf->PieSector($xc, $yc, $r, $respuetaOpcion1 + $respuetaOpcion2, $respuetaOpcion1 + $respuetaOpcion2 + $respuetaOpcion3, 'FD', true, 90);

                $pdf->SetFillColor(204, 204, 0);
                $pdf->PieSector($xc, $yc, $r, $respuetaOpcion1 + $respuetaOpcion2 + $respuetaOpcion3, $respuetaOpcion1 + $respuetaOpcion2 + $respuetaOpcion3 + $respuetaOpcion4,'FD', true, 90);

                $pdf->SetFillColor(204, 0, 0);
                $pdf->PieSector($xc, $yc, $r, $respuetaOpcion1 + $respuetaOpcion2 + $respuetaOpcion3 + $respuetaOpcion4, $respuetaOpcion1 + $respuetaOpcion2 + $respuetaOpcion3 + $respuetaOpcion4 + $respuetaOpcion5, 'FD',  true, 90);
                
                $pdf->SetFillColor(8, 91, 117);
                $pdf->PieSector($xc, $yc, $r, $respuetaOpcion1 + $respuetaOpcion2 + $respuetaOpcion3 + $respuetaOpcion4 + $respuetaOpcion5, 0, 'FD',  true, 90);


                // write labels
                $pdf->SetTextColor(0, 0, 0);
                $pdf->SetFont('helvetica', 'B', 8);
                $pdf->Text($xc + ($r /2) + 15, ($yc - 10) - ($r/2), 'Respuestas:');
                $pdf->SetFont('helvetica', '', 8);
                $pdf->SetFillColor(0, 204, 0); 
                $pdf->Rect($xc + ($r /2) + 15, ($yc - 10) - ($r/2) + 5, 3, 3, 'B',array(153, 255, 51),  array(153, 255, 51)   );
                $pdf->Text($xc + ($r /2) + 20, ($yc - 10) - ($r/2) + 5, 'Excelente '.$porcentajeRespuetaOpcion1.'%');
                $pdf->SetFillColor(149, 214, 216); 
                $pdf->Rect($xc + ($r /2) + 15, ($yc - 10) - ($r/2) + 10, 3, 3, 'B',array(149, 214, 216),  array(149, 214, 216) );
                $pdf->Text($xc + ($r /2) + 20, ($yc - 10) - ($r/2) + 10, 'Muy Bien '.$porcentajeRespuetaOpcion2.'%');
                $pdf->SetFillColor(160, 160, 160); 
                $pdf->Rect($xc + ($r /2) + 15, ($yc - 10) - ($r/2) + 15, 3, 3, 'B',array(160, 160, 160),  array(160, 160, 160) );
                $pdf->Text($xc + ($r /2) + 20, ($yc - 10) - ($r/2) + 15, 'Bien '.$porcentajeRespuetaOpcion3.'%');
                $pdf->SetFillColor(204, 204, 0); 
                $pdf->Rect($xc + ($r /2) + 15, ($yc - 10) - ($r/2) + 20, 3, 3, 'B',array(204, 204, 0),  array(204, 204, 0) );
                $pdf->Text($xc + ($r /2) + 20, ($yc - 10) - ($r/2) + 20, 'Regular '.$porcentajeRespuetaOpcion4.'%');
                $pdf->SetFillColor(204, 0, 0); 
                $pdf->Rect($xc + ($r /2) + 15, ($yc - 10) - ($r/2) + 25, 3, 3, 'B',array(204, 0, 0),  array(204, 0, 0) );
                $pdf->Text($xc + ($r /2) + 20, ($yc - 10) - ($r/2) + 25, 'Mal '.$porcentajeRespuetaOpcion5.'%');
                $pdf->SetFillColor(8, 91, 117); 
                $pdf->Rect($xc + ($r /2) + 15, ($yc - 10) - ($r/2) + 30, 3, 3, 'B',array(8, 91, 117),  array(8, 91, 117) );
                $pdf->Text($xc + ($r /2) + 20, ($yc - 10) - ($r/2) + 30, 'No Contesto '.$porcentajeNoconstestoPreguntas.'%');
            


                $pdf->Text($xc - 20, $yc + 30, $arregloPreguntasEvaluacion[$indexPregunta]);

                if (($indexPregunta % 2) == 0) {
                    $xc = 45;
                    $yc = $yc + 70;
                } else {
                    $xc = $xc * 3;
                }

            }

            $indexPregunta++;

        }

        $html = $this->renderView(
                'formatos/evaluacion_docente_idioma.html.twig',  
                array(
                    'grupoIdioma' => $grupoIdioma,
                    'profesor' => $profesor
                )
            );

        $pdf->writeHTMLCell($w = $width, $h = 0, $x = '', $y = 10, $html, $border = 0, $ln = 0, $fill = 0, $reseth = false, $align = '', $autopadding = true);    


        //$pdf->Write(0, 'Example of PieSector() method.');
        $pdf->AddPage($orientacion,'Letter');

        $pdf->Text(20, 30, '¿Le gustaría tomar otro curso con el profesor?');
        
        $xc = 100;
        $yc = 70;
        $r = 30;
        $respuestaSi = 0;
        $respuestaNo = 0;
        if ($numeroAlumnosPregunta15) {
            $respuestaSi = ( $respuestaPregunta15Si/$numeroTotalAlumnos) * 360;
            $respuestaNo = ( $respuestaPregunta15No/$numeroTotalAlumnos) * 360;
        }
        
        $respuestaNoContesto = 360 - $respuestaSi - $respuestaNo;

        $porcentajeSi = 0;
        $porcentajeNo = 0;
        $porcentajeNoContesto = 0;
        
        if($numeroAlumnosPregunta15 > 0){
            $porcentajeSi = round(($respuestaPregunta15Si/$numeroTotalAlumnos)* 100.0, 0);
            $porcentajeNo = round(($respuestaPregunta15No/$numeroTotalAlumnos)* 100.0, 0);
            $porcentajeNoContesto = 100 - $porcentajeSi - $porcentajeNo;
        }

        $pdf->SetFillColor(0, 204,0);
        $pdf->PieSector($xc, $yc, $r, 0, $respuestaSi, 'FD', true, 90);

        $pdf->SetFillColor(255, 102, 102);
        $pdf->PieSector($xc, $yc, $r, $respuestaSi, $respuestaSi + $respuestaNo, 'FD',  true, 90);

        $pdf->SetFillColor(128, 128, 128);
        $pdf->PieSector($xc, $yc, $r, $respuestaSi + $respuestaNo, 0, 'FD', true, 90);

        // write labels
        $pdf->SetTextColor(0, 0, 0);
        $pdf->SetFont('helvetica', 'B', 8);
        $pdf->Text($xc + ($r /2) + 30, $yc - ($r/2), 'Respuestas:');
        $pdf->SetFont('helvetica', '', 8);
        $pdf->SetFillColor(0, 204, 0); 
        $pdf->Rect($xc + ($r /2) + 30, $yc - ($r/2) + 5, 3, 3, 'B',array(153, 255, 51),  array(153, 255, 51)   );
        $pdf->Text($xc + ($r /2) + 35, $yc - ($r/2) + 5, 'Sí '.$porcentajeSi.'%');
        $pdf->SetFillColor(255, 102, 102); 
        $pdf->Rect($xc + ($r /2) + 30, $yc - ($r/2) + 10, 3, 3, 'B',array(255, 102, 102),  array(255, 102, 102) );
        $pdf->Text($xc + ($r /2) + 35, $yc - ($r/2) + 10, 'No '.$porcentajeNo.'%');
        $pdf->SetFillColor(128, 128, 128); 
        $pdf->Rect($xc + ($r /2) + 30, $yc - ($r/2) + 15, 3, 3, 'B',array(128, 128, 128),  array(128, 128, 128) );
        $pdf->Text($xc + ($r /2) + 35, $yc - ($r/2) + 15, 'No Contesto '.$porcentajeNoContesto.'%');
        $pdf->SetFont('helvetica', 'B', 8);
        $pdf->Text(90, 120, 'Comentarios');
        $pdf->SetFont('helvetica', '', 8);
        //$pdf->Text(90, 125, );

        $comentarios = [];
        $evaluacionesDocentes = [];
        foreach ($respuestasEvaluacionDocente as $comentario) {
            if($comentario['observaciones'] && !in_array($comentario['idEvaluacionDocenteIdioma'] , $evaluacionesDocentes)){
                $comentarios [] =  $comentario['observaciones'];
                $evaluacionesDocentes[] = $comentario['idEvaluacionDocenteIdioma'];
            }
        }

        $pdf->SetAutoPageBreak(true, PDF_MARGIN_BOTTOM);
        
        $htmlComentarios = $this->renderView(
                'formatos/evaluacion_docente_exportar_grafico_comentarios.html.twig',  
                array(
                    'comentarios' => $comentarios
                )
            );
        
        $pdf->writeHTMLCell($w = $width, $h = 0, $x = '', $y = 130, $htmlComentarios, $border = 0, $ln = 0, $fill = 0, $reseth = false, $align = '', $autopadding = true);
        
        
        $pdf->Output(str_replace('.tmp', '.pdf', $pdf_filename), 'FI');

        $response = new BinaryFileResponse(str_replace('.tmp','.pdf',$pdf_filename));
        $response->trustXSendfileTypeHeader();
        $response->headers->set('Content-Type', 'application/pdf');
        $response->headers->set('Content-Disposition','attachment; filename='.'Lista-'.self::NOMBRE_ENTIDAD.'.pdf');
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

        $pdf->Output($pdf_filename, "F");

        $response = new BinaryFileResponse($pdf_filename);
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

