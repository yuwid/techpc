<?php
// views/admin/dashboard.php
$pageTitle = 'Panel de administración';
?>

<!-- Cabecera admin -->
<div class="admin-page-header">
  <div>
    <h1 class="admin-page-title">&#9881; Panel de administración</h1>
    <p class="admin-page-subtitle">Bienvenido, <?= htmlspecialchars($_SESSION['usuario_nombre']) ?></p>
  </div>
  <div style="display:flex; gap:10px; flex-wrap:wrap;">
    <a href="<?= BASE_URL ?>/admin/productos" class="btn btn-primary btn-sm">
      &#128230; Gestionar productos
    </a>
    <a href="<?= BASE_URL ?>/admin/logs" class="btn btn-secondary btn-sm">
      &#128196; Ver logs
    </a>
  </div>
</div>

<!-- Tarjetas estadísticas -->
<div class="stats-grid">
  <div class="stat-card stat-blue">
    <div class="stat-icon">&#128230;</div>
    <div class="stat-info">
      <span class="stat-value"><?= count($productos) ?></span>
      <span class="stat-label">Productos totales</span>
    </div>
  </div>
  <div class="stat-card stat-green">
    <div class="stat-icon">&#10003;</div>
    <div class="stat-info">
      <span class="stat-value">
        <?= count(array_filter($productos, fn($p) => $p['activo'] && $p['stock'] > 0)) ?>
      </span>
      <span class="stat-label">Con stock</span>
    </div>
  </div>
  <div class="stat-card stat-red">
    <div class="stat-icon">&#9888;</div>
    <div class="stat-info">
      <span class="stat-value">
        <?= count(array_filter($productos, fn($p) => $p['activo'] && $p['stock'] == 0)) ?>
      </span>
      <span class="stat-label">Sin stock</span>
    </div>
  </div>
  <div class="stat-card stat-purple">
    <div class="stat-icon">&#128100;</div>
    <div class="stat-info">
      <span class="stat-value"><?= count($usuarios) ?></span>
      <span class="stat-label">Usuarios registrados</span>
    </div>
  </div>
</div>

<!-- Últimos logs -->
<div class="card mt-4">
  <div class="card-header" style="display:flex; justify-content:space-between; align-items:center;">
    <span>&#128196; Últimas acciones</span>
    <a href="<?= BASE_URL ?>/admin/logs" class="btn btn-secondary btn-sm">Ver todos</a>
  </div>
  <div class="card-body" style="padding:0;">
    <?php if (empty($logs)): ?>
      <p style="padding:20px; color:var(--gris-texto); text-align:center;">
        No hay registros de actividad aún.
      </p>
    <?php else: ?>
    <div class="table-responsive">
      <table class="table" aria-label="Últimas acciones administrativas">
        <thead>
          <tr>
            <th>Fecha</th>
            <th>Usuario</th>
            <th>Acción</th>
            <th>Detalle</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach (array_slice($logs, 0, 10) as $log): ?>
          <tr>
            <td style="white-space:nowrap; font-size:12px; color:var(--gris-texto);">
              <?= date('d/m/Y H:i', strtotime($log['fecha'])) ?>
            </td>
            <td style="font-size:13px;"><?= htmlspecialchars($log['usuario'] ?? $log['nombre'] ?? '—') ?></td>
            <td>
              <span class="badge <?= match(true) {
                str_contains($log['accion'], 'ALTA')       => 'badge-success',
                str_contains($log['accion'], 'BAJA')       => 'badge-danger',
                str_contains($log['accion'], 'EDICION')    => 'badge-warning',
                str_contains($log['accion'], 'IMPORTACION')=> 'badge-primary',
                default                                    => 'badge-primary'
              } ?>">
                <?= htmlspecialchars($log['accion']) ?>
              </span>
            </td>
            <td style="font-size:13px; color:var(--gris-texto);">
              <?= htmlspecialchars($log['detalle']) ?>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
    <?php endif; ?>
  </div>
</div>

<!-- Últimos productos -->
<div class="card mt-3">
  <div class="card-header" style="display:flex; justify-content:space-between; align-items:center;">
    <span>&#128230; Productos recientes</span>
    <a href="<?= BASE_URL ?>/admin/productos" class="btn btn-secondary btn-sm">Gestionar</a>
  </div>
  <div class="card-body" style="padding:0;">
    <div class="table-responsive">
      <table class="table" aria-label="Productos recientes">
        <thead>
          <tr>
            <th>SKU</th>
            <th>Nombre</th>
            <th>Categoría</th>
            <th>Precio</th>
            <th>Stock</th>
            <th>Estado</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach (array_slice($productos, 0, 6) as $prod): ?>
          <tr>
            <td style="font-size:12px; color:var(--gris-texto);">
              <?= htmlspecialchars($prod['sku']) ?>
            </td>
            <td style="font-weight:600; font-size:13px;">
              <?= htmlspecialchars($prod['nombre']) ?>
            </td>
            <td style="font-size:13px;"><?= htmlspecialchars($prod['categoria']) ?></td>
            <td style="font-weight:600; color:var(--azul-oscuro);">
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
              <?php if ($prod['activo']): ?>
                <span class="badge badge-success">Activo</span>
              <?php else: ?>
                <span class="badge badge-danger">Inactivo</span>
              <?php endif; ?>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<style>
.admin-page-header {
  display: flex;
  justify-content: space-between;
  align-items: flex-start;
  margin-bottom: 28px;
  flex-wrap: wrap;
  gap: 16px;
}
.admin-page-title {
  font-size: 26px;
  font-weight: 700;
  color: var(--azul-oscuro);
}
.admin-page-subtitle { font-size: 14px; color: var(--gris-texto); margin-top: 4px; }

/* Stats */
.stats-grid {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
  gap: 20px;
  margin-bottom: 8px;
}
.stat-card {
  background: #fff;
  border-radius: var(--radio);
  padding: 20px 24px;
  display: flex;
  align-items: center;
  gap: 16px;
  border: 1px solid var(--borde);
  border-left: 4px solid transparent;
  box-shadow: var(--sombra);
}
.stat-blue   { border-left-color: var(--azul-electrico); }
.stat-green  { border-left-color: #28A745; }
.stat-red    { border-left-color: #DC3545; }
.stat-purple { border-left-color: #6F42C1; }
.stat-icon   { font-size: 28px; }
.stat-value  { display: block; font-size: 28px; font-weight: 700; color: var(--azul-oscuro); }
.stat-label  { display: block; font-size: 12px; color: var(--gris-texto); margin-top: 2px; }
</style>
