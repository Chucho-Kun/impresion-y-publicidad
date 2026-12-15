<?php

namespace App\Models;

class Odm_model
{
    public function IMC_descripcion($peso, $estatura)
    {
        $estCuadrada = $estatura * $estatura;
        $total       = $estatura > 0 ? $peso / $estCuadrada : 0;
        $final       = number_format((float) $total, 5, '.', '');
        $r           = $final * 10000;

        if ($r > 0 && $r <= 18.5) {
            $desc = 'Bajo de Peso';
        } elseif ($r > 18.5 && $r <= 25) {
            $desc = 'Peso Normal';
        } elseif ($r > 25 && $r <= 30) {
            $desc = 'Sobrepeso';
        } elseif ($r > 30 && $r <= 40) {
            $desc = 'Obesidad';
        } else {
            $desc = 'Obesidad Morbida';
        }

        return $r.'-'.$desc;
    }
}
