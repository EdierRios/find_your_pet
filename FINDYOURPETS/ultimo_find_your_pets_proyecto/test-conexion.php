<?php
require_once 'conexion.php';

// Consulta de prueba
$resultado = $conexion->query("SELECT COUNT(*) AS total FROM usuarios");
$fila = $resultado->fetch_assoc();

echo "Conexión exitosa! Total de usuarios: " . $fila['total'];

// Mostrar información de la conexión (solo desarrollo)
echo "<pre>";
print_r($conexion->get_client_info());
print_r($conexion->host_info);
echo "</pre>";
?>