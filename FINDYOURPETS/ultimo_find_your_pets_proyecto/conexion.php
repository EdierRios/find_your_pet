<?php
if (basename($_SERVER['PHP_SELF']) == 'conexion.php') {
    header('HTTP/1.0 403 Forbidden');
    die('Acceso prohibido');
}

// Resto del código de conexión...

// Configuración de la conexión
define('DB_HOST', 'localhost');
define('DB_USER', 'usuarios');
define('DB_PASS', 'tu_contraseña_segura'); // Usa la misma contraseña que creaste
define('DB_NAME', 'find_your_pets');

// Establecer conexión con manejo de errores
try {
    $conexion = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    
    // Verificar conexión
    if ($conexion->connect_error) {
        throw new Exception("Error de conexión: " . $conexion->connect_error);
    }
    
    // Configurar charset
    $conexion->set_charset("utf8mb4");
    
    // Opcional: Configurar zona horaria
    $conexion->query("SET time_zone = '-05:00'"); // Ajusta según tu ubicación
    
} catch (Exception $e) {
    // Registrar error en archivo de log
    error_log("[" . date('Y-m-d H:i:s') . "] Error DB: " . $e->getMessage() . "\n", 3, "errores_db.log");
    
    // Mostrar mensaje genérico al usuario
    die("Lo sentimos, estamos experimentando problemas técnicos. Por favor intenta más tarde.");
}

// Función para cerrar conexión automáticamente al terminar el script
register_shutdown_function(function() {
    global $conexion;
    if (isset($conexion) && $conexion instanceof mysqli) {
        $conexion->close();
    }
});
?>