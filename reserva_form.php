<?php
require_once "models/Reserva.php";
require_once "models/Habitacion.php";
require_once "models/Huesped.php";
require_once "includes/funciones.php";

$reserva = new Reserva();
$errores = [];
$esEdicion = false;

// Si viene un id por GET, cargamos la reserva para editar
if (isset($_GET["id"])) {
    $esEdicion = $reserva->buscarPorId((int)$_GET["id"]);
    if (!$esEdicion) {
        header("Location: reservas.php");
        exit;
    }
} elseif (isset($_GET["habitacion"])) {
    // Habitación preseleccionada desde el panel de inicio
    $reserva->setHabitacionId((int)$_GET["habitacion"]);
}

// Procesar envío del formulario (crear o actualizar)
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id = !empty($_POST["id"]) ? (int)$_POST["id"] : null;
    $esEdicion = $id !== null;

    $reserva->setId($id);
    $reserva->setHabitacionId((int)($_POST["habitacion_id"] ?? 0));
    $reserva->setHuespedId((int)($_POST["huesped_id"] ?? 0));
    $reserva->setFechaEntrada($_POST["fecha_entrada"] ?? "");
    $reserva->setFechaSalida($_POST["fecha_salida"] ?? "");

    $errores = $reserva->validar();

    if (empty($errores)) {
        if ($esEdicion) {
            $reserva->actualizar();
            header("Location: reservas.php?msg=actualizado");
        } else {
            $reserva->crear();
            header("Location: reservas.php?msg=creado");
        }
        exit;
    }
}

// Listas para los <select>: solo habitaciones en servicio (o la que ya tiene la reserva)
$habitaciones = array_filter(
    (new Habitacion())->listar(),
    fn($h) => $h["disponible"] || $h["habitacion_id"] == $reserva->getHabitacionId()
);
$huespedes = (new Huesped())->listar();

$titulo = $esEdicion ? "Editar reserva" : "Nueva reserva";
$seccion = "reservas";
require "includes/header.php";
?>
<div class="contenedor angosto">
    <h1><?= $titulo ?></h1>

    <?php if (!empty($errores)): ?>
        <div class="alerta error">
            <ul><?php foreach ($errores as $err): ?><li><?= e($err) ?></li><?php endforeach; ?></ul>
        </div>
    <?php endif; ?>

    <?php if (empty($habitaciones) || empty($huespedes)): ?>
        <div class="alerta error">Debe registrar al menos una habitación disponible y un huésped antes de crear reservas.</div>
    <?php endif; ?>

    <form method="POST" class="formulario">
        <input type="hidden" name="id" value="<?= e($reserva->getId()) ?>">

        <label>Habitación *</label>
        <select name="habitacion_id" id="habitacion" required>
            <option value="">-- Seleccione una habitación --</option>
            <?php foreach ($habitaciones as $h): ?>
                <option value="<?= $h["habitacion_id"] ?>" data-precio="<?= e($h["precio"]) ?>"
                    <?= $h["habitacion_id"] == $reserva->getHabitacionId() ? "selected" : "" ?>>
                    <?= e($h["numero"]) ?> – <?= e($h["tipo"]) ?> (<?= dinero($h["precio"]) ?> / noche)
                </option>
            <?php endforeach; ?>
        </select>

        <label>Huésped *</label>
        <select name="huesped_id" required>
            <option value="">-- Seleccione un huésped --</option>
            <?php foreach ($huespedes as $g): ?>
                <option value="<?= $g["huesped_id"] ?>" <?= $g["huesped_id"] == $reserva->getHuespedId() ? "selected" : "" ?>>
                    <?= e($g["apellido"] . ", " . $g["nombre"]) ?> (<?= e($g["email"]) ?>)
                </option>
            <?php endforeach; ?>
        </select>

        <div class="fila">
            <div>
                <label>Fecha de entrada *</label>
                <input type="date" name="fecha_entrada" id="entrada" required value="<?= e($reserva->getFechaEntrada()) ?>">
            </div>
            <div>
                <label>Fecha de salida *</label>
                <input type="date" name="fecha_salida" id="salida" required value="<?= e($reserva->getFechaSalida()) ?>">
            </div>
        </div>

        <p class="tenue" id="resumen" style="margin-top: 12px;"></p>

        <div class="botones">
            <button type="submit" class="btn verde"><?= $esEdicion ? "Actualizar" : "Reservar" ?></button>
            <a href="reservas.php" class="btn gris">Cancelar</a>
        </div>
    </form>
</div>
<script>
// Vista previa del total (el valor definitivo lo calcula el servidor)
function actualizarResumen() {
    const opcion = document.getElementById("habitacion").selectedOptions[0];
    const entrada = new Date(document.getElementById("entrada").value);
    const salida = new Date(document.getElementById("salida").value);
    const noches = Math.round((salida - entrada) / 86400000);
    const resumen = document.getElementById("resumen");
    if (opcion && opcion.dataset.precio && noches > 0) {
        const total = noches * parseFloat(opcion.dataset.precio);
        resumen.textContent = noches + " noche(s) – Total estimado: $" + total.toFixed(2);
    } else {
        resumen.textContent = "";
    }
}
["habitacion", "entrada", "salida"].forEach(id => document.getElementById(id).addEventListener("change", actualizarResumen));
actualizarResumen();
</script>
<?php require "includes/footer.php"; ?>
