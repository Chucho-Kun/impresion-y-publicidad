<?php

if (! function_exists('capitalizar_todo')) {
    function capitalizar_todo($data_cruda)
    {
        return capitalizar_arreglo($data_cruda, [], true);
    }
}

if (! function_exists('capitalizar_arreglo')) {
    function capitalizar_arreglo($data_cruda, $campos_capitalizar = [], $todos = false)
    {
        $data_lista = $data_cruda;

        foreach ($data_cruda as $nombre_campo => $valor_campo) {
            if (in_array($nombre_campo, array_values($campos_capitalizar)) || $todos) {
                $data_lista[$nombre_campo] = is_string($valor_campo) ? strtoupper($valor_campo) : $valor_campo;
            }
        }

        return $data_lista;
    }
}

if (! function_exists('obtener_mes')) {
    function obtener_mes($mes)
    {
        $mes -= 1;

        $meses = [
            'enero',
            'febrero',
            'marzo',
            'abril',
            'mayo',
            'junio',
            'julio',
            'agosto',
            'septiembre',
            'octubre',
            'noviembre',
            'diciembre',
        ];

        return $meses[$mes] ?? null;
    }
}
