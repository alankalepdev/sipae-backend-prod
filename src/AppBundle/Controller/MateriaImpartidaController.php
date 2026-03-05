<?php
namespace AppBundle\Controller;

use AppBundle\AppBundle;
use AppBundle\Entity\ActaCalificacion;
use AppBundle\Entity\Archivos;
use AppBundle\Entity\DocumentoFirmaSimple;
use AppBundle\Entity\DocumentoFirmaSimpleActaCalificacion;
use AppBundle\Entity\FirmaSimple;
use AppBundle\Entity\FirmasValidacion;
use AppBundle\Entity\MateriaImpartida;
use AppBundle\Entity\Usuarios;
use AppBundle\Exception\InvalidFormException;
use AppBundle\Exception\BaseDatosException;

use DateTime;
use Exception;
use FOS\RestBundle\Controller\Annotations\Get;
use FOS\RestBundle\Controller\Annotations\Post;
use FOS\RestBundle\Controller\FOSRestController;
use FOS\RestBundle\Controller\Annotations;
use FOS\RestBundle\Util\Codes;

use Nelmio\ApiDocBundle\Annotation\ApiDoc;
use JMS\Serializer\SerializerBuilder;

use Symfony\Component\Serializer\Serializer;
use Symfony\Component\Serializer\Encoder\XmlEncoder;
use Symfony\Component\Serializer\Encoder\JsonEncoder;
use Symfony\Component\Serializer\Normalizer\ObjectNormalizer;
use Doctrine\ORM\Query\ResultSetMapping;
use JMS\Serializer\SerializationContext;
use stdClass;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\ResponseHeaderBag;
use Symfony\Component\HttpKernel\Exception\BadRequestHttpException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use \TCPDF;
use AppBundle\Util\Ticket;
use AppBundle\Entity\ViewModel\Shared\MateriaImpartidaView;


class MateriaImpartidaController extends FOSRestController
{
    const NOMBRE_ENTIDAD = 'MateriaImpartida';
    const ENTIDAD_ESTUDIANTE_MATERIA = 'EstudianteMateriaImpartida';
    const ENTIDAD_USUARIOS_ROLES = 'UsuariosRoles';
    const ENTIDAD_PROFESOR_MATERIA = 'ProfesorMateria';
    const ENTIDAD_PUESTOS = 'Puestos';


    private function generarHashFirma(Usuarios $usuario)
    {
        $username = $usuario->getEmail();

        $nombre = $usuario->getNombre() ?: '';

        $primeroApellido = $usuario->getPrimerApellido() ?: '';

        $segundoApellido = $usuario->getSegundoApellido() ?: '';

        $nombreCompleto = $nombre.' '.$primeroApellido.' '.$segundoApellido;

        return hash('md5', $username.' '.$nombreCompleto , false);
    }


    /**
     * Valida una materia impartida firmada 
     *
     * @ApiDoc(
     *   section = "MateriaImpartida",
     *   description = "Valida un registro MateriaImpartida firmada.",
     *   statusCodes = {
     *     201 = "Codigo generado cuando la consulta crea un nuevo Registro",
     *     400 = "Codigo generado cuando la consulta responde con errores."
     *   }
     * )
     * @Get("/materiaImpartida/firmada/{idMateriaImpartida}", requirements={"idMateriaImpartida" = "\d+"}, defaults={"idMateriaImpartida" = 0})
     * @param int $idMateriaImpartida
     *
     * @return Response
     */
    public function firmadaMateriaImpartidaAction($idMateriaImpartida){
        $em = $this->getDoctrine()->getEntityManager();
        $materiaImpartida = $em->getRepository('AppBundle:MateriaImpartida')->findOneBy(
            array('id' => $idMateriaImpartida)
        );
        $estudiantesFirmados = $em->getRepository('AppBundle:FirmasValidacion')->getEstudiantesByActaCalificacion(
            $materiaImpartida->getIdActaCalificacion()->getId()
        );
        $firmas = $em->getRepository('AppBundle:DocumentoFirmaSimpleActaCalificacion')->findBy(
            array('idActaCalificacion' => $materiaImpartida->getIdActaCalificacion()->getId())
        );
        $firmasViewModel = array();
        foreach ($firmas as &$firma){
            $usuarioFirma = $firma->getIdDocumentoFirmaSimple()->getIdFirmaSimple()->getIdUsuario();
            $rol = $firma->getIdRol();
            $firmasViewModel = array_merge($firmasViewModel, array(
                array(
                    'idUsuario'=> $usuarioFirma->getId(),
                    'tipoFirma'=> $rol->getNombre()))
            );
        }


        $resultadoFirma = array();
        $resultadoFirma = array_merge($resultadoFirma, array('estudiantesFirmados' => count($estudiantesFirmados)));
        $resultadoFirma = array_merge($resultadoFirma, array('idMateriaImpartida' => $idMateriaImpartida));
        $resultadoFirma = array_merge($resultadoFirma, array('firmas' => $firmasViewModel));
        $serializedEntity = $this->container->get('serializer')->serialize($resultadoFirma, 'json');
        return new Response($serializedEntity);
    }


    
    /**
     * Firma un registro de materia Impartida
     *
     * @ApiDoc(
     *   section = "MateriaImpartida",
     *   description = "Crea un nuevo registro MateriaImpartida.",
     *   parameters={
     *      {"name"="tipo", "dataType"="integer", "required"=true, "description"="tipo de rol"},
     *      {"name"="idMateriaImpartida", "dataType"="integer", "required"=true, "description"="Materia a impartir"}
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
    public function postMateriaImpartidaFirmarAction(Request $request){
        $usuario = $this->getUser();
        $parametros = $request->request->all();
      //  $usuario =  $this->container->get('app.entity.handler')->get(3, 'Usuarios');
        
        $resultadoFirma = array();
        $rol = null;
        if (array_key_exists('tipo', $parametros) && isset($parametros['tipo'])) {

            $rolesPermitidos = array("PROFESOR","DOCENCIA", "COORDINADOR", "SECRETARIA_ACADEMICA", "PROFESOR_FORANEO");

            if (!in_array($parametros['tipo'], $rolesPermitidos)) {
                throw new BadRequestHttpException(sprintf('Se requiere un tipo de Rol ("PROFESOR","DOCENCIA", "COORDINADOR", "SECRETARIA_ACADEMICA"), ej "tipo":"PROFESOR"'));
        }
            //Se revisa que el usuario tenga el rol igual al del campo tipo 
            foreach($usuario->getRolesdb() as $struct) {
                if ($parametros['tipo'] == $struct->getIdRol()->getNombre()) {
                 
                    $rol = $struct->getIdRol();
                    break;
                }

            if($parametros['tipo'] == 'PROFESOR_FORANEO' && $struct->getIdRol()->getNombre() == 'DOCENCIA'){
                $rol = $struct->getIdRol();
                break; 
            }

            }
            if(is_null($rol)){
                throw new BadRequestHttpException(sprintf('El Usuario no cuenta con el ROL \'%s\'', $parametros['tipo']));
            }
        }else{
            throw new BadRequestHttpException(sprintf('Se requiere un campo tipo, ej "tipo":"PROFESOR"'));
        }

        //if($parametros['tipo'] == 'PROFESOR')
        $em = $this->getDoctrine()->getEntityManager();
        $em->getConnection()->beginTransaction();
        $documentoFirmaSimple = new DocumentoFirmaSimple();
        try {
            //Se revisa si existe una materia con el id del usuario del profesor
            //Si no existe entonces se da por hecho que es de tipo tutorial y se busca
            if($parametros['tipo'] === 'PROFESOR') {
                $materiaImpartida = $em->getRepository('AppBundle:MateriaImpartida')->getByUsuario(
                    $parametros['idMateriaImpartida'],
                    $usuario->getId()
                );
                if (is_null($materiaImpartida)) {
                    $materiaImpartida = $em->getRepository('AppBundle:MateriaImpartida')->getTipoTutorial(
                        $parametros['idMateriaImpartida'],
                        $usuario->getId()
                    );
                    //$resultadoFirma = array_merge($resultadoFirma, array('debugMateria' => 'aqui va la materia tutotrial'));
                }
            }else{
                //Si el rol no es de PROFESOR entonces se obtiene una materia impartida por idMateriaImpartida
                $materiaImpartida = $em->getRepository('AppBundle:MateriaImpartida')->findOneBy(
                    array('id' => $parametros['idMateriaImpartida'])
                );
                if(is_null($materiaImpartida)){
                    throw new NotFoundHttpException(sprintf('No existe relacion entre la materia impartida \'%s\'',$parametros['idMateriaImpartida']));
                }
            }

            //$resultadoFirma = array_merge($resultadoFirma, array('debugMateria' => $materiaImpartida));
            $tipoMateria = $materiaImpartida->getIdMateria()->getIdTipo();

            //$resultadoFirma = array_merge($resultadoFirma, array('debugMateria' => $materiaImpartida));
            //$resultadoFirma = array_merge($resultadoFirma, array('debugActaCalificacion' => $materiaImpartida->getIdActaCalificacion()));
            //Si la materia no tiene un ActaCalificacion entonces le asigna uno 
            if(is_null($materiaImpartida->getIdActaCalificacion()) && $parametros['tipo'] != 'PROFESOR_FORANEO'){
                    $actaCalificacion = new ActaCalificacion();
                    $actaCalificacion->setIdPlanEstudio($materiaImpartida->getIdPromocion()->getIdPlanEstudios());
                    $actaCalificacion->setProfesor(true);
                    $actaCalificacion->setFechaProfesor(new DateTime());
                    $actaCalificacion->setCoordinador(false);
                    $actaCalificacion->setDocencia(false);
                    $actaCalificacion->setSecAcademica(false);
                    $em->persist($actaCalificacion);
                    $em->flush();
                    $firmaSimple = $em->getRepository('AppBundle:FirmaSimple')->findOneBy(
                        array('idUsuario' => $usuario->getId())
                    );

                    
                    
                    if(!isset($firmaSimple)){
                        $firmaSimple = new FirmaSimple();
                        $firmaSimple->setIdUsuario($usuario);
                        $firmaSimple->setFechaCreacion(new DateTime());
                        $firmaSimple->setFirma($this->generarHashFirma($usuario));
                        $em->persist($firmaSimple);
                    }


                    $documentoFirmaSimple->setFecha(new DateTime());
                    $documentoFirmaSimple->setHora(new DateTime());
                    $documentoFirmaSimple->setIp($request->getClientIp());
                    $documentoFirmaSimple->setHostname($request->getHost());
                    $documentoFirmaSimple->setIdFirmaSimple($firmaSimple);
                    $em->persist($documentoFirmaSimple);

                    $documentoFirmaSimpleActaCalificacion = new DocumentoFirmaSimpleActaCalificacion();
                    $documentoFirmaSimpleActaCalificacion->setIdRol($rol);
                    $documentoFirmaSimpleActaCalificacion->setIdActaCalificacion($actaCalificacion);
                    $documentoFirmaSimpleActaCalificacion->setIdDocumentoFirmaSimple($documentoFirmaSimple);
                    $em->persist($documentoFirmaSimpleActaCalificacion);


                    if (count(self::obtenerOptativasMultiples($materiaImpartida->getId())) >= 2) {
                        $arregloMateriasImpartida = self::obtenerOptativasMultiples($materiaImpartida->getId());

                         foreach ($arregloMateriasImpartida as $materiaImpartidaObj) {

                             $materiaImpartidaAc = $em->getRepository('AppBundle:MateriaImpartida')->findOneBy(
                                 array('id' => $materiaImpartidaObj->getId())
                             );

                             $materiaImpartidaAc->setIdActaCalificacion($actaCalificacion);
                         } 

                    } else {
                        $materiaImpartida->setIdActaCalificacion($actaCalificacion);
                    }


                    $resultadoFirma = array_merge($resultadoFirma, array('firmaProfesor' => $documentoFirmaSimpleActaCalificacion));
                $resultadoFirma = array_merge($resultadoFirma, array('tipoOperacionFirma' => 'Creacion'));
            } elseif(is_null($materiaImpartida->getIdActaCalificacion()) && $parametros['tipo'] == 'PROFESOR_FORANEO'){
                    $actaCalificacion = new ActaCalificacion();
                    $actaCalificacion->setIdPlanEstudio($materiaImpartida->getIdPromocion()->getIdPlanEstudios());
                    $actaCalificacion->setProfesor(true);
                    $actaCalificacion->setFechaProfesor(new DateTime());
                    $actaCalificacion->setCoordinador(false);
                    $actaCalificacion->setDocencia(false);
                    $actaCalificacion->setSecAcademica(false);

                    $em->persist($actaCalificacion);
                    $em->flush();
                    $materiaImpartida->setIdActaCalificacion($actaCalificacion);
                    $resultadoFirma = array_merge($resultadoFirma, array('tipoOperacionFirma' => 'Creacion acta calificacion'));
                   

            } elseif ($parametros['tipo'] == 'PROFESOR_FORANEO' ){
                $actaCalificacion = $materiaImpartida->getIdActaCalificacion();
                // $documentoFirmaSimpleActaCalificacionExiste = $em->getRepository('AppBundle:DocumentoFirmaSimpleActaCalificacion')
                //     ->getByActaCalificacionRolUsuario($actaCalificacion,$rol,$usuario);
                // if(isset($documentoFirmaSimpleActaCalificacionExiste)){
                //     throw new BadRequestHttpException(
                //         sprintf('La materia impartida ya cuenta con una firma del usuario \'%s\' con el rol \'%s\'',$usuario->getId(), $rol->getNombre())
                //     );
                // }
                $actaCalificacion->setProfesor(true);
                // $firmaSimple = $em->getRepository('AppBundle:FirmaSimple')->findOneBy(
                //     array('idUsuario' => $usuario->getId())
                // );

                $resultadoFirma = array_merge($resultadoFirma, array('tipoOperacionFirma' => 'Existente'));

            }else{
                $actaCalificacion = $materiaImpartida->getIdActaCalificacion();
                $documentoFirmaSimpleActaCalificacionExiste = $em->getRepository('AppBundle:DocumentoFirmaSimpleActaCalificacion')
                    ->getByActaCalificacionRolUsuario($actaCalificacion,$rol,$usuario);
                if(isset($documentoFirmaSimpleActaCalificacionExiste)){
                    throw new BadRequestHttpException(
                        sprintf('La materia impartida ya cuenta con una firma del usuario \'%s\' con el rol \'%s\'',$usuario->getId(), $rol->getNombre())
                    );
                }

                $firmaSimple = $em->getRepository('AppBundle:FirmaSimple')->findOneBy(
                    array('idUsuario' => $usuario->getId())
                );

                if(!isset($firmaSimple)){
                    $firmaSimple = new FirmaSimple();
                    $firmaSimple->setIdUsuario($usuario);
                    $firmaSimple->setFechaCreacion(new DateTime());
                    $firmaSimple->setFirma($this->generarHashFirma($usuario));
                    $em->persist($firmaSimple);
                }

                $documentoFirmaSimple->setFecha(new DateTime());
                $documentoFirmaSimple->setHora(new DateTime());
                $documentoFirmaSimple->setIp($request->getClientIp());
                $documentoFirmaSimple->setHostname($request->getHost());
                $documentoFirmaSimple->setIdFirmaSimple($firmaSimple);
                $em->persist($documentoFirmaSimple);

                $documentoFirmaSimpleActaCalificacion = new DocumentoFirmaSimpleActaCalificacion();
                $documentoFirmaSimpleActaCalificacion->setIdRol($rol);
                $documentoFirmaSimpleActaCalificacion->setIdActaCalificacion($actaCalificacion);
                $documentoFirmaSimpleActaCalificacion->setIdDocumentoFirmaSimple($documentoFirmaSimple);
                $em->persist($documentoFirmaSimpleActaCalificacion);
                
                if($parametros['tipo'] === 'COORDINADOR'){
                    $actaCalificacion->setCoordinador(true);
                    $actaCalificacion->setFechaCoordinador(new DateTime());
                }

                if($parametros['tipo'] === 'DOCENCIA'){
                    $actaCalificacion->setDocencia(true);
                    $actaCalificacion->setFechaDocencia(new DateTime());
                }

                if($parametros['tipo'] === 'SECRETARIA_ACADEMICA'){
                    $actaCalificacion->setSecAcademica(true);
                    $actaCalificacion->setFechaSecAcademica(new DateTime());
                }

                $resultadoFirma = array_merge($resultadoFirma, array('firmaProfesor' => $documentoFirmaSimpleActaCalificacion));
                $resultadoFirma = array_merge($resultadoFirma, array('tipoOperacionFirma' => 'Existente'));
            }


            if($tipoMateria->getValor() === 'Tutorial' && $parametros['tipo'] === 'PROFESOR'){
                $estudiantesMateriaImpartida = $em->getRepository('AppBundle:EstudianteMateriaImpartida')->getByMateriaImpartidaUsuario(
                  $materiaImpartida,
                  $usuario
                );
                $countEstudiantesFirmados = 0;
                foreach ($estudiantesMateriaImpartida as &$estudiante){
                    $firmaValidacion = new FirmasValidacion();
                    $firmaValidacion->setIdDocumentoFirmaSimpleActaCalificacion($documentoFirmaSimpleActaCalificacion);
                    $firmaValidacion->setIdEstudianteMateriaImpartida($estudiante);
                    $em->persist($firmaValidacion);
                    $countEstudiantesFirmados++;
                }
                $countEstudiantes = count($materiaImpartida->getEstudiantes());

                $estudiantesFirmados = $em->getRepository('AppBundle:FirmasValidacion')->getEstudiantesByActaCalificacion(
                    $materiaImpartida->getIdActaCalificacion()->getId()
                );
                $countEstudiantesFirmados = $countEstudiantesFirmados + count($estudiantesFirmados);
                if($countEstudiantes === $countEstudiantesFirmados){
                    $actaCalificacion->setProfesor(true);
                    $actaCalificacion->setFechaProfesor(new DateTime());
                }else{
                    $actaCalificacion->setProfesor(false);
                    $actaCalificacion->setFechaProfesor(null);
                }

                $resultadoFirma = array_merge($resultadoFirma, array('$countEstudiantes' => $countEstudiantes));
                $resultadoFirma = array_merge($resultadoFirma, array('$countEstudiantesFirmados' => $countEstudiantesFirmados));
            }
            //$em->getConnection()->commit();
            //$em->getConnection()->rollBack();
            $em->flush();
            $serializedEntity = $this->container->get('serializer')->serialize($resultadoFirma, 'json');
            return new Response($serializedEntity);
        } catch (Exception $e) {
            $em->getConnection()->rollBack();
            throw $e;
        }
    }


    /**
     * Lista de registros de MateriasImpartidas.
     *
     * @ApiDoc(
     *   section = "MateriaImpartida",
     *   description = "Lista de registros de MateriasImpartidas.",
     *   statusCodes = {
     *     200 = "Codigo generado cuando la consulta fue correcta",
     *   }
     * )
     *
     * @Annotations\QueryParam(name="pagina", requirements="d+", nullable=true, description="Pagina desde la cual comienza la lista de MateriasImpartidas")
     * @Annotations\QueryParam(name="limit", requirements="d+", nullable=true, description="Cuantos registros debe regresar por pagina")
     * @Annotations\QueryParam(name="criterios", nullable=true, description="Criterios de busqueda(campo~valor:IGUAL,campo2~valor:LIKE)")
     * @Annotations\QueryParam(name="ordenamiento", nullable=true, description="Criterios de ordenamiento(campo:ASC,campo2:DESC)")
     *
     * @param Request $request      the request object
     *
     * @return array
     */
    public function getMateriasImpartidasAction(Request $request)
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
     * Obtiene un registro de un registro MateriaImpartida con un identificador($id)
     *
     * @ApiDoc(
     *   section = "MateriaImpartida",
     *   description = "Obtiene un registro de un registro MateriaImpartida con un identificador($id)",
     *   output = "AppBundle\Entity\MateriaImpartida",
     *   statusCodes = {
     *     200 = "Codigo generado cuando la consulta fue correcta",
     *     404 = "Codigo generado cuando la consulta no encontrada registros"
     *   }
     * )
     *
     *
     * @param int $id Identificador del MateriaImpartida
     *
     * @return Response
     *
     * @throws NotFoundHttpException cuando no existe el registro
     */
    public function getMateriaImpartidaAction($id)
    {
        $materia = $this->getOr404($id);

        $serializer = SerializerBuilder::create()->build();
        $jsonContent = $serializer->serialize($materia, 'json', SerializationContext::create()->enableMaxDepthChecks());

        return json_decode($jsonContent, true);
    }

    /**
     * Crea un nuevo registro MateriaImpartida.
     *
     * @ApiDoc(
     *   section = "MateriaImpartida",
     *   description = "Crea un nuevo registro MateriaImpartida.",
     *   parameters={
     *      {"name"="idMateria", "dataType"="integer", "required"=true, "description"="Materia a impartir"},
     *      {"name"="idTemarioParticular", "dataType"="integer", "required"=true, "description"="idTemarioParticular de la Materia Impartida"},
     *      {"name"="idPeriodoEscolar", "dataType"="integer", "required"=true, "description"="Periodo Escolar de la Materia Impartida"},
     *      {"name"="idPromocion", "dataType"="integer", "required"=true, "description"="Promocion de Materia Impartida"},
     *      {"name"="numeroPeriodo", "dataType"="integer", "required"=false, "description"="numeroPeriodo MateriaImpartida"},
     *      {"name"="idSala", "dataType"="integer", "required"=true, "description"="Sala de MateriaImpartida"},
     *      {"name"="idHorario", "dataType"="integer", "required"=true, "description"="Horario de MateriaImpartida"},
     *      {"name"="idLgac", "dataType"="integer", "required"=true, "description"="Lgac de MateriaImpartida"},
     *      {"name"="idCursoOptativo", "dataType"="integer", "required"=true, "description"="idMateria del Curso Optativo"},
     *      {"name"="idEstatus", "dataType"="integer", "required"=true, "description"="idEstatus MateriaImpartida"},
     *      {"name"="idActaCalificacion", "dataType"="integer", "required"=true, "description"="idActaCalificacion MateriaImpartida"},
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
    public function postMateriaImpartidaAction(Request $request)
    {
        try {
            $newMateriaImpartida = $this->container->get('app.entity.handler')->post(
                $request->request->all(),
                self::NOMBRE_ENTIDAD
            );
            $routeOptions = array(
                    'id' => $newMateriaImpartida->getId(),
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
     * Actualiza una registro de MateriaImpartida existente o Crea un nuevo registro de MateriaImpartida.
     *
     * @ApiDoc(
     *   section = "MateriaImpartida",
     *   description = "Actualiza una registro de MateriaImpartida existente o Crea un nuevo registro de MateriaImpartida.",
     *   parameters={
     *      {"name"="idMateria", "dataType"="integer", "required"=true, "description"="Materia a impartir"},
     *      {"name"="idTemarioParticular", "dataType"="integer", "required"=true, "description"="Archivo de Programa particular"},
     *      {"name"="idPeriodoEscolar", "dataType"="integer", "required"=true, "description"="Periodo Escolar de la Materia Impartida"},
     *      {"name"="idPromocion", "dataType"="integer", "required"=true, "description"="Promocion de Materia Impartida"},
     *      {"name"="numeroPeriodo", "dataType"="integer", "required"=false, "description"="numeroPeriodo MateriaImpartida"},
     *      {"name"="idSala", "dataType"="integer", "required"=true, "description"="Sala de MateriaImpartida"},
     *      {"name"="idHorario", "dataType"="integer", "required"=true, "description"="Horario de MateriaImpartida"},
     *      {"name"="idLgac", "dataType"="integer", "required"=true, "description"="Lgac de MateriaImpartida"},
     *      {"name"="idCursoOptativo", "dataType"="integer", "required"=true, "description"="idMateria del Curso Optativo"},
     *      {"name"="idEstatus", "dataType"="integer", "required"=true, "description"="idEstatus MateriaImpartida"},
     *      {"name"="idActaCalificacion", "dataType"="integer", "required"=true, "description"="idActaCalificacion MateriaImpartida"},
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
     * @param int     $id      the MateriaImpartida id
     *
     * @return Response
     *
     * @throws NotFoundHttpException when  not exist
     */
    public function putMateriaImpartidaAction(Request $request, $id)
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
     * Actualiza un registro de MateriaImpartida existente.
     *
     * @ApiDoc(
     *   section = "MateriaImpartida",
     *   description = "Actualiza un registro de MateriaImpartida existente.",
     *   parameters={
     *      {"name"="idMateria", "dataType"="integer", "required"=true, "description"="Materia a impartir"},
     *      {"name"="idTemarioParticular", "dataType"="integer", "required"=true, "description"="Archivo de Programa particular"},
     *      {"name"="idPeriodoEscolar", "dataType"="integer", "required"=true, "description"="Periodo Escolar de la Materia Impartida"},
     *      {"name"="idPromocion", "dataType"="integer", "required"=true, "description"="Promocion de Materia Impartida"},
     *      {"name"="numeroPeriodo", "dataType"="integer", "required"=false, "description"="numeroPeriodo MateriaImpartida"},
     *      {"name"="idSala", "dataType"="integer", "required"=true, "description"="Sala de MateriaImpartida"},
     *      {"name"="idHorario", "dataType"="integer", "required"=true, "description"="Horario de MateriaImpartida"},
     *      {"name"="idLgac", "dataType"="integer", "required"=true, "description"="Lgac de MateriaImpartida"},
     *      {"name"="idCursoOptativo", "dataType"="integer", "required"=true, "description"="idMateria del Curso Optativo"},
     *      {"name"="idEstatus", "dataType"="integer", "required"=true, "description"="idEstatus MateriaImpartida"},
     *      {"name"="idActaCalificacion", "dataType"="integer", "required"=true, "description"="idActaCalificacion MateriaImpartida"},
     *   },
     *   statusCodes = {
     *     204 = "Codigo generado cuando la consulta actualiza un Registro",
     *     400 = "Codigo generado cuando la consulta responde con errores."
     *   }
     * )
     *
     *
     * @param Request $request the request object
     * @param int     $id      the MateriaImpartida id
     *
     * @return Response
     *
     * @throws NotFoundHttpException when MateriaImpartida not exist
     */
    public function patchMateriaImpartidaAction(Request $request, $id)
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
     * Elimina un registro de MateriaImpartida existente.
     *
     * @ApiDoc(
     *   section = "MateriaImpartida",
     *   description = "Elimina un registro de MateriaImpartida existente.",
     *   statusCodes = {
     *     204 = "Codigo generado cuando la consulta actualiza un Registro",
     *     400 = "Codigo generado cuando la consulta responde con errores."
     *   }
     * )
     *
     *
     * @param int     $id      the MateriaImpartida id
     *
     * @return Response
     *
     * @throws NotFoundHttpException when MateriaImpartida not exist
     */
    public function deleteMateriaImpartidaAction($id)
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
     * Busca un registro de MateriaImpartida o lanza una excepción 404.
     *
     * @param mixed $id
     *
     * @return MateriaImpartida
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
     * Busca un registro de MateriaImpartida o lanza una excepción 404.
     *
     * @param mixed $id
     *
     * @return Archivos
     *
     * @throws NotFoundHttpException
     */
    protected function getOr404Archivo($id)
    {
        if (!($archivo = $this->container->get('app.entityfile.handler')->get($id, self::ENTIDAD_ARCHIVO))) {
            throw new NotFoundHttpException(sprintf('El recurso \'%s\' no fue encontrado.',$id));
        }
        return $archivo;
    }

    /**
     *
     * Obtiene el pdf del acta de la MateriaImpartida con un identificador($id)
     *
     * @ApiDoc(
     *   section = "MateriaImpartida",
     *   description = "Obtiene un registro de un registro MateriaImpartida con un identificador($id)",
     *   statusCodes = {
     *     200 = "Codigo generado cuando la consulta fue correcta",
     *     404 = "Codigo generado cuando la consulta no encontrada registros"
     *   }
     * )
     *
     *
     * @param int $id Identificador de la MateriaImpartida
     *
     * @return Response
     *
     * @throws NotFoundHttpException cuando no existe el registro
     */
    public function getActaPdfAction($id,Request $request)
    {
        $resultadoPDF = '';
        $estudianteMateria = $this->getOr404($id);
        if($estudianteMateria){
            $urlBaseExport = $this->getUrlBaseUrlEntidad($request->getUri());
            $currentUrl = str_replace(strtolower(self::NOMBRE_ENTIDAD), 'exportarentidad', $urlBaseExport);
            $idEstudianteMateria = '&id=' . $id;
            $entidad = '&entidad=' . self::NOMBRE_ENTIDAD;
            $token = '&ticket='.Ticket::generarExportar($request->getClientIp(),self::NOMBRE_ENTIDAD);
            if (count(self::obtenerOptativasMultiples($id)) >= 2) {
                $tutorial = '&optativasRepetidas=optativasRepetidas';
                $resultadoPDF = $currentUrl . 'exportarentidad=PDF' . $idEstudianteMateria. $entidad .$tutorial. $token;
            } else {
                $resultadoPDF = $currentUrl . 'exportarentidad=PDF' . $idEstudianteMateria. $entidad . $token;
            }

        }

        return $resultadoPDF;
    }

    /**
     *
     * Obtiene el pdf del acta tutoria de la MateriaImpartida con un identificador($id)
     *
     * @ApiDoc(
     *   section = "MateriaImpartida",
     *   description = "Obtiene un registro de un registro MateriaImpartida con un identificador($id)",
     *   statusCodes = {
     *     200 = "Codigo generado cuando la consulta fue correcta",
     *     404 = "Codigo generado cuando la consulta no encontrada registros"
     *   }
     * )
     *
     *
     * @param int $id Identificador de la MateriaImpartida
     *
     * @return Response
     *
     * @throws NotFoundHttpException cuando no existe el registro
     */
    public function getActaPdfTutorialAction($id,Request $request)
    {
        $resultadoPDF = '';
        $estudianteMateria = $this->getOr404($id);
        if($estudianteMateria){
            $urlBaseExport = $this->getUrlBaseUrlEntidad($request->getUri());
            $currentUrl = str_replace(strtolower(self::NOMBRE_ENTIDAD), 'exportarentidad', $urlBaseExport);
            $idEstudianteMateria = '&id=' . $id;
            $entidad = '&entidad=' . self::NOMBRE_ENTIDAD;
            $token = '&ticket='.Ticket::generarExportar($request->getClientIp(),self::NOMBRE_ENTIDAD);
            $tutorial = '&tutorial=tutorial';
            $resultadoPDF = $currentUrl . 'exportarentidad=PDF' . $idEstudianteMateria. $entidad .$tutorial. $token;

        }

        return $resultadoPDF;
    }

     /**
     *
     * Obtiene el pdf del acta tutorial general de la MateriaImpartida con un identificador($id)
     *
     * @ApiDoc(
     *   section = "MateriaImpartida",
     *   description = "Obtiene un registro de un registro MateriaImpartida con un identificador($id)",
     *   statusCodes = {
     *     200 = "Codigo generado cuando la consulta fue correcta",
     *     404 = "Codigo generado cuando la consulta no encontrada registros"
     *   }
     * )
     *
     *
     * @param int $id Identificador de la MateriaImpartida
     *
     * @return Response
     *
     * @throws NotFoundHttpException cuando no existe el registro
     */
    public function getActaPdfTutorialGeneralAction($id,Request $request)
    {
        $resultadoPDF = '';
        $estudianteMateria = $this->getOr404($id);
        if($estudianteMateria){
            $urlBaseExport = $this->getUrlBaseUrlEntidad($request->getUri());
            $currentUrl = str_replace(strtolower(self::NOMBRE_ENTIDAD), 'exportarentidad', $urlBaseExport);
            $idEstudianteMateria = '&id=' . $id;
            $entidad = '&entidad=' . self::NOMBRE_ENTIDAD;
            $token = '&ticket='.Ticket::generarExportar($request->getClientIp(),self::NOMBRE_ENTIDAD);
            $tutorial = '&tutorialgeneral=tutorialgeneral';
            $resultadoPDF = $currentUrl . 'exportarentidad=PDF' . $idEstudianteMateria. $entidad .$tutorial. $token;

        }

        return $resultadoPDF;
    }

    /**
     *
     * Obtiene el pdf del acta movilidad de la MateriaImpartida con un identificador($id)
     *
     * @ApiDoc(
     *   section = "MateriaImpartida",
     *   description = "Obtiene un registro de un registro MateriaImpartida con un identificador($id)",
     *   statusCodes = {
     *     200 = "Codigo generado cuando la consulta fue correcta",
     *     404 = "Codigo generado cuando la consulta no encontrada registros"
     *   }
     * )
     *
     *
     * @param int $id Identificador de la MateriaImpartida
     *
     * @return Response
     *
     * @throws NotFoundHttpException cuando no existe el registro
     */
    public function getActaPdfMovilidadAction($id,Request $request)
    {
        $resultadoPDF = '';
        $estudianteMateria = $this->getOr404($id);
        if($estudianteMateria){
            $urlBaseExport = $this->getUrlBaseUrlEntidad($request->getUri());
            $currentUrl = str_replace(strtolower(self::NOMBRE_ENTIDAD), 'exportarentidad', $urlBaseExport);
            $idEstudianteMateria = '&id=' . $id;
            $entidad = '&entidad=' . self::NOMBRE_ENTIDAD;
            $token = '&ticket='.Ticket::generarExportar($request->getClientIp(),self::NOMBRE_ENTIDAD);
            $tutorial = '&movilidad=movilidad';
            $resultadoPDF = $currentUrl . 'exportarentidad=PDF' . $idEstudianteMateria. $entidad .$tutorial. $token;

        }

        return $resultadoPDF;
    }

    
    /**
     *
     * Obtiene el pdf de lista de asistencia de la MateriaImpartida con un identificador($id)
     *
     * @ApiDoc(
     *   section = "MateriaImpartida",
     *   parameters={
     *      {"name"="idProfesor", "dataType"="integer", "required"=true, "description"="id del profesor que imparte la materia"}
     *   },
     *   description = "Obtiene un registro de un registro MateriaImpartida con un identificador($id)",
     *   statusCodes = {
     *     200 = "Codigo generado cuando la consulta fue correcta",
     *     404 = "Codigo generado cuando la consulta no encontrada registros"
     *   }
     * )
     *
     *
     * @param int $id Identificador de la MateriaImpartida
     *
     * @return Response
     *
     * @throws NotFoundHttpException cuando no existe el registro
     */
    public function getListaAsistenciaPdfAction($id,Request $request)
    {
        $idProfesor = $request->get('idProfesor');
        $resultadoPDF = '';
        $estudianteMateria = $this->getOr404($id);
        if($estudianteMateria){
            $urlBaseExport = $this->getUrlBaseUrlEntidad($request->getUri());
            $currentUrl = str_replace(strtolower(self::NOMBRE_ENTIDAD), 'exportarentidad', $urlBaseExport);
            $idEstudianteMateria = '&id=' . $id;
            $entidad = '&entidad=' . self::NOMBRE_ENTIDAD;
            $token = '&ticket='.Ticket::generarExportar($request->getClientIp(),self::NOMBRE_ENTIDAD);
            $tutorial = '&listaasistencia=listaasistencia';
            $idprofesor = '&idprofesor='.$idProfesor;
            $resultadoPDF = $currentUrl . 'exportarentidad=PDF' . $idEstudianteMateria.$idprofesor.$entidad .$tutorial. $token;

        }

        return $resultadoPDF;
    }

    /**
     *
     * Obtiene el excel de lista de asistencia de la MateriaImpartida con un identificador($id)
     *
     * @ApiDoc(
     *   section = "MateriaImpartida",
     *   parameters={
     *      {"name"="idProfesor", "dataType"="integer", "required"=true, "description"="id del profesor que imparte la materia"}
     *   },
     *   description = "Obtiene un registro de un registro MateriaImpartida con un identificador($id)",
     *   statusCodes = {
     *     200 = "Codigo generado cuando la consulta fue correcta",
     *     404 = "Codigo generado cuando la consulta no encontrada registros"
     *   }
     * )
     *
     *
     * @param int $id Identificador de la MateriaImpartida
     *
     * @return Response
     *
     * @throws NotFoundHttpException cuando no existe el registro
     */
    public function getListaAsistenciaExcelAction($id,Request $request)
    {
        $idProfesor = $request->get('idProfesor');
        $resultadoPDF = '';
        $estudianteMateria = $this->getOr404($id);
        if($estudianteMateria){
            $urlBaseExport = $this->getUrlBaseUrlEntidad($request->getUri());
            $currentUrl = str_replace(strtolower(self::NOMBRE_ENTIDAD), 'exportarentidad', $urlBaseExport);
            $idEstudianteMateria = '&id=' . $id;
            $entidad = '&entidad=' . self::NOMBRE_ENTIDAD;
            $token = '&ticket='.Ticket::generarExportar($request->getClientIp(),self::NOMBRE_ENTIDAD);
            $tutorial = '&listaasistencia=listaasistencia';
            $idprofesor = '&idprofesor='.$idProfesor;
            $resultadoPDF = $currentUrl . 'exportarentidad=EXCEL' . $idEstudianteMateria.$idprofesor.$entidad .$tutorial. $token;

        }

        return $resultadoPDF;
    }

    /**
     *
     * Obtiene un registro la Inscripcion del Estudiante con un identificador($id)
     *
     * @ApiDoc(
     *   section = "MateriaImpartida",
     *   description = "Obtiene una Lista de estudiantes de un registro Materia Impartida con un identificador($id)",
     *   parameters={
     *      {
     *     "name"="formato", "dataType"="string", "required"=true, "description"="formato solicitado"},
     *     },
     *   statusCodes = {
     *     200 = "Codigo generado cuando la consulta fue correcta",
     *     404 = "Codigo generado cuando la consulta no encontrada registros"
     *   }
     * )
     *
     *
     * @param int $id Identificador del Estudiante
     *
     * @return Response
     *
     * @throws NotFoundHttpException cuando no existe el registro
     */
    public function getEstudiantesPorMateriaAction($id,Request $request)
    {
        $resultados = '';
        $estudiante = $this->getOr404($id);
        if($estudiante){
            $urlBaseExport = $this->getUrlBaseUrlEntidad($request->getUri());
            $currentUrl = str_replace(strtolower(self::NOMBRE_ENTIDAD), 'exportarentidad', $urlBaseExport);
            $idEstudianteMateria = '&id=' . $id;
            $entidad = '&entidad=' . self::NOMBRE_ENTIDAD;
            $token = '&ticket='.Ticket::generarExportar($request->getClientIp(),self::NOMBRE_ENTIDAD);
            $resultados['exportarEntityPDF'] = $currentUrl . 'exportarentidad=PDF' . $idEstudianteMateria. $entidad . $token;
            $resultados['exportarEntityEXCEL'] = $currentUrl . 'exportarentidad=EXCEL' . $idEstudianteMateria. $entidad . $token;
        }
        return $resultados;
    }


    public static function exportExcel($listaElementos, $phpExcel, $request){
        $phpExcelObject = $phpExcel->createPHPExcelObject();

        $activeSheet = $phpExcelObject->setActiveSheetIndex(0);
        $activeSheet->setCellValue('A1', 'Nombre de la materiaImpartida');
        $activeSheet->setCellValue('B1', 'Ubicación');
        $activeSheet->setCellValue('C1', 'Última actualización');
        $activeSheet->setCellValue('D1', 'Estatus');

        $i = 2;
        foreach ($listaElementos as $elemento) {
            $activeSheet->setCellValue('A'.$i, $elemento->getDescripcion());
            $activeSheet->setCellValue('B'.$i, $elemento->getUbicacion());
            $activeSheet->setCellValue('C'.$i, $elemento->getUltimaActualizacion()->format('Y-m-d H:i'));
            $activeSheet->setCellValue('D'.$i, ($elemento->getIdEstatus()) ? $elemento->getIdEstatus()->getValor() : '');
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

        $pdf->Cell(40, 7, 'Nombre de la materiaImpartida', 1, 0, 'C');
        $pdf->Cell(40, 7, 'Ubicación', 1, 0, 'C');
        $pdf->Cell(40, 7, 'Última actualización', 1, 0, 'C');
        $pdf->Cell(40, 7, 'Estatus', 1, 0, 'C');
        $pdf->Ln();

        $i = 2;
        foreach ($listaElementos as $elemento) {
            $pdf->Cell(40, 7, $elemento->getDescripcion(), 1, 0, 'C');
            $pdf->Cell(40, 7, $elemento->getUbicacion(), 1, 0, 'C');
            $pdf->Cell(40, 7, $elemento->getUltimaActualizacion()->format('Y-m-d H:i'), 1, 0, 'C');
            $pdf->Cell(40, 7, ($elemento->getIdEstatus()) ? $elemento->getIdEstatus()->getValor() : '', 1, 0, 'C');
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

    public function exportEntityPDF($materiaImpartida, $request){
        $exportarPDFEntidad = 'PDF';
        $exportarArray = explode('api/v1', $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']);
        //EstudiantesMateria
        $urlBaseExport = $exportarArray[0] . 'api/v1/estudiantemateriaimpartida';
        $parametros='idMateriaImpartida.id~'.$materiaImpartida->getId().':IGUAL';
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
        $parametrosOrdenamiento = 'idEstudiante.idDatosPersonales.primerApellido:ASC,idEstudiante.idDatosPersonales.segundoApellido:ASC,idEstudiante.idDatosPersonales.nombre:ASC';
        $ordenamiento = null;
        if($parametrosOrdenamiento){
            foreach (explode(',', $parametrosOrdenamiento) as $parametro) {
                $parametroArray = explode(':', $parametro);
                $ordenamiento[$parametroArray[0]] = (count($parametroArray) > 1)? $parametroArray[1] : 'ASC';
            }
        }
        $estudiantes = $this->container->get('app.entity.handler')
            ->all(self::ENTIDAD_ESTUDIANTE_MATERIA,$urlBaseExport, 0, 0, $criterios, $ordenamiento, $request->getClientIp(), array(), $exportarPDFEntidad);
        
        $programaDocente = strtoupper($materiaImpartida->getIdPromocion()->getIdProgramaDocente()->getDescripcion());
        $semestre = null;
        switch ($materiaImpartida->getNumeroPeriodo()) {
            case 1: $semestre = 'Primer'; break;
            case 2: $semestre = 'Segundo'; break;
            case 3: $semestre = 'Tercer'; break;
            case 4: $semestre = 'Cuarto'; break;
            case 5: $semestre = 'Quinto'; break;
            case 6: $semestre = 'Sexto'; break;
            case 7: $semestre = 'Séptimo'; break;
            case 8: $semestre = 'Octavo'; break;
            case 9: $semestre = 'Noveno'; break;
            case 10: $semestre = 'Décimo'; break;
        }

        //Coordinador
        $urlBaseExport = $exportarArray[0] . 'api/v1/usuariosroles';
        $parametros='idRol.id~2:IGUAL,idUsuario.idProgramaDocente.id~'.$materiaImpartida->
            getIdPromocion()->getIdProgramaDocente()->getId().':IGUAL;AND';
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
        $usuariosRoles = $this->container->get('app.entity.handler')
            ->all(self::ENTIDAD_USUARIOS_ROLES,$urlBaseExport, 0, 0, $criterios, 0, $request->getClientIp(), array(), $exportarPDFEntidad);
        $coordinador = null;
        if ($usuariosRoles['lista'][0])
            $coordinador = array_pop($usuariosRoles['lista'])->getIdUsuario();

        //Profesor
        $urlBaseExport = $exportarArray[0] . 'api/v1/profesoresmaterias';
        $parametros='titular~true:IGUAL,idMateriaImpartida.id~'.$materiaImpartida->getId().':IGUAL;AND';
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
        $profesoresMaterias = $this->container->get('app.entity.handler')
            ->all(self::ENTIDAD_PROFESOR_MATERIA,$urlBaseExport, 0, 0, $criterios, 0, $request->getClientIp(), array(), $exportarPDFEntidad);
        $profesor = null;
        if (sizeof($profesoresMaterias['lista'] > 0)){
            $profesor = reset($profesoresMaterias['lista']);
            if($profesor){
                $profesor = $profesor->getIdProfesor();
            }
            
        }
            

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
            ->all(self::ENTIDAD_PUESTOS,$urlBaseExport, 0, 0, $criterios, 0, $request->getClientIp(), array(), $exportarPDFEntidad);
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

        $pathFirmaCoordinador = null;
        if ($coordinador)
            if ($coordinador->getIdFirma()) {
                $pathFirmaCoordinador = $this->container->get('app.entityfile.handler')->getPath(
                    $coordinador->getIdFirma());
                if (!file_exists($pathFirmaCoordinador)) {
                    $pathFirmaCoordinador = null;
                }
            }
        $pathFirmaProfesor = null;
        if ($profesor)
            if ($profesor->getIdUsuario()->getIdFirma()) {
                $pathFirmaProfesor = $this->container->get('app.entityfile.handler')->getPath(
                    $profesor->getIdUsuario()->getIdFirma());
                if (!file_exists($pathFirmaProfesor)) {
                    $pathFirmaProfesor = null;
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

        $listaEstudiante = array();
        foreach ($estudiantes['lista'] as $estudiante) {
            if ($estudiante->getIdEstudiante() && $estudiante->getIdEstudiante()->getIdDatosPersonales())
                $listaEstudiante[$estudiante->getIdEstudiante()->getIdDatosPersonales()->getPrimerApellido().
                    ' '.$estudiante->getIdEstudiante()->getIdDatosPersonales()->getSegundoApellido().' '.
                    $estudiante->getIdEstudiante()->getIdDatosPersonales()->getNombre()] = $estudiante;
        }
        
        // ksort($listaEstudiante);

        $orientacion = 'P';
        $width = 180;

        $pdf_filename = tempnam(sys_get_temp_dir(), "pdf");
        $pdf = new TCPDF('L', 'mm', 'Letter', true, 'UTF-8', false);
        $pdf->SetFillColor(255, 255, 200);


        $pdf->setCreator('COLSAN');
        $pdf->setPrintHeader(false);
        $pdf->setPrintFooter(false);
        $pdf->SetMargins(PDF_MARGIN_LEFT, PDF_MARGIN_TOP, PDF_MARGIN_RIGHT);
        $pdf->SetAutoPageBreak(FALSE, PDF_MARGIN_BOTTOM);
       // $pdf->AddPage($orientacion,'Letter');


      //  $pdf->writeHTMLCell($w = $width, $h = 0, $x = '', $y = 10, $html, $border = 0, $ln = 0, $fill = 0, $reseth = true, $align = '', $autopadding = true);

        if ($request->get('formato') == 'EstudiantesMateriaImpartida') {
            $html = $this->renderView(
                'formatos/lista-asistencia.html.twig',
                array(
                    'asistencias' => $estudiantes['lista'],
                    'idiomas' => false
                )
            );
            $pdf->AddPage($orientacion,'Letter');
            $pdf->writeHTMLCell($w = $width, $h = 0, $x = '', $y = 10, $html, $border = 0, $ln = 0, $fill = 0, $reseth = true, $align = '', $autopadding = true);
        }elseif($request->get('listaasistencia') == 'listaasistencia'){
            $idProfesor = $request->get('idProfesor');
            
            $em = $this->getDoctrine()->getEntityManager();
            
        	$em = $this->getDoctrine()->getEntityManager();


        	if ($materiaImpartida->getIdMateria()->getIdTipo()->getId() == 3) {
            /*$query = $em->createQuery("SELECT emi
                    FROM AppBundle\Entity\EstudianteMateriaImpartida emi
                    INNER JOIN AppBundle\Entity\MateriaImpartida mi WITH mi.id = emi.idMateriaImpartida
                    INNER JOIN AppBundle\Entity\Estudiantes e WITH e.id = emi.idEstudiante
                    INNER JOIN AppBundle\Entity\DatosPersonales dp WITH e.idDatosPersonales = dp.id
                    INNER JOIN AppBundle\Entity\Tutores t WITH t.id = e.idTutor
                    INNER JOIN AppBundle\Entity\Profesores p WITH p.id = t.idProfesor
                    WHERE e.idEstatus=1006 AND mi.id=".$materiaImpartida->getId()." AND p.id=".$idProfesor.
                    " order by dp.primerApellido asc, dp.segundoApellido asc, dp.nombre asc");*/

                    $query = $em->createQuery("SELECT esmi
                        FROM AppBundle\Entity\EstudianteMateriaImpartida as esmi, 
                        AppBundle\Entity\Estudiantes as es,
                        AppBundle\Entity\DatosPersonales as dp,
                        AppBundle\Entity\MateriaImpartida as mi,
                        AppBundle\Entity\PeriodoEscolar as periodo,
                        AppBundle\Entity\PromocionPeriodoEscolar as promoperiodo,
                        AppBundle\Entity\Tutores as t, 
                        AppBundle\Entity\Profesores as prof
                        where esmi.idEstudiante = es.id and
                        esmi.idMateriaImpartida = mi.id and
                        es.idTutor = t.id and
                        es.idDatosPersonales = dp.id and
                        mi.idPeriodoEscolar = periodo.id and
                        promoperiodo.idPeriodoEscolar = periodo.id and
                        promoperiodo.idPromocion = es.idPromocion and
                        promoperiodo.numSemestre <= es.numPeriodoActual and
                        prof.id = t.idProfesor and
                        mi.id = ".$materiaImpartida->getId()." AND prof.id = ".$idProfesor.
                        " order by dp.primerApellido asc, dp.segundoApellido asc, dp.nombre asc");
        	} else {
            /*$query = $em->createQuery("SELECT emi
                    FROM AppBundle\Entity\EstudianteMateriaImpartida emi
                    INNER JOIN AppBundle\Entity\MateriaImpartida mi WITH mi.id = emi.idMateriaImpartida
                    INNER JOIN AppBundle\Entity\ProfesorMateria pm WITH pm.idMateriaImpartida = mi.id
                    INNER JOIN AppBundle\Entity\PeriodoEscolar periodo WITH mi.idPeriodoEscolar = periodo.id
                    INNER JOIN AppBundle\Entity\PromocionPeriodoEscolar prm WITH prm.idPeriodoEscolar = periodo.id
                    INNER JOIN AppBundle\Entity\Estudiantes e WITH prm.idPromocion = e.idPromocion
                    INNER JOIN AppBundle\Entity\Profesores p WITH p.id = pm.idProfesor
                    WHERE mi.id=".$materiaImpartida->getId()." AND p.id=".$idProfesor." AND prm.numSemestre <= e.numPeriodoActual".
                    " AND prm.numSemestre = e.numPeriodoActual");*/

                    $query = $em->createQuery("SELECT esmi
                        FROM AppBundle\Entity\EstudianteMateriaImpartida as esmi, 
                        AppBundle\Entity\Estudiantes as es,
                        AppBundle\Entity\MateriaImpartida as mi,
                        AppBundle\Entity\PeriodoEscolar as periodo,
                        AppBundle\Entity\PromocionPeriodoEscolar as promoperiodo,
                        AppBundle\Entity\ProfesorMateria as prof_mat,
                        AppBundle\Entity\Profesores as prof
                        where
                        esmi.idMateriaImpartida = mi.id and
                        prof_mat.idMateriaImpartida = mi.id and
                        mi.idPeriodoEscolar = periodo.id and
                        promoperiodo.idPeriodoEscolar = periodo.id and
                        promoperiodo.idPromocion = es.idPromocion and
                        promoperiodo.numSemestre <= es.numPeriodoActual and
                        prof.id = prof_mat.idProfesor and
                        mi.id = ".$materiaImpartida->getId()." AND prof.id = ".$idProfesor);
						/*where esmi.idEstudiante = es.id and*/
        	}
                    
			$estudiantes['lista'] = $query->getResult();
			$listaEstudiante = array();
			$nombreCompleto;
        	foreach ($estudiantes['lista'] as $estudiante) {

            	if ($estudiante->getIdEstudianteMovilidadExterna() && $estudiante->getIdEstudianteMovilidadExterna()->getIdDatosPersonales()) {

                        if ($materiaImpartida->getIdMateria()->getIdTipo()->getId() != 3) {
                             $nombreCompleto = self::eliminarAcentos($estudiante->getIdEstudianteMovilidadExterna()->getIdDatosPersonales()->getPrimerApellido().
                            ' '.$estudiante->getIdEstudianteMovilidadExterna()->getIdDatosPersonales()->getSegundoApellido().' '.
                            $estudiante->getIdEstudianteMovilidadExterna()->getIdDatosPersonales()->getNombre());

                            $listaEstudiante[$nombreCompleto] = $estudiante;
                        } else {
                            $listaEstudiante[$estudiante->getIdEstudianteMovilidadExterna()->getIdDatosPersonales()->getPrimerApellido().
                            ' '.$estudiante->getIdEstudianteMovilidadExterna()->getIdDatosPersonales()->getSegundoApellido().' '.
                            $estudiante->getIdEstudianteMovilidadExterna()->getIdDatosPersonales()->getNombre()] = $estudiante;
                        }

                       
                }
            
            	if ($estudiante->getIdEstudiante() && $estudiante->getIdEstudiante()->getIdDatosPersonales()) {

                        if ($materiaImpartida->getIdMateria()->getIdTipo()->getId() != 3) {

                            $nombreCompleto = self::eliminarAcentos($estudiante->getIdEstudiante()->getIdDatosPersonales()->getPrimerApellido().
                            ' '.$estudiante->getIdEstudiante()->getIdDatosPersonales()->getSegundoApellido().' '.
                            $estudiante->getIdEstudiante()->getIdDatosPersonales()->getNombre());

                            $listaEstudiante[$nombreCompleto] = $estudiante;
                        } else {
                             $listaEstudiante[$estudiante->getIdEstudiante()->getIdDatosPersonales()->getPrimerApellido().
                            ' '.$estudiante->getIdEstudiante()->getIdDatosPersonales()->getSegundoApellido().' '.
                            $estudiante->getIdEstudiante()->getIdDatosPersonales()->getNombre()] = $estudiante;
                        }
                }

        	}

            //setlocale(LC_ALL, "es_MX");
            //var_dump($listaEstudiante);

            // ordenar la consulta que no viene ordenada
            if ($materiaImpartida->getIdMateria()->getIdTipo()->getId() != 3) {
                 ksort($listaEstudiante);
            }

            $imprimirTitulo = true;
            $alumnosPorPagina = 20;
            $listaEstudiante = array_chunk($listaEstudiante, $alumnosPorPagina, true);
            
            $arrayIndex = 1;

            foreach ($listaEstudiante as $arrayEstudiante) {
                $html = $this->renderView(
                	'formatos/lista-asistencia-estudiante-materia-impartida.html.twig',  
					array(
						'materiaImpartida' => $materiaImpartida,
						'asistencias' => $arrayEstudiante,
						'programaDocente' => $programaDocente,
						'idiomas' => false, 
						'imprimirTitulo' => $imprimirTitulo,
						'arrayIndex' => $arrayIndex
						)
				);

				$pdf->AddPage($orientacion,'Letter');
				$fontname = 'helvetica'; //georgia
				$pdf->SetAutoPageBreak(false, PDF_MARGIN_BOTTOM);
				$pdf->SetFont($fontname, '', 12);
				$pdf->writeHTMLCell($w = $width, $h = 0, $x = '', $y = 10, $html, $border = 0, $ln = 0, $fill = 0, $reseth = true, $align = '', $autopadding = true);
				$pdf->SetFont($fontname, '', 8);
				$pdf->Text(20, 270, "Art. 18 del reglamento de estudios superiores. Para tener derecho a la evaluación final, los estudiantes deberán haber asistido al ");
				$pdf->Text(60, 273, "80% de las sesiones o actividades programadas en cada asignatura.");

				
				$imprimirTitulo = false;
				$arrayIndex +=  $alumnosPorPagina;

            }

            if(empty($listaEstudiante)){
                $html = $this->renderView(
					'formatos/lista-asistencia-estudiante-materia-impartida.html.twig',  
					array(
						'materiaImpartida' => $materiaImpartida,
						'asistencias' => [],
						'programaDocente' => $programaDocente,
						'idiomas' => false, 
						'imprimirTitulo' => $imprimirTitulo,
						'arrayIndex' => 0
					)
				);

				$pdf->AddPage($orientacion,'Letter');
				$fontname = 'helvetica'; //georgia
				$pdf->SetAutoPageBreak(false, PDF_MARGIN_BOTTOM);
				$pdf->SetFont($fontname, '', 12);
				$pdf->writeHTMLCell($w = $width, $h = 0, $x = '', $y = 10, $html, $border = 0, $ln = 0, $fill = 0, $reseth = true, $align = '', $autopadding = true);
				$pdf->SetFont($fontname, '', 8);
				$pdf->Text(20, 270, "Art. 18 del reglamento de estudios superiores. Para tener derecho a la evaluación final, los estudiantes deberán haber asistido al ");
				$pdf->Text(60, 273, "80% de las sesiones o actividades programadas en cada asignatura.");

            }
           
        }elseif($request->get('tutorial') == 'tutorial'){
             $htmlTwig = 'formatos/acta_calificaciones_tutorial.html.twig';

            $em = $this->getDoctrine()->getEntityManager();
            
                $em = $this->getDoctrine()->getEntityManager();

                $query = $em->createQuery("SELECT esmi
                            FROM AppBundle\Entity\EstudianteMateriaImpartida as esmi, 
                            AppBundle\Entity\Estudiantes as es,
                            AppBundle\Entity\DatosPersonales as dp,
                            AppBundle\Entity\MateriaImpartida as mi,
                            AppBundle\Entity\PeriodoEscolar as periodo,
                            AppBundle\Entity\PromocionPeriodoEscolar as promoperiodo
                            where esmi.idEstudiante = es.id and
                            es.idDatosPersonales = dp.id and
                            esmi.idMateriaImpartida = mi.id and
                            mi.idPeriodoEscolar = periodo.id and
                            promoperiodo.idPeriodoEscolar = periodo.id and
                            promoperiodo.idPromocion = es.idPromocion and
                            promoperiodo.numSemestre <= es.numPeriodoActual and
                            mi.id = ".$materiaImpartida->getId().
                            "order by dp.primerApellido asc, dp.segundoApellido asc, dp.nombre asc");


            $estudiantes['lista'] = $query->getResult();
            $listaEstudiante = array();
            foreach ($estudiantes['lista'] as $estudiante) {
                if ($estudiante->getIdEstudiante() && $estudiante->getIdEstudiante()->getIdDatosPersonales())
                    $listaEstudiante[$estudiante->getIdEstudiante()->getIdDatosPersonales()->getPrimerApellido().
                        ' '.$estudiante->getIdEstudiante()->getIdDatosPersonales()->getSegundoApellido().' '.
                        $estudiante->getIdEstudiante()->getIdDatosPersonales()->getNombre()] = $estudiante;
            }

            $orientacion = 'L';
            $width = 250;
            $imprimirTitulo = true;
            $alumnosPorPagina = 10;
            $listaEstudiante = array_chunk($listaEstudiante, $alumnosPorPagina, true);
            
            $arrayIndex = 1;

            foreach ($listaEstudiante as $arrayEstudiante) {
                $html = $this->renderView(
                    $htmlTwig,  
                    array(
                        'materiaImpartida' => $materiaImpartida,
                        'estudiantes' => $arrayEstudiante,
                        'programaDocente' => $programaDocente,
                        'semestre' => $semestre,
                        'coordinador' => $coordinador,
                        'firmaCoordinador' => $pathFirmaCoordinador,
                        'profesor' => $profesor,
                        'firmaProfesor' => $pathFirmaProfesor,
                        'director' => $director,
                        'firmaDirector' => $pathFirmaDirector,
                        'secretaria' => $secretaria,
                        'firmaSecretaria' => $pathFirmaSecretaria,
                        'imprimirTitulo' => $imprimirTitulo,
                        'arrayIndex' => $arrayIndex
                    )
                );
            
                $htmlFirmas = $this->renderView(
                    'formatos/acta_calificaciones_tutorial_footerFirmas.html.twig',  
                    array(
                        'materiaImpartida' => $materiaImpartida,
                        'estudiantes' => $arrayEstudiante,
                        'programaDocente' => $programaDocente,
                        'semestre' => $semestre,
                        'coordinador' => $coordinador,
                        'firmaCoordinador' => $pathFirmaCoordinador,
                        'profesor' => $profesor,
                        'firmaProfesor' => $pathFirmaProfesor,
                        'director' => $director,
                        'firmaDirector' => $pathFirmaDirector,
                        'secretaria' => $secretaria,
                        'firmaSecretaria' => $pathFirmaSecretaria,
                        'imprimirTitulo' => $imprimirTitulo,
                        'arrayIndex' => $arrayIndex
                    )
                );

                $pdf->AddPage($orientacion,'Letter');

                $fontname = 'helvetica'; //georgia
                $pdf->SetFont($fontname, '', 12);
                $pdf->writeHTMLCell($w = $width, $h = 0, $x = '', $y = 10, $html, $border = 0, $ln = 0, $fill = 0, $reseth = false, $align = '', $autopadding = true);
                $pdf->writeHTMLCell($w = $width, $h = 0, $x = '', $y = -35, $htmlFirmas, $border = 0, $ln = 0, $fill = 0, $reseth = false, $align = '', $autopadding = true);
                $pdf->SetFont($fontname, '', 8);
                $pdf->Text(15, -10, "NOTA: Las calificaciones se registran con base en la escala autorizada, de 0 a 100 y la calificación mínima aprobatoria es de 70.");
                $pdf->Text(15, -7, "Esta acta no es válida si presenta borraduras o enmendaduras.");
                $imprimirTitulo = false;
                $arrayIndex +=  $alumnosPorPagina;
            }

        }elseif($request->get('tutorialgeneral') == 'tutorialgeneral'){
            
            $htmlTwig = 'formatos/acta_calificaciones_tutorial_general.html.twig';
            $em = $this->getDoctrine()->getEntityManager();
            
            $em = $this->getDoctrine()->getEntityManager();

            $query = $em->createQuery("SELECT esmi
                            FROM AppBundle\Entity\EstudianteMateriaImpartida as esmi, 
                            AppBundle\Entity\Estudiantes as es,
                            AppBundle\Entity\DatosPersonales as dp,
                            AppBundle\Entity\MateriaImpartida as mi,
                            AppBundle\Entity\PeriodoEscolar as periodo,
                            AppBundle\Entity\PromocionPeriodoEscolar as promoperiodo
                            where esmi.idEstudiante = es.id and
                            es.idDatosPersonales = dp.id and
                            esmi.idMateriaImpartida = mi.id and
                            mi.idPeriodoEscolar = periodo.id and
                            promoperiodo.idPeriodoEscolar = periodo.id and
                            promoperiodo.idPromocion = es.idPromocion and
                            promoperiodo.numSemestre <= es.numPeriodoActual and
                            mi.id = ".$materiaImpartida->getId().
                            "order by dp.primerApellido asc, dp.segundoApellido asc, dp.nombre asc");


            $estudiantes['lista'] = $query->getResult();
            $listaEstudiante = array();
            foreach ($estudiantes['lista'] as $estudiante) {
                if ($estudiante->getIdEstudiante() && $estudiante->getIdEstudiante()->getIdDatosPersonales())
                    $listaEstudiante[$estudiante->getIdEstudiante()->getIdDatosPersonales()->getPrimerApellido().
                        ' '.$estudiante->getIdEstudiante()->getIdDatosPersonales()->getSegundoApellido().' '.
                        $estudiante->getIdEstudiante()->getIdDatosPersonales()->getNombre()] = $estudiante;
            }

            $orientacion = 'P';
            $width = 180;
            $imprimirTitulo = true;
            $alumnosPorPagina = 20;
            $listaEstudiante = array_chunk($listaEstudiante, $alumnosPorPagina , true);
            $arrayIndex = 1;
            
            foreach ($listaEstudiante as $arrayEstudiante) {
                $html = $this->renderView(
                $htmlTwig,  
                array(
                    'materiaImpartida' => $materiaImpartida,
                    'estudiantes' => $arrayEstudiante,
                    'programaDocente' => $programaDocente,
                    'semestre' => $semestre,
                    'coordinador' => $coordinador,
                    'firmaCoordinador' => $pathFirmaCoordinador,
                    'profesor' => $profesor,
                    'firmaProfesor' => $pathFirmaProfesor,
                    'director' => $director,
                    'firmaDirector' => $pathFirmaDirector,
                    'secretaria' => $secretaria,
                    'firmaSecretaria' => $pathFirmaSecretaria,
                    'imprimirTitulo' => $imprimirTitulo,
                    'arrayIndex' => $arrayIndex
                )
            );

                $htmlFirmas = $this->renderView(
                'formatos/acta_calificaciones_tutorial_general_footerFirmas.html.twig',  
                array(
                    'materiaImpartida' => $materiaImpartida,
                    'estudiantes' => $arrayEstudiante,
                    'programaDocente' => $programaDocente,
                    'semestre' => $semestre,
                    'coordinador' => $coordinador,
                    'firmaCoordinador' => $pathFirmaCoordinador,
                    'profesor' => $profesor,
                    'firmaProfesor' => $pathFirmaProfesor,
                    'director' => $director,
                    'firmaDirector' => $pathFirmaDirector,
                    'secretaria' => $secretaria,
                    'firmaSecretaria' => $pathFirmaSecretaria,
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
            $pdf->Text(15, 270, "NOTA: Las calificaciones se registran con base en la escala autorizada, de 0 a 100 y la calificación mínima aprobatoria es de 70.");
            $pdf->Text(15, 273, "Esta acta no es válida si presenta borraduras o enmendaduras.");
            $imprimirTitulo = false;
            $arrayIndex += $alumnosPorPagina ;

            }
             
        }elseif($request->get('movilidad') == 'movilidad'){
            
             $htmlTwig = 'formatos/acta_calificaciones_movilidad_externa.html.twig';

             $exportarArray = explode('api/v1', $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']);
            //EstudiantesMateria
            $urlBaseExport = $exportarArray[0] . 'api/v1/estudiantemateriaimpartida';
            $parametros='idMateriaImpartida.id~'.$materiaImpartida->getId().':IGUAL';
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

            $parametrosOrdenamiento = 'idEstudianteMovilidadExterna.idDatosPersonales.primerApellido:ASC,idEstudianteMovilidadExterna.idDatosPersonales.segundoApellido:ASC,idEstudianteMovilidadExterna.idDatosPersonales.nombre:ASC';
            $ordenamiento = null;
            if($parametrosOrdenamiento){
                foreach (explode(',', $parametrosOrdenamiento) as $parametro) {
                    $parametroArray = explode(':', $parametro);
                    $ordenamiento[$parametroArray[0]] = (count($parametroArray) > 1)? $parametroArray[1] : 'ASC';
                }
            }
            
            $estudiantes = $this->container->get('app.entity.handler')
                ->all(self::ENTIDAD_ESTUDIANTE_MATERIA,$urlBaseExport, 0, 0, $criterios, $ordenamiento, $request->getClientIp(), array(), $exportarPDFEntidad);




            $listaEstudiante = array();
            foreach ($estudiantes['lista'] as $estudiante) {
                if ($estudiante->getIdEstudianteMovilidadExterna() && $estudiante->getIdEstudianteMovilidadExterna()->getIdDatosPersonales()
                    && $estudiante->getIdEstudianteMovilidadExterna()->getIdEstatus() && 
                        $estudiante->getIdEstudianteMovilidadExterna()->getIdEstatus()->getId() == 1006)
                    $listaEstudiante[$estudiante->getIdEstudianteMovilidadExterna()->getIdDatosPersonales()->getPrimerApellido().
                        ' '.$estudiante->getIdEstudianteMovilidadExterna()->getIdDatosPersonales()->getSegundoApellido().' '.
                        $estudiante->getIdEstudianteMovilidadExterna()->getIdDatosPersonales()->getNombre()] = $estudiante;
            }
            //ksort($listaEstudiante);

            $orientacion = 'P';
            $width = 180;
            $imprimirTitulo = true;
            $alumnosPorPagina = 5;
            $listaEstudiante = array_chunk($listaEstudiante, $alumnosPorPagina, true);
            
            $arrayIndex = 1;

            foreach ($listaEstudiante as $arrayEstudiante) {
                $html = $this->renderView(
                $htmlTwig,  
                array(
                    'materiaImpartida' => $materiaImpartida,
                    'estudiantes' => $arrayEstudiante,
                    'programaDocente' => $programaDocente,
                    'semestre' => $semestre,
                    'coordinador' => $coordinador,
                    'firmaCoordinador' => $pathFirmaCoordinador,
                    'profesor' => $profesor,
                    'firmaProfesor' => $pathFirmaProfesor,
                    'director' => $director,
                    'firmaDirector' => $pathFirmaDirector,
                    'secretaria' => $secretaria,
                    'firmaSecretaria' => $pathFirmaSecretaria,
                    'imprimirTitulo' => $imprimirTitulo,
                    'arrayIndex' => $arrayIndex
                )
            );

            $htmlFirmas = $this->renderView(
                'formatos/acta_calificaciones_movilidad_externa_footerFirmas.html.twig',  
                array(
                    'materiaImpartida' => $materiaImpartida,
                    'estudiantes' => $arrayEstudiante,
                    'programaDocente' => $programaDocente,
                    'semestre' => $semestre,
                    'coordinador' => $coordinador,
                    'firmaCoordinador' => $pathFirmaCoordinador,
                    'profesor' => $profesor,
                    'firmaProfesor' => $pathFirmaProfesor,
                    'director' => $director,
                    'firmaDirector' => $pathFirmaDirector,
                    'secretaria' => $secretaria,
                    'firmaSecretaria' => $pathFirmaSecretaria,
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
            $pdf->Text(15, 270, "NOTA: Las calificaciones se registran con base en la escala autorizada, de 0 a 100 y la calificación mínima aprobatoria es de 70.");
            $pdf->Text(15, 273, "Esta acta no es válida si presenta borraduras o enmendaduras.");
            
            $imprimirTitulo = false;
            $arrayIndex += $alumnosPorPagina;
            }
            
        } elseif ($request->get('optativasRepetidas') == 'optativasRepetidas') {

            $htmlTwig = 'formatos/acta_calificaciones_optativas_repetidas.html.twig';
            $htmlBodyActaOptativas = 'formatos/acta_calificacion_optativas_body.html.twig';

            $arregloMateriasImpartidas = self::obtenerOptativasMultiples($materiaImpartida->getId());
            $arregloFinal = array();

            $em = $this->getDoctrine()->getEntityManager();

            $materiasImpartidasOptativas = '';
            $clavesMateriasImpartidasOptativas = '';
            $contadorArreglo = 1;
            $arregloMateriaOptativasDesripcion = array();
            $tamañoArregloListaEstudiantes = array();

            foreach ($arregloMateriasImpartidas as $materiaImpartida) {
                // echo $materiaImpartida->getId();

                $query = $em->createQuery("SELECT esmi
                            FROM AppBundle\Entity\EstudianteMateriaImpartida as esmi, 
                            AppBundle\Entity\Estudiantes as es,
                            AppBundle\Entity\DatosPersonales as dp,
                            AppBundle\Entity\MateriaImpartida as mi,
                            AppBundle\Entity\PeriodoEscolar as periodo,
                            AppBundle\Entity\PromocionPeriodoEscolar as promoperiodo
                            where esmi.idEstudiante = es.id and
                            es.idDatosPersonales = dp.id and
                            esmi.idMateriaImpartida = mi.id and
                            mi.idPeriodoEscolar = periodo.id and
                            promoperiodo.idPeriodoEscolar = periodo.id and
                            promoperiodo.idPromocion = es.idPromocion and
                            promoperiodo.numSemestre <= es.numPeriodoActual and
                            mi.id = ".$materiaImpartida->getId().
                            "order by TRIM(dp.primerApellido) asc, TRIM(dp.segundoApellido) asc, TRIM(dp.nombre) asc");


                $estudiantes['lista'] = $query->getResult();
                $listaEstudiante = array();

                foreach ($estudiantes['lista'] as $estudiante) {

                    if ($estudiante->getIdEstudianteMovilidadExterna() && $estudiante->getIdEstudianteMovilidadExterna()->getIdDatosPersonales()) {

                                if ($materiaImpartida->getIdMateria()->getIdTipo()->getId() != 3) {
                                    $nombreCompleto = $estudiante->getIdEstudianteMovilidadExterna()->getIdDatosPersonales()->getPrimerApellido().
                                    ' '.$estudiante->getIdEstudianteMovilidadExterna()->getIdDatosPersonales()->getSegundoApellido().' '.
                                    $estudiante->getIdEstudianteMovilidadExterna()->getIdDatosPersonales()->getNombre();

                                    $listaEstudiante[$nombreCompleto] = $estudiante;
                                } else {
                                    $listaEstudiante[$estudiante->getIdEstudianteMovilidadExterna()->getIdDatosPersonales()->getPrimerApellido().
                                    ' '.$estudiante->getIdEstudianteMovilidadExterna()->getIdDatosPersonales()->getSegundoApellido().' '.
                                    $estudiante->getIdEstudianteMovilidadExterna()->getIdDatosPersonales()->getNombre()] = $estudiante;
                                }

                            
                    }
                    
                    if ($estudiante->getIdEstudiante() && $estudiante->getIdEstudiante()->getIdDatosPersonales()) {

                                if ($materiaImpartida->getIdMateria()->getIdTipo()->getId() != 3) {

                                    $nombreCompleto = $estudiante->getIdEstudiante()->getIdDatosPersonales()->getPrimerApellido().
                                    ' '.$estudiante->getIdEstudiante()->getIdDatosPersonales()->getSegundoApellido().' '.
                                    $estudiante->getIdEstudiante()->getIdDatosPersonales()->getNombre();

                                    $listaEstudiante[$nombreCompleto] = $estudiante;
                                } else {
                                    $listaEstudiante[$estudiante->getIdEstudiante()->getIdDatosPersonales()->getPrimerApellido().
                                    ' '.$estudiante->getIdEstudiante()->getIdDatosPersonales()->getSegundoApellido().' '.
                                    $estudiante->getIdEstudiante()->getIdDatosPersonales()->getNombre()] = $estudiante;
                                }
                    }
                }

                $alumnosPorPagina = 20;

                $listaEstudiante = array_chunk($listaEstudiante, $alumnosPorPagina, true);
                $arregloFinal[$materiaImpartida->getId()] = $listaEstudiante;
                $tamañoArregloListaEstudiantes[$materiaImpartida->getId()] = count($listaEstudiante);

                if ($contadorArreglo != count($arregloMateriasImpartidas)) {
                    $clavesMateriasImpartidasOptativas = $clavesMateriasImpartidasOptativas.$materiaImpartida->getIdCursoOptativo()->getClave()." / ";
                    $materiasImpartidasOptativas = $materiasImpartidasOptativas.$materiaImpartida->getIdMateria()->getDescripcion().", ";
                } else {
                     $clavesMateriasImpartidasOptativas = $clavesMateriasImpartidasOptativas.$materiaImpartida->getIdCursoOptativo()->getClave();
                     $materiasImpartidasOptativas = $materiasImpartidasOptativas.$materiaImpartida->getIdMateria()->getDescripcion();
                }

                $arregloMateriaOptativasDesripcion[$materiaImpartida->getId()] = $materiaImpartida->getIdMateria()->getDescripcion();

                $contadorArreglo++;
            }
            

            $orientacion = 'P';
            $width = 180;
            $imprimirTitulo = true;
            $arrayIndex = 1;
            $gradoAcademicoProfesor = $profesor->getIdGradoAcademico();
            $gradoAcademicoProfesor = empty($gradoAcademicoProfesor) ? null : $gradoAcademicoProfesor->getId();

            $nombramientoProfesor = null;

            if($gradoAcademicoProfesor){


                switch($gradoAcademicoProfesor){
                    case 1: //Doctorado
                    $nombramientoProfesor = $profesor->getIdSexo()->getId()  ==  1 ? 'Dr.' :  'Dra.';
                    break;
                    case 2: //Maestria
                    $nombramientoProfesor = $profesor->getIdSexo()->getId()  ==  1 ? 'Mtro.' :  'Mtra.';
                    break;
                    default:
                    break;
                }

            }

            $htmlEncabezado = $this->renderView(
                            $htmlTwig,  
                            array(
                                'materiaImpartida' => $materiaImpartida,
                                // 'estudiantes' => $arrayEstudiante,
                                'programaDocente' => $programaDocente,
                                'semestre' => $semestre,
                                'clavesMaterias' => $clavesMateriasImpartidasOptativas,
                                'materiasOptativas' => $materiasImpartidasOptativas
                                // 'coordinador' => $coordinador,
                                // 'firmaCoordinador' => $pathFirmaCoordinador,
                                // 'profesor' => $profesor,
                                // 'firmaProfesor' => $pathFirmaProfesor,
                                // 'director' => $director,
                                // 'firmaDirector' => $pathFirmaDirector,
                                // 'secretaria' => $secretaria,
                                // 'firmaSecretaria' => $pathFirmaSecretaria,
                                // 'imprimirTitulo' => $imprimirTitulo,
                                // 'arrayIndex' => $arrayIndex

                            )
            );

            $pdf->AddPage($orientacion,'Letter');
            $fontname = 'helvetica'; //georgia
            $pdf->SetFont($fontname, '', 12);

            $iteracion = 70;

            foreach($arregloFinal as $index => $arreglosEstudiante) {

                foreach($arreglosEstudiante as $arregloEstudiante ) {
                    $arrayIndex = 1;
                    $html = $this->renderView(
                            $htmlBodyActaOptativas,  
                            array(
                                'materiaImpartida' => $materiaImpartida,
                                'estudiantes' => $arregloEstudiante,
                                'programaDocente' => $programaDocente,
                                'semestre' => $semestre,
                                'coordinador' => $coordinador,
                                'firmaCoordinador' => $pathFirmaCoordinador,
                                'profesor' => $profesor,
                                'firmaProfesor' => $pathFirmaProfesor,
                                'director' => $director,
                                'firmaDirector' => $pathFirmaDirector,
                                'secretaria' => $secretaria,
                                'firmaSecretaria' => $pathFirmaSecretaria,
                                'imprimirTitulo' => $imprimirTitulo,
                                'arrayIndex' => $arrayIndex,
                                'materiaOptativaTabla' => $arregloMateriaOptativasDesripcion[$index],

                            )
                        );

                    if ($tamañoArregloListaEstudiantes[$index] > 1) {
                        echo"estes pedo si es bidimensional";

                        foreach ($arregloEstudiante as $arrayEstudiante) {
                            $html = $this->renderView(
                                $htmlBodyActaOptativas,  
                                array(
                                    'materiaImpartida' => $materiaImpartida,
                                    'estudiantes' => $arrayEstudiante,
                                    'programaDocente' => $programaDocente,
                                    'semestre' => $semestre,
                                    'coordinador' => $coordinador,
                                    'firmaCoordinador' => $pathFirmaCoordinador,
                                    'profesor' => $profesor,
                                    'firmaProfesor' => $pathFirmaProfesor,
                                    'director' => $director,
                                    'firmaDirector' => $pathFirmaDirector,
                                    'secretaria' => $secretaria,
                                    'firmaSecretaria' => $pathFirmaSecretaria,
                                    'imprimirTitulo' => $imprimirTitulo,
                                    'arrayIndex' => $arrayIndex,
                                    'materiaOptativaTabla' => $arregloMateriaOptativasDesripcion[$index],

                                )
                            );

                            $pdf->writeHTMLCell($w = $width, $h = 0, $x = '', $y =  $iteracion, $html, $border = 0, $ln = 0, $fill = 0, $reseth = false, $align = '', $autopadding = true);
                            $iteracion = $iteracion + 50; 
                        }

                    } else {
                        $pdf->writeHTMLCell($w = $width, $h = 0, $x = '', $y =  $iteracion, $html, $border = 0, $ln = 0, $fill = 0, $reseth = false, $align = '', $autopadding = true);
                        $iteracion = $iteracion + 50; 
                    }

                    $docFirmasSimplesActas = $em->getRepository('AppBundle:DocumentoFirmaSimpleActaCalificacion')->findBy(
                            array('idActaCalificacion' => $materiaImpartida->getIdActaCalificacion()->getId())
                    );

                    $htmlFirmas = $this->renderView(
                            'formatos/acta_calificaciones_footerFirmas.html.twig',  
                            array(
                                'materiaImpartida' => $materiaImpartida,
                                'estudiantes' => $arregloEstudiante,
                                'programaDocente' => $programaDocente,
                                'semestre' => $semestre,
                                'coordinador' => $coordinador,
                                // 'firmaCoordinador' => $pathFirmaCoordinador,
                                'profesor' => $profesor,
                                // 'firmaProfesor' => $pathFirmaProfesor,
                                'director' => $director,
                                // 'firmaDirector' => $pathFirmaDirector,
                                'secretaria' => $secretaria,
                                /// 'firmaSecretaria' => $pathFirmaSecretaria,
                                'imprimirTitulo' => $imprimirTitulo,
                                'arrayIndex' => $arrayIndex,
                                'nombramientoProfesor' => $nombramientoProfesor
                            )
                        );

                        

                    $imprimirTitulo = false;
                        
                    $arrayIndex += $alumnosPorPagina;

                }
            }

            $pdf->writeHTMLCell($w = $width, $h = 0, $x = '', $y = 10, $htmlEncabezado, $border = 0, $ln = 0, $fill = 0, $reseth = false, $align = '', $autopadding = true);
            $pdf->writeHTMLCell($w = $width, $h = 0, $x = '', $y = -120, $htmlFirmas, $border = 0, $ln = 0, $fill = 0, $reseth = false, $align = '', $autopadding = true);
            $pdf->SetFont($fontname, '', 8);
            $pdf->Text(15, 270, "NOTA: Las calificaciones se registran con base en la escala autorizada, de 0 a 100 y la calificación mínima aprobatoria es de 70.");
            $pdf->Text(15, 273, "Esta acta no es válida si presenta borraduras o enmendaduras.");
            
               
        } else{
            $htmlTwig = 'formatos/acta_calificaciones.html.twig';
            // if($materiaImpartida->getIdCursoOptativo()){
            //     $htmlTwig = 'formatos/acta_calificaciones_optativas_lgac.html.twig';
            // }
            $em = $this->getDoctrine()->getEntityManager();
            
            $em = $this->getDoctrine()->getEntityManager();

            $query = $em->createQuery("SELECT esmi
                        FROM AppBundle\Entity\EstudianteMateriaImpartida as esmi, 
                        AppBundle\Entity\Estudiantes as es,
                        AppBundle\Entity\DatosPersonales as dp,
                        AppBundle\Entity\MateriaImpartida as mi,
                        AppBundle\Entity\PeriodoEscolar as periodo,
                        AppBundle\Entity\PromocionPeriodoEscolar as promoperiodo
                        where esmi.idEstudiante = es.id and
                        es.idDatosPersonales = dp.id and
                        es.idEstatus != 1105 and
                        esmi.idMateriaImpartida = mi.id and
                        mi.idPeriodoEscolar = periodo.id and
                        promoperiodo.idPeriodoEscolar = periodo.id and
                        promoperiodo.idPromocion = es.idPromocion and
                        promoperiodo.numSemestre <= es.numPeriodoActual and
                        mi.id = ".$materiaImpartida->getId().
                        "order by TRIM(dp.primerApellido) asc, TRIM(dp.segundoApellido) asc, TRIM(dp.nombre) asc");


            $estudiantes['lista'] = $query->getResult();
            $listaEstudiante = array();

            foreach ($estudiantes['lista'] as $estudiante) {

                if ($estudiante->getIdEstudianteMovilidadExterna() && $estudiante->getIdEstudianteMovilidadExterna()->getIdDatosPersonales()) {

                            if ($materiaImpartida->getIdMateria()->getIdTipo()->getId() != 3) {
                                $nombreCompleto = $estudiante->getIdEstudianteMovilidadExterna()->getIdDatosPersonales()->getPrimerApellido().
                                ' '.$estudiante->getIdEstudianteMovilidadExterna()->getIdDatosPersonales()->getSegundoApellido().' '.
                                $estudiante->getIdEstudianteMovilidadExterna()->getIdDatosPersonales()->getNombre();

                                $listaEstudiante[$nombreCompleto] = $estudiante;
                            } else {
                                $listaEstudiante[$estudiante->getIdEstudianteMovilidadExterna()->getIdDatosPersonales()->getPrimerApellido().
                                ' '.$estudiante->getIdEstudianteMovilidadExterna()->getIdDatosPersonales()->getSegundoApellido().' '.
                                $estudiante->getIdEstudianteMovilidadExterna()->getIdDatosPersonales()->getNombre()] = $estudiante;
                            }

                        
                }
                
                if ($estudiante->getIdEstudiante() && $estudiante->getIdEstudiante()->getIdDatosPersonales()) {

                            if ($materiaImpartida->getIdMateria()->getIdTipo()->getId() != 3) {

                                $nombreCompleto = $estudiante->getIdEstudiante()->getIdDatosPersonales()->getPrimerApellido().
                                ' '.$estudiante->getIdEstudiante()->getIdDatosPersonales()->getSegundoApellido().' '.
                                $estudiante->getIdEstudiante()->getIdDatosPersonales()->getNombre();

                                $listaEstudiante[$nombreCompleto] = $estudiante;
                            } else {
                                $listaEstudiante[$estudiante->getIdEstudiante()->getIdDatosPersonales()->getPrimerApellido().
                                ' '.$estudiante->getIdEstudiante()->getIdDatosPersonales()->getSegundoApellido().' '.
                                $estudiante->getIdEstudiante()->getIdDatosPersonales()->getNombre()] = $estudiante;
                            }
                }
            }

            $orientacion = 'P';
            $width = 180;
            $imprimirTitulo = true;
            $alumnosPorPagina = 20;
            $listaEstudiante = array_chunk($listaEstudiante, $alumnosPorPagina, true);
            
            $arrayIndex = 1;
            $gradoAcademicoProfesor = $profesor->getIdGradoAcademico();
            $gradoAcademicoProfesor = empty($gradoAcademicoProfesor) ? null : $gradoAcademicoProfesor->getId();

            $nombramientoProfesor = null;
            if($gradoAcademicoProfesor){


                switch($gradoAcademicoProfesor){
                    case 1: //Doctorado
                    $nombramientoProfesor = $profesor->getIdSexo()->getId()  ==  1 ? 'Dr.' :  'Dra.';
                    break;
                    case 2: //Maestria
                    $nombramientoProfesor = $profesor->getIdSexo()->getId()  ==  1 ? 'Mtro.' :  'Mtra.';
                    break;
                    default:
                    break;
                }

            }

            foreach ($listaEstudiante as $arrayEstudiante) {
                $html = $this->renderView(
                $htmlTwig,  
                array(
                    'materiaImpartida' => $materiaImpartida,
                    'estudiantes' => $arrayEstudiante,
                    'programaDocente' => $programaDocente,
                    'semestre' => $semestre,
                    'coordinador' => $coordinador,
                    'firmaCoordinador' => $pathFirmaCoordinador,
                    'profesor' => $profesor,
                    'firmaProfesor' => $pathFirmaProfesor,
                    'director' => $director,
                    'firmaDirector' => $pathFirmaDirector,
                    'secretaria' => $secretaria,
                    'firmaSecretaria' => $pathFirmaSecretaria,
                    'imprimirTitulo' => $imprimirTitulo,
                    'arrayIndex' => $arrayIndex

                )
            );

            $docFirmasSimplesActas = $em->getRepository('AppBundle:DocumentoFirmaSimpleActaCalificacion')->findBy(
                array('idActaCalificacion' => $materiaImpartida->getIdActaCalificacion()->getId())
            );

            foreach($docFirmasSimplesActas as $docFirmaSimpleActa)
            {
                switch($docFirmaSimpleActa->getIdRol()->getId())
                {
                    case 1://docencia
                        $pathFirmaDirector = $docFirmaSimpleActa->getIdDocumentoFirmaSimple();
                    break;
                    case 2://coordinador
                        $pathFirmaCoordinador = $docFirmaSimpleActa->getIdDocumentoFirmaSimple();
                    break;
                    case 3://profesor
                        $pathFirmaProfesor = $docFirmaSimpleActa->getIdDocumentoFirmaSimple();
                    break;
                    case 16://secretaria academica
                        $pathFirmaSecretaria = $docFirmaSimpleActa->getIdDocumentoFirmaSimple();
                    break;
                }
            }

            $htmlFirmas = $this->renderView(
                'formatos/acta_calificaciones_footerFirmas.html.twig',  
                array(
                    'materiaImpartida' => $materiaImpartida,
                    'estudiantes' => $arrayEstudiante,
                    'programaDocente' => $programaDocente,
                    'semestre' => $semestre,
                    'coordinador' => $coordinador,
                    'firmaCoordinador' => $pathFirmaCoordinador,
                    'profesor' => $profesor,
                    'firmaProfesor' => $pathFirmaProfesor,
                    'director' => $director,
                    'firmaDirector' => $pathFirmaDirector,
                    'secretaria' => $secretaria,
                    'firmaSecretaria' => $pathFirmaSecretaria,
                    'imprimirTitulo' => $imprimirTitulo,
                    'arrayIndex' => $arrayIndex,
                    'nombramientoProfesor' => $nombramientoProfesor
                )
            );

            $pdf->AddPage($orientacion,'Letter');
            $fontname = 'helvetica'; //georgia
            $pdf->SetFont($fontname, '', 12);
            $pdf->writeHTMLCell($w = $width, $h = 0, $x = '', $y = 10, $html, $border = 0, $ln = 0, $fill = 0, $reseth = false, $align = '', $autopadding = true);
            $pdf->writeHTMLCell($w = $width, $h = 0, $x = '', $y = -120, $htmlFirmas, $border = 0, $ln = 0, $fill = 0, $reseth = false, $align = '', $autopadding = true);
            $pdf->SetFont($fontname, '', 8);
            $pdf->Text(15, 270, "NOTA: Las calificaciones se registran con base en la escala autorizada, de 0 a 100 y la calificación mínima aprobatoria es de 70.");
            $pdf->Text(15, 273, "Esta acta no es válida si presenta borraduras o enmendaduras.");
            $imprimirTitulo = false;
            $arrayIndex += $alumnosPorPagina ;

            }   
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

    public function exportEntityEXCEL($materiaImpartida, $phpExcel, $request){
        $exportarPDFEntidad = 'Excel';
        $exportarArray = explode('api/v1', $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']);
        //EstudiantesMateria
        $urlBaseExport = $exportarArray[0] . 'api/v1/estudiantemateriaimpartida';
        $parametros='idMateriaImpartida.id~'.$materiaImpartida->getId().':IGUAL';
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
            ->all(self::ENTIDAD_ESTUDIANTE_MATERIA,$urlBaseExport, 0, 0, $criterios, 0, $request->getClientIp() , array(), $exportarPDFEntidad);
        
        $phpExcelObject = $phpExcel->createPHPExcelObject();

        if($request->get('listaasistencia') == 'listaasistencia'){
            $idProfesor = $request->get('idProfesor');
                
            $em = $this->getDoctrine()->getEntityManager();

            if ($materiaImpartida->getIdMateria()->getIdTipo()->getId() == 3) {
                $query = $em->createQuery("SELECT emi
                        FROM AppBundle\Entity\EstudianteMateriaImpartida emi
                        INNER JOIN AppBundle\Entity\MateriaImpartida mi WITH mi.id = emi.idMateriaImpartida
                        INNER JOIN AppBundle\Entity\Estudiantes e WITH e.id = emi.idEstudiante
                        INNER JOIN AppBundle\Entity\Tutores t WITH t.id = e.idTutor
                        INNER JOIN AppBundle\Entity\Profesores p WITH p.id = t.idProfesor
                        WHERE e.idEstatus=1006 AND mi.id=".$materiaImpartida->getId()." AND p.id=".$idProfesor);
            } else {
                $query = $em->createQuery("SELECT emi
                        FROM AppBundle\Entity\EstudianteMateriaImpartida emi
                        INNER JOIN AppBundle\Entity\MateriaImpartida mi WITH mi.id = emi.idMateriaImpartida
                        INNER JOIN AppBundle\Entity\ProfesorMateria pm WITH pm.idMateriaImpartida = mi.id
                        INNER JOIN AppBundle\Entity\Profesores p WITH p.id = pm.idProfesor
                        WHERE mi.id=".$materiaImpartida->getId()." AND p.id=".$idProfesor);
            }

            $estudiantes['lista'] = $query->getResult();
            //$estudiantes['lista'] = $query->getResult();
            $listaEstudiante = array();
            foreach ($estudiantes['lista'] as $estudiante) {
                    if ($estudiante->getIdEstudianteMovilidadExterna() && $estudiante->getIdEstudianteMovilidadExterna()->getIdDatosPersonales())
                        $listaEstudiante[$estudiante->getIdEstudianteMovilidadExterna()->getIdDatosPersonales()->getPrimerApellido().
                        ' '.$estudiante->getIdEstudianteMovilidadExterna()->getIdDatosPersonales()->getSegundoApellido().' '.
                        $estudiante->getIdEstudianteMovilidadExterna()->getIdDatosPersonales()->getNombre()] = $estudiante;
                
                if ($estudiante->getIdEstudiante() && $estudiante->getIdEstudiante()->getIdDatosPersonales())
                        $listaEstudiante[$estudiante->getIdEstudiante()->getIdDatosPersonales()->getPrimerApellido().
                        ' '.$estudiante->getIdEstudiante()->getIdDatosPersonales()->getSegundoApellido().' '.
                        $estudiante->getIdEstudiante()->getIdDatosPersonales()->getNombre()] = $estudiante;
                }
            setlocale(LC_ALL, "es_MX");
            ksort($listaEstudiante, 3);
            $activeSheet = $phpExcelObject->setActiveSheetIndex(0);
            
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
            
            $textoProgramaDocente = mb_strtoupper($materiaImpartida->getIdPromocion()->getIdProgramaDocente()->getDescripcion());
            $textoPromocion = $materiaImpartida->getIdPromocion()->getConsecutivo()."a. Promocion (".$materiaImpartida->getIdPromocion()->getIdPeriodoEscolarInicio()->getAnio()." - ".$materiaImpartida->getIdPromocion()->getIdPeriodoEscolarFin()->getAnio().")";
            $textoMateria = mb_strtoupper($materiaImpartida->getIdMateria()->getDescripcion());
            $textoCurso = "";
            if($materiaImpartida->getIdCursoOptativo() != null) {
                $textoCurso = "(".mb_strtoupper($materiaImpartida->getIdCursoOptativo()->getDescripcion()).")";
            }
            
            for($col = 'A'; $col !== 'D'; $col++) {
                $activeSheet->getColumnDimension($col)->setAutoSize(true);
            }
            
            $activeSheet->getRowDimension('1')->setRowHeight(80);
            $activeSheet->getStyle('C1')->applyFromArray($styleEncabezado);
            $activeSheet->getStyle('B2')->applyFromArray($styleEncabezado);
            $activeSheet->getStyle('B3')->applyFromArray($styleEncabezado);
            $activeSheet->getStyle('B4')->applyFromArray($styleEncabezado);
            $activeSheet->getStyle('B5')->applyFromArray($styleEncabezado);
            
            $drawingobject = $phpExcel->createPHPExcelWorksheetDrawing();
            $drawingobject->setPath('./img/formatos/logo.png');
            $drawingobject->setCoordinates('B1');
            $drawingobject->setWorksheet($activeSheet);

            $activeSheet->setCellValue('C1', 'LISTA DE ASISTENCIA');            
            $activeSheet->setCellValue('B2', $textoProgramaDocente);
            $activeSheet->setCellValue('B3', $textoPromocion);
            $activeSheet->setCellValue('B4', $textoMateria);
            $activeSheet->setCellValue('B5', $textoCurso);
            
            $i = 7;
            $activeSheet->getStyle('A'.$i.':C'.$i)->applyFromArray($styleHead);
            $activeSheet->setCellValue('A'.$i, 'No.');
            $activeSheet->setCellValue('B'.$i, 'Matricula');
            $activeSheet->setCellValue('C'.$i, 'Nombre del Alumno');

            $i++;
            $index = 1;

            foreach ($listaEstudiante as $elemento) {

                if ($elemento->getIdEstudiante() && 
                        $elemento->getIdEstudiante()->getIdEstatus()->getId() == 1006){

                    $activeSheet->setCellValue('A'.$i, $index);
                    $activeSheet->setCellValue('B'.$i, ($elemento->getIdEstudiante()->getIdMatricula() ?
                        $elemento->getIdEstudiante()->getIdMatricula()->getMatriculaCompleta(): ''));
                    $activeSheet->setCellValue('C'.$i, $elemento->getIdEstudiante() ?
                        ($elemento->getIdEstudiante()->getIdDatosPersonales() ? 
                        $elemento->getIdEstudiante()->getIdDatosPersonales()->getPrimerApellido().' '.
                        $elemento->getIdEstudiante()->getIdDatosPersonales()->getSegundoApellido().' '.
                        $elemento->getIdEstudiante()->getIdDatosPersonales()->getNombre(9): ' ') : '');
                    $i++;
                    $index++;

                } else if ($elemento->getIdEstudianteMovilidadExterna() && 
                        $elemento->getIdEstudianteMovilidadExterna()->getIdEstatus()->getId() == 1006) {

                    $activeSheet->setCellValue('A'.$i, $index);
                    $activeSheet->setCellValue('B'.$i, ($elemento->getIdEstudianteMovilidadExterna()->getIdMatricula() ?
                        $elemento->getIdEstudianteMovilidadExterna()->getIdMatricula()->getMatriculaCompleta(): ''));
                    $activeSheet->setCellValue('C'.$i, $elemento->getIdEstudianteMovilidadExterna() ?
                        ($elemento->getIdEstudianteMovilidadExterna()->getIdDatosPersonales() ? 
                        $elemento->getIdEstudianteMovilidadExterna()->getIdDatosPersonales()->getPrimerApellido().' '.
                        $elemento->getIdEstudianteMovilidadExterna()->getIdDatosPersonales()->getSegundoApellido().' '.
                        $elemento->getIdEstudianteMovilidadExterna()->getIdDatosPersonales()->getNombre(): ' ') : '');
                    $i++;
                    $index++;
                }
                
            }
        }else{
            $activeSheet = $phpExcelObject->setActiveSheetIndex(0);
            $activeSheet->setCellValue('A1', 'No.');
            $activeSheet->setCellValue('B1', 'Nombre del Alumno');

            $i = 2;
            $index = 1;
            foreach ($estudiantes['lista'] as $elemento) {
                $activeSheet->setCellValue('A'.$i, $index);
                $activeSheet->setCellValue('B'.$i, $elemento->getIdEstudiante() ?
                    $elemento->getIdEstudiante()->getIdDatosPersonales()->getNombreCompleto() : '');
                $i++;
                $index++;
            }
        }
        
        $phpExcelObject->getActiveSheet()->setTitle(self::NOMBRE_ENTIDAD);
        $phpExcelObject->setActiveSheetIndex(0);


        $writer = $phpExcel->createWriter($phpExcelObject, 'Excel2007');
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

    public static function eliminarAcentos($cadena) {
        $cadenaUTF = utf8_decode($cadena);

        $no_permitidas= array ("á","é","í","ó","ú","Á","É","Í","Ó","Ú","ñ","À","Ã","Ì","Ò","Ù","Ã™","Ã ","Ã¨",
            "Ã¬","Ã²","Ã¹","ç","Ç","Ã¢","ê","Ã®","Ã´","Ã»","Ã‚",
            "ÃŠ","ÃŽ","Ã","Ã›","ü","Ã¶","Ã–","Ã¯","Ã¤","«","Ò","Ã",
            "Ã„","Ã‹","Ñ","à","è","ì","ò","ù");
        
        $permitidas= array ("a","e","i","o","u","A","E","I","O","U",
            "n","N","A","E","I","O","U","a","e","i","o","u","c","C","a",
            "e","i","o","u","A","E","I","O","U","u","o","O","i","a","e",
            "U","I","A","E","N","a","e","i","o","u");


        $cadenaLimpia = str_replace($no_permitidas, $permitidas ,$cadena);

        return $cadenaLimpia;

    }

    public static function es_bidimensional($arreglo) {
        /// var_dump($arreglo);
        if (!is_array($arreglo)) {
            return false; 
        }  
        foreach ($arreglo as $elemento) {
            if (!is_array($elemento)) {
                // echo "no es arreglo";
                return false;
            }   
            foreach ($elemento as $elem) {
                if (is_array($elem)) return false; 
            } 
        } 
        
        return true; 
    }


    public function obtenerOptativasMultiples($idMateriaImpartida) {
        $em = $this->getDoctrine()->getEntityManager();
        $tipoMateria = 0;

        $query = $em->createQuery("SELECT mi from
                        AppBundle\Entity\MateriaImpartida as mi
                        where  mi.id = ".$idMateriaImpartida);
        $materiaImpartida = $query->getResult();

        // var_dump($materiaImpartida[0]->getIdMateria()->getIdTipo()->getId());
        $tipoMateria = $materiaImpartida[0]->getIdMateria()->getIdTipo()->getId();
        
        if ($tipoMateria == 1 || $tipoMateria == 2) {
            return self::buscarCursosOptativos($materiaImpartida);
        } else {
            return array();
        }
    }

    public function buscarCursosOptativos($materiaImpartida) {
        $em = $this->getDoctrine()->getEntityManager();
        $materiasCursosRepetidos = array();
        $tipoMateria = 0;
        $idMateriaImpartida = $materiaImpartida[0]->getId();
        $nombreDelCurso = $materiaImpartida[0]->getIdCursoOptativo()->getDescripcion();
        $idPromocion = $materiaImpartida[0]->getIdPromocion()->getId();
        $idPeriodoEscolar = $materiaImpartida[0]->getIdPeriodoEscolar()->getId();
        $idProfesor = 0;
        $query = $em->createQuery("SELECT (pm.idProfesor) idProfesor 
                        from
                        AppBundle\Entity\ProfesorMateria as pm
                        where  pm.idMateriaImpartida = ".$idMateriaImpartida.
                        " and pm.titular = true");
        $idProfesorTitular = $query->getResult();
        $idProfesor = $idProfesorTitular[0]['idProfesor'];

        // echo self::eliminarAcentos($nombreDelCurso);


        $query = $em->createQuery("SELECT mi 
                        from
                        AppBundle\Entity\MateriaImpartida as mi,
                        AppBundle\Entity\Materias as mat,
                        AppBundle\Entity\ProfesorMateria as prm 
                        where 
                        mi.idCursoOptativo = mat.id and
                        prm.idMateriaImpartida = mi.id and
                        mi.idPromocion = ".$idPromocion.
                        " and mi.idPeriodoEscolar = ".$idPeriodoEscolar.
                        " and mat.descripcion like '%$nombreDelCurso%'".
                        " and prm.idProfesor = ".$idProfesor.
                        " and prm.titular = true");

        $cursosOptativosRepetidos = $query->getResult();
        $numeroDeRegistros = 0;

        $numeroDeRegistros = count($cursosOptativosRepetidos);

        return $cursosOptativosRepetidos;
    }

}

