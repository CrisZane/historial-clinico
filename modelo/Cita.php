<?php
require_once __DIR__ . '/conexion.php';

class Cita {
    private $db;

    public function __construct() {
        $this->db = Conexion::getInstance()->getConexion();
    }

    public function obtenerPorMedico($medicoId, $soloHoy = false) {
        $sql = "SELECT c.*, p.nombre as pac_nombre, p.apellido_paterno as pac_ap, p.apellido_materno as pac_am, p.telefono_celular as pac_tel, p.email as pac_email FROM citas c JOIN pacientes p ON c.paciente_id = p.id WHERE c.medico_id = ?";
        if ($soloHoy) $sql .= " AND c.fecha = CURDATE()";
        $sql .= " ORDER BY c.fecha ASC, c.hora ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$medicoId]);
        return $stmt->fetchAll();
    }

    public function obtenerPorPaciente($pacienteId) {
        try {
            $stmt = $this->db->prepare("SELECT c.*, u.nombre as doc_nombre, u.apellido_paterno as doc_ap, u.especialidad, u.numero_consultorio, u.nombre_clinica, u.direccion_clinica FROM citas c LEFT JOIN usuarios u ON c.medico_id = u.id WHERE c.paciente_id = ? ORDER BY c.fecha DESC, c.hora DESC");
            $stmt->execute([$pacienteId]);
            return $stmt->fetchAll();
        } catch (Exception $e) {
            return [];
        }
    }

    public function obtenerPorId($id) {
        $stmt = $this->db->prepare("SELECT c.*, p.nombre as pac_nombre, p.apellido_paterno as pac_ap, p.email as pac_email, u.nombre as doc_nombre, u.apellido_paterno as doc_ap FROM citas c JOIN pacientes p ON c.paciente_id = p.id JOIN usuarios u ON c.medico_id = u.id WHERE c.id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    /** Crea una nueva cita con whitelist de columnas. */
    public function crear($datos) {
        $permitidos = ['paciente_id','medico_id','fecha','hora','fecha_hora','motivo','consultorio','notas_doctor','nombre_clinica','direccion_clinica','estado','token_confirmacion'];
        $datos = array_intersect_key($datos, array_flip($permitidos));
        if (empty($datos['token_confirmacion'])) $datos['token_confirmacion'] = bin2hex(random_bytes(16));
        $cols = implode(',', array_keys($datos));
        $ph = ':'.implode(', :', array_keys($datos));
        $stmt = $this->db->prepare("INSERT INTO citas ($cols) VALUES ($ph)");
        $stmt->execute($datos);
        return (int)$this->db->lastInsertId();
    }

    public function actualizarEstadoPorToken($token, $estado, $motivo = '') {
        $stmt = $this->db->prepare("UPDATE citas SET estado=?, motivo_cancelacion=? WHERE token_confirmacion=?");
        return $stmt->execute([$estado, $motivo, $token]);
    }

    public function actualizarEstado($id, $estado) {
        $stmt = $this->db->prepare("UPDATE citas SET estado=? WHERE id=?");
        return $stmt->execute([$estado, $id]);
    }

    public function marcarCorreoEnviado($id) {
        $stmt = $this->db->prepare("UPDATE citas SET correo_enviado=1, fecha_envio_correo=NOW() WHERE id=?");
        return $stmt->execute([$id]);
    }

    public function totalHoyPorMedico($medicoId) {
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM citas WHERE medico_id=? AND fecha=CURDATE()");
        $stmt->execute([$medicoId]);
        return (int)$stmt->fetchColumn();
    }

    public function proximasPorPaciente($pacienteId) {
        try {
            $stmt = $this->db->prepare("SELECT c.*, u.nombre as doc_nombre, u.apellido_paterno as doc_ap, u.especialidad, u.numero_consultorio, u.nombre_clinica, u.direccion_clinica FROM citas c LEFT JOIN usuarios u ON c.medico_id = u.id WHERE c.paciente_id=? AND c.fecha >= CURDATE() AND c.estado != 'cancelada' ORDER BY c.fecha ASC, c.hora ASC LIMIT 5");
            $stmt->execute([$pacienteId]);
            return $stmt->fetchAll();
        } catch (Exception $e) {
            return [];
        }
    }
}
