<?php
/** conexion.php — Singleton de conexion PDO. */
if (!defined('DB_HOST'))    define('DB_HOST', 'sql103.infinityfree.com');
if (!defined('DB_NAME'))    define('DB_NAME', 'if0_41332607_historial_clinico');
if (!defined('DB_USER'))    define('DB_USER', 'if0_41332607');
if (!defined('DB_PASS'))    define('DB_PASS', 'TAMFvDaD0RfqX');
if (!defined('DB_CHARSET')) define('DB_CHARSET', 'utf8');

class Conexion {
    private static $instancia = null;
    private $pdo;
    private function __construct() {
        $dsn = "mysql:host=".DB_HOST.";dbname=".DB_NAME.";charset=".DB_CHARSET;
        $opciones = [PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC, PDO::ATTR_EMULATE_PREPARES=>true];
        try { $this->pdo = new PDO($dsn, DB_USER, DB_PASS, $opciones); }
        catch (PDOException $e) { die(json_encode(['error'=>'Error de conexion a la base de datos'])); }
    }
    public static function getInstance() { if (self::$instancia===null) self::$instancia=new self(); return self::$instancia; }
    public function getConexion() { return $this->pdo; }
}
