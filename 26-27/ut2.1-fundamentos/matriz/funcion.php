<?php 

// Si Debug TRUE: desarrollo
// Si Debug FALSE: producción
$debug = true;

if($debug){
    ini_set('display_errors', '1');
    ini_set('error_reporting', E_ALL);
}
else{
    ini_set('display_errors', '0');
    ini_set('error_reporting', 0);
}

/**
 *  @param $matriz Matriz 
 *  @param $coordenadas Array que contiene la delimitación a elegir de la matriz 
 * 
 * @return submatriz dada l
 */
function submatriz(array $matriz, array $coordenadas): array{
    // Suponiendo que cada fila tiene el mismo tamaño
    if (count($matriz) < $coordenadas[0] || count($matriz) > $coordenadas[1]
       || count($matriz[0]) < $coordenadas[2] || count($matriz[0]) > $coordenadas[3]){ 
        throw new Exception ("Coordenadas incorrectas");
    }

    $submatriz = [];
    $cont_filas = 0;
    
            
    for($fila = 0; $fila < count($matriz); $fila++ ){
        $cont_cols = 0;
        $flag = false;
        for($col = 0; $col < count($matriz[$fila]); $col++ ){
            if($fila >= $coordenadas[0] && $fila <= $coordenadas[1]){      
                if($col >= $coordenadas[2] && $col <= $coordenadas[3]){
                    $submatriz[$cont_filas][$cont_cols] = $matriz[$fila][$col];
                    $cont_cols++; 
                    $flag = true;
                }
            }
        }
        // Para que el índice de la submatriz comience desde 0
        if($flag){
            $cont_filas++;
        }
    }

    return $submatriz;
}