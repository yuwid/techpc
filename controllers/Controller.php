<?php
// ============================================================
// controllers/Controller.php
// Clase base para todos los controladores
// ============================================================

class Controller {

    // Renderiza una vista pasando variables
    protected function render(string $vista, array $datos = []): void {
        extract($datos, EXTR_SKIP);
        $viewPath = BASE_PATH . '/views/' . $vista . '.php';
        if (!file_exists($viewPath)) {
            http_response_code(404);
            require BASE_PATH . '/views/errors/404.php';
            return;
        }
        require BASE_PATH . '/views/layouts/header.php';
        require $viewPath;
        require BASE_PATH . '/views/layouts/footer.php';
    }

    // Redirección interna
    protected function redirigir(string $ruta): void {
        header('Location: ' . BASE_URL . '/' . ltrim($ruta, '/'));
        exit;
    }

    // Verifica si el usuario está autenticado
    protected function requiereLogin(): void {
        if (empty($_SESSION['usuario_id'])) {
            $this->redirigir('login');
        }
    }

    // Verifica si el usuario es administrador
    protected function requiereAdmin(): void {
        $this->requiereLogin();
        if (($_SESSION['usuario_rol'] ?? '') !== 'admin') {
            http_response_code(403);
            die('Acceso denegado.');
        }
    }

    // Sanea texto de entrada
    protected function limpiar(string $valor): string {
        return htmlspecialchars(trim($valor), ENT_QUOTES, 'UTF-8');
    }

    // Token CSRF
    protected function generarCSRF(): string {
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }

    protected function validarCSRF(): void {
        $token = $_POST['csrf_token'] ?? '';
        if (!hash_equals($_SESSION['csrf_token'] ?? '', $token)) {
            http_response_code(403);
            die('Token CSRF inválido.');
        }
    }
}
