# Práctica evaluable RA2-RA3: Blog de artículos con múltiples páginas

Crea un blog sencillo que muestre una lista de artículos y permita consultarlos por categoría o individualmente. Deberás crear al menos los siguientes ficheros:

1. header.php: contiene la estructura básica de la página (<!DOCTYPE html>, <html>, <head>) con la referencia a Bootstrap y la apertura de <body>. Este archivo se incluirá en todas las páginas con include.

2. nav.php: contiene una barra de navegación con enlaces a la página de inicio (index.php) y a las páginas de categoría que se pasarán por GET (categoria.php?cat=tecnologia, categoria.php?cat=viajes, etc.).

3. footer.php: contiene el pie de página y cierra las etiquetas <body> y </html>. Se incluye con include.

4. datos.php: define un array $articulos donde cada elemento es un array asociativo con claves como id, titulo, contenido y categoria. Este archivo se incluirá con require_once en las páginas que necesiten los datos, ya que su ausencia detendría la ejecución.

5. index.php: incluye los archivos comunes (header.php, nav.php y footer.php) y datos.php. Utiliza un bucle foreach para recorrer el array de artículos y mostrar un resumen de cada uno (título y primeras palabras del contenido) con un enlace a post.php?id=.... Añade comentarios explicando cada paso.

6. categoria.php: recibe un parámetro cat por $_GET. Incluye los ficheros comunes y datos.php, filtra el array de artículos por la categoría recibida y los muestra en una lista. Utiliza un condicional para comprobar si la categoría existe. Añade comentarios detallados.

7. post.php: recibe un parámetro id por $_GET. Incluye los ficheros comunes y datos.php, busca el artículo con el identificador dado y muestra su contenido completo. Si el artículo no existe, muestra un mensaje de error. Añade comentarios.

Recuerda que include genera un aviso si el archivo no existe pero permite que el script continúe, mientras que require y require_once provocan un error fatal y detienen la ejecución si el archivo no se encuentra. Utiliza comentarios en cada archivo para indicar el propósito de la inclusión.
