<?php

if (! function_exists('unicos')) {
    function unicos($raw)
    {
        $respuesta = null;

        foreach ($raw as $nom) {
            $respuesta = $nom;
        }

        return $respuesta;
    }
}
