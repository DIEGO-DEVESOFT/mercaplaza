<div class="container-fluid mt-4">
    <div class="row">
        <div class="col s12">
            <div class="card-panel white" style="border-radius: 12px; display: flex; justify-content: space-between; align-items: center; padding: 10px 25px; border-bottom: 3px solid #303f9f;">
                <div style="display: flex; align-items: center; gap: 15px;">
                    <a href="?c=Vendedor&a=Index" class="btn-floating waves-effect waves-light grey darken-3">
                        <i class="material-icons">arrow_back</i>
                    </a>
                    <h5 style="margin: 0; font-weight: 700; color: #1a237e;">
                        <i class="material-icons left indigo-text text-darken-4">inventory_2</i> Gestión de Productos
                    </h5>
                </div>

                <div class="hide-on-small-only">
                    <a href="#modalNuevoProducto" class="btn indigo darken-4 waves-effect waves-light modal-trigger" style="border-radius: 8px; text-transform: none; font-weight: 600; padding: 0 25px;">
                        <i class="material-icons left">add_circle</i> Nuevo Producto
                    </a>&nbsp;
                    <a href="?c=Vendedor&a=misProductos" class="btn-flat waves-effect blue-grey lighten-5" style="border-radius: 20px; text-transform: none; font-weight: 600;">
                        <i class="material-icons left">dashboard</i> Inventario
                    </a>
                </div>
            </div>
        </div>

        <div class="col s12" style="margin-bottom: 20px;">
            <a class="btn-large waves-effect waves-light indigo darken-4 shadow-demo modal-trigger" style="width: 100%; border-radius: 12px; font-weight: 700; letter-spacing: 1px;">
                <i class="material-icons left">add_circle</i> MIS PRODUCTOS
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col s12">
            <div class="card-panel" style="border-radius: 12px;">
                <h6 style="font-weight: 700; color: #1a237e; margin-bottom: 20px;">Tu Inventario Actual</h6>
                <table class="highlight responsive-table">
                    <thead>
                        <tr>
                            <th>Imagen</th>
                            <th>Categoría</th>
                            <th>Producto</th>
                            <th>Descripción</th>
                            <th>Precio</th>
                            <th>Stock</th>
                            <th class="center">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($misProductos)): ?>
                            <?php foreach ($misProductos as $p): ?>
                                <tr>
                                    <td>
                                        <img src="assets/img/productos/<?php echo $p['producto_imagen']; ?>"
                                            class="circle" style="width: 45px; height: 45px; object-fit: cover;">
                                    </td>
                                    <td><span class="chip blue lighten-5"><?php echo htmlspecialchars($p['categoria_nombre'] ?? 'Sin categoría'); ?></span></td>
                                    <td style="font-weight: 600;"><?php echo htmlspecialchars($p['producto_nombre']); ?></td>
                                    <td><?php echo htmlspecialchars($p['producto_descripcion']); ?></td>
                                    <td class="indigo-text" style="font-weight: 700;">$<?php echo number_format($p['producto_precio'], 2); ?></td>
                                    <td>
                                        <?php
                                        // Definición de la clase de color según el rango
                                        $stock = $p['producto_stock'];
                                        $colorClass = '';

                                        if ($stock == 0 ) {
                                            $colorClass = 'red';          // 0 a 10: Rojo
                                        } elseif ($stock >= 1 && $stock <= 10) {
                                            $colorClass = 'yellow';          // 0 a 10: Rojo
                                        } elseif ($stock >= 11 && $stock <= 30) {
                                            $colorClass = 'orange';       // 11 a 30: Amarillo/Naranja (Materialize usa orange)
                                        } elseif ($stock >= 31 && $stock <= 99) {
                                            $colorClass = 'blue';         // 31 a 99: Azul
                                        } elseif ($stock >= 100) {
                                            $colorClass = 'green';        // 100+: Verde
                                        }
                                        ?>
                                        <span class="badge <?php echo $colorClass; ?> black-text" style="float: none; border-radius: 4px; font-weight: bold;">
                                            <?php echo $stock; ?>
                                        </span>
                                    </td>
                                    <td class="center">
                                        <a href="#modalEditarProducto"
                                            class="btn-floating btn-small orange waves-effect modal-trigger btn-editar"
                                            data-id="<?php echo $p['producto_codigo']; ?>"
                                            data-nombre="<?php echo htmlspecialchars($p['producto_nombre']); ?>"
                                            data-cat="<?php echo $p['categoria_codigo']; ?>"
                                            data-precio="<?php echo $p['producto_precio']; ?>"
                                            data-stock="<?php echo $p['producto_stock']; ?>"
                                            data-desc="<?php echo htmlspecialchars($p['producto_descripcion']); ?>"
                                            data-img="<?php echo $p['producto_imagen']; ?>">
                                            <i class="material-icons">edit</i>
                                        </a>

                                        <a href="#!"
                                            class="btn-floating btn-small red waves-effect btn-eliminar"
                                            data-id="<?php echo $p['producto_codigo']; ?>"
                                            data-nombre="<?php echo htmlspecialchars($p['producto_nombre']); ?>">
                                            <i class="material-icons">delete</i>
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" class="center grey-text">No hay productos registrados.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div id="modalNuevoProducto" class="modal modal-fixed-footer" style="border-radius: 15px;">
    <form id="formCrearProducto" enctype="multipart/form-data">
        <div class="modal-content">
            <h5 style="font-weight: 700; color: #1a237e;">📦 Registrar Producto</h5>
            <p class="grey-text">Complete los datos para añadir un producto al inventario de su empresa.</p>
            <hr style="border: 0.5px solid #eee;">

            <div class="row">


                <div class="input-field col s12">
                    <select id="categoria_codigo" name="categoria_codigo" required>
                        <option value="" disabled selected>Seleccione Categoría</option>

                        <?php if (!empty($misCategorias)): ?>
                            <?php foreach ($misCategorias as $cat): ?>
                                <option value="<?php echo $cat['categoria_codigo']; ?>">
                                    <?php echo htmlspecialchars($cat['categoria_nombre']); ?>
                                </option>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <option value="" disabled>No tienes categorías creadas</option>
                        <?php endif; ?>

                    </select>
                    <label>Categoría *</label>
                </div>

                <div class="input-field col s12">
                    <i class="material-icons prefix text-indigo darken-4">label</i>
                    <input id="producto_nombre" name="producto_nombre" type="text" class="validate" required>
                    <label for="producto_nombre">Nombre del Producto *</label>
                </div>

                <div class="input-field col s12 m6">
                    <i class="material-icons prefix text-indigo darken-4">attach_money</i>
                    <input id="producto_precio" name="producto_precio" type="number" step="0.01" class="validate" required>
                    <label for="producto_precio">Precio de Venta *</label>
                </div>

                <div class="input-field col s12 m6">
                    <i class="material-icons prefix text-indigo darken-4">inventory</i>
                    <input id="producto_stock" name="producto_stock" type="number" class="validate" required>
                    <label for="producto_stock">Stock Inicial *</label>
                </div>

                <div class="input-field col s12">
                    <i class="material-icons prefix text-indigo darken-4">description</i>
                    <textarea id="producto_descripcion" name="producto_descripcion" class="materialize-textarea"></textarea>
                    <label for="producto_descripcion">Descripción (Opcional)</label>
                </div>

                <div class="file-field input-field col s12">
                    <div class="btn indigo darken-1">
                        <span><i class="material-icons">image</i></span>
                        <input type="file" name="producto_imagen" accept="image/*">
                    </div>
                    <div class="file-path-wrapper">
                        <input class="file-path validate" type="text" placeholder="Subir imagen del producto">
                    </div>
                </div>
            </div>
        </div>
        <div class="modal-footer">
            <a href="#!" class="modal-close waves-effect waves-red btn-flat">Cancelar</a>
            <button type="submit" class="waves-effect waves-light btn indigo darken-4" style="border-radius: 8px;">
                <i class="material-icons right">save</i> Guardar Producto
            </button>
        </div>
    </form>
</div>

<div id="modalEditarProducto" class="modal modal-fixed-footer" style="border-radius: 15px;">
    <form id="formEditarProducto" enctype="multipart/form-data">
        <input type="hidden" id="edit_producto_codigo" name="producto_codigo">
        <input type="hidden" id="edit_imagen_actual" name="imagen_actual">

        <div class="modal-content">
            <h5 style="font-weight: 700; color: #e65100;">✏️ Editar Producto</h5>
            <p class="grey-text">Modifique los detalles del producto seleccionado.</p>
            <hr style="border: 0.5px solid #eee;">

            <div class="row">
                <div class="input-field col s12">
                    <select id="edit_categoria_codigo" name="categoria_codigo" required>
                        <option value="" disabled>Seleccione Categoría</option>
                        <?php if (!empty($misCategorias)): ?>
                            <?php foreach ($misCategorias as $cat): ?>
                                <option value="<?php echo $cat['categoria_codigo']; ?>">
                                    <?php echo htmlspecialchars($cat['categoria_nombre']); ?>
                                </option>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </select>
                    <label>Categoría *</label>
                </div>

                <div class="input-field col s12">
                    <i class="material-icons prefix orange-text text-darken-3">label</i>
                    <input id="edit_producto_nombre" name="producto_nombre" type="text" class="validate" required>
                    <label for="edit_producto_nombre">Nombre del Producto *</label>
                </div>

                <div class="input-field col s12 m6">
                    <i class="material-icons prefix orange-text text-darken-3">attach_money</i>
                    <input id="edit_producto_precio" name="producto_precio" type="number" step="0.01" class="validate" required>
                    <label for="edit_producto_precio">Precio de Venta *</label>
                </div>

                <div class="input-field col s12 m6">
                    <i class="material-icons prefix orange-text text-darken-3">inventory</i>
                    <input id="edit_producto_stock" name="producto_stock" type="number" class="validate" required>
                    <label for="edit_producto_stock">Stock Actual *</label>
                </div>

                <div class="input-field col s12">
                    <i class="material-icons prefix orange-text text-darken-3">description</i>
                    <textarea id="edit_producto_descripcion" name="producto_descripcion" class="materialize-textarea"></textarea>
                    <label for="edit_producto_descripcion">Descripción (Opcional)</label>
                </div>

                <div class="file-field input-field col s12">
                    <div class="btn orange darken-3">
                        <span><i class="material-icons">image</i></span>
                        <input type="file" name="producto_imagen" accept="image/*">
                    </div>
                    <div class="file-path-wrapper">
                        <input class="file-path validate" type="text" placeholder="Subir nueva imagen (opcional)">
                    </div>
                    <small class="grey-text ml-4">Deje vacío para mantener la imagen actual.</small>
                </div>
            </div>
        </div>

        <div class="modal-footer">
            <a href="#!" class="modal-close waves-effect waves-red btn-flat">Cancelar</a>
            <button type="submit" class="waves-effect waves-light btn orange darken-4" style="border-radius: 8px;">
                <i class="material-icons right">update</i> Actualizar Producto
            </button>
        </div>
    </form>
</div>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // --- 1. INICIALIZACIÓN DE COMPONENTES MATERIALIZE ---
        M.Modal.init(document.querySelectorAll('.modal'));
        M.FormSelect.init(document.querySelectorAll('select'));

        // --- 2. LÓGICA PARA CREAR PRODUCTO (NUEVO) ---
        const formCrear = document.getElementById('formCrearProducto');
        if (formCrear) {
            formCrear.addEventListener('submit', function(e) {
                e.preventDefault();

                Swal.fire({
                    title: 'Procesando...',
                    text: 'Estamos registrando tu producto',
                    allowOutsideClick: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });

                const formData = new FormData(this);

                fetch('?c=ProductoController&a=crearProducto', {
                        method: 'POST',
                        body: formData
                    })
                    .then(res => {
                        if (!res.ok) throw new Error('Respuesta del servidor no es OK');
                        return res.json();
                    })
                    .then(data => {
                        if (data.status === 'success') {
                            Swal.fire({
                                icon: 'success',
                                title: '¡Producto Registrado!',
                                text: data.message,
                                confirmButtonColor: '#1a237e'
                            }).then(() => {
                                location.reload();
                            });
                        } else {
                            Swal.fire('Error', data.message, 'error');
                        }
                    })
                    .catch(error => {
                        console.error('Error detallado:', error);
                        Swal.fire('Error', 'Hubo un problema al procesar la respuesta del servidor', 'error');
                    });
            });
        }

        // --- 3. LÓGICA PARA CARGAR DATOS EN MODAL DE EDICIÓN ---
        // Usamos delegación de eventos o nos aseguramos que estén dentro del DOMContentLoaded
        document.querySelectorAll('.btn-editar').forEach(btn => {
            btn.addEventListener('click', function() {
                // Asignar valores desde los atributos data- del botón a los inputs del modal
                document.getElementById('edit_producto_codigo').value = this.dataset.id;
                document.getElementById('edit_producto_nombre').value = this.dataset.nombre;
                document.getElementById('edit_producto_precio').value = this.dataset.precio;
                document.getElementById('edit_producto_stock').value = this.dataset.stock;
                document.getElementById('edit_producto_descripcion').value = this.dataset.desc;
                document.getElementById('edit_imagen_actual').value = this.dataset.img;

                // Cargar la categoría correcta en el select
                const selectCat = document.querySelector('#edit_categoria_codigo');
                selectCat.value = this.dataset.cat;

                // IMPORTANTE: Refrescar Materialize para que los labels suban y el select se actualice
                M.updateTextFields();
                M.FormSelect.init(selectCat);
            });
        });

        // --- 4. LÓGICA PARA ENVIAR ACTUALIZACIÓN (FORMULARIO EDITAR) ---
        const formEditar = document.getElementById('formEditarProducto');
        if (formEditar) {
            formEditar.addEventListener('submit', function(e) {
                e.preventDefault();

                Swal.fire({
                    title: 'Actualizando...',
                    text: 'Guardando cambios del producto',
                    allowOutsideClick: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });

                const formData = new FormData(this);

                fetch('?c=ProductoController&a=editarProducto', {
                        method: 'POST',
                        body: formData
                    })
                    .then(res => {
                        // Verificación extra para evitar errores de JSON malformado
                        if (!res.ok) throw new Error('Error en la comunicación con el servidor');
                        return res.json();
                    })
                    .then(data => {
                        if (data.status === 'success') {
                            Swal.fire({
                                icon: 'success',
                                title: '¡Éxito!',
                                text: data.message,
                                confirmButtonColor: '#e65100'
                            }).then(() => {
                                location.reload();
                            });
                        } else {
                            Swal.fire('Error', data.message, 'error');
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        Swal.fire('Error', 'El servidor devolvió una respuesta no válida', 'error');
                    });
            });
        }

        // --- 5. LÓGICA PARA ELIMINAR PRODUCTO ---
        document.querySelectorAll('.btn-eliminar').forEach(btn => {
            btn.addEventListener('click', function() {
                const id = this.dataset.id;
                const nombre = this.dataset.nombre;

                Swal.fire({
                    title: `¿Eliminar ${nombre}?`,
                    text: "Esta acción no se puede deshacer",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: 'Sí, eliminar',
                    cancelButtonText: 'Cancelar'
                }).then((result) => {
                    if (result.isConfirmed) {
                        fetch(`?c=ProductoController&a=eliminarProducto&id=${id}`)
                            .then(r => r.json())
                            .then(data => {
                                if (data.status === 'success') {
                                    location.reload();
                                } else {
                                    Swal.fire('Error', 'No se pudo eliminar el producto', 'error');
                                }
                            })
                            .catch(err => {
                                Swal.fire('Error', 'Error de conexión', 'error');
                            });
                    }
                });
            });
        });

        // --- LÓGICA PARA ELIMINAR PRODUCTO ---
        document.querySelectorAll('.btn-eliminar').forEach(btn => {
            btn.addEventListener('click', function() {
                const id = this.dataset.id;
                const nombre = this.dataset.nombre;

                Swal.fire({
                    title: `¿Eliminar ${nombre}?`,
                    text: "Esta acción no se puede deshacer",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: 'Sí, eliminar',
                    cancelButtonText: 'Cancelar'
                }).then((result) => {
                    if (result.isConfirmed) {
                        // Mostramos un cargando mientras el servidor responde
                        Swal.fire({
                            title: 'Eliminando...',
                            allowOutsideClick: false,
                            didOpen: () => {
                                Swal.showLoading();
                            }
                        });

                        fetch(`?c=ProductoController&a=eliminarProducto&id=${id}`)
                            .then(r => {
                                if (!r.ok) throw new Error('Error en el servidor');
                                return r.json();
                            })
                            .then(data => {
                                if (data.status === 'success') {
                                    // AQUÍ: Mostramos la alerta de éxito ANTES de recargar
                                    Swal.fire({
                                        icon: 'success',
                                        title: '¡Eliminado!',
                                        text: data.message,
                                        confirmButtonColor: '#1a237e'
                                    }).then(() => {
                                        location.reload(); // Recarga solo después de darle OK a la alerta
                                    });
                                } else {
                                    Swal.fire('Error', data.message, 'error');
                                }
                            })
                            .catch(err => {
                                console.error(err);
                                Swal.fire('Error', 'Hubo un problema de comunicación con el servidor', 'error');
                            });
                    }
                });
            });
        });

    }); // Fin de DOMContentLoaded
</script>

<style>
    /* Estilos de la marca */
    .card-product-action {
        min-height: 380px !important;
        transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
    }

    .card-product-action:hover {
        box-shadow: 0 14px 28px rgba(0, 0, 0, 0.1), 0 10px 10px rgba(0, 0, 0, 0.08) !important;
    }

    /* Personalización del Modal */
    .modal .modal-content {
        padding: 30px;
    }

    .input-field .prefix {
        color: #1a237e;
    }

    /* Estilo del botón principal */
    .shadow-demo {
        box-shadow: 0 4px 15px rgba(26, 35, 126, 0.3) !important;
    }

    /* Corrige el espacio en blanco del select y alinea el texto */
    .input-field .select-wrapper input.select-dropdown {
        padding-left: 10px !important;
        /* Quita el espacio excesivo a la izquierda */
        margin-left: 0 !important;
    }

    /* Asegura que el label de categoría no se encime */
    .input-field.col .select-wrapper+label {
        top: -26px;
        font-size: 0.8rem;
    }
</style>