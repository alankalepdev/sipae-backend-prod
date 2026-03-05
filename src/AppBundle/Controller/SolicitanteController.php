<?php

namespace AppBundle\Controller;

use AppBundle\Entity\DatosPersonales;
use AppBundle\Entity\Estudiantes;
use AppBundle\Entity\Usuarios;
use AppBundle\Entity\UsuariosRoles;
use AppBundle\Entity\ViewModel\Estudiante\EstudianteView;
use AppBundle\Entity\ViewModel\Solicitante\SolicitudView;
use AppBundle\Exception\SwiftMailerException;
use AppBundle\Util\DateTimeNormalizer;
use DateTime;
use FOS\RestBundle\Controller\Annotations\Get;
use FOS\RestBundle\Controller\Annotations\Post;
use FOS\RestBundle\Controller\FOSRestController;
use FOS\RestBundle\Util\Codes;
use Symfony\Component\Config\Definition\Exception\Exception;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\BadRequestHttpException;
use Symfony\Component\Serializer\Encoder\JsonEncoder;
use Symfony\Component\Serializer\Encoder\XmlEncoder;
use Symfony\Component\Serializer\Normalizer\ObjectNormalizer;
use Symfony\Component\Serializer\Serializer;

class SolicitanteController extends FOSRestController
{
    /**
     * @Post("/solicitante/crear")
     * @param Request $request
     * @return Response
     * @throws Exception
     */
    public function solicitanteCrearAction(Request $request)
    {
        $parametros = $request->request->all();
        $resultado = array();
        $resultado = array_merge($resultado, array('parametros' => $parametros));
        $encoders = array(new XmlEncoder(), new JsonEncoder());
        $normalizers = array(new ObjectNormalizer());
        $em = $this->getDoctrine()->getEntityManager();
        $em->getConnection()->beginTransaction();
        try {
            //Verificar si el usuario existe
            $usuario = $em->getRepository('AppBundle:Usuarios')->findOneBy(
                array('email'=>$parametros['email'])
            );
            if(!is_null($usuario)){
                throw new BadRequestHttpException(sprintf('Ya existe un usuario con el correo electrónico \'%s\'', $parametros['email']));
            }

            //Verificar si la convocatoria aun no a cerrado
            $convocatoria = $em->getRepository('AppBundle:Convocatoria')->getActiva($parametros['idConvocatoria']);
            if(is_null($convocatoria)){
                throw new BadRequestHttpException(sprintf('La Convocatoria \'%s\'ya se ha cerrado', $parametros['idConvocatoria']));
            }

            //Verificar si el pais existe en BD
            $pais = $em->getRepository('AppBundle:CatPaises')->findOneBy(array('id' => $parametros['idPais']));
            if(is_null($pais)){
                throw new BadRequestHttpException(sprintf('El Pais \'%s\' no existe', $parametros['idPais']));
            }
            //Se genera el Usuario
            $usuario = new Usuarios();
            $usuario->setIdProgramaDocente($convocatoria->getIdProgramaDocente());
            $usuario->setNombre($parametros['nombre']);
            $usuario->setPrimerApellido($parametros['primerApellido']);
            $usuario->setSegundoApellido($parametros['segundoApellido']);
            $usuario->setUsername($parametros['email']);
            $encoder = $this->container->get('security.password_encoder');
            $encoded = $encoder->encodePassword($usuario, $parametros['password']);
            $usuario->setPassword($encoded);
            $usuario->setEmail($parametros['email']);
            $usuario->setIdPais($pais);
            $usuario->setRoles(array('solicitante'));
            $usuario->setEnabled(true);
            $em->persist($usuario);

            $resultado = array_merge($resultado, array('usuario' => $usuario));

            //Se genera registro de datosPersonales
            $datoPersonal = new DatosPersonales();
            $datoPersonal->setEmail($parametros['email']);
            $datoPersonal->setNombre($parametros['nombre']);
            $datoPersonal->setPrimerApellido($parametros['primerApellido']);
            $datoPersonal->setSegundoApellido($parametros['segundoApellido']);
            $datoPersonal->setIdPaisOrigen($pais);
            $datoPersonal->setFechaNacimiento(new DateTime());
            $em->persist($datoPersonal);

            $resultado = array_merge($resultado, array('datosPersonales' => $datoPersonal));

            //Se genera registro de Estudiante

            $estudiante = new Estudiantes();
            $estudiante->setIdUsuario($usuario);
            $estudiante->setIdDatosPersonales($datoPersonal);
            $estudiante->setUltimaActualizacion(new DateTime());
            $estudiante->setValido(true);
            $estudiante->setIdPromocion($convocatoria->getIdPromocion());
            $estudiante->setIdConvocatoria($convocatoria);
            $estudiante->setIdEstatus($em->getRepository('AppBundle:CatEstatusCatalogos')->findOneBy(array('id' => 1004)));
            $estudiante->setIdPeriodoActual($convocatoria->getIdPromocion()->getIdPeriodoEscolarInicio());
            $estudiante->setNumPeriodoActual(1);
            $em->persist($estudiante);

            $resultado = array_merge($resultado, array('estudiante' => $estudiante));

            $rolUsuario = new UsuariosRoles();
            $rolUsuario->setIdUsuario($usuario);
            $rolUsuario->setIdRol($em->getRepository('AppBundle:Roles')->findOneBy(array('id' => 13)));
            $em->persist($rolUsuario);

            $resultado = array_merge($resultado, array('rolUsuario' => $rolUsuario));

            $em->getConnection()->commit();
            $em->flush();

            //Se envia correo al finalizar Operacion
            try{
                $correoHandler = $this->get('app.correo.handler');
                $correo = $correoHandler->getCorreo(3);
                $correo->setDestinatario($parametros['email']);
                $correo->setRemitente('isc.antonio.ruiz@gmail.com');
                $correo->setAsunto('Registro completado');
                $estudiante = $em->getRepository('AppBundle:Estudiantes')->findOneBy(array('id' => $estudiante->getId()));
                $arrayPlatilla['estudiantes'] = $estudiante;
                $correo->setCuerpo($correoHandler->renderPlantilla($arrayPlatilla, $correo->getCuerpo()));

                $correoResultado = $correoHandler->post($correo, null, null);
                $resultado = array_merge($resultado, array('correoResultado' => $correoResultado));
            } catch(SwiftMailerException $e){
                $errorBodyResponse = array(
                    'code' => Codes::HTTP_UNPROCESSABLE_ENTITY,
                    'message' => $e->getMessage()
                );
                $resultado = array_merge($resultado, array('correoResultado' => $errorBodyResponse));
            }


            $serializer = new Serializer($normalizers, $encoders);
            $serializedEntity = $serializer->serialize($resultado, 'json');
            return new Response($serializedEntity);
        } catch (Exception $e) {
            $em->getConnection()->rollBack();
            throw $e;
        }
    }

    /**
     * @Get("/solicitante/solicitudes")
     * @return Response
     */
    public function solicitanteSolicitudesAction(){
        $usuario = $this->getUser();
        $encoders = array(new XmlEncoder(), new JsonEncoder());
        $normalizers = array(new ObjectNormalizer());
        $serializer = new Serializer($normalizers, $encoders);
        $em = $this->getDoctrine()->getEntityManager();
        $estudiantes = $em->getRepository('AppBundle:Estudiantes')->findBy(array('idUsuario'=>$usuario->getId()));
        $solicitudes = array();
        foreach ($estudiantes as &$estudiante) {
            $solicitud = new SolicitudView($estudiante);
            array_push($solicitudes, $solicitud);
        }
        $serializedEntity = $serializer->serialize($solicitudes, 'json');
        return new Response($serializedEntity);
    }

    /**
     * @Get("/solicitante/solicitud/{idSolicitud}", requirements={"idSolicitud" = "\d+"}, defaults={"idSolicitud" = 0})
     * @param int $idSolicitud
     * @return array
     */
    public function solicitanteSolicitudAction($idSolicitud)
    {
        $usuario = $this->getUser();
        $encoders = array(new XmlEncoder(), new JsonEncoder());
        $normalizers = array(new ObjectNormalizer(), new DateTimeNormalizer());
        $serializer = new Serializer($normalizers, $encoders);
        $em = $this->getDoctrine()->getEntityManager();
        $estudiante = $em->getRepository('AppBundle:Estudiantes')->findOneBy(
            array(
                'idUsuario'=>$usuario->getId(),
                'id'=>$idSolicitud
            ));

        //$this->get('jms.serializer')->serialize($estudiante, 'json');
        $serializedEntity = $serializer->serialize(new EstudianteView($estudiante), 'json');
        return $estudiante;
    }
}
