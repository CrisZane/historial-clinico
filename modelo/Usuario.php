<?php
require_once __DIR__ . '/conexion.php';

class Usuario {
    private $db;

    public function __construct() {
        $this->db = Conexion::getInstance()->getConexion();
    }

    public function obtenerPorEmail($email) {
        $stmt = $this->db->prepare("SELECT * FROM usuarios WHERE email = ? AND activo = 1 AND eliminado = 0");
        $stmt->execute([$email]);
        return $stmt->fetch();
    }

    public function obtenerPorId($id) {
        $stmt = $this->db->prepare("SELECT * FROM usuarios WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function verificarPassword($pass, $hash) {
        return password_verify($pass, $hash);
    }

    /** Nombre completo en formato natural: nombre apellido_paterno [apellido_materno] */
    public static function nombreCompleto(array $u): string {
        $partes = array_filter([
            $u['nombre']           ?? '',
            $u['apellido_paterno'] ?? '',
            $u['apellido_materno'] ?? ''
        ]);
        return implode(' ', $partes);
    }

    public function obtenerMedicos() {
        $stmt = $this->db->query("SELECT * FROM usuarios WHERE rol IN ('medico','enfermera','recepcionista','laboratorista','secretaria') AND activo = 1 AND eliminado = 0 ORDER BY apellido_paterno");
        return $stmt->fetchAll();
    }

    public function obtenerSoloMedicos() {
        $stmt = $this->db->query("SELECT * FROM usuarios WHERE rol = 'medico' AND activo = 1 AND eliminado = 0 ORDER BY apellido_paterno");
        return $stmt->fetchAll();
    }

    public function buscarMedicoPorId($id) {
        $stmt = $this->db->prepare("SELECT * FROM usuarios WHERE id = ? AND rol IN ('medico','enfermera','recepcionista','laboratorista','secretaria')");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function obtenerPendientes() {
        // Filtrar usuarios que estén pendientes (activo=0) y no hayan sido eliminados
        try {
            $stmt = $this->db->query("SELECT * FROM usuarios WHERE activo = 0 AND eliminado = 0 ORDER BY created_at DESC");
            return $stmt->fetchAll();
        } catch (Exception $e) {
            // Fallback si la columna 'eliminado' no existe
            $stmt = $this->db->query("SELECT * FROM usuarios WHERE activo = 0 ORDER BY created_at DESC");
            return $stmt->fetchAll();
        }
    }

    public function aprobar($id, $adminId) {
        $id = (int)$id;
        if ($id <= 0) return false;

        // Verificar que el usuario existe y está pendiente
        $check = $this->db->prepare("SELECT id, activo FROM usuarios WHERE id = ?");
        $check->execute([$id]);
        $usuario = $check->fetch();
        if (!$usuario) return false;

        // Intentar con todas las columnas (aprobado_por, aprobado_en, verificado)
        $queries = [
            "UPDATE usuarios SET activo = 1, verificado = 1, aprobado_por = :admin, aprobado_en = NOW() WHERE id = :id",
            "UPDATE usuarios SET activo = 1, verificado = 1 WHERE id = :id",
            "UPDATE usuarios SET activo = 1 WHERE id = :id",
        ];

        foreach ($queries as $i => $sql) {
            try {
                $stmt = $this->db->prepare($sql);
                $params = [':id' => $id];
                if ($i === 0) $params[':admin'] = $adminId;
                $resultado = $stmt->execute($params);
                if ($resultado && $stmt->rowCount() > 0) {
                    return true;
                }
                // Si execute() devuelve true pero rowCount es 0, el usuario ya estaba activo
                if ($resultado) return true;
            } catch (Exception $e) {
                // La columna no existe, probar la siguiente query
                continue;
            }
        }
        return false;
    }

    public function denegar($id) {
        $stmt = $this->db->prepare("DELETE FROM usuarios WHERE id = ? AND activo = 0");
        return $stmt->execute([$id]);
    }

    public function totalMedicos() {
        return (int)$this->db->query("SELECT COUNT(*) FROM usuarios WHERE rol IN ('medico','enfermera') AND activo = 1")->fetchColumn();
    }

    public function totalUsuarios() {
        return (int)$this->db->query("SELECT COUNT(*) FROM usuarios WHERE activo = 1")->fetchColumn();
    }

    public function actualizarConsultorio($id, $datos) {
        $stmt = $this->db->prepare("UPDATE usuarios SET numero_consultorio=?, nombre_clinica=?, direccion_clinica=? WHERE id=?");
        return $stmt->execute([$datos['numero_consultorio'], $datos['nombre_clinica'], $datos['direccion_clinica'], $id]);
    }

    public function obtenerHistorialAprobaciones() {
        // Columnas aprobado_por/aprobado_en pueden no existir si la migración v4 no se corrió
        try {
            $stmt = $this->db->query(
                "SELECT u.id, u.nombre, u.apellido_paterno, u.apellido_materno, u.rol, u.especialidad, u.cedula_profesional,
                        u.aprobado_en,
                        a.nombre AS admin_nombre, a.apellido_paterno AS admin_ap, a.apellido_materno AS admin_am
                 FROM usuarios u
                 LEFT JOIN usuarios a ON u.aprobado_por = a.id
                 WHERE u.aprobado_por IS NOT NULL
                 ORDER BY u.aprobado_en DESC"
            );
            return $stmt->fetchAll();
        } catch (Exception $e) {
            return [];   // columnas aún no existen → devolver vacío, no romper
        }
    }

    public function crearPorAdmin(array $datos) {
        $rolesValidos = ['medico','enfermera','recepcionista','laboratorista','secretaria','admin','paciente'];
        if (!in_array($datos['rol'], $rolesValidos)) return false;

        $hash = password_hash($datos['password'], PASSWORD_DEFAULT);

        // Calcular siguiente ID manualmente para evitar 'Duplicate entry 0'
        $maxId = (int)$this->db->query("SELECT IFNULL(MAX(id), 0) FROM usuarios")->fetchColumn();
        $nextId = $maxId + 1;

        // Intentar con columnas nuevas; si no existen, insertar sin ellas
        try {
            $stmt = $this->db->prepare("
                INSERT INTO usuarios (id, nombre, apellido_paterno, apellido_materno, email, password,
                                      telefono, rol, especialidad, cedula_profesional,
                                      medico_asignado_id, activo, verificado, aprobado_por, aprobado_en)
                VALUES (:id, :nombre, :ap, :am, :email, :password,
                        :telefono, :rol, :especialidad, :cedula,
                        :medico_asignado_id, 1, 1, :aprobado_por, NOW())
            ");
            return $stmt->execute([
                ':id'                 => $nextId,
                ':nombre'             => $datos['nombre'],
                ':ap'                 => $datos['apellido_paterno'],
                ':am'                 => $datos['apellido_materno'] ?: null,
                ':email'              => $datos['email'],
                ':password'           => $hash,
                ':telefono'           => $datos['telefono'] ?: null,
                ':rol'                => $datos['rol'],
                ':especialidad'       => $datos['especialidad'] ?: null,
                ':cedula'             => $datos['cedula_profesional'] ?: null,
                ':medico_asignado_id' => !empty($datos['medico_asignado_id']) ? (int)$datos['medico_asignado_id'] : null,
                ':aprobado_por'       => $datos['aprobado_por'],
            ]);
        } catch (Exception $e) {
            // Fallback sin columnas nuevas
            $stmt = $this->db->prepare("
                INSERT INTO usuarios (id, nombre, apellido_paterno, apellido_materno, email, password,
                                      telefono, rol, especialidad, cedula_profesional,
                                      activo, verificado)
                VALUES (:id, :nombre, :ap, :am, :email, :password,
                        :telefono, :rol, :especialidad, :cedula, 1, 1)
            ");
            return $stmt->execute([
                ':id'         => $nextId,
                ':nombre'     => $datos['nombre'],
                ':ap'         => $datos['apellido_paterno'],
                ':am'         => $datos['apellido_materno'] ?: null,
                ':email'      => $datos['email'],
                ':password'   => $hash,
                ':telefono'   => $datos['telefono'] ?: null,
                ':rol'        => $datos['rol'],
                ':especialidad' => $datos['especialidad'] ?: null,
                ':cedula'     => $datos['cedula_profesional'] ?: null,
            ]);
        }
    }

    /** Archiva un usuario. */
    public function archivarUsuario($id, $motivo = '') {
        $stmt = $this->db->prepare("UPDATE usuarios SET archivado=1, archivado_motivo=?, archivado_fecha=CURDATE() WHERE id=?");
        return $stmt->execute([$motivo, $id]);
    }
    /** Desarchiva un usuario. */
    public function desarchivarUsuario($id) {
        $stmt = $this->db->prepare("UPDATE usuarios SET archivado=0, archivado_motivo=NULL, archivado_fecha=NULL WHERE id=?");
        return $stmt->execute([$id]);
    }
    public function moverAPapelera($id) {
        try {
            $stmt = $this->db->prepare("UPDATE usuarios SET eliminado=1, fecha_eliminacion=NOW() WHERE id=?");
            return $stmt->execute([$id]);
        } catch (Exception $e) {
            $stmt = $this->db->prepare("UPDATE usuarios SET eliminado=1 WHERE id=?");
            return $stmt->execute([$id]);
        }
    }
    /** Restaura usuario desde papelera. */
    public function restaurarDePapelera($id) {
        $stmt = $this->db->prepare("UPDATE usuarios SET eliminado=0, fecha_eliminacion=NULL WHERE id=?");
        return $stmt->execute([$id]);
    }
}
