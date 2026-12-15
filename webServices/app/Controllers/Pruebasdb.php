<?php

namespace App\Controllers;

use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

class Pruebasdb extends BaseController
{
    protected $db;

    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
    {
        parent::initController($request, $response, $logger);
        $this->db = db_connect();
        helper('utilidades');
    }

    public function eliminar()
    {
        $this->db->table('test')->where('id', 1)->delete();

        return 'registro eliminado...';
    }

    public function actualizar()
    {
        $data = [
            'nombre'   => 'Chuchilinski',
            'apellido' => 'mamarracho',
        ];
        $data = capitalizar_todo($data);

        $this->db->table('test')->where('id', 1)->update($data);

        return 'LISTO, OK';
    }

    public function insertar()
    {
        $data = [
            [
                'nombre'   => 'juan',
                'apellido' => 'perez',
            ],
            [
                'nombre'   => 'maria',
                'apellido' => 'borja',
            ],
        ];

        $this->db->table('test')->insertBatch($data);

        return (string) $this->db->affectedRows();
    }

    public function tabla()
    {
        $query = $this->db->table('clientes')
            ->distinct()
            ->select('pais')
            ->orderBy('pais', 'asc')
            ->limit(10, 40)
            ->get();

        $out = '';
        foreach ($query->getResult() as $fila) {
            $out .= $fila->pais.'<br>';
        }

        return $out;
    }

    public function clientes_beta()
    {
        $query = $this->db->query('SELECT id, nombre, correo, telefono1 FROM clientes limit 10');

        $respuesta = [
            'err'             => false,
            'mensaje'         => 'Registros cargados correctamente',
            'total_registros' => $query->getNumRows(),
            'clientes'        => $query->getResult(),
        ];

        return json_encode($respuesta);
    }

    public function cliente($id)
    {
        $fila = $this->db->table('clientes')->where('id', $id)->get()->getRow();

        if (isset($fila)) {
            $respuesta = [
                'err'             => false,
                'mensaje'         => 'Registros cargados correctamente',
                'total_registros' => 1,
                'cliente'         => $fila,
            ];
        } else {
            $respuesta = [
                'err'             => true,
                'mensaje'         => 'El registro con el id '.$id.' no existe',
                'total_registros' => 0,
                'cliente'         => null,
            ];
        }

        return json_encode($respuesta);
    }
}
