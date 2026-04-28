<?php 
session_start();
require_once "models/User.php";

class Login {
    public function __construct(){}        

    public function index(){
        if ($_SERVER['REQUEST_METHOD'] == 'GET') {
            require_once "views/business/header.view.php";
            require_once "views/business/iniciar_sesion.view.php";
            require_once "views/business/footer.view.php";
        }

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            // 1. Intentamos la autenticación
            $user = new User($_POST['email'], $_POST['pass']);
            $auth = $user->login();                

            if ($auth) {
                // 2. Extraemos el estado y el rol del objeto devuelto por el modelo
                $status = $auth->getUserStatus();
                $rol = $auth->getRolCode();

                if ($status == 1) {
                    // --- GESTIÓN DE SESIÓN (CAMBIOS CRÍTICOS AQUÍ) ---

                    $_SESSION['rol'] = $rol;
                    $_SESSION['session'] = ($rol == 1) ? "Vendedor" : "Comprador";
                    
                    // Serializamos el objeto para tener acceso a todos los métodos del User en la sesión
                    $_SESSION['profile'] = serialize($auth);

                    /** * CAMBIO 1: ACTIVACIÓN DEL CÓDIGO DE USUARIO
                     * Es obligatorio tener el 'usuario_codigo' en la sesión.
                     * Sin esto, cuando intentes registrar tu empresa, el sistema no sabrá 
                     * a qué ID de usuario aplicar el UPDATE en la base de datos.
                     **/
                    $_SESSION['usuario_codigo'] = $auth->getUserCode(); 

                    /** * CAMBIO 2: CARGA DE LA EMPRESA DESDE LA DB
                     * Aquí es donde se soluciona que los datos "no desaparezcan".
                     * Al re-entrar, el modelo User->login() debe haber consultado el 
                     * campo 'empresa_codigo' de la tabla 'usuarios'. 
                     * Si ese campo en la DB tiene un número, se cargará aquí.
                     **/
                    $_SESSION['empresa_codigo'] = $auth->getEmpresaCodigo(); 

                    // Mensaje de éxito
                    $_SESSION['alerta'] = [
                        'type'  => 'success',
                        'title' => '¡Bienvenido!',
                        'text'  => 'Sesión iniciada correctamente. Cargando tus datos...'
                    ];

                    header("Location: ?c=Dashboard");
                    exit();

                } else {
                    // Caso: Usuario Inactivo
                    $_SESSION['alerta'] = [
                        'type'  => 'warning',
                        'title' => 'Cuenta Inactiva',
                        'text'  => 'Tu usuario está registrado pero no tienes permiso de acceso.'
                    ];
                    header("Location: ?c=Login");
                    exit();
                }
            } else {                    
                // Caso: Credenciales incorrectas
                $_SESSION['alerta'] = [
                    'type'  => 'error',
                    'title' => 'Error de Autenticación',
                    'text'  => 'El correo o la contraseña son incorrectos.'
                ];
                header("Location: ?c=Login");
                exit();
            }
        }
    }
}