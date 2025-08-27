<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestionar Cliente - Sistema de Gestión</title>
    <link rel="stylesheet" href="assets/css/liveagent-style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
    <!-- Header principal -->
    <header class="main-header">
        <div class="logo">
            <div class="logo-icon">
                <svg width="20" height="20" fill="currentColor">
                    <use href="assets/icons/icons.svg#icon-phone"></use>
                </svg>
            </div>
            <span>SistemaGest</span>
        </div>
        
        <div class="header-controls">
            <div class="status-indicator"></div>
            <button class="btn btn-primary">
                <svg width="16" height="16" fill="currentColor">
                    <use href="assets/icons/icons.svg#icon-notification"></use>
                </svg>
                Notificaciones
                <span class="badge badge-warning">0</span>
            </button>
            <div class="user-menu">
                <img src="assets/images/avatar-default.png" alt="Usuario" class="user-avatar" width="32" height="32">
                <span><?php echo $_SESSION['nombre_completo'] ?? 'Asesor'; ?></span>
                <button class="btn btn-outline btn-sm logout-btn">
                    <svg width="16" height="16" fill="currentColor">
                        <use href="assets/icons/icons.svg#icon-logout"></use>
                    </svg>
                    Salir
                </button>
            </div>
        </div>
    </header>

    <!-- Sidebar -->
    <aside class="sidebar">
        <nav class="sidebar-nav">
            <a href="index.php?action=asesor_dashboard" class="nav-link" title="Dashboard">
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
            <a href="index.php?action=asesor_gestionar_cliente" class="nav-link active" title="Gestionar Cliente">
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

    <!-- Contenido principal -->
    <main class="main-content">
        <div class="page-header">
            <h1 class="page-title">Gestionar Cliente</h1>
            <p class="page-subtitle">Tipificación y gestión del cliente seleccionado</p>
        </div>

        <!-- Información del cliente -->
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Información del Cliente</h3>
                <div class="card-actions">
                    <a href="index.php?action=asesor_clientes" class="btn btn-outline btn-sm">
                        <svg width="16" height="16" fill="currentColor">
                            <use href="assets/icons/icons.svg#icon-chevron-left"></use>
                        </svg>
                        Volver
                    </a>
                </div>
            </div>
            
            <div class="client-info">
                <div class="d-grid" style="grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1.5rem;">
                    <div>
                        <label class="form-label">Nombre</label>
                        <div class="form-control" style="background: var(--light-gray);"><?php echo htmlspecialchars($cliente['nombre'] ?? 'N/A'); ?></div>
                    </div>
                    <div>
                        <label class="form-label">Teléfono</label>
                        <div class="form-control" style="background: var(--light-gray);"><?php echo htmlspecialchars($cliente['celular'] ?? 'N/A'); ?></div>
                    </div>
                    <div>
                        <label class="form-label">Correo</label>
                        <div class="form-control" style="background: var(--light-gray);"><?php echo htmlspecialchars($cliente['correo'] ?? 'N/A'); ?></div>
                    </div>
                    <div>
                        <label class="form-label">Estado</label>
                        <div class="form-control" style="background: var(--light-gray);">
                            <span class="badge badge-<?php echo ($cliente['estado'] ?? '') === 'en_gestion' ? 'success' : 'warning'; ?>">
                                <?php echo ucfirst($cliente['estado'] ?? 'pendiente'); ?>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sistema de Tipificación -->
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Sistema de Tipificación</h3>
            </div>
            
            <div class="tipification-container">
                <!-- Botones de tipo de contacto -->
                <div class="d-flex justify-center mb-4" style="gap: 1rem;">
                    <button class="btn btn-lg tipification-btn" data-type="outbound">
                        <svg width="20" height="20" fill="currentColor">
                            <use href="assets/icons/icons.svg#icon-phone"></use>
                        </svg>
                        Outbound
                    </button>
                    <button class="btn btn-lg tipification-btn" data-type="inbound">
                        <svg width="20" height="20" fill="currentColor">
                            <use href="assets/icons/icons.svg#icon-phone"></use>
                        </svg>
                        Inbound
                    </button>
                </div>

                <!-- Árbol de tipificación Outbound -->
                <div id="outbound-tree" class="tipification-tree" style="display: none;">
                    <div class="tree-section">
                        <div class="tree-section-title" data-section="outbound-1">
                            <svg width="16" height="16" fill="currentColor">
                                <use href="assets/icons/icons.svg#icon-chevron-down"></use>
                            </svg>
                            Ingresará a clase
                        </div>
                        <div id="outbound-1-content" class="tree-section-content">
                            <div class="tree-option" data-option="ingresara-clase-online">Ingresará a clase online</div>
                            <div class="tree-option" data-option="vera-clases-grabadas">Verá clases grabadas</div>
                            <div class="tree-option" data-option="asistiendo">Ya está asistiendo</div>
                        </div>
                    </div>

                    <div class="tree-section">
                        <div class="tree-section-title" data-section="outbound-2">
                            <svg width="16" height="16" fill="currentColor">
                                <use href="assets/icons/icons.svg#icon-chevron-down"></use>
                            </svg>
                            Volver a llamar
                        </div>
                        <div id="outbound-2-content" class="tree-section-content">
                            <div class="tree-option" data-option="no-tiene-tiempo">No tiene tiempo ahora</div>
                            <div class="tree-option" data-option="contacto-tercero">Contacto con tercero</div>
                        </div>
                    </div>

                    <div class="tree-section">
                        <div class="tree-section-title" data-section="outbound-3">
                            <svg width="16" height="16" fill="currentColor">
                                <use href="assets/icons/icons.svg#icon-chevron-down"></use>
                            </svg>
                            Desiste
                        </div>
                        <div id="outbound-3-content" class="tree-section-content">
                            <div class="tree-option" data-option="no-interesa">No le interesa</div>
                            <div class="tree-option" data-option="fuera-ciudad">Está fuera de la ciudad</div>
                        </div>
                    </div>
                </div>

                <!-- Árbol de tipificación Inbound -->
                <div id="inbound-tree" class="tipification-tree" style="display: none;">
                    <div class="tree-section">
                        <div class="tree-section-title" data-section="inbound-1">
                            <svg width="16" height="16" fill="currentColor">
                                <use href="assets/icons/icons.svg#icon-chevron-down"></use>
                            </svg>
                            Solicitud de información
                        </div>
                        <div id="inbound-1-content" class="tree-section-content">
                            <div class="tree-option" data-option="info-cursos">Información sobre cursos</div>
                            <div class="tree-option" data-option="info-precios">Información sobre precios</div>
                            <div class="tree-option" data-option="info-horarios">Información sobre horarios</div>
                        </div>
                    </div>

                    <div class="tree-section">
                        <div class="tree-section-title" data-section="inbound-2">
                            <svg width="16" height="16" fill="currentColor">
                                <use href="assets/icons/icons.svg#icon-chevron-down"></use>
                            </svg>
                            Incidente o problema
                        </div>
                        <div id="inbound-2-content" class="tree-section-content">
                            <div class="tree-option" data-option="problema-tecnico">Problema técnico</div>
                            <div class="tree-option" data-option="problema-academico">Problema académico</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Formulario de gestión -->
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Detalles de la Gestión</h3>
            </div>
            
            <form id="gestionForm" class="form">
                <input type="hidden" name="cliente_id" value="<?php echo $cliente['id']; ?>">
                
                <!-- Campos ocultos para la tipificación -->
                <input type="hidden" id="tipo_contacto_hidden" name="tipo_contacto">
                <input type="hidden" id="categoria_principal_hidden" name="categoria_principal">
                <input type="hidden" id="categoria_secundaria_hidden" name="categoria_secundaria">
                <input type="hidden" id="subcategoria_hidden" name="subcategoria">
                
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Tipo de Contacto</label>
                        <input type="text" id="tipo_contacto_display" class="form-control" readonly>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Categoría Principal</label>
                        <input type="text" id="categoria_principal_display" class="form-control" readonly>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Categoría Secundaria</label>
                        <input type="text" id="categoria_secundaria_display" class="form-control" readonly>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Subcategoría</label>
                        <input type="text" id="subcategoria_display" class="form-control" readonly>
                    </div>
                </div>

                <!-- Campos específicos para citas -->
                <div id="campos_cita" class="form-row" style="display: none;">
                    <div class="form-group">
                        <label class="form-label">Fecha de Cita</label>
                        <input type="date" name="fecha_cita" class="form-control">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Hora de Cita</label>
                        <input type="time" name="hora_cita" class="form-control">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Lugar de Cita</label>
                        <input type="text" name="lugar_cita" class="form-control" placeholder="Dirección o lugar específico">
                    </div>
                </div>

                <!-- Campos específicos para volver a llamar -->
                <div id="campos_volver_llamar" class="form-row" style="display: none;">
                    <div class="form-group">
                        <label class="form-label">Fecha de Próximo Contacto</label>
                        <input type="date" name="fecha_proximo_contacto" class="form-control">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Hora de Próximo Contacto</label>
                        <input type="time" name="hora_proximo_contacto" class="form-control">
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Observaciones</label>
                    <textarea name="observaciones" class="form-control" rows="4" placeholder="Describe los detalles de la gestión, acuerdos, compromisos, etc. (mínimo 10 caracteres)" required></textarea>
                </div>

                <div class="d-flex justify-center" style="gap: 1rem;">
                    <button type="submit" class="btn btn-primary btn-lg">
                        <svg width="20" height="20" fill="currentColor">
                            <use href="assets/icons/icons.svg#icon-check"></use>
                        </svg>
                        Guardar Gestión
                    </button>
                    <button type="button" class="btn btn-outline btn-lg" onclick="limpiarFormulario()">
                        <svg width="20" height="20" fill="currentColor">
                            <use href="assets/icons/icons.svg#icon-refresh"></use>
                        </svg>
                        Limpiar
                    </button>
                </div>
            </form>
        </div>

        <!-- Historial de gestiones -->
        <?php if (!empty($historialGestion)): ?>
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Historial de Gestiones</h3>
            </div>
            
            <div class="table-container">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Fecha</th>
                            <th>Tipo</th>
                            <th>Categoría</th>
                            <th>Observaciones</th>
                            <th>Asesor</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($historialGestion as $gestion): ?>
                        <tr>
                            <td><?php echo $gestion['fecha_gestion_formateada']; ?></td>
                            <td>
                                <span class="badge badge-<?php echo $gestion['tipo_llamada'] === 'outbound' ? 'outgoing' : 'incoming'; ?>">
                                    <?php echo ucfirst($gestion['tipo_llamada']); ?>
                                </span>
                            </td>
                            <td><?php echo htmlspecialchars($gestion['categoria']); ?></td>
                            <td><?php echo htmlspecialchars($gestion['observaciones']); ?></td>
                            <td><?php echo htmlspecialchars($gestion['asesor_nombre']); ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
        <?php endif; ?>
    </main>

    <!-- Scripts -->
    <script src="assets/js/liveagent.js"></script>
    <script>
        // Funcionalidad específica del árbol de tipificación
        document.addEventListener('DOMContentLoaded', function() {
            let selectedOptions = {
                tipo: '',
                categoriaPrincipal: '',
                categoriaSecundaria: '',
                subcategoria: ''
            };

            // Botones de tipo de contacto
            const tipificationButtons = document.querySelectorAll('.tipification-btn');
            tipificationButtons.forEach(btn => {
                btn.addEventListener('click', function() {
                    const type = this.dataset.type;
                    
                    // Remover clase active de todos los botones
                    tipificationButtons.forEach(b => b.classList.remove('active'));
                    this.classList.add('active');
                    
                    // Ocultar todos los árboles
                    document.querySelectorAll('.tipification-tree').forEach(tree => {
                        tree.style.display = 'none';
                    });
                    
                    // Mostrar el árbol correspondiente
                    document.getElementById(type + '-tree').style.display = 'block';
                    
                    selectedOptions.tipo = type;
                    updateFormDisplay();
                });
            });

            // Secciones del árbol
            const treeSections = document.querySelectorAll('.tree-section-title');
            treeSections.forEach(section => {
                section.addEventListener('click', function() {
                    const sectionId = this.dataset.section;
                    const content = document.getElementById(sectionId + '-content');
                    const icon = this.querySelector('svg use');
                    
                    if (content.classList.contains('active')) {
                        content.classList.remove('active');
                        icon.setAttribute('href', 'assets/icons/icons.svg#icon-chevron-down');
                    } else {
                        content.classList.add('active');
                        icon.setAttribute('href', 'assets/icons/icons.svg#icon-chevron-up');
                    }
                });
            });

            // Opciones del árbol
            const treeOptions = document.querySelectorAll('.tree-option');
            treeOptions.forEach(option => {
                option.addEventListener('click', function() {
                    const optionValue = this.dataset.option;
                    const subOptions = this.nextElementSibling;
                    
                    // Remover selección de todas las opciones
                    treeOptions.forEach(opt => opt.classList.remove('selected'));
                    this.classList.add('selected');
                    
                    // Mostrar subopciones si existen
                    if (subOptions && subOptions.classList.contains('tree-suboptions')) {
                        subOptions.classList.add('active');
                    }
                    
                    selectedOptions.categoriaPrincipal = this.textContent.trim();
                    selectedOptions.categoriaSecundaria = '';
                    selectedOptions.subcategoria = '';
                    
                    updateFormDisplay();
                });
            });

            // Subopciones del árbol
            const treeSubOptions = document.querySelectorAll('.tree-suboption');
            treeSubOptions.forEach(subOption => {
                subOption.addEventListener('click', function() {
                    const subOptionValue = this.dataset.suboption;
                    
                    // Remover selección de todas las subopciones
                    treeSubOptions.forEach(sub => sub.classList.remove('selected'));
                    this.classList.add('selected');
                    
                    selectedOptions.categoriaSecundaria = this.textContent.trim();
                    showSpecificFields(subOptionValue);
                    updateFormDisplay();
                });
            });

            // Mostrar campos específicos según la selección
            function showSpecificFields(subOption) {
                document.getElementById('campos_cita').style.display = 'none';
                document.getElementById('campos_volver_llamar').style.display = 'none';
                
                if (subOption === 'ingresara-clase-online' || subOption === 'vera-clases-grabadas' || subOption === 'asistiendo') {
                    document.getElementById('campos_cita').style.display = 'block';
                } else if (subOption === 'no-tiene-tiempo' || subOption === 'contacto-tercero') {
                    document.getElementById('campos_volver_llamar').style.display = 'block';
                }
            }

            // Actualizar campos del formulario
            function updateFormDisplay() {
                document.getElementById('tipo_contacto_display').value = selectedOptions.tipo === 'outbound' ? 'Outbound' : selectedOptions.tipo === 'inbound' ? 'Inbound' : '';
                document.getElementById('categoria_principal_display').value = selectedOptions.categoriaPrincipal;
                document.getElementById('categoria_secundaria_display').value = selectedOptions.categoriaSecundaria;
                document.getElementById('subcategoria_display').value = selectedOptions.subcategoria;
                
                document.getElementById('tipo_contacto_hidden').value = selectedOptions.tipo;
                document.getElementById('categoria_principal_hidden').value = selectedOptions.categoriaPrincipal;
                document.getElementById('categoria_secundaria_hidden').value = selectedOptions.categoriaSecundaria;
                document.getElementById('subcategoria_hidden').value = selectedOptions.subcategoria;
            }

            // Envío del formulario
            document.getElementById('gestionForm').addEventListener('submit', function(e) {
                e.preventDefault();
                
                if (!selectedOptions.tipo || !selectedOptions.categoriaPrincipal) {
                    liveAgent.showToast('Por favor, selecciona el tipo de contacto y al menos una categoría principal.', 'warning');
                    return;
                }
                
                const observaciones = document.querySelector('textarea[name="observaciones"]').value.trim();
                if (observaciones.length < 10) {
                    liveAgent.showToast('Las observaciones deben tener al menos 10 caracteres.', 'warning');
                    return;
                }
                
                enviarGestion();
            });

            // Función para enviar la gestión
            async function enviarGestion() {
                const formData = new FormData();
                formData.append('cliente_id', document.querySelector('input[name="cliente_id"]').value);
                formData.append('tipo_contacto', selectedOptions.tipo);
                formData.append('categoria_principal', selectedOptions.categoriaPrincipal);
                formData.append('categoria_secundaria', selectedOptions.categoriaSecundaria);
                formData.append('subcategoria', selectedOptions.subcategoria);
                formData.append('observaciones', document.querySelector('textarea[name="observaciones"]').value);

                // Agregar campos específicos si están visibles
                if (document.getElementById('campos_cita').style.display !== 'none') {
                    const fechaCita = document.querySelector('input[name="fecha_cita"]').value;
                    const horaCita = document.querySelector('input[name="hora_cita"]').value;
                    const lugarCita = document.querySelector('input[name="lugar_cita"]').value;
                    
                    if (fechaCita && horaCita && lugarCita) {
                        formData.append('fecha_cita', fechaCita);
                        formData.append('hora_cita', horaCita);
                        formData.append('lugar_cita', lugarCita);
                    }
                }

                if (document.getElementById('campos_volver_llamar').style.display !== 'none') {
                    const fechaProximo = document.querySelector('input[name="fecha_proximo_contacto"]').value;
                    const horaProximo = document.querySelector('input[name="hora_proximo_contacto"]').value;
                    
                    if (fechaProximo && horaProximo) {
                        formData.append('fecha_proximo_contacto', fechaProximo);
                        formData.append('hora_proximo_contacto', horaProximo);
                    }
                }

                try {
                    const response = await fetch('index.php?action=asesor_guardar_gestion', {
                        method: 'POST',
                        body: formData
                    });
                    
                    const result = await response.json();
                    
                    if (result.success) {
                        liveAgent.showToast(result.message, 'success');
                        setTimeout(() => {
                            window.location.href = 'index.php?action=asesor_clientes';
                        }, 2000);
                    } else {
                        liveAgent.showToast('Error: ' + result.error, 'error');
                    }
                } catch (error) {
                    console.error('Error al enviar la gestión:', error);
                    liveAgent.showToast('Error al enviar la gestión. Por favor, intenta de nuevo.', 'error');
                }
            }
        });

        // Función para limpiar el formulario
        function limpiarFormulario() {
            document.getElementById('gestionForm').reset();
            selectedOptions = {
                tipo: '',
                categoriaPrincipal: '',
                categoriaSecundaria: '',
                subcategoria: ''
            };
            
            document.querySelectorAll('.tipification-btn').forEach(btn => btn.classList.remove('active'));
            document.querySelectorAll('.tipification-tree').forEach(tree => tree.style.display = 'none');
            document.querySelectorAll('.tree-option, .tree-suboption').forEach(opt => opt.classList.remove('selected'));
            document.getElementById('campos_cita').style.display = 'none';
            document.getElementById('campos_volver_llamar').style.display = 'none';
            
            updateFormDisplay();
        }
    </script>
</body>
</html>
