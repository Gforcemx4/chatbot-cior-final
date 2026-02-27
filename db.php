<?php
// Configuración dinámica
$host     = getenv('DB_HOST')     ?: 'sql102.infinityfree.com';
$db_name  = getenv('DB_NAME')     ?: 'if0_41258297_cior_asistente';
$username = getenv('DB_USER')     ?: 'if0_41258297'; 
$password = getenv('DB_PASSWORD') ?: 'AngelaGollo15';
$charset  = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db_name;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $username, $password, $options);
} catch (\PDOException $e) {
    error_log($e->getMessage());
    exit("Error de conexión. Revisa los logs de Render.");
}
?>

