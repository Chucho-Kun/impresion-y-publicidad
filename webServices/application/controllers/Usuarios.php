<?php
defined('BASEPATH') OR exit ('Acceso directo no permitido');

require( APPPATH.'/libraries/RestController.php');
require( APPPATH.'/libraries/Format.php');

use chriskacerguis\RestServer\RestController;

class Usuarios extends RestController {
    
    public function __construct(){

		parent::__construct();
        $this->load->database();

	}

    public function login_post(){

        $data = $this->post();        
        $usr = $data["usuario"];

        //var_dump( $data );

        $this->db->select( "cuenta, misJuegos, busco, estado, municipio, CP, nivel, nombre, avatar, email, mailing" );
        $this->db->from( "usuarios" );
        $this->db->where( "cuenta" , $usr );

        $resultado = $this->db->get();
        $valido = $resultado->row();

        if( isset( $valido ) ){

            $respuesta = array(
                'error' => false,
                 'info' => $resultado->result()
            );

        }else{

            $respuesta = array(
                'error' => true ,
                 'info' => 'No se encontraron resultados' 
             );

        }

        $this->response( $respuesta );

    }

    public function loginSocial_post(){

        $data = $this->post();        
        $email = $data["usuario"];
        $id = $data["pass"];

        //var_dump( $data );

        $this->db->select( "cuenta, misJuegos, busco, estado, municipio, CP, nivel, nombre, avatar, email, mailing" );
        $this->db->from( "usuarios" );
        $this->db->where( "social" , $id );

        $resultado = $this->db->get();
        $valido = $resultado->row();

        if( isset( $valido ) ){

            $respuesta = array(
                'error' => false,
                 'info' => $resultado->result()
            );

        }else{

            $respuesta = array(
                'error' => true ,
                 'info' => 'No se encontraron resultados' 
             );

        }

        $this->response( $respuesta );

    }

    public function actualiza_post(){

        $raw =  $this->post();

       

        include( "../actualizaB.php" );

        //$enlace_actual = 'http://'.$_SERVER['HTTP_HOST'].$_SERVER['REQUEST_URI'];

        //echo $enlace_actual;

    }

    public function cuenta_post(){
        
        $raw = $this->post();
        foreach( $raw as $u ){$usuario = $u;}

        $this->db->select( 'nombre, avatar, nivel, misJuegos, busco, CP, estado' );
        $this->db->from( 'usuarios' );
        $this->db->where( 'cuenta', $usuario );
        $query = $this->db->get();

        if( $query->num_rows() === 0 ){
            $respuesta = array(
                'error' => true,
                'mensaje' => 'no existe este usuario'
            );
            $status = RestController::HTTP_NOT_FOUND;
        }else{
            $respuesta = array(
                'error' => false,
                'totales' => $query->num_rows(),
                'respuesta' => $query->result()
            );
            $status = RestController::HTTP_OK;
        }
        
        $this->response( $respuesta , $status ); 
    }

    public function busco_post( $nom ){

        /*$this->db->select( 'nombre, avatar, nivel, misJuegos, busco, CP, estado' );
        $this->db->from( 'usuarios' );
        $this->db->like( 'misJuegos' , $nom );
        $query = $this->db->get();

        $respuesta = array(
            'error' => false,
            'totales' => $query->num_rows(),
            'data' => $query->result()
        );
        
        $this->response( $respuesta ); */

    }

    //sub-querys    
    //$this->db->select('(SELECT SUM(payments.amount) FROM payments WHERE payments.invoice_id=4) AS amount_paid', FALSE);
    //$this->db->select( 'misJuegos, busco, nivel, avatar, CP, nombre, (select ESTADOS from codigo_Postal4 where ID = 2 ) as otro_dato' );


    public function socialLogin_post(){

        $data = $this->post();        
        $email = $data["email"];


        $this->db->select( "cuenta, nombre, email" );
        $this->db->from( "usuarios" );
        $this->db->where( "email" , $email );

        $query = $this->db->get();

        if( $query->num_rows() === 0 ){
            $respuesta = array(
                'error' => true,
                'mensaje' => 'Registrate con los siguientes datos:'
            );
            $status = RestController::HTTP_OK;
        }else{
            $respuesta = array(
                'error' => false,
                'respuesta' => $query->result()
            );
            $status = RestController::HTTP_OK;
    
        }
        
        $this->response( $respuesta , $status ); 

    }

}