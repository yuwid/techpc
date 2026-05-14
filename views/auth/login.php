<?php
// views/auth/login.php
$pageTitle = 'Iniciar sesión';
?>

<div class="auth-wrapper">
  <div class="auth-card">

    <!-- Cabecera -->
    <div class="auth-header">
      <span class="auth-icon" aria-hidden="true">&#9881;</span>
      <h1 class="auth-title">Iniciar sesión</h1>
      <p class="auth-subtitle">Accede a tu cuenta TechPC</p>
    </div>

    <!-- Error -->
    <?php if (!empty($error)): ?>
    <div class="alert alert-danger" role="alert" data-auto-hide>
      <?= htmlspecialchars($error) ?>
    </div>
    <?php endif; ?>

    <!-- Éxito (viene del registro) -->
    <?php if (!empty($_SESSION['auth_ok'])): ?>
    <div class="alert alert-success" role="alert" data-auto-hide>
      <?= htmlspecialchars($_SESSION['auth_ok']) ?>
    </div>
    <?php unset($_SESSION['auth_ok']); ?>
    <?php endif; ?>

    <!-- Formulario -->
    <form method="POST" action="<?= BASE_URL ?>/login/proceso" novalidate>
      <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf) ?>">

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
                 placeholder="Tu contraseña"
                 required
                 autocomplete="current-password">
          <button type="button"
                  class="toggle-password"
                  aria-label="Mostrar contraseña"
                  onclick="togglePass('password', this)">
            &#128065;
          </button>
        </div>
      </div>

      <button type="submit" class="btn btn-primary btn-block" style="margin-top:8px;">
        Entrar
      </button>
    </form>

    <!-- Links -->
    <div class="auth-links">
      <p>¿No tienes cuenta?
        <a href="<?= BASE_URL ?>/registro">Regístrate gratis</a>
      </p>
    </div>

    <!-- Credenciales de prueba -->
    <div class="auth-demo">
      <p class="auth-demo-title">Credenciales de prueba</p>
      <p>&#128272; <strong>Admin:</strong> admin@techpc.local</p>
      <p>&#128100; <strong>Cliente:</strong> test@techpc.local</p>
      <p style="color:var(--gris-texto); font-size:11px;">Contraseña para ambos: <code>Test1234!</code></p>
    </div>

  </div>
</div>

<style>
.auth-wrapper {
  display: flex;
  justify-content: center;
  align-items: flex-start;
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
.auth-icon {
  font-size: 40px;
  display: block;
  margin-bottom: 12px;
  color: var(--azul-electrico);
}
.auth-title { font-size: 24px; font-weight: 700; color: var(--azul-oscuro); }
.auth-subtitle { font-size: 14px; color: var(--gris-texto); margin-top: 4px; }
.input-password-wrap { position: relative; }
.input-password-wrap .form-control { padding-right: 44px; }
.toggle-password {
  position: absolute;
  right: 12px; top: 50%;
  transform: translateY(-50%);
  background: none; border: none;
  cursor: pointer; font-size: 18px;
  color: var(--gris-texto);
  padding: 0;
}
.auth-links {
  text-align: center;
  margin-top: 20px;
  font-size: 14px;
  color: var(--gris-texto);
}
.auth-demo {
  margin-top: 24px;
  padding: 14px 16px;
  background: var(--gris-claro);
  border-radius: var(--radio);
  border-left: 3px solid var(--azul-electrico);
  font-size: 13px;
  line-height: 1.8;
}
.auth-demo-title {
  font-weight: 700;
  color: var(--azul-oscuro);
  margin-bottom: 4px;
}
code {
  background: #e8edf5;
  padding: 2px 6px;
  border-radius: 4px;
  font-size: 12px;
}
</style>

<script>
function togglePass(inputId, btn) {
  var inp = document.getElementById(inputId);
  var isPass = inp.type === 'password';
  inp.type = isPass ? 'text' : 'password';
  btn.setAttribute('aria-label', isPass ? 'Ocultar contraseña' : 'Mostrar contraseña');
}
</script>
