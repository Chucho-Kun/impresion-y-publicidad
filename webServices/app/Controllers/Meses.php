<?php

namespace App\Controllers;

class Meses extends BaseController
{
    public function mes($mes)
    {
        helper('utilidades');

        return json_encode(obtener_mes($mes));
    }
}
