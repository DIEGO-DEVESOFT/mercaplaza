<footer class="page-footer grey darken-4" style="margin-top: 50px; padding-top: 20px; border-top: 3px solid #2e7d32;">
    <div class="container">
        <div class="row" style="margin-bottom: 10px;">
            <div class="col l6 s12">
                <h6 class="white-text" style="font-weight: 700; letter-spacing: 1px;">
                    SISTEMA INTEGRADO <span class="green-text">MERCAPLAZA</span>
                </h6>
                <p class="grey-text text-lighten-1" style="font-size: 0.9rem;">
                    Estás conectado al panel de gestión operativa. Todos los cambios realizados quedan registrados con tu firma digital y marca de tiempo.
                </p>
            </div>

            <div class="col l3 s6">
                <h6 class="white-text" style="font-size: 0.8rem; text-transform: uppercase; opacity: 0.6;">Mi Cuenta</h6>
                <ul>
                    <li><a class="grey-text text-lighten-3" href="?c=Dashboard" style="font-size: 0.85rem;">Ver Perfil</a></li>
                    <li><a class="grey-text text-lighten-3" href="#!" style="font-size: 0.85rem;">Seguridad</a></li>
                </ul>
            </div>

            <div class="col l3 s6">
                <h6 class="white-text" style="font-size: 0.8rem; text-transform: uppercase; opacity: 0.6;">Soporte IT</h6>
                <ul>
                    <li><a class="grey-text text-lighten-3" href="#!" style="font-size: 0.85rem;">Reportar Error</a></li>
                    <li><a class="grey-text text-lighten-3" href="#!" style="font-size: 0.85rem;">Documentación</a></li>
                </ul>
            </div>
        </div>
    </div>

    <div class="footer-copyright black">
        <div class="container">
           <div class="row" style="margin-bottom: 0;">
                <div class="col s12 m6 grey-text text-darken-1" style="font-size: 0.75rem;">
                    © 2026 MERCAPLAZA | v 1.0 
                </div>
                <div class="col s12 m6 right-align hide-on-small-only">
                    <span class="grey-text text-darken-1" style="font-size: 0.75rem; margin-left: 15px;">
                        Creado por: Ingeniero Diego Sebastian Pinzon Gonzalez
                    </span>
                    
                </div>
            </div>
        </div>
    </div>
</footer>

<script src="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/js/materialize.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
<script src="assets/script.js"></script>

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

<script>
  document.addEventListener('DOMContentLoaded', function() {
    // Inicializa todos los modales automáticamente
    var elems = document.querySelectorAll('.modal');
    var instances = M.Modal.init(elems);
  });
</script>