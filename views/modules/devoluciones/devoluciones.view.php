<div class="container-fluid mt-4">
    <div class="row">
        <div class="col s12">
            <div class="card-panel white" style="border-radius: 12px; display: flex; justify-content: space-between; align-items: center; padding: 10px 25px; border-bottom: 3px solid #e65100;">
                <div style="display: flex; align-items: center; gap: 15px;">
                    <a href="?c=Vendedor&a=misVentas" class="btn-floating waves-effect waves-light grey darken-3">
                        <i class="material-icons">arrow_back</i>
                    </a>
                    <h5 style="margin: 0; font-weight: 700; color: #e65100;">
                        <i class="material-icons left orange-text text-darken-4">assignment_return</i> Gestión de Devoluciones
                    </h5>
                </div>
            </div>
        </div>

        <div class="col s12 m5">
            <div class="card border-radius-10">
                <div class="card-content">
                    <span class="card-title" style="font-weight: 700;">Buscar Venta</span>
                    <p class="grey-text">Ingresa el código de la factura para realizar la anulación o devolución.</p>
                    
                    <form action="#" id="formBuscarVenta" style="margin-top: 20px;">
                        <div class="input-field">
                            <i class="material-icons prefix">qr_code</i>
                            <input type="number" id="id_venta_busqueda" name="id_venta" class="validate" required>
                            <label for="id_venta_busqueda">Número de Factura (ID)</label>
                        </div>
                        <button type="submit" class="btn-large waves-effect waves-light orange darken-4 btn-block">
                            <i class="material-icons left">search</i> Buscar Factura
                        </button>
                    </form>
                </div>
            </div>

            <div class="card-panel orange lighten-5 border-radius-10" style="border: 1px solid #ffcc80;">
                <p class="orange-text text-darken-4" style="margin: 0; font-size: 0.9rem;">
                    <i class="material-icons left">info</i>
                    <b>Importante:</b> Al procesar una devolución, el sistema sumará automáticamente las cantidades al stock actual de los productos y marcará la venta como "Anulada".
                </p>
            </div>
        </div>

        <div class="col s12 m7">
            <div id="resultado_venta" class="card border-radius-10">
                <div class="card-content">
                    <span class="card-title grey-text center-align" style="padding: 50px 0;">
                        <i class="material-icons large opacity-2">find_in_page</i><br>
                        Esperando búsqueda de factura...
                    </span>
                    
                    <div id="detalle_factura" style="display:none;">
                        <div style="display:flex; justify-content: space-between; align-items: flex-start;">
                            <h6 style="font-weight: 700;">Detalles de la Factura <span id="num_fac">#123</span></h6>
                            <span class="badge green white-text" id="estado_fac">Pagada</span>
                        </div>
                        <hr>
                        <table class="tight">
                            <thead>
                                <tr>
                                    <th>Producto</th>
                                    <th>Cant.</th>
                                    <th>Precio</th>
                                    <th>Subtotal</th>
                                </tr>
                            </thead>
                            <tbody id="tabla_detalles">
                                </tbody>
                        </table>
                        <div class="right-align" style="margin-top: 15px;">
                            <h5>Total: <span id="total_fac" style="font-weight: 700;">$0.00</span></h5>
                        </div>

                        <div class="center-align" style="margin-top: 30px;">
                            <button class="btn waves-effect waves-light red darken-4" onclick="procesarAnulacion()">
                                <i class="material-icons left">cancel</i> Confirmar Anulación Total
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .border-radius-10 { border-radius: 10px !important; }
    .btn-block { width: 100% !important; display: block; }
    .opacity-2 { opacity: 0.15; }
    table.tight td, table.tight th { padding: 5px; }
</style>