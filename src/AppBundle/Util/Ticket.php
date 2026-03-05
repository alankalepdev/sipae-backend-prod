<?php
/**
 * Created by PhpStorm.
 * User: mapaxe
 * Date: 26/03/2016
 * Time: 08:57 PM
 */

namespace AppBundle\Util;

use \DateTime;
use Symfony\Component\Security\Core\Encoder\BCryptPasswordEncoder;
use Namshi\JOSE\SimpleJWS;

class Ticket
{
    public static function generar($ip, $md5, $id)
    {
        $stringValido = $ip.$md5.$id;
        $encoder = new BCryptPasswordEncoder('12');
        $now = new \DateTime('now');
        $data = array(
            'ticket' => $encoder->encodePassword($stringValido, '4AgaeW4FYTNnLZvGBtb93C'),
            'iat' => $now->format('U'),
            'exp' => (intval($now->format('U')) + (5*60)).''
        );
        $jws = new SimpleJWS(['alg' => 'HS256']);
        $jws->setPayload($data);

        $ticket = $jws->getTokenString();
        return $ticket;
    }

    public static function generarExportar($ip, $entidad)
    {
        $stringValido = $ip.$entidad;
        $encoder = new BCryptPasswordEncoder('12');
        $now = new \DateTime('now');
        $data = array(
            'ticket' => $encoder->encodePassword($stringValido, '4AgaeW4FYTNnLZvGBtb93C'),
            'iat' => $now->format('U'),
            'exp' => (intval($now->format('U')) + (5*60)).''
        );
        $jws = new SimpleJWS(['alg' => 'HS256']);
        $jws->setPayload($data);

        $ticket = $jws->getTokenString();
        return $ticket;
    }

    public static function validar($ip, $md5, $id, $ticket)
    {
        $stringValido = $ip.$md5.$id;
        $encoder = new BCryptPasswordEncoder('12');
        $decode = SimpleJWS::load($ticket)->getPayload();

        if (isset($decode['exp']) && is_numeric($decode['exp'])) {
            if($encoder->isPasswordValid($decode['ticket'], $stringValido, '4AgaeW4FYTNnLZvGBtb93C')){
                $now = new \DateTime('now');
                return ($now->format('U') - $decode['exp']) < 0;
            }
        }
        return false;
    }

    public static function validarEntidad($ip, $entidad, $ticket)
    {
        $stringValido = $ip.$entidad;
        $encoder = new BCryptPasswordEncoder('12');
        $decode = SimpleJWS::load($ticket)->getPayload();

        if (isset($decode['exp']) && is_numeric($decode['exp'])) {
            if($encoder->isPasswordValid($decode['ticket'], $stringValido, '4AgaeW4FYTNnLZvGBtb93C')){
                $now = new \DateTime('now');
                return ($now->format('U') - $decode['exp']) < 0;
            }
        }
        return false;
    }
}