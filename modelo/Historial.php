<?php
require_once __DIR__ . '/conexion.php';

class Historial {
    private $db;

    // Catálogo de tipos de historial disponibles
    public static $tipos = [
        'historia_clinica_general' => [
            'nombre' => 'Historia Clínica General',
            'icono' => 'fa-file-medical',
            'color' => '#2563eb',
            'descripcion' => 'Historia clínica completa conforme NOM-004-SSA3-2012',
            'tabla' => 'historia_clinica_general',
            'archivo' => 'historia_clinica_general'
        ],
        'nota_ingreso' => [
            'nombre' => 'Nota de Ingreso Hospitalario',
            'icono' => 'fa-hospital',
            'color' => '#16a34a',
            'descripcion' => 'Nota de ingreso a hospitalización',
            'tabla' => 'nota_ingreso',
            'archivo' => 'nota_ingreso'
        ],
        'nota_evolucion' => [
            'nombre' => 'Nota de Evolución',
            'icono' => 'fa-chart-line',
            'color' => '#0891b2',
            'descripcion' => 'Seguimiento y evolución del paciente (SOAP)',
            'tabla' => 'nota_evolucion',
            'archivo' => 'nota_evolucion'
        ],
        'nota_egreso' => [
            'nombre' => 'Nota de Egreso',
            'icono' => 'fa-door-open',
            'color' => '#7c3aed',
            'descripcion' => 'Alta y egreso hospitalario',
            'tabla' => 'nota_egreso',
            'archivo' => 'nota_egreso'
        ],
        'hoja_enfermeria' => [
            'nombre' => 'Hoja de Enfermería',
            'icono' => 'fa-heartbeat',
            'color' => '#db2777',
            'descripcion' => 'Registro de signos vitales y cuidados de enfermería',
            'tabla' => 'hoja_enfermeria',
            'archivo' => 'hoja_enfermeria'
        ],
        'nota_preoperatoria' => [
            'nombre' => 'Nota Preoperatoria',
            'icono' => 'fa-procedures',
            'color' => '#d97706',
            'descripcion' => 'Valoración y preparación quirúrgica',
            'tabla' => 'nota_preoperatoria',
            'archivo' => 'nota_preoperatoria'
        ],
        'nota_postoperatoria' => [
            'nombre' => 'Nota Postoperatoria',
            'icono' => 'fa-stethoscope',
            'color' => '#dc2626',
            'descripcion' => 'Descripción quirúrgica y postoperatorio',
            'tabla' => 'nota_postoperatoria',
            'archivo' => 'nota_postoperatoria'
        ],
        'historia_clinica_pediatrica' => [
            'nombre' => 'Historia Clínica Pediátrica',
            'icono' => 'fa-child',
            'color' => '#f59e0b',
            'descripcion' => 'Historia clínica para pacientes pediátricos con cartilla de vacunación',
            'tabla' => 'historia_clinica_pediatrica',
            'archivo' => 'historia_clinica_pediatrica'
        ],
        'historia_clinica_psiquiatrica' => [
            'nombre' => 'Historia Clínica Psiquiátrica',
            'icono' => 'fa-brain',
            'color' => '#6d28d9',
            'descripcion' => 'Evaluación psiquiátrica con examen mental',
            'tabla' => 'historia_clinica_psiquiatrica',
            'archivo' => 'historia_clinica_psiquiatrica'
        ],
        'historia_clinica_ginecologia' => [
            'nombre' => 'Historia Clínica Gineco-Obstétrica',
            'icono' => 'fa-venus',
            'color' => '#ec4899',
            'descripcion' => 'Historia clínica ginecológica y obstétrica',
            'tabla' => 'historia_clinica_ginecologia',
            'archivo' => 'historia_clinica_ginecologia'
        ],
        'historia_clinica_odontologica' => [
            'nombre' => 'Historia Clínica Odontológica',
            'icono' => 'fa-tooth',
            'color' => '#0284c7',
            'descripcion' => 'Historia clínica dental con odontograma',
            'tabla' => 'historia_clinica_odontologica',
            'archivo' => 'historia_clinica_odontologica'
        ],
        'historia_clinica_nutricion' => [
            'nombre' => 'Historia Clínica Nutricional',
            'icono' => 'fa-apple-alt',
            'color' => '#65a30d',
            'descripcion' => 'Evaluación nutricional y dietética',
            'tabla' => 'historia_clinica_nutricion',
            'archivo' => 'historia_clinica_nutricion'
        ],
        'consentimiento_informado' => [
            'nombre' => 'Consentimiento Informado',
            'icono' => 'fa-file-signature',
            'color' => '#1e40af',
            'descripcion' => 'Formato de consentimiento informado para procedimientos',
            'tabla' => 'consentimiento_informado',
            'archivo' => 'consentimiento_informado'
        ],
        'receta_medica' => [
            'nombre' => 'Receta Médica',
            'icono' => 'fa-prescription',
            'color' => '#166534',
            'descripcion' => 'Prescripción farmacológica',
            'tabla' => 'receta_medica',
            'archivo' => 'receta_medica'
        ],
        'solicitud_laboratorio' => [
            'nombre' => 'Solicitud de Laboratorio',
            'icono' => 'fa-flask',
            'color' => '#92400e',
            'descripcion' => 'Solicitud de estudios de laboratorio clínico',
            'tabla' => 'solicitud_laboratorio',
            'archivo' => 'solicitud_laboratorio'
        ],
        'solicitud_gabinete' => [
            'nombre' => 'Solicitud de Gabinete',
            'icono' => 'fa-x-ray',
            'color' => '#374151',
            'descripcion' => 'Solicitud de estudios de imagen y gabinete',
            'tabla' => 'solicitud_gabinete',
            'archivo' => 'solicitud_gabinete'
        ],
        'referencia_contrarreferencia' => [
            'nombre' => 'Referencia y Contrarreferencia',
            'icono' => 'fa-exchange-alt',
            'color' => '#0f766e',
            'descripcion' => 'Formato de referencia a otra unidad médica',
            'tabla' => 'referencia_contrarreferencia',
            'archivo' => 'referencia_contrarreferencia'
        ],
        'certificado_medico' => [
            'nombre' => 'Certificado Médico / Incapacidad',
            'icono' => 'fa-certificate',
            'color' => '#b45309',
            'descripcion' => 'Certificado médico, incapacidades y constancias',
            'tabla' => 'certificado_medico',
            'archivo' => 'certificado_medico'
        ],
    ];

    public function __construct() {
        $this->db = Conexion::getInstance()->getConexion();
    }

    public function obtenerHistorialesPaciente($paciente_id): array {
        $resultado = [];
        foreach (self::$tipos as $key => $tipo) {
            $tabla = $tipo['tabla'];
            try {
                $stmt = $this->db->prepare("SELECT id, created_at FROM $tabla WHERE paciente_id = ? ORDER BY created_at DESC");
                $stmt->execute([$paciente_id]);
                $registros = $stmt->fetchAll();
                $resultado[$key] = [
                    'info' => $tipo,
                    'registros' => $registros,
                    'cantidad' => count($registros)
                ];
            } catch (Exception $e) {
                $resultado[$key] = ['info' => $tipo, 'registros' => [], 'cantidad' => 0];
            }
        }
        return $resultado;
    }

    public function guardar($tipo, $datos): int {
        if (!isset(self::$tipos[$tipo])) {
            throw new Exception("Tipo de historial no válido");
        }
        $tabla = self::$tipos[$tipo]['tabla'];

        // Encode JSON fields
        foreach ($datos as $k => $v) {
            if (is_array($v)) {
                $datos[$k] = json_encode($v, JSON_UNESCAPED_UNICODE);
            }
        }

        // Obtener la estructura real de la tabla para evitar errores de columnas inexistentes o nulas
        $colsStmt = $this->db->query("SHOW COLUMNS FROM `$tabla`");
        $infoColumnas = $colsStmt->fetchAll(\PDO::FETCH_ASSOC);

        $datosLimpios = [];
        foreach ($infoColumnas as $col) {
            $campo = $col['Field'];
            if (array_key_exists($campo, $datos)) {
                $v = $datos[$campo];
                $esNulo = ($v === null || $v === '');

                // Si la columna NO permite nulos y el valor viene vacío
                if ($esNulo && $col['Null'] === 'NO' && $col['Extra'] !== 'auto_increment') {
                    $tipo = strtolower($col['Type']);
                    if (strpos($tipo, 'int') !== false || strpos($tipo, 'decimal') !== false || strpos($tipo, 'float') !== false) {
                        $v = 0;
                    } elseif (strpos($tipo, 'date') !== false) {
                        $v = date('Y-m-d');
                    } else {
                        $v = 'No especificado (IA)';
                    }
                } elseif ($v === '') {
                    $v = null;
                }
                
                $datosLimpios[$campo] = $v;
            }
        }

        if (empty($datosLimpios)) {
            throw new Exception("No hay datos válidos para guardar en $tabla");
        }

        $cols = implode(',', array_keys($datosLimpios));
        $placeholders = ':' . implode(', :', array_keys($datosLimpios));
        $stmt = $this->db->prepare("INSERT INTO `$tabla` ($cols) VALUES ($placeholders)");
        $stmt->execute($datosLimpios);
        return (int)$this->db->lastInsertId();
    }

    public function obtenerPorId($tipo, $id) {
        if (!isset(self::$tipos[$tipo])) return false;
        $tabla = self::$tipos[$tipo]['tabla'];
        $stmt = $this->db->prepare("SELECT * FROM $tabla WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function totalRegistrosHoy() {
        $total = 0;
        $hoy = date('Y-m-d');
        foreach (self::$tipos as $tipo) {
            $tabla = $tipo['tabla'];
            try {
                $total += (int)$this->db->query("SELECT COUNT(*) FROM $tabla WHERE DATE(created_at) = '$hoy'")->fetchColumn();
            } catch (Exception $e) {}
        }
        return $total;
    }
}
