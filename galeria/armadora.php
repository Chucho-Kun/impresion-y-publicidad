<?php 

$carpeta = $_POST['carpeta'];

function listar_directorios_ruta($ruta){
   // abrir un directorio y listarlo recursivo
   if (is_dir($ruta)) {

      if ($dh = opendir($ruta)) {
         while (($file = readdir($dh)) !== false) {
            //esta línea la utilizaríamos si queremos listar todo lo que hay en el directorio
            //mostraría tanto archivos como directorios

            //echo "<br>Nombre de archivo: $file : Es un: " . filetype($ruta . $file);

          /*is_dir($ruta . $file) && $file!="." && $file!=".."*/

            if ( $file !== "." && $file !== ".."){

               //solo si el archivo es un directorio, distinto que "." y ".."

               //echo "<br>Directorio: $ruta$file";

               $url = 'galeria/'.$ruta.$file;

               listar_directorios_ruta($ruta . $file . "/");


                $folder_path = $ruta . $file . "/"; //$_POST['dir']; 
				$num_files = glob($folder_path . "*.{mp4,jpg,JPG,jpeg,gif,png}", GLOB_BRACE);

				$titulo = str_replace('_', ' ', $file);

				$color = ( $titulo == 'Videos' ) ? 'black' : '#efefef' ;

				echo '<table border="0" class="gal">
                    <tr>
                      <td><img class="imgClass" src="'.$url.'"></td>
                    </tr>
                  </table>';

				echo '</div>';

            
            }
         }
      closedir($dh);
      }
   }
      //echo "<br>No es ruta valida";
}


listar_directorios_ruta("$carpeta/");

?>