<div class="container-fluid mt-4">
    <div class="row">
        <div class="col s12">
            <div class="card-panel white" style="border-radius: 12px; display: flex; justify-content: space-between; align-items: center; padding: 10px 25px; border-bottom: 3px solid #303f9f;">
                <div style="display: flex; align-items: center; gap: 15px;">
                    <a href="?c=Vendedor&a=Index" class="btn-floating waves-effect waves-light grey darken-3">
                        <i class="material-icons">arrow_back</i>
                    </a>
                    <h5 style="margin: 0; font-weight: 700; color: #1a237e;">
                        <i class="material-icons left indigo-text text-darken-4">inventory_2</i> Importar Productos
                    </h5>
                </div>
                <div class="hide-on-small-only">
                    <a href="?c=Vendedor&a=misProductos" class="btn-flat waves-effect blue-grey lighten-5" style="border-radius: 20px; text-transform: none; font-weight: 600;">
                        <i class="material-icons left">dashboard</i> Inventario
                    </a>
                </div>
            </div>
        </div>

        <div class="col s12 m6">
            <div class="card hoverable card-product-action" style="border-radius: 12px;">
                <div class="card-content center-align">
                    <i class="material-icons indigo-text text-darken-4" style="font-size: 4rem;">file_download</i>
                    <h5 class="card-title-vendedor">1. Descarga la Plantilla</h5>
                    <p class="grey-text text-darken-1" style="margin-bottom: 20px;">
                        Descarga nuestro formato de Excel. Llena las columnas de Nombre, Descripción, Precio, Stock y Categoría sin modificar las cabeceras.
                    </p>
                    <a href="?c=Vendedor&a=DescargarPlantilla" class="btn-large waves-effect waves-light green darken-2 btn-block">
                        <i class="material-icons left">grid_on</i> Descargar Excel (CSV)
                    </a>
                </div>
            </div>
        </div>

        <div class="col s12 m6">
            <div class="card hoverable card-product-action" style="border-radius: 12px;">
                <div class="card-content center-align">
                    <i class="material-icons indigo-text text-darken-4" style="font-size: 4rem;">cloud_upload</i>
                    <h5 class="card-title-vendedor">2. Importar al Sistema</h5>
                    <p class="grey-text text-darken-1" style="margin-bottom: 20px;">
                        Sube el archivo diligenciado. El sistema organizará los productos automáticamente bajo tu empresa.
                    </p>
                    
                    <form action="?c=Vendedor&a=ProcesarImportacion" method="POST" enctype="multipart/form-data">
                        <div class="file-field input-field">
                            <div class="btn indigo darken-4" style="border-radius: 6px;">
                                <span><i class="material-icons">attach_file</i></span>
                                <input type="file" name="archivo_excel" accept=".csv, application/vnd.openxmlformats-officedocument.spreadsheetml.sheet, application/vnd.ms-excel" required>
                            </div>
                            <div class="file-path-wrapper">
                                <input class="file-path validate" type="text" placeholder="Selecciona tu archivo llenado">
                            </div>
                        </div>
                        <button type="submit" class="btn-large waves-effect waves-light indigo darken-4 btn-block" style="margin-top: 15px;">
                            <i class="material-icons left">save</i> Importar y Guardar
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>