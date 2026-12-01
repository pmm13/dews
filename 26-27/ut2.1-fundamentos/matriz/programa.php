<?php
    require("funcion.php");

    // Ejemplo 1
    $matriz = [[1, 2, 3, 4], [5, 6, 7, 8], [9, 10, 11, 12]];
    $vector = [2, 3, 1, 1];
    
    // Ejemplo 2
    // $matriz = [ ];
    // $vector = [ ];

    // Ejemplo 3
    // $matriz = [[1, 2, 3], [9, 8, 7], [4, 6, 5]];
    // $vector = [1, 2, 1, 2];

    // Ejemplo 4
    // $matriz = [[1, 2, 3, 4, 5, 6], [3, 4, 6, 8, 9, 1], [2, 1, 2, 3, 5, 8]];
    // $vector = [1, 2, 3, 4];

try{
    $submatriz = submatriz($matriz, $vector);
   
    echo "<pre>";
    print_r($submatriz);
}    
catch(Exception $e){
    echo "ERROR: " . $e->getMessage() . "\n";
}
/*     echo "Submatriz: <br>";
    for($fila = 0; $fila < count($submatriz); $fila++ ){
        for($col = 0; $col < count($submatriz[$fila]); $col++ ){
            echo $submatriz[$fila][$col] . " ";
        }
        echo "<br>";
    }
 */
