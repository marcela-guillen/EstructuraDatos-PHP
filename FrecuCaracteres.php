<?php
// Función para contar la frecuencia de caracteres en un texto
function frecuCaracteres($texto) {
    
    $frecuencia = [];
    for ($i = 0; $i < strlen($texto); $i++) {
        $c = $texto[$i];
        if (!isset($frecuencia[$c])) $frecuencia[$c] = 0;
        $frecuencia[$c]++;
    }
    return $frecuencia;
}
print_r(frecuCaracteres("Hola Mundo"));
?>