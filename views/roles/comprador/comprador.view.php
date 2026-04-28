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
                                Panel Comprador
                            </div>
                            <h5 style="margin: 0; font-weight: 300; color: #424242;text-transform: capitalize;">
                                Bienvenido, <span style="font-weight: 700; color: #212121;">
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

        <!-- Tarjeta 1: Explorar Plazas -->
        <div class="col s12 m4">
            <div class="card hoverable border-radius-10">
                <div class="card-content center-align">
                    <div class="icon-area circle green lighten-5" style="display: inline-block; padding: 20px;">
                        <i class="material-icons large green-text text-darken-3">travel_explore</i>
                    </div>
                    <h5 class="card-title">Explorar Plazas</h5>
                    <p class="grey-text">Descubre nuevos negocios y productos disponibles en tu zona en tiempo real.</p>
                </div>
                <div class="card-action center-align">
                    <a href="?c=Comprador&a=explorarPlazas" class="btn waves-effect waves-light green darken-3" style="border-radius: 20px;">
                        Ir ahora
                    </a>
                </div>
            </div>
        </div>

        <!-- Tarjeta 2: Mi Lista de Precios -->
        <div class="col s12 m4">
            <div class="card hoverable border-radius-10">
                <div class="card-content center-align">
                    <div class="icon-area circle blue lighten-5" style="display: inline-block; padding: 20px;">
                        <i class="material-icons large blue-text text-darken-3">request_quote</i>
                    </div>
                    <h5 class="card-title">Lista de Precios</h5>
                    <p class="grey-text">Consulta y compara los precios actualizados de tus productos favoritos.</p>
                </div>
                <div class="card-action center-align">
                    <a href="?c=Comprador&a=listaDePrecios" class="btn waves-effect waves-light blue darken-3" style="border-radius: 20px;">
                        Ver lista
                    </a>
                </div>
            </div>
        </div>

        <!-- Tarjeta 3: Mis Compras -->
        <div class="col s12 m4">
            <div class="card hoverable border-radius-10">
                <div class="card-content center-align">
                    <div class="icon-area circle amber lighten-5" style="display: inline-block; padding: 20px;">
                        <i class="material-icons large amber-text text-darken-4">shopping_bag</i>
                    </div>
                    <h5 class="card-title">Mis Compras</h5>
                    <p class="grey-text">Revisa tu historial de pedidos, facturas generadas y estados de envío.</p>
                </div>
                <div class="card-action center-align">
                    <a href="?c=Comprador&a=misCompras" class="btn waves-effect waves-light amber darken-4" style="border-radius: 20px;">
                        Ver historial
                    </a>
                </div>
            </div>
        </div>

    </div>
</div>

