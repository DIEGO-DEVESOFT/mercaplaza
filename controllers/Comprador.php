<?php session_start();
require_once "models/Empresa.php";
class Comprador
{
   public function __construct() {}
   // controladores pagina principal

   //Página principal
   // index.view.php
   public function explorarPlazas()
   {
      if ($_SERVER['REQUEST_METHOD'] == 'GET') {
         require_once "views/roles/comprador/header.view.php";
         require_once "views/modules/explorarPlazas/explorarPlazas.view.php";
         require_once "views/roles/comprador/footer.view.php";
      }
      // if ($_SERVER['REQUEST_METHOD'] == 'POST') {
      //     $categorias = new Categoria(
      //         $_POST['categoria_codigo'],
      //         $_POST['usuario_codigo'],
      //         $_POST['nombre_categoria']
      //     );
      //     $categorias->registrarCategoria();
      //     header("Location: ?c=Categorias&a=consultarCategoria");
      // }            
   }

   public function listaDePrecios()
   {
      if ($_SERVER['REQUEST_METHOD'] == 'GET') {
         require_once "views/roles/comprador/header.view.php";
         require_once "views/modules/listaDePrecios/listaDePrecios.view.php";
         require_once "views/roles/comprador/footer.view.php";
      }
      // if ($_SERVER['REQUEST_METHOD'] == 'POST') {
      //     $categorias = new Categoria(
      //         $_POST['categoria_codigo'],
      //         $_POST['usuario_codigo'],
      //         $_POST['nombre_categoria']
      //     );
      //     $categorias->registrarCategoria();
      //     header("Location: ?c=Categorias&a=consultarCategoria");
      // }            
   }

   public function misCompras()
   {
      if ($_SERVER['REQUEST_METHOD'] == 'GET') {
         require_once "views/roles/comprador/header.view.php";
         require_once "views/modules/misCompras/misCompras.view.php";
         require_once "views/roles/comprador/footer.view.php";
      }
      // if ($_SERVER['REQUEST_METHOD'] == 'POST') {
      //     $categorias = new Categoria(
      //         $_POST['categoria_codigo'],
      //         $_POST['usuario_codigo'],
      //         $_POST['nombre_categoria']
      //     );
      //     $categorias->registrarCategoria();
      //     header("Location: ?c=Categorias&a=consultarCategoria");
      // }            
   }

   // public static function ctrMostrarPlazas()
   // {
   //    // Aquí podrías agregar validaciones de sesión si es necesario
   //    // para asegurarte de que quien consulta tenga el rol_codigo = 2 (Comprador)

   //    $respuesta = Empresa::mdlObtenerEmpresasActivas();
   //    return $respuesta;
   // }
   public static function ctrMostrarPlazas()
{
    // Obtenemos el nombre del día en español (exactamente como está en tu DB: Lunes, Martes...)
    $dias = array("Domingo", "Lunes", "Martes", "Miércoles", "Jueves", "Viernes", "Sábado");
    $nombreDiaActual = $dias[date("w")];

    // Solicitamos al modelo las empresas junto con su horario de HOY
    $respuesta = Empresa::mdlMostrarEmpresasConHorario($nombreDiaActual);
    
    return $respuesta;
}
}
