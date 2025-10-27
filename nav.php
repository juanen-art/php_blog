<!--
  1. Crea la barra de navegación principal con la etiqueta <nav>.
     - Usa las clases de Bootstrap "nav", "nav-pills" y "mb-3" para darle estilo de pestañas y un margen inferior.

  2. Dentro de la navegación, crea una lista no ordenada <ul> para agrupar los enlaces.

  3. Añade cuatro elementos de lista <li>, uno para cada sección del menú.

  4. Dentro de cada elemento, crea un enlace <a> con la clase "nav-link".
     - El primer enlace "Inicio" debe apuntar a "index.php".
     - Los otros enlaces ("Tecnología", "Viajes", "Otros") deben apuntar a "categoria.php", pasando la categoría como un parámetro en la URL (ej: ?cat=tecnologia).
-->

<nav>
      <ul class="nav nav-pills mb-3">
         <li><a href="index.php" class="nav-link">Inicio</a></li>
         <li><a href="?cat=tecnologia" class="nav-link">Tecnología</a></li>
         <li><a href="?cat=Viajes" class="nav-link">Viajes</a></li>
         <li><a href="?cat=Otros" class="nav-link">Otros</a></li>
      </ul>
</nav>

