<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Asesor - Sistema de Gestión</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/liveagent-style.css">
</head>
<body>
    <!-- Header Principal -->
    <header class="main-header">
        <div class="header-left">
            <div class="logo">
                <svg width="32" height="32" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M12 2L2 7L12 12L22 7L12 2Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M2 17L12 22L22 17" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M2 12L12 17L22 12" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
                <span>Sistema de Gestión</span>
            </div>
        </div>
        
        <div class="header-right">
            <div class="header-actions">
                <button class="btn-icon" title="Notificaciones">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M13.73 21a2 2 0 0 1-3.46 0" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    <span class="notification-badge"><?php echo $totalPendientes ?? 0; ?></span>
                </button>
                
                <div class="user-menu">
                    <button class="user-menu-trigger">
                        <div class="user-avatar">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                <circle cx="12" cy="7" r="4" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </div>
                        <span><?php echo $_SESSION['user_name'] ?? 'Asesor'; ?></span>
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="m6 9 6 6 6-6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </button>
                    
                    <div class="user-dropdown">
                        <a href="index.php?action=dashboard" class="dropdown-item">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <rect x="3" y="3" width="7" height="7" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                <rect x="14" y="3" width="7" height="7" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                <rect x="14" y="14" width="7" height="7" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                <rect x="3" y="14" width="7" height="7" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                            Dashboard
                        </a>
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
            <a href="index.php?action=asesor_dashboard" class="nav-link active" title="Dashboard">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <rect x="3" y="3" width="7" height="7" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    <rect x="14" y="3" width="7" height="7" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    <rect x="14" y="14" width="7" height="7" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    <rect x="3" y="14" width="7" height="7" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </a>
            <a href="index.php?action=asesor_clientes" class="nav-link" title="Clientes">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    <circle cx="9" cy="7" r="4" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M23 21v-2a4 4 0 0 0-3-3.87" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M16 3.13a4 4 0 0 1 0 7.75" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </a>
            <a href="index.php?action=asesor_gestionar_cliente" class="nav-link" title="Gestionar Cliente">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </a>
            <a href="index.php?action=asesor_citas" class="nav-link" title="Citas">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <rect x="3" y="4" width="18" height="18" rx="2" ry="2" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    <line x1="16" y1="2" x2="16" y2="6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    <line x1="8" y1="2" x2="8" y2="6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    <line x1="3" y1="10" x2="21" y2="10" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </a>
        </nav>
    </aside>

    <!-- Contenido Principal -->
    <main class="main-content">
        <div class="page-header">
            <div class="page-title">
                <h1>Dashboard del Asesor</h1>
                <p>Gestiona tus citas y clientes asignados</p>
            </div>
        </div>

        <!-- Estadísticas Rápidas -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <rect x="3" y="4" width="18" height="18" rx="2" ry="2" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        <line x1="16" y1="2" x2="16" y2="6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        <line x1="8" y1="2" x2="8" y2="6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        <line x1="3" y1="10" x2="21" y2="10" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </div>
                <div class="stat-content">
                    <h3><?php echo $totalCitas ?? 0; ?></h3>
                    <p>Citas Programadas</p>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        <circle cx="9" cy="7" r="4" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M23 21v-2a4 4 0 0 0-3-3.87" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M16 3.13a4 4 0 0 1 0 7.75" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </div>
                <div class="stat-content">
                    <h3><?php echo $totalClientes ?? 0; ?></h3>
                    <p>Clientes Asignados</p>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M12 2v20M2 12h20" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </div>
                <div class="stat-content">
                    <h3><?php echo $totalPendientes ?? 0; ?></h3>
                    <p>Pendientes de Gestión</p>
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
                    <h3><?php echo $totalCompletados ?? 0; ?></h3>
                    <p>Gestiones Completadas</p>
                </div>
            </div>
        </div>

        <!-- Filtros y Búsqueda -->
        <div class="card">
            <div class="card-body">
                <div class="filters-row">
                    <div class="search-box">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <circle cx="11" cy="11" r="8" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="m21 21-4.35-4.35" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                        <input type="text" id="search-input" placeholder="Buscar estudiantes..." class="form-control">
                    </div>
                    
                    <div class="filter-group">
                        <select id="estado-filter" class="form-control">
                            <option value="">Todos los estados</option>
                            <option value="pendiente">Pendiente</option>
                            <option value="en_gestion">En Gestión</option>
                            <option value="completado">Completado</option>
                            <option value="cancelado">Cancelado</option>
                        </select>
                        

                        
                        <button class="btn btn-primary" onclick="aplicarFiltros()">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M22 3H2l8 9.46V19l4-2v-6.54L22 3z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                            Aplicar Filtros
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Lista de Estudiantes -->
        <div class="card">
            <div class="card-header">
                <h3>Estudiantes Asignados</h3>
                <div class="table-info">
                    <span id="table-count">Mostrando 0 estudiantes</span>
                </div>
            </div>
            <div class="card-body">
                <?php if (isset($estudiantes) && !empty($estudiantes)): ?>
                    <div class="table-container">
                        <table class="table" id="estudiantes-table">
                            <thead>
                                <tr>
                                    <th data-sort="nombre">
                                        <button class="sort-btn">
                                            Nombre
                                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="m6 9 6 6 6-6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                            </svg>
                                        </button>
                                    </th>
                                    <th data-sort="cedula">
                                        <button class="sort-btn">
                                            Cédula
                                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="m6 9 6 6 6-6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                            </svg>
                                        </button>
                                    </th>
                                    <th data-sort="estado">
                                        <button class="sort-btn">
                                            Estado
                                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="m6 9 6 6 6-6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                            </svg>
                                        </button>
                                    </th>
                                    <th data-sort="fecha_asignacion">
                                        <button class="sort-btn">
                                            Fecha Asignación
                                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="m6 9 6 6 6-6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                            </svg>
                                        </button>
                                    </th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody id="estudiantes-tbody">
                                <?php foreach ($estudiantes as $estudiante): ?>
                                    <tr>
                                        <td>
                                            <div class="student-info">
                                                <div class="student-avatar">
                                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                        <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                                        <circle cx="12" cy="7" r="4" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                                    </svg>
                                                </div>
                                                <span><?php echo htmlspecialchars($estudiante['nombre']); ?></span>
                                            </div>
                                        </td>
                                        <td><?php echo htmlspecialchars($estudiante['cedula']); ?></td>
                                        <td>
                                            <span class="badge badge-<?php echo $estudiante['estado'] === 'en_gestion' ? 'warning' : ($estudiante['estado'] === 'gestionado' ? 'success' : ($estudiante['estado'] === 'no_contactado' ? 'danger' : 'info')); ?>">
                                                <?php echo ucfirst($estudiante['estado']); ?>
                                            </span>
                                        </td>
                                        <td><?php echo $estudiante['fecha_asignacion'] ? date('d/m/Y H:i', strtotime($estudiante['fecha_asignacion'])) : 'Sin fecha'; ?></td>
                                        <td>
                                            <div class="action-buttons">
                                                <button class="btn-icon" onclick="gestionarEstudiante(<?php echo $estudiante['id']; ?>)" title="Gestionar">
                                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                        <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                                        <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                                    </svg>
                                                </button>
                                                <button class="btn-icon" onclick="verHistorial(<?php echo $estudiante['id']; ?>)" title="Ver Historial">
                                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                                        <polyline points="14,2 14,8 20,8" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                                        <line x1="16" y1="13" x2="8" y2="13" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                                        <line x1="16" y1="17" x2="8" y2="17" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                                        <polyline points="10,9 9,9 8,9" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                                    </svg>
                                                </button>
                                                <button class="btn-icon" onclick="programarCita(<?php echo $estudiante['id']; ?>)" title="Programar Cita">
                                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                        <rect x="3" y="4" width="18" height="18" rx="2" ry="2" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                                        <line x1="16" y1="2" x2="16" y2="6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                                        <line x1="8" y1="2" x2="8" y2="6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                                        <line x1="3" y1="10" x2="21" y2="10" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                                    </svg>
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
                            <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            <circle cx="9" cy="7" r="4" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                        <h3>No hay estudiantes asignados</h3>
                        <p>Contacta a tu coordinador para recibir estudiantes</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Próximas Citas -->
        <div class="card">
            <div class="card-header">
                <h3>Próximas Citas</h3>
                <p>Citas programadas para hoy y próximos días</p>
            </div>
            <div class="card-body">
                <?php if (isset($proximas_citas) && !empty($proximas_citas)): ?>
                    <div class="citas-grid">
                        <?php foreach ($proximas_citas as $cita): ?>
                            <div class="cita-card">
                                <div class="cita-header">
                                    <div class="cita-time">
                                        <span class="cita-hour"><?php echo date('H:i', strtotime($cita['fecha_hora'])); ?></span>
                                        <span class="cita-date"><?php echo date('d/m/Y', strtotime($cita['fecha_hora'])); ?></span>
                                    </div>
                                    <div class="cita-status">
                                        <span class="badge badge-<?php echo $cita['estado'] === 'programada' ? 'info' : ($cita['estado'] === 'en_curso' ? 'warning' : ($cita['estado'] === 'completada' ? 'success' : ($cita['estado'] === 'cancelada' ? 'danger' : 'secondary'))); ?>">
                                            <?php echo ucfirst($cita['estado']); ?>
                                        </span>
                                    </div>
                                </div>
                                <div class="cita-content">
                                    <h4><?php echo htmlspecialchars($cita['estudiante_nombre']); ?></h4>
                                    <p><?php echo htmlspecialchars($cita['motivo']); ?></p>
                                </div>
                                <div class="cita-actions">
                                    <button class="btn btn-sm btn-outline" onclick="verDetallesCita(<?php echo $cita['id']; ?>)">
                                        Ver Detalles
                                    </button>
                                    <button class="btn btn-sm btn-primary" onclick="iniciarCita(<?php echo $cita['id']; ?>)">
                                        Iniciar
                                    </button>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="empty-state">
                        <p>No hay citas programadas</p>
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
        
        // Funcionalidad de búsqueda y filtros
        document.getElementById('search-input').addEventListener('input', function() {
            performSearch();
        });
        
        document.getElementById('estado-filter').addEventListener('change', function() {
            performSearch();
        });
        
        function performSearch() {
            const searchTerm = document.getElementById('search-input').value.toLowerCase();
            const estadoFilter = document.getElementById('estado-filter').value;
            
            const rows = document.querySelectorAll('#estudiantes-tbody tr');
            let visibleCount = 0;
            
            rows.forEach(row => {
                const nombre = row.cells[0].textContent.toLowerCase();
                const cedula = row.cells[1].textContent.toLowerCase();
                const estado = row.cells[2].textContent.toLowerCase();
                
                const matchesSearch = nombre.includes(searchTerm) || cedula.includes(searchTerm);
                const matchesEstado = !estadoFilter || estado.includes(estadoFilter);
                
                if (matchesSearch && matchesEstado) {
                    row.style.display = '';
                    visibleCount++;
                } else {
                    row.style.display = 'none';
                }
            });
            
            document.getElementById('table-count').textContent = `Mostrando ${visibleCount} estudiantes`;
        }
        
        // Inicializar contador al cargar la página
        document.addEventListener('DOMContentLoaded', function() {
            // Mostrar contador inicial
            const totalRows = document.querySelectorAll('#estudiantes-tbody tr').length;
            document.getElementById('table-count').textContent = `Mostrando ${totalRows} estudiantes`;
            
            // Limpiar filtros al cargar
            document.getElementById('search-input').value = '';
            document.getElementById('estado-filter').value = '';
        });
        
        function aplicarFiltros() {
            performSearch();
        }
        
        // Funciones del asesor
        function gestionarEstudiante(estudianteId) {
            window.location.href = `index.php?action=asesor_gestionar_estudiante&estudiante_id=${estudianteId}`;
        }
        
        function verHistorial(estudianteId) {
            window.location.href = `index.php?action=asesor_historial_estudiante&estudiante_id=${estudianteId}`;
        }
        
        function programarCita(estudianteId) {
            window.location.href = `index.php?action=asesor_programar_cita&estudiante_id=${estudianteId}`;
        }
        
        function verDetallesCita(citaId) {
            window.location.href = `index.php?action=asesor_detalles_cita&cita_id=${citaId}`;
        }
        
        function iniciarCita(citaId) {
            if (confirm('¿Deseas iniciar esta cita?')) {
                window.location.href = `index.php?action=asesor_iniciar_cita&cita_id=${citaId}`;
            }
        }
        
        // Marcar enlace activo en sidebar
        document.addEventListener('DOMContentLoaded', function() {
            liveAgent.markActiveSidebarLink('index.php?action=asesor_dashboard');
        });
    </script>
    
    <!-- Incluir funciones comunes -->
    <script src="assets/js/asesor-common.js"></script>
</body>
</html>
