<?php
require_once __DIR__ . "/../config/Database.php";

// Clase modelo Habitacion: encapsula atributos y operaciones CRUD
class Habitacion
{
    // Tipos de habitación permitidos
    public const TIPOS = ["Simple", "Doble", "Matrimonial", "Familiar", "Suite"];

    // Atributos privados (encapsulamiento)
    private ?int $id = null;
    private string $numero = "";
    private string $tipo = "";
    private float $precio = 0;
    private bool $disponible = true;

    private PDO $db;
    private string $tabla = "habitaciones";

    public function __construct()
    {
        $this->db = (new Database())->conectar();
    }

    // ---------- Getters y Setters ----------
    public function getId(): ?int { return $this->id; }
    public function setId(?int $id): void { $this->id = $id; }

    public function getNumero(): string { return $this->numero; }
    public function setNumero(string $numero): void { $this->numero = trim($numero); }

    public function getTipo(): string { return $this->tipo; }
    public function setTipo(string $tipo): void { $this->tipo = trim($tipo); }

    public function getPrecio(): float { return $this->precio; }
    public function setPrecio(float $precio): void { $this->precio = $precio; }

    public function getDisponible(): bool { return $this->disponible; }
    public function setDisponible(bool $disponible): void { $this->disponible = $disponible; }

    // ---------- Creación de habitaciones ----------
    public function crear(): bool
    {
        $sql = "INSERT INTO {$this->tabla} (numero, tipo, precio, disponible)
                VALUES (:numero, :tipo, :precio, :disponible)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($this->datos());
    }

    // ---------- Lectura de habitaciones (indica si está ocupada hoy) ----------
    public function listar(string $buscar = "", string $tipo = ""): array
    {
        $sql = "SELECT h.*,
                       EXISTS (SELECT 1 FROM reservas r
                               WHERE r.habitacion_id = h.habitacion_id
                                 AND CURDATE() >= r.fecha_entrada AND CURDATE() < r.fecha_salida) AS ocupada
                FROM {$this->tabla} h WHERE 1 = 1";
        $params = [];
        if ($buscar !== "") {
            $sql .= " AND h.numero LIKE :b";
            $params[":b"] = "%$buscar%";
        }
        if ($tipo !== "") {
            $sql .= " AND h.tipo = :tipo";
            $params[":tipo"] = $tipo;
        }
        $sql .= " ORDER BY h.numero";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    // ---------- Busqueda por id ----------
    public function buscarPorId(int $id): bool
    {
        $stmt = $this->db->prepare("SELECT * FROM {$this->tabla} WHERE habitacion_id = :id");
        $stmt->execute([":id" => $id]);
        $fila = $stmt->fetch();
        if (!$fila) {
            return false;
        }
        $this->setId((int)$fila["habitacion_id"]);
        $this->setNumero($fila["numero"]);
        $this->setTipo($fila["tipo"]);
        $this->setPrecio((float)$fila["precio"]);
        $this->setDisponible((bool)$fila["disponible"]);
        return true;
    }

    // ---------- Actualizar Habitación ----------
    public function actualizar(): bool
    {
        $sql = "UPDATE {$this->tabla}
                SET numero = :numero, tipo = :tipo, precio = :precio, disponible = :disponible
                WHERE habitacion_id = :id";
        $stmt = $this->db->prepare($sql);
        $datos = $this->datos();
        $datos[":id"] = $this->id;
        return $stmt->execute($datos);
    }

    // ---------- Borrar Habitación (solo si no tiene reservas) ----------
    public function eliminar(int $id): bool
    {
        if ($this->tieneReservas($id)) {
            return false;
        }
        $stmt = $this->db->prepare("DELETE FROM {$this->tabla} WHERE habitacion_id = :id");
        return $stmt->execute([":id" => $id]);
    }

    private function tieneReservas(int $id): bool
    {
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM reservas WHERE habitacion_id = :id");
        $stmt->execute([":id" => $id]);
        return $stmt->fetchColumn() > 0;
    }

    // ---------- Validaciones del Formulario ----------
    public function validar(): array
    {
        $errores = [];
        if (!preg_match('/^[A-Za-z0-9-]{1,10}$/', $this->numero)) $errores[] = "El número de habitación es obligatorio (máx. 10 letras o dígitos).";
        if (!in_array($this->tipo, self::TIPOS, true)) $errores[] = "Seleccione un tipo de habitación válido.";
        if ($this->precio <= 0) $errores[] = "El precio por noche debe ser mayor que 0.";
        if ($this->numeroExiste()) $errores[] = "Ya existe una habitación con ese número.";
        return $errores;
    }

    // ---------- Validación de Número Existente ----------
    private function numeroExiste(): bool
    {
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM {$this->tabla} WHERE numero = :n AND habitacion_id <> :id");
        $stmt->execute([":n" => $this->numero, ":id" => $this->id ?? 0]);
        return $stmt->fetchColumn() > 0;
    }

    private function datos(): array
    {
        return [
            ":numero"     => $this->numero,
            ":tipo"       => $this->tipo,
            ":precio"     => $this->precio,
            ":disponible" => $this->disponible ? 1 : 0,
        ];
    }
}
