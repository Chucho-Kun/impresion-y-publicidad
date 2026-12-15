<?php

namespace App\Controllers;

use App\Models\Gamero_model;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

class Monitoreo extends RestController
{
    protected $db;
    protected $Gamero_model;

    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
    {
        parent::initController($request, $response, $logger);
        $this->db = db_connect();
        $this->Gamero_model = new Gamero_model();
    }

    public function buscador_post()
    {
        $data    = $this->post();
        $nom     = $data['nom'];
        $consola = $this->Gamero_model->num_consola($nom);

        $resultado = $this->db->table($consola)
            ->select('Nombre, ID')
            ->get();

        $respuesta = '';
        foreach ($resultado->getResult() as $inf) {
            $respuesta .= '<option value='.$inf->ID.'>'.$inf->Nombre.'</option>';
        }

        return $respuesta;
    }

    public function clienteBusca_post()
    {
        $data   = $this->post();
        $estado = $data['estado'];
        $nom    = $data['nom'];

        $resultado = $this->db->table('usuarios')
            ->select('busco')
            ->where('estado', $estado)
            ->get();

        $listBuscando = [];

        foreach ($resultado->getResult() as $bus) {
            $raw        = $bus->busco;
            $elementos  = explode(',', $raw);

            for ($i = 0; $i < count($elementos); $i++) {
                array_push($listBuscando, $elementos[$i]);
            }
        }

        $selectos = $this->Gamero_model->filtro_consola($nom, $listBuscando);
        $consola  = $this->Gamero_model->num_consola($nom);

        $enStock = $this->db->table('sucursales')
            ->select('stock')
            ->where('estado', 'CDMX')
            ->get()
            ->getResult();

        $raw_tipos = $this->db->table($consola)
            ->select('ID, Tipo, Nombre')
            ->get()
            ->getResult();

        $unicos   = array_unique($selectos);
        $respuesta = [];

        foreach ($unicos as $unic) {
            $cnt = 0;
            foreach ($selectos as $g) {
                if ($unic == $g) {
                    $cnt++;
                }
            }

            $array_nom = explode('-', $unic);
            $id_nom    = $array_nom[1];

            foreach ($raw_tipos as $tipos) {
                if ($tipos->ID == $id_nom) {
                    if (intval($cnt) >= 4) {
                        $stock      = $this->Gamero_model->stock_cnt($enStock, $unic);
                        $porcentaje = round(($stock * 100) / intval($cnt));

                        $dato = [
                            'titulo'       => $unic,
                            'tipo'         => $tipos->Tipo,
                            'nombre'       => $tipos->Nombre,
                            'interesados'  => intval($cnt),
                            'stock'        => $stock,
                            'porcentaje'   => $porcentaje,
                            'precio'       => $this->Gamero_model->precio_final($tipos->Tipo, $stock, $porcentaje),
                        ];

                        array_push($respuesta, $dato);
                    }
                }
            }
        }

        if (count($respuesta) == 0) {
            return $this->response(['error' => true, 'mensaje' => 'En este momento no hay opciones']);
        }

        return $this->response($respuesta);
    }

    public function venta_post()
    {
        $data = $this->post();

        $consola = $data['nom'];
        $estado  = $data['estado'];

        $sucursal = ($data['sucursal'] == '') ? true : $data['sucursal'];

        $resultado = $this->db->table('sucursales')
            ->select('stock, sinCaja , estado , idnt')
            ->where('estado', $estado)
            ->get();

        $listUnicos = [];
        $sinCajaA   = [];
        $nombre_con = $this->Gamero_model->num_consola($consola);

        foreach ($resultado->getResult() as $inf) {
            if ($inf->idnt == $sucursal) {
                $suc  = $inf->stock;
                $nom  = explode(',', $suc);
                $nom2 = $this->Gamero_model->porConsola($nom, $consola);

                for ($i = 0; $i < count($nom2); $i++) {
                    array_push($listUnicos, $nom2[$i]);
                }

                // SOLO CARTUCHO
                $sucB  = $inf->sinCaja;
                $nomB  = explode(',', $sucB);
                $nom2B = $this->Gamero_model->porConsola($nomB, $consola);

                for ($i = 0; $i < count($nom2B); $i++) {
                    array_push($sinCajaA, $nom2B[$i]);
                }
            }
        }

        $raw_tipos = $this->db->table($nombre_con)
            ->select('ID, Tipo, Nombre , Categoria')
            ->get()
            ->getResult();

        $unicos    = array_unique($listUnicos);
        $sinCajaB  = array_unique($sinCajaA);
        $respuesta = [];

        foreach ($unicos as $k) {
            $array_nom = explode('-', $k);
            $id_nom    = $array_nom[1];

            foreach ($raw_tipos as $tipos) {
                if ($tipos->ID == $id_nom) {
                    $dato = [
                        'estado'    => $estado,
                        'categoria' => $tipos->Categoria,
                        'titulo'    => $k,
                        'nombre'    => $tipos->Nombre,
                        'catego'    => $tipos->Tipo,
                        'precio'    => $this->Gamero_model->precio_Sucursal($tipos->Tipo),
                        'caja'      => true,
                    ];
                    array_push($respuesta, $dato);
                }
            }
        }

        // SOLO CARTUCHO
        foreach ($sinCajaB as $sk) {
            $array_nom = explode('-', $sk);
            $id_nom    = $array_nom[1];

            foreach ($raw_tipos as $tipos) {
                if ($tipos->ID == $id_nom) {
                    $dato = [
                        'estado' => $estado,
                        'titulo' => $sk,
                        'nombre' => $tipos->Nombre,
                        'catego' => $tipos->Tipo,
                        'precio' => $this->Gamero_model->precio_Sucursal($tipos->Tipo, false),
                        'caja'   => false,
                    ];
                    array_push($respuesta, $dato);
                }
            }
        }

        return $this->response($respuesta);
    }

    public function ventaB_post()
    {
        $data = $this->post();

        $estado  = $data['estado'];
        $nom     = $data['nom'];
        $modoRaw = $data['caja'];

        $modo = ($modoRaw == 'true') ? 'stock' : 'sinCaja';

        $sucursales = $this->db->table('sucursales')
            ->select($modo.', nombre, direccion, municipio, estado, colonia, CP, mapa')
            ->where('estado', $estado)
            ->get();

        $final = [];

        foreach ($sucursales->getResult() as $inf) {
            $peticion = ($modoRaw == 'true') ? $inf->stock : $inf->sinCaja;

            $conCaja = $this->Gamero_model->repetidos($peticion, $nom);

            if ($conCaja > 0) {
                $respuesta = [
                    'nombre'      => $inf->nombre,
                    'direccion'   => $inf->direccion,
                    'municipio'   => $inf->municipio,
                    'estado'      => $inf->estado,
                    'colonia'     => $inf->colonia,
                    'cp'          => $inf->CP,
                    'disponible'  => $conCaja,
                    'url'         => $inf->mapa,
                ];

                array_push($final, $respuesta);
            }
        }

        if ($final !== []) {
            return $this->response($final);
        }

        $respuesta = [
            'error'   => true,
            'mensaje' => 'Titulo ya no disponible',
        ];

        return $this->response($respuesta);
    }

    public function estadoSuc_get()
    {
        $sucursalesRaw = $this->db->table('sucursales')
            ->select('estado , idnt , nombre')
            ->get();

        $rows = $sucursalesRaw->getResult();

        $unicosRaw = [];
        foreach ($rows as $inf) {
            array_push($unicosRaw, $inf->estado);
        }

        $unicos     = array_unique($unicosRaw);
        $terminados = [];

        foreach ($unicos as $uniq) {
            $respuesta = [
                'estado'     => $uniq,
                'sucursales' => $this->Gamero_model->detallesSuc($uniq, $sucursalesRaw),
            ];

            array_push($terminados, $respuesta);
        }

        return $this->response($terminados);
    }

    public function upc_post()
    {
        $upc_data = $this->post();
        $upc      = $upc_data['upc'];
        $nom      = $upc_data['nom'];

        $nombre_con = $this->Gamero_model->num_consola($nom);

        $game_data = $this->db->table($nombre_con)
            ->select('ID, Nombre, Tipo, Desarrolladora, UPC, Categoria')
            ->get();

        $cnt = 0;
        $respuesta = null;

        foreach ($game_data->getResult() as $inf) {
            $upc_raw   = $inf->UPC;
            $upc_array = explode(',', $upc_raw);

            for ($i = 0; $i < count($upc_array); $i++) {
                if ($upc_array[$i] == $upc) {
                    $nom_ = $nom.'-'.$inf->ID;
                    $url  = $this->Gamero_model->nom_url($nom_);

                    $respuesta = [
                        'error'          => false,
                        'upc'            => $upc_array[$i],
                        'nombre'         => $inf->Nombre,
                        'nom'            => $nom_,
                        'tipo'           => $inf->Tipo,
                        'desarrolladora' => $inf->Desarrolladora,
                        'categoria'      => $inf->Categoria,
                        'url'            => $url,
                    ];

                    $cnt++;
                }
            }
        }

        if ($cnt == 0) {
            $respuesta = [
                'error'   => true,
                'mensaje' => 'No se encontró el código',
                'upc'     => $upc,
                'nom'     => $nom,
            ];
        }

        return $this->response($respuesta);
    }

    public function upc_put()
    {
        $upc_data = $this->put();
        $upc      = $upc_data['upc'];
        $nom      = $upc_data['nom'];
        $id       = $upc_data['id'];

        $nombre_con = $this->Gamero_model->num_consola($nom);

        $upcRows = $this->db->table($nombre_con)
            ->select('UPC')
            ->where('ID', $id)
            ->get()
            ->getResult();

        $upc_DB = $upcRows[0]->UPC ?? '';

        if ($upc_DB == '') {
            $nuevo_upc = $upc;
        } else {
            $repetidos = $this->Gamero_model->repetidos($upc_DB, $upc);

            if ($repetidos > 0) {
                $respuesta = [
                    'error'   => true,
                    'mensaje' => 'Este código ya está registrado',
                ];

                return $this->response($respuesta);
            }

            $nuevo_upc = $upc_DB.','.$upc;
        }

        $escrito = $this->db->table('nintendoswitch')
            ->where('ID', $id)
            ->update(['UPC' => $nuevo_upc]);

        if ($escrito) {
            $respuesta = [
                'error'   => false,
                'mensaje' => 'código guardado con éxito',
            ];
        } else {
            $respuesta = [
                'error'   => true,
                'mensaje' => 'Hubo un error y no se pudo agregar la informacion',
            ];
        }

        return $this->response($respuesta);
    }

    public function guardaEntrega_post()
    {
        $inf = $this->post();

        $array = [
            'datosA' => $inf['datosA'],
            'datosB' => $inf['datosB'],
            'datosC' => $inf['datosC'],
            'datosD' => $inf['datosD'],
            'status' => 'ESPERANDO',
        ];

        $r = $this->db->table('ticket')->insert($array);

        if ($r == '1') {
            $respuesta = [
                'error'   => false,
                'mensaje' => 'Su petición fue enviada exitosamente, en breve será notificado de la ubicación de nuestro repartidor cuando salga a realizar la entregar',
            ];
        } else {
            $respuesta = [
                'error'   => true,
                'mensaje' => 'Ocurrio un error en su petición, favor de intentarlo de nuevo',
            ];
        }

        return $this->response($respuesta);
    }

    public function entregas_get()
    {
        $resultado = $this->db->table('ticket')
            ->where('status', 'ESPERANDO')
            ->get();

        return $this->response($resultado->getResult());
    }
}
