<?php
/*
  1. Incluye los archivos 'header.php', 'nav.php' y 'datos.php'.

  2. Crea la etiqueta `<main>` para el contenido principal.

  3. Inicia un bloque PHP y comprueba con `isset()` si existe el parámetro 'cat' en la URL (`$_GET['cat']`).
     - Este será el bloque principal. Añade un `else` para el caso de que no se especifique una categoría.

  4. En el bloque `else`:
     - Muestra un mensaje de error indicando que no se ha especificado una categoría.

  5. En el bloque `if (isset($_GET['cat']))`:
     - Guarda el valor de `$_GET['cat']` en una variable `$categoria`.
     - Muestra un título `<h1>` con el nombre de la categoría (usa `htmlspecialchars()` por seguridad).
     - Inicializa una variable contador `$encontrados` a 0.

  6. Dentro del mismo `if`, recorre el array `$articulos` con un `foreach`.
     - En cada iteración, comprueba si la `'categoria'` del artículo es igual a la `$categoria` de la URL.
     - Si coinciden:
       - Incrementa el contador `$encontrados`.
       - Muestra el título, un resumen del contenido y un enlace "Leer más" que apunte a `post.php` con el `id` del artículo (igual que en index.php).

  7. Después del bucle `foreach`, comprueba si el contador `$encontrados` sigue siendo 0.
     - Si es así, muestra un mensaje de advertencia indicando que no se encontraron artículos.

  8. Cierra el `<main>` e incluye el 'footer.php'.
*/

include('header.php');
include('nav.php');
include('datos.php');

echo "<main>";

if (isset($_GET['cat'])) {

    $categoria = $_GET['cat'];
    echo "<h1>Categoría: " . htmlspecialchars($categoria) . "</h1>";

    $encontrados = 0;

    foreach ($articulos as $articulo) {

        if ($articulo['categoria'] == $categoria) {

            $encontrados++;

        

            echo "<h2>" . $articulo['titulo'] . "</h2>";
            echo "<p><strong>Categoría:</strong> " . $articulo['categoria'] . "</p>";
            echo "<a href='post.php?id=" . $articulo['id'] . "'>Leer más...</a><hr>";
        }
    }

    if ($encontrados == 0) {
        echo "<p>No se encontraron artículos en esta categoría.</p>";
    }

} else {
    echo "<p>No se ha especificado la categoría.</p>";
}

echo "</main>";

include('footer.php');


?>
