<?php

class Venta {
    private $dbh;

    public function __construct() {
        try {
            // Se asume que Database::connect() retorna la instancia de PDO
            $this->dbh = Database::connection(); 
        } catch (Exception $e) {
            die("Error de conexión: " . $e->getMessage());
        }
    }

    /**
     * Registra una venta completa (Cabecera + Detalles) con manejo de transacciones
     * para asegurar la integridad de los datos y el stock.
     */
    public function registrarVenta($empresa_id, $usuario_id, $total, $metodo, $carrito) {
        try {
            // Iniciamos transacción para que si falla un detalle, no se guarde la cabecera
            $this->dbh->beginTransaction();

            // 1. Insertar Cabecera de la Venta
            $sql = "INSERT INTO ventas (empresa_codigo, usuario_codigo, venta_total, venta_metodo_pago) VALUES (?, ?, ?, ?)";
            $stmt = $this->dbh->prepare($sql);
            $stmt->execute([$empresa_id, $usuario_id, $total, $metodo]);
            
            // Obtenemos el ID generado para la cabecera
            $venta_id = $this->dbh->lastInsertId();

            // 2. Procesar cada producto del carrito
            foreach ($carrito as $item) {
                // Insertar Detalle
                $sqlDetalle = "INSERT INTO ventas_detalles (venta_codigo, producto_codigo, cantidad, precio_unitario, subtotal) VALUES (?, ?, ?, ?, ?)";
                $subtotal = $item['cantidad'] * $item['precio'];
                
                $stmtDetalle = $this->dbh->prepare($sqlDetalle);
                $stmtDetalle->execute([
                    $venta_id, 
                    $item['id'], 
                    $item['cantidad'], 
                    $item['precio'], 
                    $subtotal
                ]);

                // Actualizar Stock en la tabla productos
                $sqlStock = "UPDATE productos SET producto_stock = producto_stock - ? WHERE producto_codigo = ?";
                $stmtStock = $this->dbh->prepare($sqlStock);
                $stmtStock->execute([$item['cantidad'], $item['id']]);
            }

            // Si todo salió bien, confirmamos los cambios en la DB
            $this->dbh->commit();
            return $venta_id;

        } catch (Exception $e) {
            // Si algo falla (ej: falta de stock o error SQL), revertimos todo
            $this->dbh->rollBack();
            error_log("Error en registrarVenta: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Obtiene el historial de ventas para la tabla de la vista Historial
     */
    public function listarVentasPorEmpresa($empresa_id) {
        try {
            // Hacemos un JOIN con usuarios para mostrar el nombre del vendedor en la tabla
            $sql = "SELECT v.*, u.usuario_nombre, u.usuario_apellido 
                    FROM ventas v 
                    JOIN usuarios u ON v.usuario_codigo = u.usuario_codigo 
                    WHERE v.empresa_codigo = ? 
                    ORDER BY v.venta_fecha DESC";
            
            $stmt = $this->dbh->prepare($sql);
            $stmt->execute([$empresa_id]);
            
            return $stmt->fetchAll(PDO::FETCH_OBJ);
        } catch (Exception $e) {
            error_log("Error en listarVentasPorEmpresa: " . $e->getMessage());
            return [];
        }
    }
}