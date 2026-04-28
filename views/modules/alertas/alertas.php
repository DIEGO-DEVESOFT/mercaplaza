<div class="container-fluid mt-4">
    <div class="row">
        <div class="col s12">
            <div class="card-panel white" style="border-radius: 12px; display: flex; justify-content: space-between; align-items: center; padding: 10px 25px; border-bottom: 3px solid #fbc02d;">
                <div style="display: flex; align-items: center; gap: 15px;">
                    <a href="?c=Vendedor&a=Index" class="btn-floating waves-effect waves-light grey darken-3">
                        <i class="material-icons">arrow_back</i>
                    </a>
                    <h5 style="margin: 0; font-weight: 700; color: #1a237e;">
                        <i class="material-icons left orange-text text-darken-2">warning</i> Alertas de Stock Bajo
                    </h5>
                </div>

                <div class="hide-on-small-only">
                    <a href="?c=Vendedor&a=misProductos" class="btn indigo darken-4 waves-effect waves-light" style="border-radius: 8px; text-transform: none; font-weight: 600;">
                        <i class="material-icons left">inventory_2</i> Ver Todo el Inventario
                    </a>
                </div>
            </div>
        </div>

        <div class="col s12">
            <div class="card-panel yellow lighten-4 brown-text text-darken-2" style="border-radius: 12px; border-left: 5px solid #fbc02d;">
                <i class="material-icons left">info</i>
                <b>Atención:</b> Los siguientes productos tienen un stock entre 0 y 10 unidades. Se recomienda reponer inventario pronto.
            </div>
        </div>
    </div>

    <div class="row">
        <div class="container">
            <div class="card-panel">
                <table class="highlight centered">
                    <thead>
                        <tr>
                            <th>Producto</th>
                            <th>Stock</th>
                            <th>Estado</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($misProductos)): ?>
                            <?php foreach ($misProductos as $p): ?>
                                <?php if (intval($p['producto_stock']) <= 10): ?>
                                    <tr>
                                        <td><?php echo $p['producto_nombre']; ?></td>
                                        <td>
                                            <span class="new badge orange" data-badge-caption="">
                                                <?php echo $p['producto_stock']; ?>
                                            </span>
                                        </td>
                                        <td class="red-text"><b>REABASTECER</b></td>
                                    </tr>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="3">No se encontraron productos para esta empresa</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>