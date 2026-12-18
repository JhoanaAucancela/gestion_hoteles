<?php
require_once "models/Huesped.php";
require_once "includes/funciones.php";

$huesped = new Huesped();
$buscar = trim($_GET["buscar"] ?? "");
$huespedes = $huesped->listar($buscar);

$titulo = "Huéspedes";
$seccion = "huespedes";
require "includes/header.php";
?>
<div class="contenedor">
    <h1>Gestión de Huéspedes</h1>

    <?= mensaje($_GET["msg"] ?? "") ?>

    <div class="barra">
        <form method="GET" class="buscador">
            <input type="text" name="buscar" placeholder="Buscar por nombre, apellido o email" value="<?= e($buscar) ?>">
            <button type="submit" class="btn">Buscar</button>
            <?php if ($buscar !== ""): ?><a href="huespedes.php" class="btn gris">Limpiar</a><?php endif; ?>
        </form>
        <a href="huesped_form.php" class="btn verde">+ Nuevo huésped</a>
    </div>

    <table>
        <thead>
        <tr><th>#</th><th>Nombre</th><th>Apellido</th><th>Email</th><th>Teléfono</th><th>Reservas</th><th>Acciones</th></tr>
        </thead>
        <tbody>
        <?php if (empty($huespedes)): ?>
            <tr><td colspan="7" class="centro">No hay huéspedes registrados.</td></tr>
        <?php else: foreach ($huespedes as $h): ?>
            <tr>
                <td><?= e($h["huesped_id"]) ?></td>
                <td><?= e($h["nombre"]) ?></td>
                <td><?= e($h["apellido"]) ?></td>
                <td><?= e($h["email"]) ?></td>
                <td><?= e($h["telefono"]) ?></td>
                <td><span class="chip"><?= (int)$h["total_reservas"] ?></span></td>
                <td class="acciones">
                    <a href="huesped_form.php?id=<?= $h["huesped_id"] ?>" class="btn azul">Editar</a>
                    <form method="POST" action="huesped_eliminar.php" onsubmit="return confirm('¿Eliminar este huésped?');">
                        <input type="hidden" name="id" value="<?= $h["huesped_id"] ?>">
                        <button type="submit" class="btn rojo">Eliminar</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; endif; ?>
        </tbody>
    </table>
</div>
<?php require "includes/footer.php"; ?>
