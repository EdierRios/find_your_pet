<?php
header('Content-Type: application/json');

// Validar token CSRF en producción
// session_start();
// if (!isset($_SESSION['csrf_token']) || $_POST['token'] !== $_SESSION['csrf_token']) {
//     http_response_code(403);
//     die(json_encode(['success' => false, 'message' => 'Token inválido']));
// }

try {
    $data = json_decode(file_get_contents('php://input'), true);
    $email = filter_var($data['email'], FILTER_VALIDATE_EMAIL);
    
    if (!$email) {
        throw new Exception("Email inválido");
    }
    
    // Aquí iría el código para enviar el email real
    // Ejemplo con PHPMailer o función mail()
    
    // Simulación de envío exitoso
    sleep(1); // Simular tiempo de procesamiento
    
    echo json_encode([
        'success' => true,
        'message' => 'Correo reenviado exitosamente'
    ]);
    
} catch (Exception $e) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}