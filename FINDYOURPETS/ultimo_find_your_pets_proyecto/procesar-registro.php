<?php
require_once 'conexion.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Obtener y sanitizar datos
    $nombre = $conexion->real_escape_string($_POST['nombre']);
    $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
    $telefono = $conexion->real_escape_string($_POST['telefono']);
    $tipo_usuario = $conexion->real_escape_string($_POST['tipo_usuario']);
    
    // Hash seguro para la contraseña
    $password_hash = password_hash($_POST['password'], PASSWORD_DEFAULT);
    
    // Insertar datos
    $stmt = $conexion->prepare("INSERT INTO usuarios (nombre, email, telefono, password, tipo_usuario) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $nombre, $email, $telefono, $password_hash, $tipo_usuario);
    
    if ($stmt->execute()) {
        // Registro exitoso
        header("Location: registro-exitoso.html");
    } else {
        // Error en la inserción
        header("Location: registro.html?error=1");
    }
    
    $stmt->close();
} else {
    // Si alguien accede directamente al script
    header("Location: registro.html");
}
exit();
?>