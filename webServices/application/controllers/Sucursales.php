<?php
defined('BASEPATH') OR exit ('Acceso directo no permitido');

require( APPPATH.'/libraries/RestController.php');
require( APPPATH.'/libraries/Format.php');
use chriskacerguis\RestServer\RestController;


class Sucursales extends RestController {

	public function __construct(){

		parent::__construct();
		$this->load->database();
		$this->load->model('Gamero_model');

	}

    public function datos_post(){

		$query = $this->post();

		$suc = $query["sucursal"];

		$this->db->select( 'nombre , stock , estado , municipio , cp' );
		$this->db->from( 'sucursales' );
		$this->db->where( 'idnt' , $suc );

		$raw = $this->db->get();

		$this->response( $raw->result() );
	
	}

	public function tipos_post(){

		$raw = $this->post();
		$stockRaw = $raw["lista"];
		$o = $raw["nomUsuario"];

		$con = $raw["consola"];
		$consola  = $this->Gamero_model->num_consola( $con );

		$lista = explode( "," , $stockRaw );

		$this->db->select( 'ID , Tipo, Desarrolladora , Nombre' );
		$this->db->from( $consola );
		$query = $this->db->get();
		$matrix = [];

		///tipo de nom origen
		$origen = explode( "-", $o);
		$tipoOrigen;

		foreach ( $query->result() as $ori ) {
			if( $origen[1] == $ori->ID ){
				$tipoOrigen = $ori->Tipo;
			}
		}

		foreach ( $lista as $list ) {

			foreach ( $query->result() as $key ) {

				if( $list == $key->ID ){

						$respuesta = array(

							'consola' => $consola,
							'num' => $con."-".$list,
							'id' => $list,
							'tipo' => $key->Tipo,
							'desarrolladora' => $key->Desarrolladora,
							'nombre' => $key->Nombre,
							'tipoOrigen' => $tipoOrigen

						);

						array_push( $matrix , $respuesta );

				}		

			}

		}

		$this->response( $matrix );

	}

	public function precios_post(){

		$raw = $this->post();

		$tipo = $raw["sucursal"]."_".$raw["cliente"];
		$base = $raw["base"];

		$precioBase = $this->Precios_model->baseCalculo( $base , $tipo );
		$PI = $this->Precios_model->PI( $raw["sucursal"] );
		$granTotal = $precioBase + $PI;

		$respuesta = array(

			'intercambio' => "$".$precioBase,
			'adicional' => "$".$PI,
			'granTotal' => "$".$granTotal 

		);

		$this->response( $respuesta );

	}

}














































?>