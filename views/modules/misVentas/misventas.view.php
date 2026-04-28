<div class="container-fluid mt-4">
    <div class="row">
        <!-- Header de Gestión Financiera -->
        <div class="col s12">
            <div class="card-panel white" style="border-radius: 12px; display: flex; justify-content: space-between; align-items: center; padding: 10px 25px; border-bottom: 3px solid #00796b;">
                <div style="display: flex; align-items: center; gap: 15px;">
                    <a href="?c=Vendedor&a=Index" class="btn-floating waves-effect waves-light grey darken-3">
                        <i class="material-icons">arrow_back</i>
                    </a>
                    <h5 style="margin: 0; font-weight: 700; color: #004d40;">
                        <i class="material-icons left teal-text text-darken-4">point_of_sale</i> Control de Ventas
                    </h5>
                </div>
                
                <div class="hide-on-small-only">
                    <a href="?c=Vendedor&a=Index" class="btn-flat waves-effect blue-grey lighten-5" style="border-radius: 20px; text-transform: none; font-weight: 600;">
                        <i class="material-icons left">dashboard</i> Dashboard
                    </a>
                </div>
            </div>
        </div>

        <!-- Acceso Rápido al Punto de Venta (Terminal) -->
        <div class="col s12" style="margin-bottom: 20px;">
            <a href="" class="btn-large waves-effect waves-light teal darken-2 shadow-demo" style="width: 100%; border-radius: 12px; font-weight: 700; height: 65px; line-height: 65px;">
                <i class="material-icons left" style="font-size: 2rem;">add_shopping_cart</i> MIS VENTAS
            </a>
        </div>

        <!-- Tarjeta: Historial de Transacciones -->
        <div class="col s12 m6 l4">
            <div class="card border-radius-10 card-sales-action">
                <div class="card-content center-align">
                    <div class="icon-area circle teal lighten-5" style="display: inline-block; padding: 15px;">
                        <i class="material-icons medium teal-text">receipt_long</i>
                    </div>
                    <h6 class="card-title-vendedor">Historial de Ventas</h6>
                    <p class="grey-text">Consulta facturas emitidas, estados de pago y detalles de transacciones pasadas.</p>
                </div>
                <div class="card-action">
                    <a href="?c=Vendedor&a=historialDeVentas" class="btn-block btn waves-effect waves-light teal darken-3">
                        <i class="material-icons left">history</i> Ver Registros
                    </a>
                </div>
            </div>
        </div>

        <!-- Tarjeta: Reportes y Métricas -->
        <div class="col s12 m6 l4">
            <div class="card border-radius-10 card-sales-action">
                <div class="card-content center-align">
                    <div class="icon-area circle blue lighten-5" style="display: inline-block; padding: 15px;">
                        <i class="material-icons medium blue-text text-darken-3">analytics</i>
                    </div>
                    <h6 class="card-title-vendedor">Reportes Avanzados</h6>
                    <p class="grey-text">Genera informes de cierre de caja (X/Z), ventas por fecha y productos más vendidos.</p>
                </div>
                <div class="card-action">
                    <a href="?c=Vendedor&a=reportesAvanzados" class="btn-block btn waves-effect waves-light blue darken-4">
                        <i class="material-icons left">assessment</i> Ver Estadísticas
                    </a>
                </div>
            </div>
        </div>

        <!-- Tarjeta: Devoluciones y Notas de Crédito -->
        <div class="col s12 m6 l4">
            <div class="card border-radius-10 card-sales-action">
                <div class="card-content center-align">
                    <div class="icon-area circle orange lighten-5" style="display: inline-block; padding: 15px;">
                        <i class="material-icons medium orange-text text-darken-4">assignment_return</i>
                    </div>
                    <h6 class="card-title-vendedor">Devoluciones</h6>
                    <p class="grey-text">Gestiona anulaciones de facturas, reembolsos y ajustes de inventario por retorno.</p>
                </div>
                <div class="card-action">
                    <a href="?c=Vendedor&a=devoluciones" class="btn-block btn waves-effect waves-light orange darken-4">
                        <i class="material-icons left">settings_backup_restore</i> Gestionar
                    </a>
                </div>
            </div>
        </div>

    </div>
</div>

<style>
    .card-sales-action {
        min-height: 380px !important;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    
    .card-sales-action:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.15) !important;
    }

    .btn-block {
        display: flex !important;
        align-items: center;
        justify-content: center;
        text-transform: none;
        font-weight: 700;
        border-radius: 8px !important;
    }

    .card-title-vendedor {
        font-weight: 700 !important;
        font-size: 1.15rem;
        color: #263238;
        margin-top: 15px !important;
    }
</style>