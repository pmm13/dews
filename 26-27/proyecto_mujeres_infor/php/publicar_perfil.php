<?php
    /* Publicar perfil de una mujer en la ciencia y lo guarda en un json
        Autor: Pablo Martínez Masero    
        Licencia: GLp
        Fecha: 04/11/2026
    */
    session_start();
    require('configuracion.php');
    $error = "";
    $csrf = "";
    $id_foto = "";
//----------------------------------------------------------------------------
// VAR_DUMP
//----------------------------------------------------------------------------
    // var_dump($_POST); 


    if($_SERVER['REQUEST_METHOD'] === 'POST'){
        // crear la session y el csrf

        // Validación y sanitización 

        //----------------------------------------------------------------------------
        // VAR_DUMP
        //----------------------------------------------------------------------------
        // echo "_FILES: <br>" ;
        // var_dump($_FILES);
        
        if(!isset($_FILES['foto']) && $_FILES['foto']['error'] == UPLOAD_ERR_OK ){
            $error = 'Falta el campo foto <br>';
        }

        if (!isset($_POST['nombre']) || !preg_match("/^[a-zA-ZáéíóúÁÉÍÓÚñÑ ]+$/", $_POST['nombre'])){
            $error .= 'El nombre es incorrecto <br>';
        }

        if (!isset($_POST['descripcion']) || !preg_match('/^[a-zA-Z0-9áéíóúÁÉÍÓÚñÑ\s\.,;:\-\(\)"\'¿?¡!]{10,800}$/u', $_POST['descripcion'])){
            $error .= 'La descripcion es incorrecta ';
        }

        if ($error === ""){
            $nombre = htmlspecialchars($_POST['nombre']);
            $descripcion = htmlspecialchars($_POST['descripcion']);
            // Subimos la foto a la carpeta
            $ruta = $_FILES["foto"]["tmp_name"];
            $archivo = $_FILES["foto"]["name"];
            $size = $_FILES["foto"]["size"];
            $extension = pathinfo($archivo, PATHINFO_EXTENSION);
            if($extension === "jpg" || $extension === "png" || $extension === 'svg' || $extension === 'xml' || $extension === 'webp'){
                if($size > 0 && $size < 419430400){ // Límite máximo de 400MB 
                    $destino = __DIR__ . '/../datos/imagen/'. $archivo;
                    $id_foto = uniqid(); // TODO Añadir como prefijo el id del usuario
                    $id_foto .='.'.$extension;
                    if (move_uploaded_file($ruta, $destino)){
                            rename($destino, RUTA_DATOS_IMAGEN .$id_foto);
                    }
                    else{
                        echo "Error al mover el archivo<br>";
                    }
                }
                else{
                    $error = "La imagen está vacía o es demasiado pesada <br>" ;
                }
            }

            else{
                $error = 'Extensión de la foto incorrecta <br> ';
            }
            if($error === ''){
                
                $archivo = RUTA_DATOS_JSON . 'publicaciones.json';
                $imagen = RUTA_DATOS_IMAGEN . $id_foto;

                $publicacion_final = [
                    "nombre" => $nombre,
                    "descripcion" => $descripcion,
                    "imagen" => "/datos/imagen/".basename($id_foto),
                ];
                // echo "<br>Ruta json: " . $archivo . "<br>";
                // echo  "<br>Ruta foto: " . $imagen . "<br>";

                if(!guardarRegistro($archivo, $publicacion_final)){
                    $error.= "Error al guardar en el json<br>";
                }

                if($error === ''){
                    $_SESSION['mensaje'] = "Perfil subido correctamente";
                    header( 'Location: ../html/inicio.html');
                    exit;
                }  
            }          
        }
    }

    else{
        $csrf = bin2hex(random_bytes(32));
        $_SESSION['csrf'] = $csrf; 
    }

    /**
     *  Devuelve el id del usuario que ha creado la publicación
     */
    function get_usuario_id(){

    }

    /** 
     * Guarda en el json correspondiente ($ruta) la información correspondiente ($nuevo)
     * Y devuelve TRUE si el archivo se ha guardado correctamente, FALSE en caso contrario
     * */ 
    function guardarRegistro(string $ruta, array $nuevo): bool{

        // Leemos el archivo y comprobamos si está vacío
        $contenido = file_exists($ruta) ? file_get_contents($ruta) : '[]';

        // Devuelve un array
        $registros = json_decode($contenido, true);

        if (!is_array($registros)) {
            $registros = [];
        }

        // Añadimos al array el nuevo contenido
        $registros[] = $nuevo;
        
        $json = json_encode($registros, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);

        return file_put_contents($ruta, $json, LOCK_EX) !== false;

    }

    require('../html/publicar_perfil.html');        
    