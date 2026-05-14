<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= isset($pageTitle) ? htmlspecialchars($pageTitle) . ' — TechPC' : 'TechPC — Componentes de PC' ?></title>
  <meta name="description" content="<?= isset($pageDesc) ? htmlspecialchars($pageDesc) : 'TechPC: catálogo online de componentes informáticos. GPUs, CPUs, RAM, almacenamiento y más.' ?>">
  <link rel="stylesheet" href="<?= BASE_URL ?>/css/style.css">
  <!-- Iconos: Unicode + emoji como fallback sin dependencias externas -->
</head>
<body>

<!-- ══════════════════════════════════════════════════════════
     NAVBAR
     ══════════════════════════════════════════════════════════ -->
<header>
  <nav class="navbar" role="navigation" aria-label="Navegación principal">
    <div class="container navbar__inner">

      <!-- Logo -->
      <a href="<?= BASE_URL ?>" class="navbar__logo" aria-label="TechPC — Inicio">
        <span class="navbar__logo-icon" aria-hidden="true">&#9881;</span>
        TechPC
      </a>

      <!-- Links principales -->
      <ul class="navbar__links" id="navLinks" role="menubar">
        <li role="none">
          <a href="<?= BASE_URL ?>"
             class="<?= (($_GET['url'] ?? '') === '' || ($_GET['url'] ?? '') === 'home') ? 'active' : '' ?>"
             role="menuitem">
            Home
          </a>
        </li>
        <li role="none">
          <a href="<?= BASE_URL ?>/componentes"
             class="<?= str_starts_with($_GET['url'] ?? '', 'componentes') ? 'active' : '' ?>"
             role="menuitem">
            Componentes
          </a>
        </li>
        <li role="none">
          <a href="<?= BASE_URL ?>/contacto"
             class="<?= ($_GET['url'] ?? '') === 'contacto' ? 'active' : '' ?>"
             role="menuitem">
            Contacto
          </a>
        </li>
        <?php if (!empty($_SESSION['usuario_rol']) && $_SESSION['usuario_rol'] === 'admin'): ?>
        <li role="none">
          <a href="<?= BASE_URL ?>/admin"
             class="<?= str_starts_with($_GET['url'] ?? '', 'admin') ? 'active' : '' ?>"
             role="menuitem">
            &#9881; Admin
          </a>
        </li>
        <?php endif; ?>
      </ul>

      <!-- Acciones derecha -->
      <div class="navbar__actions">

        <?php if (!empty($_SESSION['usuario_id'])): ?>
          <!-- Carrito con badge -->
          <a href="<?= BASE_URL ?>/cesta" class="navbar__cart" aria-label="Cesta de compra">
            &#128722;
            <?php $articulos = $_SESSION['carrito_articulos'] ?? 0; ?>
            <?php if ($articulos > 0): ?>
              <span class="navbar__cart-badge" aria-label="<?= $articulos ?> artículos">
                <?= $articulos ?>
              </span>
            <?php endif; ?>
          </a>
          <!-- Nombre usuario + logout -->
          <span style="color:rgba(255,255,255,.75);font-size:13px;font-weight:500;">
            <?= htmlspecialchars($_SESSION['usuario_nombre'] ?? '') ?>
          </span>
          <a href="<?= BASE_URL ?>/logout" class="btn btn-secondary btn-sm">
            Salir
          </a>
        <?php else: ?>
          <a href="<?= BASE_URL ?>/login" class="btn btn-secondary btn-sm">
            Acceder
          </a>
          <a href="<?= BASE_URL ?>/registro" class="btn btn-primary btn-sm">
            Registro
          </a>
        <?php endif; ?>

        <!-- Botón hamburguesa -->
        <button class="navbar__toggle" id="navToggle"
                aria-expanded="false" aria-controls="navLinks"
                aria-label="Abrir menú">
          &#9776;
        </button>
      </div>

    </div>
  </nav>
</header>

<!-- Contenido principal -->
<main class="main-content" id="main-content">
  <div class="container">
