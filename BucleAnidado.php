<?php
// Función para imprimir una pirámide de asteriscos
function Piramide($n) {
    // Bucle externo para cada fila
    for ($i = 1; $i <= $n; $i++) {
        // Bucle para imprimir espacios
        for ($espacios = 1; $espacios <= $n - $i; $espacios++) {
            echo " ";
        }
        for ($j = 1; $j <= (2 * $i - 1); $j++) {
            echo "*";
        }
        echo "\n";
    }
}
Piramide(5);
?>