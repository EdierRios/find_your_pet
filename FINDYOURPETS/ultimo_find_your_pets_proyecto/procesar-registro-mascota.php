<?php
require_once 'conexion.php';

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: registro-mascota.php?error=metodo_invalido");
    exit();
}

// Lista de campos requeridos
$camposRequeridos = [
    'nombre_mascota', 'tipo_mascota', 'raza', 'edad', 
    'color', 'peso', 'nombre_dueno', 'telefono', 'email', 'direccion'
];

// Verificar campos requeridos
foreach ($camposRequeridos as $campo) {
    if (empty($_POST[$campo])) {
        header("Location: registro-mascota.php?error=campo_vacio&campo=$campo");
        exit();
    }
}

// Sanitizar y validar datos
$nombre_mascota = $conexion->real_escape_string(trim($_POST['nombre_mascota']));
$tipo_mascota = $conexion->real_escape_string(trim($_POST['tipo_mascota']));
$raza = $conexion->real_escape_string(trim($_POST['raza']));
$edad = intval($_POST['edad']);
$color = $conexion->real_escape_string(trim($_POST['color']));
$peso = floatval($_POST['peso']);
$descripcion = $conexion->real_escape_string(trim($_POST['descripcion'] ?? ''));
$nombre_dueno = $conexion->real_escape_string(trim($_POST['nombre_dueno']));
$telefono = $conexion->real_escape_string(trim($_POST['telefono']));
$email = filter_var(trim($_POST['email']), FILTER_VALIDATE_EMAIL);
$direccion = $conexion->real_escape_string(trim($_POST['direccion']));

// Validaciones adicionales
if ($edad < 0 || $edad > 30) {
    header("Location: registro-mascota.php?error=edad_invalida");
    exit();
}

if ($peso <= 0) {
    header("Location: registro-mascota.php?error=peso_invalido");
    exit();
}

if ($email === false) {
    header("Location: registro-mascota.php?error=email_invalido");
    exit();
}

// Usar sentencias preparadas para mayor seguridad
$stmt = $conexion->prepare("INSERT INTO mascotas (
    nombre_mascota, tipo_mascota, raza, edad, color, peso, 
    descripcion, nombre_dueno, telefono, email, direccion, fecha_registro
) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())");

if ($stmt === false) {
    error_log("Error al preparar la consulta: " . $conexion->error);
    header("Location: registro-mascota.php?error=error_bd");
    exit();
}

$stmt->bind_param("sssisdsssss", 
    $nombre_mascota, $tipo_mascota, $raza, $edad, $color, $peso, 
    $descripcion, $nombre_dueno, $telefono, $email, $direccion
);

if ($stmt->execute()) {
    header("Location: registro-exitoso.php");
} else {
    error_log("Error al registrar mascota: " . $stmt->error);
    header("Location: registro-mascota.php?error=error_bd");
}

$stmt->close();
$conexion->close();
exit();
?>