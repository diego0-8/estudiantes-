<?php
/**
 * Controlador del Asesor
 * Maneja todas las operaciones relacionadas con el rol de asesor
 */

require_once 'models/Database.php';

class AsesorController {
    private $db;
    
    public function __construct() {
        $this->db = new Database();
    }
    
    /**
     * Dashboard principal del asesor
     */
    public function dashboard() {
        // Verificar sesión
        if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'asesor') {
            header('Location: index.php?action=login');
            exit;
        }
        
        $asesorId = $_SESSION['user_id'];
        
        // Obtener estadísticas del asesor
        $estadisticas = $this->getEstadisticasAsesor($asesorId);
        
        // Obtener total de clientes asignados
        $sql_total = "SELECT COUNT(*) as total FROM estudiantes WHERE asesor_id = ?";
        $total_result = $this->db->fetch($sql_total, [$asesorId]);
        $totalClientes = $total_result['total'];
        
        // Obtener total de pendientes
        $sql_pendientes = "SELECT COUNT(*) as total FROM estudiantes WHERE asesor_id = ? AND estado = 'pendiente'";
        $pendientes_result = $this->db->fetch($sql_pendientes, [$asesorId]);
        $totalPendientes = $pendientes_result['total'];
        
        // Obtener total de completados
        $sql_completados = "SELECT COUNT(*) as total FROM estudiantes WHERE asesor_id = ? AND estado = 'gestionado'";
        $completados_result = $this->db->fetch($sql_completados, [$asesorId]);
        $totalCompletados = $completados_result['total'];
        
        // Obtener lista de estudiantes asignados
        $sql_estudiantes = "SELECT 
                                id, 
                                nombre, 
                                celular as cedula, 
                                celular as telefono,
                                estado, 
                                fecha_asignacion,
                                fecha_creacion,
                                direccion
                            FROM estudiantes 
                            WHERE asesor_id = ? 
                            ORDER BY fecha_asignacion DESC, fecha_creacion DESC 
                            LIMIT 10";
        $estudiantes = $this->db->fetchAll($sql_estudiantes, [$asesorId]);
        
        // Incluir la vista
        include 'views/asesor_dashboard.php';
    }
    
    /**
     * Gestionar clientes del asesor
     */
    public function clientes() {
        if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'asesor') {
            header('Location: index.php?action=login');
            exit;
        }
        
        $asesorId = $_SESSION['user_id'];
        
        // Obtener parámetros de paginación y búsqueda
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $search = isset($_GET['search']) ? trim($_GET['search']) : '';
        $estado_filter = isset($_GET['estado_filter']) ? $_GET['estado_filter'] : '';
        $tipificacion_filter = isset($_GET['tipificacion_filter']) ? $_GET['tipificacion_filter'] : '';
        
        // Configurar paginación
        $per_page = 5; // Mostrar solo 5 clientes por página
        $offset = ($page - 1) * $per_page;
        
        // Construir consulta base
        $where_conditions = ['asesor_id = ?'];
        $params = [$asesorId];
        
        if (!empty($search)) {
            $where_conditions[] = "(nombre_completo LIKE ? OR cedula LIKE ? OR telefono LIKE ?)";
            $search_param = "%$search%";
            $params[] = $search_param;
            $params[] = $search_param;
            $params[] = $search_param;
        }
        
        // Filtro por estado de gestión (gestionado o no gestionado)
        if (!empty($estado_filter)) {
            if ($estado_filter === 'gestionado') {
                // Clientes que han sido gestionados (tienen historial de gestión)
                $where_conditions[] = "id IN (
                    SELECT DISTINCT cliente_id 
                    FROM historial_gestion 
                    WHERE cliente_id = clientes.id
                )";
            } elseif ($estado_filter === 'no_gestionado') {
                // Clientes que NO han sido gestionados (no tienen historial de gestión)
                $where_conditions[] = "id NOT IN (
                    SELECT DISTINCT cliente_id 
                    FROM historial_gestion 
                    WHERE cliente_id = clientes.id
                )";
            }
        }
        
        // Filtro por tipificación (última gestión del cliente)
        if (!empty($tipificacion_filter)) {
            $where_conditions[] = "id IN (
                SELECT DISTINCT hg.cliente_id 
                FROM historial_gestion hg 
                WHERE hg.tipo_gestion = ? 
                ORDER BY hg.fecha_gestion DESC
            )";
            $params[] = $tipificacion_filter;
        }
        
        $where_clause = implode(' AND ', $where_conditions);
        
        // Obtener total de clientes
        $sql_count = "SELECT COUNT(*) as total FROM estudiantes WHERE $where_clause";
        $total_result = $this->db->fetch($sql_count, $params);
        $total_clientes = $total_result['total'];
        
        // Calcular total de páginas
        $total_pages = ceil($total_clientes / $per_page);
        
        // Obtener clientes con paginación
        $sql = "SELECT * FROM estudiantes WHERE $where_clause ORDER BY fecha_creacion DESC LIMIT ? OFFSET ?";
        $params_with_pagination = array_merge($params, [$per_page, $offset]);
        $clientes = $this->db->fetchAll($sql, $params_with_pagination);
        
        // Pasar variables a la vista
        $estado_filter = $estado_filter;
        $tipificacion_filter = $tipificacion_filter;
        $page = $page;
        $total_pages = $total_pages;
        
        include 'views/asesor_clientes.php';
    }
    
    /**
     * Gestionar cliente específico
     */
    public function gestionarCliente() {
        if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'asesor') {
            header('Location: index.php?action=login');
            exit;
        }
        
        $asesorId = $_SESSION['user_id'];
        $clienteId = $_GET['cliente_id'] ?? null;
        
        if (!$clienteId) {
            // Si no hay ID de cliente, redirigir a la lista de clientes
            header('Location: index.php?action=asesor_clientes');
            exit;
        }
        
        // Obtener datos del cliente específico
        $sql = "SELECT * FROM estudiantes WHERE id = ? AND asesor_id = ?";
        $cliente = $this->db->fetch($sql, [$clienteId, $asesorId]);
        
        if (!$cliente) {
            // Si el cliente no existe o no pertenece a este asesor, redirigir
            header('Location: index.php?action=asesor_clientes');
            exit;
        }
        
        // Obtener historial de gestiones del cliente con información detallada
        $sql = "SELECT 
                    t.*,
                    u.nombre_completo as asesor_nombre,
                    CASE 
                        WHEN t.categoria = 'Ingresará a clase' THEN 'Cita Programada'
                        WHEN t.categoria = 'Volver a llamar' THEN 'Volver a Llamar'
                        WHEN t.categoria = 'Desiste' THEN 'No le Interesa'
                        WHEN t.resultado = 'no_contesto' THEN 'No Contactado'
                        ELSE t.categoria
                    END as estado_gestion_formateado
                FROM tipificaciones t
                LEFT JOIN usuarios u ON t.asesor_id = u.id
                WHERE t.estudiante_id = ? 
                ORDER BY t.fecha_llamada DESC";
        $historialGestion = $this->db->fetchAll($sql, [$clienteId]);
        
        // Obtener citas del cliente (si tienes tabla de citas)
        // Por ahora comentamos esto ya que tu estructura actual no tiene tabla de citas
        // $sql = "SELECT * FROM citas WHERE cliente_id = ? ORDER BY fecha_cita DESC";
        // $citas = $this->db->fetchAll($sql, [$clienteId]);
        $citas = [];
        
        include 'views/asesor_gestionar_cliente.php';
    }
    
    /**
     * Gestionar citas del asesor
     */
    public function citas() {
        if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'asesor') {
            header('Location: index.php?action=login');
            exit;
        }
        
        $asesorId = $_SESSION['user_id'];
        
        // Obtener parámetros de paginación y búsqueda
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $search = isset($_GET['search']) ? trim($_GET['search']) : '';
        $estado_filter = isset($_GET['estado_filter']) ? $_GET['estado_filter'] : '';
        
        // Configurar paginación
        $per_page = 5; // Mostrar solo 5 citas por página
        $offset = ($page - 1) * $per_page;
        
        // Construir consulta base
        $where_conditions = ['e.asesor_id = ?'];
        $params = [$asesorId];
        
        if (!empty($search)) {
            $where_conditions[] = "(e.nombre LIKE ? OR e.celular LIKE ?)";
            $search_param = "%$search%";
            $params[] = $search_param;
            $params[] = $search_param;
        }
        
        if (!empty($estado_filter)) {
            $where_conditions[] = "e.estado = ?";
            $params[] = $estado_filter;
        }
        
        $where_clause = implode(' AND ', $where_conditions);
        
        // Obtener total de estudiantes asignados al asesor
        $sql_count = "SELECT COUNT(*) as total FROM estudiantes e 
                      WHERE $where_clause";
        $total_result = $this->db->query($sql_count, $params);
        $total_citas = $total_result->fetch(PDO::FETCH_ASSOC)['total'];
        
        // Calcular total de páginas
        $total_pages = ceil($total_citas / $per_page);
        
        // Pasar variables a la vista
        $estado_filter = $estado_filter;
        $page = $page;
        
        // Obtener estudiantes asignados al asesor con paginación
        if ($total_citas > 0) {
            $sql = "SELECT 
                        e.id,
                        e.nombre as cliente_nombre,
                        e.celular as telefono,
                        e.celular as cedula,
                        e.fecha_asignacion as fecha_cita,
                        e.estado,
                        'Asignado' as tipo_cita,
                        e.direccion as observaciones,
                        e.id as cliente_id
                    FROM estudiantes e 
                    WHERE $where_clause
                    ORDER BY e.fecha_asignacion DESC, e.fecha_creacion DESC 
                    LIMIT ? OFFSET ?";
            $params_with_pagination = array_merge($params, [$per_page, $offset]);
            $citas_result = $this->db->query($sql, $params_with_pagination);
            $citas = $citas_result->fetchAll(PDO::FETCH_ASSOC);
        } else {
            $citas = [];
        }
        
        include 'views/asesor_citas.php';
    }
    
    /**
     * Cerrar sesión del asesor
     */
    public function cerrarSesion() {
        session_destroy();
        header('Location: index.php?action=login');
        exit;
    }
    
    /**
     * Obtener estadísticas del asesor
     */
    private function getEstadisticasAsesor($asesorId) {
        $sql = "SELECT 
                    COUNT(CASE WHEN e.estado = 'en_gestion' THEN 1 END) as clientes_gestionados,
                    COUNT(CASE WHEN e.estado = 'pendiente' THEN 1 END) as clientes_pendientes,
                    COUNT(CASE WHEN e.estado = 'gestionado' THEN 1 END) as citas_registradas
                FROM estudiantes e 
                WHERE e.asesor_id = ?";
        
        return $this->db->fetch($sql, [$asesorId]);
    }
    
    /**
     * Obtener clientes asignados al asesor
     */
    public function getClientesAsignados($asesorId) {
        $sql = "SELECT * FROM estudiantes WHERE asesor_id = ? ORDER BY fecha_creacion DESC";
        return $this->db->fetchAll($sql, [$asesorId]);
    }
    
    /**
     * Obtener estudiantes asignados al asesor
     */
    public function getCitasAsesor($asesorId) {
        $sql = "SELECT 
                    e.id as estudiante_id,
                    e.nombre as cliente_nombre,
                    e.celular as telefono,
                    e.fecha_asignacion as fecha_cita,
                    e.estado
                FROM estudiantes e 
                WHERE e.asesor_id = ?
                ORDER BY e.fecha_asignacion DESC, e.fecha_creacion DESC";
        return $this->db->fetchAll($sql, [$asesorId]);
    }
    
    /**
     * Guardar gestión del cliente con árbol de tipificación
     */
    public function guardarGestion() {
        // Log para debugging
        error_log("=== INICIO guardarGestion ===");
        error_log("POST data: " . print_r($_POST, true));
        error_log("SESSION data: " . print_r($_SESSION ?? [], true));
        
        // Verificar sesión
        if (!isset($_SESSION) || !isset($_SESSION['user_id']) || !isset($_SESSION['user_role'])) {
            error_log("Error: Sesión no válida o no iniciada");
            $this->jsonResponse(['success' => false, 'error' => 'Sesión no válida'], 401);
            return;
        }
        
        if ($_SESSION['user_role'] !== 'asesor') {
            error_log("Error: Usuario no es asesor. Rol: " . $_SESSION['user_role']);
            $this->jsonResponse(['success' => false, 'error' => 'No autorizado'], 401);
            return;
        }
        
        $asesorId = $_SESSION['user_id'];
        $clienteId = $_POST['cliente_id'] ?? null;
        $tipoContacto = $_POST['tipo_contacto'] ?? null; // outbound o inbound
        $categoriaPrincipal = $_POST['categoria_principal'] ?? null;
        $categoriaSecundaria = $_POST['categoria_secundaria'] ?? null;
        $subcategoria = $_POST['subcategoria'] ?? null;
        $observaciones = $_POST['observaciones'] ?? null;
        
        error_log("Datos recibidos:");
        error_log("- Asesor ID: " . $asesorId);
        error_log("- Cliente ID: " . $clienteId);
        error_log("- Tipo Contacto: " . $tipoContacto);
        error_log("- Categoría Principal: " . $categoriaPrincipal);
        error_log("- Categoría Secundaria: " . $categoriaSecundaria);
        error_log("- Subcategoría: " . $subcategoria);
        error_log("- Observaciones: " . $observaciones);
        
        // Validar datos requeridos
        if (!$clienteId || !$tipoContacto || !$categoriaPrincipal || !$observaciones) {
            error_log("Error: Datos incompletos");
            $this->jsonResponse(['success' => false, 'error' => 'Datos incompletos'], 400);
            return;
        }
        
        // Validar que el cliente pertenece a este asesor
        $sql = "SELECT id FROM estudiantes WHERE id = ? AND asesor_id = ?";
        $cliente = $this->db->fetch($sql, [$clienteId, $asesorId]);
        
        if (!$cliente) {
            error_log("Error: Cliente no válido. Cliente ID: $clienteId, Asesor ID: $asesorId");
            $this->jsonResponse(['success' => false, 'error' => 'Cliente no válido'], 400);
            return;
        }
        
        try {
            error_log("Iniciando transacción...");
            $this->db->beginTransaction();
            
            // Insertar en tipificaciones con los nuevos campos
            $sql = "INSERT INTO tipificaciones (
                        estudiante_id, asesor_id, tipo_llamada, categoria, 
                        subcategoria, subsubcategoria, observaciones, fecha_llamada, resultado
                    ) VALUES (?, ?, ?, ?, ?, ?, ?, NOW(), ?)";
            
            $resultado = $this->determinarResultado($categoriaPrincipal);
            $params = [
                $clienteId, $asesorId, $tipoContacto, $categoriaPrincipal, 
                $categoriaSecundaria, $subcategoria, $observaciones, $resultado
            ];
            
            error_log("Ejecutando SQL: " . $sql);
            error_log("Parámetros: " . print_r($params, true));
            
            $result = $this->db->query($sql, $params);
            
            if (!$result) {
                throw new Exception("Error al insertar en historial_gestion");
            }
            
            $gestionId = $this->db->getConnection()->lastInsertId();
            error_log("Gestión insertada con ID: " . $gestionId);
            
            // Manejar casos específicos según la categoría
            $this->manejarCasosEspecificos($clienteId, $asesorId, $categoriaPrincipal, $categoriaSecundaria);
            
            error_log("Confirmando transacción...");
            $this->db->commit();
            
            // Actualizar estado del cliente según la tipificación
            $this->actualizarEstadoCliente($clienteId, $categoriaPrincipal, $categoriaSecundaria);
            
            $mensaje = "Gestión guardada correctamente";
            if (strpos($categoriaPrincipal, 'Ingresará a clase') !== false) {
                $mensaje .= ". Cliente interesado en clases.";
            } elseif (strpos($categoriaPrincipal, 'Volver a llamar') !== false) {
                $mensaje .= ". Cliente marcado para nueva llamada.";
            } elseif (strpos($categoriaPrincipal, 'Desiste') !== false) {
                $mensaje .= ". Cliente desistió.";
            }
            
            error_log("Enviando respuesta exitosa: " . $mensaje);
            $this->jsonResponse([
                'success' => true,
                'message' => $mensaje,
                'gestion_id' => $gestionId
            ]);
            
        } catch (Exception $e) {
            error_log("Error en guardarGestion: " . $e->getMessage());
            error_log("Stack trace: " . $e->getTraceAsString());
            
            $this->db->rollback();
            $this->jsonResponse(['success' => false, 'error' => 'Error interno del servidor: ' . $e->getMessage()], 500);
        }
    }
    
    /**
     * Manejar casos específicos según la categoría seleccionada
     */
    private function manejarCasosEspecificos($clienteId, $asesorId, $categoriaPrincipal, $categoriaSecundaria) {
        // Si es asignación de cita (ingresará a clase)
        if (strpos($categoriaPrincipal, 'Ingresará a clase') !== false) {
            $fechaCita = $_POST['fecha_cita'] ?? null;
            $horaCita = $_POST['hora_cita'] ?? null;
            $lugarCita = $_POST['lugar_cita'] ?? null;
            
            if ($fechaCita && $horaCita && $lugarCita) {
                // En sistema_gestion no hay tabla citas, solo actualizamos el estado del estudiante
                $sql = "UPDATE estudiantes SET 
                            estado = 'matriculado',
                            proxima_fecha = ? 
                        WHERE id = ?";
                
                $result = $this->db->query($sql, ["$fechaCita $horaCita", $clienteId]);
                
                if (!$result) {
                    throw new Exception("Error al actualizar estado del estudiante");
                }
                
                error_log("Estudiante marcado como matriculado exitosamente");
            }
        }
        
        // Si es volver a llamar
        if (strpos($categoriaPrincipal, 'Volver a llamar') !== false) {
            $fechaProximo = $_POST['fecha_proximo_contacto'] ?? null;
            $horaProximo = $_POST['hora_proximo_contacto'] ?? null;
            
            if ($fechaProximo && $horaProximo) {
                $sql = "UPDATE estudiantes SET 
                            estado = 'pendiente',
                            proxima_fecha = ? 
                        WHERE id = ?";
                
                $this->db->query($sql, ["$fechaProximo $horaProximo", $clienteId]);
                error_log("Estudiante marcado para nueva llamada");
            }
        }
    }
    
    /**
     * Actualizar estado del cliente según la tipificación
     */
    private function actualizarEstadoCliente($clienteId, $categoriaPrincipal, $categoriaSecundaria) {
        $nuevoEstado = 'en_gestion'; // Estado por defecto
        
        // Determinar el estado según la categoría
        if (strpos($categoriaPrincipal, 'Ingresará a clase') !== false) {
            $nuevoEstado = 'matriculado';
        } elseif (strpos($categoriaPrincipal, 'Volver a llamar') !== false) {
            $nuevoEstado = 'pendiente';
        } elseif (strpos($categoriaPrincipal, 'Desiste') !== false) {
            $nuevoEstado = 'no_interesado';
        } elseif (strpos($categoriaPrincipal, 'No contesta') !== false || 
                  strpos($categoriaPrincipal, 'Número incorrecto') !== false ||
                  strpos($categoriaPrincipal, 'Buzón de voz') !== false) {
            $nuevoEstado = 'no_contactable';
        } elseif (strpos($categoriaPrincipal, 'Solicitud') !== false) {
            $nuevoEstado = 'en_gestion';
        } elseif (strpos($categoriaPrincipal, 'Incidente') !== false) {
            $nuevoEstado = 'en_gestion';
        }
        
        $sql = "UPDATE estudiantes SET estado = ? WHERE id = ?";
        $this->db->query($sql, [$nuevoEstado, $clienteId]);
        error_log("Estado del estudiante actualizado a: " . $nuevoEstado);
    }
    
    /**
     * Enviar respuesta JSON
     */
    private function jsonResponse($data, $statusCode = 200) {
        http_response_code($statusCode);
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }
    
    /**
     * Obtener detalles de una gestión específica
     */
    public function obtenerDetallesGestion() {
        // Log para debugging
        error_log("=== INICIO obtenerDetallesGestion ===");
        error_log("POST data: " . print_r($_POST, true));
        
        // Verificar sesión
        if (!isset($_SESSION) || !isset($_SESSION['user_id']) || !isset($_SESSION['user_role'])) {
            error_log("Error: Sesión no válida");
            $this->jsonResponse(['success' => false, 'error' => 'Sesión no válida'], 401);
            return;
        }
        
        if ($_SESSION['user_role'] !== 'asesor') {
            error_log("Error: Usuario no es asesor");
            $this->jsonResponse(['success' => false, 'error' => 'No autorizado'], 401);
            return;
        }
        
        $asesorId = $_SESSION['user_id'];
        $gestionId = $_POST['gestion_id'] ?? null;
        $tipoGestion = $_POST['tipo_gestion'] ?? null;
        
        if (!$gestionId || !$tipoGestion) {
            $this->jsonResponse(['success' => false, 'error' => 'Datos incompletos'], 400);
            return;
        }
        
        try {
            // Obtener detalles de la gestión
            $sql = "SELECT t.*, e.nombre as cliente_nombre, u.nombre as asesor_nombre
                    FROM tipificaciones t
                    INNER JOIN estudiantes e ON t.estudiante_id = e.id
                    INNER JOIN usuarios u ON t.asesor_id = u.id
                    WHERE t.id = ? AND t.asesor_id = ?";
            
            $gestion = $this->db->fetch($sql, [$gestionId, $asesorId]);
            
            if (!$gestion) {
                $this->jsonResponse(['success' => false, 'error' => 'Gestión no encontrada'], 404);
                return;
            }
            
            $detalles = $gestion;
            
            // Obtener detalles adicionales según el tipo de gestión
            if ($tipoGestion === 'asignacion_cita') {
                // En sistema_gestion no hay tabla citas, buscamos en estudiantes
                $sql = "SELECT proxima_fecha FROM estudiantes WHERE id = ?";
                $estudiante = $this->db->fetch($sql, [$gestion['estudiante_id']]);
                
                if ($estudiante && $estudiante['proxima_fecha']) {
                    $fechaHora = new DateTime($estudiante['proxima_fecha']);
                    $detalles['fecha_cita'] = $fechaHora->format('d/m/Y');
                    $detalles['hora_cita'] = $fechaHora->format('H:i');
                    $detalles['lugar_cita'] = 'Por definir';
                }
                
            } elseif ($tipoGestion === 'volver_llamar') {
                // Buscar detalles de próxima fecha
                $sql = "SELECT proxima_fecha FROM estudiantes WHERE id = ?";
                $estudiante = $this->db->fetch($sql, [$gestion['estudiante_id']]);
                
                if ($estudiante && $estudiante['proxima_fecha']) {
                    $fechaHora = new DateTime($estudiante['proxima_fecha']);
                    $detalles['fecha_proximo_contacto'] = $fechaHora->format('d/m/Y');
                    $detalles['hora_proximo_contacto'] = $fechaHora->format('H:i');
                }
            }
            
            // Formatear fecha de gestión
            $detalles['fecha_gestion'] = date('d/m/Y H:i', strtotime($gestion['fecha_llamada']));
            
            error_log("Detalles obtenidos exitosamente para gestión ID: " . $gestionId);
            
            $this->jsonResponse([
                'success' => true,
                'detalles' => $detalles
            ]);
            
        } catch (Exception $e) {
            error_log("Error en obtenerDetallesGestion: " . $e->getMessage());
            $this->jsonResponse(['success' => false, 'error' => 'Error interno del servidor'], 500);
        }
    }

    /**
     * Obtener notificaciones del día para el asesor
     * Solo clientes con tipificación "volver_llamar" para la fecha específica
     */
    public function obtenerNotificaciones() {
        // Verificar sesión
        if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'asesor') {
            $this->jsonResponse(['success' => false, 'error' => 'No autorizado'], 401);
            return;
        }
        
        $asesorId = $_SESSION['user_id'];
        $hoy = date('Y-m-d');
        
        try {
            // Obtener SOLO estudiantes con tipificación "volver_llamar" para HOY
            // basándose en la fecha de próximo contacto, no en la fecha de gestión
            $sql = "SELECT DISTINCT 
                        e.id as cliente_id,
                        e.nombre as nombre_completo,
                        e.celular as cedula,
                        e.celular as telefono,
                        t.categoria as tipo_gestion,
                        t.fecha_llamada as fecha_gestion,
                        e.proxima_fecha,
                        'Volver a Llamar' as tipificacion_nombre
                    FROM estudiantes e
                    INNER JOIN tipificaciones t ON e.id = t.estudiante_id
                    WHERE e.asesor_id = ? 
                    AND t.categoria = 'Volver a llamar'
                    AND DATE(e.proxima_fecha) = ?
                    AND t.id = (
                        -- Obtener la tipificación más reciente de este estudiante
                        SELECT MAX(t2.id)
                        FROM tipificaciones t2
                        WHERE t2.estudiante_id = e.id
                        AND t2.asesor_id = ?
                    )
                    AND NOT EXISTS (
                        -- Verificar que no haya tipificaciones posteriores que cambien la categoría
                        SELECT 1
                        FROM tipificaciones t3
                        WHERE t3.estudiante_id = e.id
                        AND t3.asesor_id = ?
                        AND t3.fecha_llamada > t.fecha_llamada
                        AND t3.categoria != 'Volver a llamar'
                    )
                    ORDER BY e.proxima_fecha ASC";
            
            $notificaciones = $this->db->fetchAll($sql, [$asesorId, $hoy, $asesorId, $asesorId]);
            
            $this->jsonResponse([
                'success' => true,
                'notificaciones' => $notificaciones
            ]);
            
        } catch (Exception $e) {
            error_log("Error en obtenerNotificaciones: " . $e->getMessage());
            $this->jsonResponse(['success' => false, 'error' => 'Error interno del servidor'], 500);
        }
    }

    /**
     * Obtener notificaciones de una fecha específica para el asesor
     * Útil para mostrar notificaciones futuras programadas
     */
    public function obtenerNotificacionesPorFecha() {
        // Verificar sesión
        if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'asesor') {
            $this->jsonResponse(['success' => false, 'error' => 'No autorizado'], 401);
            return;
        }
        
        $asesorId = $_SESSION['user_id'];
        $fecha = $_GET['fecha'] ?? date('Y-m-d');
        
        try {
            // Obtener estudiantes con tipificación "volver_llamar" para la fecha específica
            $sql = "SELECT DISTINCT 
                        e.id as cliente_id,
                        e.nombre as nombre_completo,
                        e.celular as cedula,
                        e.celular as telefono,
                        t.categoria as tipo_gestion,
                        t.fecha_llamada as fecha_gestion,
                        e.proxima_fecha,
                        'Volver a Llamar' as tipificacion_nombre,
                        DATE(t.fecha_llamada) as fecha_programada
                    FROM estudiantes e
                    INNER JOIN tipificaciones t ON e.id = t.estudiante_id
                    WHERE e.asesor_id = ? 
                    AND t.categoria = 'Volver a llamar'
                    AND DATE(t.fecha_llamada) = ?
                    AND t.id = (
                        -- Obtener la tipificación más reciente de este estudiante
                        SELECT MAX(t2.id)
                        FROM tipificaciones t2
                        WHERE t2.estudiante_id = e.id
                        AND t2.asesor_id = ?
                    )
                    AND NOT EXISTS (
                        -- Verificar que no haya tipificaciones posteriores que cambien la categoría
                        SELECT 1
                        FROM tipificaciones t3
                        WHERE t3.estudiante_id = e.id
                        AND t3.asesor_id = ?
                        AND t3.fecha_llamada > t.fecha_llamada
                        AND t3.categoria != 'Volver a llamar'
                    )
                    ORDER BY t.fecha_llamada DESC";
            
            $notificaciones = $this->db->fetchAll($sql, [$asesorId, $fecha, $asesorId, $asesorId]);
            
            $this->jsonResponse([
                'success' => true,
                'notificaciones' => $notificaciones,
                'fecha_consultada' => $fecha
            ]);
            
        } catch (Exception $e) {
            error_log("Error en obtenerNotificacionesPorFecha: " . $e->getMessage());
            $this->jsonResponse(['success' => false, 'error' => 'Error interno del servidor'], 500);
        }
    }
    
    /**
     * Gestionar un estudiante específico
     */
    public function gestionarEstudiante() {
        if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'asesor') {
            header('Location: index.php?action=login');
            exit;
        }
        
        $asesorId = $_SESSION['user_id'];
        $estudianteId = isset($_GET['estudiante_id']) ? (int)$_GET['estudiante_id'] : 0;
        
        if (!$estudianteId) {
            header('Location: index.php?action=asesor_clientes');
            exit;
        }
        
        try {
            // Verificar que el estudiante esté asignado al asesor
            $sql_verificar = "SELECT id FROM estudiantes WHERE id = ? AND asesor_id = ?";
            $verificacion = $this->db->fetch($sql_verificar, [$estudianteId, $asesorId]);
            
            if (!$verificacion) {
                header('Location: index.php?action=asesor_clientes');
                exit;
            }
            
            // Obtener información completa del estudiante
            $sql_estudiante = "SELECT 
                                id,
                                nombre,
                                celular,
                                correo,
                                direccion,
                                ciudad,
                                estado,
                                fecha_asignacion,
                                fecha_creacion
                            FROM estudiantes 
                            WHERE id = ? AND asesor_id = ?";
            
            $estudiante = $this->db->fetch($sql_estudiante, [$estudianteId, $asesorId]);
            
            if (!$estudiante) {
                header('Location: index.php?action=asesor_clientes');
                exit;
            }
            
            // Incluir la vista de gestión
            include 'views/asesor_gestionar_estudiante.php';
            
        } catch (Exception $e) {
            error_log("Error en gestionarEstudiante: " . $e->getMessage());
            header('Location: index.php?action=asesor_clientes');
            exit;
        }
    }
    
    /**
     * Guardar la tipificación de un estudiante
     */
    public function guardarTipificacion() {
        if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'asesor') {
            $this->jsonResponse(['success' => false, 'error' => 'No autorizado'], 401);
            return;
        }
        
        $asesorId = $_SESSION['user_id'];
        
        try {
            // Obtener datos del formulario
            $estudianteId = $_POST['estudiante_id'] ?? 0;
            $tipificacion1 = $_POST['tipificacion_1'] ?? '';
            $observaciones = $_POST['observaciones'] ?? '';
            $fechaProximoContacto = $_POST['fecha_proximo_contacto'] ?? null;
            
            // Validar datos requeridos
            if (!$estudianteId || !$tipificacion1 || !$observaciones) {
                $this->jsonResponse(['success' => false, 'error' => 'Datos incompletos'], 400);
                return;
            }
            
            // Verificar que el estudiante esté asignado al asesor
            $sql_verificar = "SELECT id FROM estudiantes WHERE id = ? AND asesor_id = ?";
            $verificacion = $this->db->fetch($sql_verificar, [$estudianteId, $asesorId]);
            
            if (!$verificacion) {
                $this->jsonResponse(['success' => false, 'error' => 'Estudiante no encontrado'], 404);
                return;
            }
            
            // Construir la categoría completa basada en las tipificaciones
            $categoria = $this->construirCategoriaCompleta($_POST);
            
            // Insertar la tipificación
            $sql_insert = "INSERT INTO tipificaciones (
                estudiante_id, 
                asesor_id, 
                categoria, 
                observaciones, 
                fecha_llamada,
                proxima_fecha
            ) VALUES (?, ?, ?, ?, NOW(), ?)";
            
            $this->db->query($sql_insert, [
                $estudianteId,
                $asesorId,
                $categoria,
                $observaciones,
                $fechaProximoContacto
            ]);
            
            // Actualizar el estado del estudiante
            $nuevoEstado = $this->determinarNuevoEstado($tipificacion1, $categoria);
            $sql_update = "UPDATE estudiantes SET estado = ? WHERE id = ?";
            $this->db->query($sql_update, [$nuevoEstado, $estudianteId]);
            
            // Si hay fecha de próximo contacto, actualizar el campo
            if ($fechaProximoContacto) {
                $sql_update_fecha = "UPDATE estudiantes SET proxima_fecha = ? WHERE id = ?";
                $this->db->query($sql_update_fecha, [$fechaProximoContacto, $estudianteId]);
            }
            
            $this->jsonResponse([
                'success' => true,
                'message' => 'Tipificación guardada exitosamente',
                'nuevo_estado' => $nuevoEstado
            ]);
            
        } catch (Exception $e) {
            error_log("Error en guardarTipificacion: " . $e->getMessage());
            $this->jsonResponse(['success' => false, 'error' => 'Error interno del servidor'], 500);
        }
    }
    
    /**
     * Construir la categoría completa basada en las tipificaciones seleccionadas
     */
    private function construirCategoriaCompleta($datos) {
        $categoria = $datos['tipificacion_1'] ?? '';
        
        if ($categoria === 'outbound') {
            $tipificacion2 = $datos['tipificacion_2_outbound'] ?? '';
            if ($tipificacion2 === 'efectivo') {
                $tipificacion3 = $datos['tipificacion_3_outbound_efectivo'] ?? '';
                if ($tipificacion3 === 'ingresara_a_clase') {
                    $tipificacion4 = $datos['tipificacion_4_outbound_ingresara'] ?? '';
                    return "Outbound - Efectivo - Ingresará a clase - " . ucfirst(str_replace('_', ' ', $tipificacion4));
                } elseif ($tipificacion3 === 'volver_a_llamar') {
                    $tipificacion4 = $datos['tipificacion_4_outbound_volver'] ?? '';
                    return "Outbound - Efectivo - Volver a llamar - " . ucfirst(str_replace('_', ' ', $tipificacion4));
                } elseif ($tipificacion3 === 'desiste') {
                    $tipificacion4 = $datos['tipificacion_4_outbound_desiste'] ?? '';
                    return "Outbound - Efectivo - Desiste - " . ucfirst(str_replace('_', ' ', $tipificacion4));
                }
            } elseif ($tipificacion2 === 'contacto_no_exitoso') {
                $tipificacion3 = $datos['tipificacion_3_outbound_no_exitoso'] ?? '';
                return "Outbound - Contacto No Exitoso - " . ucfirst(str_replace('_', ' ', $tipificacion3));
            }
        } elseif ($categoria === 'inbound') {
            $tipificacion2 = $datos['tipificacion_2_inbound'] ?? '';
            if ($tipificacion2 === 'solicitud') {
                $tipificacion3 = $datos['tipificacion_3_inbound_solicitud'] ?? '';
                return "Inbound - Solicitud - " . ucfirst(str_replace('_', ' ', $tipificacion3));
            } elseif ($tipificacion2 === 'incidente') {
                $tipificacion3 = $datos['tipificacion_3_inbound_incidente'] ?? '';
                return "Inbound - Incidente - " . ucfirst(str_replace('_', ' ', $tipificacion3));
            }
        }
        
        return $categoria;
    }
    
    /**
     * Determinar el nuevo estado del estudiante basado en la tipificación
     */
    private function determinarNuevoEstado($tipificacion1, $categoria) {
        if ($tipificacion1 === 'outbound') {
            if (strpos($categoria, 'Efectivo') !== false) {
                if (strpos($categoria, 'Ingresará a clase') !== false) {
                    return 'en_gestion';
                } elseif (strpos($categoria, 'Volver a llamar') !== false) {
                    return 'pendiente';
                } elseif (strpos($categoria, 'Desiste') !== false) {
                    return 'gestionado';
                }
            } elseif (strpos($categoria, 'Contacto No Exitoso') !== false) {
                return 'no_contactado';
            }
        } elseif ($tipificacion1 === 'inbound') {
            return 'en_gestion';
        }
        
        return 'pendiente';
    }
    
    /**
     * Determinar el resultado basado en la categoría principal
     */
    private function determinarResultado($categoriaPrincipal) {
        // Determinar el resultado basado en la categoría principal
        if (in_array($categoriaPrincipal, ['Ingresará a clase', 'Asistiendo'])) {
            return 'exitoso';
        } elseif (in_array($categoriaPrincipal, ['Desiste', 'No Interesado', 'No Contactable'])) {
            return 'no_exitoso';
        } elseif (in_array($categoriaPrincipal, ['Volver a llamar', 'No contesta'])) {
            return 'pendiente';
        } else {
            return 'contactado';
        }
    }
}
?>
