<?php
// Asumo que tienes una clase de conexión a la base de datos (ej. config/Database.php)
require_once "models/Database.php";

class Categoria
{
    private $dbh;

    public function __construct()
    {
        // Inicializamos la conexión. Adapta esto a tu patrón actual (Singleton, etc.)
        $this->dbh = Database::connection();
    }

    public function crearCategoria($empresa_codigo, $nombre)
    {
        try {
            // 1. Verificación de duplicados para la misma empresa
            $checkSql = "SELECT COUNT(*) FROM categorias WHERE empresa_codigo = :empresa AND categoria_nombre = :nombre";
            $checkStmt = $this->dbh->prepare($checkSql);
            $checkStmt->execute([':empresa' => $empresa_codigo, ':nombre' => $nombre]);

            if ($checkStmt->fetchColumn() > 0) {
                return "exists"; // Si ya existe, enviamos esta señal
            }

            // 2. Inserción si no existe
            $sql = "INSERT INTO categorias (empresa_codigo, categoria_nombre, categoria_estado) VALUES (:empresa, :nombre, 1)";
            $stmt = $this->dbh->prepare($sql);
            $stmt->bindParam(':empresa', $empresa_codigo, PDO::PARAM_INT);
            $stmt->bindParam(':nombre', $nombre, PDO::PARAM_STR);

            return $stmt->execute();
        } catch (PDOException $e) {
            // Esto ayuda a ver errores de SQL en el log del servidor
            error_log("Error SQL en crearCategoria: " . $e->getMessage());
            return false;
        }
    }

    public function listarCategorias($empresa_codigo)
    {
        try {
            // Filtramos por empresa_codigo para que cada vendedor vea solo lo suyo
            $sql = "SELECT * FROM categorias WHERE empresa_codigo = ? AND categoria_estado = 1 ORDER BY categoria_nombre ASC";
            $stmt = $this->dbh->prepare($sql);
            $stmt->execute([$empresa_codigo]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error en listarCategorias: " . $e->getMessage());
            return [];
        }
    }

    public function obtenerPorId($id)
    {
        try {
            $sql = "SELECT * FROM categorias WHERE categoria_codigo = :id";
            $stmt = $this->dbh->prepare($sql);
            $stmt->execute([':id' => $id]);
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            return null;
        }
    }

    public function editarCategoria($id, $nombre)
    {
        try {
            // Verificar si el nombre ya existe en OTRA categoría de la misma empresa
            $sql = "UPDATE categorias SET categoria_nombre = :nombre WHERE categoria_codigo = :id";
            $stmt = $this->dbh->prepare($sql);
            return $stmt->execute([':nombre' => $nombre, ':id' => $id]);
        } catch (PDOException $e) {
            return false;
        }
    }

    public function eliminarCategoria($id)
    {
        try {
            // Opción A: Eliminación física
            $sql = "DELETE FROM categorias WHERE categoria_codigo = :id";
            $stmt = $this->dbh->prepare($sql);
            return $stmt->execute([':id' => $id]);
        } catch (PDOException $e) {
            // Si tiene productos asociados, fallará por integridad referencial
            return false;
        }
    }

    public function listarPorEmpresa($empresa_codigo)
    {
        try {
            // En Categorías la consulta es más sencilla, solo filtramos por empresa
            $sql = "SELECT * FROM categorias 
                WHERE empresa_codigo = ? 
                ORDER BY categoria_nombre ASC";

            $stmt = $this->dbh->prepare($sql);
            $stmt->execute([$empresa_codigo]);

            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error en Categoria::listarPorEmpresa: " . $e->getMessage());
            return [];
        }
    }
}
