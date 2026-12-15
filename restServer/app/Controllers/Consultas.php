<?php

namespace App\Controllers;

use App\Models\Odm_model;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

class Consultas extends RestController
{
    protected $db;
    protected $Odm_model;

    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
    {
        parent::initController($request, $response, $logger);
        $this->db = db_connect();
        $this->Odm_model = new Odm_model();
    }

    public function saludo_get()
    {
        return 'ENTRADA CORRECTA';
    }

    public function todos_get()
    {
        $datos = $this->db->table('servicios')
            ->get()
            ->getResult();

        return $this->response($datos);
    }

    public function categorias_get()
    {
        $raw = $this->db->table('servicios')
            ->select('categoria')
            ->get();

        $arrayRaw = [];

        foreach ($raw->getResult() as $r) {
            $arrayRaw[] = $r->categoria;
        }

        $final = array_unique($arrayRaw);

        return implode(',', $final);
    }

    public function registro_post()
    {
        $d = $this->post();

        $peso     = intval($d['peso']);
        $estatura = intval($d['estatura']);

        $imcRaw = $this->Odm_model->IMC_descripcion($peso, $estatura);
        $imc    = explode('-', $imcRaw);

        $array = [
            'empresa'      => $d['empresa'],
            'clave'        => $d['clave'],
            'base'         => $d['base'],
            'nombre'       => $d['nombre'],
            'telefonoCasa' => $d['telefonoCasa'],
            'celular'      => $d['celular'],
            'area'         => $d['area'],
            'puesto'       => $d['puesto'],
            'correo'       => $d['correo'],
            'transporte'   => $d['transporte'],
            'fumador'      => $d['fumador'],
            'edad'         => $d['edad'],
            'estatura'     => $estatura,
            'peso'         => $peso,
            'IMC'          => $imc[0],
            'IMCtext'      => $imc[1],
            'test1'        => $d['test1'],
            'enfermedades' => $d['enfermedades'],
            'ejercicio'    => $d['ejercicio'],
            'semaforo'     => $d['semaforo'],
            'historial'    => $d['clave'],
        ];

        $r = $this->db->table('datosPersonales')->insert($array);

        if ($r == '1') {
            $respuesta = [
                'error'   => false,
                'mensaje' => 'El registro fue realizado correctamente',
            ];
        } else {
            $respuesta = [
                'error'   => true,
                'mensaje' => 'Ocurrio un error en el registro, favor de intentarlo de nuevo',
            ];
        }

        return $this->response($respuesta);
    }

    public function buscador_post()
    {
        $inf   = $this->post();
        $clave = $inf['clave'];

        $datos = $this->db->table('datosPersonales')
            ->where('clave', $clave)
            ->get()
            ->getResult();

        return $this->response($datos);
    }

    public function guardaHistorial_post()
    {
        $h = $this->post();

        $array = [
            'clave'       => $h['clave'],
            'nombreMes'   => $h['nombreMes'],
            'dia'         => $h['dia'],
            'nombreDia'   => $h['nombreDia'],
            'hora'        => $h['hora'],
            'descripcion' => $h['descripcion'],
            'adjuntos'    => $h['adjuntos'],
        ];

        $r = $this->db->table('historial')->insert($array);

        if ($r == '1') {
            $respuesta = [
                'error'   => false,
                'mensaje' => 'La información se subio correctamente a su historial',
            ];
        } else {
            $respuesta = [
                'error'   => true,
                'mensaje' => 'Ocurrio un error al subir la información, favor de intentar de nuevo',
            ];
        }

        return $this->response($respuesta);
    }

    public function leeHistorial_post()
    {
        $inf = $this->post();
        $id  = $inf['id'];

        $historial = $this->db->table('historial')
            ->where('clave', $id)
            ->get()
            ->getResult();

        return $this->response($historial);
    }
}
