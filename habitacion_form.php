<?php
require_once "models/Habitacion.php";
require_once "includes/funciones.php";

$habitacion = new Habitacion();
$errores = [];
$esEdicion = false;

// Si viene un id por GET, cargamos la habitación para editar
if (isset($_GET["id"])) {
    $esEdicion = $habitacion->buscarPorId((int)$_GET["id"]);
    if (!$esEdicion) {
        header("Location: habitaciones.php");
        exit;
    }
}

// Procesar envío del formulario (crear o actualizar)
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id = !empty($_POST["id"]) ? (int)$_POST["id"] : null;
    $esEdicion = $id !== null;

    $habitacion->setId($id);
    $habitacion->setNumero($_POST["numero"] ?? "");
    $habitacion->setTipo($_POST["tipo"] ?? "");
    $habitacion->setPrecio((float)($_POST["precio"] ?? 0));
    $habitacion->setDisponible(isset($_POST["disponible"]));

    $errores = $habitacion->validar();

    if (empty($errores)) {
        if ($esEdicion) {
            $habitacion->actualizar();
            header("Location: habitaciones.php?msg=actualizado");
        } else {
            $habitacion->crear();
            header("Location: habitaciones.php?msg=creado");
        }
        exit;
    }
}

$titulo = $esEdicion ? "Editar habitación" : "Nueva habitación";
$seccion = "habitaciones";
require "includes/header.php";
?>
<div class="contenedor angosto">
    <h1><?= $titulo ?></h1>

    <?php if (!empty($errores)): ?>
        <div class="alerta error">
            <ul><?php foreach ($errores as $err): ?><li><?= e($err) ?></li><?php endforeach; ?></ul>
        </div>
    <?php endif; ?>

    <form method="POST" class="formulario">
        <input type="hidden" name="id" value="<?= e($habitacion->getId()) ?>">

        <label>Número *</label>
        <input type="text" name="numero" maxlength="10" required value="<?= e($habitacion->getNumero()) ?>">

        <label>Tipo *</label>
        <select name="tipo" required>
            <option value="">-- Seleccione un tipo --</option>
            <?php foreach (Habitacion::TIPOS as $t): ?>
                <option value="<?= e($t) ?>" <?= $t === $habitacion->getTipo() ? "selected" : "" ?>><?= e($t) ?></option>
            <?php endforeach; ?>
        </select>

        <label>Precio por noche ($) *</label>
        <input type="number" name="precio" min="0.01" step="0.01" required
               value="<?= $habitacion->getPrecio() > 0 ? e($habitacion->getPrecio()) : "" ?>">

        <label class="check">
            <input type="checkbox" name="disponible" <?= $habitacion->getDisponible() ? "checked" : "" ?>>
            Disponible para reservas
        </label>

        <div class="botones">
            <button type="submit" class="btn verde"><?= $esEdicion ? "Actualizar" : "Guardar" ?></button>
            <a href="habitaciones.php" class="btn gris">Cancelar</a>
        </div>
    </form>
</div>
<?php require "includes/footer.php"; ?>
