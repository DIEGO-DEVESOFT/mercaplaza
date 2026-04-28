<?php
// 1. Verificamos si existe la sesión de empresa
$datosEmpresa = null;

if (!empty($_SESSION['empresa_codigo'])) {
    try {
        // Usamos la conexión que ya tienes en tu sistema
        $db = Database::connection();

        // Consultamos los datos de la empresa vinculada al usuario
        $sql = "SELECT * FROM empresas WHERE empresa_codigo = :codigo";
        $stmt = $db->prepare($sql);
        $stmt->bindValue(':codigo', $_SESSION['empresa_codigo']);
        $stmt->execute();

        $datosEmpresa = $stmt->fetch(PDO::FETCH_ASSOC);
    } catch (Exception $e) {
        // Si hay error, lo silenciamos o lo mostramos para debug
        // echo "Error: " . $e->getMessage();
    }
}

$horariosRegistrados = [];
if (!empty($_SESSION['empresa_codigo'])) {
    try {
        $empMod = new Empresa();
        $horariosRegistrados = $empMod->obtenerHorarios($_SESSION['empresa_codigo']);
    } catch (Exception $e) {
        // Manejo de error
    }
}
?>
<div class="container-fluid mt-4">
    <div class="row">
        <div class="col s12">
            <div class="card-panel white" style="border-radius: 12px; display: flex; justify-content: space-between; align-items: center; padding: 10px 25px;">
                <h5 style="margin: 0; font-weight: 700; color: #37474f;">
                    <i class="material-icons left deep-orange-text">storefront</i> Gestión de Mi Plaza
                </h5>
                <div class="hide-on-small-only">
                    <a href="?c=Vendedor&a=Index" class="btn-flat waves-effect blue-grey lighten-5" style="border-radius: 20px; text-transform: none; font-weight: 600;">
                        <i class="material-icons left">dashboard</i> Inicio
                    </a>
                </div>
            </div>
        </div>

        <div class="col s12" style="margin-bottom: 20px;">
            <a href="#" class="btn-large waves-effect waves-light deep-orange darken-3" style="width: 100%; border-radius: 12px; font-weight: 700; letter-spacing: 1px;">
                <i class="material-icons left">add_circle</i> MI NEGOCIO
            </a>
        </div>

        <div class="col s12 m6 l4">
            <div class="card border-radius-10">
                <div class="card-content center-align">
                    <div class="icon-area circle amber lighten-5" style="display: inline-block; padding: 15px;">
                        <i class="material-icons medium amber-text text-darken-3">edit_note</i>
                    </div>
                    <h6 class="card-title-vendedor">Información Básica</h6>
                    <p class="grey-text">Actualiza el nombre, descripción y datos de contacto de tu local.</p>
                </div>
                <div class="card-action">
                    <?php if (isset($datosEmpresa) && $datosEmpresa): ?>
                        <a href="javascript:void(0);"
                            onclick="Swal.fire({
                            icon: 'info',
                            title: '¡Aviso!',
                            text: 'Esta acción ya se realizó. Por favor sigue modificando desde la tabla de Detalles.',
                            confirmButtonColor: '#ff8f00',
                            confirmButtonText: 'Entendido'
                        });"
                            class="btn-block btn waves-effect waves-light amber darken-3" style="width: 100%; border-radius: 8px;">
                            <i class="material-icons left">domain_add</i> Crear Empresa
                        </a>
                    <?php else: ?>
                        <a href="#modalEmpresa" class="btn-block btn waves-effect waves-light amber darken-3 modal-trigger" style="width: 100%; border-radius: 8px;">
                            <i class="material-icons left">domain_add</i> Crear Empresa
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div class="col s12 m6 l4">
            <div class="card border-radius-10">
                <div class="card-content center-align">
                    <div class="icon-area circle light-blue lighten-5" style="display: inline-block; padding: 15px;">
                        <i class="material-icons medium light-blue-text text-darken-3">schedule</i>
                    </div>
                    <h6 class="card-title-vendedor">Horarios de Atención</h6>
                    <p class="grey-text">Define tus horas de apertura, cierre y días de descanso semanal.</p>
                </div>
                <div class="card-action">
                    <a href="javascript:void(0);"
                        onclick="var instance = M.Modal.getInstance(document.getElementById('modalHorarios')); if(!instance){ instance = M.Modal.init(document.getElementById('modalHorarios')); } instance.open();"
                        class="btn-block btn waves-effect waves-light light-blue darken-3"
                        style="width: 100%; border-radius: 8px;">
                        <i class="material-icons left">more_time</i> Ajustar Horas
                    </a>
                </div>
            </div>
        </div>

        <div class="col s12 m6 l4">
            <div class="card border-radius-10">
                <div class="card-content center-align">
                    <div class="icon-area circle purple lighten-5" style="display: inline-block; padding: 15px;">
                        <i class="material-icons medium purple-text text-darken-3">add_photo_alternate</i>
                    </div>
                    <h6 class="card-title-vendedor">Imagen y Banners</h6>
                    <p class="grey-text">Sube el logo de tu negocio.</p>
                </div>
                <div class="card-action">
                    <?php if (isset($datosEmpresa) && $datosEmpresa): ?>
                        <a href="#modalLogo" class="btn-block btn waves-effect waves-light purple darken-3 modal-trigger" style="width: 100%; border-radius: 8px;">
                            <i class="material-icons left">photo_library</i> Gestionar Multimedia
                        </a>
                    <?php else: ?>
                        <a href="javascript:void(0);" onclick="M.toast({html: 'Primero debes registrar tu empresa', classes: 'red rounded'})" class="btn-block btn waves-effect waves-light grey" style="width: 100%; border-radius: 8px;">
                            <i class="material-icons left">photo_library</i> Gestionar Multimedia
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div class="col s12" style="margin-top: 30px;">
            <div class="card border-radius-10">
                <div class="card-content">
                    <span class="card-title" style="font-weight: 700; color: #37474f;">
                        <i class="material-icons left green-text">verified_user</i> Detalles de tu Negocio Registrado
                    </span>

                    <?php if (isset($datosEmpresa) && $datosEmpresa): ?>
                        <table class="highlight responsive-table" style="margin-top: 20px;">
                            <thead>
                                <tr class="grey lighten-4">
                                    <th>Logo</th>
                                    <th>Nombre del Local</th>
                                    <th>NIT / Identificación</th>
                                    <th>Dirección</th>
                                    <th>Teléfono</th>
                                    <th>Estado</th>
                                    <th class="center-align">Acción</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>
                                        <?php
                                        // Verificamos si tiene logo, si no, mostramos uno por defecto
                                        $imgSrc = !empty($datosEmpresa['empresa_logo']) ? $datosEmpresa['empresa_logo'] : 'default.png';
                                        ?>
                                        <img src="assets/img/logos/<?php echo $imgSrc; ?>" alt="" class="circle responsive-img" style="width: 50px; height: 50px; object-fit: cover; border: 2px solid #ddd;">
                                    </td>
                                    <td><?php echo $datosEmpresa['empresa_nombre']; ?></td>
                                    <td><strong><?php echo $datosEmpresa['empresa_nit']; ?></strong></td>
                                    <td><?php echo $datosEmpresa['empresa_direccion']; ?></td>
                                    <td><?php echo $datosEmpresa['empresa_telefono']; ?></td>
                                    <td>
                                        <span class="badge <?php echo $datosEmpresa['empresa_estado'] == 1 ? 'green white-text' : 'red white-text'; ?>" style="border-radius: 5px; float: none;">
                                            <?php echo $datosEmpresa['empresa_estado'] == 1 ? 'Activo' : 'Inactivo'; ?>
                                        </span>
                                    </td>
                                    <td class="center-align">
                                        <a href="#modalEmpresaEditar"
                                            class="btn-floating waves-effect waves-light blue darken-2 modal-trigger btn-editar-empresa"
                                            data-codigo="<?php echo $datosEmpresa['empresa_codigo']; ?>"
                                            data-nit="<?php echo $datosEmpresa['empresa_nit']; ?>"
                                            data-nombre="<?php echo $datosEmpresa['empresa_nombre']; ?>"
                                            data-direccion="<?php echo $datosEmpresa['empresa_direccion']; ?>"
                                            data-telefono="<?php echo $datosEmpresa['empresa_telefono']; ?>">
                                            <i class="material-icons">edit</i>
                                        </a>
                                    </td>
                                </tr>
                            </tbody>
                        </table>

                        <div class="divider" style="margin: 30px 0;"></div>

                        <span class="card-title" style="font-weight: 700; color: #37474f;">
                            <i class="material-icons left light-blue-text text-darken-3">schedule</i> Horarios de Atención Actuales
                        </span>

                        <?php if (isset($horariosRegistrados) && !empty($horariosRegistrados)): ?>
                            <table class="highlight responsive-table" style="margin-top: 20px;">
                                <thead>
                                    <tr class="grey lighten-4">
                                        <th>Día</th>
                                        <th>Estado</th>
                                        <th>Apertura</th>
                                        <th>Cierre</th>
                                        <th class="center-align">Acción</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($horariosRegistrados as $h): ?>
                                        <tr>
                                            <td><strong><?php echo $h['dia_semana']; ?></strong></td>
                                            <td>
                                                <?php if ($h['estado'] == 1): ?>
                                                    <span class="badge green white-text" style="border-radius: 5px; float: none;">Abierto</span>
                                                <?php else: ?>
                                                    <span class="badge grey lighten-2 grey-text text-darken-2" style="border-radius: 5px; float: none;">Cerrado</span>
                                                <?php endif; ?>
                                            </td>
                                            <td><?php echo ($h['estado'] == 1) ? date("g:i A", strtotime($h['hora_apertura'])) : '---'; ?></td>
                                            <td><?php echo ($h['estado'] == 1) ? date("g:i A", strtotime($h['hora_cierre'])) : '---'; ?></td>
                                            <td class="center-align">
                                                <a href="javascript:void(0);"
                                                    onclick="var instance = M.Modal.getInstance(document.getElementById('modalHorarios')); instance.open();"
                                                    class="btn-floating btn-small waves-effect waves-light light-blue darken-3">
                                                    <i class="material-icons">edit</i>
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        <?php else: ?>
                            <div class="center-align grey-text" style="padding: 20px;">
                                <p><i class="material-icons">info_outline</i> Aún no has definido tus horarios de atención.</p>
                            </div>
                        <?php endif; ?>
                    <?php else: ?>
                        <div class="center-align grey-text" style="padding: 40px;">
                            <i class="material-icons large">store_mall_directory</i>
                            <p>Aún no has registrado la información de tu local.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<div id="modalEmpresa" class="modal modal-fixed-footer">
    <form action="?c=Vendedor&a=registrarMiEmpresa" method="POST">
        <div class="modal-content">
            <h4><i class="material-icons left">store</i> Configura tu Local</h4>
            <p>Para empezar a vender en Mercaplaza, primero debes registrar la información de tu negocio.</p>
            <div class="row">
                <div class="input-field col s12 m6">
                    <input type="text" name="emp_nombre" id="emp_nombre" required>
                    <label for="emp_nombre">Nombre del Negocio</label>
                </div>
                <div class="input-field col s12 m6">
                    <input type="text" name="emp_nit" id="emp_nit" required>
                    <label for="emp_nit">NIT / Identificación</label>
                </div>
                <div class="input-field col s12">
                    <input type="text" name="emp_direccion" id="emp_direccion" required>
                    <label for="emp_direccion">Dirección Física</label>
                </div>
                <div class="input-field col s12">
                    <input type="text" name="emp_telefono" id="emp_telefono" required>
                    <label for="emp_telefono">Teléfono de Contacto</label>
                </div>
            </div>
        </div>
        <div class="modal-footer">
            <button type="submit" class="btn green darken-3 waves-effect waves-light">
                Guardar y Empezar
            </button>
        </div>
    </form>
</div>

<div id="modalEmpresaEditar" class="modal modal-fixed-footer">
    <form action="?c=Vendedor&a=editarMiEmpresa" method="POST">
        <div class="modal-content">
            <h4><i class="material-icons left blue-text">edit</i> Editar Datos de tu Local</h4>
            <p>Actualiza la información de tu negocio. Estos datos serán visibles para tus clientes.</p>

            <input type="hidden" name="emp_codigo" id="edit_codigo">

            <div class="row">
                <div class="input-field col s12 m6">
                    <input type="text" name="emp_nombre" id="edit_nombre" required class="validate">
                    <label for="edit_nombre">Nombre del Negocio</label>
                </div>

                <div class="input-field col s12 m6">
                    <input type="text" name="emp_nit" id="edit_nit" required class="validate">
                    <label for="edit_nit">NIT / Identificación</label>
                </div>

                <div class="input-field col s12">
                    <input type="text" name="emp_direccion" id="edit_direccion" required class="validate">
                    <label for="edit_direccion">Dirección Física</label>
                </div>
                <div class="input-field col s12">
                    <input type="text" name="emp_telefono" id="edit_telefono" required class="validate">
                    <label for="edit_telefono">Teléfono de Contacto</label>
                </div>
            </div>
        </div>
        <div class="modal-footer">
            <a href="#!" class="modal-close waves-effect waves-red btn-flat">Cancelar</a>
            <button type="submit" class="btn blue darken-3 waves-effect waves-light">
                Actualizar Cambios
                <i class="material-icons right">save</i>
            </button>
        </div>
    </form>
</div>

<div id="modalHorarios" class="modal modal-fixed-footer" style="width: 70% !important; max-height: 85% !important;">
    <form action="?c=Vendedor&a=ajustarHorarios" method="POST">
        <div class="modal-content">
            <h4><i class="material-icons left light-blue-text text-darken-3">access_time</i> Horarios de Atención</h4>
            <p class="grey-text">Configura los horarios en los que tu local estará abierto al público.</p>

            <table class="highlight responsive-table">
                <thead>
                    <tr>
                        <th>Día de la Semana</th>
                        <th class="center-align">¿Abierto?</th>
                        <th>Hora Apertura</th>
                        <th>Hora Cierre</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $dias_semana = ['Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes', 'Sábado', 'Domingo'];

                    // Indexamos por día para fácil acceso
                    $hIndexados = [];
                    foreach ($horariosRegistrados as $h) {
                        $hIndexados[$h['dia_semana']] = $h;
                    }

                    foreach ($dias_semana as $dia):
                        $info = isset($hIndexados[$dia]) ? $hIndexados[$dia] : null;
                        $checked = (!$info || $info['estado'] == 1) ? 'checked' : '';
                        $h_abre = $info ? $info['hora_apertura'] : '08:00';
                        $h_cierra = $info ? $info['hora_cierre'] : '18:00';
                    ?>
                        <tr>
                            <td><strong><?php echo $dia; ?></strong></td>
                            <td class="center-align">
                                <div class="switch">
                                    <label>
                                        No
                                        <input type="checkbox" name="dias[<?php echo $dia; ?>][estado]" <?php echo $checked; ?>>
                                        <span class="lever"></span>
                                        Si
                                    </label>
                                </div>
                            </td>
                            <td>
                                <input type="time" name="dias[<?php echo $dia; ?>][apertura]" value="<?php echo $h_abre; ?>" class="browser-default" style="border: 1px solid #ddd; border-radius: 4px; padding: 5px;">
                            </td>
                            <td>
                                <input type="time" name="dias[<?php echo $dia; ?>][cierre]" value="<?php echo $h_cierra; ?>" class="browser-default" style="border: 1px solid #ddd; border-radius: 4px; padding: 5px;">
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <div class="modal-footer">
            <a href="#!" class="modal-close waves-effect waves-red btn-flat">Cancelar</a>
            <button type="submit" class="btn light-blue darken-3 waves-effect waves-light" style="border-radius: 8px;">
                Guardar Horarios <i class="material-icons right">save</i>
            </button>
        </div>
    </form>
</div>

<div id="modalLogo" class="modal">
    <form action="?c=Vendedor&a=subirLogo" method="POST" enctype="multipart/form-data">
        <div class="modal-content center-align">
            <h4><i class="material-icons purple-text">image</i> Sube el Logo de tu Local</h4>
            <p class="grey-text">Formatos permitidos: JPG, PNG, WEBP. Tamaño máximo: 2MB.</p>

            <input type="hidden" name="empresa_codigo" value="<?php echo isset($datosEmpresa) ? $datosEmpresa['empresa_codigo'] : ''; ?>">

            <div class="file-field input-field" style="margin-top: 30px;">
                <div class="btn purple darken-3" style="border-radius: 20px;">
                    <span>Buscar Imagen</span>
                    <input type="file" name="logo_empresa" accept="image/png, image/jpeg, image/webp" required>
                </div>
                <div class="file-path-wrapper">
                    <input class="file-path validate" type="text" placeholder="Sube uno o varios archivos">
                </div>
            </div>
        </div>
        <div class="modal-footer">
            <a href="#!" class="modal-close waves-effect waves-red btn-flat">Cancelar</a>
            <button type="submit" class="btn green darken-2 waves-effect waves-light" style="border-radius: 8px;">Subir Logo <i class="material-icons right">cloud_upload</i></button>
        </div>
    </form>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Inicializar todos los modales
        var elems = document.querySelectorAll('.modal');
        var instances = M.Modal.init(elems, {
            opacity: 0.5,
            preventScrolling: true
        });

        // [NUEVO] Lógica para llenar el modal de edición de empresa cuando se hace clic en el botón de la tabla
        const editButtons = document.querySelectorAll('.btn-editar-empresa');
        editButtons.forEach(btn => {
            btn.addEventListener('click', function() {
                document.getElementById('edit_codigo').value = this.dataset.codigo;
                document.getElementById('edit_nombre').value = this.dataset.nombre;
                document.getElementById('edit_nit').value = this.dataset.nit;
                document.getElementById('edit_direccion').value = this.dataset.direccion;
                document.getElementById('edit_telefono').value = this.dataset.telefono;

                // Re-inicializar etiquetas de Materialize para que no se solapen con el texto
                M.updateTextFields();
            });
        });
    });
</script>

<style>
    .btn-block {
        display: flex !important;
        align-items: center;
        justify-content: center;
        text-transform: none;
        font-weight: 600;
        letter-spacing: 0.5px;
    }

    .card {
        min-height: 350px !important;
    }

    /* [NUEVO] Estilo para mejorar legibilidad de las tablas */
    table.highlight tbody tr:hover {
        background-color: rgba(0, 0, 0, 0.02) !important;
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const urlParams = new URLSearchParams(window.location.search);

        if (urlParams.get('msg') === 'horarios_ok') {
            Swal.fire({
                icon: 'success',
                title: '¡Excelente!',
                text: 'Tus horarios de atención han sido actualizados correctamente.',
                confirmButtonColor: '#0288d1',
                timer: 3000,
                timerProgressBar: true
            }).then(() => {
                window.history.replaceState({}, document.title, window.location.pathname + "?c=Vendedor&a=miPlaza");
            });
        }
    });
</script>