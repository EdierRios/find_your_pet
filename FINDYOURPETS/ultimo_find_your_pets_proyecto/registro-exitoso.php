<?php
require_once 'conexion.php';

// Obtener el ID de la última mascota registrada
$query = "SELECT * FROM mascotas ORDER BY id DESC LIMIT 1";
$result = $conexion->query($query);
$mascota = $result->fetch_assoc();

if (!$mascota) {
    header("Location: registro-mascota.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro Exitoso | Find Your Pets</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        .success-card {
            max-width: 600px;
            margin: 0 auto;
            border: none;
            box-shadow: 0 0 20px rgba(0,0,0,0.1);
        }
        .success-icon {
            font-size: 4rem;
            color: #28a745;
        }
    </style>
</head>
<body>
    <header>
        <nav class="navbar navbar-expand-lg navbar-light bg-light">
            <div class="container">
                <a class="navbar-brand" href="index.php">
                    <img src="assets/img/logo.png" alt="Logo" width="120">
                </a>
            </div>
        </nav>
    </header>

    <main class="container my-5">
        <div class="card success-card">
            <div class="card-body text-center p-5">
                <div class="success-icon mb-4">
                    <i class="bi bi-check-circle-fill"></i>
                </div>
                <h2 class="card-title mb-3">¡Registro Completado con Éxito!</h2>
                <p class="card-text mb-4">La información de tu mascota ha sido registrada correctamente en nuestro sistema.</p>
                
                <div class="card mb-4">
                    <div class="card-header bg-light">
                        <h5 class="mb-0">Detalles del Registro</h5>
                    </div>
                    <div class="card-body text-start">
                        <p><strong>ID de Registro:</strong> <?= htmlspecialchars($mascota['id']) ?></p>
                        <p><strong>Nombre de la Mascota:</strong> <?= htmlspecialchars($mascota['nombre_mascota']) ?></p>
                        <p><strong>Tipo:</strong> <?= htmlspecialchars($mascota['tipo_mascota']) ?></p>
                        <p><strong>Fecha de Registro:</strong> <?= htmlspecialchars($mascota['fecha_registro']) ?></p>
                    </div>
                </div>
                
                <div class="d-grid gap-2 d-md-flex justify-content-md-center">
                    <a href="registro-mascota.php" class="btn btn-primary me-md-2">
                        <i class="bi bi-plus-circle"></i> Registrar otra mascota
                    </a>
                    <a href="beneficios.html" class="btn btn-outline-secondary"> <!-- Cambiado a beneficios.html -->
                        <i class="bi bi-house"></i> Volver a beneficios
                    </a>
                </div>
            </div>
        </div>
    </main>

    <footer class="bg-light py-4 mt-5">
        <div class="container text-center">
            <p>&copy; <?php echo date('Y'); ?> Find Your Pets. Todos los derechos reservados.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>