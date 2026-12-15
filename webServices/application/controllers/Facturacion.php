<?php
defined('BASEPATH') OR exit ('Acceso directo no permitido');

require( APPPATH.'/libraries/RestController.php');
require( APPPATH.'/libraries/Format.php');
use chriskacerguis\RestServer\RestController;

class Facturacion extends RestController {

	public function __construct(){

		parent::__construct();

		$this->load->database();
		$this->load->model( ['Factura','Detalles_factura']);

	}

	public function factura_get( $id_factura ){

		$respuesta = $this->Factura->get_factura( $id_factura ); 

		if($respuesta['err']){
			$this->response( $respuesta, RestController::HTTP_NOT_FOUND );
		}else{
			$this->response( $respuesta );
		}

	}

	public function perfecta_get( $id ){

		$this->load->database();
		$this->db->where( 'factura_id', $id );
		
		$query = $this->db->get( 'facturacion' );

		$generales = $query->row();
		$this->db->reset_query();

		$this->db->where( 'factura_id', $id );
		$query2 = $this->db->get( 'facturacion_detalle' );
		
		$detalles = $query2->result();

		if(isset($generales)){

			$respuesta = array(
				'err' => false,
				'mensaje' => 'Consultado correctamente',
				'generales' => $generales,
				'detalles' => $detalles
			);

			$status = RestController::HTTP_OK;

		}else{

			$respuesta = array(
				'err' => true,
				'mensaje' => 'No existe una factura con el ID: '.$id
			);

			$status = RestController::HTTP_NOT_FOUND;

		}

		$this->response( $respuesta , $status);

	}

}


?>






















































