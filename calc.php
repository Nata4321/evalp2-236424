<?php
// calc.php
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio 2 – Figuras</title>
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
    <div class="container py-5">
        <div class="card shadow-lg mx-auto" style="max-width: 500px; border-radius: 20px;">
            <div class="card-body">
                <h3 class="text-center mb-4 text-primary">📐 Ejercicio 2 – Área y Volumen</h3>

                <!-- Formulario para Rectángulo -->
                <form method="POST">
                    <h5 class="text-secondary">Rectángulo</h5>
                    <div class="mb-3">
                        <label for="base" class="form-label">Base (b):</label>
                        <input type="number" name="base" id="base" class="form-control" placeholder="Ingresa la base"
                            required step="any">
                    </div>
                    <div class="mb-3">
                        <label for="altura" class="form-label">Altura (h):</label>
                        <input type="number" name="altura" id="altura" class="form-control"
                            placeholder="Ingresa la altura" required step="any">
                    </div>

                    <!-- Formulario para Cilindro -->
                    <h5 class="text-secondary mt-4">Cilindro</h5>
                    <div class="mb-3">
                        <label for="radio" class="form-label">Radio (r):</label>
                        <input type="number" name="radio" id="radio" class="form-control" placeholder="Ingresa el radio"
                            required step="any">
                    </div>
                    <div class="mb-3">
                        <label for="alturaC" class="form-label">Altura (h):</label>
                        <input type="number" name="alturaC" id="alturaC" class="form-control"
                            placeholder="Ingresa la altura" required step="any">
                    </div>

                    <button type="submit" class="btn btn-success w-100 mt-3">Calcular</button>
                </form>

                <?php
        if ($_POST) {
          // Rectángulo
          $b = $_POST['base'];
          $h = $_POST['altura'];

          if ($b > 0 && $h > 0) {
            $areaRect = $b * $h;
            $perimetroRect = 2 * ($b + $h);
            echo "<div class='alert alert-info mt-4'>
                    <h6>📏 Rectángulo:</h6>
                    Área: $areaRect <br>
                    Perímetro: $perimetroRect
                  </div>";
          } else {
            echo "<div class='alert alert-danger mt-4'>Valores del rectángulo no válidos.</div>";
          }

          // Cilindro
          $r = $_POST['radio'];
          $hC = $_POST['alturaC'];

          if ($r > 0 && $hC > 0) {
            $areaCil = 2 * pi() * $r * ($r + $hC);
            $volumenCil = pi() * $r**2 * $hC;
            $areaCil = round($areaCil, 2);
            $volumenCil = round($volumenCil, 2);
            echo "<div class='alert alert-primary mt-4'>
                    <h6>🛢 Cilindro:</h6>
                    Área: $areaCil <br>
                    Volumen: $volumenCil
                  </div>";
          } else {
            echo "<div class='alert alert-danger mt-4'>Valores del cilindro no válidos.</div>";
          }
        }
        ?>

                <div class="text-center mt-4">
                    <a href="dashboard.php" class="btn btn-outline-secondary">⬅ Volver al menú</a>
                </div>

            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>