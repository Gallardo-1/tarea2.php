<?php

function generarFibonnacci($n){
    $fibonnacci= [];
    //inicamos la funcion y de igual manera creamos un array vacio

    //hacemos una funcion que retorne 0 si los numeros son menores o iguales a 0
    if($n <= 0)
        return $fibonnacci;
    $fibonnacci[] = 0;
//lo mismo que el anterior pero retornara 1
    if($n == 1) 
        return $fibonnacci;

    $fibonnacci[] = 1;

    //hacemos que el array se vaya sumando asi mismo con los ultimos 2 valores
    for($i=2; $i=$n; $i++){
        $fibonnacci[] = $fibonnacci[$i -1] + $fibonnacci[$i -2]; 
    }
    return 
    $fibonnacci;

}

print_r(generarFibonnacci(10));



//Creamos la funcion e inicializamos la variable 
function esPrimo($numero){
    //verificamos que el user no ponga numeros menores o iguales a 1
    if($numero <= 1 ) return false;
    $divisores = 0;
    for($i=1; $i <= $numero; $i++)
        //hacemos una formula que verifique que numeros dan residuo 0
    if($numero % $i == 0) {
        //si dan 0 los guardmaos si no return false
        $divisores++;
        
    }
    //retornamos cuando divisores tenga 2 
    return $divisores == 2;
}
//hacemos una funcion para imprimir en pantalla que mande a llamar la otra funcion y poner si es primo o no
function imprimirEnConsola($numero){
   echo esPrimo($numero) ? "Es primo\n" : "No es primo\n";
}

imprimirEnConsola(7);
imprimirEnConsola(9);


function esPalindromoArray($texto) {
    //limpiamos la cadena y hacemos que todos los caracteres sean minusculas
    $limpio = strtolower(str_replace(' ', '', $texto));
    //convertimos la variable limpio en array para poder ejecutar una propiedad de arrays
    $array = str_split($limpio);
    //verificamos si array al reves es igual que normal
    return $array === array_reverse($array);
}

?>