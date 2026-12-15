<?php

namespace App\Controllers;

use App\Models\Gamero_model;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

class Gamero extends RestController
{
    protected $db;
    protected $Gamero_model;

    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
    {
        parent::initController($request, $response, $logger);
        $this->db = db_connect();
        $this->Gamero_model = new Gamero_model();
    }

    public function data_get($consola)
    {
        $query = $this->db->table($consola)->get();
        $out   = '';

        foreach ($query->getResult() as $row) {
            $out .= $row->ID.' - '.$row->Nombre.'<br/>';
        }

        return $out;
    }

    public function listaCompleta_get($tabla)
    {
        $query = $this->db->table($tabla)->get();

        $respuesta = [
            'error'     => false,
            'mensaje'   => 'Datos encontrados',
            'totales'   => $query->getNumRows(),
            'respuesta' => $query->getResult(),
        ];

        return $this->response($respuesta);
    }

    public function agregaRegistro_post()
    {
        $d = $this->post();

        $nombre_consola = $this->Gamero_model->num_consola($d['nom']);

        $ultimoId = $this->db->query('SELECT MAX(ID) AS id FROM '.$nombre_consola);
        $raw      = $ultimoId->getResult();

        $cnt = intval($raw[0]->id ?? 0);
        $cnt++;

        $array = [
            'ID'             => $cnt,
            'Nombre'         => $d['nombre'],
            'Tipo'           => $d['tipo'],
            'Desarrolladora' => $d['desarrolladora'],
            'UPC'            => $d['upc'],
            'Categoria'      => $d['categoria'],
            'Revision'       => 'revisar',
        ];

        $r = $this->db->table($nombre_consola)->insert($array);

        if ($r == '1') {
            $respuesta = [
                'id'      => strval($cnt),
                'result'  => true,
                'consola' => $nombre_consola,
            ];
        } else {
            $respuesta = [
                'id'      => 'X',
                'result'  => false,
                'consola' => false,
            ];
        }

        return $this->response($respuesta);
    }
}
