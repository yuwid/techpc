<?php
// views/errors/404.php
if (!defined('BASE_PATH')) define('BASE_PATH', dirname(__DIR__, 2));
if (!defined('BASE_URL'))  define('BASE_URL',  'http://localhost/techpc/public');

$pageTitle = 'Error 404';
$pageDesc  = 'La página que buscas no existe en TechPC.';

require BASE_PATH . '/views/layouts/header.php';
?>

<section class="error-page" style="text-align:center; padding:80px 0;">
  <h1 class="error-code" style="font-size:72px; font-weight:700; color:var(--azul-electrico); margin-bottom:12px;">
    ERROR 404
  </h1>
  <p style="font-size:18px; color:var(--gris-texto); margin-bottom:28px;">
    La página que buscas no existe.
  </p>
  <a href="<?= BASE_URL ?>" class="btn btn-primary" style="font-size:16px; padding:14px 32px;">
    Volver al inicio
  </a>
</section>

<?php require BASE_PATH . '/views/layouts/footer.php'; ?>
