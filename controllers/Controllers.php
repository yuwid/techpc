<?php
// ============================================================
// controllers/HomeController.php
// ============================================================
require_once BASE_PATH . '/controllers/Controller.php';

class HomeController extends Controller {
    public function index(): void {
        $producto   = new Producto();
        $destacados = $producto->obtenerDestacados(6);
        $categoria  = new Categoria();
        $categorias = $categoria->obtenerTodas();
        $this->render('home/index', compact('destacados', 'categorias'));
    }
}


// ============================================================
// controllers/ProductoController.php
// ============================================================

class ProductoController extends Controller {

    public function catalogo(): void {
        $filtros = [
            'categoria' => $_GET['categoria'] ?? null,
            'marca'     => $_GET['marca']     ?? null,
            'precio_min'=> $_GET['precio_min']?? null,
            'precio_max'=> $_GET['precio_max']?? null,
            'busqueda'  => $_GET['q']         ?? null,
            'stock'     => isset($_GET['stock']),
        ];
        $pagina    = max(1, (int)($_GET['pagina'] ?? 1));
        $modelProd = new Producto();
        $productos = $modelProd->obtenerTodos($pagina, $filtros);
        $total     = $modelProd->contarTodos($filtros);
        $totalPags = (int)ceil($total / PRODUCTOS_POR_PAGINA);

        $modelCat   = new Categoria();
        $categorias = $modelCat->obtenerTodas();
        $modelMarca = new Marca();
        $marcas     = $modelMarca->obtenerTodas();

        $this->render('productos/catalogo', compact(
            'productos', 'categorias', 'marcas',
            'pagina', 'totalPags', 'filtros', 'total'
        ));
    }

    public function ficha(): void {
        $id      = (int)($_GET['id'] ?? 0);
        $modelP  = new Producto();
        $producto = $modelP->obtenerPorId($id);
        if (!$producto) {
            http_response_code(404);
            require BASE_PATH . '/views/errors/404.php';
            return;
        }
        $this->render('productos/ficha', compact('producto'));
    }
}


// ============================================================
// controllers/AuthController.php
// ============================================================

class AuthController extends Controller {

    public function login(): void {
        if (!empty($_SESSION['usuario_id'])) {
            $this->redirigir('');
        }
        $csrf  = $this->generarCSRF();
        $error = $_SESSION['auth_error'] ?? null;
        unset($_SESSION['auth_error']);
        $this->render('auth/login', compact('csrf', 'error'));
    }

    public function procesarLogin(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirigir('login');
        }
        $this->validarCSRF();
        $email    = strtolower(trim($_POST['email']    ?? ''));
        $password = $_POST['password'] ?? '';

        $modelU  = new Usuario();
        $usuario = $modelU->login($email, $password);

        if (!$usuario) {
            $_SESSION['auth_error'] = 'Email o contraseña incorrectos.';
            $this->redirigir('login');
        }

        // Regenerar ID de sesión para prevenir fijación
        session_regenerate_id(true);
        $_SESSION['usuario_id']     = $usuario['id_usuario'];
        $_SESSION['usuario_nombre'] = $usuario['nombre'];
        $_SESSION['usuario_rol']    = $usuario['rol'];

        // Asociar carrito de sesión si existe
        $modelC   = new Carrito();
        $idCarr   = $modelC->obtenerOCrear($usuario['id_usuario']);
        $_SESSION['carrito_id']      = $idCarr;
        $_SESSION['carrito_articulos'] = $modelC->contarArticulos($idCarr);

        $destino = ($usuario['rol'] === 'admin') ? 'admin' : '';
        $this->redirigir($destino);
    }

    public function registro(): void {
        if (!empty($_SESSION['usuario_id'])) {
            $this->redirigir('');
        }
        $csrf  = $this->generarCSRF();
        $error = $_SESSION['auth_error'] ?? null;
        unset($_SESSION['auth_error']);
        $this->render('auth/registro', compact('csrf', 'error'));
    }

    public function procesarRegistro(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirigir('registro');
        }
        $this->validarCSRF();

        $nombre   = trim($_POST['nombre']    ?? '');
        $email    = strtolower(trim($_POST['email'] ?? ''));
        $password = $_POST['password']       ?? '';
        $privacidad = $_POST['privacidad']   ?? '';

        // Validaciones básicas
        if (empty($nombre) || empty($email) || empty($password)) {
            $_SESSION['auth_error'] = 'Todos los campos son obligatorios.';
            $this->redirigir('registro');
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $_SESSION['auth_error'] = 'Email no válido.';
            $this->redirigir('registro');
        }
        if (strlen($password) < 8) {
            $_SESSION['auth_error'] = 'La contraseña debe tener al menos 8 caracteres.';
            $this->redirigir('registro');
        }
        if (empty($privacidad)) {
            $_SESSION['auth_error'] = 'Debes aceptar la política de privacidad.';
            $this->redirigir('registro');
        }

        $modelU = new Usuario();
        if (!$modelU->registrar($nombre, $email, $password)) {
            $_SESSION['auth_error'] = 'El email ya está registrado.';
            $this->redirigir('registro');
        }

        $_SESSION['auth_ok'] = 'Cuenta creada correctamente. Ya puedes iniciar sesión.';
        $this->redirigir('login');
    }

    public function logout(): void {
        session_unset();
        session_destroy();
        $this->redirigir('');
    }
}


// ============================================================
// controllers/CarritoController.php
// ============================================================

class CarritoController extends Controller {

    public function index(): void {
        $this->requiereLogin();
        $modelC   = new Carrito();
        $idCarr   = $_SESSION['carrito_id'];
        $lineas   = $modelC->obtenerLineas($idCarr);
        $total    = $modelC->calcularTotal($idCarr);
        $csrf     = $this->generarCSRF();
        $this->render('carrito/index', compact('lineas', 'total', 'csrf'));
    }

    public function anyadir(): void {
        $this->requiereLogin();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirigir('componentes');
        }
        $this->validarCSRF();

        $idProducto = (int)($_POST['id_producto'] ?? 0);
        $cantidad   = max(1, (int)($_POST['cantidad'] ?? 1));

        $modelP   = new Producto();
        $producto = $modelP->obtenerPorId($idProducto);
        if (!$producto) {
            $this->redirigir('componentes');
        }

        $modelC = new Carrito();
        $idCarr = $_SESSION['carrito_id'];
        $modelC->anyadir($idCarr, $idProducto, $cantidad, (float)$producto['precio']);
        $_SESSION['carrito_articulos'] = $modelC->contarArticulos($idCarr);

        $this->redirigir('cesta');
    }

    public function actualizar(): void {
        $this->requiereLogin();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirigir('cesta');
        }
        $this->validarCSRF();

        $idProducto = (int)($_POST['id_producto'] ?? 0);
        $cantidad   = (int)($_POST['cantidad']   ?? 0);

        $modelC = new Carrito();
        $idCarr = $_SESSION['carrito_id'];
        $modelC->actualizarCantidad($idCarr, $idProducto, $cantidad);
        $_SESSION['carrito_articulos'] = $modelC->contarArticulos($idCarr);

        $this->redirigir('cesta');
    }

    public function eliminar(): void {
        $this->requiereLogin();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirigir('cesta');
        }
        $this->validarCSRF();

        $idProducto = (int)($_POST['id_producto'] ?? 0);
        $modelC     = new Carrito();
        $idCarr     = $_SESSION['carrito_id'];
        $modelC->eliminarLinea($idCarr, $idProducto);
        $_SESSION['carrito_articulos'] = $modelC->contarArticulos($idCarr);

        $this->redirigir('cesta');
    }
}


// ============================================================
// controllers/ContactoController.php
// ============================================================

class ContactoController extends Controller {

    public function index(): void {
        $csrf = $this->generarCSRF();
        $ok   = $_SESSION['contacto_ok'] ?? null;
        unset($_SESSION['contacto_ok']);
        $this->render('contacto/index', compact('csrf', 'ok'));
    }

    public function enviar(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirigir('contacto');
        }
        $this->validarCSRF();

        $nombre  = $this->limpiar($_POST['nombre']  ?? '');
        $email   = filter_var($_POST['email'] ?? '', FILTER_SANITIZE_EMAIL);
        $mensaje = $this->limpiar($_POST['mensaje'] ?? '');

        if (empty($nombre) || empty($email) || empty($mensaje)) {
            $this->redirigir('contacto');
        }

        // En un proyecto real se enviaría email con mail() o PHPMailer
        // Aquí solo registramos el mensaje en sesión para demo
        $_SESSION['contacto_ok'] = "Gracias, {$nombre}. Tu mensaje ha sido recibido.";
        $this->redirigir('contacto');
    }
}


// ============================================================
// controllers/AdminController.php
// ============================================================

class AdminController extends Controller {

    public function dashboard(): void {
        $this->requiereAdmin();
        $modelP     = new Producto();
        $modelU     = new Usuario();
        $modelLog   = new Log();
        $productos  = $modelP->obtenerTodosAdmin();
        $usuarios   = $modelU->obtenerTodos();
        $logs       = $modelLog->obtenerTodos(20);
        $this->render('admin/dashboard', compact('productos', 'usuarios', 'logs'));
    }

    public function productos(): void {
        $this->requiereAdmin();
        $modelP     = new Producto();
        $modelC     = new Categoria();
        $modelM     = new Marca();
        $productos  = $modelP->obtenerTodosAdmin();
        $categorias = $modelC->obtenerTodas();
        $marcas     = $modelM->obtenerTodas();
        $csrf       = $this->generarCSRF();
        $this->render('admin/productos', compact('productos', 'categorias', 'marcas', 'csrf'));
    }

    public function crearProducto(): void {
        $this->requiereAdmin();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirigir('admin/productos');
        }
        $this->validarCSRF();

        $modelP = new Producto();
        $id     = $modelP->crear($_POST);

        // Subida de imagen opcional
        if (!empty($_FILES['imagen']['name'])) {
            $this->subirImagen($id, $_FILES['imagen']);
        }

        $modelLog = new Log();
        $modelLog->registrar(
            $_SESSION['usuario_id'],
            'ALTA_PRODUCTO',
            "Producto ID {$id} creado: " . $this->limpiar($_POST['nombre'] ?? '')
        );
        $this->redirigir('admin/productos');
    }

    public function editarProducto(): void {
        $this->requiereAdmin();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirigir('admin/productos');
        }
        $this->validarCSRF();

        $id     = (int)($_POST['id_producto'] ?? 0);
        $modelP = new Producto();
        $modelP->actualizar($id, $_POST);

        // Subir nueva imagen si se ha seleccionado
        if (!empty($_FILES['imagen']['name'])) {
            $this->subirImagen($id, $_FILES['imagen']);
        }

        $modelLog = new Log();
        $modelLog->registrar(
            $_SESSION['usuario_id'],
            'EDICION_PRODUCTO',
            "Producto ID {$id} editado"
        );
        $this->redirigir('admin/productos');
    }

    public function borrarProducto(): void {
        $this->requiereAdmin();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirigir('admin/productos');
        }
        $this->validarCSRF();

        $id     = (int)($_POST['id_producto'] ?? 0);
        $modelP = new Producto();
        $modelP->eliminar($id);

        $modelLog = new Log();
        $modelLog->registrar(
            $_SESSION['usuario_id'],
            'BAJA_PRODUCTO',
            "Producto ID {$id} desactivado"
        );
        $this->redirigir('admin/productos');
    }

    public function exportarCSV(): void {
        $this->requiereAdmin();
        $modelP    = new Producto();
        $productos = $modelP->obtenerTodosAdmin();

        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="techpc_productos_' . date('Ymd') . '.csv"');

        $out = fopen('php://output', 'w');
        fputcsv($out, ['sku','nombre','descripcion','precio','stock','id_categoria','id_marca'], ';');
        foreach ($productos as $p) {
            fputcsv($out, [
                $p['sku'], $p['nombre'], $p['descripcion'],
                $p['precio'], $p['stock'], $p['id_categoria'], $p['id_marca']
            ], ';');
        }
        fclose($out);
        exit;
    }

    public function importarCSV(): void {
        $this->requiereAdmin();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirigir('admin/productos');
        }
        $this->validarCSRF();

        if (empty($_FILES['csv']['tmp_name'])) {
            $this->redirigir('admin/productos');
        }

        $handle   = fopen($_FILES['csv']['tmp_name'], 'r');
        $cabecera = fgetcsv($handle, 0, ';'); // saltar cabecera
        $ok = 0; $err = 0;
        $modelP   = new Producto();
        $modelLog = new Log();

        while (($fila = fgetcsv($handle, 0, ';')) !== false) {
            if (count($fila) < 7) { $err++; continue; }
            [$sku, $nombre, $descripcion, $precio, $stock, $idCat, $idMarca] = $fila;
            if (empty($sku) || empty($nombre) || !is_numeric($precio)) { $err++; continue; }
            $modelP->crear([
                'sku'          => $sku,
                'nombre'       => $nombre,
                'descripcion'  => $descripcion,
                'precio'       => $precio,
                'stock'        => $stock,
                'id_categoria' => $idCat,
                'id_marca'     => $idMarca,
            ]);
            $ok++;
        }
        fclose($handle);

        $modelLog->registrar(
            $_SESSION['usuario_id'],
            'IMPORTACION_CSV',
            "Importados: {$ok} | Errores: {$err}"
        );
        $this->redirigir('admin/productos');
    }

    public function logs(): void {
        $this->requiereAdmin();
        $modelLog = new Log();
        $logs     = $modelLog->obtenerTodos(200);
        $this->render('admin/logs', compact('logs'));
    }

    // ── Helper subida de imagen ──────────────────────────────
    private function subirImagen(int $idProducto, array $file): void {
        // Sin archivo seleccionado
        if ($file['error'] === UPLOAD_ERR_NO_FILE) return;
        if ($file['error'] !== UPLOAD_ERR_OK)      return;
        if ($file['size']  > MAX_UPLOAD_SIZE)       return;

        // Validar tipo por contenido real, no solo por MIME declarado
        $finfo    = finfo_open(FILEINFO_MIME_TYPE);
        $mimeReal = finfo_file($finfo, $file['tmp_name']);
        finfo_close($finfo);
        $permitidos = ['image/jpeg', 'image/png', 'image/webp'];
        if (!in_array($mimeReal, $permitidos)) return;

        // Extensión segura
        $mapa = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
        $ext  = $mapa[$mimeReal];

        // Nombre único
        $nombre  = 'prod_' . $idProducto . '_' . time() . '.' . $ext;

        // Asegurar que la carpeta existe
        $uploadsDir = BASE_PATH . DIRECTORY_SEPARATOR . 'public'
                    . DIRECTORY_SEPARATOR . 'uploads' . DIRECTORY_SEPARATOR;
        if (!is_dir($uploadsDir)) {
            mkdir($uploadsDir, 0755, true);
        }

        $destino = $uploadsDir . $nombre;

        if (move_uploaded_file($file['tmp_name'], $destino)) {
            $db   = Database::getConnection();
            // Eliminar imagen anterior del producto si ya tenía una
            $stmt = $db->prepare(
                "DELETE FROM imagen_producto WHERE id_producto = :p"
            );
            $stmt->execute([':p' => $idProducto]);

            // Insertar la nueva
            $stmt = $db->prepare(
                "INSERT INTO imagen_producto (id_producto, ruta, alt_text, orden)
                 VALUES (:p, :r, :a, 0)"
            );
            $stmt->execute([':p' => $idProducto, ':r' => $nombre, ':a' => '']);
        }
    }
}
