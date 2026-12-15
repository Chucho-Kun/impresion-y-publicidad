<?php

namespace App\Models;

class Precios_model
{
    public function baseCalculo($base, $tipo)
    {
        $plus = ($base == 'registrado') ? 0 : 50;
        $resp = 0;

        switch ($tipo) {
            case 'oro_oro':
                $resp = 100 + $plus;
                break;
            case 'oro_plata':
                $resp = 200 + $plus;
                break;
            case 'oro_cobre':
                $resp = 700 + ($plus * 2);
                break;
            case 'plata_oro':
                $resp = 50 + $plus;
                break;
            case 'plata_plata':
                $resp = 100 + $plus;
                break;
            case 'plata_cobre':
                $resp = 500 + $plus;
                break;
            case 'cobre_oro':
                $resp = 0 + $plus;
                break;
            case 'cobre_plata':
                $resp = 50 + $plus;
                break;
            case 'cobre_cobre':
                $resp = 100 + $plus;
                break;
        }

        return $resp;
    }

    public function PI($tipo)
    {
        $resp = 0;

        switch ($tipo) {
            case 'oro':
            case 'plata':
            case 'cobre':
                $resp = 20;
                break;
        }

        return $resp;
    }
}
