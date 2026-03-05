<?php
namespace AppBundle\Controller;

use AppBundle\Entity\PasswordReset;
use AppBundle\Exception\InvalidFormException;
use AppBundle\Exception\BaseDatosException;

use FOS\RestBundle\Controller\FOSRestController;
use FOS\RestBundle\Controller\Annotations;
use FOS\RestBundle\Request\ParamFetcherInterface;
use FOS\RestBundle\Util\Codes;

use Nelmio\ApiDocBundle\Annotation\ApiDoc;

use DateTime;

use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\ResponseHeaderBag;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use \TCPDF;

class PasswordResetController extends FOSRestController
{
    const NOMBRE_ENTIDAD = 'PasswordReset';
   

    /**
     *
     * Actualiza la contraseña de un usuario
     *
     * @ApiDoc(
     *   section = "PasswordReset",
     *   description = "Actualizar la contraseña de un usuario",
     *   parameters={
     *    {"name"="token", "dataType"="string", "required"=true, "description"="token"},
     *    {"name"="password", "dataType"="string", "required"=true, "description"="nueva contraseña"}
     *   },
     *   statusCodes = {
     *     200 = "Codigo generado cuando la consulta fue correcta",
     *     404 = "Codigo generado cuando la consulta no encontrada registros"
     *   }
     * )
     *
     *
     * @param Request $request the request object
     *
     * @return Response
     *
     * @throws NotFoundHttpException cuando no existe el registro
     */
    public function postResetPasswordAction(Request $request)
    {

        $respuesta = array();
        $username = null;
        $token = $request->get("token");
        $fecha_solicitada = null;
        $em = $this->getDoctrine()->getEntityManager();

        $query = $em->createQuery("SELECT pr.username,
            pr.fechaSolicitada
            FROM AppBundle\Entity\PasswordReset as pr
            where
            pr.hash = '".$token."'"."order by pr.id desc");

       $respuesta = $query->getResult();

       if (self::tokenEsValido($respuesta)) {
          return self::actualizarPassowrd($token, $request->get("password"));
       } else {
           throw new NotFoundHttpException(sprintf('El token \'%s\' no es valido.', $token));
       }     
    }


    /**
     * Busca un registro de PasswordReset o lanza una excepci�n 404.
     *
     * @param mixed $id
     *
     * @return PasswordReset
     *
     * @throws NotFoundHttpException
     */
    protected function getOr404($id)
    {
        if (!($PasswordReset = $this->container->get('app.entity.handler')->get($id, self::NOMBRE_ENTIDAD))) {
            throw new NotFoundHttpException(sprintf('El recurso \'%s\' no fue encontrado.',$id));
        }
        return $passwordReset;
    }

    private function tokenEsValido($respuesta) {

        if (!empty($respuesta)) {
            $fecha_solicitada = $respuesta[0]['fechaSolicitada'];

            $dias_pasados = date_diff(new DateTime(), $fecha_solicitada)->format('%d');
            $horas_pasadas = date_diff(new DateTime(), $fecha_solicitada)->format('%h');

            return self::fechaValida($dias_pasados, $horas_pasadas);
        } else {
            return false;
        }
    }

    private function fechaValida($dias_pasados, $horas_pasadas) {

        if ($dias_pasados == 0 && $horas_pasadas < 2) {
            return true;
        } else {
            return false;
        }
    }

    private function actualizarPassowrd($token, $password) {
        $em = $this->getDoctrine()->getEntityManager();
        
       $respuestaPassordReset = $em->getRepository('AppBundle:PasswordReset')->findOneByHash(
            $token
       );

       $username = $respuestaPassordReset->getUsername();

       $query = $em->createQuery("SELECT usr.id
            FROM AppBundle\Entity\Usuarios as usr
            where
            usr.username = '".$username."'"); 

       $respuesta = $query->getResult();

       $idUsuario = $respuesta[0]['id'];

       $usuario = $em->getRepository('AppBundle:Usuarios')->findOneById(
            $idUsuario
       );

       $em->getConnection()->beginTransaction();

       $encoder = $this->container->get('security.password_encoder');
       $encoded = $encoder->encodePassword($usuario, $password);
       $usuario->setPassword($encoded);
       $em->persist($usuario);

       $em->getConnection()->commit();
       $em->flush();
      
       $resultado =  array('username' => $username);
       return $response = new Response(
                    json_encode($resultado),
                    Codes::HTTP_CREATED,
                    array('content-type' => 'application/json')
        );
    }
}

