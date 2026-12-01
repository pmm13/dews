<?php
    require("funcion.php");

    // Ejemplo 1
    $matriz = [ [1, 2, 3, 4], [5, 6, 7, 8], [9, 10, 11, 12]];
    $vector = [0, 2, 1, 1];
    
    // Ejemplo 2
    // $matriz = [ ];
    // $vector = [ ];

    $submatriz = submatriz($matriz, $vector);

    for($fila = 0; $fila < count($submatriz); $fila++ ){
        for($col = 0; $col < count($submatriz[$fila]); $col++ ){
            echo $submatriz[$fila][$col] . " ";
        }       
        echo "<br>";
    }