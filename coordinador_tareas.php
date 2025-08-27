<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Tareas - Coordinador</title>
    <link rel="stylesheet" href="assets/css/liveagent-style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
    <!-- Header Principal -->
    <header class="main-header">
        <div class="header-content">
            <div class="header-left">
                <button class="sidebar-toggle" id="sidebarToggle">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M3 12h18M3 6h18M3 18h18" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </button>
                <div class="header-title">
                    <h1>Sistema de Gestión</h1>
                    <span class="user-role">Coordinador</span>
                </div>
            </div>
            <div class="header-right">
                <div class="notifications">
                    <button class="notification-btn" id="notificationBtn">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M13.73 21a2 2 0 0 1-3.46 0" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                        <span class="notification-badge">3</span>
                    </button>
                </div>
                <div class="user-menu">
                    <button class="user-menu-btn" id="userMenuBtn">
                        <div class="user-avatar">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                <circle cx="12" cy="7" r="4" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </div>
                        <span class="user-name"><?php echo htmlspecialchars($_SESSION['nombre_completo'] ?? 'Usuario'); ?></span>
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M6 9l6 6 6-6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </button>
                    <div class="dropdown-menu" id="userDropdown">
                        <a href="index.php?action=logout" class="dropdown-item">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                <polyline points="16,17 21,12 16,7" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                <line x1="21" y1="12" x2="9" y2="12" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                            Cerrar Sesión
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- Sidebar -->
    <aside class="sidebar">
        <nav class="sidebar-nav">
            <a href="index.php?action=coordinador_dashboard" class="nav-link">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <rect x="3" y="3" width="7" height="7" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    <rect x="14" y="3" width="7" height="7" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    <rect x="14" y="14" width="7" height="7" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    <rect x="3" y="14" width="7" height="7" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
                Dashboard
            </a>
            <a href="index.php?action=coordinador_cargar_archivo" class="nav-link">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    <polyline points="7,10 12,15 17,10" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    <line x1="12" y1="15" x2="12" y2="3" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
                Cargar Archivo
            </a>
            <a href="index.php?action=coordinador_tareas" class="nav-link active">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M9 12l2 2 4-4" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M21 12c0 4.97-4.03 9-9 9s-9-4.03-9-9 4.03-9 9-9 9 4.03 9 9z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
                Tareas
            </a>
            <a href="index.php?action=coordinador_base_datos" class="nav-link">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M4 7V4a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v3" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M9 20a2 2 0 0 0 2 2h2a2 2 0 0 0 2-2" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M4 7h16a2 2 0 0 1 2 2v11a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V9a2 2 0 0 1 2-2z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
                Base de Datos
            </a>
            <a href="index.php?action=coordinador_transferir_clientes" class="nav-link">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M17 3a2.828 2.828 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5L17 3z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
                Transferir Clientes
            </a>
            <a href="index.php?action=coordinador_descargar_archivos" class="nav-link">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    <polyline points="7,10 12,15 17,10" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    <line x1="12" y1="15" x2="12" y2="3" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
                Exportar CSV
            </a>
        </nav>
    </aside>

    <!-- Contenido Principal -->
    <main class="main-content">
        <div class="page-header">
            <div class="page-title">
                <h1>Gestión de Tareas</h1>
                <p>Asigna estudiantes a asesores y gestiona la distribución del trabajo</p>
            </div>
        </div>

        <!-- Estadísticas Generales -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        <circle cx="12" cy="7" r="4" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </div>
                <div class="stat-content">
                    <h3><?php echo $totalClientesCargados ?? 0; ?></h3>
                    <p>Total Estudiantes</p>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M9 12l2 2 4-4" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M21 12c0 4.97-4.03 9-9 9s-9-4.03-9-9 4.03-9 9-9 9 4.03 9 9z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </div>
                <div class="stat-content">
                    <h3><?php echo $totalClientesAsignados ?? 0; ?></h3>
                    <p>Estudiantes Asignados</p>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M12 2v20M2 12h20" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </div>
                <div class="stat-content">
                    <h3><?php echo $totalClientesDisponibles ?? 0; ?></h3>
                    <p>Estudiantes Disponibles</p>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        <circle cx="9" cy="7" r="4" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </div>
                <div class="stat-content">
                    <h3><?php echo count($asesores ?? []); ?></h3>
                    <p>Asesores Disponibles</p>
                </div>
            </div>
        </div>

        <!-- Layout de Dos Columnas -->
        <div class="content-grid">
            <!-- Columna Izquierda - Asignación -->
            <div class="left-column">
                <!-- Asignación Manual -->
                <div class="card">
                    <div class="card-header">
                        <h3>Asignación Manual</h3>
                        <p>Asigna estudiantes específicos a asesores</p>
                    </div>
                    <div class="card-body">
                        <form id="asignacionForm" class="assignment-form">
                            <div class="form-group">
                                <label for="estudiante-select">Estudiante:</label>
                                <select id="estudiante-select" name="estudiante_id" class="form-control" required>
                                    <option value="">Seleccione un estudiante</option>
                                    <?php if (isset($clientesDisponibles) && !empty($clientesDisponibles)): ?>
                                        <?php foreach ($clientesDisponibles as $estudiante): ?>
                                            <option value="<?php echo $estudiante['id']; ?>">
                                                <?php echo htmlspecialchars($estudiante['nombre']); ?> - <?php echo $estudiante['celular']; ?>
                                            </option>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </select>
                            </div>
                            
                            <div class="form-group">
                                <label for="asesor-select">Asesor:</label>
                                <select id="asesor-select" name="asesor_id" class="form-control" required>
                                    <option value="">Seleccione un asesor</option>
                                    <?php if (isset($asesores) && !empty($asesores)): ?>
                                        <?php foreach ($asesores as $asesor): ?>
                                            <option value="<?php echo $asesor['id']; ?>">
                                                <?php echo htmlspecialchars($asesor['nombre_completo']); ?>
                                            </option>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </select>
                            </div>
                            
                            <div class="form-group">
                                <label for="observaciones">Observaciones (Opcional):</label>
                                <textarea id="observaciones" name="observaciones" class="form-control" rows="3" placeholder="Notas sobre la asignación"></textarea>
                            </div>
                            
                            <div class="form-actions">
                                <button type="submit" class="btn btn-primary">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                        <rect x="8" y="2" width="8" height="4" rx="1" ry="1" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                    Asignar Estudiante
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Asignación Masiva -->
                <div class="card">
                    <div class="card-header">
                        <h3>Asignación Masiva</h3>
                        <p>Distribuye estudiantes automáticamente entre asesores</p>
                    </div>
                    <div class="card-body">
                        <form id="asignacionMasivaForm" class="assignment-form">
                            <div class="form-group">
                                <label for="asesor-masivo-select">Asesor Destino:</label>
                                <select id="asesor-masivo-select" name="asesor_id" class="form-control" required>
                                    <option value="">Seleccione un asesor</option>
                                    <?php if (isset($asesores) && !empty($asesores)): ?>
                                        <?php foreach ($asesores as $asesor): ?>
                                            <option value="<?php echo $asesor['id']; ?>">
                                                <?php echo htmlspecialchars($asesor['nombre_completo']); ?>
                                            </option>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </select>
                            </div>
                            
                            <div class="form-group">
                                <label for="cantidad-por-asesor">Estudiantes a Asignar:</label>
                                <input type="number" id="cantidad-por-asesor" name="cantidad" class="form-control" min="1" max="100" value="10" required>
                                <small class="form-help">Máximo disponible: <?php echo $totalClientesDisponibles ?? 0; ?></small>
                            </div>
                            
                            <div class="form-actions">
                                <button type="submit" class="btn btn-secondary">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M12 2v20M2 12h20" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                    Asignar Masivamente
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Columna Derecha - Lista de Estudiantes -->
            <div class="right-column">
                <!-- Estudiantes Disponibles -->
                <div class="card">
                    <div class="card-header">
                        <h3>Estudiantes Disponibles</h3>
                        <p>Lista de estudiantes pendientes de asignación</p>
                        <div class="header-actions">
                            <button class="btn btn-outline" onclick="refreshEstudiantes()">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M3 12a9 9 0 0 1 9-9 9.75 9.75 0 0 1 6.74 2.74L21 8" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M21 3v5h-5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M21 12a9 9 0 0 1-9 9 9.75 9.75 0 0 1-6.74-2.74L3 16" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M3 21v-5h5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                                Actualizar
                            </button>
                        </div>
                    </div>
                    <div class="card-body">
                        <?php if (isset($clientesDisponibles) && !empty($clientesDisponibles)): ?>
                            <div class="table-container">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th>Nombre</th>
                                            <th>Celular</th>
                                            <th>Ciudad</th>
                                            <th>Estado</th>
                                            <th>Acciones</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($clientesDisponibles as $estudiante): ?>
                                            <tr>
                                                <td>
                                                    <div class="student-info">
                                                        <div class="student-avatar">
                                                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                                                <circle cx="12" cy="7" r="4" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                                            </svg>
                                                        </div>
                                                        <div class="student-details">
                                                            <strong><?php echo htmlspecialchars($estudiante['nombre']); ?></strong>
                                                            <small><?php echo htmlspecialchars($estudiante['correo']); ?></small>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td><?php echo htmlspecialchars($estudiante['celular']); ?></td>
                                                <td><?php echo htmlspecialchars($estudiante['ciudad']); ?></td>
                                                <td>
                                                    <span class="badge badge-warning">Disponible</span>
                                                </td>
                                                <td>
                                                    <div class="table-actions">
                                                        <button class="btn btn-sm btn-primary" onclick="asignarEstudiante(<?php echo $estudiante['id']; ?>)">
                                                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                <path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                                                <rect x="8" y="2" width="8" height="4" rx="1" ry="1" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                                            </svg>
                                                            Asignar
                                                        </button>
                                                    </div>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php else: ?>
                            <div class="empty-state">
                                <svg width="48" height="48" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                    <circle cx="12" cy="7" r="4" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                                <h3>No hay estudiantes disponibles</h3>
                                <p>Todos los estudiantes han sido asignados o no hay estudiantes cargados en el sistema</p>
                                <a href="index.php?action=coordinador_cargar_archivo" class="btn btn-primary">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                        <polyline points="7,10 12,15 17,10" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                        <line x1="12" y1="15" x2="12" y2="3" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                    Cargar Estudiantes
                                </a>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Estudiantes Asignados -->
                <?php if (isset($estudiantesAsignados) && !empty($estudiantesAsignados)): ?>
                <div class="card">
                    <div class="card-header">
                        <h3>Estudiantes Asignados</h3>
                        <p>Estudiantes que ya tienen asesor asignado</p>
                    </div>
                    <div class="card-body">
                        <div class="table-container">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>Estudiante</th>
                                        <th>Asesor Asignado</th>
                                        <th>Fecha Asignación</th>
                                        <th>Estado</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($estudiantesAsignados as $estudiante): ?>
                                        <tr>
                                            <td>
                                                <div class="student-info">
                                                    <div class="student-avatar">
                                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                                            <circle cx="12" cy="7" r="4" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                                        </svg>
                                                    </div>
                                                    <div class="student-details">
                                                        <strong><?php echo htmlspecialchars($estudiante['nombre']); ?></strong>
                                                        <small><?php echo htmlspecialchars($estudiante['celular']); ?></small>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <span class="asesor-nombre"><?php echo htmlspecialchars($estudiante['nombre_asesor']); ?></span>
                                            </td>
                                            <td>
                                                <?php if (isset($estudiante['fecha_asignacion'])): ?>
                                                    <?php echo date('d/m/Y', strtotime($estudiante['fecha_asignacion'])); ?>
                                                <?php else: ?>
                                                    <span class="text-muted">N/A</span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <span class="badge badge-success">Asignado</span>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </main>

    <!-- Scripts -->
    <script src="assets/js/liveagent.js"></script>
    <script>
        // Inicializar LiveAgent
        const liveAgent = new LiveAgent();
        
        // Asignación manual de estudiantes
        document.getElementById('asignacionForm').addEventListener('submit', async function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            const estudianteId = formData.get('estudiante_id');
            const asesorId = formData.get('asesor_id');
            
            if (!estudianteId || !asesorId) {
                liveAgent.showToast('Por favor selecciona un estudiante y un asesor', 'error');
                return;
            }
            
            try {
                const response = await fetch('index.php?action=asignar_estudiante', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: `estudiante_id=${estudianteId}&asesor_id=${asesorId}&observaciones=${formData.get('observaciones')}`
                });
                
                const result = await response.json();
                
                if (result.success) {
                    liveAgent.showToast('Estudiante asignado exitosamente', 'success');
                    this.reset();
                    setTimeout(() => {
                        window.location.reload();
                    }, 1500);
                } else {
                    liveAgent.showToast(result.error || 'Error al asignar estudiante', 'error');
                }
                
            } catch (error) {
                console.error('Error:', error);
                liveAgent.showToast('Error de conexión', 'error');
            }
        });
        
        // Asignación masiva
        document.getElementById('asignacionMasivaForm').addEventListener('submit', async function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            const asesorId = formData.get('asesor_id');
            const cantidad = formData.get('cantidad');
            
            if (!asesorId || !cantidad) {
                liveAgent.showToast('Por favor completa todos los campos', 'error');
                return;
            }
            
            try {
                const response = await fetch('index.php?action=asignacion_masiva', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: `asesor_id=${asesorId}&cantidad=${cantidad}`
                });
                
                const result = await response.json();
                
                if (result.success) {
                    liveAgent.showToast(`Se asignaron ${result.asignaciones} estudiantes exitosamente`, 'success');
                    this.reset();
                    setTimeout(() => {
                        window.location.reload();
                    }, 1500);
                } else {
                    liveAgent.showToast(result.error || 'Error en la asignación masiva', 'error');
                }
                
            } catch (error) {
                console.error('Error:', error);
                liveAgent.showToast('Error de conexión', 'error');
            }
        });
        
        // Funciones auxiliares
        function asignarEstudiante(estudianteId) {
            document.getElementById('estudiante-select').value = estudianteId;
            document.getElementById('estudiante-select').focus();
        }
        
        function refreshEstudiantes() {
            window.location.reload();
        }
        
        // Marcar enlace activo en sidebar
        document.addEventListener('DOMContentLoaded', function() {
            liveAgent.markActiveSidebarLink('index.php?action=coordinador_tareas');
        });
        
        // Inicializar liveAgent
        document.addEventListener('DOMContentLoaded', function() {
            // Inicializar dropdown del usuario
            const userMenuBtn = document.getElementById('userMenuBtn');
            const userDropdown = document.getElementById('userDropdown');
            
            if (userMenuBtn && userDropdown) {
                userMenuBtn.addEventListener('click', function() {
                    userDropdown.classList.toggle('show');
                });
                
                // Cerrar dropdown al hacer clic fuera
                document.addEventListener('click', function(e) {
                    if (!userMenuBtn.contains(e.target) && !userDropdown.contains(e.target)) {
                        userDropdown.classList.remove('show');
                    }
                });
            }
            
            // Inicializar toggle del sidebar
            const sidebarToggle = document.getElementById('sidebarToggle');
            const sidebar = document.querySelector('.sidebar');
            
            if (sidebarToggle && sidebar) {
                sidebarToggle.addEventListener('click', function() {
                    sidebar.classList.toggle('collapsed');
                });
            }
        });
    </script>
</body>
</html>
