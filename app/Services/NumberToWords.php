<?php

namespace App\Services;

class NumberToWords
{
    /**
     * Converte um valor monetário para extenso em português do Brasil
     */
    public static function toCurrency(float $value): string
    {
        $value = round($value, 2);
        $inteiro = (int) floor($value);
        $centavos = (int) round(($value - $inteiro) * 100);

        $resultado = '';

        if ($inteiro > 0) {
            $resultado .= self::numberToWords($inteiro);
            $resultado .= ($inteiro === 1) ? ' real' : ' reais';
        }

        if ($centavos > 0) {
            if ($inteiro > 0) {
                $resultado .= ' e ';
            }
            $resultado .= self::numberToWords($centavos);
            $resultado .= ($centavos === 1) ? ' centavo' : ' centavos';
        }

        if (empty($resultado)) {
            return 'zero real';
        }

        return $resultado;
    }

    public static function numberToWords(int $number): string
    {
        if ($number === 0) {
            return 'zero';
        }

        $singulares = [
            1 => 'um', 2 => 'dois', 3 => 'três', 4 => 'quatro', 5 => 'cinco',
            6 => 'seis', 7 => 'sete', 8 => 'oito', 9 => 'nove', 10 => 'dez',
            11 => 'onze', 12 => 'doze', 13 => 'treze', 14 => 'quatorze', 15 => 'quinze',
            16 => 'dezesseis', 17 => 'dezessete', 18 => 'dezoito', 19 => 'dezenove',
        ];

        $dezenas = [
            2 => 'vinte', 3 => 'trinta', 4 => 'quarenta', 5 => 'cinquenta',
            6 => 'sessenta', 7 => 'setenta', 8 => 'oitenta', 9 => 'noventa',
        ];

        $centenas = [
            1 => 'cento', 2 => 'duzentos', 3 => 'trezentos', 4 => 'quatrocentos',
            5 => 'quinhentos', 6 => 'seiscentos', 7 => 'setecentos', 8 => 'oitocentos',
            9 => 'novecentos',
        ];

        if ($number < 20) {
            return $singulares[$number];
        }

        if ($number < 100) {
            $dez = (int) floor($number / 10);
            $resto = $number % 10;

            return $resto === 0 ? $dezenas[$dez] : $dezenas[$dez].' e '.$singulares[$resto];
        }

        if ($number === 100) {
            return 'cem';
        }

        if ($number < 1000) {
            $cen = (int) floor($number / 100);
            $resto = $number % 100;

            return $resto === 0 ? $centenas[$cen] : $centenas[$cen].' e '.self::numberToWords($resto);
        }

        if ($number < 1000000) {
            $mil = (int) floor($number / 1000);
            $resto = $number % 1000;
            $milTxt = ($mil === 1) ? 'mil' : self::numberToWords($mil).' mil';
            if ($resto === 0) {
                return $milTxt;
            }
            $sep = ($resto < 100 || $resto % 100 === 0) ? ' e ' : ', ';

            return $milTxt.$sep.self::numberToWords($resto);
        }

        if ($number < 1000000000) {
            $milhao = (int) floor($number / 1000000);
            $resto = $number % 1000000;
            $milhaoTxt = ($milhao === 1) ? 'um milhão' : self::numberToWords($milhao).' milhões';
            if ($resto === 0) {
                return $milhaoTxt;
            }
            $sep = ($resto < 1000) ? ' e ' : ', ';

            return $milhaoTxt.$sep.self::numberToWords($resto);
        }

        return (string) $number;
    }
}
