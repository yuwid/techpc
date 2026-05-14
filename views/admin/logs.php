<?php
// views/admin/logs.php
$pageTitle = 'Registro de actividad';
?>

<div class="admin-page-header">
  <div>
    <h1 class="admin-page-title">&#128196; Registro de actividad</h1>
    <p class="admin-page-subtitle">
      <a href="<?= BASE_URL ?>/admin">&#8592; Volver al dashboard</a>
    </p>
  </div>
</div>

<div class="card">
  <div class="card-header">
    Últimas <?= count($logs) ?> acciones administrativas
  </div>
  <div class="card-body" style="padding:0;">

    <?php if (empty($logs)): ?>
      <p style="padding:32px; text-align:center; color:var(--gris-texto);">
        No hay registros de actividad aún.
      </p>
    <?php else: ?>
    <div class="table-responsive">
      <table class="table" aria-label="Registro de actividad administrativa">
        <thead>
          <tr>
            <th>#</th>
            <th>Fecha y hora</th>
            <th>Usuario</th>
            <th>Acción</th>
            <th>Detalle</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($logs as $log): ?>
          <tr>
            <td style="font-size:12px; color:var(--gris-texto);">
              <?= $log['id_log'] ?>
            </td>
            <td style="font-size:12px; color:var(--gris-texto); white-space:nowrap;">
              <?= date('d/m/Y H:i:s', strtotime($log['fecha'])) ?>
            </td>
            <td style="font-size:13px;">
              <strong><?= htmlspecialchars($log['nombre']) ?></strong><br>
              <span style="font-size:11px; color:var(--gris-texto);">
                <?= htmlspecialchars($log['email']) ?>
              </span>
            </td>
            <td>
              <span class="badge <?= match(true) {
                str_contains($log['accion'], 'ALTA')        => 'badge-success',
                str_contains($log['accion'], 'BAJA')        => 'badge-danger',
                str_contains($log['accion'], 'EDICION')     => 'badge-warning',
                str_contains($log['accion'], 'IMPORTACION') => 'badge-primary',
                default                                     => 'badge-primary'
              } ?>">
                <?= htmlspecialchars($log['accion']) ?>
              </span>
            </td>
            <td style="font-size:13px; color:var(--gris-texto); max-width:300px;">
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

<style>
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
</style>
