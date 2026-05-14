<?php
// ============================================================
// router.php — TechPC
// ============================================================

require_once BASE_PATH . '/controllers/Controllers.php';

class Router {

    private array $rutas = [
        ''                       => ['HomeController',     'index'],
        'home'                   => ['HomeController',     'index'],
        'componentes'            => ['ProductoController', 'catalogo'],
        'componentes/ficha'      => ['ProductoController', 'ficha'],
        'login'                  => ['AuthController',     'login'],
        'login/proceso'          => ['AuthController',     'procesarLogin'],
        'registro'               => ['AuthController',     'registro'],
        'registro/proceso'       => ['AuthController',     'procesarRegistro'],
        'logout'                 => ['AuthController',     'logout'],
        'cesta'                  => ['CarritoController',  'index'],
        'cesta/anyadir'          => ['CarritoController',  'anyadir'],
        'cesta/actualizar'       => ['CarritoController',  'actualizar'],
        'cesta/eliminar'         => ['CarritoController',  'eliminar'],
        'contacto'               => ['ContactoController', 'index'],
        'contacto/enviar'        => ['ContactoController', 'enviar'],
        'admin'                  => ['AdminController',    'dashboard'],
        'admin/productos'        => ['AdminController',    'productos'],
        'admin/productos/crear'  => ['AdminController',    'crearProducto'],
        'admin/productos/editar' => ['AdminController',    'editarProducto'],
        'admin/productos/borrar' => ['AdminController',    'borrarProducto'],
        'admin/csv/importar'     => ['AdminController',    'importarCSV'],
        'admin/csv/exportar'     => ['AdminController',    'exportarCSV'],
        'admin/logs'             => ['AdminController',    'logs'],
    ];

    public function despachar(): void {
        $url = trim($_GET['url'] ?? '', '/');
        $url = filter_var($url, FILTER_SANITIZE_URL);

        if (array_key_exists($url, $this->rutas)) {
            [$clase, $metodo] = $this->rutas[$url];
            $ctrl = new $clase();
            $ctrl->$metodo();
        } else {
            http_response_code(404);
            require BASE_PATH . '/views/errors/404.php';
        }
    }
}
