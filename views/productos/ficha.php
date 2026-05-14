<?php
// views/productos/ficha.php
$pageTitle = htmlspecialchars($producto['nombre']);
$pageDesc  = htmlspecialchars(substr($producto['descripcion'] ?? '', 0, 155));
?>

<!-- Migas de pan -->
<nav class="breadcrumb" aria-label="Ruta de navegación">
  <a href="<?= BASE_URL ?>">Home</a>
  <span aria-hidden="true"> / </span>
  <a href="<?= BASE_URL ?>/componentes">Componentes</a>
  <span aria-hidden="true"> / </span>
  <a href="<?= BASE_URL ?>/componentes?categoria=<?= $producto['id_categoria'] ?>">
    <?= htmlspecialchars($producto['categoria']) ?>
  </a>
  <span aria-hidden="true"> / </span>
  <span aria-current="page"><?= htmlspecialchars($producto['nombre']) ?></span>
</nav>

<!-- Layout ficha -->
<div class="ficha-layout">

  <!-- ══════════════════════════════════════════
       COLUMNA IZQUIERDA — Galería de imágenes
       ══════════════════════════════════════════ -->
  <div class="ficha-galeria">

    <?php if (!empty($producto['imagenes'])): ?>

      <!-- Imagen principal -->
      <div class="ficha-img-principal">
        <img id="imgPrincipal"
             src="<?= BASE_URL ?>/uploads/<?= htmlspecialchars($producto['imagenes'][0]['ruta']) ?>"
             alt="<?= htmlspecialchars($producto['imagenes'][0]['alt_text'] ?: $producto['nombre']) ?>"
             style="width:100%; height:360px; object-fit:contain; background:#F8FAFD; border-radius:var(--radio); border:1px solid var(--borde);">
      </div>

      <!-- Miniaturas si hay más de una imagen -->
      <?php if (count($producto['imagenes']) > 1): ?>
      <div class="ficha-thumbs" role="list" aria-label="Galería de imágenes">
        <?php foreach ($producto['imagenes'] as $img): ?>
        <button class="ficha-thumb"
                onclick="document.getElementById('imgPrincipal').src='<?= BASE_URL ?>/uploads/<?= htmlspecialchars($img['ruta']) ?>'"
                aria-label="Ver imagen <?= htmlspecialchars($img['alt_text'] ?: $producto['nombre']) ?>">
          <img src="<?= BASE_URL ?>/uploads/<?= htmlspecialchars($img['ruta']) ?>"
               alt=""
               style="width:70px; height:70px; object-fit:contain;">
        </button>
        <?php endforeach; ?>
      </div>
      <?php endif; ?>

    <?php else: ?>
      <!-- Sin imagen -->
      <div style="width:100%; height:360px; background:#F0F4FA; border-radius:var(--radio); border:1px solid var(--borde); display:flex; align-items:center; justify-content:center; font-size:72px; color:#BCC8D8;" aria-hidden="true">
        &#9881;
      </div>
    <?php endif; ?>

  </div><!-- /.ficha-galeria -->


  <!-- ══════════════════════════════════════════
       COLUMNA DERECHA — Información del producto
       ══════════════════════════════════════════ -->
  <div class="ficha-info">

    <!-- Categoría + nombre -->
    <p class="product-card__category" style="font-size:13px; margin-bottom:6px;">
      <?= htmlspecialchars($producto['categoria']) ?> &mdash;
      <?= htmlspecialchars($producto['marca']) ?>
    </p>
    <h1 class="ficha-nombre"><?= htmlspecialchars($producto['nombre']) ?></h1>
    <p class="ficha-sku">SKU: <?= htmlspecialchars($producto['sku']) ?></p>

    <!-- Precio -->
    <div class="ficha-precio">
      <?= number_format($producto['precio'], 2, ',', '.') ?>&nbsp;€
    </div>

    <!-- Stock -->
    <div style="margin-bottom:20px;">
      <?php if ($producto['stock'] > 0): ?>
        <span class="badge badge-success">
          &#10003; En stock — <?= $producto['stock'] ?> unidades disponibles
        </span>
      <?php else: ?>
        <span class="badge badge-danger">&#10007; Sin stock</span>
      <?php endif; ?>
    </div>

    <!-- Descripción -->
    <?php if (!empty($producto['descripcion'])): ?>
    <p class="ficha-descripcion">
      <?= htmlspecialchars($producto['descripcion']) ?>
    </p>
    <?php endif; ?>

    <!-- Botón añadir al carrito -->
    <?php if ($producto['stock'] > 0): ?>
      <?php if (!empty($_SESSION['usuario_id'])): ?>
      <form method="POST" action="<?= BASE_URL ?>/cesta/anyadir" class="ficha-form-carrito">
        <input type="hidden" name="csrf_token"  value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">
        <input type="hidden" name="id_producto" value="<?= $producto['id_producto'] ?>">
        <div style="display:flex; gap:12px; align-items:center; margin-bottom:16px;">
          <label for="cantidad" style="font-weight:600; font-size:14px; white-space:nowrap;">
            Cantidad
          </label>
          <input type="number" id="cantidad" name="cantidad"
                 value="1" min="1" max="<?= $producto['stock'] ?>"
                 class="form-control" style="width:80px;">
        </div>
        <button type="submit" class="btn btn-primary btn-block" style="font-size:16px; padding:14px;">
          &#128722; Añadir al carrito
        </button>
      </form>
      <?php else: ?>
      <div class="alert alert-info" style="margin-top:8px;">
        <a href="<?= BASE_URL ?>/login"><strong>Inicia sesión</strong></a>
        para añadir este producto al carrito.
      </div>
      <?php endif; ?>
    <?php else: ?>
      <button class="btn btn-secondary btn-block" disabled style="cursor:not-allowed; opacity:.6;">
        Sin stock
      </button>
    <?php endif; ?>

  </div><!-- /.ficha-info -->

</div><!-- /.ficha-layout -->


<!-- ══════════════════════════════════════════
     ESPECIFICACIONES TÉCNICAS
     ══════════════════════════════════════════ -->
<?php if (!empty($producto['especificaciones'])): ?>
<section class="ficha-specs" aria-labelledby="specs-titulo">
  <h2 id="specs-titulo" class="ficha-section-title">
    Especificaciones técnicas
  </h2>
  <div class="table-responsive">
    <table class="table ficha-specs-tabla" aria-label="Especificaciones técnicas de <?= htmlspecialchars($producto['nombre']) ?>">
      <thead>
        <tr>
          <th scope="col">Característica</th>
          <th scope="col">Valor</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($producto['especificaciones'] as $spec): ?>
        <tr>
          <td style="font-weight:600; color:var(--azul-oscuro); width:35%;">
            <?= htmlspecialchars($spec['clave']) ?>
          </td>
          <td><?= htmlspecialchars($spec['valor']) ?></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</section>
<?php endif; ?>


<!-- Volver al catálogo -->
<div style="margin-top:32px;">
  <a href="<?= BASE_URL ?>/componentes" class="btn btn-secondary">
    &#8592; Volver al catálogo
  </a>
</div>


<!-- CSS específico de la ficha -->
<style>
/* Breadcrumb */
.breadcrumb {
  font-size: 13px;
  color: var(--gris-texto);
  margin-bottom: 24px;
  display: flex;
  flex-wrap: wrap;
  gap: 4px;
  align-items: center;
}
.breadcrumb a { color: var(--azul-electrico); }
.breadcrumb a:hover { text-decoration: underline; }

/* Layout de dos columnas */
.ficha-layout {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 48px;
  margin-bottom: 48px;
  align-items: start;
}

/* Galería */
.ficha-thumbs {
  display: flex;
  gap: 8px;
  margin-top: 12px;
  flex-wrap: wrap;
}
.ficha-thumb {
  background: #F8FAFD;
  border: 2px solid var(--borde);
  border-radius: var(--radio);
  cursor: pointer;
  padding: 4px;
  transition: border-color .2s;
}
.ficha-thumb:hover { border-color: var(--azul-electrico); }

/* Info */
.ficha-nombre {
  font-size: 26px;
  font-weight: 700;
  color: #1A1A2E;
  line-height: 1.3;
  margin-bottom: 4px;
}
.ficha-sku {
  font-size: 12px;
  color: var(--gris-texto);
  margin-bottom: 16px;
}
.ficha-precio {
  font-size: 36px;
  font-weight: 700;
  color: var(--azul-oscuro);
  margin-bottom: 16px;
}
.ficha-descripcion {
  font-size: 14px;
  line-height: 1.7;
  color: var(--gris-texto);
  margin-bottom: 24px;
  padding: 16px;
  background: var(--gris-claro);
  border-radius: var(--radio);
  border-left: 3px solid var(--azul-electrico);
}

/* Especificaciones */
.ficha-specs {
  background: #fff;
  border: 1px solid var(--borde);
  border-radius: var(--radio);
  padding: 28px;
  margin-bottom: 24px;
}
.ficha-section-title {
  font-size: 20px;
  font-weight: 700;
  color: var(--azul-oscuro);
  margin-bottom: 20px;
  padding-bottom: 12px;
  border-bottom: 2px solid var(--azul-electrico);
}
.ficha-specs-tabla th { background: var(--azul-oscuro); }

/* Responsive */
@media (max-width: 768px) {
  .ficha-layout { grid-template-columns: 1fr; gap: 24px; }
  .ficha-nombre { font-size: 20px; }
  .ficha-precio { font-size: 28px; }
}
</style>
