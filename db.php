<?php
// Configuración de la base de datos
$host     = 'sql102.infinityfree.com';
$db_name  = 'if0_41258297_cior_asistente';
$username = 'if0_41258297'; // Cambia esto por tu usuario de DB
$password = 'AngelaGollo15';     // Cambia esto por tu contraseña de DB
$charset  = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db_name;charset=$charset";
$options = [
  
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $username, $password, $options);
    // Si necesitas verificar la conexión, puedes descomentar la línea de abajo:
    // echo "Conexión exitosa"; 
} catch (\PDOException $e) {
    // En producción, no deberías mostrar el error detallado
    throw new \PDOException($e->getMessage(), (int)$e->getCode());
}

?>
