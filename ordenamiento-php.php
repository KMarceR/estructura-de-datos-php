<?php
header('Content-Type: text/html; charset=utf-8');

/**
 * -------------------------------------------------------------------------
 * Problema 1: Bubble Sort (Orden Descendente)
 * -------------------------------------------------------------------------
 *
 * @param array &$arr El arreglo de números a ordenar.
 */
function bubbleSortDescendente(array &$arr)
{
    $n = count($arr);
    for ($i = 0; $i < $n - 1; $i++) {
        $intercambiado = false;

        // Bucle interno para las comparaciones
        for ($j = 0; $j < $n - $i - 1; $j++) {

            // Comparamos el elemento actual con el siguiente.

            if ($arr[$j] < $arr[$j + 1]) {
                $temp = $arr[$j];
                $arr[$j] = $arr[$j + 1];
                $arr[$j + 1] = $temp;

                $intercambiado = true;
            }
        }

        // Optimización: Si no hubo intercambios en esta pasada, el arreglo ya está ordenado y podemos salir del bucle externo.
        if (!$intercambiado) {
            break;
        }
    }
}


/**
 * -------------------------------------------------------------------------
 * Problema 2: Merge Sort (Orden Alfabético)
 * -------------------------------------------------------------------------
 *
 * @param array $arr El arreglo de palabras a ordenar.
 * @return array Un nuevo arreglo ordenado.
 */
function mergeSort(array $arr)
{
    if (count($arr) <= 1) {
        return $arr;
    }

    $mitad = (int)(count($arr) / 2);
    $izquierda = array_slice($arr, 0, $mitad);
    $derecha = array_slice($arr, $mitad);

    $izquierda_ordenada = mergeSort($izquierda);
    $derecha_ordenada = mergeSort($derecha);

    // Usamos una función auxiliar 'merge' para combinar las mitades ordenadas
    return merge($izquierda_ordenada, $derecha_ordenada);
}

/**
 * Función auxiliar para Merge Sort.
 * Combina dos arreglos YA ORDENADOS en uno solo, también ordenado.
 *
 * @param array $izquierda Arreglo izquierdo ordenado.
 * @param array $derecha Arreglo derecho ordenado.
 * @return array Arreglo combinado y ordenado.
 */
function merge(array $izquierda, array $derecha)
{
    $resultado = [];

    // Índices para recorrer $izquierda y $derecha
    $idx_izq = 0;
    $idx_der = 0;

    while ($idx_izq < count($izquierda) && $idx_der < count($derecha)) {

        if ($izquierda[$idx_izq] <= $derecha[$idx_der]) {
            $resultado[] = $izquierda[$idx_izq];
            $idx_izq++;
        } else {
            // El de la derecha es menor
            $resultado[] = $derecha[$idx_der];
            $idx_der++;
        }
    }

    // Agregar lo que sobre de la izquierda
    while ($idx_izq < count($izquierda)) {
        $resultado[] = $izquierda[$idx_izq];
        $idx_izq++;
    }

    // Agregar lo que sobre de la derecha
    while ($idx_der < count($derecha)) {
        $resultado[] = $derecha[$idx_der];
        $idx_der++;
    }

    return $resultado;
}


/**
 * -------------------------------------------------------------------------
 * Problema 3: Insertion Sort (Orden Alfabético)
 * -------------------------------------------------------------------------
 *
 * @param array &$arr El arreglo de nombres a ordenar.
 */
function insertionSort(array &$arr)
{
    $n = count($arr);

    for ($i = 1; $i < $n; $i++) {

        $llave = $arr[$i];

        // $j es el último índice de la parte ordenada
        $j = $i - 1;

        while ($j >= 0 && $arr[$j] > $llave) {
            $arr[$j + 1] = $arr[$j];
            $j = $j - 1;
        }

        $arr[$j + 1] = $llave;
    }
}

?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Resultados de Algoritmos de Ordenamiento</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            padding: 20px;
        }

        h1 {
            color: #333;
        }

        h2 {
            color: #555;
            border-bottom: 1px solid #ccc;
            padding-bottom: 5px;
        }

        code {
            background-color: #f4f4f4;
            padding: 2px 5px;
            border-radius: 3px;
            display: block;
            margin: 10px 0;
        }
    </style>
</head>

<body>
    <h1>Resultados de los Ejercicios de Ordenamiento</h1>

    <h2>1. Bubble Sort (Descendente)</h2>
    <?php
    // Lista con duplicados y negativos
    $numeros = [5, -2, 10, 0, -8, 15, 5, 3];
    ?>
    <p>Lista original:</p>
    <code><?php echo implode(", ", $numeros); ?></code>

    <?php
    // Llamamos a la función.
    bubbleSortDescendente($numeros);
    ?>

    <p>Lista ordenada (descendente):</p>
    <code><?php echo implode(", ", $numeros); ?></code>


    <h2>2. Merge Sort (Alfabético)</h2>
    <?php
    $palabras = ["manzana", "banana", "kiwi", "fresa", "uva", "albaricoque", "pera", "sandia"];
    ?>
    <p>Lista original:</p>
    <code><?php echo implode(", ", $palabras); ?></code>

    <?php
    // Merge Sort DEVUELVE un nuevo arreglo,
    $palabras_ordenadas = mergeSort($palabras);
    ?>

    <p>Lista ordenada (alfabético):</p>
    <code><?php echo implode(", ", $palabras_ordenadas); ?></code>


    <h2>3. Insertion Sort (Alfabético)</h2>
    <?php
    $nombres = ["Garcia", "Rodriguez", "Martinez", "Perez", "Sanchez", "Gomez", "Alvarez", "Fernandez"];
    ?>
    <p>Lista original:</p>
    <code><?php echo implode(", ", $nombres); ?></code>

    <?php
    insertionSort($nombres);
    ?>

    <p>Lista ordenada (alfabético):</p>
    <code><?php echo implode(", ", $nombres); ?></code>

</body>

</html>