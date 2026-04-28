<?php session_start();
    require_once "models/User.php";
    class Registro {
        public function __construct(){}
        // controladores pagina principal
        
        //Página principal
        // index.view.php
        public function index(){
            if ($_SERVER['REQUEST_METHOD'] == 'GET'){
                require_once "views/business/header.view.php";
                require_once "views/business/registro.view.php"; 
                require_once "views/business/footer.view.php";  
            }
            if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                try {

                    $userTerms = isset($_POST['userTerms']) ? 1 : 0;

                    $user = new User(
                        $_POST['rolCode'],
                        // $_POST['userCode'],
                        $_POST['userName'],
                        $_POST['userLastName'],
                        $_POST['userEmail'],
                        $_POST['userPass'],
                        $_POST['userStatus'] ?? 1,
                        // $_POST['userTerms']
                        $userTerms
                    );
                    
                    $user->registrarUsuario();

                    // Creamos el mensaje de éxito
                    $_SESSION['alerta'] = [
                        'type'  => 'success',
                        'title' => '¡Registro Exitoso!',
                        'text'  => 'Ya puedes iniciar sesión en Mercaplaza.'
                    ];

                    header("Location: ?c=Login");
                    exit(); // Siempre usa exit después de un header Location

                } catch (Exception $e) {
                    // En caso de error (ej: correo duplicado)
                    $_SESSION['alerta'] = [
                        'type'  => 'error',
                        'title' => 'Error al registrar',
                        'text'  => 'El correo ya existe o los datos son inválidos.'
                    ];
                    header("Location: ?c=Registro");
                    exit();
                }
            }            
        }

        public function terminosYcondiciones(){
            if ($_SERVER['REQUEST_METHOD'] == 'GET') {

                require_once "views/business/terminosYcondiciones.php";

            }            
        }

    }
?>