<?php
/*
  1. Incluye los archivos 'header.php', 'nav.php' y 'datos.php'.

  2. Abre la etiqueta `<main>` para el contenido principal.

  3. Inicia un bloque PHP para verificar con `isset()` si se ha pasado un 'id' en la URL (`$_GET['id']`).
     - Prepara un `else` para el caso de que no se reciba el 'id'.

  4. En el bloque `else`:
     - Muestra un mensaje de error indicando que no se ha especificado un artículo.

  5. En el bloque `if (isset($_GET['id']))`:
     - Guarda el `id` en una variable, convirtiéndolo a entero `(int)` por seguridad.
     - Crea una variable de control, por ejemplo `$encontrado = false;`.
     - Recorre el array `$articulos` con un `foreach`.

  6. Dentro del `foreach`:
     - Comprueba si el `id` del artículo actual coincide con el `id` de la URL.
     - Si coinciden:
       - Cambia la variable `$encontrado` a `true`.
       - Muestra el título completo en un `<h1>` y el contenido completo en un `<p>`.
       - Usa `break;` para detener el bucle, ya que has encontrado el artículo.
    
  7. Después del bucle, comprueba si la variable `$encontrado` sigue siendo `false`.
     - Si es `false`, muestra un mensaje de error indicando que el artículo no existe.

  8. Cierra la etiqueta `</main>` e incluye el 'footer.php'.
*/


?>

