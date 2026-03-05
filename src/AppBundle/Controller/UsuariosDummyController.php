<?php
namespace AppBundle\Controller;

use AppBundle\Entity\UsuarioDummy;
use AppBundle\Entity\Usuarios;
use AppBundle\Exception\InvalidFormException;
use AppBundle\Exception\BaseDatosException;

use FOS\RestBundle\Controller\FOSRestController;
use FOS\RestBundle\Controller\Annotations;
use FOS\RestBundle\Util\Codes;

use Nelmio\ApiDocBundle\Annotation\ApiDoc;

use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Security\Core\Encoder\BCryptPasswordEncoder;

class UsuariosDummyController extends FOSRestController
{
    const NOMBRE_ENTIDAD = 'UsuariosDummy';

    /**
     * Crea un nuevo registro Usuario.
     *
     * @ApiDoc(
     *   section = "UsuarioDummy",
     *   description = "Crea una nuevo Usuario Dummy",
     *   parameters={
     *      {"name"="password", "dataType"="string", "required"=true, "description"="password del Usuario"},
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
    public function postUsuarioDummyAction(Request $request)
    {
        try {
            $newUsuarioDummy = new UsuarioDummy();
            $newUsuario = new Usuarios();
            $salt = base_convert(sha1(uniqid(mt_rand(), true)), 16, 36);
            $pass = $request->request->get('password');
            $encoderFactory = $this->get('security.encoder_factory');
            $encoder = $encoderFactory->getEncoder($newUsuario);
            $passEncode = $encoder->encodePassword($pass, $salt);

            $newUsuarioDummy->setSalt($salt);
            $newUsuarioDummy->setPassword($passEncode);
            $newUsuarioDummy->setActive(true);
            $em = $this->getDoctrine()->getManager();
            $em->persist($newUsuarioDummy);
            $em->flush();

            $routeOptions = array(
                    'id' => $newUsuarioDummy->getId(),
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

}

