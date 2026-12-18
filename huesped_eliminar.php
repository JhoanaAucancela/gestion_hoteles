<?php
require_once "models/Huesped.php";

if ($_SERVER["REQUEST_METHOD"] === "POST" && !empty($_POST["id"])) {
    $huesped = new Huesped();
    $ok = $huesped->eliminar((int)$_POST["id"]);
    header("Location: huespedes.php?msg=" . ($ok ? "eliminado" : "en_uso"));
    exit;
}

header("Location: huespedes.php");
exit;
