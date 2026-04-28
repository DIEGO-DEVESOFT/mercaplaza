<?php
require_once "models/Producto.php";
require_once "models/Categoria.php";

class CategoriasController
{
    // 1. AQUI DECLARAMOS LA PROPIEDAD (Esto quita la línea roja)
    private $categoriaModel;

    public function __construct()
    {
        // 2. AQUI INICIALIZAMOS EL MODELO
        $this->categoriaModel = new Categoria();
    }
    public function categorias()
    {
        if (session_status() === PHP_SESSION_NONE) session_start();
        $empresa_codigo = $_SESSION['empresa_codigo'] ?? null;

        // Obtenemos la lista de categorías
        $misCategorias = $this->categoriaModel->listarCategorias($empresa_codigo);
        require_once "views/roles/vendedor/header.view.php";
        require_once "views/modules/misCategorias/misCategorias.php";
        require_once "views/roles/vendedor/footer.view.php";
    }

    public function guardar()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (ob_get_length()) ob_clean(); // Limpia basura HTML
            header('Content-Type: application/json');

            $nombre = trim($_POST['categoria_nombre'] ?? '');

            if (session_status() === PHP_SESSION_NONE) session_start();
            $empresa_codigo = $_SESSION['empresa_codigo'] ?? null;

            // Validaciones básicas
            if (!$empresa_codigo) {
                echo json_encode(['status' => 'error', 'message' => 'Sesión inválida.']);
                exit;
            }
            if (empty($nombre)) {
                echo json_encode(['status' => 'error', 'message' => 'El nombre es obligatorio.']);
                exit;
            }

            $resultado = $this->categoriaModel->crearCategoria($empresa_codigo, $nombre);

            if ($resultado === "exists") {
                // Este es el mensaje que verás ahora en el Toast rojo
                echo json_encode(['status' => 'error', 'message' => 'Esta categoría ya existe en tu lista.']);
            } elseif ($resultado === true) {
                echo json_encode(['status' => 'success', 'message' => 'Categoría guardada con éxito.']);
            } else {
                echo json_encode(['status' => 'error', 'message' => 'Error técnico al guardar en la base de datos.']);
            }
            exit;
        }
    }

    public function editar()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            header('Content-Type: application/json');
            $id = $_POST['categoria_id'] ?? null;
            $nombre = trim($_POST['categoria_nombre'] ?? '');

            if ($id && !empty($nombre)) {
                $res = $this->categoriaModel->editarCategoria($id, $nombre);
                echo json_encode([
                    'status' => $res ? 'success' : 'error',
                    'message' => $res ? 'Categoría actualizada' : 'Error al actualizar'
                ]);
            } else {
                echo json_encode(['status' => 'error', 'message' => 'Datos incompletos']);
            }
            exit;
        }
    }

    public function eliminar()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'GET') {
            header('Content-Type: application/json');
            $id = $_GET['id'] ?? null;

            if ($id) {
                $res = $this->categoriaModel->eliminarCategoria($id);
                if ($res) {
                    echo json_encode(['status' => 'success', 'message' => 'Categoría eliminada']);
                } else {
                    echo json_encode(['status' => 'error', 'message' => 'No se puede eliminar (tiene productos asociados)']);
                }
            }
            exit;
        }
    }
}
