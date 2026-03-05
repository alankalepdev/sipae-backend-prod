<?php
namespace AppBundle\Controller;

use Symfony\Component\Config\Definition\Exception\Exception;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

use FOS\RestBundle\Controller\FOSRestController;
use FOS\RestBundle\Util\Codes;
use FOS\RestBundle\Controller\Annotations;
use FOS\RestBundle\Controller\Annotations\Get;
use FOS\RestBundle\Request\ParamFetcherInterface;

use Nelmio\ApiDocBundle\Annotation\ApiDoc;

use AppBundle\Exception\InvalidFormException;
use AppBundle\Exception\BaseDatosException;
use Sensio\Bundle\FrameworkExtraBundle\Configuration\Route;
use Symfony\Component\Routing\Exception\ResourceNotFoundException;



class CorreoController extends FOSRestController{

    /**
     * Enviar un nuevo correo
     *
     * @ApiDoc(
     *   section = "Correo",
     *   description = "Envio de un nuevo Correo",
     *   parameters={
     *      {"name"="destinatario", "dataType"="string", "required"=true, "description"="Email Destinatario del Correo"},
     *      {"name"="asunto", "dataType"="string", "required"=false, "description"="Asunto del Correo"},
     *      {"name"="cuerpo", "dataType"="string", "required"=false, "description"="Cuerpo del Correo"},
     *      {"name"="idPlantillaCorreo", "dataType"="integer", "required"=false, "description"="Plantilla del Correo"},
     *      {"name"="idEstudiante", "dataType"="integer", "required"=false, "description"="Estudiante del Correo"},
     *   },
     *   statusCodes = {
     *     201 = "Codigo generado cuando se envia el correo",
     *     422 = "Codigo generado cuando hay un error"
     *   }
     * )
     * @param Request               $request      the request object
     *
     * @return Response
     */
    public function postCorreoAction(Request $request){
        try{
            $parametros = $request->request->all();
            if(!isset($parametros['destinatario'])){
                throw new Exception('Se debe declarar un Destinatario del Correo');
            }

            if(!isset($parametros['comentarios'])){
                $parametros['comentarios'] = "";
            }

            $correoHandler = $this->get('app.correo.handler');
            if(isset($parametros['idPlantillaCorreo'])){
                $correo = $correoHandler->getCorreo($parametros['idPlantillaCorreo']);
            } else {
                $correo = $correoHandler->getCorreo();
            }

            $correo->setDestinatario([$parametros['destinatario']]);

            if(is_null($correo->getRemitente())){
                $correo->setRemitente('sipae_docencia@colsan.edu');
            }

            if(is_null($correo->getAsunto())){
                if(!isset($parametros['asunto'])){
                    throw new Exception('Se debe declarar un Asunto del Correo');
                }
                $correo->setAsunto($parametros['asunto']);
            }

            if(is_null($correo->getCuerpo())){
                if(!isset($parametros['cuerpo'])){
                    throw new Exception('Se debe declarar un Cuerpo del Correo');
                }
                $correo->setCuerpo($parametros['cuerpo']);
            } else {
                $correo->setCuerpo($this->obtenerPlantilla($parametros, $correo->getCuerpo()));
            }
            //var_dump($correo);

            $resultados = $correoHandler->post($correo, null, null);
            $bodyResponse = array(
                'code' => Codes::HTTP_CREATED,
                'message' => 'se envio correo a '.$request->request->get('destinatario'),
                'resultado' => $resultados
            );
            return $response = new Response(
                json_encode($bodyResponse),
                Codes::HTTP_CREATED,
                array('content-type' => 'application/json')
            );
        } catch(Exception $e){
            $errorBodyResponse = array(
                'code' => Codes::HTTP_UNPROCESSABLE_ENTITY,
                'message' => $e->getMessage()
            );
            return $response = new Response(
                json_encode($errorBodyResponse),
                Codes::HTTP_UNPROCESSABLE_ENTITY,
                array('content-type' => 'application/json')
            );
        }
    }

    private function obtenerPlantilla($parametros, $plantilla){

        $arrayPlatilla = array();

        if(isset($parametros['entidad'])) {
            $arrayEntidades = $parametros['entidad'];

            foreach ($arrayEntidades as $k => $v) {
                $entidad = $this->container->get('app.entity.handler')->get($v, $k);
                if (!($entidad)) {
                    throw new Exception(sprintf('El recurso \'%s\' no fue encontrado.', $v));
                } else {
                    $arrayPlatilla[lcfirst($k)] = $entidad;
                }
            }

            //Si trae comentarios aqui se agregan
            $arrayPlatilla['comentarios'] = ($parametros['comentarios'] ? $parametros['comentarios'] : null);
        }

        $html = $this->renderView(
            $plantilla,
            $arrayPlatilla);

        return $html;
    }
}