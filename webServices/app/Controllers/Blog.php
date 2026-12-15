<?php

namespace App\Controllers;

class Blog extends BaseController
{
    public function index()
    {
        return 'Hello World';
    }

    public function comentarios($id)
    {
        if (! is_numeric($id)) {
            return json_encode(['err' => true, 'mensaje' => 'El id tiene que ser numerico']);
        }

        $comentarios = [
            ['id' => 1, 'mensaje' => 'Mi comentario primero.'],
            ['id' => 2, 'mensaje' => 'Mi comentario segundo.'],
            ['id' => 3, 'mensaje' => 'Mi comentario tercero.'],
            ['id' => 4, 'mensaje' => 'Mi comentario cuarto.'],
            ['id' => 5, 'mensaje' => 'Mi comentario quinto.'],
        ];

        if ($id >= count($comentarios) || $id < 0) {
            return json_encode(['err' => true, 'mensaje' => 'El id no existe']);
        }

        return json_encode($comentarios[$id]);
    }
}
