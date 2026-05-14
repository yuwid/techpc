<?php
// views/admin/productos.php
$pageTitle = 'Gestión de productos';
?>

<div class="admin-page-header">
  <div>
    <h1 class="admin-page-title">&#128230; Gestión de productos</h1>
    <p class="admin-page-subtitle">
      <a href="<?= BASE_URL ?>/admin">&#8592; Volver al dashboard</a>
    </p>
  </div>
  <button class="btn btn-primary"
          onclick="document.getElementById('modalCrear').style.display='flex'">
    + Nuevo producto
  </button>
</div>

<!-- Acciones CSV -->
<div class="csv-bar">
  <!-- Exportar -->
  <a href="<?= BASE_URL ?>/admin/csv/exportar" class="btn btn-secondary btn-sm">
    &#11015; Exportar CSV
  </a>
  <!-- Importar -->
  <form method="POST"
        action="<?= BASE_URL ?>/admin/csv/importar"
        enctype="multipart/form-data"
        style="display:flex; gap:8px; align-items:center;">
    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf) ?>">
    <input type="file"
           name="csv"
           accept=".csv"
           class="form-control"
           style="width:220px; padding:5px 10px; font-size:13px;"
           aria-label="Seleccionar archivo CSV">
    <button type="submit" class="btn btn-secondary btn-sm">
      &#11014; Importar CSV
    </button>
  </form>
  <span style="font-size:12px; color:var(--gris-texto);">
    Formato CSV: sku;nombre;descripcion;precio;stock;id_categoria;id_marca
  </span>
</div>

<!-- Tabla productos -->
<div class="card mt-3">
  <div class="card-body" style="padding:0;">
    <div class="table-responsive">
      <table class="table" aria-label="Listado de productos">
        <thead>
          <tr>
            <th>ID</th>
            <th>SKU</th>
            <th>Nombre</th>
            <th>Categoría</th>
            <th>Marca</th>
            <th>Precio</th>
            <th>Stock</th>
            <th>Estado</th>
            <th>Acciones</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($productos as $prod): ?>
          <tr <?= !$prod['activo'] ? 'style="opacity:.55;"' : '' ?>>
            <td style="font-size:12px; color:var(--gris-texto);"><?= $prod['id_producto'] ?></td>
            <td style="font-size:12px;"><?= htmlspecialchars($prod['sku']) ?></td>
            <td style="font-weight:600; font-size:13px; max-width:200px;">
              <?= htmlspecialchars($prod['nombre']) ?>
            </td>
            <td style="font-size:13px;"><?= htmlspecialchars($prod['categoria']) ?></td>
            <td style="font-size:13px;"><?= htmlspecialchars($prod['marca']) ?></td>
            <td style="font-weight:600; color:var(--azul-oscuro); white-space:nowrap;">
              <?= number_format($prod['precio'], 2, ',', '.') ?> €
            </td>
            <td>
              <?php if ($prod['stock'] > 0): ?>
                <span class="badge badge-success"><?= $prod['stock'] ?></span>
              <?php else: ?>
                <span class="badge badge-danger">0</span>
              <?php endif; ?>
            </td>
            <td>
              <?= $prod['activo']
                ? '<span class="badge badge-success">Activo</span>'
                : '<span class="badge badge-danger">Inactivo</span>' ?>
            </td>
            <td>
              <div style="display:flex; gap:6px;">
                <!-- Editar -->
                <button class="btn btn-secondary btn-sm"
                        onclick="abrirEditar(<?= htmlspecialchars(json_encode($prod)) ?>)"
                        aria-label="Editar <?= htmlspecialchars($prod['nombre']) ?>">
                  &#9998;
                </button>
                <!-- Borrar -->
                <form method="POST" action="<?= BASE_URL ?>/admin/productos/borrar"
                      onsubmit="return confirm('¿Desactivar el producto «<?= htmlspecialchars(addslashes($prod['nombre'])) ?>»?')">
                  <input type="hidden" name="csrf_token"  value="<?= htmlspecialchars($csrf) ?>">
                  <input type="hidden" name="id_producto" value="<?= $prod['id_producto'] ?>">
                  <button type="submit" class="btn btn-danger btn-sm"
                          aria-label="Eliminar <?= htmlspecialchars($prod['nombre']) ?>">
                    &#128465;
                  </button>
                </form>
              </div>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>


<!-- ════════════════════════════════════════
     MODAL CREAR PRODUCTO
     ════════════════════════════════════════ -->
<div id="modalCrear" class="modal-overlay" style="display:none;"
     role="dialog" aria-modal="true" aria-labelledby="modalCrearTitulo">
  <div class="modal-box">
    <div class="modal-header">
      <h2 id="modalCrearTitulo">Nuevo producto</h2>
      <button class="modal-close"
              onclick="document.getElementById('modalCrear').style.display='none'"
              aria-label="Cerrar">&#10005;</button>
    </div>
    <div class="modal-body">
      <form method="POST" action="<?= BASE_URL ?>/admin/productos/crear"
            enctype="multipart/form-data">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf) ?>">

        <div class="form-grid-2">
          <div class="form-group">
            <label for="c_sku">SKU *</label>
            <input type="text" id="c_sku" name="sku" class="form-control"
                   required placeholder="GPU-003">
          </div>
          <div class="form-group">
            <label for="c_nombre">Nombre *</label>
            <input type="text" id="c_nombre" name="nombre" class="form-control"
                   required placeholder="Nombre del producto">
          </div>
        </div>

        <div class="form-group">
          <label for="c_desc">Descripción</label>
          <textarea id="c_desc" name="descripcion" class="form-control" rows="3"
                    placeholder="Descripción del producto..."></textarea>
        </div>

        <div class="form-grid-2">
          <div class="form-group">
            <label for="c_precio">Precio (€) *</label>
            <input type="number" id="c_precio" name="precio" class="form-control"
                   required min="0" step="0.01" placeholder="0.00">
          </div>
          <div class="form-group">
            <label for="c_stock">Stock *</label>
            <input type="number" id="c_stock" name="stock" class="form-control"
                   required min="0" placeholder="0">
          </div>
        </div>

        <div class="form-grid-2">
          <div class="form-group">
            <label for="c_cat">Categoría *</label>
            <select id="c_cat" name="id_categoria" class="form-control" required>
              <?php foreach ($categorias as $cat): ?>
              <option value="<?= $cat['id_categoria'] ?>">
                <?= htmlspecialchars($cat['nombre']) ?>
              </option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="form-group">
            <label for="c_marca">Marca *</label>
            <select id="c_marca" name="id_marca" class="form-control" required>
              <?php foreach ($marcas as $m): ?>
              <option value="<?= $m['id_marca'] ?>">
                <?= htmlspecialchars($m['nombre']) ?>
              </option>
              <?php endforeach; ?>
            </select>
          </div>
        </div>

        <div class="form-group">
          <label for="c_imagen">Imagen del producto</label>
          <input type="file" id="c_imagen" name="imagen"
                 accept="image/jpeg,image/png,image/webp"
                 class="form-control" style="padding:6px;">
          <p style="font-size:11px; color:var(--gris-texto); margin-top:4px;">
            JPG, PNG o WebP · máx. 2 MB
          </p>
        </div>

        <div class="modal-footer">
          <button type="button" class="btn btn-secondary"
                  onclick="document.getElementById('modalCrear').style.display='none'">
            Cancelar
          </button>
          <button type="submit" class="btn btn-primary">
            Guardar producto
          </button>
        </div>
      </form>
    </div>
  </div>
</div>


<!-- ════════════════════════════════════════
     MODAL EDITAR PRODUCTO
     ════════════════════════════════════════ -->
<div id="modalEditar" class="modal-overlay" style="display:none;"
     role="dialog" aria-modal="true" aria-labelledby="modalEditarTitulo">
  <div class="modal-box">
    <div class="modal-header">
      <h2 id="modalEditarTitulo">Editar producto</h2>
      <button class="modal-close"
              onclick="document.getElementById('modalEditar').style.display='none'"
              aria-label="Cerrar">&#10005;</button>
    </div>
    <div class="modal-body">
      <form method="POST" action="<?= BASE_URL ?>/admin/productos/editar"
            enctype="multipart/form-data">
        <input type="hidden" name="csrf_token"  value="<?= htmlspecialchars($csrf) ?>">
        <input type="hidden" name="id_producto" id="e_id">

        <div class="form-grid-2">
          <div class="form-group">
            <label for="e_sku">SKU *</label>
            <input type="text" id="e_sku" name="sku" class="form-control" required>
          </div>
          <div class="form-group">
            <label for="e_nombre">Nombre *</label>
            <input type="text" id="e_nombre" name="nombre" class="form-control" required>
          </div>
        </div>

        <div class="form-group">
          <label for="e_desc">Descripción</label>
          <textarea id="e_desc" name="descripcion" class="form-control" rows="3"></textarea>
        </div>

        <div class="form-grid-2">
          <div class="form-group">
            <label for="e_precio">Precio (€) *</label>
            <input type="number" id="e_precio" name="precio"
                   class="form-control" required min="0" step="0.01">
          </div>
          <div class="form-group">
            <label for="e_stock">Stock *</label>
            <input type="number" id="e_stock" name="stock"
                   class="form-control" required min="0">
          </div>
        </div>

        <div class="form-grid-2">
          <div class="form-group">
            <label for="e_cat">Categoría *</label>
            <select id="e_cat" name="id_categoria" class="form-control" required>
              <?php foreach ($categorias as $cat): ?>
              <option value="<?= $cat['id_categoria'] ?>">
                <?= htmlspecialchars($cat['nombre']) ?>
              </option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="form-group">
            <label for="e_marca">Marca *</label>
            <select id="e_marca" name="id_marca" class="form-control" required>
              <?php foreach ($marcas as $m): ?>
              <option value="<?= $m['id_marca'] ?>">
                <?= htmlspecialchars($m['nombre']) ?>
              </option>
              <?php endforeach; ?>
            </select>
          </div>
        </div>

        <div class="form-group">
          <label for="e_imagen">Nueva imagen (opcional)</label>
          <input type="file" id="e_imagen" name="imagen"
                 accept="image/jpeg,image/png,image/webp"
                 class="form-control" style="padding:6px;">
        </div>

        <div class="modal-footer">
          <button type="button" class="btn btn-secondary"
                  onclick="document.getElementById('modalEditar').style.display='none'">
            Cancelar
          </button>
          <button type="submit" class="btn btn-primary">
            Guardar cambios
          </button>
        </div>
      </form>
    </div>
  </div>
</div>


<style>
/* Barra CSV */
.csv-bar {
  display: flex;
  align-items: center;
  gap: 16px;
  flex-wrap: wrap;
  background: #fff;
  border: 1px solid var(--borde);
  border-radius: var(--radio);
  padding: 14px 20px;
  margin-bottom: 4px;
}

/* Reutilizar admin-page-header del dashboard */
.admin-page-header {
  display: flex;
  justify-content: space-between;
  align-items: flex-start;
  margin-bottom: 20px;
  flex-wrap: wrap;
  gap: 16px;
}
.admin-page-title   { font-size: 24px; font-weight: 700; color: var(--azul-oscuro); }
.admin-page-subtitle { font-size: 13px; color: var(--gris-texto); margin-top: 4px; }

/* Modal */
.modal-overlay {
  position: fixed;
  inset: 0;
  background: rgba(0,0,0,.5);
  z-index: 2000;
  display: flex;
  align-items: center;
  justify-content: center;
  padding: 20px;
}
.modal-box {
  background: #fff;
  border-radius: 12px;
  width: 100%;
  max-width: 600px;
  max-height: 90vh;
  overflow-y: auto;
  box-shadow: 0 8px 32px rgba(0,0,0,.25);
}
.modal-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 20px 24px;
  border-bottom: 1px solid var(--borde);
}
.modal-header h2 { font-size: 18px; font-weight: 700; color: var(--azul-oscuro); }
.modal-close {
  background: none; border: none;
  font-size: 20px; cursor: pointer;
  color: var(--gris-texto);
  padding: 4px 8px; border-radius: 4px;
  transition: background .2s;
}
.modal-close:hover { background: var(--gris-claro); }
.modal-body   { padding: 24px; }
.modal-footer {
  display: flex;
  justify-content: flex-end;
  gap: 10px;
  padding-top: 16px;
  border-top: 1px solid var(--borde);
  margin-top: 8px;
}
.form-grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }

/* Cerrar modal con Escape */
@media (max-width: 600px) {
  .form-grid-2 { grid-template-columns: 1fr; }
}
</style>

<script>
// Rellenar modal de edición con los datos del producto
function abrirEditar(prod) {
  document.getElementById('e_id').value      = prod.id_producto;
  document.getElementById('e_sku').value     = prod.sku;
  document.getElementById('e_nombre').value  = prod.nombre;
  document.getElementById('e_desc').value    = prod.descripcion || '';
  document.getElementById('e_precio').value  = prod.precio;
  document.getElementById('e_stock').value   = prod.stock;
  document.getElementById('e_cat').value     = prod.id_categoria;
  document.getElementById('e_marca').value   = prod.id_marca;
  document.getElementById('modalEditar').style.display = 'flex';
}

// Cerrar modales al pulsar fuera o Escape
document.addEventListener('keydown', function(e) {
  if (e.key === 'Escape') {
    document.getElementById('modalCrear').style.display  = 'none';
    document.getElementById('modalEditar').style.display = 'none';
  }
});
['modalCrear','modalEditar'].forEach(function(id) {
  document.getElementById(id).addEventListener('click', function(e) {
    if (e.target === this) this.style.display = 'none';
  });
});
</script>
