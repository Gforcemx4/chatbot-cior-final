<?php
include 'db.php'; // Tu archivo de conexión PDO

// 1. Recibir el mensaje de WhatsApp (AutoResponder lo envía como 'query')
$mensajeUsuario = isset($_GET['query']) ? mb_strtolower($_GET['query']) : '';
$respuestaBot = "Lo siento, no entendí tu pregunta. Intenta con palabras como: Horario, Inscripción o Ubicación.";

if (!empty($mensajeUsuario)) {
    // 2. Consultar la base de datos
    $stmt = $pdo->query("SELECT palabra_clave, respuesta FROM respuestas");
    $filas = $stmt->fetchAll();

    foreach ($filas as $fila) {
        // Si la palabra clave está dentro del mensaje recibido
        if (strpos($mensajeUsuario, mb_strtolower($fila['palabra_clave'])) !== false) {
            $respuestaBot = $fila['respuesta'];
            break;
        }
    }
}

// 3. Formato JSON que requiere la App AutoResponder
header('Content-Type: application/json');
echo json_encode([
    "replies" => [
        ["message" => $respuestaBot]
    ]
]);