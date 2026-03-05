<?php
/**
 * Created by Joe Third.
 * User: joe
 * Date: 28/03/2016
 * Time: 08:00 PM
 */

namespace AppBundle\Controller;

use AppBundle\Entity\CartaNoAdeudo;
use AppBundle\Entity\DocumentoFirmaSimple;
use AppBundle\Exception\InvalidFormException;
use AppBundle\Exception\BaseDatosException;

use FOS\RestBundle\Controller\FOSRestController;
use FOS\RestBundle\Controller\Annotations;
use FOS\RestBundle\Request\ParamFetcherInterface;
use FOS\RestBundle\Util\Codes;

use Nelmio\ApiDocBundle\Annotation\ApiDoc;

use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class FirmaSimpleController extends FOSRestController
{
    const NOMBRE_ENTIDAD = 'FirmaSimple';
    const ALGO_HASH = 'md5'; 

    /**
     * Lista todas las listas FirmaSimple.
     *
     * @ApiDoc(
     *   section = "FirmaSimple",
     *   description = "Lista todas las listas FirmaSimple.",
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
    public function getFirmasSimplesAction(Request $request)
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

        $resultados = $this->container->get('app.entity.handler')
            ->all(self::NOMBRE_ENTIDAD, null, $limit, $pagina, $criterios, $ordenamiento);
        return $resultados;
    }

    /**
     *
     * Obtiene un registro de una FirmaSimple,
     *
     * @ApiDoc(
     *   section = "FirmaSimple",
     *   description = "Obtiene un registro de una FirmaSimple con un identificador($id)",
     *   output = "AppBundle\Entity\FirmaSimple",
     *   statusCodes = {
     *     200 = "Codigo generado cuando la consulta fue correcta",
     *     404 = "Codigo generado cuando la consulta no encontrada registros"
     *   }
     * )
     *
     *
     * @param int $id Identificador de FirmaSimple
     *
     * @return Response
     *
     * @throws NotFoundHttpException cuando no existe el registro
     */
    public function getFirmaSimpleAction($id)
    {
        $firmaSimple = $this->getOr404($id);
        return $firmaSimple;
    }

    /**
     *
     * Obtiene un registro de una FirmaSimple,
     *
     * @ApiDoc(
     *   section = "FirmaSimple",
     *   description = "Obtiene un registro de una FirmaSimple con un identificador($id)",
     *   output = "AppBundle\Entity\FirmaSimple",
     *   statusCodes = {
     *     200 = "Codigo generado cuando la consulta fue correcta",
     *     404 = "Codigo generado cuando la consulta no encontrada registros"
     *   }
     * )
     *
     *
     * @param int $id Identificador de usuario que firma
     *
     * @return Response
     *
     * @throws NotFoundHttpException cuando no existe el registro
     */
    public function getFirmasSimplesPorIdUsuarioAction($idUsuario)
    {
        //$usuario = $this->getUser();

        $firmas = $this->container->get('app.entity.handler')->getFirmasByIdUsuario($idUsuario, self::NOMBRE_ENTIDAD);
        //$firmaSimple = $this->getOr404($id);
        if(!$firmas){
        throw new NotFoundHttpException(sprintf('El recurso \'%s\' no fue encontrado.',$idUsuario));
        }
        return $firmas;
    }

    /**
     * Crea una FirmaSimple con el id de usuario
     *
     * @ApiDoc(
     *   section = "FirmaSimple",
     *   description = "Crea una FirmaSimple con el id del usuario ingresado.",
     *   parameters={
     *      {"name"="idUsuario", "dataType"="integer", "required"=true, "description"="Id del usuario que firmara"}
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
    public function postFirmaSimpleAction(Request $request)
    {
        try {
            $parametros = $request->request->all();
            $parametros['fechaCreacion'] = new \DateTime();
            $parametros['fechaCreacion']= $parametros['fechaCreacion']->format('d/m/Y h:i a');
           
            //$usuario = $this->getUser();
            //$parametros['idUsuario'] = $usuario->getId();
            $usuario = $this->getOr404Entity($parametros['idUsuario'], 'Usuarios');
            $parametros['firma'] = $this->generarHashFirma($usuario);

            $newUsuarios = $this->container->get('app.entity.handler')->post(
                $parametros,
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
     * Elimina una lista FirmaSimple existente.
     *
     * @ApiDoc(
     *   section = "FirmaSimple",
     *   description = "Elimina una lista FirmaSimple existente",
     *   statusCodes = {
     *     204 = "Codigo generado cuando la consulta actualiza un Registro",
     *     400 = "Codigo generado cuando la consulta responde con errores."
     *   }
     * )
     *
     *
     * @param int     $id      the FirmaSimple id
     *
     * @return Response
     *
     * @throws NotFoundHttpException when FirmaSimple not exist
     */
    public function deleteFirmaSimpleAction($id)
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
     * Busca un registro DocumentoFirmaSimpleCartaNoAdeudo o lanza una excepci�n 404.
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
    private function getOr404Entity($id, $nombreEntidad = self::NOMBRE_ENTIDAD)
   {
    if (!($cartaNoAdeudo = $this->container->get('app.entity.handler')->get($id, $nombreEntidad))) {
        throw new NotFoundHttpException(sprintf('El recurso \'%s\' no fue encontrado.',$id));
    }
    return $cartaNoAdeudo;
    }

    /**
     * Genera firma para el usuario.
     *
     * @param Usuarios $usuario
     *
     * @return string
     *
     */
    private function generarHashFirma($usuario)
    {

        $username = $usuario->getEmail();

        $nombre = $usuario->getNombre() ?: '';

        $primeroApellido = $usuario->getPrimerApellido() ?: '';

        $segundoApellido = $usuario->getSegundoApellido() ?: '';

        $nombreCompleto = $nombre.' '.$primeroApellido.' '.$segundoApellido;

        $hash =  hash(self::ALGO_HASH , $username.' '.$nombreCompleto , false);

        return $hash;

    }
}
