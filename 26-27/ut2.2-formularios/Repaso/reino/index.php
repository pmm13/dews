<?php
    $mensaje = "";
    $numero_guerreros = "";
    $nombre_torneo = "";
    if ($_SERVER["REQUEST_METHOD"] === "POST"){
        // Validamos datos del torneo
        $nombre_torneo = $_POST["nombre_torneo"] ?? "";
        $numero_guerreros = $_POST["numero_guerreros"] ?? "";
        
        echo "<pre>";
        var_dump($_POST);
        echo "</pre>";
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
            $numero_guerreros = (int)$numero_guerreros;
            
            $puntuaciones = $_POST["puntuaciones"] ?? '';

            // Validamos datos de cada guerrero
            $nombre_guerrero1 = $_POST["nombre_guerrero1"] ?? "";
            $nombre_guerrero2 = $_POST["nombre_guerrero2"] ?? "";
            $nombre_guerrero3 = $_POST["nombre_guerrero3"] ?? "";
            $nombre_guerrero4 = $_POST["nombre_guerrero4"] ?? "";
            $nombre_guerrero5 = $_POST["nombre_guerrero5"] ?? "";
            $nombre_guerrero6 = $_POST["nombre_guerrero6"] ?? "";

            // Reinos
            $reino_nativo1 = $_POST["reino_nativo1"] ?? "";
            $reino_nativo2 = $_POST["reino_nativo2"] ?? "";
            $reino_nativo3 = $_POST["reino_nativo3"] ?? "";
            $reino_nativo4 = $_POST["reino_nativo4"] ?? "";
            $reino_nativo5 = $_POST["reino_nativo5"] ?? "";
            $reino_nativo6 = $_POST["reino_nativo6"] ?? "";

            if(!empty($nombre_guerrero1)){
                if($reino_nativo1 === "defecto"){
                    $mensaje .= "REINO de GURRERO1 selecciona una opción válida. <br>";
                }
                elseif (in_array('', $puntuaciones[0], true)){
                    $mensaje .= "Valor vacío en PUNTUACIONES1 <br>";
                }
                for($i = 0; $i < count($puntuaciones[0]); $i++){
                    if ($puntuaciones[0][$i] < 0 || $puntuaciones[0][$i] > 100){
                        $mensaje .= "Rango incorrecto en PUNTUACIONES1. En: " . $i+1 . "<br>";
                    }
                }
                
            }

            if(!empty($nombre_guerrero2)){
                if($reino_nativo2 === "defecto"){
                    $mensaje .= "REINO de GURRERO2 selecciona una opción válida. <br>";
                }
            }

            if(!empty($nombre_guerrero3)){
                if($reino_nativo3 === "defecto"){
                    $mensaje .= "REINO de GURRERO3 selecciona una opción válida. <br>";
                }
            }

            if(!empty($nombre_guerrero4)){
                if($reino_nativo4 === "defecto"){
                    $mensaje .= "REINO de GURRERO4 selecciona una opción válida. <br>";
                }
            }

            if(!empty($nombre_guerrero5)){
                if($reino_nativo5 === "defecto"){
                    $mensaje .= "REINO de GURRERO5 selecciona una opción válida. <br>";
                }
            }

            if(!empty($nombre_guerrero6)){
                if($reino_nativo6 === "defecto"){
                    $mensaje .= "REINO de GURRERO6 selecciona una opción válida. <br>";
                }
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
             if($numero_guerreros > 1 && $numero_guerreros < 6):?>
             <?php  for($i = 0; $i < $numero_guerreros; $i++):?>
                <label> <strong>Guerrero<?= $i + 1 ?></strong></label><br><br>
                <label >Nombre</label><br>
                <input type="text" name="nombre_guerrero<?= $i + 1 ?>" ><br><br>

                <label >Reino Nativo</label><br>
                <select name="reino_nativo<?= $i + 1?>" ><br><br>
                    <option value="defecto"></option>
                    <option value="Fuego">Fuego</option>
                    <option value="Hielo">Hielo</option>
                    <option value="Bosque">Bosque</option>
                    <option value="Tormenta">Tormenta</option>
                </select>
                <br><br>
                <!-- <input type="text" name="reino_nativo<?= $i + 1?>" ><br><br> -->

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