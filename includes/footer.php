<?php
/**
 * Pie de página común del sitio público.
 */
?>
</main>

<footer class="footer">
    <div class="container footer__grid">
        <div class="footer__brand">
            <a class="brand brand--footer" href="<?= e(url('index.php')) ?>" aria-label="NexRoute Multi-Modal, ir al inicio">
                <span class="brand__mark" aria-hidden="true">
                    <svg viewBox="0 0 44 44" fill="none">
                        <rect width="44" height="44" rx="13" fill="#0c8f8f"/>
                        <path d="M11 30V14l11 9 11-9v16" stroke="#fff" stroke-width="3.2" stroke-linecap="round" stroke-linejoin="round"/>
                        <circle cx="11" cy="14" r="3.2" fill="#f7b733"/>
                        <circle cx="33" cy="14" r="3.2" fill="#f7b733"/>
                    </svg>
                </span>
                <span class="brand__text"><strong>NexRoute</strong><small>Multi-Modal</small></span>
            </a>
            <p>Conectamos el Chocó con Colombia mediante soluciones logísticas seguras, trazables y adaptadas a cada necesidad.</p>
            <div class="footer__social" aria-label="Redes sociales">
                <a href="https://www.facebook.com/" target="_blank" rel="noopener" aria-label="Facebook"><?= icon('facebook') ?></a>
                <a href="https://www.instagram.com/" target="_blank" rel="noopener" aria-label="Instagram"><?= icon('instagram') ?></a>
                <a href="https://www.linkedin.com/" target="_blank" rel="noopener" aria-label="LinkedIn"><?= icon('linkedin') ?></a>
            </div>
        </div>

        <div class="footer__column">
            <h2>Servicios</h2>
            <ul>
                <li><a href="<?= e(url('servicios.php#terrestre')) ?>">Carga terrestre</a></li>
                <li><a href="<?= e(url('servicios.php#aereo')) ?>">Carga aérea</a></li>
                <li><a href="<?= e(url('servicios.php#maritimo')) ?>">Carga marítima</a></li>
                <li><a href="<?= e(url('servicios.php#almacenamiento')) ?>">Almacenamiento</a></li>
                <li><a href="<?= e(url('cotizador.php')) ?>">Cotizador en línea</a></li>
            </ul>
        </div>

        <div class="footer__column">
            <h2>Empresa</h2>
            <ul>
                <li><a href="<?= e(url('nosotros.php')) ?>">Quiénes somos</a></li>
                <li><a href="<?= e(url('rutas.php')) ?>">Rutas y cobertura</a></li>
                <li><a href="<?= e(url('rastreo.php')) ?>">Rastreo de envíos</a></li>
                <li><a href="<?= e(url('contacto.php')) ?>">Contacto</a></li>
                <li><a href="<?= e(url('admin/login.php')) ?>">Acceso administrativo</a></li>
            </ul>
        </div>

        <div class="footer__column footer__contact">
            <h2>Contacto</h2>
            <ul>
                <li><?= icon('pin') ?><span><?= e(SITE['direccion']) ?></span></li>
                <li><?= icon('phone') ?><a href="tel:<?= e(str_replace(' ', '', SITE['telefono'])) ?>"><?= e(SITE['telefono']) ?></a></li>
                <li><?= icon('mail') ?><a href="mailto:<?= e(SITE['correo']) ?>"><?= e(SITE['correo']) ?></a></li>
                <li><?= icon('clock') ?><span><?= e(SITE['horario']) ?></span></li>
            </ul>
        </div>
    </div>

    <div class="container footer__bottom">
        <p>© <?= e(SITE['anio']) ?> NexRoute Multi-Modal. Todos los derechos reservados. NIT <?= e(SITE['nit']) ?>.</p>
        <div class="footer__legal">
            <a href="<?= e(url('contacto.php')) ?>">Política de tratamiento de datos</a>
            <span aria-hidden="true">·</span>
            <a href="<?= e(url('contacto.php')) ?>">Términos y condiciones</a>
            <span aria-hidden="true">·</span>
            <span>Hecho en Quibdó, Colombia</span>
        </div>
    </div>
</footer>

<a class="whatsapp-float" href="<?= e(SITE['whatsapp_url']) ?>" target="_blank" rel="noopener" aria-label="Escribir por WhatsApp">
    <?= icon('whatsapp') ?>
    <span>Hablemos</span>
</a>

<button class="to-top" id="to-top" type="button" aria-label="Volver arriba">
    <?= icon('arrow-up-right') ?>
</button>

<script src="<?= e(asset('js/main.js')) ?>" defer></script>
</body>
</html>
