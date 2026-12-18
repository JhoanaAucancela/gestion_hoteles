<?php
require_once "models/Huesped.php";
require_once "includes/funciones.php";

$huesped = new Huesped();
$errores = [];
$esEdicion = false;

// Si viene un id por GET, cargamos el huésped para editar
if (isset($_GET["id"])) {
    $esEdicion = $huesped->buscarPorId((int)$_GET["id"]);
    if (!$esEdicion) {
        header("Location: huespedes.php");
        exit;
    }
}

// Procesar envío del formulario (crear o actualizar)
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id = !empty($_POST["id"]) ? (int)$_POST["id"] : null;
    $esEdicion = $id !== null;

    $huesped->setId($id);
    $huesped->setNombre($_POST["nombre"] ?? "");
    $huesped->setApellido($_POST["apellido"] ?? "");
    $huesped->setEmail($_POST["email"] ?? "");
    $huesped->setTelefono($_POST["telefono"] ?? "");

    $errores = $huesped->validar();

    if (empty($errores)) {
        if ($esEdicion) {
            $huesped->actualizar();
            header("Location: huespedes.php?msg=actualizado");
        } else {
            $huesped->crear();
            header("Location: huespedes.php?msg=creado");
        }
        exit;
    }
}

$titulo = $esEdicion ? "Editar huésped" : "Nuevo huésped";
$seccion = "huespedes";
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
        <input type="hidden" name="id" value="<?= e($huesped->getId()) ?>">

        <label>Nombre *</label>
        <input type="text" name="nombre" maxlength="100" required value="<?= e($huesped->getNombre()) ?>">

        <label>Apellido *</label>
        <input type="text" name="apellido" maxlength="100" required value="<?= e($huesped->getApellido()) ?>">

        <label>Email *</label>
        <input type="email" name="email" maxlength="120" required value="<?= e($huesped->getEmail()) ?>">

        <label>Teléfono</label>
        <input type="text" name="telefono" maxlength="10" value="<?= e($huesped->getTelefono()) ?>">

        <div class="botones">
            <button type="submit" class="btn verde"><?= $esEdicion ? "Actualizar" : "Guardar" ?></button>
            <a href="huespedes.php" class="btn gris">Cancelar</a>
        </div>
    </form>
</div>
<?php require "includes/footer.php"; ?>
