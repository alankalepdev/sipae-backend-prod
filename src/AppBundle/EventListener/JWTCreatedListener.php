<?php
namespace AppBundle\EventListener;
use  Lexik\Bundle\JWTAuthenticationBundle\Event\JWTCreatedEvent;
use Doctrine\ORM\EntityManager;
use Exception;
use AppBundle\Entity\UsuariosLdap;

class JWTCreatedListener
{
    private $om;

    /**
     * Constructor.
     * @param EntityManager         $om
     */
    public function __construct(EntityManager $om)
    {
        $this->om = $om;
    }
    /**
     * @param JWTCreatedEvent $event
     *
     * @return void
     */
    public function onJWTCreated(JWTCreatedEvent $event)
    {
        if (!($request = $event->getRequest())) {
            return;
        }
        $payload = $event->getData();
        if(get_class($event->getUser()) === 'AppBundle\Entity\Usuarios'){
            $payload['idUsuario'] = $event->getUser()->getId();
            $payload['nombreCompleto'] = $event->getUser()->getNombreCompleto();
    
            $payload['roles'] = $this->getRolesUsuario($payload['idUsuario']);
        }
        if(get_class($event->getUser()) === 'Symfony\Component\Security\Core\User\User'){
            if($payload['username'] !== 'admin'){
                $usuarioBD = $this->getUserDB($payload['username'], 'UsuariosLdap');
                $payload['username'] = $usuarioBD->getIdUsuario()->getUsername();
                $payload['idUsuario'] = $usuarioBD->getIdUsuario()->getId();
                $payload['nombreCompleto'] = $usuarioBD->getIdUsuario()->getNombreCompleto();
                $payload['roles'] = $this->getRolesUsuario($payload['idUsuario']);
            }
        }
        $payload['ip'] = $request->getClientIp();

        $event->setData($payload);
    }

    /**
     * Busca un registro de Usuario o lanza una excepción 404.
     *
     * @return UsuariosLdap
     *
     */
    protected function getUserDB($username, $nombreClaseEntidad)
    {
        $entidad = self::getRepository($nombreClaseEntidad)->findOneBy(['username' => $username]);
        if($entidad) {
            self::validarEntidad($entidad, $nombreClaseEntidad);
        }
        else{
            $entidad = self::getRepository($nombreClaseEntidad)->findOneBy(['email' => $username]);
            if($entidad) {
                self::validarEntidad($entidad, $nombreClaseEntidad);
            }
        }
        return $entidad;
    }

    private function validarEntidad($entidad, $nombreClaseEntidad)
    {
        $nombreValido = self::prepararNombreClaseEntidad($nombreClaseEntidad);
        if(!($entidad instanceof $nombreValido)){
            throw new Exception('La entidad enviada no es una instancia de '.$nombreClaseEntidad);
        }
        return false;
    }

    private function getRepository($nombreClaseEntidad)
    {
        return $this->om->getRepository(self::prepararNombreClaseEntidad($nombreClaseEntidad));
    }

    private function prepararNombreClaseEntidad($nombreClaseEntidad)
    {
        if(substr( $nombreClaseEntidad, 0, 17 ) === "AppBundle\\Entity\\"){
            $nombreClase = $nombreClaseEntidad;
        }else{
            $nombreClase = "AppBundle\\Entity\\".$nombreClaseEntidad;
        }
        return $nombreClase;
    }

    private function getRolesUsuario($idUsuario){
            $om = $this->om;
            $query = $om->createQuery("SELECT r.nombre rol
                        FROM AppBundle\Entity\UsuariosRoles ur
                        JOIN ur.idRol r
                        WHERE ur.idUsuario=".$idUsuario );

            $queryRoles = $query->getResult();
            $rolesUsuario = [];
            foreach ($queryRoles as $rol) {
                $rolesUsuario[] = 'ROLE_'.$rol['rol'];
            }

            return array_merge(['ROLE_USER'], $rolesUsuario);
    }
}