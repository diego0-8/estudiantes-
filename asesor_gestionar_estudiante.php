<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestionar Estudiante - Sistema de Gestión</title>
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
                        <span><?php echo $_SESSION['user_name'] ?? 'Asesor'; ?></span>
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="m6 9 6 6 6-6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </button>
                    
                    <div class="user-dropdown">
                        <a href="index.php?action=asesor_dashboard" class="dropdown-item">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <rect x="3" y="3" width="7" height="7" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                <rect x="14" y="3" width="7" height="7" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                <rect x="14" y="14" width="7" height="7" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                <rect x="3" y="14" width="7" height="7" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                            Dashboard
                        </a>
                        <a href="index.php?action=asesor_clientes" class="dropdown-item">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                <circle cx="9" cy="7" r="4" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M23 21v-2a4 4 0 0 0-3-3.87" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M16 3.13a4 4 0 0 1 0 7.75" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                            Clientes
                        </a>
                        <a href="index.php?action=asesor_gestionar_cliente" class="dropdown-item active">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                            Gestionar Cliente
                        </a>
                        <a href="index.php?action=asesor_citas" class="dropdown-item">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <rect x="3" y="4" width="18" height="18" rx="2" ry="2" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                <line x1="16" y1="2" x2="16" y2="6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                <line x1="8" y1="2" x2="8" y2="6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                <line x1="3" y1="10" x2="21" y2="10" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                            Citas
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

    <!-- Contenido Principal -->
    <main class="main-content">
        <div class="page-header">
            <div class="page-title">
                <h1>Gestionar Estudiante</h1>
                <p>Realiza la tipificación y gestión del estudiante</p>
            </div>
            
            <div class="page-actions">
                <a href="index.php?action=asesor_clientes" class="btn btn-outline">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M19 12H5M12 19l-7-7 7-7" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    Volver a Clientes
                </a>
            </div>
        </div>

        <!-- Información del Estudiante -->
        <div class="card">
            <div class="card-header">
                <h3>Información del Estudiante</h3>
            </div>
            <div class="card-body">
                <div class="student-info-grid">
                    <div class="student-avatar-large">
                        <svg width="48" height="48" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            <circle cx="12" cy="7" r="4" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </div>
                    
                    <div class="student-details">
                        <h4><?php echo htmlspecialchars($estudiante['nombre'] ?? 'Nombre del Estudiante'); ?></h4>
                        <div class="student-meta">
                            <span class="meta-item">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                    <circle cx="12" cy="10" r="3" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                                <?php echo htmlspecialchars($estudiante['direccion'] ?? 'Dirección no disponible'); ?>
                            </span>
                            <span class="meta-item">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                                <?php echo htmlspecialchars($estudiante['celular'] ?? 'Teléfono no disponible'); ?>
                            </span>
                            <span class="meta-item">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                    <polyline points="22,6 12,13 2,6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                                <?php echo htmlspecialchars($estudiante['correo'] ?? 'Email no disponible'); ?>
                            </span>
                        </div>
                    </div>
                    
                                         <div class="student-status">
                         <span class="badge badge-<?php echo $estudiante['estado'] === 'en_gestion' ? 'warning' : ($estudiante['estado'] === 'gestionado' ? 'success' : ($estudiante['estado'] === 'no_contactado' ? 'danger' : 'info')); ?>">
                             <?php echo ucfirst(str_replace('_', ' ', $estudiante['estado'] ?? 'pendiente')); ?>
                         </span>
                         <p class="status-date">Asignado: <?php echo $estudiante['fecha_asignacion'] ? date('d/m/Y H:i', strtotime($estudiante['fecha_asignacion'])) : 'Fecha no disponible'; ?></p>
                     </div>
                </div>
            </div>
        </div>

        <!-- Formulario de Tipificación -->
        <div class="card">
            <div class="card-header">
                <h3>Sistema de Tipificación</h3>
                <p>Selecciona las opciones para clasificar la gestión</p>
            </div>
            <div class="card-body">
                <form id="tipificacion-form" class="tipificacion-form" action="index.php?action=asesor_guardar_tipificacion" method="POST">
                    <input type="hidden" name="estudiante_id" value="<?php echo $estudiante['id'] ?? ''; ?>">
                    
                    <!-- Primera Tipificación -->
                    <div class="form-group">
                        <label for="tipificacion_1" class="form-label">Tipo de Gestión *</label>
                        <select name="tipificacion_1" id="tipificacion_1" class="form-select" required onchange="cargarSegundaTipificacion()">
                            <option value="">Selecciona una opción</option>
                            <option value="outbound">Outbound</option>
                            <option value="inbound">Inbound</option>
                        </select>
                    </div>

                    <!-- Instrucciones para el usuario -->
                    <div class="alert alert-info">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                        <strong>Instrucciones:</strong> Selecciona primero el tipo de gestión (Outbound o Inbound) para ver las opciones disponibles.
                    </div>

                    <!-- Segunda Tipificación (Outbound) -->
                    <div class="form-group" id="outbound_options" style="display: none;">
                        <label for="tipificacion_2_outbound" class="form-label">Resultado de la Gestión *</label>
                        <select name="tipificacion_2_outbound" id="tipificacion_2_outbound" class="form-select" onchange="cargarTerceraTipificacion('outbound')">
                            <option value="">Selecciona una opción</option>
                            <option value="efectivo">Efectivo</option>
                            <option value="contacto_no_exitoso">Contacto No Exitoso</option>
                        </select>
                    </div>

                    <!-- Segunda Tipificación (Inbound) -->
                    <div class="form-group" id="inbound_options" style="display: none;">
                        <label for="tipificacion_2_inbound" class="form-label">Tipo de Solicitud *</label>
                        <select name="tipificacion_2_inbound" id="tipificacion_2_inbound" class="form-select" onchange="cargarTerceraTipificacion('inbound')">
                            <option value="">Selecciona una opción</option>
                            <option value="solicitud">Solicitud</option>
                            <option value="incidente">Incidente</option>
                        </select>
                    </div>

                    <!-- Tercera Tipificación (Outbound - Efectivo) -->
                    <div class="form-group" id="outbound_efectivo_options" style="display: none;">
                        <label for="tipificacion_3_outbound_efectivo" class="form-label">Acción del Estudiante *</label>
                        <select name="tipificacion_3_outbound_efectivo" id="tipificacion_3_outbound_efectivo" class="form-select" onchange="mostrarCampoAgendamiento()">
                            <option value="">Selecciona una opción</option>
                            <option value="ingresara_a_clase">Ingresará a clase</option>
                            <option value="volver_a_llamar">Volver a llamar</option>
                            <option value="desiste">Desiste</option>
                        </select>
                    </div>

                    <!-- Tercera Tipificación (Outbound - Contacto No Exitoso) -->
                    <div class="form-group" id="outbound_no_exitoso_options" style="display: none;">
                        <label for="tipificacion_3_outbound_no_exitoso" class="form-label">Razón del Contacto No Exitoso *</label>
                        <select name="tipificacion_3_outbound_no_exitoso" id="tipificacion_3_outbound_no_exitoso" class="form-select">
                            <option value="">Selecciona una opción</option>
                            <option value="no_contesta">No contesta</option>
                            <option value="numero_incorrecto">Número incorrecto</option>
                            <option value="numero_fuera_servicio">Número fuera de servicio</option>
                            <option value="buzon_voz">Buzón de voz</option>
                            <option value="llamada_colgada">Llamada colgada</option>
                        </select>
                    </div>

                    <!-- Tercera Tipificación (Inbound - Solicitud) -->
                    <div class="form-group" id="inbound_solicitud_options" style="display: none;">
                        <label for="tipificacion_3_inbound_solicitud" class="form-label">Tipo de Solicitud *</label>
                        <select name="tipificacion_3_inbound_solicitud" id="tipificacion_3_inbound_solicitud" class="form-select">
                            <option value="">Selecciona una opción</option>
                            <option value="cambio_franja_horaria">Cambio de franja horaria</option>
                            <option value="cambio_nivel">Cambio de nivel</option>
                            <option value="asistencia_clase">Asistencia a clase</option>
                            <option value="consultar_asistencias">Consultar mis asistencias</option>
                            <option value="acceso_plataforma">Acceso a la plataforma</option>
                            <option value="acceso_videos">Acceso a videos/grabaciones</option>
                            <option value="acceso_clase">Acceso a la clase</option>
                            <option value="fecha_inicio_fin">Fecha inicio y fin de curso</option>
                            <option value="certificado_estudio">Certificado de Estudio</option>
                            <option value="subir_talleres">Cómo subir los talleres al aula</option>
                            <option value="informacion_incentivos">Información de incentivos</option>
                            <option value="recuperar_asistencias">Cómo recuperar mis asistencias</option>
                            <option value="curso_nivelatorio">Curso nivelatorio</option>
                            <option value="desistidos">Desistidos</option>
                            <option value="actualizacion_datos">Actualización de Datos</option>
                        </select>
                    </div>

                    <!-- Tercera Tipificación (Inbound - Incidente) -->
                    <div class="form-group" id="inbound_incidente_options" style="display: none;">
                        <label for="tipificacion_3_inbound_incidente" class="form-label">Tipo de Incidente *</label>
                        <select name="tipificacion_3_inbound_incidente" id="tipificacion_3_inbound_incidente" class="form-select">
                            <option value="">Selecciona una opción</option>
                            <option value="acceso_videos_incidente">Acceso a videos/grabaciones</option>
                            <option value="indisponibilidad_plataforma">Indisponibilidad de Plataforma</option>
                            <option value="cruce_horarios">Cruce horarios de clase</option>
                            <option value="no_permite_ingresar">No permite ingresar a clase</option>
                            <option value="no_permite_subir">No permite subir actividades (tareas, talleres)</option>
                            <option value="inconformidad_docente">Inconformidad con el docente</option>
                            <option value="docente_no_asiste">Docente no asiste a clase</option>
                        </select>
                    </div>

                    <!-- Cuarta Tipificación (Outbound - Efectivo - Ingresará a clase) -->
                    <div class="form-group" id="outbound_efectivo_ingresara_options" style="display: none;">
                        <label for="tipificacion_4_outbound_ingresara" class="form-label">Modalidad de Clase *</label>
                        <select name="tipificacion_4_outbound_ingresara" id="tipificacion_4_outbound_ingresara" class="form-select">
                            <option value="">Selecciona una opción</option>
                            <option value="ingresara_clase_online">Ingresará a clase online</option>
                            <option value="vera_clases_grabadas">Verá las clases grabadas</option>
                            <option value="asistiendo">Asistiendo</option>
                        </select>
                    </div>

                    <!-- Cuarta Tipificación (Outbound - Efectivo - Volver a llamar) -->
                    <div class="form-group" id="outbound_efectivo_volver_options" style="display: none;">
                        <label for="tipificacion_4_outbound_volver" class="form-label">Razón para Volver a Llamar *</label>
                        <select name="tipificacion_4_outbound_volver" id="tipificacion_4_outbound_volver" class="form-select" onchange="mostrarCampoAgendamiento()">
                            <option value="">Selecciona una opción</option>
                            <option value="no_tiene_tiempo">No tiene tiempo de atender las llamadas</option>
                            <option value="contacto_tercero">Contacto con tercero</option>
                        </select>
                    </div>

                    <!-- Cuarta Tipificación (Outbound - Efectivo - Desiste) -->
                    <div class="form-group" id="outbound_efectivo_desiste_options" style="display: none;">
                        <label for="tipificacion_4_outbound_desiste" class="form-label">Razón del Desistimiento *</label>
                        <select name="tipificacion_4_outbound_desiste" id="tipificacion_4_outbound_desiste" class="form-select">
                            <option value="">Selecciona una opción</option>
                            <option value="trabaja_estudia">Trabaja y estudia</option>
                            <option value="otras_actividades">Otras actividades</option>
                            <option value="temas_personales">Temas personales</option>
                            <option value="contenido_curso">Contenido del curso</option>
                            <option value="horarios">Horarios</option>
                        </select>
                    </div>

                    <!-- Campo de Agendamiento (cuando aplique) -->
                    <div class="form-group" id="campo_agendamiento" style="display: none;">
                        <label for="fecha_proximo_contacto" class="form-label">Fecha y Hora para Próximo Contacto *</label>
                        <input type="datetime-local" name="fecha_proximo_contacto" id="fecha_proximo_contacto" class="form-control">
                    </div>

                    <!-- Campo de Observaciones -->
                    <div class="form-group">
                        <label for="observaciones" class="form-label">Observaciones *</label>
                        <textarea name="observaciones" id="observaciones" class="form-control" rows="4" placeholder="Describe los detalles de la gestión, acuerdos, compromisos, etc." required></textarea>
                    </div>

                    <!-- Botón de Guardar -->
                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary btn-lg">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                <polyline points="17,21 17,13 7,13 7,21" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                <polyline points="7,3 7,8 15,8" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                            Guardar Gestión
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </main>

    <!-- Scripts -->
    <script src="assets/js/liveagent.js"></script>
    <script>
        // Inicializar LiveAgent
        const liveAgent = new LiveAgent();
        
        // Funciones para manejar la tipificación en cascada
        function cargarSegundaTipificacion() {
            const primeraTipificacion = document.getElementById('tipificacion_1').value;
            
            // Ocultar todas las opciones de segunda tipificación
            document.getElementById('outbound_options').style.display = 'none';
            document.getElementById('inbound_options').style.display = 'none';
            
            // Ocultar todas las opciones de tercera tipificación
            ocultarTodasLasTercerasTipificaciones();
            
            // Mostrar la opción correspondiente
            if (primeraTipificacion === 'outbound') {
                document.getElementById('outbound_options').style.display = 'block';
            } else if (primeraTipificacion === 'inbound') {
                document.getElementById('inbound_options').style.display = 'block';
            }
        }
        
        function cargarTerceraTipificacion(tipo) {
            // Ocultar todas las opciones de tercera tipificación
            ocultarTodasLasTercerasTipificaciones();
            
            if (tipo === 'outbound') {
                const segundaTipificacion = document.getElementById('tipificacion_2_outbound').value;
                
                if (segundaTipificacion === 'efectivo') {
                    document.getElementById('outbound_efectivo_options').style.display = 'block';
                } else if (segundaTipificacion === 'contacto_no_exitoso') {
                    document.getElementById('outbound_no_exitoso_options').style.display = 'block';
                }
            } else if (tipo === 'inbound') {
                const segundaTipificacion = document.getElementById('tipificacion_2_inbound').value;
                
                if (segundaTipificacion === 'solicitud') {
                    document.getElementById('inbound_solicitud_options').style.display = 'block';
                } else if (segundaTipificacion === 'incidente') {
                    document.getElementById('inbound_incidente_options').style.display = 'block';
                }
            }
        }
        
        function mostrarCampoAgendamiento() {
            const primeraTipificacion = document.getElementById('tipificacion_1').value;
            const segundaTipificacion = document.getElementById('tipificacion_2_outbound').value;
            const terceraTipificacion = document.getElementById('tipificacion_3_outbound_efectivo').value;
            const cuartaTipificacion = document.getElementById('tipificacion_4_outbound_volver').value;
            
            // Mostrar campo de agendamiento solo para "Volver a llamar"
            if (primeraTipificacion === 'outbound' && 
                segundaTipificacion === 'efectivo' && 
                (terceraTipificacion === 'volver_a_llamar' || cuartaTipificacion === 'no_tiene_tiempo' || cuartaTipificacion === 'contacto_tercero')) {
                document.getElementById('campo_agendamiento').style.display = 'block';
            } else {
                document.getElementById('campo_agendamiento').style.display = 'none';
            }
        }
        
        function ocultarTodasLasTercerasTipificaciones() {
            const opciones = [
                'outbound_efectivo_options',
                'outbound_no_exitoso_options',
                'inbound_solicitud_options',
                'inbound_incidente_options',
                'outbound_efectivo_ingresara_options',
                'outbound_efectivo_volver_options',
                'outbound_efectivo_desiste_options'
            ];
            
            opciones.forEach(opcion => {
                document.getElementById(opcion).style.display = 'none';
            });
        }
        
        // Manejar el envío del formulario
        document.getElementById('tipificacion-form').addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Validar que se hayan seleccionado las opciones requeridas
            const primeraTipificacion = document.getElementById('tipificacion_1').value;
            if (!primeraTipificacion) {
                liveAgent.showToast('Debes seleccionar el tipo de gestión', 'error');
                return;
            }
            
            // Validar observaciones
            const observaciones = document.getElementById('observaciones').value.trim();
            if (!observaciones) {
                liveAgent.showToast('Debes escribir las observaciones', 'error');
                return;
            }
            
            // Validar campo de agendamiento si es requerido
            if (document.getElementById('campo_agendamiento').style.display !== 'none') {
                const fechaProximoContacto = document.getElementById('fecha_proximo_contacto').value;
                if (!fechaProximoContacto) {
                    liveAgent.showToast('Debes seleccionar fecha y hora para próximo contacto', 'error');
                    return;
                }
            }
            
            // Si pasa todas las validaciones, mostrar confirmación
            liveAgent.confirm(
                '¿Estás seguro de que quieres guardar esta gestión?',
                function() {
                    guardarTipificacion();
                },
                function() {
                    console.log('Guardado cancelado por el usuario');
                }
            );
        });
        
        // Función para guardar la tipificación
        function guardarTipificacion() {
            // Mostrar loading
            const loadingBtn = document.querySelector('#tipificacion-form button[type="submit"]');
            const originalText = loadingBtn.innerHTML;
            loadingBtn.innerHTML = '<svg class="animate-spin" width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" stroke-dasharray="31.416" stroke-dashoffset="31.416" transform="rotate(-90 12 12)"/></svg> Guardando...';
            loadingBtn.disabled = true;
            
            // Crear FormData con todos los campos del formulario
            const formData = new FormData(document.getElementById('tipificacion-form'));
            
            // Enviar vía AJAX
            fetch('index.php?action=asesor_guardar_tipificacion', {
                method: 'POST',
                body: formData
            })
            .then(response => {
                if (!response.ok) {
                    throw new Error('Error en la respuesta del servidor');
                }
                return response.json();
            })
            .then(data => {
                if (data.success) {
                    liveAgent.showToast('✅ Gestión guardada exitosamente', 'success');
                    
                    // Redirigir después de un breve delay
                    setTimeout(() => {
                        window.location.href = 'index.php?action=asesor_clientes';
                    }, 2000);
                } else {
                    liveAgent.showToast('❌ ' + (data.error || 'Error al guardar la gestión'), 'error');
                    // Restaurar botón
                    loadingBtn.innerHTML = originalText;
                    loadingBtn.disabled = false;
                }
            })
            .catch(error => {
                console.error('Error:', error);
                liveAgent.showToast('❌ Error de conexión al guardar la gestión', 'error');
                // Restaurar botón
                loadingBtn.innerHTML = originalText;
                loadingBtn.disabled = false;
            });
        }
        
        // Marcar enlace activo en sidebar
        document.addEventListener('DOMContentLoaded', function() {
            liveAgent.markActiveSidebarLink('index.php?action=asesor_gestionar_cliente');
        });
    </script>
    
    <!-- Incluir funciones comunes -->
    <script src="assets/js/asesor-common.js"></script>
</body>
</html>
