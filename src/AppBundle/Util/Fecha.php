<?php
/**
 * Created by PhpStorm.
 * User: mapaxe
 * Date: 26/03/2016
 * Time: 08:57 PM
 */

namespace AppBundle\Util;

use \DateTime;
use \Exception;

class Fecha
{
    public static function generar($fechaString, $formato = 'd/m/Y h:ia')
    {
        $fecha = DateTime::createFromFormat($formato, $fechaString);

        if (!$fecha){
            throw new Exception('La fecha '.$fechaString.' no coincide con el formato '. $formato);
        }
        $errors = $fecha->getLastErrors();
        if (!empty($errors['warning_count'])) {
            throw new Exception('La fecha '.$fechaString.' no es una fecha valida');
        }
        return $fecha;
    }

    public static function now(){
        return new DateTime();
    }
}