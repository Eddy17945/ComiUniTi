<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Comercio Universitario - Plataforma de Ventas Entre Estudiantes</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.10.0/font/bootstrap-icons.min.css" rel="stylesheet">
    
    <style>
        body {
            background-color: #f8f9fa;
        }

        .navbar-brand {
            font-weight: bold;
        }

        /* Colores por integrante */
        .color-bastidas { 
            background: linear-gradient(135deg, #e3f2fd 0%, #bbdefb 100%);
            border-left: 5px solid #2196F3;
        }
        .color-crespo { 
            background: linear-gradient(135deg, #e8f5e8 0%, #c8e6c9 100%);
            border-left: 5px solid #4CAF50;
        }
        .color-tamara { 
            background: linear-gradient(135deg, #fff3e0 0%, #ffe0b2 100%);
            border-left: 5px solid #FF9800;
        }
        .color-michael { 
            background: linear-gradient(135deg, #fce4ec 0%, #f8bbd9 100%);
            border-left: 5px solid #E91E63;
        }
        .color-wilson { 
            background: linear-gradient(135deg, #f3e5f5 0%, #e1bee7 100%);
            border-left: 5px solid #9C27B0;
        }

        .user-story-card {
            transition: all 0.3s ease;
            height: 100%;
        }

        .user-story-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.15);
        }

        .role-badge {
            font-size: 0.75em;
        }

        .priority-badge {
            font-size: 0.8em;
        }

        .card-header-custom {
            border-bottom: 2px solid rgba(0,0,0,0.1);
            font-weight: bold;
        }

        .interface-card {
            transition: all 0.3s ease;
            height: 100%;
        }

        .interface-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(0,0,0,0.15);
        }

        .interface-card img {
            border-radius: 8px;
            transition: transform 0.3s ease;
        }

        .interface-card:hover img {
            transform: scale(1.02);
        }
    </style>
</head>
<body>

    <!-- Header -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
        <div class="container">s
            <a class="navbar-brand" href="#">
                <i class="bi bi-shop me-2"></i>
                Sistema de Comercio Universitario (ComUniTi)
            </a>
            <div class="navbar-nav ms-auto">
                <a class="nav-link" href="#" onclick="showSection('user-stories')">
                    <i class="bi bi-person-lines-fill me-1"></i>Historias de Usuario
                </a>
                <a class="nav-link" href="#" onclick="showSection('interfaces')">
                    <i class="bi bi-palette me-1"></i>Diseño de Interfaces
                </a>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="container">
        <main id="main-content"></main>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
    
    <script>
        const userStoriesHTML = `
            <div class="text-center mb-5">
                <h1 class="display-4 text-primary mb-3">
                    <i class="bi bi-person-lines-fill me-3"></i>Historias de Usuario
                </h1>
                <p class="lead text-muted">Plataforma de Ventas Entre Estudiantes</p>
            </div>
            
            <div class="row g-4">
                <!-- Bastidas Eddy - Ingeniero de Sistemas -->
                <div class="col-lg-4 col-md-6">
                    <div class="card user-story-card color-bastidas h-100">
                        <div class="card-header card-header-custom d-flex justify-content-between align-items-center">
                            <span><i class="bi bi-gear-fill me-2"></i>Bastidas Eddy</span>
                            <span class="badge bg-primary role-badge">Ing. Sistemas</span>
                        </div>
                        <div class="card-body">
                            <p class="card-text">
                                <strong class="text-primary">Como</strong> administrador del sistema,<br>
                                <strong class="text-primary">Quiero</strong> implementar un sistema de autenticación con JWT y verificación en dos pasos,<br>
                                <strong class="text-primary">Para</strong> garantizar la seguridad de las cuentas de estudiantes y prevenir accesos no autorizados.
                            </p>
                        </div>
                        <div class="card-footer bg-transparent">
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="badge bg-danger priority-badge">Alta Prioridad</span>
                                <small class="text-muted">Sprint 1 | 8 pts</small>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="card user-story-card color-bastidas h-100">
                        <div class="card-header card-header-custom d-flex justify-content-between align-items-center">
                            <span><i class="bi bi-gear-fill me-2"></i>Bastidas Eddy</span>
                            <span class="badge bg-primary role-badge">Ing. Sistemas</span>
                        </div>
                        <div class="card-body">
                            <p class="card-text">
                                <strong class="text-primary">Como</strong> administrador técnico,<br>
                                <strong class="text-primary">Quiero</strong> configurar un sistema de logs detallados y monitoreo en tiempo real,<br>
                                <strong class="text-primary">Para</strong> detectar anomalías en las transacciones y mantener la integridad del sistema.
                            </p>
                        </div>
                        <div class="card-footer bg-transparent">
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="badge bg-warning priority-badge">Media Prioridad</span>
                                <small class="text-muted">Sprint 2 | 5 pts</small>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="card user-story-card color-bastidas h-100">
                        <div class="card-header card-header-custom d-flex justify-content-between align-items-center">
                            <span><i class="bi bi-gear-fill me-2"></i>Bastidas Eddy</span>
                            <span class="badge bg-primary role-badge">Ing. Sistemas</span>
                        </div>
                        <div class="card-body">
                            <p class="card-text">
                                <strong class="text-primary">Como</strong> arquitecto de software,<br>
                                <strong class="text-primary">Quiero</strong> diseñar una API RESTful escalable con documentación Swagger,<br>
                                <strong class="text-primary">Para</strong> facilitar la integración con aplicaciones móviles y garantizar el crecimiento del sistema.
                            </p>
                        </div>
                        <div class="card-footer bg-transparent">
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="badge bg-danger priority-badge">Alta Prioridad</span>
                                <small class="text-muted">Sprint 1 | 13 pts</small>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Crespo Karla - Analista de Sistemas -->
                <div class="col-lg-4 col-md-6">
                    <div class="card user-story-card color-crespo h-100">
                        <div class="card-header card-header-custom d-flex justify-content-between align-items-center">
                            <span><i class="bi bi-graph-up me-2"></i>Crespo Karla</span>
                            <span class="badge bg-success role-badge">Analista Sistemas</span>
                        </div>
                        <div class="card-body">
                            <p class="card-text">
                                <strong class="text-success">Como</strong> analista de sistemas,<br>
                                <strong class="text-success">Quiero</strong> implementar interfaces intuitivas con navegación clara y consistente,<br>
                                <strong class="text-success">Para</strong> que los estudiantes puedan realizar compras y ventas sin necesidad de capacitación previa.
                            </p>
                        </div>
                        <div class="card-footer bg-transparent">
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="badge bg-danger priority-badge">Alta Prioridad</span>
                                <small class="text-muted">Sprint 1 | 8 pts</small>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="card user-story-card color-crespo h-100">
                        <div class="card-header card-header-custom d-flex justify-content-between align-items-center">
                            <span><i class="bi bi-graph-up me-2"></i>Crespo Karla</span>
                            <span class="badge bg-success role-badge">Analista Sistemas</span>
                        </div>
                        <div class="card-body">
                            <p class="card-text">
                                <strong class="text-success">Como</strong> especialista en UX/UI,<br>
                                <strong class="text-success">Quiero</strong> diseñar un sistema de notificaciones push y email inteligente,<br>
                                <strong class="text-success">Para</strong> mantener a los usuarios informados sobre ofertas, mensajes y estados de transacciones sin saturarlos.
                            </p>
                        </div>
                        <div class="card-footer bg-transparent">
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="badge bg-warning priority-badge">Media Prioridad</span>
                                <small class="text-muted">Sprint 2 | 5 pts</small>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="card user-story-card color-crespo h-100">
                        <div class="card-header card-header-custom d-flex justify-content-between align-items-center">
                            <span><i class="bi bi-graph-up me-2"></i>Crespo Karla</span>
                            <span class="badge bg-success role-badge">Analista Sistemas</span>
                        </div>
                        <div class="card-body">
                            <p class="card-text">
                                <strong class="text-success">Como</strong> responsable de experiencia de usuario,<br>
                                <strong class="text-success">Quiero</strong> crear un dashboard administrativo con métricas en tiempo real,<br>
                                <strong class="text-success">Para</strong> que los moderadores puedan gestionar reportes, usuarios y transacciones de manera eficiente.
                            </p>
                        </div>
                        <div class="card-footer bg-transparent">
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="badge bg-warning priority-badge">Media Prioridad</span>
                                <small class="text-muted">Sprint 3 | 8 pts</small>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Tamara Becerra - Desarrolladora Backend -->
                <div class="col-lg-4 col-md-6">
                    <div class="card user-story-card color-tamara h-100">
                        <div class="card-header card-header-custom d-flex justify-content-between align-items-center">
                            <span><i class="bi bi-server me-2"></i>Tamara Becerra</span>
                            <span class="badge bg-warning text-dark role-badge">Dev Backend</span>
                        </div>
                        <div class="card-body">
                            <p class="card-text">
                                <strong class="text-warning">Como</strong> desarrolladora backend,<br>
                                <strong class="text-warning">Quiero</strong> implementar un sistema de gestión de inventario con control de stock automático,<br>
                                <strong class="text-warning">Para</strong> evitar sobreventa de productos y mantener la consistencia de datos en tiempo real.
                            </p>
                        </div>
                        <div class="card-footer bg-transparent">
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="badge bg-danger priority-badge">Alta Prioridad</span>
                                <small class="text-muted">Sprint 2 | 13 pts</small>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="card user-story-card color-tamara h-100">
                        <div class="card-header card-header-custom d-flex justify-content-between align-items-center">
                            <span><i class="bi bi-server me-2"></i>Tamara Becerra</span>
                            <span class="badge bg-warning text-dark role-badge">Dev Backend</span>
                        </div>
                        <div class="card-body">
                            <p class="card-text">
                                <strong class="text-warning">Como</strong> especialista en bases de datos,<br>
                                <strong class="text-warning">Quiero</strong> diseñar un sistema de búsqueda avanzada con filtros inteligentes y indexación,<br>
                                <strong class="text-warning">Para</strong> que los estudiantes encuentren productos específicos rápidamente entre miles de publicaciones.
                            </p>
                        </div>
                        <div class="card-footer bg-transparent">
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="badge bg-warning priority-badge">Media Prioridad</span>
                                <small class="text-muted">Sprint 2 | 8 pts</small>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="card user-story-card color-tamara h-100">
                        <div class="card-header card-header-custom d-flex justify-content-between align-items-center">
                            <span><i class="bi bi-server me-2"></i>Tamara Becerra</span>
                            <span class="badge bg-warning text-dark role-badge">Dev Backend</span>
                        </div>
                        <div class="card-body">
                            <p class="card-text">
                                <strong class="text-warning">Como</strong> ingeniera de datos,<br>
                                <strong class="text-warning">Quiero</strong> implementar un sistema de recomendaciones basado en machine learning,<br>
                                <strong class="text-warning">Para</strong> sugerir productos relevantes y aumentar las ventas entre estudiantes con intereses similares.
                            </p>
                        </div>
                        <div class="card-footer bg-transparent">
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="badge bg-secondary priority-badge">Baja Prioridad</span>
                                <small class="text-muted">Sprint 4 | 13 pts</small>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Michael Plaza - Especialista en Seguridad -->
                <div class="col-lg-4 col-md-6">
                    <div class="card user-story-card color-michael h-100">
                        <div class="card-header card-header-custom d-flex justify-content-between align-items-center">
                            <span><i class="bi bi-shield-check me-2"></i>Michael Plaza</span>
                            <span class="badge bg-danger role-badge">Seg. Sistemas</span>
                        </div>
                        <div class="card-body">
                            <p class="card-text">
                                <strong style="color: #E91E63;">Como</strong> especialista en seguridad,<br>
                                <strong style="color: #E91E63;">Quiero</strong> implementar un sistema de validación de identidad estudiantil integrado con registros universitarios,<br>
                                <strong style="color: #E91E63;">Para</strong> garantizar que solo estudiantes verificados puedan acceder a la plataforma.
                            </p>
                        </div>
                        <div class="card-footer bg-transparent">
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="badge bg-danger priority-badge">Alta Prioridad</span>
                                <small class="text-muted">Sprint 1 | 8 pts</small>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="card user-story-card color-michael h-100">
                        <div class="card-header card-header-custom d-flex justify-content-between align-items-center">
                            <span><i class="bi bi-shield-check me-2"></i>Michael Plaza</span>
                            <span class="badge bg-danger role-badge">Seg. Sistemas</span>
                        </div>
                        <div class="card-body">
                            <p class="card-text">
                                <strong style="color: #E91E63;">Como</strong> administrador de seguridad,<br>
                                <strong style="color: #E91E63;">Quiero</strong> crear un sistema de moderación con IA para detectar productos prohibidos y contenido inapropiado,<br>
                                <strong style="color: #E91E63;">Para</strong> mantener un ambiente seguro y cumplir con las políticas universitarias.
                            </p>
                        </div>
                        <div class="card-footer bg-transparent">
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="badge bg-danger priority-badge">Alta Prioridad</span>
                                <small class="text-muted">Sprint 2 | 13 pts</small>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="card user-story-card color-michael h-100">
                        <div class="card-header card-header-custom d-flex justify-content-between align-items-center">
                            <span><i class="bi bi-shield-check me-2"></i>Michael Plaza</span>
                            <span class="badge bg-danger role-badge">Seg. Sistemas</span>
                        </div>
                        <div class="card-body">
                            <p class="card-text">
                                <strong style="color: #E91E63;">Como</strong> auditor de sistemas,<br>
                                <strong style="color: #E91E63;">Quiero</strong> implementar un sistema de trazabilidad completa de transacciones con firma digital,<br>
                                <strong style="color: #E91E63;">Para</strong> resolver disputas comerciales y mantener un historial inmutable de todas las operaciones.
                            </p>
                        </div>
                        <div class="card-footer bg-transparent">
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="badge bg-warning priority-badge">Media Prioridad</span>
                                <small class="text-muted">Sprint 3 | 8 pts</small>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Morales Wilson - Desarrollador Frontend -->
                <div class="col-lg-4 col-md-6">
                    <div class="card user-story-card color-wilson h-100">
                        <div class="card-header card-header-custom d-flex justify-content-between align-items-center">
                            <span><i class="bi bi-palette me-2"></i>Morales Wilson</span>
                            <span class="badge bg-purple role-badge" style="background-color: #9C27B0;">Dev Frontend</span>
                        </div>
                        <div class="card-body">
                            <p class="card-text">
                                <strong style="color: #9C27B0;">Como</strong> desarrollador frontend,<br>
                                <strong style="color: #9C27B0;">Quiero</strong> crear una aplicación web progresiva (PWA) responsive con modo offline,<br>
                                <strong style="color: #9C27B0;">Para</strong> que los estudiantes puedan usar la plataforma desde cualquier dispositivo sin conexión constante.
                            </p>
                        </div>
                        <div class="card-footer bg-transparent">
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="badge bg-danger priority-badge">Alta Prioridad</span>
                                <small class="text-muted">Sprint 1 | 13 pts</small>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="card user-story-card color-wilson h-100">
                        <div class="card-header card-header-custom d-flex justify-content-between align-items-center">
                            <span><i class="bi bi-palette me-2"></i>Morales Wilson</span>
                            <span class="badge bg-purple role-badge" style="background-color: #9C27B0;">Dev Frontend</span>
                        </div>
                        <div class="card-body">
                            <p class="card-text">
                                <strong style="color: #9C27B0;">Como</strong> especialista en interfaces,<br>
                                <strong style="color: #9C27B0;">Quiero</strong> implementar un chat en tiempo real con notificaciones instantáneas entre compradores y vendedores,<br>
                                <strong style="color: #9C27B0;">Para</strong> facilitar la negociación y coordinación de entregas de manera fluida.
                            </p>
                        </div>
                        <div class="card-footer bg-transparent">
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="badge bg-warning priority-badge">Media Prioridad</span>
                                <small class="text-muted">Sprint 2 | 8 pts</small>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="card user-story-card color-wilson h-100">
                        <div class="card-header card-header-custom d-flex justify-content-between align-items-center">
                            <span><i class="bi bi-palette me-2"></i>Morales Wilson</span>
                            <span class="badge bg-purple role-badge" style="background-color: #9C27B0;">Dev Frontend</span>
                        </div>
                        <div class="card-body">
                            <p class="card-text">
                                <strong style="color: #9C27B0;">Como</strong> desarrollador de experiencia móvil,<br>
                                <strong style="color: #9C27B0;">Quiero</strong> integrar funcionalidades de cámara y geolocalización nativas,<br>
                                <strong style="color: #9C27B0;">Para</strong> permitir publicación rápida de productos con fotos de calidad y ubicación automática del vendedor.
                            </p>
                        </div>
                        <div class="card-footer bg-transparent">
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="badge bg-warning priority-badge">Media Prioridad</span>
                                <small class="text-muted">Sprint 3 | 8 pts</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        `;

        const interfacesHTML = `
            <div class="text-center mb-5">
                <h1 class="display-4 text-primary mb-3">
                    <i class="bi bi-palette me-3"></i>Diseño de Interfaces
                </h1>
                <p class="lead text-muted">Plataforma de Ventas Entre Estudiantes</p>
            </div>
            
            <div class="row g-4">
                <div class="col-lg-4 col-md-6">
                    <div class="card interface-card color-bastidas h-100">
                        <img src="https://via.placeholder.com/400x250/2196F3/FFFFFF?text=Login+Seguro+JWT" class="card-img-top" alt="Interfaz de autenticación segura">
                        <div class="card-body text-center">
                            <h5 class="card-title"><i class="bi bi-shield-lock me-2"></i>Autenticación Segura</h5>
                            <p class="card-text">Sistema de autenticación con verificación en dos pasos y recuperación segura de cuenta para estudiantes verificados.</p>
                        </div>
                        <div class="card-footer bg-transparent text-center">
                            <small class="text-muted"><i class="bi bi-person-badge me-1"></i>Diseñador: Bastidas Eddy</small>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-4 col-md-6">
                    <div class="card interface-card color-crespo h-100">
                        <img src="https://via.placeholder.com/400x250/4CAF50/FFFFFF?text=Dashboard+Analytics" class="card-img-top" alt="Dashboard administrativo">
                        <div class="card-body text-center">
                            <h5 class="card-title"><i class="bi bi-speedometer2 me-2"></i>Dashboard Administrativo</h5>
                            <p class="card-text">Panel de control administrativo con métricas en tiempo real, gestión de usuarios y moderación de contenido.</p>
                        </div>
                        <div class="card-footer bg-transparent text-center">
                            <small class="text-muted"><i class="bi bi-person-badge me-1"></i>Diseñadora: Crespo Karla</small>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-4 col-md-6">
                    <div class="card interface-card color-tamara h-100">
                        <img src="https://via.placeholder.com/400x250/FF9800/FFFFFF?text=Smart+Search+ML" class="card-img-top" alt="Catálogo de productos con búsqueda avanzada">
                        <div class="card-body text-center">
                            <h5 class="card-title"><i class="bi bi-search me-2"></i>Búsqueda Inteligente</h5>
                            <p class="card-text">Interfaz de catálogo con sistema de búsqueda inteligente, filtros avanzados y recomendaciones personalizadas con ML.</p>
                        </div>
                        <div class="card-footer bg-transparent text-center">
                            <small class="text-muted"><i class="bi bi-person-badge me-1"></i>Diseñadora: Tamara Becerra</small>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="card interface-card color-michael h-100">
                        <img src="https://via.placeholder.com/400x250/E91E63/FFFFFF?text=Student+Verification" class="card-img-top" alt="Sistema de verificación estudiantil">
                        <div class="card-body text-center">
                            <h5 class="card-title"><i class="bi bi-patch-check me-2"></i>Verificación Estudiantil</h5>
                            <p class="card-text">Proceso de verificación de identidad estudiantil integrado con bases de datos universitarias oficiales y IA de moderación.</p>
                        </div>
                        <div class="card-footer bg-transparent text-center">
                            <small class="text-muted"><i class="bi bi-person-badge me-1"></i>Diseñador: Michael Plaza</small>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="card interface-card color-wilson h-100">
                        <img src="https://via.placeholder.com/400x250/9C27B0/FFFFFF?text=Real+Time+Chat" class="card-img-top" alt="Sistema de chat integrado">
                        <div class="card-body text-center">
                            <h5 class="card-title"><i class="bi bi-chat-dots me-2"></i>Chat en Tiempo Real</h5>
                            <p class="card-text">Interfaz de chat en tiempo real entre compradores y vendedores con notificaciones push y historial de conversaciones.</p>
                        </div>
                        <div class="card-footer bg-transparent text-center">
                            <small class="text-muted"><i class="bi bi-person-badge me-1"></i>Diseñador: Morales Wilson</small>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="card interface-card color-bastidas h-100">
                        <img src="https://via.placeholder.com/400x250/2196F3/FFFFFF?text=API+Monitor+Logs" class="card-img-top" alt="Monitor de API y logs del sistema">
                        <div class="card-body text-center">
                            <h5 class="card-title"><i class="bi bi-bar-chart me-2"></i>Monitor del Sistema</h5>
                            <p class="card-text">Panel de monitoreo técnico con logs del sistema, métricas de rendimiento y alertas automáticas para administradores.</p>
                        </div>
                        <div class="card-footer bg-transparent text-center">
                            <small class="text-muted"><i class="bi bi-person-badge me-1"></i>Diseñador: Bastidas Eddy</small>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="card interface-card color-wilson h-100">
                        <img src="https://via.placeholder.com/400x250/9C27B0/FFFFFF?text=PWA+Mobile+App" class="card-img-top" alt="Aplicación web progresiva">
                        <div class="card-body text-center">
                            <h5 class="card-title"><i class="bi bi-phone me-2"></i>App Móvil PWA</h5>
                            <p class="card-text">Aplicación web progresiva con modo offline, cámara integrada y geolocalización para publicación rápida de productos.</p>
                        </div>
                        <div class="card-footer bg-transparent text-center">
                            <small class="text-muted"><i class="bi bi-person-badge me-1"></i>Diseñador: Morales Wilson</small>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="card interface-card color-crespo h-100">
                        <img src="https://via.placeholder.com/400x250/4CAF50/FFFFFF?text=Smart+Notifications" class="card-img-top" alt="Sistema de notificaciones inteligentes">
                        <div class="card-body text-center">
                            <h5 class="card-title"><i class="bi bi-bell me-2"></i>Notificaciones Inteligentes</h5>
                            <p class="card-text">Sistema de notificaciones push y email personalizadas con IA para mantener usuarios informados sin saturarlos.</p>
                        </div>
                        <div class="card-footer bg-transparent text-center">
                            <small class="text-muted"><i class="bi bi-person-badge me-1"></i>Diseñadora: Crespo Karla</small>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="card interface-card color-michael h-100">
                        <img src="https://via.placeholder.com/400x250/E91E63/FFFFFF?text=Blockchain+Audit" class="card-img-top" alt="Sistema de trazabilidad blockchain">
                        <div class="card-body text-center">
                            <h5 class="card-title"><i class="bi bi-shield-shaded me-2"></i>Trazabilidad Blockchain</h5>
                            <p class="card-text">Sistema de trazabilidad completa con firma digital y registro inmutable de transacciones para resolver disputas.</p>
                        </div>
                        <div class="card-footer bg-transparent text-center">
                            <small class="text-muted"><i class="bi bi-person-badge me-1"></i>Diseñador: Michael Plaza</small>
                        </div>
                    </div>
                </div>
            </div>
        `;
        
        // Función para mostrar la sección correcta
        function showSection(section) {
            const mainContent = document.getElementById('main-content');
            if (section === 'user-stories') {
                mainContent.innerHTML = userStoriesHTML;
            } else if (section === 'interfaces') {
                mainContent.innerHTML = interfacesHTML;
            }
        }
        
        // Muestra las historias de usuario por defecto al cargar la página
        document.addEventListener('DOMContentLoaded', () => {
            showSection('user-stories');
        });

    </script>
</body>
</html>