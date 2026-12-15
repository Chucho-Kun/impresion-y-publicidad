<?php
defined('BASEPATH') OR exit ('Acceso directo no permitido');

class Blog extends CI_Controller{
	public function index()
	{
		echo "Hello World";
	}

	public function comentarios($id)
	{

		if(!is_numeric($id)){
			$respuesta = array('err'=> true, 'mensaje' => 'El id tiene que ser numerico');
			echo json_encode($respuesta);

			return;
		}

		$comentarios = array (

			array('id'=> 1, 'mensaje' => 'Mi comentario primero.'),
			array('id'=> 2, 'mensaje' => 'Mi comentario segundo.'),
			array('id'=> 3, 'mensaje' => 'Mi comentario tercero.'),
			array('id'=> 4, 'mensaje' => 'Mi comentario cuarto.'),
			array('id'=> 5, 'mensaje' => 'Mi comentario quinto.'),

		);


		if($id >=  count($comentarios) OR $id < 0 ){
			$respuesta = array('err'=> true, 'mensaje' => 'El id no existe');
			echo json_encode($respuesta);

			return;
		}

		echo json_encode($comentarios[$id]);
	}

}


?>