<footer class="page-footer grey darken-4" style="padding-top: 40px;">
    <div class="container">
        <div class="row">
            <div class="col l4 s12">
                <h5 class="green-text text-lighten-1" style="font-weight: 700;">Merca Plaza</h5>
                <p class="grey-text text-lighten-4">
                    Conectamos el campo directamente con tu mesa. La plataforma líder en frescura, calidad y precios justos para tu hogar y negocio.
                </p>
                <div style="margin-top: 20px;">
                    <a href="#!" class="white-text"><i class="material-icons left">facebook</i></a>
                    <a href="#!" class="white-text"><i class="material-icons left">camera_alt</i></a>
                    <a href="#!" class="white-text"><i class="material-icons left">whatsapp</i></a>
                </div>
            </div>

            <div class="col l2 offset-l1 s6">
                <h6 class="white-text" style="font-weight: 600;">Explorar</h6>
                <ul>
                    <li><a class="grey-text text-lighten-3" href="?c=Dashboard">Inicio</a></li>
                    <li><a class="grey-text text-lighten-3" href="#!">Productos</a></li>
                    <li><a class="grey-text text-lighten-3" href="#!">Plazas</a></li>
                    <li><a class="grey-text text-lighten-3" href="?c=Registro">Únete como Vendedor</a></li>
                </ul>
            </div>

            <div class="col l2 s6">
                <h6 class="white-text" style="font-weight: 600;">Ayuda</h6>
                <ul>
                    <li><a class="grey-text text-lighten-3" href="#!">Preguntas Frecuentes</a></li>
                    <li><a class="grey-text text-lighten-3" href="#!">Políticas de Envío</a></li>
                    <li><a class="grey-text text-lighten-3" href="#!">Términos y Condiciones</a></li>
                </ul>
            </div>

            <div class="col l3 s12">
                <h6 class="white-text" style="font-weight: 600;">Contacto</h6>
                <p class="grey-text text-lighten-3" style="display: flex; align-items: center;">
                    <i class="material-icons tiny" style="margin-right: 10px;">location_on</i> Bogotá, Colombia
                </p>
                <p class="grey-text text-lighten-3" style="display: flex; align-items: center;">
                    <i class="material-icons tiny" style="margin-right: 10px;">email</i> soporte@mercaplaza.com
                </p>
                <p class="grey-text text-lighten-3" style="display: flex; align-items: center;">
                    <i class="material-icons tiny" style="margin-right: 10px;">phone</i> +57 300 123 4567
                </p>
            </div>
        </div>
    </div>

    <div class="footer-copyright black" style="margin-top: 30px;">
        <div class="container center-align grey-text text-lighten-1">
            © 2026 <b>Merca Plaza</b> - Todos los derechos reservados.
            <span class="hide-on-small-only"> | Impulsando el comercio local.</span>
        </div>
    </div>
</footer>

<script src="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/js/materialize.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
<script src="assets/script.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Inicializar modal
    var elems = document.querySelectorAll('.modal');
    var instances = M.Modal.init(elems, { dismissible: false });

    // Lógica Senior: Si no hay empresa en sesión, abrir modal obligatoriamente
    <?php if (empty($_SESSION['empresa_codigo'])): ?>
        var instance = M.Modal.getInstance(document.getElementById('modalEmpresa'));
        instance.open();
    <?php endif; ?>
});
</script>

<!-- CDN de SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<?php if (isset($_SESSION['alerta'])): ?>
    <script>
        Swal.fire({
            icon: '<?php echo $_SESSION['alerta']['type']; ?>',
            title: '<?php echo $_SESSION['alerta']['title']; ?>',
            text: '<?php echo $_SESSION['alerta']['text']; ?>',
            confirmButtonColor: '#2e7d32', // Color verde de Mercaplaza
            timer: 4000,
            timerProgressBar: true
        });
    </script>
    <?php unset($_SESSION['alerta']); // Limpiamos la alerta para que no se repita ?>
<?php endif; ?>