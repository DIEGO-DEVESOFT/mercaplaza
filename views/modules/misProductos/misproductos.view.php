<div class="container-fluid mt-4">
    <div class="row">
        <!-- Header de Navegación y Acciones Globales -->
        <div class="col s12">
            <div class="card-panel white" style="border-radius: 12px; display: flex; justify-content: space-between; align-items: center; padding: 10px 25px; border-bottom: 3px solid #303f9f;">
                <div style="display: flex; align-items: center; gap: 15px;">
                    <a href="?c=Vendedor&a=Index" class="btn-floating waves-effect waves-light grey darken-3">
                        <i class="material-icons">arrow_back</i>
                    </a>
                    <h5 style="margin: 0; font-weight: 700; color: #1a237e;">
                        <i class="material-icons left indigo-text text-darken-4">inventory_2</i> Gestión de Inventario
                    </h5>
                </div>
                
                <div class="hide-on-small-only">
                    <a href="?c=Vendedor&a=Index" class="btn-flat waves-effect blue-grey lighten-5" style="border-radius: 20px; text-transform: none; font-weight: 600;">
                        <i class="material-icons left">dashboard</i> Inicio
                    </a>
                </div>
            </div>
        </div>

        <!-- Botón de Acción Principal: Nuevo Producto (Full Width en móviles) -->
        <div class="col s12" style="margin-bottom: 20px;">
            <a href="#" class="btn-large waves-effect waves-light indigo darken-4 shadow-demo" style="width: 100%; border-radius: 12px; font-weight: 700; letter-spacing: 1px;">
                <i class="material-icons left">add_circle</i> MIS INVENTARIOS
            </a>
        </div>

        <!-- Tarjeta: Categorías -->
        <div class="col s12 m6 l3">
            <div class="card border-radius-10 card-product-action">
                <div class="card-content center-align">
                    <div class="icon-area circle cyan lighten-5" style="display: inline-block; padding: 15px;">
                        <i class="material-icons medium cyan-text text-darken-3">category</i>
                    </div>
                    <h6 class="card-title-vendedor">Categorías</h6>
                    <p class="grey-text">Organiza tus artículos por familias o grupos de venta.</p>
                </div>
                <div class="card-action">
                    <a href="?c=CategoriasController&a=categorias" class="btn-block btn waves-effect waves-light cyan darken-3">
                        <i class="material-icons left">account_tree</i> Gestionar
                    </a>
                </div>
            </div>
        </div>

        <!-- Tarjeta: Catálogo Completo -->
        <div class="col s12 m6 l3">
            <div class="card border-radius-10 card-product-action">
                <div class="card-content center-align">
                    <div class="icon-area circle indigo lighten-5" style="display: inline-block; padding: 15px;">
                        <i class="material-icons medium indigo-text">list_alt</i>
                    </div>
                    <h6 class="card-title-vendedor">Lista de Productos</h6>
                    <p class="grey-text">Visualiza, edita y elimina productos de tu catálogo actual.</p>
                </div>
                <div class="card-action">
                    <a href="?c=ProductoController&a=productos" class="btn-block btn waves-effect waves-light indigo darken-2">
                        <i class="material-icons left">visibility</i> Ver Todo
                    </a>
                </div>
            </div>
        </div>

        

        <!-- Tarjeta: Stock Crítico (Alertas) -->
        <div class="col s12 m6 l3">
            <div class="card border-radius-10 card-product-action">
                <div class="card-content center-align">
                    <div class="icon-area circle red lighten-5" style="display: inline-block; padding: 15px;">
                        <i class="material-icons medium red-text text-darken-3">notification_important</i>
                    </div>
                    <h6 class="card-title-vendedor">Stock Crítico</h6>
                    <p class="grey-text">Productos agotados o con existencias bajas (Alertas POS).</p>
                </div>
                <div class="card-action">
                    <a href="?c=ProductoController&a=alertas" class="btn-block btn waves-effect waves-light red darken-4">
                        <i class="material-icons left">warning</i> Revisar Alertas
                    </a>
                </div>
            </div>
        </div>

        <!-- Tarjeta: Importación Masiva (Excel/CSV) -->
        <div class="col s12 m6 l3">
            <div class="card border-radius-10 card-product-action">
                <div class="card-content center-align">
                    <div class="icon-area circle green lighten-5" style="display: inline-block; padding: 15px;">
                        <i class="material-icons medium green-text text-darken-3">upload_file</i>
                    </div>
                    <h6 class="card-title-vendedor">Carga Masiva</h6>
                    <p class="grey-text">Importa tu inventario desde archivos Excel de forma rápida.</p>
                </div>
                <div class="card-action">
                    <a href="?c=ProductoController&a=importar" class="btn-block btn waves-effect waves-light green darken-3">
                        <i class="material-icons left">description</i> Importar CSV
                    </a>
                </div>
            </div>
        </div>

    </div>
</div>

<style>
    /* Estilos específicos para el módulo de productos */
    .card-product-action {
        min-height: 380px !important;
        transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
    }
    
    .card-product-action:hover {
        box-shadow: 0 14px 28px rgba(0,0,0,0.1), 0 10px 10px rgba(0,0,0,0.08) !important;
    }

    .btn-block {
        display: flex !important;
        align-items: center;
        justify-content: center;
        text-transform: none;
        font-weight: 700;
        border-radius: 6px !important;
    }

    .card-title-vendedor {
        font-weight: 700 !important;
        font-size: 1.1rem;
        margin-bottom: 10px;
    }
</style>