<?php
// views/auth/registro.php
$pageTitle = 'Registro';
?>

<div class="auth-wrapper">
  <div class="auth-card">

    <!-- Cabecera -->
    <div class="auth-header">
      <span class="auth-icon" aria-hidden="true">&#128100;</span>
      <h1 class="auth-title">Crear cuenta</h1>
      <p class="auth-subtitle">Únete a TechPC y gestiona tu carrito</p>
    </div>

    <!-- Error -->
    <?php if (!empty($error)): ?>
    <div class="alert alert-danger" role="alert" data-auto-hide>
      <?= htmlspecialchars($error) ?>
    </div>
    <?php endif; ?>

    <!-- Formulario -->
    <form method="POST"
          action="<?= BASE_URL ?>/registro/proceso"
          novalidate
          id="formRegistro">
      <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf) ?>">

      <div class="form-group">
        <label for="nombre">Nombre completo</label>
        <input type="text"
               id="nombre"
               name="nombre"
               class="form-control"
               placeholder="Tu nombre"
               required
               autocomplete="name"
               minlength="2" maxlength="100">
      </div>

      <div class="form-group">
        <label for="email">Email</label>
        <input type="email"
               id="email"
               name="email"
               class="form-control"
               placeholder="tu@email.com"
               required
               autocomplete="email">
      </div>

      <div class="form-group">
        <label for="password">Contraseña</label>
        <div class="input-password-wrap">
          <input type="password"
                 id="password"
                 name="password"
                 class="form-control"
                 placeholder="Mínimo 8 caracteres"
                 required
                 autocomplete="new-password"
                 minlength="8">
          <button type="button"
                  class="toggle-password"
                  aria-label="Mostrar contraseña"
                  onclick="togglePass('password', this)">
            &#128065;
          </button>
        </div>
        <!-- Indicador de fortaleza -->
        <div class="password-strength" id="passStrength" aria-live="polite"></div>
      </div>

      <div class="form-group">
        <label for="password2">Confirmar contraseña</label>
        <div class="input-password-wrap">
          <input type="password"
                 id="password2"
                 name="password2"
                 class="form-control"
                 placeholder="Repite la contraseña"
                 required
                 autocomplete="new-password">
          <button type="button"
                  class="toggle-password"
                  aria-label="Mostrar contraseña"
                  onclick="togglePass('password2', this)">
            &#128065;
          </button>
        </div>
        <p id="passMatch" style="font-size:12px; margin-top:4px;"></p>
      </div>

      <div class="form-group">
        <label class="form-check">
          <input type="checkbox" name="privacidad" id="privacidad" required>
          Acepto la
          <a href="#" style="color:var(--azul-electrico);">política de privacidad</a>
          y el aviso de cookies
        </label>
      </div>

      <button type="submit" class="btn btn-primary btn-block" id="btnRegistro">
        Crear cuenta
      </button>
    </form>

    <!-- Link login -->
    <div class="auth-links">
      <p>¿Ya tienes cuenta?
        <a href="<?= BASE_URL ?>/login">Inicia sesión</a>
      </p>
    </div>

  </div>
</div>

<!-- Reutilizamos el CSS del login -->
<style>
.auth-wrapper {
  display: flex;
  justify-content: center;
  padding: 20px 0 60px;
}
.auth-card {
  background: #fff;
  border: 1px solid var(--borde);
  border-radius: 12px;
  padding: 40px;
  width: 100%;
  max-width: 440px;
  box-shadow: var(--sombra);
}
.auth-header { text-align: center; margin-bottom: 28px; }
.auth-icon { font-size: 40px; display: block; margin-bottom: 12px; color: var(--azul-electrico); }
.auth-title { font-size: 24px; font-weight: 700; color: var(--azul-oscuro); }
.auth-subtitle { font-size: 14px; color: var(--gris-texto); margin-top: 4px; }
.input-password-wrap { position: relative; }
.input-password-wrap .form-control { padding-right: 44px; }
.toggle-password {
  position: absolute; right: 12px; top: 50%;
  transform: translateY(-50%);
  background: none; border: none;
  cursor: pointer; font-size: 18px;
  color: var(--gris-texto); padding: 0;
}
.auth-links { text-align: center; margin-top: 20px; font-size: 14px; color: var(--gris-texto); }

/* Indicador fortaleza contraseña */
.password-strength {
  height: 4px;
  border-radius: 4px;
  margin-top: 6px;
  transition: background .3s, width .3s;
  width: 0;
}
.strength-weak   { width: 33%; background: #DC3545; }
.strength-medium { width: 66%; background: #F59E0B; }
.strength-strong { width: 100%; background: #28A745; }
</style>

<script>
// Mostrar/ocultar contraseña
function togglePass(inputId, btn) {
  var inp = document.getElementById(inputId);
  var isPass = inp.type === 'password';
  inp.type = isPass ? 'text' : 'password';
  btn.setAttribute('aria-label', isPass ? 'Ocultar contraseña' : 'Mostrar contraseña');
}

// Fortaleza de contraseña
document.getElementById('password').addEventListener('input', function () {
  var val = this.value;
  var bar = document.getElementById('passStrength');
  bar.className = 'password-strength';
  if (val.length === 0) return;
  if (val.length < 8) {
    bar.classList.add('strength-weak');
  } else if (val.length < 12 || !/[0-9]/.test(val) || !/[A-Z]/.test(val)) {
    bar.classList.add('strength-medium');
  } else {
    bar.classList.add('strength-strong');
  }
});

// Confirmar contraseña coincide
document.getElementById('password2').addEventListener('input', function () {
  var p1  = document.getElementById('password').value;
  var msg = document.getElementById('passMatch');
  if (this.value === '') { msg.textContent = ''; return; }
  if (this.value === p1) {
    msg.textContent = '✓ Las contraseñas coinciden';
    msg.style.color = '#28A745';
  } else {
    msg.textContent = '✗ Las contraseñas no coinciden';
    msg.style.color = '#DC3545';
  }
});

// Validación cliente antes de enviar
document.getElementById('formRegistro').addEventListener('submit', function (e) {
  var p1 = document.getElementById('password').value;
  var p2 = document.getElementById('password2').value;
  if (p1 !== p2) {
    e.preventDefault();
    alert('Las contraseñas no coinciden.');
    return;
  }
  if (!document.getElementById('privacidad').checked) {
    e.preventDefault();
    alert('Debes aceptar la política de privacidad.');
  }
});
</script>
