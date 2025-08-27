<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Usuarios - Sistema de Gestión</title>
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
                    <span class="notification-badge">2</span>
                </button>
                
                <div class="user-menu">
                    <button class="user-menu-trigger">
                        <div class="user-avatar">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                <circle cx="12" cy="7" r="4" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </div>
                        <span><?php echo $_SESSION['user_name'] ?? 'Administrador'; ?></span>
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
            <div class="nav-section">
                <h3 class="nav-section-title">Administración</h3>
                <a href="index.php?action=dashboard" class="nav-link">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <rect x="3" y="3" width="7" height="7" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        <rect x="14" y="3" width="7" height="7" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        <rect x="14" y="14" width="7" height="7" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        <rect x="3" y="14" width="7" height="7" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    Dashboard
                </a>
                <a href="index.php?action=admin_usuarios" class="nav-link active">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        <circle cx="9" cy="7" r="4" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M23 21v-2a4 4 0 0 0-3-3.87" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M16 3.13a4 4 0 0 1 0 7.75" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    Usuarios
                </a>
                <a href="index.php?action=admin_asignaciones" class="nav-link">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        <rect x="8" y="2" width="8" height="4" rx="1" ry="1" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    Asignaciones
                </a>
            </div>
        </nav>
    </aside>

    <!-- Contenido Principal -->
    <main class="main-content">
        <div class="page-header">
            <div class="page-title">
                <h1>Gestión de Usuarios</h1>
                <p>Administra todos los usuarios del sistema</p>
            </div>
            
            <div class="page-actions">
                <button class="btn btn-primary" onclick="openModal('crear-usuario')">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <line x1="12" y1="5" x2="12" y2="19" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        <line x1="5" y1="12" x2="19" y2="12" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    Crear Usuario
                </button>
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
                        <input type="text" id="search-input" placeholder="Buscar usuarios..." class="form-control">
                    </div>
                    
                    <div class="filter-group">
                        <select id="rol-filter" class="form-control">
                            <option value="">Todos los roles</option>
                            <option value="administrador">Administrador</option>
                            <option value="coordinador">Coordinador</option>
                            <option value="asesor">Asesor</option>
                        </select>
                        
                        <select id="estado-filter" class="form-control">
                            <option value="">Todos los estados</option>
                            <option value="activo">Activo</option>
                            <option value="inactivo">Inactivo</option>
                        </select>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tabla de Usuarios -->
        <div class="card">
            <div class="card-header">
                <h3>Lista de Usuarios</h3>
                <div class="table-info">
                    <span id="table-count">Mostrando 0 usuarios</span>
                </div>
            </div>
            <div class="card-body">
                <div class="table-container">
                    <table class="table" id="usuarios-table">
                        <thead>
                            <tr>
                                <th data-sort="nombre_completo">
                                    <button class="sort-btn">
                                        Nombre Completo
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="m6 9 6 6 6-6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                        </svg>
                                    </button>
                                </th>
                                <th data-sort="username">
                                    <button class="sort-btn">
                                        Usuario
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="m6 9 6 6 6-6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                        </svg>
                                    </button>
                                </th>
                                <th data-sort="email">
                                    <button class="sort-btn">
                                        Email
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="m6 9 6 6 6-6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                        </svg>
                                    </button>
                                </th>
                                <th data-sort="rol">
                                    <button class="sort-btn">
                                        Rol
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
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody id="usuarios-tbody">
                            <?php if (isset($usuarios) && !empty($usuarios)): ?>
                                <?php foreach ($usuarios as $usuario): ?>
                                    <tr>
                                        <td>
                                            <div class="user-info">
                                                <div class="user-avatar-small">
                                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                        <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                                        <circle cx="12" cy="7" r="4" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                                    </svg>
                                                </div>
                                                <span><?php echo htmlspecialchars($usuario['nombre_completo']); ?></span>
                                            </div>
                                        </td>
                                        <td><?php echo htmlspecialchars($usuario['username']); ?></td>
                                        <td><?php echo htmlspecialchars($usuario['email']); ?></td>
                                        <td>
                                            <span class="badge badge-<?php echo $usuario['rol'] === 'administrador' ? 'warning' : ($usuario['rol'] === 'coordinador' ? 'outgoing' : 'answered'); ?>">
                                                <?php echo ucfirst($usuario['rol']); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <span class="badge badge-<?php echo $usuario['estado'] === 'activo' ? 'answered' : 'missed'; ?>">
                                                <?php echo ucfirst($usuario['estado']); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <div class="action-buttons">
                                                <button class="btn-icon" onclick="editarUsuario(<?php echo $usuario['id']; ?>)" title="Editar">
                                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                        <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                                        <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                                    </svg>
                                                </button>
                                                <button class="btn-icon" onclick="toggleEstadoUsuario(<?php echo $usuario['id']; ?>)" title="Cambiar Estado">
                                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                        <path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                                        <line x1="12" y1="9" x2="12" y2="13" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                                        <line x1="12" y1="17" x2="12.01" y2="17" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                                    </svg>
                                                </button>

                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="6" class="text-center">
                                        <div class="empty-state">
                                            <svg width="48" height="48" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                                <circle cx="9" cy="7" r="4" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                                <path d="M23 21v-2a4 4 0 0 0-3-3.87" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                                <path d="M16 3.13a4 4 0 0 1 0 7.75" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                            </svg>
                                            <h3>No hay usuarios</h3>
                                            <p>Comienza creando el primer usuario del sistema</p>
                                            <button class="btn btn-primary" onclick="openModal('crear-usuario')">
                                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                    <line x1="12" y1="5" x2="12" y2="19" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                                    <line x1="5" y1="12" x2="19" y2="12" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                                </svg>
                                                Crear Usuario
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Sección de Asignaciones -->
        <div class="card">
            <div class="card-header">
                <h3>Asignar Asesores a Coordinadores</h3>
                <p>Gestiona la asignación de asesores a coordinadores</p>
            </div>
            <div class="card-body">
                <div class="assignment-container">
                    <div class="assignment-row">
                        <div class="assignment-group">
                            <label for="asesor-select">Asesor:</label>
                            <select id="asesor-select" class="form-control">
                                <option value="">Seleccione un asesor</option>
                            </select>
                        </div>
                        
                        <div class="assignment-group">
                            <label for="coordinador-select">Coordinador:</label>
                            <select id="coordinador-select" class="form-control">
                                <option value="">Seleccione un coordinador</option>
                            </select>
                        </div>
                        
                        <button class="btn btn-primary" onclick="asignarAsesor()">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                <rect x="8" y="2" width="8" height="4" rx="1" ry="1" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                            Asignar
                        </button>
                    </div>
                    
                    <div id="alert-container-asignacion"></div>
                </div>
            </div>
        </div>

        <!-- Paginación -->
        <?php if (isset($total_paginas) && $total_paginas > 1): ?>
            <div class="pagination">
                <?php if ($pagina_actual > 1): ?>
                    <a href="?action=admin_usuarios&page=<?php echo $pagina_actual - 1; ?>" class="page-link">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <polyline points="15,18 9,12 15,6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                        Anterior
                    </a>
                <?php endif; ?>
                
                <?php for ($i = 1; $i <= $total_paginas; $i++): ?>
                    <a href="?action=admin_usuarios&page=<?php echo $i; ?>" 
                       class="page-link <?php echo $i == $pagina_actual ? 'active' : ''; ?>">
                        <?php echo $i; ?>
                    </a>
                <?php endfor; ?>
                
                <?php if ($pagina_actual < $total_paginas): ?>
                    <a href="?action=admin_usuarios&page=<?php echo $pagina_actual + 1; ?>" class="page-link">
                        Siguiente
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <polyline points="9,18 15,12 9,6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </a>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </main>

    <!-- Modal Crear Usuario -->
    <div id="modal-crear-usuario" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3>Crear Nuevo Usuario</h3>
                <button class="close-modal" onclick="closeModal('modal-crear-usuario')">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <line x1="18" y1="6" x2="6" y2="18" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        <line x1="6" y1="6" x2="18" y2="18" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </button>
            </div>
            
            <form id="form-crear-usuario" class="modal-form">
                <!-- Contenedor de alertas -->
                <div id="alert-container-crear"></div>
                
                <div class="form-group">
                    <label for="cedula">Cédula *</label>
                    <input type="text" id="cedula" name="cedula" required maxlength="20" placeholder="Ingrese la cédula">
                </div>
                
                <div class="form-group">
                    <label for="nombre">Nombre Completo *</label>
                    <input type="text" id="nombre" name="nombre" required maxlength="255" placeholder="Ingrese el nombre completo">
                </div>
                
                <div class="form-group">
                    <label for="usuario">Usuario *</label>
                    <input type="text" id="usuario" name="usuario" required maxlength="50" placeholder="Ingrese el nombre de usuario">
                </div>
                
                <div class="form-group">
                    <label for="contrasena">Contraseña *</label>
                    <input type="password" id="contrasena" name="contrasena" required minlength="6" placeholder="Ingrese la contraseña">
                </div>
                
                <div class="form-group">
                    <label for="rol">Rol *</label>
                    <select id="rol" name="rol" required>
                        <option value="">Seleccione un rol</option>
                        <option value="administrador">Administrador</option>
                        <option value="coordinador">Coordinador</option>
                        <option value="asesor">Asesor</option>
                    </select>
                </div>
                
                <div class="form-group" id="coordinador-group" style="display: none;">
                    <label for="coordinador_id">Coordinador *</label>
                    <select id="coordinador_id" name="coordinador_id">
                        <option value="">Seleccione un coordinador</option>
                    </select>
                </div>
                
                <div class="form-actions">
                    <button type="button" class="btn btn-secondary" onclick="closeModal('modal-crear-usuario')">Cancelar</button>
                    <button type="submit" class="btn btn-primary">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <line x1="12" y1="5" x2="12" y2="19" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            <line x1="5" y1="12" x2="19" y2="12" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                        Crear Usuario
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Scripts -->
    <script src="assets/js/liveagent.js"></script>
    <script>
        // Inicializar LiveAgent
        const liveAgent = new LiveAgent();
        
        // Funcionalidad de búsqueda y filtros
        document.getElementById('search-input').addEventListener('input', function() {
            performSearch();
        });
        
        document.getElementById('rol-filter').addEventListener('change', function() {
            performSearch();
        });
        
        document.getElementById('estado-filter').addEventListener('change', function() {
            performSearch();
        });
        
        function performSearch() {
            const searchTerm = document.getElementById('search-input').value.toLowerCase();
            const rolFilter = document.getElementById('rol-filter').value;
            const estadoFilter = document.getElementById('estado-filter').value;
            
            const rows = document.querySelectorAll('#usuarios-tbody tr');
            let visibleCount = 0;
            
            rows.forEach(row => {
                const nombre = row.cells[0].textContent.toLowerCase();
                const username = row.cells[1].textContent.toLowerCase();
                const email = row.cells[2].textContent.toLowerCase();
                const rol = row.cells[3].textContent.toLowerCase();
                const estado = row.cells[4].textContent.toLowerCase();
                
                const matchesSearch = nombre.includes(searchTerm) || 
                                    username.includes(searchTerm) || 
                                    email.includes(searchTerm);
                const matchesRol = !rolFilter || rol.includes(rolFilter);
                const matchesEstado = !estadoFilter || estado.includes(estadoFilter);
                
                if (matchesSearch && matchesRol && matchesEstado) {
                    row.style.display = '';
                    visibleCount++;
                } else {
                    row.style.display = 'none';
                }
            });
            
            document.getElementById('table-count').textContent = `Mostrando ${visibleCount} usuarios`;
        }
        
        // Funciones para acciones de usuarios
        function openModal(modalType) {
            if (modalType === 'crear-usuario') {
                const modal = document.getElementById('modal-crear-usuario');
                if (modal) {
                    modal.classList.add('show');
                    cargarCoordinadores();
                }
            }
        }
        
        function closeModal(modalId) {
            const modal = document.getElementById(modalId);
            if (modal) {
                modal.classList.remove('show');
            }
        }
        
        function cargarCoordinadores() {
            // Cargar coordinadores disponibles para el select
            fetch('index.php?action=get_coordinadores')
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        const select = document.getElementById('coordinador_id');
                        select.innerHTML = '<option value="">Seleccione un coordinador</option>';
                        data.coordinadores.forEach(coord => {
                            select.innerHTML += `<option value="${coord.id}">${coord.nombre_completo}</option>`;
                        });
                    }
                })
                .catch(error => console.error('Error al cargar coordinadores:', error));
        }
        
        // Mostrar/ocultar campo coordinador según el rol
        document.getElementById('rol').addEventListener('change', function() {
            const coordinadorGroup = document.getElementById('coordinador-group');
            if (this.value === 'asesor') {
                coordinadorGroup.style.display = 'block';
            } else {
                coordinadorGroup.style.display = 'none';
                document.getElementById('coordinador_id').value = '';
            }
        });
        
        // Función para mostrar alertas
        function mostrarAlerta(mensaje, tipo, contenedorId) {
            const contenedor = document.getElementById(contenedorId);
            if (contenedor) {
                const alerta = document.createElement('div');
                alerta.className = `alert alert-${tipo}`;
                alerta.textContent = mensaje;
                contenedor.appendChild(alerta);
                
                // Remover alerta después de 5 segundos
                setTimeout(() => {
                    if (alerta.parentNode) {
                        alerta.parentNode.removeChild(alerta);
                    }
                }, 5000);
            }
        }
        
        // Función para manejar el envío del formulario
        document.getElementById('form-crear-usuario').addEventListener('submit', async function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            const btnSubmit = this.querySelector('button[type="submit"]');
            const alertContainer = document.getElementById('alert-container-crear');
            
            // Deshabilitar botón y mostrar loading
            btnSubmit.disabled = true;
            btnSubmit.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Creando...';
            
            // Limpiar alertas anteriores
            alertContainer.innerHTML = '';
            
            try {
                const response = await fetch('index.php?action=create_usuario', {
                    method: 'POST',
                    body: formData
                });
                
                const data = await response.json();
                
                if (data.success) {
                    mostrarAlerta(data.message, 'success', 'alert-container-crear');
                    this.reset();
                    
                    // Cerrar modal después de 2 segundos
                    setTimeout(() => {
                        closeModal('modal-crear-usuario');
                        // Recargar la página para mostrar el nuevo usuario
                        location.reload();
                    }, 2000);
                } else {
                    mostrarAlerta(data.message, 'error', 'alert-container-crear');
                }
                
            } catch (error) {
                console.error('Error:', error);
                mostrarAlerta('Error de conexión: ' + error.message, 'error', 'alert-container-crear');
            } finally {
                // Restaurar botón
                btnSubmit.disabled = false;
                btnSubmit.innerHTML = '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><line x1="12" y1="5" x2="12" y2="19" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/><line x1="5" y1="12" x2="19" y2="12" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>Crear Usuario';
            }
        });
        
        // Cargar asesores y coordinadores al cargar la página
        document.addEventListener('DOMContentLoaded', function() {
            cargarAsesores();
            cargarCoordinadoresParaAsignacion();
        });
        
        function cargarAsesores() {
            fetch('index.php?action=get_asesores')
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        const select = document.getElementById('asesor-select');
                        select.innerHTML = '<option value="">Seleccione un asesor</option>';
                        data.asesores.forEach(asesor => {
                            select.innerHTML += `<option value="${asesor.id}">${asesor.nombre_completo}</option>`;
                        });
                    }
                })
                .catch(error => console.error('Error al cargar asesores:', error));
        }
        
        function cargarCoordinadoresParaAsignacion() {
            fetch('index.php?action=get_coordinadores')
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        const select = document.getElementById('coordinador-select');
                        select.innerHTML = '<option value="">Seleccione un coordinador</option>';
                        data.coordinadores.forEach(coord => {
                            select.innerHTML += `<option value="${coord.id}">${coord.nombre_completo}</option>`;
                        });
                    }
                })
                .catch(error => console.error('Error al cargar coordinadores:', error));
        }
        
        function editarUsuario(id) {
            // Implementar edición de usuario
            liveAgent.showToast('Función de edición próximamente', 'info');
        }
        
        function toggleEstadoUsuario(id) {
            if (confirm('¿Estás seguro de que quieres cambiar el estado de este usuario?')) {
                fetch('index.php?action=toggle_estado_usuario', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: `usuario_id=${id}`
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        liveAgent.showToast('Estado de usuario actualizado', 'success');
                        setTimeout(() => location.reload(), 1000);
                    } else {
                        liveAgent.showToast('Error al actualizar estado', 'error');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    liveAgent.showToast('Error de conexión', 'error');
                });
            }
        }
        
        function asignarAsesor() {
            const asesorId = document.getElementById('asesor-select').value;
            const coordinadorId = document.getElementById('coordinador-select').value;
            
            if (!asesorId || !coordinadorId) {
                mostrarAlerta('Por favor seleccione tanto el asesor como el coordinador', 'error', 'alert-container-asignacion');
                return;
            }
            
            if (asesorId === coordinadorId) {
                mostrarAlerta('El asesor y el coordinador no pueden ser la misma persona', 'error', 'alert-container-asignacion');
                return;
            }
            
            fetch('index.php?action=asignar_asesor', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: `asesor_id=${asesorId}&coordinador_id=${coordinadorId}`
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    mostrarAlerta('Asesor asignado exitosamente', 'success', 'alert-container-asignacion');
                    // Limpiar selects
                    document.getElementById('asesor-select').value = '';
                    document.getElementById('coordinador-select').value = '';
                } else {
                    mostrarAlerta(data.message, 'error', 'alert-container-asignacion');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                mostrarAlerta('Error de conexión', 'error', 'alert-container-asignacion');
            });
        }
        
        // Marcar enlace activo en sidebar
        document.addEventListener('DOMContentLoaded', function() {
            liveAgent.markActiveSidebarLink('index.php?action=admin_usuarios');
        });
    </script>
</body>
</html>
