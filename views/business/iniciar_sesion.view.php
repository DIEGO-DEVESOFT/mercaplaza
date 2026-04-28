<div class="container" style="margin-top: 50px; max-width: 450px;">
    <div class="card z-depth-3" style="border-radius: 15px; overflow: hidden;">
        <div class="green darken-3 center-align" style="padding: 30px 10px;">
            <i class="material-icons white-text large">account_circle</i>
            <h4 class="white-text" style="font-weight: 700; margin: 0;">Bienvenido</h4>
            <p class="white-text" style="opacity: 0.8;">Ingresa para gestionar tus listas</p>
        </div>

        <div class="card-content">
            <form action="" method="POST">
                <div class="row" style="margin-bottom: 0;">
                    
                    <div class="input-field col s12">
                        <i class="material-icons prefix">email</i>
                        <input id="email" name="email" type="email" class="validate" required>
                        <label for="email">Correo Electrónico</label>
                        <span class="helper-text" data-error="Correo no válido" data-success="Correcto"></span>
                    </div>

                    <!-- <div class="input-field col s12" style="margin-top: 20px;">
                        <i class="material-icons prefix">lock</i>
                        <input id="pass" name="pass" type="password" class="validate" required>
                        <label for="pass">Contraseña</label>
                    </div> -->
                    <style>
                        /* Contenedor relativo para que el ojo no flote por cualquier lado */
                        .password-container {
                            position: relative;
                        }

                        /* Posicionamiento exacto del ojito a la derecha */
                        .password-container .eye-icon {
                            position: absolute;
                            right: 10px;
                            top: 1rem;
                            cursor: pointer;
                            color: #757575;
                            z-index: 2; /* Para que siempre esté por encima del input */
                            user-select: none;
                        }

                        /* Ajuste para que el texto largo no se meta debajo del ojo */
                        .password-container input {
                            padding-right: 40px !important;
                            box-sizing: border-box;
                        }
                    </style>
                    <div class="input-field col s11 password-container">
                        <i class="material-icons prefix">lock</i>
                        <input id="pass" name="pass" type="password" class="validate" required="" maxlength="200">
                        <label for="pass">Contraseña</label>
                        
                        <i class="material-icons eye-icon" id="togglePassword">visibility_off</i>
                    </div>

                    <!-- <div class="col s12" style="margin: 10px 0 20px 10px;">
                        <label>
                            <input type="checkbox" class="filled-in" />
                            <span>Recordarme</span>
                        </label>
                    </div> -->

                    <div class="col s12 center-align">
                        <button type="submit" class="btn-large green darken-3 waves-effect waves-light" 
                                style="width: 100%; border-radius: 30px; font-weight: 600; text-transform: none; font-size: 1.2rem;">
                            Iniciar Sesión
                        </button>
                    </div>

                </div>
            </form>
        </div>

        <div class="card-action center-align" style="background: #f9f9f9; border-top: 1px solid #eee;">
            <p style="margin: 0;">
                <span class="grey-text text-darken-1">¿No tienes cuenta?</span> 
                <a href="?c=Registro" class="green-text text-darken-4" style="font-weight: 700; margin-left: 5px;">Regístrate</a>
            </p>
            <!-- <p style="margin-top: 10px;">
                <a href="#!" class="grey-text" style="font-size: 0.85rem;">¿Olvidaste tu contraseña?</a>
            </p> -->
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const togglePassword = document.querySelector('#togglePassword');
    const password = document.querySelector('#pass');

    togglePassword.addEventListener('click', function () {
        // Cambiar el tipo de atributo
        const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
        password.setAttribute('type', type);
        
        // Cambiar el icono
        this.textContent = type === 'password' ? 'visibility_off' : 'visibility';
    });
});
</script>