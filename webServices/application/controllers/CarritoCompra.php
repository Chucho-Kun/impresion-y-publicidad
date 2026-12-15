<?php
defined('BASEPATH') OR exit ('Acceso directo no permitido');

require( APPPATH.'/libraries/RestController.php');
require( APPPATH.'/libraries/Format.php');
use chriskacerguis\RestServer\RestController;


class CarritoCompra extends RestController {

	public function __construct(){

		parent::__construct();
		$this->load->database();
		$this->load->model('Gamero_model');

	}

    public function guarda_post(){

    	$query = $this->post();
    	$concepto = $query['concepto'];

    	if( $concepto == "COMP" ){

    		$baseDatos = "cc_compra";

    		$info = array('cuenta' => $query['cuenta'],'nombre' => $query['titulo'],'categoria' => $query['categoria'], 'nom' => $query['nom'],'concepto' => $concepto,'total' => $query['total']);

    	}else if( $concepto == "INT" ){

    		$baseDatos = "cc_intercambio";

    		$info = array('cuenta' => $query['cuenta'],'origen' => $query['origen'],'destino' => $query['destino'],'total' => $query['total'],'concepto' => $concepto,'nombreDestino' => $query['nombreDestino'],'nombreOrigen' => $query['nombreOrigen']);

    	}else{


    	}


		$r = $this->db->insert( $baseDatos , $info );

		if( $r == "1" ){

			$respuesta = array(

				'error' => false,
				'mensaje' => "Registro guardado con éxito"

			);

		}else{

			$respuesta = array(

				'error' => true,
				'mensaje' => "Ocurrió un error al guardar"

			);

		}

    	$this->response($respuesta);
      
	}

	public function compra_post(){

    	$dato = $this->post();
    	$usuario = $dato['usuario'];
    	$moneda = "MXN";

    	$this->db->select();
        $this->db->from( 'cc_compra' );
        $this->db->where( 'cuenta', $usuario );
        $resultado = $this->db->get();

        $detalles = array();
		$sumables = array();

        foreach ( $resultado->result() as $inf ) {
			
        	$respuesta = array(

        		'idnt' => $inf->id."-".$inf->concepto,
        		'nombre' => $inf->nombre,
        		'categoria' => $inf->categoria,
        		'nom' => $inf->nom,
        		'total' => $inf->total
        	);

        	array_push( $detalles , $respuesta );
        	array_push( $sumables , $inf->total );
		}

		$granTotal = $this->Gamero_model->suma_canasta( $sumables );

		$final = array(

			'totales' => count( $sumables ),
			'granTotal' => $granTotal."-".$moneda,
			'compra' => $detalles

		);

    	$this->response( $final );
      
	}

	public function intercambio_post(){

    	$dato = $this->post();
    	$usuario = $dato['usuario'];
    	$moneda = "MXN";

    	$this->db->select();
        $this->db->from( 'cc_intercambio' );
        $this->db->where( 'cuenta', $usuario );
        $resultado = $this->db->get();

        $detalles = array();
		$sumables = array();

        foreach ( $resultado->result() as $inf ) {
			
        	$respuesta = array(

        		'idnt' => $inf->id."-".$inf->concepto,
        		'origen' => $inf->origen, 
        		'destino' => $inf->destino,
        		'total' => $inf->total,
        		'nombreOrigen' => $inf->nombreOrigen,
        		'nombreDestino' => $inf->nombreDestino
        	);

        	array_push( $detalles , $respuesta );
        	array_push( $sumables , $inf->total );
		}

		$granTotal = $this->Gamero_model->suma_canasta( $sumables );

		$final = array(

			'totales' => count( $sumables ),
			'granTotal' => $granTotal."-".$moneda,
			'intercambio' => $detalles

		);

		//suma_canasta( $raw ) //$raw =	['100-MXN','200-MXN','150-MXN','250-MXN'];

    	$this->response( $final );
      
	}

	public function eliminaRegistro_post(){

		$data = $this->post();
		$target = $data['target']; 

		$raw = explode("-", $target);

		$id = $raw[0];
		$concepto = $raw[1];

		if( $raw[1] == "INT" ){

			$baseDatos = "cc_intercambio";

		}else if( $raw[1] == "COMP" ){

			$baseDatos = "cc_compra";

		}

        $this->db->from( $baseDatos );
        
        $idnt = array(
        	'id' => $id,
        	'concepto' => $concepto
        );

        $this->db->where( $idnt );
        $hecho = $this->db->delete();

        if( $hecho ){
			//Borrar
			$respuesta = array(
					'err' => false,
					'mensaje' => 'Registro eliminado correctamente'
			);

			}else{

				$respuesta = array(
					'err' => true,
					'mensaje' => 'Error al borrar'
				);

		}
        
		$this->response( $respuesta );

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








































