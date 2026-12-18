<?php
require_once "models/Habitacion.php";

if ($_SERVER["REQUEST_METHOD"] === "POST" && !empty($_POST["id"])) {
    $habitacion = new Habitacion();
    $ok = $habitacion->eliminar((int)$_POST["id"]);
    header("Location: habitaciones.php?msg=" . ($ok ? "eliminado" : "en_uso"));
    exit;
}

header("Location: habitaciones.php");
exit;
