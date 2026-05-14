<?php
// views/contacto/index.php
$pageTitle = 'Contacto';
$pageDesc  = 'Contacta con TechPC para cualquier consulta sobre componentes de PC.';
?>

<div class="contacto-wrapper">

  <!-- Título -->
  <div class="text-center" style="margin-bottom:40px;">
    <h1 style="font-size:32px; font-weight:700; color:var(--azul-oscuro);">
      Contáctanos
    </h1>
    <p style="color:var(--gris-texto); font-size:16px; margin-top:8px;">
      ¿Tienes alguna duda sobre un componente? Escríbenos.
    </p>
  </div>

  <div class="contacto-layout">

    <!-- ── Formulario ───────────────────────────────────── -->
    <div class="contacto-form-col">

      <!-- Mensaje de éxito -->
      <?php if (!empty($ok)): ?>
      <div class="alert alert-success" role="alert" data-auto-hide>
        &#10003; <?= htmlspecialchars($ok) ?>
      </div>
      <?php endif; ?>

      <div class="card">
        <div class="card-header">Envíanos un mensaje</div>
        <div class="card-body">

          <form method="POST"
                action="<?= BASE_URL ?>/contacto/enviar"
                novalidate
                id="formContacto">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf) ?>">

            <div style="display:grid; grid-template-columns:1fr 1fr; gap:16px;">
              <div class="form-group">
                <label for="nombre">Nombre <span aria-hidden="true" style="color:#DC3545;">*</span></label>
                <input type="text"
                       id="nombre"
                       name="nombre"
                       class="form-control"
                       placeholder="Tu nombre"
                       required
                       maxlength="100">
              </div>
              <div class="form-group">
                <label for="apellidos">Apellidos</label>
                <input type="text"
                       id="apellidos"
                       name="apellidos"
                       class="form-control"
                       placeholder="Tus apellidos"
                       maxlength="100">
              </div>
            </div>

            <div class="form-group">
              <label for="email">Email <span aria-hidden="true" style="color:#DC3545;">*</span></label>
              <input type="email"
                     id="email"
                     name="email"
                     class="form-control"
                     placeholder="tu@email.com"
                     required>
            </div>

            <div class="form-group">
              <label for="asunto">Asunto</label>
              <select id="asunto" name="asunto" class="form-control">
                <option value="consulta">Consulta sobre un producto</option>
                <option value="compatibilidad">Compatibilidad de componentes</option>
                <option value="soporte">Soporte técnico</option>
                <option value="otro">Otro</option>
              </select>
            </div>

            <div class="form-group">
              <label for="mensaje">Mensaje <span aria-hidden="true" style="color:#DC3545;">*</span></label>
              <textarea id="mensaje"
                        name="mensaje"
                        class="form-control"
                        placeholder="Escribe tu consulta aquí..."
                        required
                        minlength="10"
                        maxlength="1000"
                        rows="5"></textarea>
              <p style="font-size:11px; color:var(--gris-texto); margin-top:4px;" id="charCount">
                0 / 1000 caracteres
              </p>
            </div>

            <div class="form-group">
              <label class="form-check">
                <input type="checkbox" name="privacidad" required>
                He leído y acepto la
                <a href="#" style="color:var(--azul-electrico);">política de privacidad</a>
              </label>
            </div>

            <button type="submit" class="btn btn-primary btn-block">
              &#128140; Enviar mensaje
            </button>

          </form>

        </div>
      </div>
    </div><!-- /.contacto-form-col -->

    <!-- ── Info de contacto ──────────────────────────────── -->
    <aside class="contacto-info-col">

      <div class="card" style="margin-bottom:20px;">
        <div class="card-header">Información de contacto</div>
        <div class="card-body">
          <ul class="contacto-info-lista">
            <li>
              <span class="contacto-info-icon" aria-hidden="true">&#128205;</span>
              <div>
                <strong>Dirección</strong>
                <p>C/ Ejemplo 123, Madrid</p>
              </div>
            </li>
            <li>
              <span class="contacto-info-icon" aria-hidden="true">&#128231;</span>
              <div>
                <strong>Email</strong>
                <p>info@techpc.local</p>
              </div>
            </li>
            <li>
              <span class="contacto-info-icon" aria-hidden="true">&#128222;</span>
              <div>
                <strong>Teléfono</strong>
                <p>+34 900 123 456</p>
              </div>
            </li>
            <li>
              <span class="contacto-info-icon" aria-hidden="true">&#128336;</span>
              <div>
                <strong>Horario</strong>
                <p>Lun–Vie: 9:00 – 18:00</p>
              </div>
            </li>
          </ul>
        </div>
      </div>

      <!-- Nota académica -->
      <div class="alert alert-info" style="font-size:13px;">
        <strong>&#128218; Proyecto académico</strong><br>
        Este formulario es una demo. En producción los mensajes se
        enviarían por email al administrador mediante PHP Mailer.
      </div>

    </aside>

  </div><!-- /.contacto-layout -->

</div><!-- /.contacto-wrapper -->


<style>
.contacto-wrapper { max-width: 1000px; margin: 0 auto; }

.contacto-layout {
  display: grid;
  grid-template-columns: 1fr 300px;
  gap: 28px;
  align-items: start;
}

.contacto-info-lista {
  display: flex;
  flex-direction: column;
  gap: 20px;
}
.contacto-info-lista li {
  display: flex;
  gap: 14px;
  align-items: flex-start;
}
.contacto-info-icon {
  font-size: 22px;
  flex-shrink: 0;
  margin-top: 2px;
}
.contacto-info-lista strong {
  display: block;
  font-size: 13px;
  color: var(--azul-oscuro);
  margin-bottom: 2px;
}
.contacto-info-lista p {
  font-size: 14px;
  color: var(--gris-texto);
}

@media (max-width: 768px) {
  .contacto-layout { grid-template-columns: 1fr; }
}
</style>

<script>
// Contador de caracteres del textarea
var textarea = document.getElementById('mensaje');
var counter  = document.getElementById('charCount');
if (textarea && counter) {
  textarea.addEventListener('input', function () {
    counter.textContent = this.value.length + ' / 1000 caracteres';
  });
}
</script>
