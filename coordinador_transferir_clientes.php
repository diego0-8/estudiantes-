<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transferir Clientes - Coordinador</title>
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
                    <span class="notification-badge">0</span>
                </button>
                
                <div class="user-menu">
                    <button class="user-menu-trigger">
                        <div class="user-avatar">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                <circle cx="12" cy="7" r="4" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </div>
                        <span><?php echo $_SESSION['user_name'] ?? 'Coordinador'; ?></span>
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="m6 9 6 6 6-6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </button>
                    
                    <div class="user-dropdown">
                        <a href="index.php?action=coordinador_dashboard" class="dropdown-item">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <rect x="3" y="3" width="7" height="7" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                <rect x="14" y="3" width="7" height="7" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                <rect x="14" y="14" width="7" height="7" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                <rect x="3" y="14" width="7" height="7" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                            Dashboard
                        </a>
                        <a href="index.php?action=coordinador_cargar_archivo" class="dropdown-item">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                            Cargar Archivo
                        </a>
                        <a href="index.php?action=coordinador_tareas" class="dropdown-item">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M9 11H1m8 0v8m0-8l8 8m0-8H1" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                            Tareas
                        </a>
                        <a href="index.php?action=coordinador_transferir_clientes" class="dropdown-item">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M8 3H5a2 2 0 0 0-2 2v14c0 1.1.9 2 2 2h14a2 2 0 0 0 2-2V8l-5-5H8z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M14 2v6h6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                            Transferir Clientes
                        </a>
                        <div class="dropdown-divider"></div>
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
            <a href="index.php?action=coordinador_dashboard" class="nav-link" title="Dashboard">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <rect x="3" y="3" width="7" height="7" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    <rect x="14" y="3" width="7" height="7" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    <rect x="14" y="14" width="7" height="7" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    <rect x="3" y="14" width="7" height="7" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </a>
            <a href="index.php?action=coordinador_cargar_archivo" class="nav-link" title="Cargar Archivo">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </a>
            <a href="index.php?action=coordinador_tareas" class="nav-link" title="Tareas">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M9 11H1m8 0v8m0-8l8 8m0-8H1" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </a>
            <a href="index.php?action=coordinador_transferir_clientes" class="nav-link active" title="Transferir Clientes">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M8 3H5a2 2 0 0 0-2 2v14c0 1.1.9 2 2 2h14a2 2 0 0 0 2-2V8l-5-5H8z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M14 2v6h6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </a>
            <a href="index.php?action=coordinador_descargar_archivos" class="nav-link" title="Exportar CSV">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    <polyline points="7,10 12,15 17,10" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    <line x1="12" y1="15" x2="12" y2="3" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </a>
        </nav>
    </aside>

    <!-- Contenido Principal -->
    <main class="main-content">
        <div class="page-header">
            <div class="page-title">
                <h1>Transferir Clientes</h1>
                <p>Gestiona la transferencia y liberación de clientes entre asesores</p>
            </div>
        </div>

            <!-- Transfer Options -->
            <div class="transfer-options">
                <div class="option-tabs">
                    <button class="tab-btn active" onclick="cambiarTab('transferir')">
                        <i class="fas fa-exchange-alt"></i> Transferir Cliente
                    </button>
                    <button class="tab-btn" onclick="cambiarTab('liberar')">
                        <i class="fas fa-user-times"></i> Liberar Cliente
                    </button>
                    <button class="tab-btn" onclick="cambiarTab('liberar-todos')">
                        <i class="fas fa-users-slash"></i> Liberar Todos
                    </button>
                </div>
                
                <!-- Transfer Tab -->
                <div id="tab-transferir" class="tab-content active">
                    <div class="transfer-section">
                        <h3>Transferir Cliente a Otro Asesor</h3>
                        <p>Mueve un cliente de un asesor a otro dentro de tu equipo</p>
                        
                        <form id="transferForm" class="transfer-form">
                            <div class="form-row">
                                <div class="form-group">
                                    <label for="asesor_origen">Asesor de Origen:</label>
                                    <select id="asesor_origen" name="asesor_origen" required class="form-control" onchange="cargarClientesAsesor()">
                                        <option value="">-- Seleccionar Asesor --</option>
                                        <?php foreach ($asesores as $asesor): ?>
                                            <option value="<?php echo $asesor['id']; ?>">
                                                <?php echo htmlspecialchars($asesor['nombre_completo']); ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                
                                <div class="form-group">
                                    <label for="cliente_id">Cliente a Transferir:</label>
                                    <select id="cliente_id" name="cliente_id" required class="form-control" disabled>
                                        <option value="">-- Seleccionar Cliente --</option>
                                    </select>
                                </div>
                                
                                <div class="form-group">
                                    <label for="asesor_destino">Asesor de Destino:</label>
                                    <select id="asesor_destino" name="asesor_destino" required class="form-control">
                                        <option value="">-- Seleccionar Asesor --</option>
                                        <?php foreach ($asesores as $asesor): ?>
                                            <option value="<?php echo $asesor['id']; ?>">
                                                <?php echo htmlspecialchars($asesor['nombre_completo']); ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                            
                            <div class="form-actions">
                                <button type="submit" class="btn btn-primary" id="btnTransferir" disabled>
                                    <i class="fas fa-exchange-alt"></i> Transferir Cliente
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
                
                <!-- Liberar Tab -->
                <div id="tab-liberar" class="tab-content">
                    <div class="liberar-section">
                        <h3>Liberar Cliente</h3>
                        <p>Quita la asignación de un cliente para que esté disponible para reasignar</p>
                        
                        <form id="liberarForm" class="liberar-form">
                            <div class="form-row">
                                <div class="form-group">
                                    <label for="asesor_liberar">Asesor:</label>
                                    <select id="asesor_liberar" name="asesor_liberar" required class="form-control" onchange="cargarClientesAsesorLiberar()">
                                        <option value="">-- Seleccionar Asesor --</option>
                                        <?php foreach ($asesores as $asesor): ?>
                                            <option value="<?php echo $asesor['id']; ?>">
                                                <?php echo htmlspecialchars($asesor['nombre_completo']); ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                
                                <div class="form-group">
                                    <label for="cliente_liberar">Cliente a Liberar:</label>
                                    <select id="cliente_liberar" name="cliente_liberar" required class="form-control" disabled>
                                        <option value="">-- Seleccionar Cliente --</option>
                                    </select>
                                </div>
                            </div>
                            
                            <div class="form-actions">
                                <button type="submit" class="btn btn-warning" id="btnLiberar" disabled>
                                    <i class="fas fa-user-times"></i> Liberar Cliente
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
                
                <!-- Liberar Todos Tab -->
                <div id="tab-liberar-todos" class="tab-content">
                    <div class="liberar-todos-section">
                        <h3>Liberar Todos los Clientes de un Asesor</h3>
                        <p>Quita la asignación de todos los clientes de un asesor específico</p>
                        
                        <form id="liberarTodosForm" class="liberar-todos-form">
                            <div class="form-group">
                                <label for="asesor_liberar_todos">Asesor:</label>
                                <select id="asesor_liberar_todos" name="asesor_liberar_todos" required class="form-control">
                                    <option value="">-- Seleccionar Asesor --</option>
                                    <?php foreach ($asesores as $asesor): ?>
                                        <option value="<?php echo $asesor['id']; ?>">
                                            <?php echo htmlspecialchars($asesor['nombre_completo']); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            
                            <div class="warning-message">
                                <i class="fas fa-exclamation-triangle"></i>
                                <p><strong>Advertencia:</strong> Esta acción liberará TODOS los clientes asignados al asesor seleccionado. 
                                Los clientes quedarán disponibles para reasignar a otros asesores.</p>
                            </div>
                            
                            <div class="form-actions">
                                <button type="submit" class="btn btn-danger" id="btnLiberarTodos">
                                    <i class="fas fa-users-slash"></i> Liberar Todos los Clientes
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="assets/js/liveagent.js"></script>
    <script>
        // Inicializar LiveAgent
        const liveAgent = new LiveAgent();
        
        function cambiarTab(tabName) {
            // Ocultar todos los tabs
            document.querySelectorAll('.tab-content').forEach(tab => {
                tab.classList.remove('active');
            });
            
            // Desactivar todos los botones
            document.querySelectorAll('.tab-btn').forEach(btn => {
                btn.classList.remove('active');
            });
            
            // Mostrar tab seleccionado
            document.getElementById('tab-' + tabName).classList.add('active');
            
            // Activar botón seleccionado
            event.target.classList.add('active');
        }
        
        function cargarClientesAsesor() {
            const asesorId = document.getElementById('asesor_origen').value;
            const clienteSelect = document.getElementById('cliente_id');
            const btnTransferir = document.getElementById('btnTransferir');
            
            if (!asesorId) {
                clienteSelect.disabled = true;
                clienteSelect.innerHTML = '<option value="">-- Seleccionar Cliente --</option>';
                btnTransferir.disabled = true;
                return;
            }
            
            // Cargar clientes del asesor
            fetch(`index.php?action=coordinador_get_clientes_asesor&asesor_id=${asesorId}`)
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        clienteSelect.innerHTML = '<option value="">-- Seleccionar Cliente --</option>';
                        data.clientes.forEach(cliente => {
                            const option = document.createElement('option');
                            option.value = cliente.id;
                            option.textContent = `${cliente.nombre_completo} (${cliente.cedula})`;
                            clienteSelect.appendChild(option);
                        });
                        clienteSelect.disabled = false;
                        validarFormularioTransferir();
                                            } else {
                            liveAgent.showToast(data.error, 'error');
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        liveAgent.showToast('Error al cargar clientes del asesor.', 'error');
                    });
        }
        
        function cargarClientesAsesorLiberar() {
            const asesorId = document.getElementById('asesor_liberar').value;
            const clienteSelect = document.getElementById('cliente_liberar');
            const btnLiberar = document.getElementById('btnLiberar');
            
            if (!asesorId) {
                clienteSelect.disabled = true;
                clienteSelect.innerHTML = '<option value="">-- Seleccionar Cliente --</option>';
                btnLiberar.disabled = true;
                return;
            }
            
            // Cargar clientes del asesor
            fetch(`index.php?action=coordinador_get_clientes_asesor&asesor_id=${asesorId}`)
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        clienteSelect.innerHTML = '<option value="">-- Seleccionar Cliente --</option>';
                        data.clientes.forEach(cliente => {
                            const option = document.createElement('option');
                            option.value = cliente.id;
                            option.textContent = `${cliente.nombre_completo} (${cliente.cedula})`;
                            clienteSelect.appendChild(option);
                        });
                        clienteSelect.disabled = false;
                        validarFormularioLiberar();
                                            } else {
                            liveAgent.showToast(data.error, 'error');
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        liveAgent.showToast('Error al cargar clientes del asesor.', 'error');
                    });
        }
        
        function validarFormularioTransferir() {
            const asesorOrigen = document.getElementById('asesor_origen').value;
            const cliente = document.getElementById('cliente_id').value;
            const asesorDestino = document.getElementById('asesor_destino').value;
            const btnTransferir = document.getElementById('btnTransferir');
            
            btnTransferir.disabled = !(asesorOrigen && cliente && asesorDestino && asesorOrigen !== asesorDestino);
        }
        
        function validarFormularioLiberar() {
            const asesor = document.getElementById('asesor_liberar').value;
            const cliente = document.getElementById('cliente_liberar').value;
            const btnLiberar = document.getElementById('btnLiberar');
            
            btnLiberar.disabled = !(asesor && cliente);
        }
        
        // Event listeners para validación
        document.getElementById('asesor_origen').addEventListener('change', validarFormularioTransferir);
        document.getElementById('cliente_id').addEventListener('change', validarFormularioTransferir);
        document.getElementById('asesor_destino').addEventListener('change', validarFormularioTransferir);
        document.getElementById('asesor_liberar').addEventListener('change', validarFormularioLiberar);
        document.getElementById('cliente_liberar').addEventListener('change', validarFormularioLiberar);
        
        // Form submission handlers
        document.getElementById('transferForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            const data = {
                cliente_id: formData.get('cliente_id'),
                nuevo_asesor_id: formData.get('asesor_destino')
            };
            
            fetch('index.php?action=coordinador_transferir_cliente', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: new URLSearchParams(data)
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    liveAgent.showToast(data.message, 'success');
                    this.reset();
                    document.getElementById('cliente_id').innerHTML = '<option value="">-- Seleccionar Cliente --</option>';
                    document.getElementById('cliente_id').disabled = true;
                    document.getElementById('btnTransferir').disabled = true;
                } else {
                    liveAgent.showToast(data.error, 'error');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                liveAgent.showToast('Error al procesar la solicitud.', 'error');
            });
        });
        
        document.getElementById('liberarForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            const data = {
                cliente_id: formData.get('cliente_liberar')
            };
            
            fetch('index.php?action=coordinador_liberar_cliente', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: new URLSearchParams(data)
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    liveAgent.showToast(data.message, 'success');
                    this.reset();
                    document.getElementById('cliente_liberar').innerHTML = '<option value="">-- Seleccionar Cliente --</option>';
                    document.getElementById('cliente_liberar').disabled = true;
                    document.getElementById('btnLiberar').disabled = true;
                } else {
                    liveAgent.showToast(data.error, 'error');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                liveAgent.showToast('Error al procesar la solicitud.', 'error');
            });
        });
        
        document.getElementById('liberarTodosForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            if (!confirm('¿Estás seguro de que quieres liberar TODOS los clientes de este asesor? Esta acción no se puede deshacer.')) {
                return;
            }
            
            const formData = new FormData(this);
            const data = {
                asesor_id: formData.get('asesor_liberar_todos')
            };
            
            fetch('index.php?action=coordinador_liberar_todos_clientes_asesor', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: new URLSearchParams(data)
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    liveAgent.showToast(data.message, 'success');
                    this.reset();
                } else {
                    liveAgent.showToast(data.error, 'error');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                liveAgent.showToast('Error al procesar la solicitud.', 'error');
            });
        });
        
        // Marcar enlace activo en sidebar
        document.addEventListener('DOMContentLoaded', function() {
            liveAgent.markActiveSidebarLink('index.php?action=coordinador_transferir_clientes');
        });
    </script>
</body>
</html>

