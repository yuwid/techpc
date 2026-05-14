  </div><!-- /.container -->
</main><!-- /.main-content -->

<!-- ══════════════════════════════════════════════════════════
     FOOTER
     ══════════════════════════════════════════════════════════ -->
<footer class="footer" role="contentinfo">
  <div class="container">

    <div class="footer__grid">

      <!-- Columna marca -->
      <div>
        <div class="footer__brand">
          <span class="footer__brand-icon" aria-hidden="true">&#9881;</span>
          TechPC
        </div>
        <p class="footer__desc">
          Catálogo académico de componentes informáticos. Encuentra GPUs,
          CPUs, RAM, almacenamiento y más con especificaciones técnicas detalladas.
        </p>
      </div>

      <!-- Proveedores -->
      <div class="footer__col">
        <h4>Proveedores</h4>
        <ul>
          <li><a href="<?= BASE_URL ?>/componentes?categoria=1">Marcas GPU</a></li>
          <li><a href="<?= BASE_URL ?>/componentes?categoria=2">Marcas CPU</a></li>
          <li><a href="<?= BASE_URL ?>/componentes">Ensambles</a></li>
          <li><a href="<?= BASE_URL ?>/componentes">Lanzamientos</a></li>
        </ul>
      </div>

      <!-- Explorar -->
      <div class="footer__col">
        <h4>Explorar</h4>
        <ul>
          <li><a href="<?= BASE_URL ?>/componentes">Catálogo</a></li>
          <li><a href="<?= BASE_URL ?>/componentes?categoria=1">GPUs</a></li>
          <li><a href="<?= BASE_URL ?>/componentes?categoria=2">CPUs</a></li>
          <li><a href="<?= BASE_URL ?>/contacto">Contacto</a></li>
        </ul>
      </div>

      <!-- Recursos -->
      <div class="footer__col">
        <h4>Recursos</h4>
        <ul>
          <li><a href="<?= BASE_URL ?>/contacto">Soporte</a></li>
          <li><a href="<?= BASE_URL ?>/registro">Registro</a></li>
          <li><a href="#">Política de privacidad</a></li>
          <li><a href="#">Aviso de cookies</a></li>
        </ul>
      </div>

    </div><!-- /.footer__grid -->

    <div class="footer__bottom">
      <p>&copy; <?= date('Y') ?> TechPC — Proyecto académico DAW. Wilson Junior Gallardo Muñoz.</p>
      <div class="footer__social" aria-label="Redes sociales">
        <a href="#" aria-label="Twitter/X">&#10005;</a>
        <a href="#" aria-label="Instagram">&#9711;</a>
        <a href="#" aria-label="YouTube">&#9654;</a>
        <a href="#" aria-label="LinkedIn">in</a>
      </div>
    </div>

  </div><!-- /.container -->
</footer>

<!-- ══════════════════════════════════════════════════════════
     JS — menú hamburguesa + pequeñas utilidades
     ══════════════════════════════════════════════════════════ -->
<script>
(function () {
  'use strict';

  // Menú hamburguesa
  const toggle = document.getElementById('navToggle');
  const links  = document.getElementById('navLinks');
  if (toggle && links) {
    toggle.addEventListener('click', function () {
      const open = links.classList.toggle('open');
      toggle.setAttribute('aria-expanded', open);
      toggle.setAttribute('aria-label', open ? 'Cerrar menú' : 'Abrir menú');
    });
    // Cerrar al pulsar fuera
    document.addEventListener('click', function (e) {
      if (!toggle.contains(e.target) && !links.contains(e.target)) {
        links.classList.remove('open');
        toggle.setAttribute('aria-expanded', 'false');
      }
    });
  }

  // Auto-ocultar alertas tras 5 s
  document.querySelectorAll('.alert[data-auto-hide]').forEach(function (el) {
    setTimeout(function () {
      el.style.transition = 'opacity .4s';
      el.style.opacity = '0';
      setTimeout(function () { el.remove(); }, 400);
    }, 5000);
  });
})();
</script>

</body>
</html>
