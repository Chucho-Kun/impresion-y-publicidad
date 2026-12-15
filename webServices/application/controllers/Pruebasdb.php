<?php
defined('BASEPATH') OR exit ('Acceso directo no permitido');


class Pruebasdb extends CI_Controller
{

	public function __construct(){

		parent::__construct();
		$this->load->database();
		$this->load->helper('utilidades');

	}


	public function eliminar(){

		$this->db->where('id',1);
		$this->db->delete('test');

		echo "registro eliminado...";

	}



	public function actualizar(){

		$data = array(
        'nombre' => 'Chuchilinski',
        'apellido' => 'mamarracho'
);
		$data = capitalizar_todo( $data );

		$this->db->where('id', 1);
		$this->db->update('test', $data);

		echo "LISTO, OK";

	}




	public function insertar(){
		/*
	*****INSERTA SOLO UN REGISTRO*****

	$data = array(
        'nombre' => 'loberto',
        'apellido' => 'sabrozano'
       
		);


		$data = capitalizar_arreglo( $data );

		$this->db->insert('test', $data);

		$respuesta = array(
			'err' => false,
			'id_insertado' => $this->db->insert_id()
		);

		echo json_encode($respuesta);

		*/


		/**** INSERTA VARIOS REGISTROS ****/

		$data = array(
        array(
                'nombre' => 'juan',
                'apellido' => 'perez'
                
        ),
        array(
                'nombre' => 'maria',
                'apellido' => 'borja'
        )
);

		$this->db->insert_batch('test', $data);


		echo $this->db->affected_rows();
	}


	public function tabla(){

		//$this->db->select('id, nombre, correo');

		/*$this->db->select('pais, count(*) as total');
		$this->db->from('clientes');*/

		$this->db->distinct();
		$this->db->select('pais');
		$this->db->from('clientes');
		$this->db->order_by('pais','asc');

		$this->db->limit(10,40);
		
		//$ids = array(1,34,45,99,200);
		//$this->db->where_not_in('id', $ids);
		//$this->db->like('nombre','NIEVES');
		
		//$this->db->group_by('pais');

		$query = $this->db->get();

		//$query = $this->db->get_where('clientes', array('id'=> 1));

		/*foreach ($query->result() as $fila) {
			echo $fila->nombre . '</br>';
		}*/

		foreach ($query->result() as $fila) {
			echo $fila->pais.'<br>';
		}

		//echo json_encode($query->result());

	}



	public function clientes_beta(){

		

		$query = $this->db->query('SELECT id, nombre, correo, telefono1 FROM clientes limit 10');
		//$query = $hixd

/*		foreach ($query->result() as $row) 
		{
			echo $row->id;
			echo $row->nombre;
			echo $row->correo;
		}*/

		//echo 'Total registros: '. $query->num_rows();

		$respuesta = array(
				'err' => FALSE,
				'mensaje' => 'Registros cargados correctamente',
				'total_registros' => $query->num_rows(),
				'clientes' => $query->result()
			);


		echo json_encode($respuesta);


	}


	public function cliente( $id ){


		

		$query = $this->db->query('SELECT * from clientes WHERE id = '.$id);

		$fila = $query->row();

		//echo json_encode( $fila );

		if( isset($fila) ){

				$respuesta = array(
				'err' => FALSE,
				'mensaje' => 'Registros cargados correctamente',
				'total_registros' => 1,
				'cliente' => $fila
			);

		}else{

			$respuesta = array(
				'err' => TRUE,
				'mensaje' => 'El registro con el id '.$id.' no existe',
				'total_registros' => 0,
				'cliente' => null
			);


		}


		echo json_encode($respuesta);


	}

}





































