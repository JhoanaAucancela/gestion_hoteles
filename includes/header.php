<?php // Encabezado común: recibe $titulo y $seccion desde cada página ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($titulo) ?> | Gestión de Hoteles</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
<nav class="menu">
    <span class="marca">Gestión de Hoteles</span>
    <a href="index.php" class="<?= $seccion === "inicio" ? "activo" : "" ?>">Inicio</a>
    <a href="habitaciones.php" class="<?= $seccion === "habitaciones" ? "activo" : "" ?>">Habitaciones</a>
    <a href="huespedes.php" class="<?= $seccion === "huespedes" ? "activo" : "" ?>">Huéspedes</a>
    <a href="reservas.php" class="<?= $seccion === "reservas" ? "activo" : "" ?>">Reservas</a>
</nav>
