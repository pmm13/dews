<?php 
    declare(strict_types = 1);

    function costeSuma(array $numeros): int{
        $esfuerzo = 0;
        $suma = 0;
        if (count($numeros) == 0){
            throw new Exception("El array debe contener valores");
        }
        // Excepción si hay un valor que no sea int
        for($i = 1; $i < count($numeros); $i++){
            if(!is_int($numeros[$i])){
                throw new Exception("El array debe contener valores numéricos exclusivamente");
            }
        }

        sort($numeros);
        $suma = $numeros[0];
        for ($i = 1; $i < count($numeros); $i++){
            $suma += $numeros[$i];
            $esfuerzo += $suma; 
        }
        echo "La suma es: " . $suma . "<br>";
        return $esfuerzo;
    }

    
    try {
        //$numeros = [1, 2, 3];
        //$numeros = [6, 5, 7];
        $numeros = [1, 4, 8, 10];
        $numeros = [1, "aza", 3];

        echo "El esfuerzo es: " .costeSuma($numeros);
    }
    catch(Exception $e){
        echo "ERROR: " . $e->getMessage();
    }