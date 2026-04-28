<div class="container" style="margin-top: 30px; max-width: 800px;">
    <div class="card z-depth-3" style="border-radius: 15px; overflow: hidden;">
        
        <div class="green darken-3 center-align" style="padding: 20px;">
            <h4 class="white-text" style="font-weight: 700; margin: 0;">FORMULARIO DE REGISTRO</h4>
            <p class="white-text" style="opacity: 0.8;">Gestión de usuarios Mercaplaza</p>
        </div>

        <div class="card-content">
            <form action="" method="POST" autocomplete="off">
                
                <h6 class="green-text text-darken-4" style="font-weight: 700; border-bottom: 1px solid #e0e0e0; padding-bottom: 10px;">
                    <i class="material-icons left">contact_mail</i> Información Personal
                </h6>
                
                <div class="row">
                    <div class="input-field col s12 m6">
                        <i class="material-icons prefix">assignment_ind</i>
                        <select name="rolCode" required>
                            <option value="" disabled selected>Seleccione un Rol</option>
                            <option value="1">Vendedor</option>
                            <option value="2">Comprador</option>
                        </select>
                        <label>Rol de Usuario</label>
                    </div>
<!-- 
                    <div class="input-field col s12 m6">
                        <i class="material-icons prefix">fingerprint</i>
                        <input id="userCode" name="userCode" type="text" pattern="[0-9-]{1,20}" class="validate" required maxlength="20">
                        <label for="userCode">Cédula / Identificación</label>
                    </div> -->
                </div>

                <div class="row">
                    <div class="input-field col s12 m6">
                        <i class="material-icons prefix">person</i>
                        <input id="userName" name="userName" type="text" pattern="[a-zA-ZáéíóúÁÉÍÓÚñÑ ]{1,35}" class="validate" required maxlength="35">
                        <label for="userName">Nombres</label>
                    </div>

                    <div class="input-field col s12 m6">
                        <input id="userLastName" name="userLastName" type="text" pattern="[a-zA-ZáéíóúÁÉÍÓÚñÑ ]{1,35}" class="validate" required maxlength="35">
                        <label for="userLastName">Apellidos</label>
                    </div>
                </div>

                <br>
                <h6 class="green-text text-darken-4" style="font-weight: 700; border-bottom: 1px solid #e0e0e0; padding-bottom: 10px;">
                    <i class="material-icons left">lock</i> Información de la Cuenta
                </h6>

                <div class="row">
                    <div class="input-field col s12">
                        <i class="material-icons prefix">email</i>
                        <input id="userEmail" name="userEmail" type="email" class="validate" required maxlength="70">
                        <label for="userEmail">Correo Electrónico</label>
                    </div>
                </div>
                <style>
                    .password-wrapper {
                        position: relative;
                    }

                    .password-wrapper input {
                        padding-right: 45px !important; /* Espacio para que el texto no tape el ojo */
                        box-sizing: border-box;
                    }

                    .password-wrapper #toggleUserPass {
                        user-select: none; /* Evita que se sombreado azul al dar muchos clics */
                    }
                </style>

                <div class="row">
                    <div class="input-field col s11 m11 password-wrapper">
                        <i class="material-icons prefix">vpn_key</i>
                        <input id="userPass" name="userPass" type="password" class="validate" required maxlength="200">
                        <label for="userPass">Contraseña</label>
                        
                        <i class="material-icons" id="toggleUserPass" style="position: absolute; right: 10px; top: 1rem; cursor: pointer; color: #757575; z-index: 2;">visibility_off</i>
                    </div>
                </div>

                <!-- <div class="row">
                    <div class="input-field col s12 m12">
                        <i class="material-icons prefix">vpn_key</i>
                        <input id="userPass" name="userPass" type="password" class="validate" required maxlength="200">
                        <label for="userPass">Contraseña</label>
                    </div>

                  <div class="input-field col s12 m6">
                        <input id="userPassConfirm" name="userPassConfirm" type="password" class="validate" required maxlength="200">
                        <label for="userPassConfirm">Repetir Contraseña</label>
                    </div> 
                </div> -->

                <div class="row">
                    <div class="input-field col s12">
                        <i class="material-icons prefix">settings_power</i>
                        
                        <!-- Select netamente visual (sin el atributo 'name') -->
                        <select disabled>
                            <option value="1" selected>Activo</option>
                        </select>

                        <!-- Input oculto que sí se enviará al servidor con el valor por defecto -->
                        <input type="hidden" name="userStatus" value="1">
                        <!-- <label>Estado Inicial</label> -->
                    </div>
                </div>

                <div class="row">
                    <div class="input-field col s12">
                        <p>
                            <label>
                                <input type="checkbox" name="userTerms" id="userTerms" value="1" />
                                <span class="black-text">Acepto los 
                                    <a href="?c=Registro&a=terminosYcondiciones" target="_blank">Términos y Condiciones</a>
                                </span>
                            </label>
                        </p>
                    </div>
                </div>

                <div class="center-align" style="margin-top: 30px;">
                    <button type="submit" class="btn-large green darken-3 waves-effect waves-light" style="border-radius: 30px; font-weight: 600; width: 100%; margin-bottom: 10px;">
                        <i class="material-icons left">save</i> Registrarme
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const linkTerminos = document.querySelector('a[href*="terminosYcondiciones"]');
    const formulario = document.querySelector('form');

    // 1. Al hacer clic en el link, guardamos TODOS los datos (incluida pass)
    linkTerminos.addEventListener('click', function() {
        const formData = new FormData(formulario);
        const data = {};
        formData.forEach((value, key) => { data[key] = value; });
        
        localStorage.setItem('temp_registro_data', JSON.stringify(data));
        localStorage.setItem('aceptar_al_volver', 'true');
    });

    // 2. Al cargar la página, verificamos y rellenamos
    const datosGuardados = localStorage.getItem('temp_registro_data');
    const debeAceptar = localStorage.getItem('aceptar_al_volver');

    if (datosGuardados) {
        const data = JSON.parse(datosGuardados);
        
        Object.keys(data).forEach(key => {
            const input = document.getElementsByName(key)[0];
            if (input) { 
                // Ahora rellenará también el campo userPass
                input.value = data[key];
            }
        });

        if (debeAceptar === 'true') {
            document.getElementById('userTerms').checked = true;
        }

        // Limpieza de seguridad
        localStorage.removeItem('temp_registro_data');
        localStorage.removeItem('aceptar_al_volver');
        
        // IMPORTANTE: Esto hace que Materialize sepa que los campos tienen texto 
        // y suba los labels para que no se amontonen con la contraseña
        M.updateTextFields();
    }
});
</script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Inicialización de selectores de Materialize
    var elems = document.querySelectorAll('select');
    M.FormSelect.init(elems);

    // Validación del Checkbox
    const form = document.querySelector('form');
    form.addEventListener('submit', function(e) {
        const checkTerms = document.getElementById('userTerms');
        
        if (!checkTerms.checked) {
            e.preventDefault(); // Detiene el envío del formulario
            
            // Alerta estética (SweetAlert2)
            Swal.fire({
                icon: 'warning',
                title: 'Atención',
                text: 'Es obligatorio aceptar los términos y condiciones para el registro.',
                confirmButtonColor: '#2e7d32' // Verde oscuro como tu tema
            });
        }
    });
});
</script>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        var elems = document.querySelectorAll('select');
        var instances = M.FormSelect.init(elems);
    });
</script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const toggleUserPass = document.querySelector('#toggleUserPass');
    const userPassInput = document.querySelector('#userPass');

    if (toggleUserPass && userPassInput) {
        toggleUserPass.addEventListener('click', function () {
            // Cambiar tipo de password a text y viceversa
            const isPassword = userPassInput.getAttribute('type') === 'password';
            userPassInput.setAttribute('type', isPassword ? 'text' : 'password');
            
            // Cambiar el icono visual
            this.textContent = isPassword ? 'visibility' : 'visibility_off';
        });
    }
});
</script>