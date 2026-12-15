<?php
defined('BASEPATH') OR exit ('Acceso directo no permitido');

class Odm_model extends CI_Model
{
		
	public function IMC_descripcion( $peso , $estatura )
	{
		$estCuadrada = $estatura * $estatura;
        $total = $peso / $estCuadrada;
        $final = number_format((float)$total, 5, '.', '');
        $r = $final * 10000;


        if($r > 0 && $r <= 18.5 ){
            $desc = 'Bajo de Peso';
        }else if($r > 18.5 && $r <= 25 ){
            $desc = 'Peso Normal';
        }else if($r > 25 && $r <= 30 ){
            $desc = 'Sobrepeso';
        }else if($r > 30 && $r <= 40 ){
            $desc = 'Obesidad';
        }else{
            $desc = 'Obesidad Morbida';
        }

        return $r."-".$desc;
	}

	

}