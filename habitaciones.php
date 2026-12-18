<?php
require_once "models/Habitacion.php";
require_once "includes/funciones.php";

$habitacion = new Habitacion();
$buscar = trim($_GET["buscar"] ?? "");
$tipo = trim($_GET["tipo"] ?? "");
$habitaciones = $habitacion->listar($buscar, $tipo);

$titulo = "Habitaciones";
$seccion = "habitaciones";
require "includes/header.php";
?>
<div class="contenedor">
    <h1>Gestión de Habitaciones</h1>

    <?= mensaje($_GET["msg"] ?? "") ?>

    <div class="barra">
        <form method="GET" class="buscador">
            <input type="text" name="buscar" placeholder="Buscar por número" value="<?= e($buscar) ?>">
            <select name="tipo">
                <option value="">Todos los tipos</option>
                <?php foreach (Habitacion::TIPOS as $t): ?>
                    <option value="<?= e($t) ?>" <?= $t === $tipo ? "selected" : "" ?>><?= e($t) ?></option>
                <?php endforeach; ?>
            </select>
            <button type="submit" class="btn">Buscar</button>
            <?php if ($buscar !== "" || $tipo !== ""): ?><a href="habitaciones.php" class="btn gris">Limpiar</a><?php endif; ?>
        </form>
        <a href="habitacion_form.php" class="btn verde">+ Nueva habitación</a>
    </div>

    <table>
        <thead>
        <tr><th>#</th><th>Número</th><th>Tipo</th><th>Precio / noche</th><th>Estado</th><th>Acciones</th></tr>
        </thead>
        <tbody>
        <?php if (empty($habitaciones)): ?>
            <tr><td colspan="6" class="centro">No hay habitaciones registradas.</td></tr>
        <?php else: foreach ($habitaciones as $h): ?>
            <tr>
                <td><?= e($h["habitacion_id"]) ?></td>
                <td><strong><?= e($h["numero"]) ?></strong></td>
                <td><?= e($h["tipo"]) ?></td>
                <td><?= dinero($h["precio"]) ?></td>
                <td>
                    <?php if (!$h["disponible"]): ?>
                        <span class="estado fuera">Fuera de servicio</span>
                    <?php elseif ($h["ocupada"]): ?>
                        <span class="estado ocupada">Ocupada hoy</span>
                    <?php else: ?>
                        <span class="estado libre">Disponible</span>
                    <?php endif; ?>
                </td>
                <td class="acciones">
                    <a href="habitacion_form.php?id=<?= $h["habitacion_id"] ?>" class="btn azul">Editar</a>
                    <form method="POST" action="habitacion_eliminar.php" onsubmit="return confirm('¿Eliminar esta habitación?');">
                        <input type="hidden" name="id" value="<?= $h["habitacion_id"] ?>">
                        <button type="submit" class="btn rojo">Eliminar</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; endif; ?>
        </tbody>
    </table>
</div>
<?php require "includes/footer.php"; ?>
