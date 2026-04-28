<div class="container-fluid mt-4">
    <div class="row">
        <!-- Estructura Profesional para el Panel de Control -->
        <div class="col s12" style="margin-top: 20px; margin-bottom: 20px;">
            <div class="card-panel z-depth-1" style="border-radius: 12px; padding: 15px 25px; background: #fdfdfd; border-left: 5px solid #fb8c00;">
                <div class="row valign-wrapper" style="margin-bottom: 0;">
                    <!-- Indicador de Rol / Badge -->
                    <div class="col s12 m6 l8">
                        <div style="display: flex; align-items: center; gap: 15px;">
                            <div class="orange darken-1 white-text" style="padding: 5px 15px; border-radius: 20px; font-size: 0.8rem; font-weight: 700; text-transform: uppercase; letter-spacing: 1px;">
                                <i class="material-icons left" style="font-size: 1.1rem; margin-right: 5px;">account_circle</i>
                                Panel Vendedor
                            </div>
                            <h5 style="margin: 0; font-weight: 300; color: #424242;">
                                Bienvenido, <span style="font-weight: 700; color: #212121;text-transform: capitalize;">
                                    <?php echo $user->getUserName() . ' ' . $user->getUserLastName(); ?>
                                </span>
                            </h5>
                        </div>
                    </div>

                    <!-- Información Adicional / Fecha (Opcional para llenar pantalla) -->
                    <div class="col s12 m6 l4 right-align hide-on-small-only">
                        <span class="grey-text text-darken-1" style="font-size: 0.9rem;">
                            <i class="material-icons tiny">calendar_today</i> 
                            
                            <?php date_default_timezone_set('America/Bogota'); echo date('d/m/Y'); ?> 
                            <span style="margin-left: 10px; color: #4caf50;">● En línea</span>
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tarjeta 1: Mi Plaza (Perfil y Configuración) -->
        <div class="col s12 m4">
            <div class="card hoverable border-radius-10">
                <div class="card-content center-align">
                    <div class="icon-area circle deep-orange lighten-5" style="display: inline-block; padding: 20px;">
                        <i class="material-icons large deep-orange-text text-darken-3">storefront</i>
                    </div>
                    <h5 class="card-title-vendedor">Mi Plaza</h5>
                    <p class="grey-text">Configura la identidad de tu negocio, horarios, ubicación y banners promocionales.</p>
                </div>
                <div class="card-action center-align">
                    <a href="?c=Vendedor&a=miPlaza" class="btn waves-effect waves-light deep-orange darken-3" style="border-radius: 20px;">
                        Configurar Local
                    </a>
                </div>
            </div>
        </div>

        <!-- Tarjeta 2: Mis Productos (Gestión de Inventario) -->
        <div class="col s12 m4">
            <div class="card hoverable border-radius-10">
                <div class="card-content center-align">
                    <div class="icon-area circle indigo lighten-5" style="display: inline-block; padding: 20px;">
                        <i class="material-icons large indigo-text text-darken-3">inventory_2</i>
                    </div>
                    <h5 class="card-title-vendedor">Mis Productos</h5>
                    <p class="grey-text">Gestiona tu stock, actualiza precios, controla categorías y variantes de productos.</p>
                </div>
                <div class="card-action center-align">
                    <a href="?c=Vendedor&a=misProductos" class="btn waves-effect waves-light indigo darken-3" style="border-radius: 20px;">
                        Ver Inventario
                    </a>
                </div>
            </div>
        </div>

        <!-- Tarjeta 3: Mis Ventas (Módulo POS y Reportes) -->
        <div class="col s12 m4">
            <div class="card hoverable border-radius-10">
                <div class="card-content center-align">
                    <div class="icon-area circle teal lighten-5" style="display: inline-block; padding: 20px;">
                        <i class="material-icons large teal-text text-darken-3">point_of_sale</i>
                    </div>
                    <h5 class="card-title-vendedor">Mis Ventas</h5>
                    <p class="grey-text">Monitorea tus ingresos, estados de pedidos y genera reportes detallados de transacciones.</p>
                </div>
                <div class="card-action center-align">
                    <a href="?c=Vendedor&a=misVentas" class="btn waves-effect waves-light teal darken-3" style="border-radius: 20px;">
                        Historial de Ventas
                    </a>
                </div>
            </div>
        </div>

    </div>
</div>

<style>
    /* Estilos globales para mantener el diseño robusto */
    .card {
        transition: transform .3s ease;
        border: none;
        box-shadow: 0 4px 15px rgba(0,0,0,0.05) !important;
        min-height: 420px; /* Asegura uniformidad en las alturas */
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }
    .card:hover {
        transform: translateY(-8px);
    }
    .border-radius-10 {
        border-radius: 15px !important;
    }
    .card-title-vendedor {
        font-weight: 600 !important;
        margin-top: 15px !important;
        color: #37474f; /* Blue Grey para un look más industrial/serio */
    }
    .card-content p {
        font-size: 0.95rem;
        line-height: 1.4;
    }
</style>