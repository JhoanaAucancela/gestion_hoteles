<?php
require_once "models/Reserva.php";

if ($_SERVER["REQUEST_METHOD"] === "POST" && !empty($_POST["id"])) {
    $reserva = new Reserva();
    $reserva->eliminar((int)$_POST["id"]);
    header("Location: reservas.php?msg=eliminado");
    exit;
}

header("Location: reservas.php");
exit;
