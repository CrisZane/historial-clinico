<?php
require_once __DIR__ . '/conexion.php';

class Paciente {
    private $db;

    public function __construct() {
        $this->db = Conexion::getInstance()->getConexion();
    }

    public function obtenerTodos() {
        $stmt = $this->db->query("SELECT p.*, u.nombre as medico_nombre, u.apellido_paterno as medico_ap FROM pacientes p LEFT JOIN usuarios u ON p.medico_id = u.id WHERE p.archivado = 0 AND p.eliminado = 0 ORDER BY p.apellido_paterno");
        return $stmt->fetchAll();
    }

    public function obtenerPorMedico($medicoId) {
        $stmt = $this->db->prepare("SELECT * FROM pacientes WHERE medico_id = ? AND archivado = 0 AND eliminado = 0 ORDER BY apellido_paterno");
        $stmt->execute([$medicoId]);
        return $stmt->fetchAll();
    }

    public function obtenerPorId($id) {
        $stmt = $this->db->prepare("SELECT p.*, u.nombre as medico_nombre, u.apellido_paterno as medico_ap, u.especialidad as medico_especialidad, u.numero_consultorio, u.nombre_clinica, u.direccion_clinica FROM pacientes p LEFT JOIN usuarios u ON p.medico_id = u.id WHERE p.id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    /** Obtiene paciente solo si pertenece al médico indicado (0 = admin, sin restricción) */
    public function obtenerPorIdYMedico($id, $medicoId = 0) {
        if ($medicoId > 0) {
            $stmt = $this->db->prepare("SELECT p.*, u.nombre as medico_nombre, u.apellido_paterno as medico_ap, u.especialidad as medico_especialidad, u.numero_consultorio, u.nombre_clinica, u.direccion_clinica FROM pacientes p LEFT JOIN usuarios u ON p.medico_id = u.id WHERE p.id = ? AND p.medico_id = ?");
            $stmt->execute([$id, $medicoId]);
        } else {
            $stmt = $this->db->prepare("SELECT p.*, u.nombre as medico_nombre, u.apellido_paterno as medico_ap, u.especialidad as medico_especialidad, u.numero_consultorio, u.nombre_clinica, u.direccion_clinica FROM pacientes p LEFT JOIN usuarios u ON p.medico_id = u.id WHERE p.id = ?");
            $stmt->execute([$id]);
        }
        return $stmt->fetch();
    }

    public function buscar($termino, $medicoId = 0) {
        $t = "%$termino%";
        if ($medicoId > 0) {
            $stmt = $this->db->prepare("SELECT * FROM pacientes WHERE (nombre LIKE ? OR apellido_paterno LIKE ? OR numero_expediente LIKE ? OR curp LIKE ?) AND medico_id = ? AND archivado = 0 AND eliminado = 0 ORDER BY apellido_paterno");
            $stmt->execute([$t, $t, $t, $t, $medicoId]);
        } else {
            $stmt = $this->db->prepare("SELECT * FROM pacientes WHERE (nombre LIKE ? OR apellido_paterno LIKE ? OR numero_expediente LIKE ? OR curp LIKE ?) AND archivado = 0 AND eliminado = 0 ORDER BY apellido_paterno");
            $stmt->execute([$t, $t, $t, $t]);
        }
        return $stmt->fetchAll();
    }

    public function crear($datos) {
        $this->db->beginTransaction();
        try {
            $year  = date('Y');
            $count = $this->db->query("SELECT COUNT(*) FROM pacientes WHERE YEAR(created_at) = $year")->fetchColumn();
            $datos['numero_expediente'] = $year . '-' . str_pad($count + 1, 5, '0', STR_PAD_LEFT);

            // Calcular el próximo ID manualmente para evitar 'Duplicate entry 0'
            // cuando AUTO_INCREMENT no está configurado en la tabla
            $maxId = (int)$this->db->query("SELECT IFNULL(MAX(id), 0) FROM pacientes")->fetchColumn();
            $datos['id'] = $maxId + 1;

            // Whitelist de columnas — coincide exactamente con la tabla `pacientes` en BD
            $permitidos = [
                'id',
                'nombre','apellido_paterno','apellido_materno',
                'fecha_nacimiento','sexo','estado_civil',
                'curp','nss',
                'escolaridad','ocupacion','religion','grupo_etnico',
                'lugar_nacimiento','nacionalidad',
                'calle','numero_exterior','numero_interior',
                'colonia','municipio','estado','cp',
                'telefono_casa','telefono_celular','email',
                'contacto_emergencia_nombre','contacto_emergencia_parentesco','contacto_emergencia_telefono',
                'derechohabiencia','numero_derechohabiencia',
                'medico_id','numero_expediente',
                'usuario_id'
            ];
            $datos = array_intersect_key($datos, array_flip($permitidos));

            $cols = implode(',', array_keys($datos));
            $ph   = ':' . implode(', :', array_keys($datos));
            $stmt = $this->db->prepare("INSERT INTO pacientes ($cols) VALUES ($ph)");
            $stmt->execute($datos);

            $id = (int)$this->db->lastInsertId();
            // Si lastInsertId devuelve 0 (sin AUTO_INCREMENT), usar el ID que calculamos
            if ($id === 0) $id = $datos['id'];

            $this->db->commit();
            return $id;
        } catch (Exception $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    public function actualizar($id, $datos) {
        if (empty($datos)) return false;
        // Whitelist para actualización
        $permitidos = [
            'nombre','apellido_paterno','apellido_materno','fecha_nacimiento','sexo','estado_civil',
            'curp','nss','ocupacion','escolaridad','derechohabiencia','numero_derechohabiencia',
            'calle','numero_exterior','colonia','municipio','estado','cp',
            'telefono_celular','telefono_casa','email',
            'contacto_emergencia_nombre','contacto_emergencia_parentesco','contacto_emergencia_telefono',
            'domicilio','ciudad','nacionalidad','religion','lugar_nacimiento','estado_nacimiento',
            'numero_seguro_social','contacto_emergencia','telefono_emergencia','parentesco_emergencia'
        ];
        $datos = array_intersect_key($datos, array_flip($permitidos));
        if (empty($datos)) return false;

        $set = implode(', ', array_map(fn($k) => "$k = :$k", array_keys($datos)));
        $datos['id'] = $id;
        $stmt = $this->db->prepare("UPDATE pacientes SET $set WHERE id = :id");
        return $stmt->execute($datos);
    }

    public function archivar($id, $motivo) {
        $stmt = $this->db->prepare("UPDATE pacientes SET archivado=1, archivado_motivo=?, archivado_fecha=CURDATE() WHERE id=?");
        return $stmt->execute([$motivo, $id]);
    }

    /** Mueve paciente a papelera (15 dias para eliminacion permanente). */
    public function moverAPapelera($id) {
        try {
            $stmt = $this->db->prepare("UPDATE pacientes SET eliminado=1, fecha_eliminacion=NOW() WHERE id=?");
            return $stmt->execute([$id]);
        } catch (Exception $e) {
            $stmt = $this->db->prepare("UPDATE pacientes SET eliminado=1 WHERE id=?");
            return $stmt->execute([$id]);
        }
    }
    /** Restaura paciente desde papelera. */
    public function restaurarDePapelera($id) {
        $stmt = $this->db->prepare("UPDATE pacientes SET eliminado=0, fecha_eliminacion=NULL WHERE id=?");
        return $stmt->execute([$id]);
    }
    /** Desarchiva un paciente. */
    public function desarchivar($id) {
        $stmt = $this->db->prepare("UPDATE pacientes SET archivado=0, archivado_motivo=NULL, archivado_fecha=NULL WHERE id=?");
        return $stmt->execute([$id]);
    }

    public function traspasar($pacienteId, $medicoDestino, $motivo) {
        $ins = $this->db->prepare("INSERT INTO traspasos (paciente_id, medico_origen, medico_destino, motivo) SELECT ?, medico_id, ?, ? FROM pacientes WHERE id=?");
        $ins->execute([$pacienteId, $medicoDestino, $motivo, $pacienteId]);
        $upd = $this->db->prepare("UPDATE pacientes SET medico_id=? WHERE id=?");
        return $upd->execute([$medicoDestino, $pacienteId]);
    }

    public function totalPacientes() {
        return (int)$this->db->query("SELECT COUNT(*) FROM pacientes WHERE archivado=0 AND eliminado=0")->fetchColumn();
    }

    public function totalPorMedico($medicoId) {
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM pacientes WHERE medico_id=? AND archivado=0 AND eliminado=0");
        $stmt->execute([$medicoId]);
        return (int)$stmt->fetchColumn();
    }
}
