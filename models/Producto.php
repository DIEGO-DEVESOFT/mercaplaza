<?php
require_once "models/Database.php";
require_once "models/Categoria.php";

class Producto
{
    private $dbh;

    public function __construct()
    {
        $this->dbh = Database::connection();
    }

    // Registrar producto vinculado a la empresa de la sesión
    public function registrar($data)
    {
        try {
            $sql = "INSERT INTO productos (empresa_codigo, categoria_codigo, producto_nombre, 
                    producto_descripcion, producto_precio, producto_stock, producto_imagen, producto_estado) 
                    VALUES (?, ?, ?, ?, ?, ?, ?, 1)";
            $stmt = $this->dbh->prepare($sql);
            return $stmt->execute([
                $data['empresa_codigo'],
                $data['categoria_codigo'],
                $data['producto_nombre'],
                $data['producto_descripcion'],
                $data['producto_precio'],
                $data['producto_stock'],
                $data['producto_imagen']
            ]);
        } catch (PDOException $e) {
            error_log("Error en Producto::registrar: " . $e->getMessage());
            return false;
        }
    }

    public function listarPorEmpresa($empresa_codigo)
    {
        try {
            // Usamos INNER JOIN para traer el nombre de la categoría directamente
            $sql = "SELECT p.*, c.categoria_nombre 
                FROM productos p 
                LEFT JOIN categorias c ON p.categoria_codigo = c.categoria_codigo 
                WHERE p.empresa_codigo = ? 
                ORDER BY p.producto_codigo DESC";
            $stmt = $this->dbh->prepare($sql);
            $stmt->execute([$empresa_codigo]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error en Producto::listarPorEmpresa: " . $e->getMessage());
            return [];
        }
    }

    /* Actualizar Producto */
    public function actualizar($data)
    {
        try {
            $sql = "UPDATE productos SET 
                categoria_codigo = ?, 
                producto_nombre = ?, 
                producto_descripcion = ?, 
                producto_precio = ?, 
                producto_stock = ?, 
                producto_imagen = ? 
                WHERE producto_codigo = ? AND empresa_codigo = ?";

            $stmt = $this->dbh->prepare($sql);
            return $stmt->execute([
                $data['categoria_codigo'],
                $data['producto_nombre'],
                $data['producto_descripcion'],
                $data['producto_precio'],
                $data['producto_stock'],
                $data['producto_imagen'],
                $data['producto_codigo'],
                $data['empresa_codigo']
            ]);
        } catch (Exception $e) {
            return false;
        }
    }

    /* Eliminar Producto (Borrado físico o lógico, aquí es físico) */
    public function eliminar($id, $empresa_codigo)
    {
        try {
            $sql = "DELETE FROM productos WHERE producto_codigo = ? AND empresa_codigo = ?";
            $stmt = $this->dbh->prepare($sql);
            return $stmt->execute([$id, $empresa_codigo]);
        } catch (Exception $e) {
            return false;
        }
    }

    public function importarProducto($empresa_codigo, $nombreProducto, $descripcion, $precio, $stock, $nombreCat)
    {
        try {
            $nombreCatClean = trim($nombreCat);
            $nombreProdClean = trim($nombreProducto);
            $descClean = trim($descripcion);

            // 1. VALIDACIÓN DE DUPLICADOS (Producto + Descripción + Empresa)
            $sqlCheck = "SELECT COUNT(*) as total 
                     FROM productos 
                     WHERE empresa_codigo = ? 
                     AND producto_nombre = ? 
                     AND producto_descripcion = ?";

            $stmCheck = $this->dbh->prepare($sqlCheck);
            $stmCheck->execute([$empresa_codigo, $nombreProdClean, $descClean]);
            $check = $stmCheck->fetch(PDO::FETCH_OBJ);

            if ($check->total > 0) {
                // El producto ya existe exactamente igual, retornamos 'duplicado' o false
                return "duplicado";
            }

            // 2. BUSCAR O CREAR CATEGORÍA (Tu lógica actual que ya funciona bien)
            $sqlCat = "SELECT categoria_codigo FROM categorias WHERE empresa_codigo = ? AND categoria_nombre = ?";
            $stmCat = $this->dbh->prepare($sqlCat);
            $stmCat->execute([$empresa_codigo, $nombreCatClean]);
            $categoria = $stmCat->fetch(PDO::FETCH_OBJ);

            if ($categoria) {
                $categoria_id = $categoria->categoria_codigo;
            } else {
                $sqlIns = "INSERT INTO categorias (empresa_codigo, categoria_nombre, categoria_estado) VALUES (?, ?, 1)";
                $this->dbh->prepare($sqlIns)->execute([$empresa_codigo, $nombreCatClean]);
                $categoria_id = $this->dbh->lastInsertId();
            }

            // 3. INSERTAR EL PRODUCTO SI NO ES DUPLICADO
            $sqlProd = "INSERT INTO productos (empresa_codigo, categoria_codigo, producto_nombre, 
                    producto_descripcion, producto_precio, producto_stock, producto_imagen, producto_estado) 
                    VALUES (?, ?, ?, ?, ?, ?, 'producto_default.png', 1)";

            return $this->dbh->prepare($sqlProd)->execute([
                $empresa_codigo,
                $categoria_id,
                $nombreProdClean,
                $descClean,
                $precio,
                $stock
            ]);
        } catch (Exception $e) {
            error_log("Error en importarProducto: " . $e->getMessage());
            return false;
        }
    }
}
