<?php
session_start();
require_once "models/User.php";
require_once "models/Empresa.php"; 
require_once "models/Producto.php";
require_once "models/Categoria.php"; 
require_once "models/Venta.php";

class Vendedor
{
   private $Producto;
   public function __construct() {}

   public function index()
   {
      header("Location: ?c=Dashboard");
   }

   public function miPlaza()
   {
      if ($_SERVER['REQUEST_METHOD'] == 'GET') {
         // Verificamos si ya tiene empresa para cargar sus datos si es necesario
         require_once "views/roles/vendedor/header.view.php";
         require_once "views/modules/miPlaza/miplaza.view.php";
         require_once "views/roles/vendedor/footer.view.php";
      }
   }

   // --- NUEVO MÉTODO PARA PROCESAR EL MODAL ---
   public function registrarMiEmpresa()
   {
      if ($_SERVER['REQUEST_METHOD'] == 'POST') {
         require_once "models/Empresa.php";

         $empresaModel = new Empresa();

         // [NUEVO] Capturamos el ID del usuario de la sesión actual
         $usuario_codigo = $_SESSION['usuario_codigo'];

         // [NUEVO] Llamamos al modelo pasando los 4 datos de la empresa + el ID del usuario
         // Esta función ahora se encarga de insertar la empresa Y actualizar al usuario
         $idNuevaEmpresa = $empresaModel->registrarEmpresa(
            $_POST['emp_nit'],
            $_POST['emp_nombre'],
            $_POST['emp_direccion'],
            $_POST['emp_telefono'],
            $usuario_codigo // <--- Parámetro vital para el vínculo persistente
         );

         if ($idNuevaEmpresa) {
            // [NUEVO] Actualizamos la sesión con el nuevo ID para uso inmediato
            $_SESSION['empresa_codigo'] = $idNuevaEmpresa;

            // Configuración de alerta de éxito
            $_SESSION['alerta'] = [
               'type'  => 'success',
               'title' => '¡Registro Exitoso!',
               'text'  => 'Tu local ha sido creado y vinculado permanentemente.'
            ];
         } else {
            // Manejo de error si el NIT ya existe o falla la DB
            $_SESSION['alerta'] = [
               'type'  => 'error',
               'title' => 'Error de Registro',
               'text'  => 'No se pudo crear la empresa. Es posible que el NIT ya esté registrado.'
            ];
         }

         // Redireccionamos para refrescar la vista y cargar los datos desde la DB
         header("Location: ?c=Vendedor&a=miPlaza");
         exit();
      }
   }

   public function editarMiEmpresa()
   {
      if ($_SERVER['REQUEST_METHOD'] == 'POST') {
         // Debug: Si sigue sin funcionar, descomenta la siguiente línea para ver qué llega:
         // print_r($_POST); die();

         if (empty($_POST['emp_codigo'])) {
            // Manejar error de ID faltante
            header("Location: ?c=Vendedor&a=miPlaza");
            exit();
         }

         require_once "models/Empresa.php";
         $empresaModel = new Empresa();

         $exito = $empresaModel->actualizarEmpresa(
            $_POST['emp_codigo'], // Este es el valor de id="edit_codigo"
            $_POST['emp_nit'],
            $_POST['emp_nombre'],
            $_POST['emp_direccion'],
            $_POST['emp_telefono']
         );

         if ($exito) {
            $_SESSION['alerta'] = [
               'type' => 'success',
               'title' => '¡Actualizado!',
               'text' => 'Los datos de tu negocio se han actualizado correctamente.'
            ];
         } else {
            $_SESSION['alerta'] = [
               'type' => 'error',
               'title' => 'Error',
               'text' => 'No se pudieron guardar los cambios en la base de datos.'
            ];
         }

         header("Location: ?c=Vendedor&a=miPlaza");
         exit();
      }
   }

   public function misProductos()
   {
      if ($_SERVER['REQUEST_METHOD'] == 'GET') {
         require_once "views/roles/vendedor/header.view.php";
         require_once "views/modules/misProductos/misproductos.view.php";
         require_once "views/roles/vendedor/footer.view.php";
      }
   }

   public function misVentas()
   {
      if ($_SERVER['REQUEST_METHOD'] == 'GET') {
         require_once "views/roles/vendedor/header.view.php";
         require_once "views/modules/misVentas/misventas.view.php";
         require_once "views/roles/vendedor/footer.view.php";
      }
   }

   public function historialDeVentas()
   {
      if ($_SERVER['REQUEST_METHOD'] == 'GET') {
         // 1. Instanciamos el modelo Venta
         
         $ventaModel = new Venta();

         // 2. Obtenemos las ventas filtradas por la empresa de la sesión
         $empresa_id = $_SESSION['empresa_codigo'];
         $ventas = $ventaModel->listarVentasPorEmpresa($empresa_id);

         // 3. Cargamos las vistas (La variable $ventas estará disponible en la vista)
         require_once "views/roles/vendedor/header.view.php";
         require_once "views/modules/historialDeVentas/historialDeVentas.view.php";
         require_once "views/roles/vendedor/footer.view.php";
      }
   }

   public function reportesAvanzados()
   {
      if ($_SERVER['REQUEST_METHOD'] == 'GET') {
         require_once "views/roles/vendedor/header.view.php";
         require_once "views/modules/reportesAvanzados/reportesAvanzados.view.php";
         require_once "views/roles/vendedor/footer.view.php";
      }
   }

   public function devoluciones()
   {
      if ($_SERVER['REQUEST_METHOD'] == 'GET') {
         require_once "views/roles/vendedor/header.view.php";
         require_once "views/modules/devoluciones/devoluciones.view.php";
         require_once "views/roles/vendedor/footer.view.php";
      }
   }

   public function ajustarHorarios()
   {
      if (!isset($_SESSION['empresa_codigo'])) return;

      $empresa_id = $_SESSION['empresa_codigo'];
      $model = new Empresa();

      if (isset($_POST['dias'])) {
         foreach ($_POST['dias'] as $dia => $datos) {
            $estado = isset($datos['estado']) ? 1 : 0;
            $model->guardarHorario($empresa_id, $dia, $datos['apertura'], $datos['cierre'], $estado);
         }
         // Redirigimos pasando un parámetro de éxito
         header("Location: ?c=Vendedor&a=miPlaza&msg=horarios_ok");
      }
   }

   // [NUEVO] Agrega este método modificado en tu controlador
   public function subirLogo()
   {
      if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_FILES['logo_empresa'])) {
         require_once "models/Empresa.php";
         $empresaModel = new Empresa();

         $empresa_codigo = $_POST['empresa_codigo'];
         $archivo = $_FILES['logo_empresa'];

         // [NUEVO] 1. OBTENER EL NOMBRE DEL LOGO ANTERIOR
         // Antes de hacer nada, consultamos el modelo para saber cuál es el logo actual.
         $anterior_logo = $empresaModel->obtenerNombreLogo($empresa_codigo);

         // Validaciones de seguridad (Senior Vibe)
         $permitidos = ['image/jpeg', 'image/png', 'image/webp'];
         $limite_kb = 2048; // 2MB

         if (in_array($archivo['type'], $permitidos) && $archivo['size'] <= $limite_kb * 1024) {

            // Generar un nombre único para la nueva imagen
            $extension = pathinfo($archivo['name'], PATHINFO_EXTENSION);
            $nombre_img = "logo_" . $empresa_codigo . "_" . time() . "." . $extension;

            // Ruta física donde se guardará
            $ruta_destino = "assets/img/logos/" . $nombre_img;

            // Mover el archivo de la memoria temporal a la carpeta final
            if (move_uploaded_file($archivo['tmp_name'], $ruta_destino)) {

               // Actualizar el nombre en la base de datos
               if ($empresaModel->actualizarLogo($empresa_codigo, $nombre_img)) {

                  // [NUEVO] 2. BORRAR EL ARCHIVO ANTERIOR DEL SERVIDOR
                  // Si la actualización en la base de datos fue exitosa,
                  // procedemos a borrar físicamente la imagen antigua.
                  // Verificamos que no esté vacía y que no sea el logo por defecto.
                  if (!empty($anterior_logo) && $anterior_logo != 'default.png') {
                     $ruta_anterior = "assets/img/logos/" . $anterior_logo;
                     // PHP unlink() borra un archivo del disco
                     if (file_exists($ruta_anterior)) {
                        unlink($ruta_anterior);
                     }
                  }

                  $_SESSION['alerta'] = ['type' => 'success', 'title' => '¡Logo Actualizado!', 'text' => 'Tu nuevo logo se ha guardado y el antiguo ha sido eliminado del servidor.'];
               } else {
                  // Si falla la base de datos, borramos la imagen que acabamos de subir para no dejar basura
                  unlink($ruta_destino);
                  $_SESSION['alerta'] = ['type' => 'error', 'title' => 'Error', 'text' => 'No se pudo actualizar la base de datos. Inténtalo de nuevo.'];
               }
            } else {
               $_SESSION['alerta'] = ['type' => 'error', 'title' => 'Error', 'text' => 'Hubo un problema al subir el archivo.'];
            }
         } else {
            $_SESSION['alerta'] = ['type' => 'warning', 'title' => 'Archivo no válido', 'text' => 'Solo se permiten JPG, PNG o WEBP de máximo 2MB.'];
         }

         header("Location: ?c=Vendedor&a=miPlaza");
         exit();
      }
   }

   public function misAlertas()
   {
      if (session_status() === PHP_SESSION_NONE) session_start();

      // Seguridad: Solo si hay empresa en sesión
      if (!isset($_SESSION['empresa_codigo'])) {
         header("Location: ?c=Login&a=Index");
         exit;
      }

      $empresa_codigo = $_SESSION['empresa_codigo'];
      $model = new Producto();

      // Obtenemos solo los productos de ESTA empresa
      $misProductos = $model->listarPorEmpresa($empresa_codigo);

      // Si necesitas las categorías para algo más
      $catModel = new Categoria();
      $misCategorias = $catModel->listarPorEmpresa($empresa_codigo);

      require_once 'views/vendedor/header.php';
      require_once 'views/vendedor/misAlertas.php'; // Esta es la vista que creamos arriba
      require_once 'views/vendedor/footer.php';
   }

   // Método para generar la plantilla
   public function DescargarPlantilla()
   {
      // 1. Limpiamos cualquier salida previa (como el comentario HTML de tu index)
      if (ob_get_length()) ob_clean();

      $filename = "Plantilla_Productos.csv";

      // Headers para descarga profesional
      header('Content-Type: text/csv; charset=utf-8');
      header('Content-Disposition: attachment; filename=' . $filename);
      header('Pragma: no-cache');
      header('Expires: 0');

      $output = fopen('php://output', 'w');

      // BOM para que Excel reconozca tildes y UTF-8
      fputs($output, "\xEF\xBB\xBF");

      // USAMOS PUNTO Y COMA (;) para que Excel en español lo separe en columnas automáticamente
      $delimiter = ";";

      // Cabeceras
      fputcsv($output, ['Nombre del Producto', 'Descripcion', 'Precio Venta', 'Stock', 'Nombre de Categoria'], $delimiter);

      // Ejemplo (Opcional)
      fputcsv($output, ['Articulo Prueba', 'Botella 330ml', '5000', '100', 'Categoria Prueba'], $delimiter);

      fclose($output);

      // 2. IMPORTANTE: exit para evitar que se siga imprimiendo el resto del HTML del sitio
      exit;
   }

   // Método para procesar la subida
   public function ProcesarImportacion()
   {
      // 1. SEGURIDAD Y VALIDACIÓN
      if (!isset($_SESSION['empresa_codigo'])) {
         header("Location: ?c=Login&a=Index");
         exit;
      }

      if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_FILES['archivo_excel'])) {
         $file = $_FILES['archivo_excel'];
         $tmpName = $file['tmp_name'];

         // Aseguramos que el modelo Producto esté disponible
         if (!$this->Producto) {
            $this->Producto = new Producto();
         }

         $empresa_codigo = $_SESSION['empresa_codigo'];

         // CONTADORES PARA EL REPORTE FINAL
         $registrosExitosos = 0;
         $registrosDuplicados = 0;
         $registrosFallidos = 0;

         try {
            if (($handle = fopen($tmpName, 'r')) !== FALSE) {
               // Manejo de caracteres especiales (BOM UTF-8)
               $bom = fread($handle, 3);
               if ($bom != "\xEF\xBB\xBF") rewind($handle);

               // Detectar separador automáticamente
               $lineaEjemplo = fgets($handle);
               rewind($handle);
               $separador = (strpos($lineaEjemplo, ';') !== FALSE) ? ";" : ",";

               $fila = 0;
               while (($data = fgetcsv($handle, 1000, $separador)) !== FALSE) {
                  $fila++;

                  // Saltamos la fila 1 (encabezados) y validamos que la fila no esté vacía
                  if ($fila == 1 || empty($data[0])) continue;

                  // LIMPIEZA DE DATOS
                  $nombre    = trim($data[0]);
                  $desc      = trim($data[1] ?? '');
                  $precio    = floatval(preg_replace('/[^-0-9.]/', '', str_replace(',', '.', $data[2] ?? 0)));
                  $stock     = intval($data[3] ?? 0);
                  $categoria = trim($data[4] ?? 'General');

                  // LLAMADA AL MODELO (Capturamos el resultado específico)
                  $resultado = $this->Producto->importarProducto($empresa_codigo, $nombre, $desc, $precio, $stock, $categoria);

                  if ($resultado === true) {
                     $registrosExitosos++;
                  } elseif ($resultado === "duplicado") {
                     $registrosDuplicados++;
                  } else {
                     $registrosFallidos++;
                  }
               }
               fclose($handle);
            }
         } catch (Exception $e) {
            error_log("Error en Importación: " . $e->getMessage());
         }

         // --- LÓGICA DE ALERTAS PERSONALIZADAS ---
         if ($registrosExitosos > 0) {
            $msg = "Se cargaron $registrosExitosos productos nuevos.";
            if ($registrosDuplicados > 0) $msg .= " Se omitieron $registrosDuplicados duplicados.";

            $_SESSION['alerta'] = [
               'type' => 'success',
               'title' => '¡Importación Exitosa!',
               'text' => $msg
            ];
         } elseif ($registrosDuplicados > 0 && $registrosExitosos == 0) {
            $_SESSION['alerta'] = [
               'type' => 'info',
               'title' => 'Información ya procesada',
               'text' => "No hay productos nuevos. Los $registrosDuplicados productos del archivo ya existen en tu inventario."
            ];
         } else {
            $_SESSION['alerta'] = [
               'type' => 'error',
               'title' => 'Error de Importación',
               'text' => 'No se pudo procesar ningún registro. Verifique el formato del archivo.'
            ];
         }

         header("Location: ?c=Vendedor&a=misProductos");
         exit;
      }
   }
}
