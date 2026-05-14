<?php
// views/home/index.php
$pageTitle = 'Inicio';
$pageDesc  = 'TechPC — Catálogo de componentes informáticos';
?>

<!-- Hero -->
<section style="text-align:center; padding: 60px 0 48px;">
  <h1 style="font-size:42px; font-weight:700; color:var(--azul-oscuro); margin-bottom:12px;">
    <span style="color:var(--azul-electrico);">Tech</span>PC
  </h1>
  <p style="font-size:18px; color:var(--gris-texto); margin-bottom:28px;">
    Componentes de PC — Catálogo académico
  </p>
  <a href="<?= BASE_URL ?>/componentes" class="btn btn-primary" style="font-size:16px; padding:14px 32px;">
    Ver catálogo &#8594;
  </a>
</section>

<!-- Productos destacados -->
<?php if (!empty($destacados)): ?>
<section>
  <h2 style="font-size:22px; font-weight:700; color:var(--azul-oscuro); margin-bottom:8px;">
    Novedades
  </h2>
  <p style="color:var(--gris-texto); margin-bottom:24px; font-size:14px;">
    Los últimos componentes añadidos al catálogo
  </p>

  <div class="products-grid">
    <?php foreach ($destacados as $prod): ?>
    <article class="product-card">
      <?php if (!empty($prod['imagen_principal'])): ?>
        <img src="<?= BASE_URL ?>/uploads/<?= htmlspecialchars($prod['imagen_principal']) ?>"
             alt="<?= htmlspecialchars($prod['nombre']) ?>"
             class="product-card__img"
             loading="lazy">
      <?php else: ?>
        <div class="product-card__img-placeholder" aria-hidden="true">&#9881;</div>
      <?php endif; ?>

      <div class="product-card__body">
        <span class="product-card__category">
          <?= htmlspecialchars($prod['categoria']) ?>
        </span>
        <h3 class="product-card__name">
          <a href="<?= BASE_URL ?>/componentes/ficha?id=<?= $prod['id_producto'] ?>"
             style="color:inherit;">
            <?= htmlspecialchars($prod['nombre']) ?>
          </a>
        </h3>
        <p class="product-card__brand"><?= htmlspecialchars($prod['marca']) ?></p>
      </div>

      <div class="product-card__footer">
        <span class="product-card__price">
          <?= number_format($prod['precio'], 2, ',', '.') ?>&nbsp;€
        </span>
        <a href="<?= BASE_URL ?>/componentes/ficha?id=<?= $prod['id_producto'] ?>"
           class="btn btn-secondary btn-sm">
          Ver
        </a>
      </div>
    </article>
    <?php endforeach; ?>
  </div>

  <div class="text-center mt-4">
    <a href="<?= BASE_URL ?>/componentes" class="btn btn-primary">
      Ver todo el catálogo
    </a>
  </div>
</section>
<?php endif; ?>