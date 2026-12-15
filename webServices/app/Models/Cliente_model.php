<?php

namespace App\Models;

class Cliente_model
{
    public $id;
    public $nombre;
    public $activo;
    public $correo;
    public $zip;
    public $telefono1;
    public $telefono2;
    public $pais;
    public $direccion;

    protected $db;

    public function __construct()
    {
        $this->db = db_connect();
    }

    public function get_cliente($id)
    {
        $query = $this->db->table('clientes')
            ->where(['id' => $id, 'status' => 'activo'])
            ->get();

        $row = $query->getRow();

        if (isset($row)) {
            $row->id     = intval($row->id);
            $row->activo = intval($row->activo);
        }

        return $row;
    }

    public function set_datos($data_cruda)
    {
        foreach ($data_cruda as $nombre_campo => $valor_campo) {
            if (property_exists($this, $nombre_campo)) {
                $this->$nombre_campo = $valor_campo;
            }
        }

        if ($this->activo == null) {
            $this->activo = 1;
        }

        $this->nombre = strtoupper((string) $this->nombre);

        return $this;
    }

    public function insert()
    {
        $cliente_correo = $this->db->table('clientes')
            ->where('correo', $this->correo)
            ->get()
            ->getRow();

        if (isset($cliente_correo)) {
            return [
                'err'     => true,
                'mensaje' => 'El correo electronico ya está registrado',
            ];
        }

        $data = $this->toDatabaseArray();

        $hecho = $this->db->table('clientes')->insert($data);

        if ($hecho) {
            return [
                'err'        => false,
                'mensaje'    => 'Registro insertado correctamente',
                'cliente_id' => $this->db->insertID(),
            ];
        }

        $error = $this->db->error();

        return [
            'err'       => true,
            'mensaje'   => 'Error al insertar',
            'error'     => $error['message'] ?? '',
            'error_num' => $error['code'] ?? 0,
        ];
    }

    public function update()
    {
        $cliente_correo = $this->db->table('clientes')
            ->where('correo', $this->correo)
            ->where('id !=', $this->id)
            ->get()
            ->getRow();

        if (isset($cliente_correo)) {
            return [
                'err'     => true,
                'mensaje' => 'El correo electronico ya está registrado por otro usuario',
            ];
        }

        $hecho = $this->db->table('clientes')
            ->where('id', $this->id)
            ->update($this->toDatabaseArray());

        if ($hecho) {
            return [
                'err'        => false,
                'mensaje'    => 'Registro actualizado correctamente',
                'cliente_id' => $this->id,
            ];
        }

        $error = $this->db->error();

        return [
            'err'       => true,
            'mensaje'   => 'Error al actualizar',
            'error'     => $error['message'] ?? '',
            'error_num' => $error['code'] ?? 0,
        ];
    }

    public function delete($cliente_id)
    {
        $hecho = $this->db->table('clientes')
            ->where('id', $cliente_id)
            ->update(['status' => 'borrado']);

        if ($hecho) {
            return [
                'err'        => false,
                'mensaje'    => 'Registro eliminado correctamente',
                'cliente_id' => $this->id,
            ];
        }

        $error = $this->db->error();

        return [
            'err'       => true,
            'mensaje'   => 'Error al borrar',
            'error'     => $error['message'] ?? '',
            'error_num' => $error['code'] ?? 0,
        ];
    }

    private function toDatabaseArray(): array
    {
        $data = [
            'nombre'    => $this->nombre,
            'activo'    => $this->activo,
            'correo'    => $this->correo,
            'zip'       => $this->zip,
            'telefono1' => $this->telefono1,
            'telefono2' => $this->telefono2,
            'pais'      => $this->pais,
            'direccion' => $this->direccion,
        ];

        if (! empty($this->id)) {
            $data['id'] = $this->id;
        }

        return $data;
    }
}
