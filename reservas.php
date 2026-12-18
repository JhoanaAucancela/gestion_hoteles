<?php
require_once "models/Reserva.php";
require_once "includes/funciones.php";

$reserva = new Reserva();
$estado = $_GET["estado"] ?? "";
$reservas = $reserva->listar($estado);

$titulo = "Reservas";
$seccion = "reservas";
require "includes/header.php";
?>
<div class="contenedor">
    <h1>Gestión de Reservas</h1>

    <?= mensaje($_GET["msg"] ?? "") ?>

    <div class="barra">
        <form method="GET" class="buscador">
            <select name="estado" onchange="this.form.submit()">
                <option value="">Todas las reservas</option>
                <?php foreach (Reserva::ESTADOS as $clave => $texto): ?>
                    <option value="<?= $clave ?>" <?= $clave === $estado ? "selected" : "" ?>><?= $texto ?></option>
                <?php endforeach; ?>
            </select>
            <noscript><button type="submit" class="btn">Filtrar</button></noscript>
        </form>
        <a href="reserva_form.php" class="btn verde">+ Nueva reserva</a>
    </div>

    <table>
        <thead>
        <tr>
            <th>#</th><th>Habitación</th><th>Huésped</th><th>Entrada</th><th>Salida</th>
            <th>Noches</th><th>Total</th><th>Estado</th><th>Acciones</th>
        </tr>
        </thead>
        <tbody>
        <?php if (empty($reservas)): ?>
            <tr><td colspan="9" class="centro">No hay reservas registradas.</td></tr>
        <?php else: foreach ($reservas as $r): ?>
            <tr>
                <td><?= e($r["reserva_id"]) ?></td>
                <td><strong><?= e($r["numero"]) ?></strong><br><span class="tenue"><?= e($r["tipo"]) ?></span></td>
                <td><?= e($r["huesped"]) ?><br><span class="tenue"><?= e($r["email"]) ?></span></td>
                <td><?= fecha($r["fecha_entrada"]) ?></td>
                <td><?= fecha($r["fecha_salida"]) ?></td>
                <td><span class="chip"><?= (int)$r["noches"] ?></span></td>
                <td><?= dinero($r["total"]) ?></td>
                <td>
                    <?php $clase = ["proxima" => "libre", "en_curso" => "ocupada", "finalizada" => "fuera"][$r["estado"]]; ?>
                    <span class="estado <?= $clase ?>"><?= Reserva::ESTADOS[$r["estado"]] ?></span>
                </td>
                <td class="acciones">
                    <a href="reserva_form.php?id=<?= $r["reserva_id"] ?>" class="btn azul">Editar</a>
                    <form method="POST" action="reserva_eliminar.php" onsubmit="return confirm('¿Cancelar esta reserva?');">
                        <input type="hidden" name="id" value="<?= $r["reserva_id"] ?>">
                        <button type="submit" class="btn rojo">Cancelar</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; endif; ?>
        </tbody>
    </table>
</div>
<?php require "includes/footer.php"; ?>
