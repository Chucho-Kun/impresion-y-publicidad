<?php

if (! function_exists('paginar_todo')) {
    function paginar_todo($tabla, $pagina = 1, $por_pagina = 20)
    {
        $db = db_connect();

        if (! isset($por_pagina) || $por_pagina === '' || $por_pagina === null) {
            $por_pagina = 20;
        }

        if (! isset($pagina) || $pagina === '' || $pagina === null) {
            $pagina = 1;
        }

        $cuantos       = $db->table($tabla)->countAll();
        $total_paginas = (int) ceil($cuantos / $por_pagina);

        if ($pagina > $total_paginas) {
            $pagina = $total_paginas;
        }

        $pagina -= 1;
        $desde = $pagina * $por_pagina;

        if ($pagina >= $total_paginas - 1) {
            $pag_siguiente = 1;
        } else {
            $pag_siguiente = $pagina + 2;
        }

        if ($pagina < 1) {
            $pagina_anterior = $total_paginas;
        } else {
            $pagina_anterior = $pagina;
        }

        $query = $db->table($tabla)
            ->select(['nombre', 'id', 'direccion'])
            ->get($por_pagina, $desde);

        return [
            'err'            => false,
            'cuantos'        => $cuantos,
            'total_paginas'  => $total_paginas,
            'pag_anterior'   => $pagina_anterior,
            'pagina_actual'  => ($pagina + 1),
            'pag_siguiente'  => $pag_siguiente,
            $tabla           => $query->getResult(),
        ];
    }
}
