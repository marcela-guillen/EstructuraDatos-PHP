    <?php
    // Función para sumar números pares en una lista
function sumaNumPares($array) {
    $suma = 0;
    foreach ($array as $num) {
        if ($num % 2 == 0) $suma += $num;
    }
    return $suma;
}

echo sumaNumPares([1, 2, 3, 4, 5, 7, 8, 9, 10]);
?>