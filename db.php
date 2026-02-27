<?php
// Configuración de la base de datos
$host     = 'localhost';
$db_name  = 'cior_asistente';
$username = 'root'; // Cambia esto por tu usuario de DB
$password = '';     // Cambia esto por tu contraseña de DB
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