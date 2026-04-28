<div class="container-fluid mt-4">
    <div class="row">
        <div class="col s12">
            <div class="card-panel white" style="border-radius: 12px; display: flex; justify-content: space-between; align-items: center; padding: 10px 25px; border-bottom: 3px solid #00796b;">
                <div style="display: flex; align-items: center; gap: 15px;">
                    <a href="?c=Vendedor&a=misVentas" class="btn-floating waves-effect waves-light grey darken-3">
                        <i class="material-icons">arrow_back</i>
                    </a>
                    <h5 style="margin: 0; font-weight: 700; color: #004d40;">
                        <i class="material-icons left teal-text text-darken-4">receipt_long</i> Historial de Ventas
                    </h5>
                </div>
                
                <div class="hide-on-small-only">
                    <span class="chip teal lighten-5 teal-text text-darken-4" style="font-weight: 600;">
                        <i class="material-icons left">business</i> 
                        Empresa ID: <?php echo $_SESSION['empresa_codigo']; ?>
                    </span>
                </div>
            </div>
        </div>

        <div class="col s12">
            <div class="card border-radius-10">
                <div class="card-content">
                    <table class="highlight responsive-table">
                        <thead>
                            <tr style="color: #546e7a;">
                                <th>ID Venta</th>
                                <th>Fecha y Hora</th>
                                <th>Vendedor</th>
                                <th>Método de Pago</th>
                                <th>Total</th>
                                <th>Estado</th>
                                <th class="center-align">Acciones</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php if(isset($ventas) && !empty($ventas)): ?>
                                <?php foreach($ventas as $v): ?>
                                    <tr>
                                        <td><b>#<?php echo $v->venta_codigo; ?></b></td>
                                        <td><?php echo date("d/m/Y H:i", strtotime($v->venta_fecha)); ?></td>
                                        <td><?php echo $v->usuario_nombre . " " . $v->usuario_apellido; ?></td>
                                        <td>
                                            <span class="chip blue-grey lighten-5"><?php echo $v->venta_metodo_pago; ?></span>
                                        </td>
                                        <td class="green-text text-darken-2" style="font-weight: 700;">
                                            $<?php echo number_format($v->venta_total, 2); ?>
                                        </td>
                                        <td>
                                            <?php if($v->venta_estado == 1): ?>
                                                <span class="badge green white-text border-radius-6">Completada</span>
                                            <?php else: ?>
                                                <span class="badge red white-text border-radius-6">Anulada</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="center-align">
                                            <a href="#" class="btn-floating btn-small waves-effect waves-light indigo darken-4 tooltipped" data-position="top" data-tooltip="Ver Detalle">
                                                <i class="material-icons">visibility</i>
                                            </a>
                                            <a href="#" class="btn-floating btn-small waves-effect waves-light orange darken-4 tooltipped" data-position="top" data-tooltip="Imprimir Ticket">
                                                <i class="material-icons">print</i>
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="7" class="center-align grey-text">
                                        <div style="padding: 40px;">
                                            <i class="material-icons large">inventory_2</i>
                                            <p>No se encontraron registros de ventas para esta empresa.</p>
                                        </div>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .border-radius-10 { border-radius: 10px !important; }
    .border-radius-6 { border-radius: 6px !important; padding: 2px 8px !important; height: auto !important; min-width: 80px !important; }
    
    table thead th {
        font-weight: 700;
        text-transform: uppercase;
        font-size: 0.85rem;
    }
    
    tbody tr td {
        padding: 15px 10px !important;
    }

    .badge {
        font-weight: 600 !important;
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        var elems = document.querySelectorAll('.tooltipped');
        M.Tooltip.init(elems);
    });
</script>