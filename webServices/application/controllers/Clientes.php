<?php
defined('BASEPATH') OR exit ('Acceso directo no permitido');

require( APPPATH.'/libraries/RestController.php');
require( APPPATH.'/libraries/Format.php');
use chriskacerguis\RestServer\RestController;

class Clientes extends RestController {

	/*public function index_get()
	{

		$this->load->helper('utilidades');

		$data = array(
			'nombre' => 'fernando lopez' , 
			'contacto' => 'melissa flores',
			'direccion' => 'residencia de los lopez'
		);
	
		//$data['nombre'] = strtoupper($data['nombre']);
		//$data['contacto'] = strtoupper($data['contacto']);

		$campos_capitalizar = array('nombre','contacto');
		$data = capitalizar_arreglo( $data , $campos_capitalizar );
		
		echo json_encode($data);

	}*/

	public function __construct(){

		parent::__construct();

		$this->load->database();
		$this->load->model('Cliente_model');

	}


	public function paginar_get(){

		$this->load->helper('paginacion');

		$pagina     = $this->uri->segment(3);
		$por_pagina = $this->uri->segment(4);

		//$campos = array( 'id');

		$respuesta = paginar_todo( 'clientes' , $pagina, $por_pagina );

		$this->response( $respuesta );

	}
	

	public function cliente_put(){

		$data = $this->put();

		$this->load->library('form_validation');

		$this->form_validation->set_data( $data );

		/*$this->form_validation->set_rules('correo','correo electronico','required|valid_email');
		$this->form_validation->set_rules('nombre','nombre','required|min_length[3]');*/

		if( $this->form_validation->run('cliente_put') ){ // TODO BIEN : TRUE     SI ALGO FALLA : FALSE			

			$cliente = $this->Cliente_model->set_datos( $data );

			$respuesta = $cliente->insert();

			if( $respuesta['err'] ){

				$this->response( $respuesta, RestController::HTTP_BAD_REQUEST );

			}else{

				$this->response( $respuesta );

			} 

		}else{

			$respuesta = array(
				'err' => TRUE,
				'mensaje' => 'Hay errores en el envío de la información',
				'errores' => $this->form_validation->get_errores_arreglo()
				);

			$this->response( $respuesta, RestController::HTTP_BAD_REQUEST );

		}


	}


	public function cliente_get(){

		$cliente_id = $this->uri->segment(3);

		if(!isset( $cliente_id )){

			$respuesta = array(
				'err' => true,
				'mensaje' => "Es necesario el Id del Cliente"
			);

			$this->response( $respuesta , RestController::HTTP_BAD_REQUEST );

			return;
		}

		$cliente = $this->Cliente_model->get_cliente( $cliente_id );


		if( isset( $cliente) ){

			/*unset( $cliente->telefono1 );
			unset( $cliente->telefono2 );
			unset( $cliente->correo );
			unset( $cliente->pais );*/

			$respuesta = array(
				'err' => false,
				'mensaje' => 'Registro cargado correctamente',
				'cliente' => $cliente
			);

			$this->response( $respuesta );

		}else{

			$respuesta = array(
				'err' => true,
				'mensaje' => 'Registro con id '.$cliente_id.' no existe',
				'cliente' => null
			);

			$this->response( $respuesta , RestController::HTTP_NOT_FOUND );
		}

			$this->response( $cliente );

	}



	public function cliente_post()
	{

		$cliente_id = $this->uri->segment(3);

		$data = $this->post();
		$data['id'] = $cliente_id;

		$this->load->library('form_validation');

		$this->form_validation->set_data( $data );




		if( $this->form_validation->run('cliente_post') ){ // TODO BIEN : TRUE     SI ALGO FALLA : FALSE			

			$cliente = $this->Cliente_model->set_datos( $data );

			$respuesta = $cliente->update();



			if( $respuesta['err'] ){

				$this->response( $respuesta, RestController::HTTP_BAD_REQUEST );

			}else{

				$this->response( $respuesta );

			} 

		}else{

			$respuesta = array(
				'err' => TRUE,
				'mensaje' => 'Hay errores en el envío de la información',
				'errores' => $this->form_validation->get_errores_arreglo()
				);

			$this->response( $respuesta, RestController::HTTP_BAD_REQUEST );

		}


	}


	public function cliente_delete(){

		$cliente_id = $this->uri->segment(3);
		$respuesta = $this->Cliente_model->delete( $cliente_id );

		$this->response( $respuesta );
	}



}


?>










































