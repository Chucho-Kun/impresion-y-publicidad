<?php

namespace App\Controllers;

use App\Models\Gamero_model;
use App\Models\Precios_model;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

class Sucursales extends RestController
{
    protected $db;
    protected $Gamero_model;
    protected $Precios_model;

    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
    {
        parent::initController($request, $response, $logger);
        $this->db = db_connect();
        $this->Gamero_model = new Gamero_model();
        $this->Precios_model = new Precios_model();
    }

    public function datos_post()
    {
        $query = $this->post();
        $suc   = $query['sucursal'];

        $raw = $this->db->table('sucursales')
            ->select('nombre , stock , estado , municipio , cp')
            ->where('idnt', $suc)
            ->get();

        return $this->response($raw->getResult());
    }

    public function tipos_post()
    {
        $raw      = $this->post();
        $stockRaw = $raw['lista'];
        $o        = $raw['nomUsuario'];

        $con     = $raw['consola'];
        $consola = $this->Gamero_model->num_consola($con);

        $lista = explode(',', $stockRaw);

        $query = $this->db->table($consola)
            ->select('ID , Tipo, Desarrolladora , Nombre')
            ->get();
        $rows   = $query->getResult();
        $matrix = [];

        $origen      = explode('-', $o);
        $tipoOrigen  = null;

        foreach ($rows as $ori) {
            if ($origen[1] == $ori->ID) {
                $tipoOrigen = $ori->Tipo;
            }
        }

        foreach ($lista as $list) {
            foreach ($rows as $key) {
                if ($list == $key->ID) {
                    $respuesta = [
                        'consola'        => $consola,
                        'num'            => $con.'-'.$list,
                        'id'             => $list,
                        'tipo'           => $key->Tipo,
                        'desarrolladora' => $key->Desarrolladora,
                        'nombre'         => $key->Nombre,
                        'tipoOrigen'     => $tipoOrigen,
                    ];

                    array_push($matrix, $respuesta);
                }
            }
        }

        return $this->response($matrix);
    }

    public function precios_post()
    {
        $raw = $this->post();

        $tipo  = $raw['sucursal'].'_'.$raw['cliente'];
        $base  = $raw['base'];

        $precioBase = $this->Precios_model->baseCalculo($base, $tipo);
        $PI         = $this->Precios_model->PI($raw['sucursal']);
        $granTotal  = $precioBase + $PI;

        $respuesta = [
            'intercambio' => '$'.$precioBase,
            'adicional'   => '$'.$PI,
            'granTotal'   => '$'.$granTotal,
        ];

        return $this->response($respuesta);
    }
}
