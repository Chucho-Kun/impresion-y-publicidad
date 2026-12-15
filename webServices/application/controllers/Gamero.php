<?php
defined('BASEPATH') OR exit ('Acceso directo no permitido');

require( APPPATH.'/libraries/RestController.php');
require( APPPATH.'/libraries/Format.php');
use chriskacerguis\RestServer\RestController;


class Gamero extends RestController {

	public function __construct(){

		parent::__construct();
		$this->load->database();
		$this->load->model('Gamero_model');

	}

    public function data_get( $consola ){

		$query = $this->db->get( $consola );

		foreach( $query->result() as $row ){
			echo  $row->ID . " - " .$row->Nombre . '<br/>' ;
		}

		
		
		//echo json_encode( $query->result() );

		//$this->response( $query->result() );


		//$id = $this->get();
		//$this->db->where( 'id', $id );

		//$this->load->helper('gamero');

		/*$respuesta = array(
			'id' => 9,
			'nom' => 'NS-9',
			'nombre' => 'VOEZ',
			'tipo' => 'plata',
			'desarrolladora' => 'nintendo',
			'upc' => '883929580224',
			'categoria' => 'Puzzles'
		);*/

		//$this->response( $respuesta );        
        

	}

	public function listaCompleta_get( $tabla ){

		$query = $this->db->get( $tabla );
			$respuesta = array(
				'error' => false,
				'mensaje' => 'Datos encontrados',
				'totales' => $query->num_rows(),
				'respuesta' => $query->result()
			); 
		$this->response( $respuesta );
	}

	public function agregaRegistro_post(){

		$d = $this->post();	

		$nombre_consola = $this->Gamero_model->num_consola( $d["nom"] );

		$ultimoId = $this->db->query( 'SELECT MAX(ID) AS id FROM '.$nombre_consola );

		$raw = $ultimoId->result();
		
		$cnt = intval( $raw[0]->id ); //"135"
		$cnt++;

		$array = array(

			'ID' => $cnt,
			'Nombre' => $d["nombre"],
			'Tipo' => $d["tipo"],
			'Desarrolladora' => $d["desarrolladora"],
			'UPC' => $d["upc"],
			'Categoria' => $d["categoria"],
			'Revision' => 'revisar'

		);

		$r = $this->db->insert( $nombre_consola , $array );

		if( $r == "1" ){

			$respuesta = array(

				'id' => strval( $cnt ),
				'result' => true,
				'consola' => $nombre_consola

			);

		}else{

			$respuesta = array(

				'id' => 'X',
				'result' => false,
				'consola' => false

			);

		}

		$this->response( $respuesta );

	}

}

?>








































