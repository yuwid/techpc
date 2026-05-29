<?php
// views/carrito/index.php
$pageTitle = 'Mi cesta';
?>

<div class="cesta-wrapper">

  <!-- Título -->
  <div class="cesta-header">
    <h1 class="cesta-title">&#128722; Mi cesta</h1>
    <a href="<?= BASE_URL ?>/componentes" class="btn btn-secondary btn-sm">
      &#8592; Seguir comprando
    </a>
  </div>

  <?php if (empty($lineas)): ?>
  <!-- ── Carrito vacío ───────────────────────────────────── -->
  <div class="cesta-vacia">
    <span aria-hidden="true" style="font-size:64px;">&#128722;</span>
    <h2>Tu cesta está vacía</h2>
    <p>Explora el catálogo y añade los componentes que necesites.</p>
    <a href="<?= BASE_URL ?>/componentes" class="btn btn-primary mt-2">
      Ver catálogo
    </a>
  </div>

  <?php else: ?>
  <!-- ── Layout cesta ─────────────────────────────────────── -->
  <div class="cesta-layout">

    <!-- Columna izquierda: líneas -->
    <div class="cesta-lineas">

      <!-- Cabecera tabla -->
    <div class="cesta-tabla-head">
        <span></span> <span>Producto</span>
        <span class="text-center">Precio</span>
        <span class="text-center">Cantidad</span>
        <span class="text-right">Importe</span>
        <span></span>
      </div>

      <?php foreach ($lineas as $linea): ?>
      <div class="cesta-linea">

        <!-- Imagen -->
        <div class="cesta-linea-img">
          <?php if (!empty($linea['imagen'])): ?>
            <img src="<?= BASE_URL ?>/uploads/<?= htmlspecialchars($linea['imagen']) ?>"
                 alt="<?= htmlspecialchars($linea['nombre']) ?>"
                 loading="lazy">
          <?php else: ?>
            <div class="cesta-linea-img-placeholder" aria-hidden="true">&#9881;</div>
          <?php endif; ?>
        </div>

        <!-- Nombre y SKU -->
        <div class="cesta-linea-info">
          <a href="<?= BASE_URL ?>/componentes/ficha?id=<?= $linea['id_producto'] ?>"
             class="cesta-linea-nombre">
            <?= htmlspecialchars($linea['nombre']) ?>
          </a>
          <span class="cesta-linea-sku">SKU: <?= htmlspecialchars($linea['sku']) ?></span>
        </div>

        <!-- Precio unitario -->
        <div class="cesta-linea-precio text-center">
          <?= number_format($linea['precio_unitario'], 2, ',', '.') ?> €
        </div>

        <!-- Actualizar cantidad -->
        <div class="cesta-linea-cantidad text-center">
          <form method="POST" action="<?= BASE_URL ?>/cesta/actualizar"
                class="form-cantidad">
            <input type="hidden" name="csrf_token"  value="<?= htmlspecialchars($csrf) ?>">
            <input type="hidden" name="id_producto" value="<?= $linea['id_producto'] ?>">
            <input type="number"
                   name="cantidad"
                   value="<?= (int)$linea['cantidad'] ?>"
                   min="1" max="99"
                   class="form-control cantidad-input"
                   aria-label="Cantidad de <?= htmlspecialchars($linea['nombre']) ?>"
                   onchange="this.form.submit()">
          </form>
        </div>

        <!-- Subtotal -->
        <div class="cesta-linea-subtotal text-right">
          <strong><?= number_format($linea['subtotal'], 2, ',', '.') ?> €</strong>
        </div>

        <!-- Eliminar -->
        <div class="cesta-linea-eliminar">
          <form method="POST" action="<?= BASE_URL ?>/cesta/eliminar">
            <input type="hidden" name="csrf_token"  value="<?= htmlspecialchars($csrf) ?>">
            <input type="hidden" name="id_producto" value="<?= $linea['id_producto'] ?>">
            <button type="submit"
                    class="btn-eliminar"
                    aria-label="Eliminar <?= htmlspecialchars($linea['nombre']) ?>"
                    onclick="return confirm('¿Eliminar este producto del carrito?')">
              &#10005;
            </button>
          </form>
        </div>

      </div><!-- /.cesta-linea -->
      <?php endforeach; ?>

    </div><!-- /.cesta-lineas -->

    <!-- Columna derecha: resumen -->
    <aside class="cesta-resumen" aria-label="Resumen del pedido">

      <div class="card">
        <div class="card-header">Resumen del pedido</div>
        <div class="card-body">

          <!-- Desglose -->
          <div class="resumen-fila">
            <span>Subtotal</span>
            <span><?= number_format($total, 2, ',', '.') ?> €</span>
          </div>
          <div class="resumen-fila">
            <span>Gastos de envío</span>
            <span class="badge badge-success">Gratis (demo)</span>
          </div>

          <hr style="border:none; border-top:1px solid var(--borde); margin:16px 0;">

          <!-- Total -->
          <div class="resumen-total">
            <span>Total a pagar</span>
            <span><?= number_format($total, 2, ',', '.') ?> €</span>
          </div>

          <!-- Botón checkout (desactivado — modo académico) -->
          <button class="btn btn-primary btn-block mt-3"
                  disabled
                  style="cursor:not-allowed; opacity:.6;"
                  title="Función no disponible en versión académica">
            &#128274; Finalizar compra
          </button>

          <div class="alert alert-warning mt-2" style="font-size:12px; padding:10px 14px;">
            &#9888;&#65039; Proyecto académico — el pago no está implementado.
          </div>

        </div>
      </div>

      <!-- Seguir comprando -->
      <a href="<?= BASE_URL ?>/componentes"
         class="btn btn-secondary btn-block mt-2">
        &#8592; Seguir comprando
      </a>

    </aside>

  </div><!-- /.cesta-layout -->
  <?php endif; ?>

</div><!-- /.cesta-wrapper -->


<style>
.cesta-wrapper { max-width: 1100px; margin: 0 auto; }

.cesta-header {
  display: flex;
  align-items: center;
  justify-content: space-between;
  margin-bottom: 28px;
  flex-wrap: wrap;
  gap: 12px;
}
.cesta-title {
  font-size: 26px;
  font-weight: 700;
  color: var(--azul-oscuro);
}

/* Vacía */
.cesta-vacia {
  text-align: center;
  padding: 80px 20px;
  color: var(--gris-texto);
}
.cesta-vacia h2 {
  font-size: 22px;
  color: var(--azul-oscuro);
  margin: 16px 0 8px;
}

/* Layout dos columnas */
.cesta-layout {
  display: grid;
  grid-template-columns: 1fr 320px;
  gap: 28px;
  align-items: start;
}

/* Cabecera tabla */
.cesta-tabla-head {
  display: grid;
  grid-template-columns: 80px 1fr 100px 100px 120px 40px;
  gap: 12px;
  padding: 10px 16px;
  background: var(--azul-oscuro);
  color: #fff;
  border-radius: var(--radio) var(--radio) 0 0;
  font-size: 13px;
  font-weight: 600;
}

/* Línea de producto */
.cesta-linea {
  display: grid;
  grid-template-columns: 80px 1fr 100px 100px 120px 40px;
  gap: 12px;
  align-items: center;
  padding: 16px;
  background: #fff;
  border: 1px solid var(--borde);
  border-top: none;
}

.cesta-linea:last-child {
  border-radius: 0 0 var(--radio) var(--radio);
}

/* Imagen línea */
.cesta-linea-img img {
  width: 72px;
  height: 72px;
  object-fit: contain;
  background: #F8FAFD;
  border-radius: var(--radio);
  border: 1px solid var(--borde);
  padding: 4px;
}
.cesta-linea-img-placeholder {
  width: 72px;
  height: 72px;
  background: #F0F4FA;
  border-radius: var(--radio);
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 28px;
  color: #BCC8D8;
}

/* Info */
.cesta-linea-nombre {
  font-weight: 600;
  color: #1A1A2E;
  font-size: 14px;
  display: block;
  margin-bottom: 4px;
}
.cesta-linea-nombre:hover { color: var(--azul-electrico); }
.cesta-linea-sku { font-size: 11px; color: var(--gris-texto); }

/* Input cantidad */
.cantidad-input {
  width: 70px;
  text-align: center;
  padding: 6px 8px;
  font-size: 14px;
}

/* Botón eliminar */
.btn-eliminar {
  background: none;
  border: 1.5px solid #DC3545;
  color: #DC3545;
  border-radius: 6px;
  width: 32px;
  height: 32px;
  cursor: pointer;
  font-size: 14px;
  display: flex;
  align-items: center;
  justify-content: center;
  transition: background .2s, color .2s;
}
.btn-eliminar:hover { background: #DC3545; color: #fff; }

/* Resumen */
.resumen-fila {
  display: flex;
  justify-content: space-between;
  font-size: 14px;
  margin-bottom: 12px;
  color: var(--gris-texto);
}
.resumen-total {
  display: flex;
  justify-content: space-between;
  font-size: 20px;
  font-weight: 700;
  color: var(--azul-oscuro);
}

/* Responsive */
@media (max-width: 900px) {
  .cesta-layout { grid-template-columns: 1fr; }
  .cesta-tabla-head { display: none; }
  .cesta-linea {
    grid-template-columns: 72px 1fr auto;
    grid-template-rows: auto auto;
  }
}
</style>
