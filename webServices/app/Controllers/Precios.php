<?php

namespace App\Controllers;

use App\Models\Gamero_model;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

class Precios extends RestController
{
    protected $db;
    protected $Gamero_model;

    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
    {
        parent::initController($request, $response, $logger);
        $this->db = db_connect();
        $this->Gamero_model = new Gamero_model();
    }

    public function cotiza_post()
    {
        $query = $this->post();

        $stockRaw   = $query['stockRaw'];
        $RawOrigen  = $query['origen'];

        $lista  = explode(',', $stockRaw);
        $matrix = [];

        $datosGame = $this->db->table('nintendoswitch')
            ->select('ID , Tipo, Desarrolladora , Nombre')
            ->get();
        $rows = $datosGame->getResult();

        $origen = explode('-', $RawOrigen);
        $orig   = null;

        foreach ($rows as $ori) {
            if ($origen[1] == $ori->ID) {
                $orig = $ori->Tipo;
            }
        }

        foreach ($lista as $list) {
            foreach ($rows as $key) {
                $l = explode('-', $list);

                if (($l[1] ?? null) == $key->ID) {
                    $tipo  = $key->Tipo.'_'.$orig;
                    $total = $this->Gamero_model->total($tipo);

                    $respuesta = [
                        'id'    => $list,
                        'tipo'  => $tipo,
                        'total' => '$'.$total,
                    ];

                    array_push($matrix, $respuesta);
                }
            }
        }

        return $this->response($matrix);
    }
}
