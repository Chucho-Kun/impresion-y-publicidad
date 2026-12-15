<?php
defined('BASEPATH') OR exit ('Acceso directo no permitido');

require( APPPATH.'/libraries/RestController.php');
require( APPPATH.'/libraries/Format.php');

use chriskacerguis\RestServer\RestController;

class Consultas extends RestController {
    
    public function __construct(){

		parent::__construct();
        $this->load->database();
        $this->load->model('Odm_model');

	}

    public function saludo_get(){

        echo "ENTRADA CORRECTA";
    }

    public function todos_get(){

        $this->db->select();
        $this->db->from( 'servicios' );
        $empleado = $this->db->get();

        $datos = $empleado->result();

        $this->response( $datos );

    }

    public function categorias_get(){
        
        $this->db->select('categoria');
        $this->db->from( 'servicios' );
        $raw = $this->db->get();

        
        $arrayRaw = [];

        foreach ( $raw->result() as $r ) {
            
            $valor = $r->categoria;
            array_push( $arrayRaw , $valor );

        }

        $final = array_unique( $arrayRaw );

        $resp = implode( ",", $final );

        echo $resp;

    }

    public function registro_post(){

    	$d = $this->post();

        $peso = intval( $d['peso'] );
        $estatura = intval( $d['estatura'] );

        $imcRaw = $this->Odm_model->IMC_descripcion( $peso , $estatura );

        $imc = explode("-", $imcRaw); 

    	$array = array(

            'empresa' => $d['empresa'],
            'clave' => $d['clave'],
            'base' => $d['base'],
            'nombre' => $d['nombre'],
            'telefonoCasa' => $d['telefonoCasa'],
            'celular' => $d['celular'],
            'area' => $d['area'],
            'puesto' => $d['puesto'],
            'correo' => $d['correo'],
            'transporte' => $d['transporte'],
            'fumador' => $d['fumador'],

            'edad' => $d['edad'],
            'estatura' => $estatura,
            'peso' => $peso,
            'IMC' => $imc[0],
            'IMCtext' => $imc[1],
            'test1' => $d['test1'],
            'enfermedades' => $d['enfermedades'],
            'ejercicio' => $d['ejercicio'],
            'semaforo' => $d['semaforo'],
            'historial' => $d['clave']
            
        );

        $r = $this->db->insert( "datosPersonales" , $array );

        if( $r == "1" ){

            $respuesta = array('error' => false,'mensaje' => 'El registro fue realizado correctamente');

        }else{

            $respuesta = array('error' => true,'mensaje' => 'Ocurrio un error en el registro, favor de intentarlo de nuevo');

        }

        $this->response( $respuesta );
        
    }

   
    public function buscador_post(){

    	$inf = $this->post();
    	$clave = $inf["clave"]; 

    	$this->db->select();
        $this->db->from( 'datosPersonales' );
	    $this->db->where( 'clave', $clave );
        $empleado = $this->db->get();

        $datos = $empleado->result();
    	
  		if( count( $datos ) > 0 ){

  			$resp = array( 'mensaje' => 'Datos listos' , 'datos' => $datos );

  		}else{

  			$resp = array( 'mensaje' => 'No se encontraron datos para este numero de Empleado' , 'datos' => false );

  		}

    	$this->response( $empleado->result() );

    	//echo "LISTOS PARA VERIFICAR";
        
    }


    public function guardaHistorial_post(){

    	$h = $this->post();

    	$array = array(

    		'clave' => $h['clave'],
            'nombreMes' => $h['nombreMes'],
    		'dia' => $h['dia'],
            'nombreDia' => $h['nombreDia'],
            'hora' => $h['hora'],
    		'descripcion' => $h['descripcion'],
    		'adjuntos' => $h['adjuntos']
			
		);

    	$r = $this->db->insert( "historial" , $array );

		if( $r == "1" ){

			$respuesta = array('error' => false,'mensaje' => 'La información se subio correctamente a su historial');

		}else{

			$respuesta = array('error' => true,'mensaje' => 'Ocurrio un error al subir la información, favor de intentar de nuevo');

		}

		$this->response( $respuesta );
        
    }

     public function leeHistorial_post(){

    	$inf = $this->post();
    	$id = $inf["id"]; 

    	$this->db->select();
        $this->db->from( 'historial' );
	    $this->db->where( 'clave', $id );
        $historial = $this->db->get();
    	
    	$this->response( $historial->result() );
        
        
    }



}







































