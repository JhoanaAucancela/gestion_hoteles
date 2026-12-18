<?php
require_once "models/Habitacion.php";
require_once "models/Huesped.php";
require_once "models/Reserva.php";
require_once "includes/funciones.php";

$habitaciones = (new Habitacion())->listar();
$totalHuespedes = count((new Huesped())->listar());
$reserva = new Reserva();
$enCurso = $reserva->listar("en_curso");
$proximas = $reserva->listar("proxima");

// Habitaciones libres hoy: en servicio y sin huésped alojado
$libres = array_filter($habitaciones, fn($h) => $h["disponible"] && !$h["ocupada"]);
$ingresos = array_sum(array_column(array_merge($enCurso, $proximas), "total"));

$titulo = "Inicio";
$seccion = "inicio";
require "includes/header.php";
?>
<div class="contenedor">
    <h1>Panel de control</h1>

    <div class="tarjetas">
        <a href="habitaciones.php" class="tarjeta"><div class="numero"><?= count($libres) ?> / <?= count($habitaciones) ?></div>Habitaciones libres hoy</a>
        <a href="huespedes.php" class="tarjeta"><div class="numero"><?= $totalHuespedes ?></div>Huéspedes</a>
        <a href="reservas.php?estado=en_curso" class="tarjeta"><div class="numero"><?= count($enCurso) ?></div>Estadías en curso</a>
        <a href="reservas.php?estado=proxima" class="tarjeta"><div class="numero"><?= count($proximas) ?></div>Reservas próximas</a>
        <div class="tarjeta"><div class="numero"><?= dinero($ingresos) ?></div>Ingresos por cobrar</div>
    </div>

    <h2>Habitaciones libres hoy</h2>
    <table>
        <thead>
        <tr><th>Número</th><th>Tipo</th><th>Precio / noche</th><th></th></tr>
        </thead>
        <tbody>
        <?php if (empty($libres)): ?>
            <tr><td colspan="4" class="centro">No hay habitaciones libres hoy.</td></tr>
        <?php else: foreach ($libres as $h): ?>
            <tr>
                <td><strong><?= e($h["numero"]) ?></strong></td>
                <td><?= e($h["tipo"]) ?></td>
                <td><?= dinero($h["precio"]) ?></td>
                <td><a href="reserva_form.php?habitacion=<?= $h["habitacion_id"] ?>" class="btn verde">Reservar</a></td>
            </tr>
        <?php endforeach; endif; ?>
        </tbody>
    </table>

    <h2>Próximas llegadas</h2>
    <table>
        <thead>
        <tr><th>Huésped</th><th>Habitación</th><th>Entrada</th><th>Salida</th><th>Total</th></tr>
        </thead>
        <tbody>
        <?php if (empty($proximas)): ?>
            <tr><td colspan="5" class="centro">No hay reservas próximas.</td></tr>
        <?php else: foreach (array_slice($proximas, 0, 5) as $r): ?>
            <tr>
                <td><?= e($r["huesped"]) ?></td>
                <td><?= e($r["numero"]) ?> – <?= e($r["tipo"]) ?></td>
                <td><?= fecha($r["fecha_entrada"]) ?></td>
                <td><?= fecha($r["fecha_salida"]) ?></td>
                <td><?= dinero($r["total"]) ?></td>
            </tr>
        <?php endforeach; endif; ?>
        </tbody>
    </table>
</div>
<?php require "includes/footer.php"; ?>
