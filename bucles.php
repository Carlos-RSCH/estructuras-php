<?php
// bucles.php - Demostración de bucles
$title = "Bucles | Estructuras PHP";
include __DIR__ . "/includes/header.php";

$numeros = [2, 4, 6, 8, 10];
$frutas = ["manzana", "plátano", "uva", "mango"];
?>
<section class="card">
  <h2>for</h2>
  <p>Recorremos un arreglo indexado y mostramos una tabla:</p>
  <table class="table">
    <thead><tr><th>#</th><th>Valor</th><th>Cuadrado</th></tr></thead>
    <tbody>
    <?php for ($i = 0; $i < count($numeros); $i++): ?>
      <tr>
        <td><?php echo $i; ?></td>
        <td><?php echo $numeros[$i]; ?></td>
        <td><?php echo $numeros[$i] * $numeros[$i]; ?></td>
      </tr>
    <?php endfor; ?>
    </tbody>
  </table>
</section>

<section class="card">
  <h2>while</h2>
  <p>Sumamos valores hasta que la suma supere 15:</p>
  <pre><?php
  $suma = 0;
  $idx = 0;
  while ($suma <= 15 && $idx < count($numeros)) {
    $suma += $numeros[$idx];
    echo "Agrego {$numeros[$idx]} → suma = {$suma}\n";
    $idx++;
  }
  ?></pre>
</section>

<section class="card">
  <h2>foreach</h2>
  <p>Recorremos un arreglo de frutas (indexado):</p>
  <ul class="list">
    <?php foreach ($frutas as $i => $f): ?>
      <li><?php echo "#{$i}: {$f}"; ?></li>
    <?php endforeach; ?>
  </ul>
</section>

<?php include __DIR__ . "/includes/footer.php"; ?>
