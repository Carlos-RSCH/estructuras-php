<?php
// index.php - Página de inicio
$title = "Inicio | Estructuras PHP";
include __DIR__ . "/includes/header.php";

// Variables simples y funciones del sistema
$saludo = "¡Bienvenido/a!";
$hoy = date("l d/m/Y - H:i:s");
$temas = ["Condicionales", "Bucles", "Arreglos"];
?>
<section class="card">
  <h2>Inicio</h2>
  <p><?php echo $saludo; ?> Este mini sitio muestra ejemplos prácticos de <strong>estructuras de control</strong> y <strong>arreglos</strong> en PHP.</p>
  <p><span class="badge">Fecha/Hora del servidor:</span> <?php echo $hoy; ?></p>
  <p>Secciones disponibles (<?php echo count($temas); ?>): <?php echo implode(", ", $temas); ?>.</p>
</section>

<section class="card">
  <h3>¿Qué encontrarás?</h3>
  <ul class="list">
    <li>Uso de <strong>echo</strong>, variables y funciones como <code>date()</code> y <code>count()</code>.</li>
    <li>Demostraciones de <strong>if / elseif / else</strong> y <strong>switch</strong>.</li>
    <li>Bucles <strong>for</strong>, <strong>while</strong> y <strong>foreach</strong> para recorrer datos.</li>
    <li>Arreglos <em>indexados</em>, <em>asociativos</em> y <em>multidimensionales</em>.</li>
  </ul>
</section>

<section class="card small">
  <p>Tip: Este sitio reutiliza cabecera, menú y pie de página con <code>include()</code> desde <code>/includes/</code>.</p>
</section>

<?php include __DIR__ . "/includes/footer.php"; ?>
