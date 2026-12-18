<?php
require_once __DIR__ . "/../config/Database.php";

// Clase modelo Reserva: relaciona un Huesped con una Habitacion entre dos fechas
class Reserva
{
    // Estados que se calculan a partir de las fechas
    public const ESTADOS = ["proxima" => "Próxima", "en_curso" => "En curso", "finalizada" => "Finalizada"];

    // Atributos privados (encapsulamiento)
    private ?int $id = null;
    private int $habitacionId = 0;
    private int $huespedId = 0;
    private string $fechaEntrada = "";
    private string $fechaSalida = "";
    private float $total = 0;

    private PDO $db;
    private string $tabla = "reservas";

    public function __construct()
    {
        $this->db = (new Database())->conectar();
    }

    // ---------- Getters y Setters ----------
    public function getId(): ?int { return $this->id; }
    public function setId(?int $id): void { $this->id = $id; }

    public function getHabitacionId(): int { return $this->habitacionId; }
    public function setHabitacionId(int $habitacionId): void { $this->habitacionId = $habitacionId; }

    public function getHuespedId(): int { return $this->huespedId; }
    public function setHuespedId(int $huespedId): void { $this->huespedId = $huespedId; }

    public function getFechaEntrada(): string { return $this->fechaEntrada; }
    public function setFechaEntrada(string $fecha): void { $this->fechaEntrada = trim($fecha); }

    public function getFechaSalida(): string { return $this->fechaSalida; }
    public function setFechaSalida(string $fecha): void { $this->fechaSalida = trim($fecha); }

    public function getTotal(): float { return $this->total; }

    // Número de noches entre la entrada y la salida
    public function getNoches(): int
    {
        if ($this->fechaEntrada === "" || $this->fechaSalida === "") {
            return 0;
        }
        return (int)((strtotime($this->fechaSalida) - strtotime($this->fechaEntrada)) / 86400);
    }

    // ---------- Creación de reservas ----------
    public function crear(): bool
    {
        $sql = "INSERT INTO {$this->tabla} (habitacion_id, huesped_id, fecha_entrada, fecha_salida, total)
                VALUES (:habitacion, :huesped, :entrada, :salida, :total)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($this->datos());
    }

    // ---------- Lectura de reservas (JOIN con habitaciones y huéspedes) ----------
    public function listar(string $estado = ""): array
    {
        $sql = "SELECT r.*, h.numero, h.tipo,
                       CONCAT(g.nombre, ' ', g.apellido) AS huesped, g.email,
                       DATEDIFF(r.fecha_salida, r.fecha_entrada) AS noches,
                       CASE
                           WHEN CURDATE() < r.fecha_entrada THEN 'proxima'
                           WHEN CURDATE() < r.fecha_salida THEN 'en_curso'
                           ELSE 'finalizada'
                       END AS estado
                FROM {$this->tabla} r
                INNER JOIN habitaciones h ON h.habitacion_id = r.habitacion_id
                INNER JOIN huespedes g ON g.huesped_id = r.huesped_id";
        $params = [];
        if (isset(self::ESTADOS[$estado])) {
            $sql = "SELECT * FROM ($sql) t WHERE t.estado = :estado";
            $params[":estado"] = $estado;
        }
        $sql .= " ORDER BY fecha_entrada";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    // ---------- Busqueda por id ----------
    public function buscarPorId(int $id): bool
    {
        $stmt = $this->db->prepare("SELECT * FROM {$this->tabla} WHERE reserva_id = :id");
        $stmt->execute([":id" => $id]);
        $fila = $stmt->fetch();
        if (!$fila) {
            return false;
        }
        $this->setId((int)$fila["reserva_id"]);
        $this->setHabitacionId((int)$fila["habitacion_id"]);
        $this->setHuespedId((int)$fila["huesped_id"]);
        $this->setFechaEntrada($fila["fecha_entrada"]);
        $this->setFechaSalida($fila["fecha_salida"]);
        $this->total = (float)$fila["total"];
        return true;
    }

    // ---------- Actualizar Reserva ----------
    public function actualizar(): bool
    {
        $sql = "UPDATE {$this->tabla}
                SET habitacion_id = :habitacion, huesped_id = :huesped,
                    fecha_entrada = :entrada, fecha_salida = :salida, total = :total
                WHERE reserva_id = :id";
        $stmt = $this->db->prepare($sql);
        $datos = $this->datos();
        $datos[":id"] = $this->id;
        return $stmt->execute($datos);
    }

    // ---------- Cancelar (borrar) Reserva ----------
    public function eliminar(int $id): bool
    {
        $stmt = $this->db->prepare("DELETE FROM {$this->tabla} WHERE reserva_id = :id");
        return $stmt->execute([":id" => $id]);
    }

    // ---------- Validaciones del Formulario ----------
    public function validar(): array
    {
        $errores = [];
        $habitacion = $this->habitacion();
        if (!$habitacion) {
            $errores[] = "Seleccione una habitación válida.";
        } elseif (!$habitacion["disponible"]) {
            $errores[] = "La habitación {$habitacion["numero"]} está fuera de servicio.";
        }
        if (!$this->huespedExiste()) $errores[] = "Seleccione un huésped válido.";

        if (!$this->fechaValida($this->fechaEntrada) || !$this->fechaValida($this->fechaSalida)) {
            $errores[] = "Las fechas de entrada y salida son obligatorias.";
            return $errores;
        }
        if ($this->id === null && $this->fechaEntrada < date("Y-m-d")) $errores[] = "La fecha de entrada no puede estar en el pasado.";
        if ($this->getNoches() < 1) {
            $errores[] = "La fecha de salida debe ser posterior a la de entrada.";
        } elseif ($this->getNoches() > 30) {
            $errores[] = "Una reserva no puede superar las 30 noches.";
        }
        if ($habitacion && $this->getNoches() >= 1 && $this->cruzaConOtra()) {
            $errores[] = "La habitación {$habitacion["numero"]} ya está reservada en esas fechas.";
        }
        return $errores;
    }

    private function fechaValida(string $fecha): bool
    {
        $d = DateTime::createFromFormat("Y-m-d", $fecha);
        return $d && $d->format("Y-m-d") === $fecha;
    }

    private function habitacion(): array|false
    {
        $stmt = $this->db->prepare("SELECT * FROM habitaciones WHERE habitacion_id = :id");
        $stmt->execute([":id" => $this->habitacionId]);
        return $stmt->fetch();
    }

    private function huespedExiste(): bool
    {
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM huespedes WHERE huesped_id = :id");
        $stmt->execute([":id" => $this->huespedId]);
        return $stmt->fetchColumn() > 0;
    }

    // Dos reservas se cruzan si una empieza antes de que termine la otra
    // (el día de salida de una puede ser el día de entrada de la siguiente)
    private function cruzaConOtra(): bool
    {
        $sql = "SELECT COUNT(*) FROM {$this->tabla}
                WHERE habitacion_id = :habitacion AND reserva_id <> :id
                  AND fecha_entrada < :salida AND fecha_salida > :entrada";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ":habitacion" => $this->habitacionId,
            ":id"         => $this->id ?? 0,
            ":entrada"    => $this->fechaEntrada,
            ":salida"     => $this->fechaSalida,
        ]);
        return $stmt->fetchColumn() > 0;
    }

    // El total se calcula: noches × precio por noche de la habitación
    private function datos(): array
    {
        $habitacion = $this->habitacion();
        $this->total = $this->getNoches() * (float)($habitacion["precio"] ?? 0);
        return [
            ":habitacion" => $this->habitacionId,
            ":huesped"    => $this->huespedId,
            ":entrada"    => $this->fechaEntrada,
            ":salida"     => $this->fechaSalida,
            ":total"      => $this->total,
        ];
    }
}
