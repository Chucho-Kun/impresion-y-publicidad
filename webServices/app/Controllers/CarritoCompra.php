<?php

namespace App\Controllers;

use App\Models\Gamero_model;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

class CarritoCompra extends RestController
{
    protected $db;
    protected $Gamero_model;

    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
    {
        parent::initController($request, $response, $logger);
        $this->db = db_connect();
        $this->Gamero_model = new Gamero_model();
    }

    public function guarda_post()
    {
        $query    = $this->post();
        $concepto = $query['concepto'];
        $baseDatos = null;
        $info = [];

        if ($concepto == 'COMP') {
            $baseDatos = 'cc_compra';
            $info = [
                'cuenta'    => $query['cuenta'],
                'nombre'    => $query['titulo'],
                'categoria' => $query['categoria'],
                'nom'       => $query['nom'],
                'concepto'  => $concepto,
                'total'     => $query['total'],
            ];
        } elseif ($concepto == 'INT') {
            $baseDatos = 'cc_intercambio';
            $info = [
                'cuenta'        => $query['cuenta'],
                'origen'        => $query['origen'],
                'destino'       => $query['destino'],
                'total'         => $query['total'],
                'concepto'      => $concepto,
                'nombreDestino' => $query['nombreDestino'],
                'nombreOrigen'  => $query['nombreOrigen'],
            ];
        }

        $r = $baseDatos !== null ? $this->db->table($baseDatos)->insert($info) : false;

        if ($r == '1') {
            $respuesta = [
                'error'   => false,
                'mensaje' => 'Registro guardado con éxito',
            ];
        } else {
            $respuesta = [
                'error'   => true,
                'mensaje' => 'Ocurrió un error al guardar',
            ];
        }

        return $this->response($respuesta);
    }

    public function compra_post()
    {
        $dato    = $this->post();
        $usuario = $dato['usuario'];
        $moneda  = 'MXN';

        $resultado = $this->db->table('cc_compra')
            ->where('cuenta', $usuario)
            ->get();

        $detalles  = [];
        $sumables  = [];

        foreach ($resultado->getResult() as $inf) {
            $respuesta = [
                'idnt'      => $inf->id.'-'.$inf->concepto,
                'nombre'    => $inf->nombre,
                'categoria' => $inf->categoria,
                'nom'       => $inf->nom,
                'total'     => $inf->total,
            ];

            array_push($detalles, $respuesta);
            array_push($sumables, $inf->total);
        }

        $granTotal = $this->Gamero_model->suma_canasta($sumables);

        $final = [
            'totales'   => count($sumables),
            'granTotal' => $granTotal.'-'.$moneda,
            'compra'    => $detalles,
        ];

        return $this->response($final);
    }

    public function intercambio_post()
    {
        $dato    = $this->post();
        $usuario = $dato['usuario'];
        $moneda  = 'MXN';

        $resultado = $this->db->table('cc_intercambio')
            ->where('cuenta', $usuario)
            ->get();

        $detalles = [];
        $sumables = [];

        foreach ($resultado->getResult() as $inf) {
            $respuesta = [
                'idnt'          => $inf->id.'-'.$inf->concepto,
                'origen'        => $inf->origen,
                'destino'       => $inf->destino,
                'total'         => $inf->total,
                'nombreOrigen'  => $inf->nombreOrigen,
                'nombreDestino' => $inf->nombreDestino,
            ];

            array_push($detalles, $respuesta);
            array_push($sumables, $inf->total);
        }

        $granTotal = $this->Gamero_model->suma_canasta($sumables);

        $final = [
            'totales'     => count($sumables),
            'granTotal'   => $granTotal.'-'.$moneda,
            'intercambio' => $detalles,
        ];

        return $this->response($final);
    }

    public function eliminaRegistro_post()
    {
        $data   = $this->post();
        $target = $data['target'];

        $raw      = explode('-', $target);
        $id       = $raw[0];
        $concepto = $raw[1];
        $baseDatos = null;

        if ($raw[1] == 'INT') {
            $baseDatos = 'cc_intercambio';
        } elseif ($raw[1] == 'COMP') {
            $baseDatos = 'cc_compra';
        }

        $idnt = [
            'id'       => $id,
            'concepto' => $concepto,
        ];

        $hecho = $baseDatos !== null
            ? $this->db->table($baseDatos)->where($idnt)->delete()
            : false;

        if ($hecho) {
            $respuesta = [
                'err'     => false,
                'mensaje' => 'Registro eliminado correctamente',
            ];
        } else {
            $respuesta = [
                'err'     => true,
                'mensaje' => 'Error al borrar',
            ];
        }

        return $this->response($respuesta);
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
