<?php
// arreglos.php - Demostración de arreglos
$title = "Arreglos | Estructuras PHP";
include __DIR__ . "/includes/header.php";

// Indexado
$lenguajes = ["PHP", "JavaScript", "Python"];

// Asociativo
$alumno = [
  "nombre" => "Abner",
  "grupo" => "S3B",
  "promedio" => 92
];

// Multidimensional
$cursos = [
  ["nombre" => "Redes", "creditos" => 6, "aprobado" => true],
  ["nombre" => "Programación Web", "creditos" => 8, "aprobado" => false],
  ["nombre" => "Sistemas Operativos", "creditos" => 7, "aprobado" => true],
];
?>
<section class="card">
  <h2>Arreglo indexado</h2>
  <p>Lista de lenguajes:</p>
  <ul class="list">
    <?php foreach ($lenguajes as $lang): ?>
      <li><?php echo $lang; ?></li>
    <?php endforeach; ?>
  </ul>
</section>

<section class="card">
  <h2>Arreglo asociativo</h2>
  <p>Datos del alumno:</p>
  <table class="table">
    <tbody>
      <?php foreach ($alumno as $k => $v): ?>
        <tr><th><?php echo ucfirst($k); ?></th><td><?php echo $v; ?></td></tr>
      <?php endforeach; ?>
    </tbody>
  </table>
  <p>
    <?php
    // Condicional usando arreglo asociativo
    if ($alumno["promedio"] >= 90) {
      echo "Estado: Excelente rendimiento 🎉";
    } elseif ($alumno["promedio"] >= 70) {
      echo "Estado: Aprobado";
    } else {
      echo "Estado: Reprobado";
    }
    ?>
  </p>
</section>

<section class="card">
  <h2>Arreglo multidimensional</h2>
  <p>Tabla de cursos con condicional:</p>
  <table class="table">
    <thead><tr><th>Curso</th><th>Créditos</th><th>Estado</th></tr></thead>
    <tbody>
      <?php foreach ($cursos as $curso): ?>
        <tr>
          <td><?php echo $curso["nombre"]; ?></td>
          <td><?php echo $curso["creditos"]; ?></td>
          <td>
            <?php echo $curso["aprobado"] ? "Aprobado" : "Pendiente"; ?>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</section>

<?php include __DIR__ . "/includes/footer.php"; ?>
