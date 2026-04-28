<?php
    class Landing {
        public function __construct(){}
        // controladores pagina principal
        
        //Página principal
        // index.view.php
        public function index(){  
           require_once "views/business/header.view.php";
           require_once "views/business/index.view.php"; 
           require_once "views/business/footer.view.php";          
        }

    }
?>