<?php
// condicionales.php - Demostración de condicionales
$title = "Condicionales | Estructuras PHP";
include __DIR__ . "/includes/header.php";

// Datos de ejemplo
$edad = 19;
$usuario = ["nombre" => "Abner", "rol" => "estudiante", "activo" => true];
$dia = date("N"); // 1 (Lun) - 7 (Dom)
?>
<section class="card">
  <h2>If / Elseif / Else</h2>
  <p><strong>Edad:</strong> <?php echo $edad; ?></p>
  <p>
  <?php
  // if / elseif / else
  if ($edad < 18) {
    echo "Eres menor de edad.";
  } elseif ($edad >= 18 && $edad < 65) {
    echo "Eres adulto/a.";
  } else {
    echo "Eres adulto/a mayor.";
  }
  ?>
  </p>
  <hr />
  <p>
  <?php
  // Condición compuesta con arreglo asociativo
  if ($usuario["activo"] && $usuario["rol"] === "estudiante") {
    echo "Usuario activo con rol de estudiante: acceso concedido.";
  } else {
    echo "Acceso restringido.";
  }
  ?>
  </p>
</section>

<section class="card">
  <h2>Switch</h2>
  <p><strong>Día de la semana (1-7):</strong> <?php echo $dia; ?></p>
  <p>
  <?php
  // switch
  switch ($dia) {
    case 1: echo "Lunes"; break;
    case 2: echo "Martes"; break;
    case 3: echo "Miércoles"; break;
    case 4: echo "Jueves"; break;
    case 5: echo "Viernes"; break;
    case 6: 
    case 7: echo "Fin de semana"; break;
    default: echo "Valor no válido";
  }
  ?>
  </p>
</section>

<?php include __DIR__ . "/includes/footer.php"; ?>
