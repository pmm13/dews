<?php
    $mensaje = "";
    $numero_guerreros = "";
    $nombre_torneo = "";
    $nombres_guerreros = [];
    $puntuaciones = [];
    $reinos_nativos = [];

    if ($_SERVER["REQUEST_METHOD"] === "POST"){
        // Validamos datos del torneo
        $nombre_torneo = $_POST["nombre_torneo"] ?? "";
        $numero_guerreros = $_POST["numero_guerreros"] ?? "";
        
/*         echo "<pre>";
        var_dump($_POST);
        echo "</pre>"; */
        $es_valido = true;
        if (empty($nombre_torneo)){
            $es_valido = false;
            $mensaje = "Nombre de TORNEO incorrectamente introducido. <br>";
        }
        if (empty($numero_guerreros) || !is_numeric($numero_guerreros) || $_POST["numero_guerreros"] < 1 || $_POST["numero_guerreros"] > 6){
            $es_valido = false;
            $mensaje .= "Número de GUERREROS incorrectamente introducido. <br>";
        }

        if($es_valido){
            
            $guerreros_validos = true;
            $numero_guerreros = (int)$numero_guerreros;
            
            $puntuaciones = $_POST["puntuaciones"] ?? '';

            // Validamos datos de cada guerrero

            $nombres_guerreros = $_POST["nombres_guerreros"] ?? "";
            
            $reinos_nativos = $_POST["reinos_nativos"] ?? "";

            echo "<pre>";
            var_dump($nombres_guerreros);
            var_dump($puntuaciones);
            var_dump($reinos_nativos);
            echo "</pre>";
            
            if (!empty($nombres_guerreros)){
                for ($x = 0; $x < count($nombres_guerreros); $x++) { 
                    if(!empty($nombres_guerreros[$x])){
                        if($reinos_nativos[$x] === "defecto"){
                            $mensaje .= "REINO de GURRERO".$x+1  . " selecciona una opción válida. <br>";
                            $guerreros_validos = false;
                        }
                        elseif (in_array('', $puntuaciones[$x], true)){
                            $mensaje .= "Valor vacío en PUNTUACIONES".$x+1  . " <br>";
                            $guerreros_validos = false;
                        }
                        for($j = 0; $j < count($puntuaciones[$x]); $j++){
                            if ($puntuaciones[$x][$j] < 0 || $puntuaciones[$x][$j] > 100 || !is_numeric($puntuaciones[$x][$j]) ){
                                $mensaje .= "Valor incorrecto en PUNTUACIONES". $x+1 ." . En: " . $j+1 . "<br>";
                                $guerreros_validos = false;
                            }
                        }
                    } 
                }
            }

            // Nombres, reinos y puntuaciones validadas
            if($guerreros_validos){

            }
        }
    }



?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Torneo de los Cuatro Reinos</title>
</head>
<body>
    <?php 
        if($mensaje){
            echo $mensaje;
        }
    ?>
    <form action="#" method="POST">
        <h1>Resultados del Torneo</h1>
        <label >Nombre del Torneo</label><br>
        <input type="text" name="nombre_torneo" value="<?=  htmlspecialchars($nombre_torneo)?>" ><br><br>

        <label >Número de guerreros</label><br>
        <input type="text" name="numero_guerreros" value="<?=  htmlspecialchars($numero_guerreros)?>" ><br><br><br>

        <?php
             if($numero_guerreros >= 1 && $numero_guerreros <= 6):?>
             <?php  for($i = 0; $i < $numero_guerreros; $i++):?>

                <label> <strong>Guerrero<?= $i + 1 ?></strong></label><br><br>
                <label >Nombre</label><br>                 

                <input type="text" name="nombres_guerreros[<?= $i ?>]" 
                value="<?php if(!empty($nombres_guerreros[$i])) echo $nombres_guerreros[$i] ?>"><br><br>

                <label >Reino Nativo</label><br>

                <select name="reinos_nativos[<?= $i ?>]" ><br><br>
                    <option value="defecto" ></option>
                    <option value="Fuego" <?php if(!empty($reinos_nativos[$i])) echo $reinos_nativos[$i] == 'Fuego' ? 'selected': ''  ;?> >Fuego</option>
                    <option value="Hielo" <?php if(!empty($reinos_nativos[$i])) echo $reinos_nativos[$i] == 'Hielo' ? 'selected': ''  ;?>>Hielo</option>
                    <option value="Bosque" <?php if(!empty($reinos_nativos[$i])) echo $reinos_nativos[$i] == 'Bosque' ? 'selected': ''  ;?>>Bosque</option>
                    <option value="Tormenta" <?php if(!empty($reinos_nativos[$i])) echo $reinos_nativos[$i] == 'Tormenta' ? 'selected': '' ; ?>>Tormenta</option>
                </select>
                <br><br>

                <label >Puntuaciones</label><br>

                <input type="text" name="puntuaciones[<?= $i ?>][0]" value="<?php if(!empty($puntuaciones[$i][0])) echo $puntuaciones[$i][0] ?>">
                <input type="text" name="puntuaciones[<?= $i ?>][1]" value="<?php if(!empty($puntuaciones[$i][1])) echo $puntuaciones[$i][1] ?>">
                <input type="text" name="puntuaciones[<?= $i ?>][2]" value="<?php if(!empty($puntuaciones[$i][2])) echo $puntuaciones[$i][2] ?>">
                <input type="text" name="puntuaciones[<?= $i ?>][3]" value="<?php if(!empty($puntuaciones[$i][3])) echo $puntuaciones[$i][3] ?>">
                <input type="text" name="puntuaciones[<?= $i ?>][4]" value="<?php if(!empty($puntuaciones[$i][4])) echo $puntuaciones[$i][4] ?>">
                <br><br><br>
            <?php endfor;?>
        <?php endif;?>        
                

        <input type="submit">
    </form>
</body>
</html>