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
                        <i class="material-icons left indigo-text text-darken-4">inventory_2</i> Gestión de Categorías
                    </h5>
                </div>

                <div class="hide-on-small-only">
                    <a href="#modalNuevaCategoria" class="btn indigo darken-4 waves-effect waves-light modal-trigger" style="border-radius: 8px; text-transform: none; font-weight: 600; padding: 0 25px;">
                        <i class="material-icons left">add_circle</i> Nueva Categoría
                    </a>&nbsp;
                    <a href="?c=Vendedor&a=misProductos" class="btn-flat waves-effect blue-grey lighten-5" style="border-radius: 20px; text-transform: none; font-weight: 600;">
                        <i class="material-icons left">dashboard</i> Inventario
                    </a>
                </div>
            </div>
        </div>

        <!-- Botón de Acción Principal: Nuevo Producto (Full Width en móviles) -->
        <div class="col s12" style="margin-bottom: 20px;">
            <a href="#" class="btn-large waves-effect waves-light indigo darken-4 shadow-demo" style="width: 100%; border-radius: 12px; font-weight: 700; letter-spacing: 1px;">
                <i class="material-icons left">add_circle</i> MIS CATEGORIAS
            </a>
        </div>

        <div class="container-fluid mt-4">
            <div class="row">
                <div class="col s12">
                    <div class="card" style="border-radius: 12px;">
                        <div class="card-content">
                            <table class="highlight responsive-table">
                                <thead>
                                    <tr class="grey-text text-darken-2">
                                        <th style="width: 10%;">ID</th>
                                        <th style="width: 60%;">Nombre de Categoría</th>
                                        <th style="width: 15%;">Estado</th>
                                        <th style="width: 15%; text-align: center;">Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (!empty($misCategorias)): ?>
                                        <?php foreach ($misCategorias as $cat): ?>
                                            <tr>
                                                <td><strong>#<?php echo $cat['categoria_codigo']; ?></strong></td>
                                                <td><?php echo htmlspecialchars($cat['categoria_nombre']); ?></td>
                                                <td>
                                                    <?php if ($cat['categoria_estado'] == 1): ?>
                                                        <span class="badge green white-text" style="border-radius: 4px; float: none;">Activo</span>
                                                    <?php else: ?>
                                                        <span class="badge red white-text" style="border-radius: 4px; float: none;">Inactivo</span>
                                                    <?php endif; ?>
                                                </td>
                                                <td style="text-align: center;">
                                                    <a href="#modalEditarCategoria"
                                                        class="btn-flat waves-effect blue-text modal-trigger btn-editar"
                                                        data-id="<?php echo $cat['categoria_codigo']; ?>"
                                                        data-nombre="<?php echo htmlspecialchars($cat['categoria_nombre']); ?>">
                                                        <i class="material-icons">edit</i>
                                                    </a>
                                                    <a href="#!"
                                                        class="btn-flat waves-effect red-text btn-eliminar"
                                                        data-id="<?php echo $cat['categoria_codigo']; ?>">
                                                        <i class="material-icons">delete</i>
                                                    </a>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="4" class="center-align grey-text" style="padding: 40px;">
                                                <i class="material-icons large">inventory_2</i>
                                                <p>No hay categorías registradas aún.</p>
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




    </div>
</div>

<div id="modalNuevaCategoria" class="modal" style="border-radius: 12px; max-width: 500px;">
    <div class="modal-content">
        <h5 class="indigo-text text-darken-4" style="font-weight: 700; margin-bottom: 20px;">
            <i class="material-icons left">add_box</i> Agregar Categoría
        </h5>

        <form id="formNuevaCategoria">
            <div class="row">
                <div class="input-field col s12">
                    <i class="material-icons prefix">label</i>
                    <input id="categoria_nombre" name="categoria_nombre" type="text" class="validate" required maxlength="100">
                    <label for="categoria_nombre">Nombre de la Categoría</label>
                </div>
            </div>

            <div class="right-align" style="margin-top: 15px;">
                <a href="#!" class="modal-close btn-flat waves-effect waves-red">Cancelar</a>
                <button type="submit" class="btn indigo darken-4 waves-effect waves-light" style="border-radius: 8px;">
                    Guardar <i class="material-icons right">save</i>
                </button>
            </div>
        </form>
    </div>
</div>

<div id="modalEditarCategoria" class="modal" style="border-radius: 12px; max-width: 500px;">
    <div class="modal-content">
        <h5 class="blue-text text-darken-4" style="font-weight: 700;">Editar Categoría</h5>
        <form id="formEditarCategoria">
            <input type="hidden" id="edit_categoria_id" name="categoria_id">
            <div class="input-field">
                <i class="material-icons prefix">label</i>
                <input id="edit_categoria_nombre" name="categoria_nombre" type="text" required>
                <label for="edit_categoria_nombre" class="active">Nombre de la Categoría</label>
            </div>
            <div class="right-align">
                <button type="submit" class="btn blue darken-4">Actualizar</button>
            </div>
        </form>
    </div>
</div>

<style>
    /* Estilos específicos para el módulo de productos */
    .card-product-action {
        min-height: 380px !important;
        transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
    }

    .card-product-action:hover {
        box-shadow: 0 14px 28px rgba(0, 0, 0, 0.1), 0 10px 10px rgba(0, 0, 0, 0.08) !important;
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

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Inicializar Modales de Materialize
        const modals = document.querySelectorAll('.modal');
        M.Modal.init(modals);

        // --- FUNCIÓN AUXILIAR PARA LIMPIAR JSON ---
        // Esto evita errores si el servidor envía espacios o comentarios antes del JSON
        const parseJSON = (text) => {
            const start = text.indexOf('{');
            if (start === -1) throw new Error("Respuesta no válida");
            return JSON.parse(text.substring(start));
        };

        // --- LÓGICA: GUARDAR NUEVA CATEGORÍA ---
        const formGuardar = document.getElementById('formNuevaCategoria');
        if (formGuardar) {
            formGuardar.addEventListener('submit', function(e) {
                e.preventDefault();
                const formData = new FormData(this);

                fetch('?c=CategoriasController&a=guardar', { method: 'POST', body: formData })
                    .then(r => r.text())
                    .then(text => {
                        const data = parseJSON(text);
                        if (data.status === 'success') {
                            Swal.fire({
                                icon: 'success',
                                title: '¡Creado!',
                                text: data.message,
                                timer: 1500,
                                showConfirmButton: false
                            }).then(() => location.reload());
                        } else {
                            Swal.fire('Error', data.message, 'error');
                        }
                    })
                    .catch(() => Swal.fire('Error', 'No se pudo conectar con el servidor', 'error'));
            });
        }

        // --- LÓGICA: EDITAR CATEGORÍA ---
        // 1. Llenar los campos al hacer click en el botón de la tabla
        document.querySelectorAll('.btn-editar').forEach(btn => {
            btn.addEventListener('click', function() {
                document.getElementById('edit_categoria_id').value = this.dataset.id;
                document.getElementById('edit_categoria_nombre').value = this.dataset.nombre;
                M.updateTextFields();
            });
        });

        // 2. Enviar el formulario de edición
        const formEditar = document.getElementById('formEditarCategoria');
        if (formEditar) {
            formEditar.addEventListener('submit', function(e) {
                e.preventDefault();
                const formData = new FormData(this);

                fetch('?c=CategoriasController&a=editar', { method: 'POST', body: formData })
                    .then(r => r.text())
                    .then(text => {
                        const data = parseJSON(text);
                        if (data.status === 'success') {
                            Swal.fire({
                                icon: 'success',
                                title: 'Actualizado',
                                text: 'La categoría se actualizó correctamente',
                                timer: 1500,
                                showConfirmButton: false
                            }).then(() => location.reload());
                        } else {
                            Swal.fire('Error', data.message, 'error');
                        }
                    })
                    .catch(() => Swal.fire('Error', 'Error al procesar la solicitud', 'error'));
            });
        }

        // --- LÓGICA: ELIMINAR CATEGORÍA ---
        document.querySelectorAll('.btn-eliminar').forEach(btn => {
            btn.addEventListener('click', function() {
                const id = this.dataset.id;
                const fila = this.closest('tr');

                Swal.fire({
                    title: '¿Estás seguro?',
                    text: "Esta acción no se puede deshacer",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#1a237e',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Sí, eliminar',
                    cancelButtonText: 'Cancelar'
                }).then((result) => {
                    if (result.isConfirmed) {
                        fetch(`?c=CategoriasController&a=eliminar&id=${id}`)
                            .then(r => r.text())
                            .then(text => {
                                const data = parseJSON(text);
                                if (data.status === 'success') {
                                    Swal.fire('Eliminado', 'La categoría ha sido borrada.', 'success');
                                    fila.remove(); // Borra la fila de la vista sin recargar
                                } else {
                                    Swal.fire('Error', data.message, 'error');
                                }
                            });
                    }
                });
            });
        });
    });
</script>