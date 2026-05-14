<?php
// ============================================================
// models/Producto.php
// ============================================================

class Producto {

    private PDO $db;

    public function __construct() {
        $this->db = Database::getConnection();
    }

    // Todos los productos activos con paginación y filtros opcionales
    public function obtenerTodos(int $pagina = 1, array $filtros = []): array {
        $offset = ($pagina - 1) * PRODUCTOS_POR_PAGINA;
        $params = [];
        $where  = ['p.activo = 1'];

        if (!empty($filtros['categoria'])) {
            $where[]               = 'p.id_categoria = :categoria';
            $params[':categoria']  = (int)$filtros['categoria'];
        }
        if (!empty($filtros['marca'])) {
            $where[]           = 'p.id_marca = :marca';
            $params[':marca']  = (int)$filtros['marca'];
        }
        if (!empty($filtros['precio_max'])) {
            $where[]                = 'p.precio <= :precio_max';
            $params[':precio_max']  = (float)$filtros['precio_max'];
        }
        if (!empty($filtros['precio_min'])) {
            $where[]                = 'p.precio >= :precio_min';
            $params[':precio_min']  = (float)$filtros['precio_min'];
        }
        if (!empty($filtros['busqueda'])) {
            $where[]                 = '(p.nombre LIKE :busq OR p.descripcion LIKE :busq2)';
            $params[':busq']         = '%' . $filtros['busqueda'] . '%';
            $params[':busq2']        = '%' . $filtros['busqueda'] . '%';
        }
        if (isset($filtros['stock']) && $filtros['stock']) {
            $where[] = 'p.stock > 0';
        }

        $whereSQL = 'WHERE ' . implode(' AND ', $where);

        $sql = "SELECT p.*, c.nombre AS categoria, m.nombre AS marca,
                       (SELECT ruta FROM imagen_producto
                        WHERE id_producto = p.id_producto
                        ORDER BY orden LIMIT 1) AS imagen_principal
                FROM producto p
                JOIN categoria c ON p.id_categoria = c.id_categoria
                JOIN marca     m ON p.id_marca     = m.id_marca
                $whereSQL
                ORDER BY p.fecha_alta DESC
                LIMIT :limit OFFSET :offset";

        $stmt = $this->db->prepare($sql);
        foreach ($params as $k => $v) {
            $stmt->bindValue($k, $v);
        }
        $stmt->bindValue(':limit',  PRODUCTOS_POR_PAGINA, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset,              PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    // Cuenta total para paginación
    public function contarTodos(array $filtros = []): int {
        $params = [];
        $where  = ['p.activo = 1'];

        if (!empty($filtros['categoria'])) {
            $where[]               = 'p.id_categoria = :categoria';
            $params[':categoria']  = (int)$filtros['categoria'];
        }
        if (!empty($filtros['marca'])) {
            $where[]           = 'p.id_marca = :marca';
            $params[':marca']  = (int)$filtros['marca'];
        }
        if (!empty($filtros['precio_max'])) {
            $where[]                = 'p.precio <= :precio_max';
            $params[':precio_max']  = (float)$filtros['precio_max'];
        }
        if (!empty($filtros['precio_min'])) {
            $where[]                = 'p.precio >= :precio_min';
            $params[':precio_min']  = (float)$filtros['precio_min'];
        }
        if (!empty($filtros['busqueda'])) {
            $where[]          = '(p.nombre LIKE :busq OR p.descripcion LIKE :busq2)';
            $params[':busq']  = '%' . $filtros['busqueda'] . '%';
            $params[':busq2'] = '%' . $filtros['busqueda'] . '%';
        }

        $whereSQL = 'WHERE ' . implode(' AND ', $where);
        $sql  = "SELECT COUNT(*) FROM producto p $whereSQL";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return (int)$stmt->fetchColumn();
    }

    // Producto por ID con imágenes y especificaciones
    public function obtenerPorId(int $id): ?array {
        $sql = "SELECT p.*, c.nombre AS categoria, m.nombre AS marca
                FROM producto p
                JOIN categoria c ON p.id_categoria = c.id_categoria
                JOIN marca     m ON p.id_marca     = m.id_marca
                WHERE p.id_producto = :id AND p.activo = 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id]);
        $producto = $stmt->fetch();
        if (!$producto) return null;

        // Imágenes
        $stmt2 = $this->db->prepare(
            "SELECT * FROM imagen_producto WHERE id_producto = :id ORDER BY orden"
        );
        $stmt2->execute([':id' => $id]);
        $producto['imagenes'] = $stmt2->fetchAll();

        // Especificaciones
        $stmt3 = $this->db->prepare(
            "SELECT clave, valor FROM especificacion_producto WHERE id_producto = :id"
        );
        $stmt3->execute([':id' => $id]);
        $producto['especificaciones'] = $stmt3->fetchAll();

        return $producto;
    }

    // Productos más vistos (últimos 6 por fecha de alta)
    public function obtenerDestacados(int $limite = 6): array {
        $sql = "SELECT p.*, c.nombre AS categoria, m.nombre AS marca,
                       (SELECT ruta FROM imagen_producto
                        WHERE id_producto = p.id_producto
                        ORDER BY orden LIMIT 1) AS imagen_principal
                FROM producto p
                JOIN categoria c ON p.id_categoria = c.id_categoria
                JOIN marca     m ON p.id_marca     = m.id_marca
                WHERE p.activo = 1
                ORDER BY p.fecha_alta DESC
                LIMIT :lim";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':lim', $limite, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    // CRUD Admin — crear producto
    public function crear(array $datos): int {
        $sql = "INSERT INTO producto
                  (sku, nombre, descripcion, precio, stock, id_categoria, id_marca)
                VALUES
                  (:sku, :nombre, :descripcion, :precio, :stock, :id_categoria, :id_marca)";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':sku'          => trim($datos['sku']),
            ':nombre'       => trim($datos['nombre']),
            ':descripcion'  => trim($datos['descripcion'] ?? ''),
            ':precio'       => (float)$datos['precio'],
            ':stock'        => (int)$datos['stock'],
            ':id_categoria' => (int)$datos['id_categoria'],
            ':id_marca'     => (int)$datos['id_marca'],
        ]);
        return (int)$this->db->lastInsertId();
    }

    // CRUD Admin — actualizar producto
    public function actualizar(int $id, array $datos): bool {
        $sql = "UPDATE producto SET
                  sku=:sku, nombre=:nombre, descripcion=:descripcion,
                  precio=:precio, stock=:stock,
                  id_categoria=:id_categoria, id_marca=:id_marca
                WHERE id_producto=:id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':sku'          => trim($datos['sku']),
            ':nombre'       => trim($datos['nombre']),
            ':descripcion'  => trim($datos['descripcion'] ?? ''),
            ':precio'       => (float)$datos['precio'],
            ':stock'        => (int)$datos['stock'],
            ':id_categoria' => (int)$datos['id_categoria'],
            ':id_marca'     => (int)$datos['id_marca'],
            ':id'           => $id,
        ]);
    }

    // CRUD Admin — borrado lógico
    public function eliminar(int $id): bool {
        $stmt = $this->db->prepare(
            "UPDATE producto SET activo = 0 WHERE id_producto = :id"
        );
        return $stmt->execute([':id' => $id]);
    }

    // Todos los productos para admin (incluye inactivos)
    public function obtenerTodosAdmin(): array {
        $sql = "SELECT p.*, c.nombre AS categoria, m.nombre AS marca
                FROM producto p
                JOIN categoria c ON p.id_categoria = c.id_categoria
                JOIN marca     m ON p.id_marca     = m.id_marca
                ORDER BY p.id_producto DESC";
        return $this->db->query($sql)->fetchAll();
    }
}
