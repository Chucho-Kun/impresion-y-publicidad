<?php

namespace App\Controllers;

use App\Models\Detalles_factura;
use App\Models\Factura;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

class Facturacion extends RestController
{
    protected $db;
    protected $Factura;
    protected $Detalles_factura;

    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
    {
        parent::initController($request, $response, $logger);
        $this->db = db_connect();
        $this->Factura = new Factura();
        $this->Detalles_factura = new Detalles_factura();
    }

    public function factura_get($id_factura)
    {
        $respuesta = $this->Factura->get_factura($id_factura);

        if ($respuesta['err']) {
            return $this->response($respuesta, self::HTTP_NOT_FOUND);
        }

        return $this->response($respuesta);
    }

    public function perfecta_get($id)
    {
        $generales = $this->db->table('facturacion')
            ->where('factura_id', $id)
            ->get()
            ->getRow();

        $detalles = $this->db->table('facturacion_detalle')
            ->where('factura_id', $id)
            ->get()
            ->getResult();

        if (isset($generales)) {
            $respuesta = [
                'err'       => false,
                'mensaje'   => 'Consultado correctamente',
                'generales' => $generales,
                'detalles'  => $detalles,
            ];
            $status = self::HTTP_OK;
        } else {
            $respuesta = [
                'err'     => true,
                'mensaje' => 'No existe una factura con el ID: '.$id,
            ];
            $status = self::HTTP_NOT_FOUND;
        }

        return $this->response($respuesta, $status);
    }
}
