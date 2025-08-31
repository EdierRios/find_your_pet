<?php
require_once 'conexion.php';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro de Mascota | Find Your Pets</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        .form-container {
            background-color: #f8f9fa;
            border-radius: 10px;
            padding: 30px;
            box-shadow: 0 0 15px rgba(0,0,0,0.1);
        }
        .required-field::after {
            content: " *";
            color: #dc3545;
        }
        .invalid-feedback {
            display: none;
            color: #dc3545;
            font-size: 0.875em;
        }
        .was-validated .form-control:invalid ~ .invalid-feedback,
        .was-validated .form-select:invalid ~ .invalid-feedback,
        .was-validated .form-check-input:invalid ~ .invalid-feedback {
            display: block;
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
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav ms-auto">
                        <li class="nav-item">
                            <a class="nav-link" href="index.php">Inicio</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="beneficios.php">Beneficios</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link active" href="registro-mascota.php">Registrar Mascota</a>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>
    </header>

    <main class="container my-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <h1 class="text-center mb-4">Registro de Mascota</h1>
                
                <?php if (isset($_GET['exito']) && $_GET['exito'] == 'true'): ?>
                <div class="alert alert-success alert-dismissible fade show">
                    <strong>¡Registro exitoso!</strong> Tu mascota ha sido registrada correctamente.
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
                <?php endif; ?>
                
                <?php if (isset($_GET['error'])): ?>
                <div class="alert alert-danger alert-dismissible fade show">
                    <?php
                    $errores = [
                        'campo_vacio' => 'Faltan campos obligatorios por completar',
                        'edad_invalida' => 'La edad debe estar entre 0 y 30 años',
                        'peso_invalido' => 'El peso debe ser un número positivo',
                        'email_invalido' => 'El correo electrónico no es válido',
                        'error_bd' => 'Error al guardar en la base de datos. Intente nuevamente.'
                    ];
                    echo $errores[$_GET['error']] ?? 'Error en el registro';
                    ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
                <?php endif; ?>

                <div class="form-container">
                    <form action="procesar-registro-mascota.php" method="POST" class="row g-3 needs-validation" novalidate>
                        <!-- Información de la Mascota -->
                        <h4 class="mb-3 border-bottom pb-2">Información de la Mascota</h4>
                        
                        <div class="col-md-6">
                            <label for="nombre_mascota" class="form-label required-field">Nombre</label>
                            <input type="text" class="form-control" id="nombre_mascota" name="nombre_mascota" required>
                            <div class="invalid-feedback">
                                Por favor ingresa el nombre de tu mascota.
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <label for="tipo_mascota" class="form-label required-field">Tipo</label>
                            <select class="form-select" id="tipo_mascota" name="tipo_mascota" required>
                                <option value="" selected disabled>Seleccione...</option>
                                <option value="perro">Perro</option>
                                <option value="gato">Gato</option>
                                <option value="ave">Ave</option>
                                <option value="roedor">Roedor</option>
                                <option value="otro">Otro</option>
                            </select>
                            <div class="invalid-feedback">
                                Por favor selecciona el tipo de mascota.
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <label for="raza" class="form-label required-field">Raza</label>
                            <input type="text" class="form-control" id="raza" name="raza" required>
                            <div class="invalid-feedback">
                                Por favor ingresa la raza de tu mascota.
                            </div>
                        </div>
                        
                        <div class="col-md-3">
                            <label for="edad" class="form-label required-field">Edad (años)</label>
                            <input type="number" class="form-control" id="edad" name="edad" min="0" max="30" required>
                            <div class="invalid-feedback">
                                La edad debe ser entre 0 y 30 años.
                            </div>
                        </div>
                        
                        <div class="col-md-3">
                            <label for="peso" class="form-label required-field">Peso (kg)</label>
                            <input type="number" class="form-control" id="peso" name="peso" step="0.1" min="0.1" required>
                            <div class="invalid-feedback">
                                Por favor ingresa un peso válido.
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <label for="color" class="form-label required-field">Color</label>
                            <input type="text" class="form-control" id="color" name="color" required>
                            <div class="invalid-feedback">
                                Por favor ingresa el color de tu mascota.
                            </div>
                        </div>
                        
                        <div class="col-12">
                            <label for="descripcion" class="form-label">Descripción/Características especiales</label>
                            <textarea class="form-control" id="descripcion" name="descripcion" rows="3"></textarea>
                        </div>
                        
                        <!-- Información del Dueño -->
                        <h4 class="mt-4 mb-3 border-bottom pb-2">Información del Dueño</h4>
                        
                        <div class="col-md-6">
                            <label for="nombre_dueno" class="form-label required-field">Nombre completo</label>
                            <input type="text" class="form-control" id="nombre_dueno" name="nombre_dueno" required>
                            <div class="invalid-feedback">
                                Por favor ingresa tu nombre completo.
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <label for="telefono" class="form-label required-field">Teléfono</label>
                            <input type="tel" class="form-control" id="telefono" name="telefono" required>
                            <div class="invalid-feedback">
                                Por favor ingresa un número de teléfono válido.
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <label for="email" class="form-label required-field">Email</label>
                            <input type="email" class="form-control" id="email" name="email" required>
                            <div class="invalid-feedback">
                                Por favor ingresa un correo electrónico válido.
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <label for="direccion" class="form-label required-field">Dirección</label>
                            <input type="text" class="form-control" id="direccion" name="direccion" required>
                            <div class="invalid-feedback">
                                Por favor ingresa tu dirección.
                            </div>
                        </div>
                        
                        <!-- Términos y condiciones -->
                        <div class="col-12 mt-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="terminos" name="terminos" required>
                                <label class="form-check-label" for="terminos">
                                    Acepto los <a href="#" data-bs-toggle="modal" data-bs-target="#terminosModal">términos y condiciones</a>
                                </label>
                                <div class="invalid-feedback">
                                    Debes aceptar los términos y condiciones.
                                </div>
                            </div>
                        </div>
                        
                        <!-- Botones -->
                        <div class="col-12 text-center mt-4">
                            <button type="submit" class="btn btn-primary btn-lg px-4">
                                <i class="bi bi-save"></i> Registrar Mascota
                            </button>
                            <button type="reset" class="btn btn-outline-secondary btn-lg ms-2">
                                <i class="bi bi-eraser"></i> Limpiar
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </main>

    <!-- Modal Términos y Condiciones -->
    <div class="modal fade" id="terminosModal" tabindex="-1" aria-labelledby="terminosModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="terminosModalLabel">Términos y Condiciones</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <h6>Política de Privacidad</h6>
                    <p>Toda la información proporcionada será utilizada únicamente para fines de registro y atención veterinaria. Nos comprometemos a proteger tus datos personales.</p>
                    
                    <h6 class="mt-4">Responsabilidades</h6>
                    <p>El dueño es responsable de la veracidad de la información proporcionada sobre la mascota.</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-primary" data-bs-dismiss="modal">Aceptar</button>
                </div>
            </div>
        </div>
    </div>

    <footer class="bg-light py-4 mt-5">
        <div class="container text-center">
            <p>&copy; <?php echo date('Y'); ?> Find Your Pets. Todos los derechos reservados.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Validación del formulario
        (function () {
            'use strict'
            const forms = document.querySelectorAll('.needs-validation')
            
            Array.from(forms).forEach(form => {
                form.addEventListener('submit', event => {
                    if (!form.checkValidity()) {
                        event.preventDefault()
                        event.stopPropagation()
                    }
                    form.classList.add('was-validated')
                }, false)
            })
        })()
    </script>
</body>
</html>