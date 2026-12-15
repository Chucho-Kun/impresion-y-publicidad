<?php

namespace App\Models;

class Factura
{
    public $factura_id;
    public $cliente_id;
    public $Nombre;
    public $total_pagar;

    protected $db;
    protected $Detalles_factura;

    public function __construct()
    {
        $this->db = db_connect();
        $this->Detalles_factura = new Detalles_factura();
    }

    public function get_factura($id)
    {
        $row = $this->db->table('facturacion')
            ->where('factura_id', $id)
            ->get()
            ->getRow();

        if (isset($row)) {
            return [
                'err'                  => false,
                'mensaje'              => 'Usuario válido en base de datos',
                'tabla_de_facturacion' => $this->Detalles_factura->get_detalles($id),
                'detalles'             => $row,
            ];
        }

        return [
            'err'     => true,
            'mensaje' => 'El id: '.$id.' no se encuentra en la base de datos',
        ];
    }
}
