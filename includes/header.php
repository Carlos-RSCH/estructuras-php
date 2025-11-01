<?php
// includes/header.php
// Cabecera HTML reutilizable para todas las páginas
date_default_timezone_set('America/Merida'); // Zona horaria sugerida
?><!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title><?php echo $title ?? "Estructuras PHP"; ?></title>
  <link rel="stylesheet" href="/css/styles.css" />
</head>
<body>
<header class="site-header">
  <h1>Estructuras de Control y Arreglos en PHP</h1>
  <p class="subtitle">Mini sitio demostrativo (if/elseif/else/switch, for/while/foreach, arreglos)</p>
</header>
<?php include __DIR__ . '/menu.php'; ?>
<main class="container">
