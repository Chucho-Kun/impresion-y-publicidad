<?php

include( "header.php" );

$raw = $_GET['eleccion'];

$servicio = str_replace( '-', ' ', $raw); 

?>

<div style="text-align: center;margin-top: 20px;">

	<div style="display: inline-block;padding: 5px;background-color: #efefef;width: 100%;text-transform:uppercase;max-width: 600px;">GALERIA DE <?php echo $servicio?></div>	

</div>


<div class="cabecera" style="text-align: center;margin-top: 20px;"></div>


<div class="galeriaImg"> </div>


<div style="text-align: center;margin-top: 20px;margin-bottom: 20px;">

<table width="250" style="display: inline-table;border: 1px solid gray;border-radius: 10px;">
	<tbody>
		<tr>
			<td>
				<div style="background-color: #1ebea5;color: white;padding: 10px;">Contactanos por WhatsApp</div>
				<div style="padding: 26px;font-size: 12px;">Solicitar cotización para <br> <p style="font-weight: bold;font-size: 17px;"><?php echo $servicio?></p> </div>
				<div style="padding: 17px;color: gray;font-weight: bold;font-size: 12px;"><a style="background-color: #01e675;border-radius: 5px;padding: 10px;color:white;text-decoration:none;" href="https://api.whatsapp.com/send?phone=525541740516&text=Hola que tal quisiera solicitar una cotización para <?php echo $servicio?>">SOLICITAR</a></div>
			</td>
		</tr>
	</tbody>
</table>

</div>

<div style="text-align: center;background-color: #cdcdcd;padding: 10px 0px;">
	
	<div class="etiquetas" style="text-align: center;max-width: 800px;display: inline-block;">
	
	</div>

</div>


<script type="text/javascript">

	function nubeCatego(){

		for (var i = 0; i < servicios.length; i++) {

			if( servicios[i].categoria == "IMPRESOS" ){

				//console.log( "imprimiendo: " + servicios[i].titulo );

				let valor = servicios[i].titulo;

				$('.etiquetas').append(`
					<a style="text-decoration:none;color:black;" href="impresos.php?eleccion=${ valor.replace(/ /g , '-') }">
					<table border="0" class="galeria">
						<tbody>
							<tr>
								<td>
									<p style="padding: 0px 10px;">${ servicios[i].titulo }</p>
								</td>
							</tr>
						</tbody>
					</a>
					</table>
				`);

			}

		}

	}


setTimeout( function(){ nubeCatego(); galeriaFotos() },1000 );



function galeriaFotos(){

	let nombreServicio = '<?php echo $servicio?>';

	for (var i = 0; i < servicios.length; i++) {

			if( servicios[i].titulo == nombreServicio ){

				console.log("se disparo el post");

				  $.post( 'galeria/armadora.php' , { carpeta:servicios[i].galeriaFotos }, function( resp ){

					    console.log( resp );

					    if( resp == "" ){

					    	$('.cabecera').html('<img width="100%" style="max-width: 900px;display: inline-block;" src="impresos.jpg">');

					    }else{ $('.galeriaImg').append( resp ); }

					    
					    
					  
					  });




			}

		}

}

	




</script>

<?php

include( "footer.php" );

?>