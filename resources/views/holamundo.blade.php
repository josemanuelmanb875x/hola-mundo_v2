<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hola Mundo - Negro/Azul</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        :root {
            --azul-celeste: #00d4ff;
            --azul-oscuro: #0096c7;
            --fondo-oscuro: #1a1a1a;
        }
        body {
            background-color: var(--fondo-oscuro);
            color: white !important; /* Fuerza texto blanco */
        }
        .hero-section {
            background: linear-gradient(135deg, #0a0a0a 0%, var(--azul-oscuro) 100%);
            padding: 6rem 0;
            border-bottom: 3px solid var(--azul-celeste);
        }
        .card {
            background-color: #252525;
            border: none;
            box-shadow: 0 0 20px rgba(0, 212, 255, 0.15);
        }
        .btn-azul {
            background-color: var(--azul-celeste);
            color: #111 !important;
            font-weight: 600;
        }
        .btn-outline-azul {
            border: 2px solid var(--azul-celeste);
            color: var(--azul-celeste) !important;
        }
        .btn-outline-azul:hover {
            background-color: var(--azul-celeste);
            color: #111 !important;
        }
        .text-azul {
            color: var(--azul-celeste) !important;
        }
    </style>
</head>
<body>
    <!-- Hero Section -->
    <section class="hero-section text-center">
        <div class="container">
            <h1 class="display-4 fw-bold mb-3 text-white"><i class="fas fa-code text-azul"></i> ¡Hola Mundo!</h1>
            <p class="lead text-white-50">Diseño moderno en Laravel</p>
        </div>
    </section>

    <!-- Contenido Principal -->
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card p-4 mb-5">
                    <div class="card-body text-center">
                        <i class="fab fa-laravel text-azul mb-4" style="font-size: 3rem;"></i>
                        <h2 class="text-white mb-3">¡Bienvenido a <span class="text-azul">Laravel</span>!</h2>
                        <p class="text-white-50 mb-4">
                            Plantilla con combinación oscura y toques azules
                        </p>
                        <div class="d-flex justify-content-center gap-3">
                            <a href="#" class="btn btn-azul px-4">
                                <i class="fas fa-book me-2"></i> Documentación
                            </a>
                            <a href="#" class="btn btn-outline-azul px-4">
                                <i class="fas fa-video me-2"></i> Tutoriales
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="py-4 bg-black text-center">
        <div class="container">
            <p class="mb-0 text-white-50">
                Creado con <i class="fas fa-heart text-danger"></i> usando Laravel
            </p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>