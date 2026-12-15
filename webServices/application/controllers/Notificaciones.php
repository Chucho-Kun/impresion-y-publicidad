<?php
defined('BASEPATH') OR exit ('Acceso directo no permitido');

require( APPPATH.'/libraries/RestController.php');
require( APPPATH.'/libraries/Format.php');
use chriskacerguis\RestServer\RestController;


class Notificaciones extends RestController {

	public function __construct(){

		parent::__construct();
		$this->load->database();

	}

	public function help_get(){
		/*
			$query = $this->db->get( $tabla );
				$respuesta = array(
					'error' => false,
					'mensaje' => 'Datos encontrados',
					'totales' => $query->num_rows(),
					'respuesta' => $query->result()
				); 
			$this->response( $respuesta );*/

			echo "yo podria salvarte papa";
	}

}

?>