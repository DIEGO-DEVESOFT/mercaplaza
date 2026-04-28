<div class="container-fluid mt-4">
    <div class="row">
        <div class="col s12">
            <div class="card-panel white" style="border-radius: 12px; display: flex; justify-content: space-between; align-items: center; padding: 10px 25px; border-bottom: 3px solid #1565c0;">
                <div style="display: flex; align-items: center; gap: 15px;">
                    <a href="?c=Vendedor&a=misVentas" class="btn-floating waves-effect waves-light grey darken-3">
                        <i class="material-icons">arrow_back</i>
                    </a>
                    <h5 style="margin: 0; font-weight: 700; color: #0d47a1;">
                        <i class="material-icons left blue-text text-darken-4">analytics</i> Reportes y Métricas
                    </h5>
                </div>
                <div class="hide-on-small-only">
                    <button onclick="window.print();" class="btn-flat waves-effect blue lighten-5 blue-text text-darken-4" style="border-radius: 20px; text-transform: none; font-weight: 600;">
                        <i class="material-icons left">print</i> Exportar PDF
                    </button>
                </div>
            </div>
        </div>

        <div class="col s12 m4">
            <div class="card-panel gradient-45deg-green-teal white-text border-radius-10">
                <div style="display: flex; justify-content: space-between; align-items: center;">
                    <div>
                        <p style="margin: 0; font-weight: 600;">Ventas del Mes</p>
                        <h4 style="margin: 5px 0; font-weight: 800;">$<?php echo number_format($totalMes ?? 0, 2); ?></h4>
                    </div>
                    <i class="material-icons large opacity-5">attach_money</i>
                </div>
            </div>
        </div>

        <div class="col s12 m4">
            <div class="card-panel gradient-45deg-indigo-blue white-text border-radius-10">
                <div style="display: flex; justify-content: space-between; align-items: center;">
                    <div>
                        <p style="margin: 0; font-weight: 600;">Transacciones</p>
                        <h4 style="margin: 5px 0; font-weight: 800;"><?php echo $cantidadVentas ?? 0; ?></h4>
                    </div>
                    <i class="material-icons large opacity-5">shopping_bag</i>
                </div>
            </div>
        </div>

        <div class="col s12 m4">
            <div class="card-panel gradient-45deg-amber-orange white-text border-radius-10">
                <div style="display: flex; justify-content: space-between; align-items: center;">
                    <div>
                        <p style="margin: 0; font-weight: 600;">Producto Top</p>
                        <h5 style="margin: 5px 0; font-weight: 800;"><?php echo $productoTop->producto_nombre ?? 'N/A'; ?></h5>
                    </div>
                    <i class="material-icons large opacity-5">trending_up</i>
                </div>
            </div>
        </div>

        <div class="col s12 l8">
            <div class="card border-radius-10">
                <div class="card-content">
                    <span class="card-title grey-text text-darken-4" style="font-weight: 700;">Rendimiento de Ventas (Últimos 7 días)</span>
                    <div style="height: 300px;">
                        <canvas id="salesChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <div class="col s12 l4">
            <div class="card border-radius-10">
                <div class="card-content">
                    <span class="card-title grey-text text-darken-4" style="font-weight: 700;">Top 5 Productos</span>
                    <ul class="collection border-none">
                        <?php if(isset($topProductos)): foreach($topProductos as $p): ?>
                        <li class="collection-item avatar">
                            <i class="material-icons circle blue">stars</i>
                            <span class="title" style="font-weight: 600;"><?php echo $p->producto_nombre; ?></span>
                            <p class="grey-text"><?php echo $p->total_vendido; ?> unidades vendidas</p>
                        </li>
                        <?php endforeach; endif; ?>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
    .border-radius-10 { border-radius: 10px !important; }
    .gradient-45deg-green-teal { background: linear-gradient(45deg, #43a047 0%, #1de9b6 100%); }
    .gradient-45deg-indigo-blue { background: linear-gradient(45deg, #303f9f 0%, #1976d2 100%); }
    .gradient-45deg-amber-orange { background: linear-gradient(45deg, #ff8f00 0%, #ffca28 100%); }
    .opacity-5 { opacity: 0.3; }
    .border-none { border: none !important; }
    .collection { border: none !important; }
</style>

<script>
    const ctx = document.getElementById('salesChart').getContext('2d');
    const salesChart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: ['Lun', 'Mar', 'Mie', 'Jue', 'Vie', 'Sab', 'Dom'], // Esto vendrá del servidor
            datasets: [{
                label: 'Ventas ($)',
                data: [12000, 19000, 3000, 5000, 20000, 30000, 45000], // Esto vendrá del servidor
                borderColor: '#1565c0',
                backgroundColor: 'rgba(21, 101, 192, 0.1)',
                fill: true,
                tension: 0.4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } }
        }
    });
</script>