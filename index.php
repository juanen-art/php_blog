<?php
/*
  1. Incluye los archivos necesarios al principio:
     - 'header.php' y 'nav.php' con `include`.
     - 'datos.php' con `require_once` para asegurar que los datos estén disponibles.

  2. Crea la sección principal del contenido con una etiqueta `<main>` y un título `<h1>`.

  3. Inicia un bloque de código PHP para recorrer el array `$articulos`.
     - Usa un bucle `foreach` para procesar cada `$articulo` del array.

  4. Dentro del bucle, por cada artículo:
     - Crea una variable `$resumen` que contenga los primeros 100 caracteres del contenido del artículo. Usa la función `substr()` y añade "..." al final.
     - Imprime con `echo` una estructura HTML:
       - Un `<div>` para envolver el artículo.
       - El título del artículo dentro de un `<h3>`.
       - El `$resumen` dentro de un párrafo `<p>`.
       - Un enlace `<a>` con el texto "Leer más" que apunte a `post.php`.
       - Asegúrate de que el enlace pase el `id` del artículo en la URL (ej: post.php?id=1).

  5. Después de cerrar el bucle y la etiqueta `<main>`, incluye el archivo 'footer.php' para finalizar la página.
*/
include('header.php');
include('nav.php');
require_once('datos.php');

   echo("<main>");

      
       echo"<h3> Título principal </h3>";
   

      foreach ($articulos as $articulo) {

         $resumen = substr($articulo['contenido'],0, 100)."...";

         echo "<h2>" . $articulo['titulo'] . "</h2>";
         echo "<p>" . $resumen . "</p>";
         echo "<p><strong>Categoría:</strong> " . $articulo['categoria'] . "</p>";
         echo "<a href= post.php?id=1>Leer más...</a>"  ;
}

      
   echo"</main>";
include('footer.php')

?>


