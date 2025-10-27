<?php
/*
  1. Crea una variable llamada `$articulos`.
  
  2. Asigna a la variable un array principal que contendrá todos tus artículos.

  3. Dentro de este array, añade varios arrays, uno por cada artículo.
     ¡Sé creativo e invéntate al menos 4 artículos!

  4. Cada artículo debe ser un array asociativo con las siguientes claves (keys):
     - 'id': Un número único para identificar el artículo.
     - 'titulo': El título del artículo.
     - 'contenido': Un texto breve que resuma el artículo.
     - 'categoria': La categoría a la que pertenece ('tecnologia', 'viajes', 'otros').
*/

$articulos = [
    [
        'id' => 1,
        'titulo' => 'Las últimas novedades en IA',
        'contenido' => 'Exploramos los avances más recientes en inteligencia artificial y sus aplicaciones.',
        'categoria' => 'tecnologia'
    ],
    [
        'id' => 2,
        'titulo' => 'Viaje por la Patagonia',
        'contenido' => 'Descubre los paisajes impresionantes y rutas más recomendadas en la Patagonia argentina.',
        'categoria' => 'viajes'
    ],
    [
        'id' => 3,
        'titulo' => 'Consejos para trabajar desde casa',
        'contenido' => 'Guía práctica para mantener la productividad y el bienestar mientras teletrabajas.',
        'categoria' => 'otros'
    ],
    [
        'id' => 4,
        'titulo' => 'Top 5 gadgets de 2025',
        'contenido' => 'Un repaso a los gadgets tecnológicos más interesantes y útiles del año.',
        'categoria' => 'tecnologia'
    ]
];


?>

