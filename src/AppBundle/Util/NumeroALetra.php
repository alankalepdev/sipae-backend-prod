<?php

namespace AppBundle\Util;


class NumeroALetra
{
    private static $initialized = false;

    private static function initialize() {
        if (self::$initialized)
            return;

        self::$initialized = true;
    }

    private static $UNIDADES = array(
        '',
        'UNO ',
        'DOS ',
        'TRES ',
        'CUATRO ',
        'CINCO ',
        'SEIS ',
        'SIETE ',
        'OCHO ',
        'NUEVE ',
        'DIEZ ',
        'ONCE ',
        'DOCE ',
        'TRECE ',
        'CATORCE ',
        'QUINCE ',
        'DIECISEIS ',
        'DIECISIETE ',
        'DIECIOCHO ',
        'DIECINUEVE ',
        'VEINTE '
    );
    private static $DECENAS = array(
        'VENTI',
        'TREINTA ',
        'CUARENTA ',
        'CINCUENTA ',
        'SESENTA ',
        'SETENTA ',
        'OCHENTA ',
        'NOVENTA ',
        'CIEN '
    );
    private static $CENTENAS = array(
        'CIENTO ',
        'DOSCIENTOS ',
        'TRESCIENTOS ',
        'CUATROCIENTOS ',
        'QUINIENTOS ',
        'SEISCIENTOS ',
        'SETECIENTOS ',
        'OCHOCIENTOS ',
        'NOVECIENTOS '
    );
    private static $separator = ',';
    private static $decimal_mark = '.';
    private static $glue = ' PUNTO ';
    /**
     * Evalua si el numero contiene separadores o decimales
     * formatea y ejecuta la función conversora
     * @param $number numero a convertir
     * @return string completo
     */
    public static function convertir($number, $normal = true) {
        if (strpos($number, self::$decimal_mark) === FALSE) {
            $convertedNumber = $number == 0 ? array('CERO') : array(
                self::convertNumber($number)//entero
            );
        } else {
            $number = explode(self::$decimal_mark, str_replace(self::$separator, '', trim($number)));
            $convertedNumber = array(
                $number[0] == 0 ? 'CERO' : self::convertNumber($number[0]),//entero
                self::convertNumber($number[1]),//decimal
            );
        }
        $convertido = implode(self::$glue, array_filter($convertedNumber));
        if (!$normal) {
            $convertido = str_replace('UNO', 'UN', $convertido);
        }
        return $convertido;
    }
    /**
     * Convierte número a letras
     * @param $number
     * @return $converted string convertido
     */
    private static function convertNumber($number) {

        $converted = '';
        if (($number < 0) || ($number > 999999999)) {
            return false;
        }
        $numberStr = (string) $number;
        $numberStrFill = str_pad($numberStr, 9, '0', STR_PAD_LEFT);
        $millones = substr($numberStrFill, 0, 3);
        $miles = substr($numberStrFill, 3, 3);
        $cientos = substr($numberStrFill, 6);
        if (intval($millones) > 0) {
            if ($millones == '001') {
                $converted .= 'UN MILLON ';
            } else if (intval($millones) > 0) {
                $converted .= sprintf('%sMILLONES ', self::convertGroup($millones));
            }
        }

        if (intval($miles) > 0) {
            if ($miles == '001') {
                $converted .= 'MIL ';
            } else if (intval($miles) > 0) {
                $converted .= sprintf('%sMIL ', self::convertGroup($miles));
            }
        }
        if (intval($cientos) > 0) {
            if ($cientos == '001') {
                $converted .= 'UNO ';
            } else if (intval($cientos) > 0) {
                $converted .= sprintf('%s ', self::convertGroup($cientos));
            }
        }
        return $converted;
    }
    /**
     * Define el tipo de representación decimal (centenas/millares/millones)
     * @param $n
     * @return $output
     */
    private static function convertGroup($n) {
        $output = '';
        if ($n == '100') {
            $output = "CIEN ";
        } else if ($n[0] !== '0') {
            $output = self::$CENTENAS[$n[0] - 1];
        }
        $k = intval(substr($n,1));
        if ($k <= 20) {
            $output .= self::$UNIDADES[$k];
        } else {
            if(($k > 30) && ($n[2] !== '0')) {
                $output .= sprintf('%sY %s', self::$DECENAS[intval($n[1]) - 2], self::$UNIDADES[intval($n[2])]);
            } else {
                $output .= sprintf('%s%s', self::$DECENAS[intval($n[1]) - 2], self::$UNIDADES[intval($n[2])]);
            }
        }
        return $output;
    }
}