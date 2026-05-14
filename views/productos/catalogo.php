<?php
// views/productos/catalogo.php
$pageTitle = 'Componentes';
$pageDesc  = 'Catálogo completo de componentes de PC: GPUs, CPUs, RAM, almacenamiento y más.';
?>

<div class="catalogo-layout">

  <!-- ══════════════════════════════════════════
       SIDEBAR — Filtros
       ══════════════════════════════════════════ -->
  <aside class="catalogo-sidebar" aria-label="Filtros de búsqueda">

    <form method="GET" action="<?= BASE_URL ?>/componentes" id="filtrosForm">

      <div class="sidebar-block">
        <h2 class="sidebar-title">Filtros</h2>

        <!-- Buscador -->
        <div class="form-group">
          <label for="q">Buscar</label>
          <input type="text"
                 id="q" name="q"
                 class="form-control"
                 placeholder="Nombre o descripción..."
                 value="<?= htmlspecialchars($filtros['busqueda'] ?? '') ?>">
        </div>

        <!-- Categoría -->
        <div class="form-group">
          <label for="categoria">Categoría</label>
          <select id="categoria" name="categoria" class="form-control">
            <option value="">Todas</option>
            <?php foreach ($categorias as $cat): ?>
            <option value="<?= $cat['id_categoria'] ?>"
              <?= ($filtros['categoria'] ?? '') == $cat['id_categoria'] ? 'selected' : '' ?>>
              <?= htmlspecialchars($cat['nombre']) ?>
            </option>
            <?php endforeach; ?>
          </select>
        </div>

        <!-- Marca -->
        <div class="form-group">
          <label for="marca">Marca</label>
          <select id="marca" name="marca" class="form-control">
            <option value="">Todas</option>
            <?php foreach ($marcas as $m): ?>
            <option value="<?= $m['id_marca'] ?>"
              <?= ($filtros['marca'] ?? '') == $m['id_marca'] ? 'selected' : '' ?>>
              <?= htmlspecialchars($m['nombre']) ?>
            </option>
            <?php endforeach; ?>
          </select>
        </div>

        <!-- Precio -->
        <div class="form-group">
          <label>Precio (€)</label>
          <div style="display:flex; gap:8px;">
            <input type="number" name="precio_min" class="form-control"
                   placeholder="Mín" min="0" step="1"
                   value="<?= htmlspecialchars($filtros['precio_min'] ?? '') ?>">
            <input type="number" name="precio_max" class="form-control"
                   placeholder="Máx" min="0" step="1"
                   value="<?= htmlspecialchars($filtros['precio_max'] ?? '') ?>">
          </div>
        </div>

        <!-- Solo con stock -->
        <div class="form-group">
          <label class="form-check">
            <input type="checkbox" name="stock" value="1"
                   <?= !empty($filtros['stock']) ? 'checked' : '' ?>>
            Solo productos con stock
          </label>
        </div>

        <button type="submit" class="btn btn-primary btn-block">
          Buscar
        </button>

        <?php if (array_filter($filtros)): ?>
        <a href="<?= BASE_URL ?>/componentes"
           class="btn btn-secondary btn-block mt-1">
          Limpiar filtros
        </a>
        <?php endif; ?>
      </div>

    </form>
  </aside>

  <!-- ══════════════════════════════════════════
       CONTENIDO PRINCIPAL
       ══════════════════════════════════════════ -->
  <section class="catalogo-main">

    <!-- Cabecera resultados -->
    <div class="catalogo-header">
      <h1 class="catalogo-heading">Componentes</h1>
      <p class="catalogo-count">
        <?= $total ?> producto<?= $total !== 1 ? 's' : '' ?> encontrado<?= $total !== 1 ? 's' : '' ?>
        <?php if (!empty($filtros['busqueda'])): ?>
          para "<strong><?= htmlspecialchars($filtros['busqueda']) ?></strong>"
        <?php endif; ?>
      </p>
    </div>

    <!-- Sin resultados -->
    <?php if (empty($productos)): ?>
    <div class="empty-state">
      <span aria-hidden="true" style="font-size:56px;">&#128270;</span>
      <h3>No encontramos productos</h3>
      <p>Prueba con otros filtros o limpia la búsqueda.</p>
      <a href="<?= BASE_URL ?>/componentes" class="btn btn-primary mt-2">
        Ver todos los productos
      </a>
    </div>

    <?php else: ?>

    <!-- Cuadrícula -->
    <div class="products-grid">
      <?php foreach ($productos as $prod): ?>
      <article class="product-card">

        <!-- Imagen -->
        <a href="<?= BASE_URL ?>/componentes/ficha?id=<?= $prod['id_producto'] ?>">
          <?php if (!empty($prod['imagen_principal'])): ?>
            <img src="<?= BASE_URL ?>/uploads/<?= htmlspecialchars($prod['imagen_principal']) ?>"
                 alt="<?= htmlspecialchars($prod['nombre']) ?>"
                 class="product-card__img"
                 loading="lazy">
          <?php else: ?>
            <div class="product-card__img-placeholder" aria-hidden="true">&#9881;</div>
          <?php endif; ?>
        </a>

        <!-- Datos -->
        <div class="product-card__body">
          <span class="product-card__category">
            <?= htmlspecialchars($prod['categoria']) ?>
          </span>
          <h2 class="product-card__name">
            <a href="<?= BASE_URL ?>/componentes/ficha?id=<?= $prod['id_producto'] ?>">
              <?= htmlspecialchars($prod['nombre']) ?>
            </a>
          </h2>
          <p class="product-card__brand">
            <?= htmlspecialchars($prod['marca']) ?>
          </p>
          <!-- Badge stock -->
          <?php if ($prod['stock'] > 0): ?>
            <span class="badge badge-success">En stock (<?= $prod['stock'] ?>)</span>
          <?php else: ?>
            <span class="badge badge-danger">Sin stock</span>
          <?php endif; ?>
        </div>

        <!-- Precio + botón -->
        <div class="product-card__footer">
          <span class="product-card__price">
            <?= number_format($prod['precio'], 2, ',', '.') ?>&nbsp;€
          </span>
          <a href="<?= BASE_URL ?>/componentes/ficha?id=<?= $prod['id_producto'] ?>"
             class="btn btn-primary btn-sm">
            Ver
          </a>
        </div>

      </article>
      <?php endforeach; ?>
    </div>

    <!-- Paginación -->
    <?php if ($totalPags > 1): ?>
    <nav class="pagination" aria-label="Paginación">

      <?php
      // Construir query string conservando filtros
      $qs = http_build_query(array_filter([
        'q'          => $filtros['busqueda']  ?? '',
        'categoria'  => $filtros['categoria'] ?? '',
        'marca'      => $filtros['marca']     ?? '',
        'precio_min' => $filtros['precio_min']?? '',
        'precio_max' => $filtros['precio_max']?? '',
        'stock'      => !empty($filtros['stock']) ? 1 : '',
      ]));
      $base = BASE_URL . '/componentes?' . ($qs ? $qs . '&' : '');
      ?>

      <!-- Anterior -->
      <?php if ($pagina > 1): ?>
        <a href="<?= $base ?>pagina=<?= $pagina - 1 ?>" aria-label="Página anterior">&#8592;</a>
      <?php else: ?>
        <span class="disabled">&#8592;</span>
      <?php endif; ?>

      <!-- Números -->
      <?php for ($i = max(1, $pagina - 2); $i <= min($totalPags, $pagina + 2); $i++): ?>
        <?php if ($i === $pagina): ?>
          <span class="active" aria-current="page"><?= $i ?></span>
        <?php else: ?>
          <a href="<?= $base ?>pagina=<?= $i ?>"><?= $i ?></a>
        <?php endif; ?>
      <?php endfor; ?>

      <!-- Siguiente -->
      <?php if ($pagina < $totalPags): ?>
        <a href="<?= $base ?>pagina=<?= $pagina + 1 ?>" aria-label="Página siguiente">&#8594;</a>
      <?php else: ?>
        <span class="disabled">&#8594;</span>
      <?php endif; ?>

    </nav>
    <?php endif; ?>

    <?php endif; // fin if productos ?>

  </section><!-- /.catalogo-main -->

</div><!-- /.catalogo-layout -->


<!-- CSS específico del catálogo (inline para no crear otro archivo) -->
<style>
.catalogo-layout {
  display: grid;
  grid-template-columns: 260px 1fr;
  gap: 32px;
  align-items: start;
}
.catalogo-sidebar { position: sticky; top: 84px; }
.sidebar-block {
  background: #fff;
  border: 1px solid var(--borde);
  border-radius: var(--radio);
  padding: 24px;
}
.sidebar-title {
  font-size: 16px;
  font-weight: 700;
  color: var(--azul-oscuro);
  margin-bottom: 20px;
  padding-bottom: 12px;
  border-bottom: 2px solid var(--azul-electrico);
}
.catalogo-header {
  display: flex;
  align-items: baseline;
  justify-content: space-between;
  margin-bottom: 24px;
  flex-wrap: wrap;
  gap: 8px;
}
.catalogo-heading {
  font-size: 26px;
  font-weight: 700;
  color: var(--azul-oscuro);
}
.catalogo-count { font-size: 14px; color: var(--gris-texto); }
.empty-state {
  text-align: center;
  padding: 64px 20px;
  color: var(--gris-texto);
}
.empty-state h3 { font-size: 20px; margin: 16px 0 8px; color: var(--azul-oscuro); }

@media (max-width: 768px) {
  .catalogo-layout { grid-template-columns: 1fr; }
  .catalogo-sidebar { position: static; }
}
</style>
