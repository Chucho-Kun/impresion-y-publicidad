<?php

namespace App\Controllers;

use App\Models\Cliente_model;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Config\Services;
use Psr\Log\LoggerInterface;

class Clientes extends RestController
{
    protected $db;
    protected $Cliente_model;

    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
    {
        parent::initController($request, $response, $logger);
        $this->db = db_connect();
        $this->Cliente_model = new Cliente_model();
    }

    public function paginar_get($pagina = null, $por_pagina = null)
    {
        helper('paginacion');

        $respuesta = paginar_todo('clientes', $pagina, $por_pagina);

        return $this->response($respuesta);
    }

    public function cliente_put()
    {
        $data = $this->put();

        $validation = Services::validation();
        $validation->setRules([
            'correo' => ['label' => 'correo electronico', 'rules' => 'required|valid_email'],
            'nombre' => ['label' => 'nombre', 'rules' => 'required|min_length[2]|max_length[255]'],
            'zip'    => ['label' => 'zip', 'rules' => 'required|min_length[2]|max_length[5]'],
        ]);

        if ($validation->run($data)) {
            $cliente = $this->Cliente_model->set_datos($data);

            $respuesta = $cliente->insert();

            if ($respuesta['err']) {
                return $this->response($respuesta, self::HTTP_BAD_REQUEST);
            }

            return $this->response($respuesta);
        }

        $respuesta = [
            'err'     => true,
            'mensaje' => 'Hay errores en el envío de la información',
            'errores' => $validation->getErrors(),
        ];

        return $this->response($respuesta, self::HTTP_BAD_REQUEST);
    }

    public function cliente_get($cliente_id = null)
    {
        if (! isset($cliente_id)) {
            $respuesta = [
                'err'     => true,
                'mensaje' => 'Es necesario el Id del Cliente',
            ];

            return $this->response($respuesta, self::HTTP_BAD_REQUEST);
        }

        $cliente = $this->Cliente_model->get_cliente($cliente_id);

        if (isset($cliente)) {
            $respuesta = [
                'err'     => false,
                'mensaje' => 'Registro cargado correctamente',
                'cliente' => $cliente,
            ];

            return $this->response($respuesta);
        }

        $respuesta = [
            'err'     => true,
            'mensaje' => 'Registro con id '.$cliente_id.' no existe',
            'cliente' => null,
        ];

        return $this->response($respuesta, self::HTTP_NOT_FOUND);
    }

    public function cliente_post($cliente_id = null)
    {
        $data       = $this->post();
        $data['id'] = $cliente_id;

        $validation = Services::validation();
        $validation->setRules([
            'id'     => ['label' => 'cliente id', 'rules' => 'required|integer'],
            'correo' => ['label' => 'correo electronico', 'rules' => 'required|valid_email'],
            'nombre' => ['label' => 'nombre', 'rules' => 'required|min_length[2]|max_length[255]'],
            'zip'    => ['label' => 'zip', 'rules' => 'required|min_length[2]|max_length[5]'],
        ]);

        if ($validation->run($data)) {
            $cliente = $this->Cliente_model->set_datos($data);

            $respuesta = $cliente->update();

            if ($respuesta['err']) {
                return $this->response($respuesta, self::HTTP_BAD_REQUEST);
            }

            return $this->response($respuesta);
        }

        $respuesta = [
            'err'     => true,
            'mensaje' => 'Hay errores en el envío de la información',
            'errores' => $validation->getErrors(),
        ];

        return $this->response($respuesta, self::HTTP_BAD_REQUEST);
    }

    public function cliente_delete($cliente_id = null)
    {
        $respuesta = $this->Cliente_model->delete($cliente_id);

        return $this->response($respuesta);
    }
}
