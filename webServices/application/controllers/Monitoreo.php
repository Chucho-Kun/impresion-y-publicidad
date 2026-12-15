 <?php
defined('BASEPATH') OR exit ('Acceso directo no permitido');

require( APPPATH.'/libraries/RestController.php');
require( APPPATH.'/libraries/Format.php');
use chriskacerguis\RestServer\RestController;

class Monitoreo extends RestController {

	public function __construct(){

		parent::__construct();

		$this->load->database();
		$this->load->model('Gamero_model');

	}

	public function buscador_post()
	{
		$data = $this->post();
		$nom = $data["nom"];
		$consola = $this->Gamero_model->num_consola( $nom );

		$this->db->select( 'Nombre, ID' );
		$this->db->from( $consola );

		$resultado = $this->db->get();

		//$this->response( $resultado->result() ); 

		$respuesta = '';
		foreach ( $resultado->result() as $inf ) {
		
			$respuesta .= "<option value=".$inf->ID.">".$inf->Nombre."</option>";

		}

		echo $respuesta;

	}

	public function clienteBusca_post()
	{

		$data = $this->post();
		$estado = $data["estado"];
		$nom = $data["nom"];

		$this->db->select( 'busco' );
        $this->db->from( 'usuarios' );
        $this->db->where( 'estado', $estado );
        $resultado = $this->db->get();

        $listBuscando = [];

		foreach ($resultado->result() as $bus) 
		{

			$raw = $bus->busco;
			$elementos = explode(",", $raw);
			
			for ($i=0; $i < count( $elementos ) ; $i++) { 
				array_push($listBuscando, $elementos[$i]);
			}

		}

		$selectos = $this->Gamero_model->filtro_consola( $nom , $listBuscando );
		$consola  = $this->Gamero_model->num_consola( $nom );

		//CONSULTA EL STOCK DE LAS SUCURSALES
		$this->db->reset_query();
		$this->db->select( 'stock' );
        $this->db->from( 'sucursales' );
        $this->db->where( 'estado', 'CDMX' );
        $tipos = $this->db->get();
        $enStock = $tipos->result();
		//CONSULTA EL STOCK DE LAS SUCURSALES

		//CONSULTA DE LOS TIPOS
		$this->db->reset_query();
		$this->db->select( 'ID, Tipo, Nombre' );
        $this->db->from( $consola );
        $tipos = $this->db->get();
        $raw_tipos = $tipos->result();
		//CONSULTA DE LOS TIPOS

		

		$unicos = array_unique($selectos);
		$respuesta = [];
			foreach ($unicos as $unic)
			{
				$cnt = 0;
				foreach ($selectos as $g){if($unic == $g){$cnt++;}}

				$array_nom = explode("-", $unic);
				$id_nom = $array_nom[1];

				foreach ($raw_tipos as $tipos) {
					if($tipos->ID == $id_nom ){

						if( intval( $cnt ) >= 4 ){

							$stock = $this->Gamero_model->stock_cnt( $enStock , $unic );
							$porcentaje = round(($stock * 100) / intval( $cnt ));

							$dato = array( 
							"titulo" => $unic ,  
							"tipo" => $tipos->Tipo , 
							"nombre" => $tipos->Nombre , 
							"interesados" => intval( $cnt ),
							"stock" => $stock,
							"porcentaje" => $porcentaje,
							"precio" => $this->Gamero_model->precio_final( $tipos->Tipo , $stock , $porcentaje )
							);

							array_push($respuesta, $dato);

						}
					}
				}
			}


		if( count($respuesta) == 0 ){
			$this->response( array("error" => true,"mensaje" => "En este momento no hay opciones"));
			}else{
			$this->response( $respuesta );
		}
		
	}

	public function venta_post()
	{

		$data = $this->post();

		$consola = $data["nom"];
		$estado = $data["estado"];

		$sucursal = ($data["sucursal"] == "") ? true : $data["sucursal"];

		$this->db->select( 'stock, sinCaja , estado , idnt' );
        $this->db->from( 'sucursales' );
        $this->db->where( 'estado' , $estado );

        //$this->db->where( 'estado', $estado );
        //$this->db->where( 'idnt', "0004" );
        $resultado = $this->db->get();

        //$this->response( $resultado->result() ); //TODOS LOS DATOS DE LAS SUCURSALES

        $listUnicos = [];
        $sinCajaA = [];

		foreach ($resultado->result() as $inf) 
		{

			if( $inf->idnt == $sucursal ){

				$suc = $inf->stock;
				$nom = explode(",", $suc);
				$nom2 = $this->Gamero_model->porConsola( $nom , $consola );

				$nombre_con = $this->Gamero_model->num_consola( $consola );
				
				for ($i=0; $i < count( $nom2 ) ; $i++) { 

					array_push($listUnicos, $nom2[$i] );
					
				}	
				//SOLO CARTUCHO
				$sucB = $inf->sinCaja;
				$nomB = explode(",", $sucB);
				$nom2B = $this->Gamero_model->porConsola( $nomB , $consola );


				
				for ($i=0; $i < count( $nom2B ) ; $i++) { 

					array_push($sinCajaA, $nom2B[$i] );
					
				}	

			}

		}

		//CONSULTA DE LOS TIPOS
		$this->db->reset_query();
		$this->db->select( 'ID, Tipo, Nombre , Categoria' );
        $this->db->from( $nombre_con );
        $tipos = $this->db->get();
        $raw_tipos = $tipos->result();
		//CONSULTA DE LOS TIPOS

		$unicos = array_unique( $listUnicos );
		$sinCajaB = array_unique( $sinCajaA );

		$respuesta = [];

		foreach ($unicos as $k)
		{
			$array_nom = explode("-", $k);
			$id_nom = $array_nom[1];

			foreach ($raw_tipos as $tipos)
			{
				if($tipos->ID == $id_nom ){

					$dato = array( 
				
						"estado" => $estado,
						"categoria" => $tipos->Categoria,
						"titulo" => $k,  
						"nombre" => $tipos->Nombre,
						"catego" => $tipos->Tipo, 
						"precio" => $this->Gamero_model->precio_Sucursal( $tipos->Tipo ),
						"caja" => true

					);
					array_push($respuesta, $dato);
				}
			}

		}	

		//$this->response( $respuesta );

		//SOLO CARTUCHO

		foreach ($sinCajaB as $sk)
		{
			$array_nom = explode("-", $sk);
			$id_nom = $array_nom[1];

			foreach ($raw_tipos as $tipos)
			{
				if($tipos->ID == $id_nom ){

					$dato = array( 
					"estado" => $estado,
					"titulo" => $sk,  
					"nombre" => $tipos->Nombre,
					"catego" => $tipos->Tipo, 
					"precio" => $this->Gamero_model->precio_Sucursal( $tipos->Tipo, false ),
					"caja" => false
					);
					array_push($respuesta, $dato);
				}
			}

		}

		$this->response( $respuesta );
		
	}




	public function ventaB_post()
	{

		$data = $this->post();
		
		$estado = $data["estado"];
		$nom = $data["nom"];
		$modoRaw = $data["caja"];// true // false
		
		$modo = ( $modoRaw == "true" ) ? "stock" : "sinCaja";

		$this->db->select( $modo.', nombre, direccion, municipio, estado, colonia, CP, colonia, mapa' );
        $this->db->from( 'sucursales' );
        $this->db->where( 'estado', $estado );
        $sucursales = $this->db->get();

        $final = [];

		foreach ($sucursales->result() as $inf) 
		{
			$peticion = ( $modoRaw == "true"  ) ? $inf->stock : $inf->sinCaja ;

			//echo "<br>".$peticion;

			$conCaja = $this->Gamero_model->repetidos( $peticion , $nom );

			if($conCaja > 0){

				$respuesta = array(

				"nombre" => $inf->nombre,
				"direccion" => $inf->direccion,
				"municipio" => $inf->municipio,
				"estado" => $inf->estado,
				"colonia" => $inf->colonia,
				"cp" => $inf->CP,
				"disponible" => $conCaja,
				"url" => $inf->mapa

				);

			array_push( $final , $respuesta );

			}
			
		}

		if( $final !== [] ){

			$this->response( $final );

		}else{

			$respuesta = array(

				"error" => true,
				"mensaje" => "Titulo ya no disponible"

				);

			$this->response( $respuesta );

		}

	}



	public function estadoSuc_get(){

		$this->db->select( 'estado , idnt , nombre' );
        $this->db->from( 'sucursales' );
        
        $sucursalesRaw = $this->db->get();

        $unicosRaw = [];

        foreach ($sucursalesRaw->result() as $inf) 
		{
			array_push( $unicosRaw , $inf->estado );
		}

		$unicos = array_unique( $unicosRaw );

		$terminados = [];

		foreach ($unicos as $uniq){

        	$respuesta = array(

        		'estado' => $uniq,
        		'sucursales' => $this->Gamero_model->detallesSuc( $uniq ,$sucursalesRaw )

        	);

        	array_push( $terminados , $respuesta );
        }

        $this->response( $terminados );

	}

	public function upc_post(){

		$upc_data = $this->post();
		$upc = $upc_data["upc"];
		$nom = $upc_data["nom"];

		$this->db->select( 'ID, Nombre, Tipo, Desarrolladora, UPC, Categoria' );
		$nombre_con = $this->Gamero_model->num_consola( $nom );
        $this->db->from( $nombre_con );
        //$this->db->where( 'UPC', $upc );
        
        $game_data = $this->db->get();
        $cnt = 0;

		//$this->response( $game_data->result() );

        foreach ( $game_data->result() as $inf )
        {
        	$upc_raw = $inf->UPC;
        	$upc_array = explode(",", $upc_raw);

        	for ($i=0; $i < count( $upc_array ) ; $i++) { 
        		
        		if( $upc_array[$i] == $upc ){

        			$nom_ = $nom."-".$inf->ID;
        			$url = $this->Gamero_model->nom_url( $nom_ );

        			$respuesta = array(

        				"error" => false, 
        				"upc" => $upc_array[$i],
        				"nombre" => $inf->Nombre,
        				"nom" => $nom_,
        				"tipo" => $inf->Tipo,
        				"desarrolladora" => $inf->Desarrolladora,
        				"categoria" => $inf->Categoria,
        				"url" => $url
        				
        			);

        			$cnt++;

        		}

        	}

        }

        if( $cnt == 0 ){

        	$respuesta = array(

        		"error" => true,
        		"mensaje" => "No se encontró el código",
        		"upc" => $upc,
        		"nom" => $nom
        	);

        }

        $this->response( $respuesta );

	}

	public function upc_put(){

		$upc_data = $this->put();
		$upc = $upc_data["upc"];
		$nom = $upc_data["nom"];
		$id = $upc_data["id"];

		$this->db->select( 'UPC' );
		$nombre_con = $this->Gamero_model->num_consola( $nom );
        $this->db->from( $nombre_con );
	    $this->db->where( 'ID', $id );
        
        $upc_data = $this->db->get();

        $DB = $upc_data->result();

        $upc_DB = $DB[0]->UPC;

        //$this->response( $upc_data->result() );

        if( $upc_DB == "" ){

        	$nuevo_upc = $upc;

        }else{

        	
        	$repetidos = $this->Gamero_model->repetidos( $upc_DB , $upc );

        	if( $repetidos > 0 ){

        	$respuesta = array(
        		'error' => true, 
        		'mensaje' => 'Este código ya está registrado' 
        	);

        	$this->response( $respuesta );

        	}else{

       		$actual = $upc_DB;
        	$final = $upc_DB.",".$upc;
        	$nuevo_upc = $final;

        	}

        	

        }

        	$this->db->reset_query();
        	$this->db->where( 'ID', $id );
        	$escrito = $this->db->update( 'nintendoswitch', array( 'UPC' => $nuevo_upc ) );

        if( $escrito ){

        	$respuesta = array(
        		'error' => false, 
        		'mensaje' => 'código guardado con éxito' 
        	);

        }else{

        	$respuesta = array(
        		'error' => true, 
        		'mensaje' => 'Hubo un error y no se pudo agregar la informacion' 
        	);

        }

        $this->response( $respuesta );

	}

	public function guardaEntrega_post(){

		$inf = $this->post();

		$array = array(

			'datosA' => $inf['datosA'],
			'datosB' => $inf['datosB'],
			'datosC' => $inf['datosC'],
			'datosD' => $inf['datosD'],
			'status' => "ESPERANDO"
			
		);
		
		$r = $this->db->insert( "ticket" , $array );

		if( $r == "1" ){

			$respuesta = array(

				
				'error' => false,
				'mensaje' => "Su petición fue enviada exitosamente, en breve será notificado de la ubicación de nuestro repartidor cuando salga a realizar la entregar"

			);

		}else{

			$respuesta = array(

				'error' => true,
				'mensaje' => "Ocurrio un error en su petición, favor de intentarlo de nuevo"

			);

		}

		$this->response( $respuesta );


	}

	public function entregas_get(){

		$this->db->select();
		$this->db->from( "ticket" );
		$this->db->where( 'status', "ESPERANDO" );
		$resultado = $this->db->get();

		$this->response(  $resultado->result() );

	}







}








































?>