<?php
require_once "models/Producto.php";
require_once "models/Categoria.php";

class ProductoController
{

    public function __construct()
    {
        // Iniciamos sesión para acceder al empresa_codigo del usuario logueado
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }
    }

    public function productos()
    {
        if (session_status() === PHP_SESSION_NONE) session_start();
        $empresa_codigo = $_SESSION['empresa_codigo'] ?? null;

        $catModel = new Categoria();
        $prodModel = new Producto();

        // Datos para la vista
        $misCategorias = ($empresa_codigo) ? $catModel->listarCategorias($empresa_codigo) : [];
        $misProductos = ($empresa_codigo) ? $prodModel->listarPorEmpresa($empresa_codigo) : [];

        require_once "views/roles/vendedor/header.view.php";
        require_once "views/modules/productos/productos.php";
        require_once "views/roles/vendedor/footer.view.php";
    }

    public function obtenerCategorias()
    {
        if (session_status() === PHP_SESSION_NONE) session_start();
        header('Content-Type: application/json');

        $empresa_codigo = $_SESSION['empresa_codigo'] ?? null;

        if (!$empresa_codigo) {
            echo json_encode([]);
            exit;
        }

        $catModel = new Categoria();
        // Usamos tu método listarCategorias que ya filtra por empresa
        $categorias = $catModel->listarCategorias($empresa_codigo);
        echo json_encode($categorias);
        exit;
    }

    public function crearProducto()
    {

        // Limpiar cualquier salida accidental previa
        if (ob_get_length()) ob_clean();
        header('Content-Type: application/json');

        if (session_status() === PHP_SESSION_NONE) session_start();

        $empresa_codigo = $_SESSION['empresa_codigo'] ?? null;
        if (!$empresa_codigo) {
            echo json_encode(['status' => 'error', 'message' => 'Sesión expirada']);
            exit;
        }

        try {
            $nombreImagen = 'producto_default.png';
            if (isset($_FILES['producto_imagen']) && $_FILES['producto_imagen']['error'] === UPLOAD_ERR_OK) {
                $path = "assets/img/productos/";
                if (!file_exists($path)) mkdir($path, 0777, true);

                $ext = pathinfo($_FILES['producto_imagen']['name'], PATHINFO_EXTENSION);
                $nombreImagen = "prod_" . uniqid() . "." . $ext;
                move_uploaded_file($_FILES['producto_imagen']['tmp_name'], $path . $nombreImagen);
            }

            $data = [
                'empresa_codigo'       => $empresa_codigo,
                'categoria_codigo'     => $_POST['categoria_codigo'] ?? null,
                'producto_nombre'      => trim($_POST['producto_nombre'] ?? ''),
                'producto_descripcion' => trim($_POST['producto_descripcion'] ?? ''),
                'producto_precio'      => $_POST['producto_precio'] ?? 0,
                'producto_stock'       => $_POST['producto_stock'] ?? 0,
                'producto_imagen'      => $nombreImagen
            ];

            $model = new Producto();
            if ($model->registrar($data)) {
                echo json_encode(['status' => 'success', 'message' => 'Producto creado con éxito']);
            } else {
                echo json_encode(['status' => 'error', 'message' => 'Error al guardar en la base de datos']);
            }
        } catch (Exception $e) {
            echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
        }
        // Detenemos la ejecución aquí para que no se cargue ningún footer HTML
        exit;
    }


    /* Método para Editar */
    public function editarProducto()
    {
        // Limpiar cualquier salida previa (espacios en blanco, avisos de PHP, etc.)
        if (ob_get_level()) ob_end_clean();
        ob_start();

        if (session_status() === PHP_SESSION_NONE) session_start();

        // Forzamos el encabezado JSON
        header('Content-Type: application/json; charset=utf-8');

        $res = [];

        try {
            if (!isset($_SESSION['empresa_codigo'])) {
                throw new Exception("Sesión no válida.");
            }

            $empresa_codigo = $_SESSION['empresa_codigo'];
            $id = $_POST['producto_codigo'] ?? null;

            if (!$id) {
                throw new Exception("ID de producto no recibido.");
            }

            $model = new Producto();

            // 1. Imagen por defecto (la actual)
            $nombreImagen = $_POST['imagen_actual'];

            // 2. Gestión de nueva imagen
            if (isset($_FILES['producto_imagen']) && $_FILES['producto_imagen']['error'] === UPLOAD_ERR_OK) {
                $path = "assets/img/productos/";

                // Crear carpeta si no existe
                if (!file_exists($path)) mkdir($path, 0777, true);

                $ext = pathinfo($_FILES['producto_imagen']['name'], PATHINFO_EXTENSION);
                $nombreImagen = "prod_" . uniqid() . "." . $ext;

                if (!move_uploaded_file($_FILES['producto_imagen']['tmp_name'], $path . $nombreImagen)) {
                    throw new Exception("No se pudo subir la nueva imagen.");
                }
            }

            $data = [
                'categoria_codigo'     => $_POST['categoria_codigo'],
                'producto_nombre'      => $_POST['producto_nombre'],
                'producto_descripcion' => $_POST['producto_descripcion'],
                'producto_precio'      => $_POST['producto_precio'],
                'producto_stock'       => $_POST['producto_stock'],
                'producto_imagen'      => $nombreImagen,
                'producto_codigo'      => $id,
                'empresa_codigo'       => $empresa_codigo
            ];

            if ($model->actualizar($data)) {
                $res = ['status' => 'success', 'message' => 'Producto actualizado correctamente'];
            } else {
                throw new Exception("El modelo no pudo actualizar los datos.");
            }
        } catch (Exception $e) {
            $res = ['status' => 'error', 'message' => $e->getMessage()];
        }

        // Limpiamos el búfer por si hubo algún echo accidental en el modelo
        ob_end_clean();
        echo json_encode($res);
        exit; // Terminamos la ejecución aquí para evitar fugas de datos
    }

    /* Método para Eliminar */
    public function eliminarProducto()
    {
        // 1. Limpiamos cualquier salida previa (espacios, warnings, etc.)
        if (ob_get_level()) ob_end_clean();
        ob_start();

        if (session_status() === PHP_SESSION_NONE) session_start();
        header('Content-Type: application/json');

        $res = [];

        try {
            // Obtenemos el ID desde la URL (?id=...)
            $id = $_GET['id'] ?? null;
            $empresa_codigo = $_SESSION['empresa_codigo'] ?? null;

            if (!$id || !$empresa_codigo) {
                throw new Exception("Datos insuficientes para eliminar.");
            }

            $model = new Producto();

            // Ejecutamos la eliminación en el modelo
            if ($model->eliminar($id, $empresa_codigo)) {
                $res = ['status' => 'success', 'message' => 'Producto eliminado correctamente'];
            } else {
                throw new Exception("No se pudo eliminar el registro de la base de datos.");
            }
        } catch (Exception $e) {
            $res = ['status' => 'error', 'message' => $e->getMessage()];
        }

        // 2. Limpiamos y enviamos solo el JSON
        ob_end_clean();
        echo json_encode($res);
        exit;
    }

    public function alertas()
    {
        if (session_status() === PHP_SESSION_NONE) session_start();

        // 1. Verifica que esto no sea NULL
        $empresa_codigo = $_SESSION['empresa_codigo'] ?? null;

        $model = new Producto();
        // 2. Ejecuta la consulta
        $misProductos = $model->listarPorEmpresa($empresa_codigo);

        require_once "views/roles/vendedor/header.view.php";
        require_once "views/modules/alertas/alertas.php";
        require_once "views/roles/vendedor/footer.view.php";
    }



    // --- Métodos previos ---
    // public function alertas()
    // {
    //     require_once "views/roles/vendedor/header.view.php";
    //     require_once "views/modules/alertas/alertas.php";
    //     require_once "views/roles/vendedor/footer.view.php";
    // }

    public function importar()
    {
        require_once "views/roles/vendedor/header.view.php";
        require_once "views/modules/importar/importar.php";
        require_once "views/roles/vendedor/footer.view.php";
    }
}
