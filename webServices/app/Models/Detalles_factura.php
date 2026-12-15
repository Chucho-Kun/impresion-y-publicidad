<?php

namespace App\Models;

class Detalles_factura
{
    public $detalle_id;
    public $factura_id;
    public $producto_id;
    public $producto;
    public $precio_unitario;
    public $cantidad;

    protected $db;

    public function __construct()
    {
        $this->db = db_connect();
    }

    public function get_detalles($id)
    {
        $query = $this->db->table('facturacion_detalle')
            ->where('factura_id', $id)
            ->get();

        if ($query) {
            return ['detalles' => $query->getResult()];
        }

        return [
            'err'     => true,
            'mensaje' => 'El id: '.$id.' no tiene detalles de Facturación',
        ];
    }
}
