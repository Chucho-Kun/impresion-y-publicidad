<?php

namespace App\Controllers;

use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

class Entregas extends RestController
{
    protected $db;

    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
    {
        parent::initController($request, $response, $logger);
        $this->db = db_connect();
    }

    public function ordenaRutas_post()
    {
        $data = $this->post();

        $oriLat = $data['oriLat'];
        $oriLon = $data['oriLon'];
        $matrix = $data['matrix'];

        $jsonMatrix = json_decode($matrix);
        $arrayDest  = '';

        if (is_iterable($jsonMatrix)) {
            foreach ($jsonMatrix as $list) {
                $arrayDest .= $list->lat.','.$list->lon.'|';
            }
        }

        $url  = 'https://maps.googleapis.com/maps/api/distancematrix/json';
        $data = [
            'units'        => 'metric',
            'origins'      => $oriLat.','.$oriLon,
            'destinations' => $arrayDest,
            'mode'         => 'bicycling',
            'region'       => 'MX',
            'language'     => 'es',
            'key'          => 'AIzaSyA8QKw0zXdyGoRwdBOTkE3MaPgweZBXOgw',
        ];

        $query_url = sprintf('%s?%s', $url, http_build_query($data));
        $respuesta = file_get_contents($query_url);
        $json      = json_decode($respuesta);
        $ordenables = [];
        $elementos  = $json->rows[0]->elements ?? [];

        for ($i = 0; $i < count($elementos); $i++) {
            $distancias = $elementos[$i]->distance;
            $kmsRaw     = $distancias->text;
            $kms        = explode(' ', $kmsRaw);
            $kmsValido  = str_replace(',', '.', $kms[0]);

            $respuesta = ['kms' => floatval($kmsValido)];

            array_push($ordenables, $respuesta);
        }

        asort($ordenables);

        $yaOrdenados = [];

        foreach ($ordenables as $key => $val) {
            $kms = $val['kms'];

            $respuesta = [
                'idnt'      => $key,
                'kms'       => $kms,
                'direccion' => $jsonMatrix[$key]->dir,
                'coord'     => $jsonMatrix[$key]->lat.','.$jsonMatrix[$key]->lon,
                'total'     => $jsonMatrix[$key]->total,
            ];

            array_push($yaOrdenados, $respuesta);
        }

        return $this->response($yaOrdenados);
    }
}
