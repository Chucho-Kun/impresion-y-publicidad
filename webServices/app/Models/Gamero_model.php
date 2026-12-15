<?php

namespace App\Models;

class Gamero_model
{
    public function filtro_consola($nom, $lista)
    {
        $filtrado = [];

        for ($i = 0; $i < count($lista); $i++) {
            if ($lista[$i] !== '') {
                $nin = explode('-', $lista[$i]);
                if ($nin[0] == $nom) {
                    array_push($filtrado, $lista[$i]);
                }
            }
        }

        return $filtrado;
    }

    public function num_consola($num)
    {
        $consola = '';

        if ($num == 'NS') {
            $consola = 'nintendoswitch';
        } elseif ($num == 'XBO') {
            $consola = 'xboxone';
        } elseif ($num == 'PS4') {
            $consola = 'playstation4';
        }

        return $consola;
    }

    public function formato($num)
    {
        return $num == 'NS' ? '.jpg' : '.png';
    }

    public function stock_cnt($enStock, $buscando)
    {
        $cnt = 0;
        foreach ($enStock as $key) {
            $primero = explode(',', $key->stock);

            for ($i = 0; $i < count($primero); $i++) {
                if ($primero[$i] == $buscando) {
                    $cnt++;
                }
            }
        }

        return $cnt;
    }

    public function precio_final($tipo, $stock, $porcentaje)
    {
        $precio = false;

        if ($tipo == 'oro') {
            if ($porcentaje < 50) {
                $precio = '$700';
            }
        } elseif ($tipo == 'plata') {
            if ($porcentaje < 33) {
                $precio = '$300';
            }
        } elseif ($tipo == 'cobre') {
            if ($porcentaje < 25) {
                $precio = '$100';
            }
        }

        return $precio;
    }

    public function precio_Sucursal($categoria, $caja = true)
    {
        $precio = '';

        if ($caja) {
            if ($categoria == 'oro') {
                $precio = '$800';
            } elseif ($categoria == 'plata') {
                $precio = '$400';
            } elseif ($categoria == 'cobre') {
                $precio = '$200';
            }
        } else {
            if ($categoria == 'oro') {
                $precio = '$700';
            } elseif ($categoria == 'plata') {
                $precio = '$300';
            } elseif ($categoria == 'cobre') {
                $precio = '$100';
            }
        }

        return $precio;
    }

    public function porConsola($array, $consola)
    {
        $filtrados = [];

        foreach ($array as $a) {
            $cn = explode('-', $a);

            if ($cn[0] == $consola) {
                array_push($filtrados, $a);
            }
        }

        return $filtrados;
    }

    public function repetidos($enStock, $buscando)
    {
        $cnt = 0;
        $primero = explode(',', $enStock);

        for ($i = 0; $i < count($primero); $i++) {
            if ($primero[$i] == $buscando) {
                $cnt++;
            }
        }

        return $cnt;
    }

    public function unicos($unicos)
    {
        $unicos    = array_unique($unicos);
        $filtrados = [];

        foreach ($unicos as $uniq) {
            $respuesta = ['estado' => $uniq];
            array_push($filtrados, $respuesta);
        }

        return $filtrados;
    }

    public function nom_url($nom)
    {
        $arr     = explode('-', $nom);
        $consola = $this->num_consola($arr[0]);
        $formato = $this->formato($arr[0]);

        return '../portadas/'.$consola.'/'.$arr[1].$formato;
    }

    public function detallesSuc($estado, $data)
    {
        $paquete = [];

        if (is_object($data) && method_exists($data, 'getResult')) {
            $data = $data->getResult();
        }

        foreach ($data as $d) {
            if ($d->estado == $estado) {
                $info = [
                    'nombre' => $d->nombre,
                    'idnt'   => $d->idnt,
                ];

                array_push($paquete, $info);
            }
        }

        return $paquete;
    }

    public function suma_canasta($raw)
    {
        $sumables = [];

        for ($i = 0; $i < count($raw); $i++) {
            $base = explode('-', (string) $raw[$i]);
            array_push($sumables, intval($base[0]));
        }

        return array_sum($sumables);
    }

    public function total($tipo)
    {
        $resp = 0;

        switch ($tipo) {
            case 'oro_oro':
                $resp = 100;
                break;
            case 'oro_plata':
                $resp = 50;
                break;
            case 'oro_cobre':
                $resp = 10;
                break;
            case 'plata_oro':
                $resp = 150;
                break;
            case 'plata_plata':
                $resp = 100;
                break;
            case 'plata_cobre':
                $resp = 50;
                break;
            case 'cobre_oro':
                $resp = 600;
                break;
            case 'cobre_plata':
                $resp = 150;
                break;
            case 'cobre_cobre':
                $resp = 80;
                break;
        }

        return $resp;
    }
}
