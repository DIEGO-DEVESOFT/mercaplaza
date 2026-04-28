<?php
class Empresa
{
    private $dbh;

    public function __construct()
    {
        try {
            // Usamos tu clase Database que ya tienes en la estructura
            $this->dbh = Database::connection();
        } catch (Exception $e) {
            die($e->getMessage());
        }
    }

    public function registrarEmpresa($nit, $nombre, $dir, $tel, $usuario_codigo)
    {
        try {
            // [NUEVO] Iniciamos transacción: Todo se guarda o nada se guarda
            $this->dbh->beginTransaction();

            // 1. Insertamos la empresa en la tabla 'empresas'
            $sql = "INSERT INTO empresas (empresa_nit, empresa_nombre, empresa_direccion, empresa_telefono) 
                VALUES (?, ?, ?, ?)";
            $stm = $this->dbh->prepare($sql);
            $stm->execute([$nit, $nombre, $dir, $tel]);

            // 2. Obtenemos el ID que la base de datos acaba de generar
            $idEmpresa = $this->dbh->lastInsertId();

            // [NUEVO] 3. VINCULACIÓN FÍSICA EN LA DB
            // Actualizamos el campo empresa_codigo en la tabla usuarios para que sea permanente
            $sqlUser = "UPDATE usuarios SET empresa_codigo = ? WHERE usuario_codigo = ?";
            $stmUser = $this->dbh->prepare($sqlUser);
            $stmUser->execute([$idEmpresa, $usuario_codigo]);

            // [NUEVO] Si ambos pasos fueron exitosos, confirmamos los cambios
            $this->dbh->commit();

            return $idEmpresa;
        } catch (Exception $e) {
            // Si algo falla (ej. NIT duplicado), cancelamos todo
            $this->dbh->rollBack();
            return false;
        }
    }

    // En models/Empresa.php
    public function obtenerPorId($id)
    {
        try {
            $sql = "SELECT * FROM empresas WHERE empresa_codigo = ?";
            $stmt = $this->dbh->prepare($sql); // Usando tu conexión dbh
            $stmt->execute([$id]);
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            return null;
        }
    }

    public function actualizarEmpresa($id, $nit, $nombre, $direccion, $telefono)
    {
        try {
            // Preparamos la consulta SQL de actualización
            $sql = "UPDATE empresas SET 
                        empresa_nit = ?, 
                        empresa_nombre = ?, 
                        empresa_direccion = ?, 
                        empresa_telefono = ? 
                    WHERE empresa_codigo = ?";

            $stmt = $this->dbh->prepare($sql);

            // Ejecutamos pasando los valores en el mismo orden que los signos de interrogación
            $resultado = $stmt->execute([
                $nit,
                $nombre,
                $direccion,
                $telefono,
                $id
            ]);

            return $resultado; // Devuelve true si se actualizó correctamente
        } catch (Exception $e) {
            // En caso de error, puedes registrarlo para debug
            return false;
        }
    }

    public static function mdlObtenerEmpresasActivas()
    {
        try {
            // Utilizamos el método estático de tu clase Database (asumiendo que se llama connect() o conexion())
            $stmt = Database::connection()->prepare("SELECT * FROM empresas WHERE empresa_estado = 1");
            $stmt->execute();

            // Retornamos un array asociativo
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            // En un entorno real de producción, aquí deberías registrar el error en un log
            error_log("Error en Empresa::mdlObtenerEmpresasActivas -> " . $e->getMessage());
            return [];
        } finally {
            // Buena práctica: liberar el statement
            $stmt = null;
        }
    }

    // Obtener todos los horarios de una empresa
    // Obtener horarios para mostrarlos en el modal si ya existen
    public function obtenerHorarios($empresa_id)
    {
        try {
            // Añadimos ORDER BY FIELD para que los días siempre lleguen en orden natural (Lunes a Domingo)
            // Esto evita que en el modal aparezcan saltados si se insertaron en diferente orden
            $sql = "SELECT * FROM horarios 
                WHERE empresa_codigo = ? 
                ORDER BY FIELD(dia_semana, 'Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes', 'Sábado', 'Domingo')";

            $stmt = $this->dbh->prepare($sql);
            $stmt->execute([$empresa_id]);

            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            // Es buena práctica loguear el error antes de retornar el array vacío
            error_log("Error en Empresa::obtenerHorarios -> " . $e->getMessage());
            return [];
        }
    }

    // Guardar o actualizar
    public function guardarHorario($emp_id, $dia, $apertura, $cierre, $estado)
    {
        try {
            // Esta sentencia es la clave para evitar miles de registros innecesarios
            $sql = "INSERT INTO horarios (empresa_codigo, dia_semana, hora_apertura, hora_cierre, estado) 
                VALUES (?, ?, ?, ?, ?) 
                ON DUPLICATE KEY UPDATE 
                    hora_apertura = VALUES(hora_apertura), 
                    hora_cierre = VALUES(hora_cierre), 
                    estado = VALUES(estado)";

            $stmt = $this->dbh->prepare($sql);
            return $stmt->execute([$emp_id, $dia, $apertura, $cierre, $estado]);
        } catch (Exception $e) {
            return false;
        }
    }

    // [NUEVO] Método en el modelo Empresa
    public function actualizarLogo($empresa_codigo, $nombre_img)
    {
        try {
            $sql = "UPDATE empresas SET empresa_logo = ? WHERE empresa_codigo = ?";
            $stmt = $this->dbh->prepare($sql);
            return $stmt->execute([$nombre_img, $empresa_codigo]);
        } catch (Exception $e) {
            return false;
        }
    }

    // [NUEVO] Método a agregar en tu modelo Empresa
    public function obtenerNombreLogo($empresa_codigo)
    {
        try {
            // Consulta SQL para obtener solo el campo empresa_logo
            $sql = "SELECT empresa_logo FROM empresas WHERE empresa_codigo = ?";
            $stmt = $this->dbh->prepare($sql);
            $stmt->execute([$empresa_codigo]);
            // fetchColumn() devuelve directamente el valor de la primera columna
            return $stmt->fetchColumn();
        } catch (Exception $e) {
            return false;
        }
    }

    static public function mdlMostrarEmpresasConHorario($dia) {
    // La consulta une la tabla empresas (e) con horarios (h)
    $stmt = DataBase::connection()->prepare("
        SELECT e.*, h.hora_apertura, h.hora_cierre, h.estado as horario_estado 
        FROM empresas e
        LEFT JOIN horarios h ON e.empresa_codigo = h.empresa_codigo AND h.dia_semana = :dia
        WHERE e.empresa_estado = 1
    ");

    $stmt->bindParam(":dia", $dia, PDO::PARAM_STR);
    $stmt->execute();

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
}
