<?php
defined('BASEPATH') OR exit ('Acceso directo no permitido');

require( APPPATH.'/libraries/RestController.php');
require( APPPATH.'/libraries/Format.php');
use chriskacerguis\RestServer\RestController;


class Entregas extends RestController {

	public function __construct(){

		parent::__construct();
		$this->load->database();
		//$this->load->model('Gamero_model');

	}

    public function ordenaRutas_post(){

    	$data = $this->post();

    	$oriLat = $data['oriLat'];
    	$oriLon = $data['oriLon'];
    	$matrix = $data['matrix'];

    	$jsonMatrix = json_decode( $matrix );
    	$arrayDest = '';

    	foreach ($jsonMatrix as $list ) {

    		$seccion = $list->lat.",".$list->lon."|";
    		
    		$arrayDest .= $seccion;

    	}


    	$url = "https://maps.googleapis.com/maps/api/distancematrix/json";
		$data = array(
				"units" => "metric",
				"origins" => $oriLat.",".$oriLon,
				"destinations" => $arrayDest,
		        "mode" => "bicycling",
		        "region"=> "MX",
		        "language" => "es",
		        "key" => "AIzaSyA8QKw0zXdyGoRwdBOTkE3MaPgweZBXOgw"
		        );

		$query_url = sprintf("%s?%s", $url, http_build_query($data));
		$respuesta = file_get_contents($query_url);
		//echo $respuesta;
 		$json = json_decode( $respuesta );
		$ordenables = array();

		$elementos = $json->rows[0]->elements;

		for ($i=0; $i < count( $elementos ) ; $i++) { 
			
			$distancias = $elementos[$i]->distance;
			$kmsRaw = $distancias->text;
			$kms = explode(" ", $kmsRaw);
			$kmsValido = str_replace(",", ".", $kms[0]);

			$respuesta = array("kms" =>floatval( $kmsValido ));
			
			array_push( $ordenables, $respuesta ); 

		}

		asort($ordenables);

		$yaOrdenados = array();

		foreach ($ordenables as $key => $val) {

			$kms = $val['kms'];

			$respuesta = array(

        		'idnt' => $key,
        		'kms' => $kms,
        		'direccion' => $jsonMatrix[$key]->dir, 
        		'coord' => $jsonMatrix[$key]->lat.",".$jsonMatrix[$key]->lon,
        		'total' => $jsonMatrix[$key]->total
        	);

			array_push($yaOrdenados, $respuesta);

		}

   		$this->response( $yaOrdenados );

	}

}
?>