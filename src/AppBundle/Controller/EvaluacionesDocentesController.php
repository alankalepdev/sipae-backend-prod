<?php
/**
 * Created by Joe Third.
 * User: joe
 * Date: 28/03/2016
 * Time: 17:05 PM
 */

namespace AppBundle\Controller;

use AppBundle\Entity\EvaluacionesDocentes;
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
use AppBundle\Util\Ticket;


class EvaluacionesDocentesController extends FOSRestController
{
    const NOMBRE_ENTIDAD = 'EvaluacionesDocentes';

    /**
     * Lista todas las listas EvaluacionDocente.
     *
     * @ApiDoc(
     *   section = "EvaluacionDocente",
     *   description = "Lista todas las listas EvaluacionDocente.",
     *   statusCodes = {
     *     200 = "Codigo generado cuando la consulta fue correcta",
     *   }
     * )
     *
     * @Annotations\QueryParam(name="pagina", requirements="d+", nullable=true, description="Pagina desde la cual comienza la lista de EvaluacionDocente")
     * @Annotations\QueryParam(name="limit", requirements="d+", nullable=true, description="Cuantos registros debe regresar por pagina")
     * @Annotations\QueryParam(name="criterios", nullable=true, description="Criterios de busqueda(campo~valor:IGUAL,campo2~valor:LIKE)")
     * @Annotations\QueryParam(name="ordenamiento", nullable=true, description="Criterios de ordenamiento(campo:ASC,campo2:DESC)")
     *
     * @param Request $request      the request object
     *
     * @return array
     */
    public function getEvaluacionesDocentesAction(Request $request)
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
     * Obtiene un registro de un EvaluacionDocente,
     *
     * @ApiDoc(
     *   section = "EvaluacionDocente",
     *   description = "Obtiene un registro de un registro EvaluacionDocente con un identificador($id)",
     *   output = "AppBundle\Entity\EvaluacionDocente",
     *   statusCodes = {
     *     200 = "Codigo generado cuando la consulta fue correcta",
     *     404 = "Codigo generado cuando la consulta no encontrada registros"
     *   }
     * )
     *
     *
     * @param int $id Identificador del EvaluacionDocente
     *
     * @return Response
     *
     * @throws NotFoundHttpException cuando no existe el registro
     */
    public function getEvaluacionDocenteAction($id)
    {
        $evaluacionDocente = $this->getOr404($id);
        $serializer = SerializerBuilder::create()->build();
        $jsonContent = $serializer->serialize($evaluacionDocente, 'json', SerializationContext::create()->enableMaxDepthChecks());
        return json_decode($jsonContent, true);
    }

    /**
     * Crea una lista EvaluacionDocente con el nombre ingresado
     *
     * @ApiDoc(
     *   section = "EvaluacionDocente",
     *   description = "Crea una lista EvaluacionDocente con el nombre ingresado.",
     *   parameters={
     *      {"name"="idEstudianteMateriaImpartida", "dataType"="integer", "required"=true, "description"="ID EstudianteMateriaImpartida"},
     *      {"name"="idProfesor", "dataType"="integer", "required"=true, "description"="IDProfesor EstudianteMateriaImpartida"},
     *      {"name"="observaciones", "dataType"="string", "required"=false, "description"="observaciones EstudianteMateriaImpartida"},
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
    public function postEvaluacionDocenteAction(Request $request)
    {
        try {
            $newEvaluacionDocente = $this->container->get('app.entity.handler')->post(
                $request->request->all(),
                self::NOMBRE_ENTIDAD
            );
            $routeOptions = array(
                    'id' => $newEvaluacionDocente->getId(),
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
     * Actualiza una lista EvaluacionDocente existente o Crea una lista EvaluacionDocente con la informacion proporcionada.
     *
     * @ApiDoc(
     *   section = "EvaluacionDocente",
     *   description = "Actualiza una lista EvaluacionDocente existente o Crea una lista EvaluacionDocente con la informacion proporcionada.",
     *   parameters={
     *     {"name"="idEstudianteMateriaImpartida", "dataType"="integer", "required"=true, "description"="ID EstudianteMateriaImpartida"},
     *      {"name"="idProfesor", "dataType"="integer", "required"=true, "description"="ID de Profesor"},
     *      {"name"="observaciones", "dataType"="string", "required"=false, "description"="observaciones EstudianteMateriaImpartida"},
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
     * @param int     $id      the EvaluacionDocente id
     *
     * @return Response
     *
     * @throws NotFoundHttpException when  not exist
     */
    public function putEvaluacionDocenteAction(Request $request, $id)
    {
        try {
            if (!($evaluacionDocente = $this->container->get('app.entity.handler')->get($id, self::NOMBRE_ENTIDAD))) {
                $statusCode = Codes::HTTP_CREATED;
                $evaluacionDocente = $this->container->get('app.entity.handler')->post(
                    $request->request->all(),
                    self::NOMBRE_ENTIDAD
                );
            } else {
                $statusCode = Codes::HTTP_NO_CONTENT;
                $evaluacionDocente = $this->container->get('app.entity.handler')->put(
                    $evaluacionDocente,
                    $request->request->all(),
                    self::NOMBRE_ENTIDAD
                );
            }
            $routeOptions = array(
                'id' => $evaluacionDocente->getId(),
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
     * Actualiza una lista EvaluacionDocente existente con la informacion proporcionada.
     *
     * @ApiDoc(
     *   section = "EvaluacionDocente",
     *   description = "Actualiza una lista EvaluacionDocente existente con la informacion proporcionada.",
     *   parameters={
     *      {"name"="idEstudianteMateriaImpartida", "dataType"="integer", "required"=true, "description"="ID EstudianteMateriaImpartida"},
     *      {"name"="idProfesor", "dataType"="integer", "required"=true, "description"="ID de Profesor"},
     *      {"name"="observaciones", "dataType"="string", "required"=false, "description"="observaciones EstudianteMateriaImpartida"},
     *   },
     *   statusCodes = {
     *     204 = "Codigo generado cuando la consulta actualiza un Registro",
     *     400 = "Codigo generado cuando la consulta responde con errores."
     *   }
     * )
     *
     *
     * @param Request $request the request object
     * @param int     $id      the EvaluacionDocente id
     *
     * @return Response
     *
     * @throws NotFoundHttpException when EvaluacionDocente not exist
     */
    public function patchEvaluacionDocenteAction(Request $request, $id)
    {
        try {
            $evaluacionDocente = $this->container->get('app.entity.handler')->patch(
                $this->getOr404($id),
                $request->request->all(),
                self::NOMBRE_ENTIDAD
            );
            $routeOptions = array(
                'id' => $evaluacionDocente->getId(),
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
     * Elimina una lista EvaluacionDocente existente.
     *
     * @ApiDoc(
     *   section = "EvaluacionDocente",
     *   description = "Elimina una lista EvaluacionDocente existente",
     *   statusCodes = {
     *     204 = "Codigo generado cuando la consulta actualiza un Registro",
     *     400 = "Codigo generado cuando la consulta responde con errores."
     *   }
     * )
     *
     *
     * @param int     $id      the EvaluacionDocente id
     *
     * @return Response
     *
     * @throws NotFoundHttpException when EvaluacionDocente not exist
     */
    public function deleteEvaluacionDocenteAction($id)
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
     *
     * Obtiene un grafico en pdf de una EvaluacionDocente,
     *
     * @ApiDoc(
     *   section = "EvaluacionDocente",
     *   description = "Obtiene un registro de un registro EvaluacionDocente con un identificador($id)",
     *   parameters={
     *      {"name"="idMateriaImpartida", "dataType"="integer", "required"=true, "description"="ID materia impartida"},
     *      {"name"="idProfesor", "dataType"="integer", "required"=true, "description"="ID profesor"}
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
    public function getEvaluacionDocenteGraficoPdfAction(Request $request)
    {
        $resultadoPDF = '';
        $idMateriaImpartida = $request->get('idMateriaImpartida');  
        $idProfesor = $request->get('idProfesor');  
        $estudianteMateria = $this->getOr404(1);
        if($estudianteMateria){
            $urlBaseExport = $this->getUrlBaseUrlEntidad($request->getUri());
            $currentUrl = str_replace(strtolower(self::NOMBRE_ENTIDAD), 'exportarentidad', $urlBaseExport);
            $idEstudianteMateria = '&id=1';
            $entidad = '&entidad=' . self::NOMBRE_ENTIDAD;
            $token = '&ticket='.Ticket::generarExportar($request->getClientIp(),self::NOMBRE_ENTIDAD);
            $materiaImpartida = '&materiaimpartida='. $idMateriaImpartida;
            $profesor = '&profesor='. $idProfesor;
            $resultadoPDF = $currentUrl . 'exportarentidad=PDF' . $idEstudianteMateria. $profesor .$materiaImpartida .$entidad . $token;

        }

        return $resultadoPDF;

    }

    /**
     * Busca un registro EvaluacionDocente o lanza una excepci�n 404.
     *
     * @param mixed $id
     *
     * @return EvaluacionDocente
     *
     * @throws NotFoundHttpException
     */
    protected function getOr404($id)
{
    if (!($evaluacionDocente = $this->container->get('app.entity.handler')->get($id, self::NOMBRE_ENTIDAD))) {
        throw new NotFoundHttpException(sprintf('El recurso \'%s\' no fue encontrado.',$id));
    }
    return $evaluacionDocente;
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

    public function exportEntityPDF($evaluacionDocente, $request){

        $orientacion = 'P';
        $width = 180;
        
        $idMateriaImpartida = $request->get('idMateriaImpartida');
        $idProfesor = $request->get('idProfesor');


        $em = $this->getDoctrine()->getEntityManager();
        $query = $em->createQuery("SELECT emi.id idEstudianteMateriaImpartida,
                    mi.id idMateriaImpartida,
                    ed.id idEvaluacion,
                    cred.id idRespuestaEvaluacion,
                    cred.valor valorRespuesta,
                    cped.id idPreguntaEvaluacion,
                    ed.observaciones AS comentarios
                    FROM AppBundle\Entity\EvaluacionesDocentes ed
                    INNER JOIN AppBundle\Entity\RespuestasEvaluacionesDocentes red WITH red.idEvaluacion = ed.id
                    INNER JOIN AppBundle\Entity\EstudianteMateriaImpartida emi WITH emi.id = ed.idEstudianteMateriaImpartida
                    INNER JOIN AppBundle\Entity\CatRespuestasEvaluacionDocente cred WITH cred.id = red.idRespuestaEvaluacion
                    INNER JOIN AppBundle\Entity\MateriaImpartida mi WITH mi.id = emi.idMateriaImpartida
                    INNER JOIN AppBundle\Entity\CatPreguntasEvaluacionDocente cped WITH cped.id = red.idPreguntaEvaluacion
                    INNER JOIN AppBundle\Entity\Profesores p WITH p.id = ed.idProfesor
                    WHERE mi.id=".$idMateriaImpartida.' AND p.id='.$idProfesor);

        $respuestasEvaluacionDocente = $query->getResult();

        //obtener el numero de estudiantes de la materia impartida
        $esmi = $this->getDoctrine()->getEntityManager();
        $queryAlumnosMateriaImpartida = $esmi->createQuery("SELECT COUNT(estm.id)
                            FROM AppBundle\Entity\EstudianteMateriaImpartida estm
                            WHERE estm.idMateriaImpartida=".$idMateriaImpartida ." AND estm.idMateriaInterprograma IS NULL");
        
        // total de alumnos en la materia impartida
        $numeroDeAlumnosMateriaImpartida = $queryAlumnosMateriaImpartida->getSingleScalarResult();

        //obtener el numero de estudiantes de la materia interprograma
        $queryAlumnosMateriaInterPrograma = $esmi->createQuery("SELECT COUNT(estm.id)
                            FROM AppBundle\Entity\EstudianteMateriaImpartida estm
                            WHERE estm.idMateriaInterprograma=".$idMateriaImpartida);
        
        // total de alumnos en la materia interprograma
        $numeroDeAlumnosMateriaInterprograma = $queryAlumnosMateriaInterPrograma->getSingleScalarResult();

        // total de alumnos en la materia
        $totalAlumnosMateriaImpartida = $numeroDeAlumnosMateriaImpartida + $numeroDeAlumnosMateriaInterprograma;
        
        $numeroPreguntasPorAlumno = 0;
        $arregloTemporal;


        $numeroAlumnos = 0;
        $numeroAlumnosPregunta15 = 0;
        $respuestas = [];
        $respuestaPregunta15Si = 0;
        $respuestaPregunta15No = 0;
        $numeroAlumnosMax = 0;
        $numeroAlumnosMax2 = 0;
        for($x = 1; $x <= 14; $x++){
            $respuestas[$x] = [];
                $respuestas[$x][0] = 0;
                $respuestas[$x][1] = 0;
                $respuestas[$x][2] = 0;
                $respuestas[$x][3] = 0;
                $respuestas[$x][4] = 0;
        }
        $totalAlunos;

        $arregloIdEstuidanteMateriaImpartida = [];
        $numerodeRes = count($respuestasEvaluacionDocente);

        foreach ($respuestasEvaluacionDocente as $respuesta) {
            $numeroAlumnos ++;
            $numeroPreguntasPorAlumno++;
            $arregloTemporal = $arregloIdEstuidanteMateriaImpartida;

            if($respuesta['idPreguntaEvaluacion'] != 15){
                //$arregloIdEstuidanteMateriaImpartida[$respuesta['idEstudianteMateriaImpartida']] = $numeroPreguntasPorAlumno++;
                switch ($respuesta['valorRespuesta']) {
                    case 1:
                        $respuestas[$respuesta['idPreguntaEvaluacion']][0]++;
                        $numeroAlumnosMax = max($respuestas[$respuesta['idPreguntaEvaluacion']][0], $numeroAlumnosMax) ;
                        break;
                    case 2:
                        $respuestas[$respuesta['idPreguntaEvaluacion']][1]++;
                        $numeroAlumnosMax = max($respuestas[$respuesta['idPreguntaEvaluacion']][1], $numeroAlumnosMax) ;
                        $numeroAlumnosMax2 = max($respuestas[$respuesta['idPreguntaEvaluacion']][1], $numeroAlumnosMax) ;
                        break;
                    case 3:
                        $respuestas[$respuesta['idPreguntaEvaluacion']][2]++;
                        $numeroAlumnosMax = max($respuestas[$respuesta['idPreguntaEvaluacion']][2], $numeroAlumnosMax) ;
                        break;
                    case 4:
                        $respuestas[$respuesta['idPreguntaEvaluacion']][3]++;
                        $numeroAlumnosMax = max($respuestas[$respuesta['idPreguntaEvaluacion']][3], $numeroAlumnosMax) ;
                        break;
                    case 5:
                        $respuestas[$respuesta['idPreguntaEvaluacion']][4]++;
                        $numeroAlumnosMax = max($respuestas[$respuesta['idPreguntaEvaluacion']][4], $numeroAlumnosMax) ;
                        break;
        
                }
            }else if($respuesta['idPreguntaEvaluacion'] == 15){
                //$arregloIdEstuidanteMateriaImpartida[] = $respuesta['idEstudianteMateriaImpartida'];

                    if($respuesta['valorRespuesta'] == 6){ //id cat respuesta evaluacion
                        //$arregloIdEstuidanteMateriaImpartida[$respuesta['idEstudianteMateriaImpartida']] = $numeroPreguntasPorAlumno++;
                        $respuestaPregunta15Si++;
                        $numeroAlumnosPregunta15++;
                    }
                     if($respuesta['valorRespuesta'] == 7){ //id cat respuesta evaluacion
                        //$arregloIdEstuidanteMateriaImpartida[$respuesta['idEstudianteMateriaImpartida']] = $numeroPreguntasPorAlumno++;
                        $respuestaPregunta15No++;
                        $numeroAlumnosPregunta15++;
                    }
            }

            if ($numeroPreguntasPorAlumno == 15) {
                $arregloIdEstuidanteMateriaImpartida[] = $respuesta['idEstudianteMateriaImpartida'];
                $numeroPreguntasPorAlumno = 0;
            }
        }

        //datos de graficos
        $tamanioHorizontal = 150;
        $tamanioVertical = 100;
        $relacionAlumnosPorPixel = 0;
        if($numeroAlumnosMax > 0){
            $relacionAlumnosPorPixel = $tamanioVertical/$totalAlumnosMateriaImpartida; 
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


        $pdf->SetFillColor(255, 255, 200);
        $pdf->SetDrawColor(0, 0, 0);
        //graficar los ejes
        $origenXBarras = 20;
        $origenYBarras = 80;
        $pdf->SetFont('helvetica', '', 8);
        $pdf->Text($origenXBarras - 10, $origenYBarras - 5, 'ESTUDIANTES');
        $pdf->SetFont('helvetica', '', 8);
        $pdf->Text(95, 186, 'Preguntas');

        $pdf->Line($origenXBarras, $origenYBarras, $origenXBarras, $origenYBarras + $tamanioVertical);
        $pdf->Line($origenXBarras, $origenYBarras + $tamanioVertical, $origenXBarras + $tamanioHorizontal + 30, $origenYBarras + $tamanioVertical);
        //$pdf->Text($origenXBarras - 10, $origenYBarras, $numeroAlumnosMax);
        if ($totalAlumnosMateriaImpartida) {
            $salto = ($tamanioVertical / $totalAlumnosMateriaImpartida);
        }
        //$pdf->Text($origenXBarras + 34, $origenYBarras, $salto);

        // agrega la escala en el eje de las x
        for($i = 0; $i <= $totalAlumnosMateriaImpartida; $i++) {
            $pdf->Text($origenXBarras - 10, $origenYBarras + ($salto * $i ) , ($totalAlumnosMateriaImpartida - $i));
        }

        //$pdf->Text($origenXBarras - 10, $origenYBarras + 70, 666);

        
        //$pdf->Text($origenXBarras - 10, $origenYBarras + ( $tamanioVertical * 3/4 ) , round($numeroAlumnosMax * 1/4, 2));
        //$pdf->Text($origenXBarras - 10, $origenYBarras + ( $tamanioVertical * 2/4) , round($numeroAlumnosMax * 2/4, 2));
        //$pdf->Text($origenXBarras - 10, $origenYBarras + ( $tamanioVertical * 1/4 ) , round($numeroAlumnosMax * 3/4, 2));

      //  $evaluacionDocente = $this->getOr404($id);
        $materiaImpartida = $this->container->get('app.entity.handler')->get($idMateriaImpartida, 'MateriaImpartida');
        $programaDocente = $materiaImpartida->getIdPromocion()->getIdProgramaDocente();
        $periodoEscolar = $materiaImpartida->getIdPeriodoEscolar();
        $profesor = $this->container->get('app.entity.handler')->get($idProfesor, 'Profesores');

        $contPregunta = 1;
        $origenXBarras += 1;
        foreach ($respuestas as $respuesta) {
                $pdf->SetDrawColor(0, 204, 0); //verde
                $pdf->SetFillColor(0, 204, 0); //verde
                $tamanioVerticalTemp = $relacionAlumnosPorPixel*$respuesta[0];
                if($relacionAlumnosPorPixel*$respuesta[0] <= 0) $tamanioVerticalTemp = 1;
                $pdf->Rect($origenXBarras , $origenYBarras + ($tamanioVertical - $relacionAlumnosPorPixel*$respuesta[0]),$tamanioHorizontalPorBarra, $tamanioVerticalTemp, 'B');
                $origenXBarras += $tamanioHorizontalPorBarra;

                $pdf->SetDrawColor(149, 214, 216); //azul
                $pdf->SetFillColor(149, 214, 216); //azul
                $tamanioVerticalTemp = $relacionAlumnosPorPixel*$respuesta[1];
                if($relacionAlumnosPorPixel*$respuesta[1] <= 0) $tamanioVerticalTemp = 1;
                $pdf->Rect($origenXBarras, $origenYBarras + ($tamanioVertical - $relacionAlumnosPorPixel*$respuesta[1]),$tamanioHorizontalPorBarra, $tamanioVerticalTemp, 'B');
                $origenXBarras += $tamanioHorizontalPorBarra;

                $pdf->SetFont('helvetica', '', 8);
                $pdf->Text($origenXBarras, $origenYBarras + $tamanioVertical + 1, $contPregunta++);

                $pdf->SetDrawColor(160, 160, 160); //gris
                $pdf->SetFillColor(160, 160, 160); //gris
                $tamanioVerticalTemp = $relacionAlumnosPorPixel*$respuesta[2];
                if($relacionAlumnosPorPixel*$respuesta[2] <= 0) $tamanioVerticalTemp = 1;
                $pdf->Rect($origenXBarras , $origenYBarras + ($tamanioVertical - $relacionAlumnosPorPixel*$respuesta[2]),$tamanioHorizontalPorBarra, $tamanioVerticalTemp, 'B');
                $origenXBarras += $tamanioHorizontalPorBarra ; 

                $pdf->SetDrawColor(204, 204, 0); //amarillo
                $pdf->SetFillColor(204, 204, 0); //amarillo
                $tamanioVerticalTemp = $relacionAlumnosPorPixel*$respuesta[3];
                if($relacionAlumnosPorPixel*$respuesta[3] <= 0) $tamanioVerticalTemp = 1;
                $pdf->Rect($origenXBarras , $origenYBarras + ($tamanioVertical - $relacionAlumnosPorPixel*$respuesta[3]),$tamanioHorizontalPorBarra, $tamanioVerticalTemp, 'B');
                $origenXBarras += $tamanioHorizontalPorBarra;

                $pdf->SetDrawColor(204, 0, 0); //rojo
                $pdf->SetFillColor(204, 0, 0); //rojo
                $tamanioVerticalTemp = $relacionAlumnosPorPixel*$respuesta[4];
                if($relacionAlumnosPorPixel*$respuesta[4] <= 0) $tamanioVerticalTemp = 1;
                $pdf->Rect($origenXBarras , $origenYBarras + ($tamanioVertical - $relacionAlumnosPorPixel*$respuesta[4]),$tamanioHorizontalPorBarra, $tamanioVerticalTemp, 'B');
                $origenXBarras += $tamanioHorizontalPorBarra + 2;
        }

        $pdf->SetFont('helvetica', 'B', 8);
        $pdf->Text(20, $origenYBarras + $tamanioVertical + 10, 'Respuestas');

        $pdf->SetFont('helvetica', '', 8);
        $pdf->SetFillColor(0, 204, 0); 
        $pdf->Rect(20, $origenYBarras + $tamanioVertical + 15, 3, 3, 'B', array(153, 255, 51),  array(153, 255, 51)   );
        $pdf->Text(25, $origenYBarras + $tamanioVertical + 15, 'Excelente');

        $pdf->SetFillColor(149, 214, 216); 
        $pdf->Rect(40, $origenYBarras + $tamanioVertical + 15, 3, 3, 'B', array(153, 255, 51),  array(153, 255, 51)   );
        $pdf->Text(45, $origenYBarras + $tamanioVertical + 15, 'Muy Bien');

        $pdf->SetFillColor(160, 160, 160); 
        $pdf->Rect(60, $origenYBarras + $tamanioVertical + 15, 3, 3, 'B', array(153, 255, 51),  array(153, 255, 51)   );
        $pdf->Text(65, $origenYBarras + $tamanioVertical + 15, 'Bien');

        $pdf->SetFillColor(204, 204, 0); 
        $pdf->Rect(80, $origenYBarras + $tamanioVertical + 15, 3, 3, 'B', array(153, 255, 51),  array(153, 255, 51)   );
        $pdf->Text(85, $origenYBarras + $tamanioVertical + 15, 'Regular');

        $pdf->SetFillColor(204, 0, 0); 
        $pdf->Rect(100, $origenYBarras + $tamanioVertical + 15, 3, 3, 'B', array(153, 255, 51),  array(153, 255, 51)   );
        $pdf->Text(105, $origenYBarras + $tamanioVertical + 15, 'Mal');

        $pdf->Text(20, $origenYBarras + $tamanioVertical + 25, 'LISTADO DE PREGUNTAS');

        $pdf->Text(20, $origenYBarras + $tamanioVertical + 30, '1. Conocimiento de la materia.');
        //  $pdf->Text(20, $origenYBarras + $tamanioVertical + 30, '1. Cómo percibes tu desempeño con las clases en línea o a distancia.');

        $pdf->Text(20, $origenYBarras + $tamanioVertical + 35, '2. Presentó el programa de estudios al inicio del curso.');
        // $pdf->Text(20, $origenYBarras + $tamanioVertical + 35, '2. Se entregó el programa y presentaron los objetivos de cada unidad/tema al inicio del curso.');

        $pdf->Text(20, $origenYBarras + $tamanioVertical + 40, '3. Dio a conocer los criterios e instrumentos que utilizaría para evaluar a los alumnos.');
        // $pdf->Text(20, $origenYBarras + $tamanioVertical + 40, '3. Durante el curso, se revisaron todos los contenidos previstos en el programa de estudios.');

        $pdf->Text(20, $origenYBarras + $tamanioVertical + 45, '4. Presentó los objetivos de cada unidad o tema al inicio del curso.');
        // $pdf->Text(20, $origenYBarras + $tamanioVertical + 45, '4. El profesor domina los contenidos teóricos y prácticos de la asignatura que imparte.');

        $pdf->Text(20, $origenYBarras + $tamanioVertical + 50, '5. Explicó en lenguaje claro y entendible los conceptos.');
        // $pdf->Text(20, $origenYBarras + $tamanioVertical + 50, '5.Utilizó recursos didácticos (audiovisual o multimedia, recursos y materiales informáticos, herramientas digitales).');

        $pdf->Text(20, $origenYBarras + $tamanioVertical + 55, '6. Utilizó recursos didácticos.');
        // $pdf->Text(20, $origenYBarras + $tamanioVertical + 55, '6. Durante el desarrollo del curso ¿se relacionó la teoría con ejemplos, experiencias, situaciones prácticas?');

        $pdf->Text(20, $origenYBarras + $tamanioVertical + 60, '7. Motivó la reflexión y el análisis.');
        // $pdf->Text(20, $origenYBarras + $tamanioVertical + 60, '7. Se motivó la reflexión y el análisis, facilitando el intercambio de ideas entre el profesor y los alumnos.');
        
        $pdf->Text(20, $origenYBarras + $tamanioVertical + 65, '8. Estableció un ambiente de confianza, que permitió la expresión de ideas y el intercambio de estas con el profesor ');
        $pdf->Text(20, $origenYBarras + $tamanioVertical + 70, 'y otros alumnos.');
        // $pdf->Text(20, $origenYBarras + $tamanioVertical + 65, '8. Promovió fuentes y medios para la consulta de información del curso (bibliotecas, archivos, bases de datos, repositorios).');

        $pdf->Text(20, $origenYBarras + $tamanioVertical + 75, '9. Usó ejemplos adecuados al tema.');
        // $pdf->Text(20, $origenYBarras + $tamanioVertical + 70, '9. Se desarrollaron actividades y prácticas educativas que promovieron el aprendizaje autónomo.');

        $pdf->Text(20, $origenYBarras + $tamanioVertical + 80, '10. La calidad de las lecturas y de la bibliografía asignadas fue:');
        // $pdf->Text(20, $origenYBarras + $tamanioVertical + 75, '10. Dio a conocer los criterios e instrumentos que se utilizarían para evaluar a los alumnos, tales como:');
        // $pdf->Text(20, $origenYBarras + $tamanioVertical + 80, '    puntualidad, asistencia, participación, tareas, cuestionarios, exámenes, trabajos de investigación, etc.');

        $pdf->Text(20, $origenYBarras + $tamanioVertical + 85, '11. El profesor cubrió la totalidad de horas establecidas en el plan de estudios.');
        // $pdf->Text(20, $origenYBarras + $tamanioVertical + 85, '11. Revisó y comentó verbalmente o por escrito los trabajos y tareas con observaciones que permitieron corregir los errores.');

        $pdf->Text(20, $origenYBarras + $tamanioVertical + 90, '12. Durante el curso, se revisaron todos los contenidos previstos en el programa de estudios.');
        // $pdf->Text(20, $origenYBarras + $tamanioVertical + 90, '12. Respetó los criterios de evaluación establecidos al inicio del curso.');

        $pdf->Text(20, $origenYBarras + $tamanioVertical + 95, '13. Revisó y comentó verbalmente o por escrito los aciertos y errores que tuvo en sus tareas.');
        // $pdf->Text(20, $origenYBarras + $tamanioVertical + 95, '13. Los contenidos del curso fueron actuales, comprensibles y relevantes para su formación.');

        $pdf->Text(20, $origenYBarras + $tamanioVertical + 100, '14. Respetó los criterios de evaluación establecidos al inicio del curso.');
        // $pdf->Text(20, $origenYBarras + $tamanioVertical + 100, '14. Evaluación General del Curso.');

        $html = $this->renderView(
                'formatos/evaluacion_docente_exportar_grafico.html.twig',  
                array(
                    'materiaImpartida' => $materiaImpartida,
                    'programaDocente' => $programaDocente->getDescripcion(),
                    'profesor' => $profesor->getNombre().' '.$profesor->getPrimerApellido().' '.$profesor->getSegundoApellido(),
                    // 'numeroAlumnos' => $numeroAlumnosMax2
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
            $respuestaSi = ( $respuestaPregunta15Si/$totalAlumnosMateriaImpartida) * 360;
            $respuestaNo = ( $respuestaPregunta15No/$totalAlumnosMateriaImpartida) * 360;
        }
        
        $respuestaNoContesto = 360 - $respuestaSi - $respuestaNo;
        
        $porcentajeSi = 0;
        $porcentajeNo = 0;
        $porcentajeNoContesto = 0;
        
        if($numeroAlumnosPregunta15 > 0){
            $porcentajeSi = round(($respuestaPregunta15Si/$totalAlumnosMateriaImpartida)* 100.0, 0);
            $porcentajeNo = round(($respuestaPregunta15No/$totalAlumnosMateriaImpartida)* 100.0, 0);
            $porcentajeNoContesto = 100 - $porcentajeSi - $porcentajeNo;
        }

        //grafica de pastel
        $pdf->SetFillColor(0, 204,0);
        $pdf->PieSector($xc, $yc, $r, 0, $respuestaSi, 'FD', true, 90);

        $pdf->SetFillColor(255, 102, 102);
        $pdf->PieSector($xc, $yc, $r, $respuestaSi, $respuestaSi + $respuestaNo, 'FD', true, 90);
        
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
            if($comentario['comentarios'] && !in_array($comentario['idEvaluacion'] , $evaluacionesDocentes)){
                $comentarios [] =  $comentario['comentarios'];
                $evaluacionesDocentes[] = $comentario['idEvaluacion'];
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

