<?php

class Compra {
    private $dbh;

    public function __construct() {
        try {
            // Se utiliza el estándar de conexión definido en tu proyecto
            $this->dbh = Database::connection(); 
        } catch (Exception $e) {
            die("Error de conexión en el modelo Compra: " . $e->getMessage());
        }
    }

    /**
     * Registra una nueva compra realizada por un Comprador (Rol 2)
     * Realiza la inserción en cabecera y detalles dentro de una transacción.
     */
    public function registrarCompra($usuario_id, $empresa_id, $total, $metodo, $carrito) {
        try {
            $this->dbh->beginTransaction();

            // 1. Insertar Cabecera de la Compra
            // Basado en la estructura lógica de la tabla 'ventas' pero para el flujo de compra
            $sql = "INSERT INTO compras (usuario_codigo, empresa_codigo, compra_total, compra_metodo_pago, compra_fecha) 
                    VALUES (?, ?, ?, ?, NOW())";
            $stmt = $this->dbh->prepare($sql);
            $stmt->execute([$usuario_id, $empresa_id, $total, $metodo]);
            
            $compra_id = $this->dbh->lastInsertId();

            // 2. Insertar Detalles de la Compra
            foreach ($carrito as $item) {
                $sqlDetalle = "INSERT INTO compras_detalles (compra_codigo, producto_codigo, cantidad, precio_unitario, subtotal) 
                               VALUES (?, ?, ?, ?, ?)";
                
                $subtotal = $item['cantidad'] * $item['precio'];
                
                $stmtDetalle = $this->dbh->prepare($sqlDetalle);
                $stmtDetalle->execute([
                    $compra_id, 
                    $item['id'], 
                    $item['cantidad'], 
                    $item['precio'], 
                    $subtotal
                ]);

                // OPCIONAL: Si la compra disminuye el stock inmediatamente (flujo directo)
                $sqlStock = "UPDATE productos SET producto_stock = producto_stock - ? WHERE producto_codigo = ?";
                $this->dbh->prepare($sqlStock)->execute([$item['cantidad'], $item['id']]);
            }

            $this->dbh->commit();
            return $compra_id;

        } catch (Exception $e) {
            if ($this->dbh->inTransaction()) {
                $this->dbh->rollBack();
            }
            error_log("Error en registrarCompra: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Lista el historial de compras de un usuario específico (Comprador)
     * Incluye el nombre de la empresa a la que se le compró.
     */
    public function listarComprasPorUsuario($usuario_id) {
        try {
            $sql = "SELECT c.*, e.empresa_nombre, e.empresa_logo 
                    FROM compras c 
                    JOIN empresas e ON c.empresa_codigo = e.empresa_codigo 
                    WHERE c.usuario_codigo = ? 
                    ORDER BY c.compra_fecha DESC";
            
            $stmt = $this->dbh->prepare($sql);
            $stmt->execute([$usuario_id]);
            
            return $stmt->fetchAll(PDO::FETCH_OBJ);
        } catch (Exception $e) {
            error_log("Error en listarComprasPorUsuario: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Obtiene el detalle específico de una compra (para ver la "factura" del comprador)
     */
    public function obtenerDetalleCompra($compra_id) {
        try {
            $sql = "SELECT cd.*, p.producto_nombre, p.producto_imagen 
                    FROM compras_detalles cd 
                    JOIN productos p ON cd.producto_codigo = p.producto_codigo 
                    WHERE cd.compra_codigo = ?";
            
            $stmt = $this->dbh->prepare($sql);
            $stmt->execute([$compra_id]);
            
            return $stmt->fetchAll(PDO::FETCH_OBJ);
        } catch (Exception $e) {
            error_log("Error en obtenerDetalleCompra: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Permite al comprador cancelar una compra si aún está en estado 'Pendiente'
     */
    public function cancelarCompra($compra_id) {
        try {
            $sql = "UPDATE compras SET compra_estado = 0 WHERE compra_codigo = ? AND compra_estado = 1";
            $stmt = $this->dbh->prepare($sql);
            return $stmt->execute([$compra_id]);
        } catch (Exception $e) {
            error_log("Error en cancelarCompra: " . $e->getMessage());
            return false;
        }
    }
}