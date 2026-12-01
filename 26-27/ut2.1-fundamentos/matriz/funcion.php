<?php 

/**
 *  @param $matriz 
 *  @param $matriz 
 * 
 * @return 
 */
function submatriz(array $matriz, array $coordenadas): array{
    $submatriz = [];
    $cont = 0;
    for($fila = 0; $fila < count($matriz); $fila++ ){
        for($col = 0; $col < count($matriz[$fila]); $col++ ){
            if($fila >= $coordenadas[0] && $fila <= $coordenadas[1]){      
                if($col >= $coordenadas[2] && $col <= $coordenadas[3]){
                    $submatriz[$cont][] = $matriz[$fila][$col];
                }
                $cont++;
                //echo $matriz[$fila][$col] . " ";
            }       
        }
        //echo "<br>";
    }

    return $submatriz;
}