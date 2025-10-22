<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Seleccionar mes</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body class="p-3">
  <form method="post">
    <label>Elige un mes:</label>
    <select name="mes" class="form-select w-auto d-inline-block">
      <?php
        // Genera aquí las opciones a partir del array de meses
        $meses=["Enero","Febrero", "Marzo","Abríl", "Mayo","Junio", "Julio","Agosto","Sepriembre","Octubre","Noviembre","Diciembre"];
        foreach ($meses as $mes) {
            echo "<option value='$mes'>$mes</option>";
        }

      ?>
    </select>
    <button type="submit" class="btn btn-primary ms-2">Enviar</button>
  </form>
  <?php
    // Aquí mostrarás el mes seleccionado cuando se envíe el formulario
    $mesSeleccionado = $_POST["mes"] ?? "";
    echo "Has seleccionado: $mesSeleccionado";

  ?>
</body>
</html>