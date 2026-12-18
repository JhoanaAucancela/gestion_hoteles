# Sistema de Gestión de Hoteles – PHP POO + MySQL (XAMPP)

Aplicación web para **gestionar habitaciones, huéspedes y reservas** de un hotel, desarrollada con **PHP orientado a objetos**, **PDO**, **MySQL** y **HTML/CSS**, ejecutada en **XAMPP**.

## Tecnologías

- PHP 8 (POO + PDO)
- MySQL / MariaDB (XAMPP)
- HTML5, CSS3 y JavaScript

## Estructura del proyecto

```
gestion_hoteles/
├── config/
│   └── Database.php          # Clase Database: conexión a MySQL con PDO
├── models/
│   ├── Habitacion.php        # Clase Habitacion: atributos, getters/setters y CRUD
│   ├── Huesped.php           # Clase Huesped: atributos, getters/setters y CRUD
│   └── Reserva.php           # Clase Reserva: relaciona huéspedes con habitaciones
├── includes/
│   ├── header.php            # Encabezado y menú de navegación
│   ├── footer.php            # Cierre del HTML
│   └── funciones.php         # Funciones auxiliares (escape, fechas, moneda, mensajes)
├── css/
│   └── estilos.css           # Estilos de la interfaz
├── index.php                 # Panel de control: ocupación, próximas llegadas e ingresos
├── habitaciones.php          # Listado y búsqueda de habitaciones (por número o tipo)
├── habitacion_form.php       # Crear / editar habitación
├── habitacion_eliminar.php   # Eliminar habitación
├── huespedes.php             # Listado y búsqueda de huéspedes
├── huesped_form.php          # Crear / editar huésped
├── huesped_eliminar.php      # Eliminar huésped
├── reservas.php              # Listado de reservas (filtro por estado)
├── reserva_form.php          # Crear / editar reserva
├── reserva_eliminar.php      # Cancelar reserva
├── database.sql              # Script de la base de datos con datos de prueba
└── README.md
```

## Modelo de datos

```
habitaciones (1) ──< reservas >── (1) huespedes
```

**habitaciones**

| Campo | Tipo |
|---|---|
| habitacion_id | INT, PK, AUTO_INCREMENT |
| numero | VARCHAR(10), UNIQUE |
| tipo | VARCHAR(30) (Simple, Doble, Matrimonial, Familiar, Suite) |
| precio | DECIMAL(10,2) (precio por noche) |
| disponible | TINYINT(1) (1 = en servicio, 0 = fuera de servicio) |

**huespedes**

| Campo | Tipo |
|---|---|
| huesped_id | INT, PK, AUTO_INCREMENT |
| nombre | VARCHAR(100) |
| apellido | VARCHAR(100) |
| email | VARCHAR(120), UNIQUE |
| telefono | VARCHAR(15) |

**reservas** (tabla intermedia)

| Campo | Tipo |
|---|---|
| reserva_id | INT, PK, AUTO_INCREMENT |
| habitacion_id | INT, FK → habitaciones |
| huesped_id | INT, FK → huespedes |
| fecha_entrada | DATE |
| fecha_salida | DATE |
| total | DECIMAL(10,2) (noches × precio por noche) |
| fecha_registro | TIMESTAMP |

## Programación Orientada a Objetos aplicada

| Concepto | Dónde se aplica |
|---|---|
| **Clases** | `Database`, `Habitacion`, `Huesped` y `Reserva` |
| **Encapsulamiento** | Atributos `private`, accesibles mediante getters y setters |
| **Constructor** | Cada modelo abre la conexión en `__construct()` |
| **Métodos** | `crear()`, `listar()`, `buscarPorId()`, `actualizar()`, `eliminar()`, `validar()` |
| **Constantes de clase** | `Habitacion::TIPOS` y `Reserva::ESTADOS` |
| **Composición** | Los modelos utilizan un objeto `Database` para conectarse |
| **Atributo estático** | `Database::$conexion` reutiliza una sola conexión PDO |

## Funcionalidades

- **Habitaciones:** registrar, listar, buscar por número, filtrar por tipo, editar y eliminar. Cada habitación muestra su estado: *Disponible*, *Ocupada hoy* o *Fuera de servicio*.
- **Huéspedes:** registrar, listar, buscar por nombre o email, editar y eliminar. Se muestra cuántas reservas tiene cada uno.
- **Reservas:** reservar una habitación para un huésped entre dos fechas, editar y cancelar. El total se calcula automáticamente (noches × precio) y se muestra una vista previa en el formulario. Se pueden filtrar por estado: *Próxima*, *En curso* o *Finalizada*.
- **Panel de control:** habitaciones libres hoy, huéspedes, estadías en curso, reservas próximas e ingresos por cobrar, con acceso directo para reservar una habitación libre.
- **Validaciones:**
  - Campos obligatorios, email válido y único, teléfono numérico, número de habitación único y precio mayor que 0.
  - La fecha de salida debe ser posterior a la de entrada (máximo 30 noches) y una reserva nueva no puede empezar en el pasado.
  - **No se permiten reservas que se crucen** en la misma habitación (la salida de un huésped puede coincidir con la entrada del siguiente).
  - No se puede reservar una habitación fuera de servicio.
  - No se puede eliminar una habitación o un huésped que tenga reservas.
- **Seguridad:** consultas preparadas con PDO (contra inyección SQL), `htmlspecialchars` (contra XSS) y eliminación solo por POST.

## Instalación

1. Instalar [XAMPP](https://www.apachefriends.org/) e iniciar **Apache** y **MySQL**.
2. Copiar la carpeta `gestion_hoteles` en `C:\xampp\htdocs\`.
3. Abrir `http://localhost/phpmyadmin`, ir a la pestaña **SQL** y ejecutar el contenido de `database.sql`.
4. Si MySQL tiene contraseña, actualizarla en `config/Database.php`.
5. Abrir en el navegador: `http://localhost/gestion_hoteles/`

## Autora

Jhoana – Aplicaciones Web, Evaluación Final
Sexto_OM26
