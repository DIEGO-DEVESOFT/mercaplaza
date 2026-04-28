<?php
$plazas = Comprador::ctrMostrarPlazas();
$horaActual = date("H:i:s");
?>

<style>
    /* Tarjeta Profesional */
    .card-plaza-pro {
        border-radius: 24px !important;
        overflow: hidden;
        border: none !important;
        background: #fff;
        box-shadow: 0 10px 30px rgba(0,0,0,0.08) !important;
        transition: all 0.4s ease;
        height: 520px; /* Altura fija para mantener simetría */
        display: flex;
        flex-direction: column;
    }
    .card-plaza-pro:hover {
        transform: translateY(-10px);
        box-shadow: 0 20px 40px rgba(0,0,0,0.15) !important;
    }

    /* Contenedor de Imagen */
    .img-wrapper-pro {
        height: 220px;
        background: #f8f9fa;
        display: flex;
        align-items: center;
        justify-content: center;
        position: relative;
        padding: 30px;
    }
    .img-wrapper-pro img {
        max-height: 100%;
        width: auto;
        max-width: 90%;
        object-fit: contain;
        z-index: 2;
    }
    .title-overlay {
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        padding: 40px 20px 10px;
        background: linear-gradient(to top, rgba(0,0,0,0.8) 0%, transparent 100%);
        color: #fff;
        font-size: 1.4rem;
        font-weight: 700;
        z-index: 3;
    }

    /* Contenido de la Tarjeta */
    .content-pro {
        padding: 24px !important;
        flex-grow: 1;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }
    .info-line {
        display: flex;
        align-items: center;
        margin-bottom: 12px;
        color: #546e7a;
    }
    .info-line i { margin-right: 12px; font-size: 20px; }

    /* Corrección del Centrado del Reloj */
    .status-container {
        display: flex;
        justify-content: center; /* Centrado Horizontal */
        align-items: center;     /* Centrado Vertical */
        width: 100%;
        margin: 15px 0;
    }
    .badge-horario {
        display: inline-flex;
        align-items: center;
        padding: 8px 20px;
        border-radius: 50px;
        font-weight: 600;
        font-size: 0.9rem;
        box-shadow: 0 2px 5px rgba(0,0,0,0.05);
    }
    .badge-horario i { margin-right: 8px; font-size: 18px; }
    
    .abierto { background: #e8f5e9; color: #2e7d32; }
    .cerrado { background: #fff0f0; color: #d32f2f; }
</style>

<div class="container-fluid mt-4">
    <div class="row">
        <?php if(!empty($plazas)): ?>
            <?php foreach($plazas as $plaza): ?>
                <div class="col s12 m6 l4">
                    <div class="card card-plaza-pro">
                        
                        <div class="img-wrapper-pro">
                            <?php 
                                // Validación de la imagen del logo
                                $nombreLogo = $plaza['empresa_logo']; 
                                $rutaFisica = "views/img/logos/" . $nombreLogo;
                                
                                // Si el campo está vacío o el archivo no existe en la carpeta
                                if(!empty($nombreLogo) && file_exists($rutaFisica)){
                                    $src = $rutaFisica;
                                } else {
                                    $src = "views/img/logos/default.png";
                                }
                            ?>
                            <img src="<?= $src ?>?v=<?= time() ?>" alt="Logo">
                            <div class="title-overlay"><?= htmlspecialchars($plaza['empresa_nombre']) ?></div>
                        </div>

                        <div class="content-pro">
                            <div>
                                <div class="info-line">
                                    <i class="material-icons red-text">location_on</i>
                                    <span><?= htmlspecialchars($plaza['empresa_direccion'] ?? 'No registrada') ?></span>
                                </div>
                                <div class="info-line">
                                    <i class="material-icons indigo-text text-darken-4">phone</i>
                                    <span><?= htmlspecialchars($plaza['empresa_telefono'] ?? 'S/N') ?></span>
                                </div>
                            </div>

                            <div class="status-container">
                                <?php 
                                    $isAbierto = false;
                                    // Verificamos si hoy el local tiene permiso de abrir y si la hora actual está en rango
                                    if(isset($plaza['horario_estado']) && $plaza['horario_estado'] == 1){
                                        if($horaActual >= $plaza['hora_apertura'] && $horaActual <= $plaza['hora_cierre']){
                                            $isAbierto = true;
                                        }
                                    }

                                    if($isAbierto): ?>
                                        <div class="badge-horario abierto">
                                            <i class="material-icons">check_circle</i>
                                            Abierto ahora
                                        </div>
                                    <?php else: ?>
                                        <div class="badge-horario cerrado">
                                            <i class="material-icons">access_time</i>
                                            Cerrado actualmente
                                        </div>
                                    <?php endif; ?>
                            </div>

                            <div style="margin-top: 10px;">
                                <a href="index.php?ruta=verProductos&id=<?= $plaza['empresa_codigo'] ?>" 
                                   class="btn-large waves-effect waves-light indigo darken-4" 
                                   style="width: 100%; border-radius: 16px; text-transform: none; font-weight: 700; box-shadow: none;">
                                    <i class="material-icons left">store</i> Ver Catálogo
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="col s12 center-align">
                <div class="card-panel grey lighten-4">
                    <h5 class="grey-text">No hay plazas o comercios registrados.</h5>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>