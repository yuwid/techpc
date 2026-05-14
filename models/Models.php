<?php
// ============================================================
// models/Usuario.php
// ============================================================

class Usuario {

    private PDO $db;

    public function __construct() {
        $this->db = Database::getConnection();
    }

    public function registrar(string $nombre, string $email, string $password): bool {
        if ($this->existeEmail($email)) return false;
        $hash = password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);
        $stmt = $this->db->prepare(
            "INSERT INTO usuario (nombre, email, password_hash) VALUES (:n, :e, :h)"
        );
        return $stmt->execute([':n' => trim($nombre), ':e' => strtolower(trim($email)), ':h' => $hash]);
    }

    public function login(string $email, string $password): ?array {
        $stmt = $this->db->prepare(
            "SELECT * FROM usuario WHERE email = :e LIMIT 1"
        );
        $stmt->execute([':e' => strtolower(trim($email))]);
        $usuario = $stmt->fetch();
        if (!$usuario) return null;
        if (!password_verify($password, $usuario['password_hash'])) return null;
        return $usuario;
    }

    public function existeEmail(string $email): bool {
        $stmt = $this->db->prepare(
            "SELECT COUNT(*) FROM usuario WHERE email = :e"
        );
        $stmt->execute([':e' => strtolower(trim($email))]);
        return (int)$stmt->fetchColumn() > 0;
    }

    public function obtenerPorId(int $id): ?array {
        $stmt = $this->db->prepare(
            "SELECT id_usuario, nombre, email, rol, fecha_registro FROM usuario WHERE id_usuario = :id"
        );
        $stmt->execute([':id' => $id]);
        return $stmt->fetch() ?: null;
    }

    public function obtenerTodos(): array {
        return $this->db->query(
            "SELECT id_usuario, nombre, email, rol, fecha_registro FROM usuario ORDER BY fecha_registro DESC"
        )->fetchAll();
    }
}


// ============================================================
// models/Categoria.php
// ============================================================

class Categoria {

    private PDO $db;

    public function __construct() {
        $this->db = Database::getConnection();
    }

    public function obtenerTodas(): array {
        return $this->db->query(
            "SELECT * FROM categoria ORDER BY nombre"
        )->fetchAll();
    }

    public function obtenerPorId(int $id): ?array {
        $stmt = $this->db->prepare("SELECT * FROM categoria WHERE id_categoria = :id");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch() ?: null;
    }

    public function crear(string $nombre, ?int $idPadre = null): bool {
        $stmt = $this->db->prepare(
            "INSERT INTO categoria (nombre, id_categoria_padre) VALUES (:n, :p)"
        );
        return $stmt->execute([':n' => trim($nombre), ':p' => $idPadre]);
    }

    public function eliminar(int $id): bool {
        $stmt = $this->db->prepare("DELETE FROM categoria WHERE id_categoria = :id");
        return $stmt->execute([':id' => $id]);
    }
}


// ============================================================
// models/Marca.php
// ============================================================

class Marca {

    private PDO $db;

    public function __construct() {
        $this->db = Database::getConnection();
    }

    public function obtenerTodas(): array {
        return $this->db->query(
            "SELECT * FROM marca ORDER BY nombre"
        )->fetchAll();
    }

    public function crear(string $nombre): bool {
        $stmt = $this->db->prepare("INSERT INTO marca (nombre) VALUES (:n)");
        return $stmt->execute([':n' => trim($nombre)]);
    }

    public function eliminar(int $id): bool {
        $stmt = $this->db->prepare("DELETE FROM marca WHERE id_marca = :id");
        return $stmt->execute([':id' => $id]);
    }
}


// ============================================================
// models/Carrito.php
// ============================================================

class Carrito {

    private PDO $db;

    public function __construct() {
        $this->db = Database::getConnection();
    }

    // Obtiene o crea el carrito del usuario
    public function obtenerOCrear(int $idUsuario): int {
        $stmt = $this->db->prepare(
            "SELECT id_carrito FROM carrito WHERE id_usuario = :u"
        );
        $stmt->execute([':u' => $idUsuario]);
        $row = $stmt->fetch();
        if ($row) return (int)$row['id_carrito'];

        $this->db->prepare(
            "INSERT INTO carrito (id_usuario) VALUES (:u)"
        )->execute([':u' => $idUsuario]);
        return (int)$this->db->lastInsertId();
    }

    // Líneas del carrito con datos del producto
    public function obtenerLineas(int $idCarrito): array {
        $sql = "SELECT cp.*, p.nombre, p.sku,
                       (SELECT ruta FROM imagen_producto
                        WHERE id_producto = cp.id_producto
                        ORDER BY orden LIMIT 1) AS imagen,
                       (cp.cantidad * cp.precio_unitario) AS subtotal
                FROM carrito_producto cp
                JOIN producto p ON cp.id_producto = p.id_producto
                WHERE cp.id_carrito = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $idCarrito]);
        return $stmt->fetchAll();
    }

    // Total del carrito
    public function calcularTotal(int $idCarrito): float {
        $stmt = $this->db->prepare(
            "SELECT COALESCE(SUM(cantidad * precio_unitario), 0)
             FROM carrito_producto WHERE id_carrito = :id"
        );
        $stmt->execute([':id' => $idCarrito]);
        return (float)$stmt->fetchColumn();
    }

    // Añadir o actualizar cantidad
    public function anyadir(int $idCarrito, int $idProducto, int $cantidad, float $precio): bool {
        $sql = "INSERT INTO carrito_producto (id_carrito, id_producto, cantidad, precio_unitario)
                VALUES (:c, :p, :q, :pr)
                ON DUPLICATE KEY UPDATE cantidad = cantidad + :q2";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':c'  => $idCarrito,
            ':p'  => $idProducto,
            ':q'  => $cantidad,
            ':pr' => $precio,
            ':q2' => $cantidad,
        ]);
    }

    // Actualizar cantidad exacta
    public function actualizarCantidad(int $idCarrito, int $idProducto, int $cantidad): bool {
        if ($cantidad <= 0) return $this->eliminarLinea($idCarrito, $idProducto);
        $stmt = $this->db->prepare(
            "UPDATE carrito_producto SET cantidad = :q
             WHERE id_carrito = :c AND id_producto = :p"
        );
        return $stmt->execute([':q' => $cantidad, ':c' => $idCarrito, ':p' => $idProducto]);
    }

    // Eliminar línea
    public function eliminarLinea(int $idCarrito, int $idProducto): bool {
        $stmt = $this->db->prepare(
            "DELETE FROM carrito_producto WHERE id_carrito = :c AND id_producto = :p"
        );
        return $stmt->execute([':c' => $idCarrito, ':p' => $idProducto]);
    }

    // Vaciar carrito
    public function vaciar(int $idCarrito): bool {
        $stmt = $this->db->prepare(
            "DELETE FROM carrito_producto WHERE id_carrito = :c"
        );
        return $stmt->execute([':c' => $idCarrito]);
    }

    // Contar artículos (para badge del navbar)
    public function contarArticulos(int $idCarrito): int {
        $stmt = $this->db->prepare(
            "SELECT COALESCE(SUM(cantidad), 0) FROM carrito_producto WHERE id_carrito = :c"
        );
        $stmt->execute([':c' => $idCarrito]);
        return (int)$stmt->fetchColumn();
    }
}


// ============================================================
// models/Log.php
// ============================================================

class Log {

    private PDO $db;

    public function __construct() {
        $this->db = Database::getConnection();
    }

    public function registrar(int $idUsuario, string $accion, string $detalle = ''): void {
        $stmt = $this->db->prepare(
            "INSERT INTO log (id_usuario, accion, detalle) VALUES (:u, :a, :d)"
        );
        $stmt->execute([':u' => $idUsuario, ':a' => $accion, ':d' => $detalle]);
    }

    public function obtenerTodos(int $limite = 100): array {
        $sql = "SELECT l.*, u.nombre AS usuario, u.email
                FROM log l
                JOIN usuario u ON l.id_usuario = u.id_usuario
                ORDER BY l.fecha DESC
                LIMIT :lim";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':lim', $limite, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }
}
