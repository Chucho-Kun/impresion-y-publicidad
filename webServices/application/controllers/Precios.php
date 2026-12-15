 <?php
defined('BASEPATH') OR exit ('Acceso directo no permitido');

require( APPPATH.'/libraries/RestController.php');
require( APPPATH.'/libraries/Format.php');
use chriskacerguis\RestServer\RestController;

class Precios extends RestController {

	public function __construct(){

		parent::__construct();

		$this->load->database();
		$this->load->model('Gamero_model');

	}

	public function cotiza_post()
	{
        $query = $this->post();

        //"NS-48,NS-38,NS-43,NS-104"
        $stockRaw = $query['stockRaw'];
        $RawOrigen = $query['origen'];

        $lista = explode( "," , $stockRaw );
        $matrix = [];

        $this->db->select( 'ID , Tipo, Desarrolladora , Nombre' );
		$this->db->from( 'nintendoswitch' );
        $datosGame = $this->db->get();
        
        $origen = explode( "-", $RawOrigen);
        $orig;

		foreach ( $datosGame->result() as $ori ) {
			if( $origen[1] == $ori->ID ){
				$orig = $ori->Tipo;
			}
		}

        foreach ( $lista as $list ) {

            foreach ( $datosGame->result() as $key ) {

                $l = explode( "-", $list);

				if( $l[1] == $key->ID ){

                    $tipo = $key->Tipo.'_'.$orig;
                    $total =  $this->Gamero_model->total( $tipo );
						 
                    $respuesta = array(

                        'id' => $list,
                        'tipo' => $tipo,
                        'total' => "$".$total
        
                    );
        
                    array_push( $matrix , $respuesta );

				}		

			}
  
        }
        
        $this->response( $matrix );

        /*
        [{"id":"23","origen":"oro","destino":"plata"},{"id":"56","origen":"oro","destino":"plata"}]

        id:"23",
        origen:"oro",
        destino:"plata"

        id:"56",
        origen:"oro",
        destino:"plata"
        */
        
        
        /*$respuesta = array(

			'json' => $id

		);

		$this->response( $respuesta ); */
        

	}







}











































?>