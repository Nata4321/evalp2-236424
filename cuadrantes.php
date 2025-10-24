<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Identificación de Cuadrantes</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light p-5">
  <div class="container">
    <h3 class="text-center mb-4">Identificación de Cuadrantes</h3>
    <form method="POST" class="card p-4 shadow-sm">
      <div class="mb-3">
        <label>Coordenada X</label>
        <input type="number" name="x" class="form-control" required>
      </div>
      <div class="mb-3">
        <label>Coordenada Y</label>
        <input type="number" name="y" class="form-control" required>
      </div>
      <button class="btn btn-primary w-100">Identificar cuadrante</button>
    </form>
    <?php
    if ($_POST) {
      $x = $_POST['x'];
      $y = $_POST['y'];
      if ($x == 0 && $y == 0) $msg = "El punto está en el origen (0,0)";
      elseif ($x == 0) $msg = "El punto está sobre el eje Y";
      elseif ($y == 0) $msg = "El punto está sobre el eje X";
      elseif ($x > 0 && $y > 0) $msg = "I Cuadrante";
      elseif ($x < 0 && $y > 0) $msg = "II Cuadrante";
      elseif ($x < 0 && $y < 0) $msg = "III Cuadrante";
      else $msg = "IV Cuadrante";
      echo "<div class='alert alert-info mt-3'>$msg</div>";
    }
    ?>
  </div>
</body>
</html>