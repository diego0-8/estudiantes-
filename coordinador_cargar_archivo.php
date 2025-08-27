<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cargar Archivo CSV - Coordinador</title>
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
            <a href="index.php?action=coordinador_cargar_archivo" class="nav-link active">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    <polyline points="7,10 12,15 17,10" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    <line x1="12" y1="15" x2="12" y2="3" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
                Cargar Archivo
            </a>
            <a href="index.php?action=coordinador_tareas" class="nav-link">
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
                <h1>Cargar Archivo CSV</h1>
                <p>Sube y procesa archivos CSV con listas de estudiantes</p>
            </div>
            <div class="page-actions">
                <a href="ejemplo_estudiantes.csv" download class="btn btn-secondary">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        <polyline points="7,10 12,15 17,10" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        <line x1="12" y1="15" x2="12" y2="3" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    Descargar Ejemplo
                </a>
            </div>
        </div>

        <!-- Información del Archivo -->
        <div class="card">
            <div class="card-header">
                <h3>Información del Archivo</h3>
                <p>Requisitos y formato esperado</p>
            </div>
            <div class="card-body">
                <div class="info-grid">
                    <div class="info-item">
                        <div class="info-icon">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                <polyline points="14,2 14,8 20,8" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                <line x1="16" y1="13" x2="8" y2="13" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                <line x1="16" y1="17" x2="8" y2="17" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                <polyline points="10,9 9,9 8,9" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </div>
                        <div class="info-content">
                            <h4>Formato CSV</h4>
                            <p>El archivo debe estar en formato CSV con encabezados en la primera fila</p>
                        </div>
                    </div>
                    
                    <div class="info-item">
                        <div class="info-icon">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M12 2v20M2 12h20" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </div>
                        <div class="info-content">
                            <h4>Tamaño Máximo</h4>
                            <p>El archivo no debe superar los 500MB</p>
                        </div>
                    </div>
                    
                                         <div class="info-item">
                         <div class="info-icon">
                             <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                 <path d="M9 12l2 2 4-4" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                 <path d="M21 12c0 4.97-4.03 9-9 9s-9-4.03-9-9 4.03-9 9-9 9 4.03 9 9z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                             </svg>
                         </div>
                         <div class="info-content">
                             <h4>Columnas Obligatorias</h4>
                             <p>Nombre, Celular, Correo, Dirección, Ciudad</p>
                         </div>
                     </div>
                </div>
            </div>
        </div>

        <!-- Formulario de Carga -->
        <div class="card">
            <div class="card-header">
                <h3>Subir Archivo</h3>
                <p>Selecciona el archivo CSV que deseas procesar</p>
            </div>
            <div class="card-body">
                <form id="uploadForm" enctype="multipart/form-data" class="upload-form">
                    <div class="form-group">
                        <label for="archivo">Archivo CSV</label>
                        <div class="file-upload-area" id="fileUploadArea">
                            <input type="file" id="archivo" name="archivo" accept=".csv" required class="file-input">
                            <div class="upload-placeholder">
                                <svg width="48" height="48" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                    <polyline points="7,10 12,15 17,10" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                    <line x1="12" y1="15" x2="12" y2="3" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                                <h4>Arrastra tu archivo aquí o haz clic para seleccionar</h4>
                                <p>Solo archivos CSV hasta 500MB</p>
                            </div>
                            <div class="file-info" id="fileInfo" style="display: none;">
                                <div class="file-details">
                                    <span class="file-name" id="fileName"></span>
                                    <span class="file-size" id="fileSize"></span>
                                </div>
                                <button type="button" class="btn-remove-file" onclick="removeFile()">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <line x1="18" y1="6" x2="6" y2="18" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                        <line x1="6" y1="6" x2="18" y2="18" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="descripcion">Descripción (Opcional)</label>
                        <input type="text" id="descripcion" name="descripcion" placeholder="Describe el contenido del archivo" class="form-control">
                    </div>
                    
                    <div class="form-actions">
                        <button type="button" class="btn btn-secondary" onclick="window.history.back()">Cancelar</button>
                        <button type="submit" class="btn btn-primary" id="submitBtn">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                <polyline points="7,10 12,15 17,10" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                <line x1="12" y1="15" x2="12" y2="3" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                            Procesar Archivo
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Progreso de Carga -->
        <div class="card" id="progressCard" style="display: none;">
            <div class="card-header">
                <h3>Procesando Archivo</h3>
                <p>Por favor espera mientras se procesa tu archivo</p>
            </div>
            <div class="card-body">
                <div class="progress-container">
                    <div class="progress-bar">
                        <div class="progress-fill" id="progressFill" style="width: 0%"></div>
                    </div>
                    <div class="progress-text" id="progressText">0%</div>
                </div>
                <div class="progress-status" id="progressStatus">
                    Iniciando procesamiento...
                </div>
            </div>
        </div>

        <!-- Resultados -->
        <div class="card" id="resultsCard" style="display: none;">
            <div class="card-header">
                <h3>Resultados del Procesamiento</h3>
                <p>Resumen de la operación</p>
            </div>
            <div class="card-body">
                <div class="results-summary" id="resultsSummary">
                    <!-- Los resultados se mostrarán aquí -->
                </div>
            </div>
        </div>

        <!-- Modal para Nombrar Base de Datos (solo primera vez) -->
        <?php if (!isset($nombreBaseDatos) || empty($nombreBaseDatos)): ?>
            <div id="modalNombreBD" class="modal show">
                <div class="modal-content">
                    <div class="modal-header">
                        <h3>Configurar Base de Datos</h3>
                        <p>Esta es la primera vez que cargas estudiantes. Asigna un nombre a tu base de datos.</p>
                    </div>
                    <div class="modal-body">
                        <form id="formNombreBD">
                            <div class="form-group">
                                <label for="nombre-base-datos">Nombre de la Base de Datos:</label>
                                <input type="text" id="nombre-base-datos" name="nombre_base_datos" class="form-control" 
                                       placeholder="Ej: Estudiantes IPS 2024, Base Principal, etc." required>
                                <small class="form-help">Este nombre identificará tu base de datos principal</small>
                            </div>
                            <div class="form-actions">
                                <button type="submit" class="btn btn-primary">Guardar Nombre</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </main>

    <!-- Scripts -->
    <script src="assets/js/liveagent.js"></script>
    <script>
        // Inicializar LiveAgent
        const liveAgent = new LiveAgent();
        
        // Variables globales
        let currentFile = null;
        
        // Configurar drag and drop
        const fileUploadArea = document.getElementById('fileUploadArea');
        const fileInput = document.getElementById('archivo');
        
        // Eventos de drag and drop
        fileUploadArea.addEventListener('dragover', (e) => {
            e.preventDefault();
            fileUploadArea.classList.add('drag-over');
        });
        
        fileUploadArea.addEventListener('dragleave', () => {
            fileUploadArea.classList.remove('drag-over');
        });
        
        fileUploadArea.addEventListener('drop', (e) => {
            e.preventDefault();
            fileUploadArea.classList.remove('drag-over');
            const files = e.dataTransfer.files;
            if (files.length > 0) {
                handleFileSelect(files[0]);
            }
        });
        
        // Click en el área de upload
        fileUploadArea.addEventListener('click', () => {
            fileInput.click();
        });
        
        // Cambio de archivo
        fileInput.addEventListener('change', (e) => {
            if (e.target.files.length > 0) {
                handleFileSelect(e.target.files[0]);
            }
        });
        
        // Manejar selección de archivo
        function handleFileSelect(file) {
            if (file.type !== 'text/csv' && !file.name.endsWith('.csv')) {
                liveAgent.showToast('Por favor selecciona un archivo CSV válido', 'error');
                return;
            }
            
            if (file.size > 500 * 1024 * 1024) {
                liveAgent.showToast('El archivo es demasiado grande. Máximo 500MB', 'error');
                return;
            }
            
            currentFile = file;
            showFileInfo(file);
        }
        
        // Mostrar información del archivo
        function showFileInfo(file) {
            const fileInfo = document.getElementById('fileInfo');
            const fileName = document.getElementById('fileName');
            const fileSize = document.getElementById('fileSize');
            
            fileName.textContent = file.name;
            fileSize.textContent = formatFileSize(file.size);
            
            fileInfo.style.display = 'flex';
            document.querySelector('.upload-placeholder').style.display = 'none';
        }
        
        // Remover archivo
        function removeFile() {
            currentFile = null;
            fileInput.value = '';
            document.getElementById('fileInfo').style.display = 'none';
            document.querySelector('.upload-placeholder').style.display = 'block';
        }
        
        // Formatear tamaño de archivo
        function formatFileSize(bytes) {
            if (bytes === 0) return '0 Bytes';
            const k = 1024;
            const sizes = ['Bytes', 'KB', 'MB', 'GB'];
            const i = Math.floor(Math.log(bytes) / Math.log(k));
            return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
        }
        
        // Manejar envío del formulario
        document.getElementById('uploadForm').addEventListener('submit', async function(e) {
            e.preventDefault();
            
            if (!currentFile) {
                liveAgent.showToast('Por favor selecciona un archivo', 'error');
                return;
            }
            
            const formData = new FormData();
            formData.append('archivo', currentFile);
            formData.append('descripcion', document.getElementById('descripcion').value);
            
            // Mostrar progreso
            showProgress();
            
            try {
                const response = await fetch('index.php?action=coordinador_procesar_archivo', {
                    method: 'POST',
                    body: formData
                });
                
                const result = await response.json();
                
                if (result.success) {
                    hideProgress();
                    showResults(result);
                    liveAgent.showToast('Archivo procesado exitosamente', 'success');
                } else {
                    hideProgress();
                    liveAgent.showToast(result.error || 'Error al procesar el archivo', 'error');
                }
                
            } catch (error) {
                hideProgress();
                console.error('Error:', error);
                liveAgent.showToast('Error de conexión', 'error');
            }
        });
        
        // Mostrar progreso
        function showProgress() {
            document.getElementById('progressCard').style.display = 'block';
            document.getElementById('submitBtn').disabled = true;
            
            // Simular progreso
            let progress = 0;
            const progressFill = document.getElementById('progressFill');
            const progressText = document.getElementById('progressText');
            const progressStatus = document.getElementById('progressStatus');
            
            const interval = setInterval(() => {
                progress += Math.random() * 15;
                if (progress > 90) progress = 90;
                
                progressFill.style.width = progress + '%';
                progressText.textContent = Math.round(progress) + '%';
                
                if (progress >= 90) {
                    clearInterval(interval);
                    progressStatus.textContent = 'Finalizando procesamiento...';
                }
            }, 200);
        }
        
        // Ocultar progreso
        function hideProgress() {
            document.getElementById('progressCard').style.display = 'none';
            document.getElementById('submitBtn').disabled = false;
        }
        
        // Mostrar resultados
        function showResults(result) {
            const resultsCard = document.getElementById('resultsCard');
            const resultsSummary = document.getElementById('resultsSummary');
            
            resultsSummary.innerHTML = `
                <div class="result-item success">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M9 12l2 2 4-4" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M21 12c0 4.97-4.03 9-9 9s-9-4.03-9-9 4.03-9 9-9 9 4.03 9 9z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    <div class="result-content">
                        <h4>Archivo procesado exitosamente</h4>
                        <p>Se han procesado ${result.clientes_procesados || 0} registros del archivo.</p>
                    </div>
                </div>
            `;
            
            resultsCard.style.display = 'block';
        }
        
        // Formulario para nombrar base de datos
        document.addEventListener('DOMContentLoaded', function() {
            const formNombreBD = document.getElementById('formNombreBD');
            if (formNombreBD) {
                formNombreBD.addEventListener('submit', async function(e) {
                    e.preventDefault();
                    
                    const nombreBD = document.getElementById('nombre-base-datos').value.trim();
                    if (!nombreBD) {
                        liveAgent.showToast('Por favor ingresa un nombre para la base de datos', 'error');
                        return;
                    }
                    
                    try {
                        const response = await fetch('index.php?action=configurar_nombre_bd', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/x-www-form-urlencoded',
                            },
                            body: `nombre_base_datos=${encodeURIComponent(nombreBD)}`
                        });
                        
                        const result = await response.json();
                        
                        if (result.success) {
                            liveAgent.showToast('Nombre de base de datos configurado exitosamente', 'success');
                            setTimeout(() => {
                                window.location.reload();
                            }, 1500);
                        } else {
                            liveAgent.showToast(result.error || 'Error al configurar nombre', 'error');
                        }
                        
                    } catch (error) {
                        console.error('Error:', error);
                        liveAgent.showToast('Error de conexión', 'error');
                    }
                });
            }
        });
        
        // Marcar enlace activo en sidebar
        document.addEventListener('DOMContentLoaded', function() {
            liveAgent.markActiveSidebarLink('index.php?action=coordinador_cargar_archivo');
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
