<?php
class Comprador {
    static public function mdlMostrarPlazas($tabla) {
        // Mapeo exacto de días con tildes como están en tu DB
        $diasEspanol = ["Domingo", "Lunes", "Martes", "Miércoles", "Jueves", "Viernes", "Sábado"];
        $diaHoy = $diasEspanol[date("w")];

        try {
            $stmt = Database::connection()->prepare("
                SELECT e.*, h.hora_apertura, h.hora_cierre, h.estado AS horario_estado 
                FROM $tabla e
                INNER JOIN horarios h ON e.empresa_codigo = h.empresa_codigo
                WHERE h.dia_semana = :dia AND e.empresa_estado = 1
            ");

            $stmt->bindParam(":dia", $diaHoy, PDO::PARAM_STR);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            return [];
        }
    }
}