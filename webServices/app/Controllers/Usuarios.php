<?php

namespace App\Controllers;

use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

class Usuarios extends RestController
{
    protected $db;

    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
    {
        parent::initController($request, $response, $logger);
        $this->db = db_connect();
    }

    public function login_post()
    {
        $data = $this->post();
        $usr  = $data['usuario'];

        $resultado = $this->db->table('usuarios')
            ->select('cuenta, misJuegos, busco, estado, municipio, CP, nivel, nombre, avatar, email, mailing')
            ->where('cuenta', $usr)
            ->get();

        $valido = $resultado->getRow();

        if (isset($valido)) {
            $respuesta = [
                'error' => false,
                'info'  => $resultado->getResult(),
            ];
        } else {
            $respuesta = [
                'error' => true,
                'info'  => 'No se encontraron resultados',
            ];
        }

        return $this->response($respuesta);
    }

    public function loginSocial_post()
    {
        $data  = $this->post();
        $email = $data['usuario'];
        $id    = $data['pass'];

        $resultado = $this->db->table('usuarios')
            ->select('cuenta, misJuegos, busco, estado, municipio, CP, nivel, nombre, avatar, email, mailing')
            ->where('social', $id)
            ->get();

        $valido = $resultado->getRow();

        if (isset($valido)) {
            $respuesta = [
                'error' => false,
                'info'  => $resultado->getResult(),
            ];
        } else {
            $respuesta = [
                'error' => true,
                'info'  => 'No se encontraron resultados',
            ];
        }

        return $this->response($respuesta);
    }

    public function actualiza_post()
    {
        $raw = $this->post();

        $legacyFile = dirname(FCPATH).'/actualizaB.php';
        if (file_exists($legacyFile)) {
            include $legacyFile;
        }

        return '';
    }

    public function cuenta_post()
    {
        $raw     = $this->post();
        $usuario = null;
        foreach ($raw as $u) {
            $usuario = $u;
        }

        $query = $this->db->table('usuarios')
            ->select('nombre, avatar, nivel, misJuegos, busco, CP, estado')
            ->where('cuenta', $usuario)
            ->get();

        if ($query->getNumRows() === 0) {
            $respuesta = [
                'error'   => true,
                'mensaje' => 'no existe este usuario',
            ];
            $status = self::HTTP_NOT_FOUND;
        } else {
            $respuesta = [
                'error'     => false,
                'totales'   => $query->getNumRows(),
                'respuesta' => $query->getResult(),
            ];
            $status = self::HTTP_OK;
        }

        return $this->response($respuesta, $status);
    }

    public function busco_post($nom)
    {
        return '';
    }

    public function socialLogin_post()
    {
        $data  = $this->post();
        $email = $data['email'];

        $query = $this->db->table('usuarios')
            ->select('cuenta, nombre, email')
            ->where('email', $email)
            ->get();

        if ($query->getNumRows() === 0) {
            $respuesta = [
                'error'   => true,
                'mensaje' => 'Registrate con los siguientes datos:',
            ];
            $status = self::HTTP_OK;
        } else {
            $respuesta = [
                'error'     => false,
                'respuesta' => $query->getResult(),
            ];
            $status = self::HTTP_OK;
        }

        return $this->response($respuesta, $status);
    }
}
