<?php
/**
 * Controlador del Coordinador
 * Maneja todas las operaciones relacionadas con el rol de coordinador
 */

require_once 'models/Database.php';

class CoordinadorController {
    private $db;
    
    public function __construct() {
        $this->db = new Database();
    }
    
    /**
     * Dashboard principal del coordinador
     */
    public function dashboard() {
        // Verificar sesión
        if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'coordinador') {
            header('Location: index.php?action=login');
            exit;
        }
        
        // Obtener estadísticas generales
        $estadisticasGenerales = $this->getEstadisticasCoordinador($_SESSION['user_id']);
        
        // Obtener información detallada de asesores
        $estadisticas = $this->getEstadisticasDetalladasAsesores($_SESSION['user_id']);
        
        // Obtener totales
        $totalClientesCargados = $this->getTotalClientesCargados($_SESSION['user_id']);
        $totalClientesAsignados = $this->getTotalClientesAsignados($_SESSION['user_id']);
        $totalClientesDisponibles = $this->getTotalClientesDisponibles($_SESSION['user_id']);
        
        // Incluir la vista
        include 'views/coordinador_dashboard.php';
    }
    
    /**
     * Cargar archivo de clientes
     */
    public function cargarArchivo() {
        if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'coordinador') {
            header('Location: index.php?action=login');
            exit;
        }
        
        // Verificar si ya existe una base de datos para este coordinador
        $coordinadorId = $_SESSION['user_id'];
        $baseExistente = $this->verificarBaseExistente($coordinadorId);
        
        // Obtener el nombre de la base de datos si ya está configurado
        $nombreBaseDatos = $this->getNombreBaseDatos($coordinadorId);
        
        include 'views/coordinador_cargar_archivo.php';
    }
    
    /**
     * Procesar archivo CSV de clientes
     */
    public function procesarArchivo() {
        // Log de inicio del proceso
        error_log("Iniciando procesamiento de archivo para coordinador: " . ($_SESSION['user_id'] ?? 'NO_SESSION'));
        
        if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'coordinador') {
            error_log("Error de autorización en procesarArchivo");
            $this->jsonResponse(['success' => false, 'error' => 'No autorizado'], 401);
            return;
        }
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            error_log("Método no permitido en procesarArchivo: " . $_SERVER['REQUEST_METHOD']);
            $this->jsonResponse(['success' => false, 'error' => 'Método no permitido'], 405);
            return;
        }
        
        if (!isset($_FILES['archivo']) || $_FILES['archivo']['error'] !== UPLOAD_ERR_OK) {
            $errorCode = $_FILES['archivo']['error'] ?? 'NO_FILE';
            error_log("Error al subir archivo: " . $errorCode);
            $this->jsonResponse(['success' => false, 'error' => 'Error al subir archivo: ' . $errorCode], 400);
            return;
        }
        
        $archivo = $_FILES['archivo'];
        $coordinadorId = $_SESSION['user_id'];
        
        // Verificar tipo de archivo
        $extension = strtolower(pathinfo($archivo['name'], PATHINFO_EXTENSION));
        if ($extension !== 'csv') {
            $this->jsonResponse(['success' => false, 'error' => 'Solo se permiten archivos CSV'], 400);
            return;
        }
        
        // Verificar tamaño (máximo 500MB)
        if ($archivo['size'] > 500 * 1024 * 1024) {
            $this->jsonResponse(['success' => false, 'error' => 'El archivo es demasiado grande. Máximo 500MB'], 400);
            return;
        }
        
        try {
            error_log("Iniciando procesamiento de archivo grande: " . number_format($archivo['size']) . " bytes");
            
            // Para archivos grandes, usar lotes más pequeños y commit frecuente
            $batchSize = 500; // Reducido para archivos grandes
            $commitFrequency = 2000; // Hacer commit cada 2000 registros
            
            $this->db->beginTransaction();
            
            $clientesProcesados = 0;
            $errores = [];
            $batch = [];
            $totalLineas = 0;
            
            // Verificar que el archivo temporal existe y es legible
            if (!file_exists($archivo['tmp_name'])) {
                throw new Exception('Archivo temporal no encontrado: ' . $archivo['tmp_name']);
            }
            
            if (!is_readable($archivo['tmp_name'])) {
                throw new Exception('Archivo temporal no es legible: ' . $archivo['tmp_name']);
            }
            
            error_log("Abriendo archivo CSV: " . $archivo['tmp_name']);
            // Abrir archivo CSV
            $handle = fopen($archivo['tmp_name'], 'r');
            if (!$handle) {
                throw new Exception('No se pudo abrir el archivo: ' . error_get_last()['message'] ?? 'Error desconocido');
            }
            
            // Leer encabezados
            error_log("Leyendo encabezados del CSV");
            $encabezados = fgetcsv($handle);
            if (!$encabezados) {
                throw new Exception('Archivo CSV vacío o inválido');
            }
            
            error_log("Encabezados encontrados: " . implode(', ', $encabezados));
            
            // Mapear columnas (buscar por nombre flexible, ignorando mayúsculas, acentos y espacios)
            $columnas = array_map(function($col) {
                // Normalizar: minúsculas, sin acentos, sin espacios extra
                $col = strtolower(trim($col));
                $col = str_replace(['á', 'é', 'í', 'ó', 'ú', 'ñ'], ['a', 'e', 'i', 'o', 'u', 'n'], $col);
                $col = preg_replace('/\s+/', '', $col); // Eliminar espacios
                return $col;
            }, $encabezados);
            
            // Buscar columnas obligatorias con nombres flexibles
            $nombreIndex = false;
            $celularIndex = false;
            $correoIndex = false;
            $direccionIndex = false;
            $ciudadIndex = false;
            
            foreach ($columnas as $index => $col) {
                if (strpos($col, 'nombre') !== false) $nombreIndex = $index;
                if (strpos($col, 'celular') !== false || strpos($col, 'telefono') !== false) $celularIndex = $index;
                if (strpos($col, 'correo') !== false || strpos($col, 'email') !== false) $correoIndex = $index;
                if (strpos($col, 'direccion') !== false || strpos($col, 'dir') !== false) $direccionIndex = $index;
                if (strpos($col, 'ciudad') !== false) $ciudadIndex = $index;
            }
            
            error_log("Índices de columnas obligatorias:");
            error_log("- Nombre: $nombreIndex");
            error_log("- Celular: $celularIndex");
            error_log("- Correo: $correoIndex");
            error_log("- Dirección: $direccionIndex");
            error_log("- Ciudad: $ciudadIndex");
            
            // Verificar que todas las columnas obligatorias estén presentes
            if ($nombreIndex === false || $celularIndex === false || $correoIndex === false || 
                $direccionIndex === false || $ciudadIndex === false) {
                throw new Exception('El archivo debe contener las columnas obligatorias: nombre, celular, correo, direccion, ciudad. Columnas encontradas: ' . implode(', ', $encabezados));
            }
            
            // Mostrar información sobre las columnas encontradas
            error_log("Columnas obligatorias encontradas:");
            error_log("- Nombre (índice $nombreIndex): " . $encabezados[$nombreIndex]);
            error_log("- Celular (índice $celularIndex): " . $encabezados[$celularIndex]);
            error_log("- Correo (índice $correoIndex): " . $encabezados[$correoIndex]);
            error_log("- Dirección (índice $direccionIndex): " . $encabezados[$direccionIndex]);
            error_log("- Ciudad (índice $ciudadIndex): " . $encabezados[$ciudadIndex]);
            
            // Procesar archivo línea por línea
            $linea = 2; // Empezar desde la línea 2 (después de encabezados)
            while (($datos = fgetcsv($handle)) !== false) {
                try {
                    $nombre = trim($datos[$nombreIndex] ?? '');
                    $celular = trim($datos[$celularIndex] ?? '');
                    $correo = trim($datos[$correoIndex] ?? '');
                    $direccion = trim($datos[$direccionIndex] ?? '');
                    $ciudad = trim($datos[$ciudadIndex] ?? '');
                    
                    // Validaciones básicas para todos los campos obligatorios
                    if (empty($nombre) || empty($celular) || empty($correo) || empty($direccion) || empty($ciudad)) {
                        $errores[] = "Línea $linea: Todos los campos son obligatorios (nombre, celular, correo, direccion, ciudad)";
                        $linea++;
                        continue;
                    }
                    
                    // Verificar si el celular ya existe (a nivel global)
                    $sql = "SELECT id FROM estudiantes WHERE celular = ?";
                    $existente = $this->db->fetch($sql, [$celular]);
                    
                    if ($existente) {
                        $errores[] = "Línea $linea: Celular $celular ya existe en el sistema";
                        $linea++;
                        continue;
                    }
                    
                    // Agregar a lote
                    $cliente = [
                        'nombre' => $nombre,
                        'celular' => $celular,
                        'correo' => $correo,
                        'direccion' => $direccion,
                        'ciudad' => $ciudad,
                        'estado' => 'pendiente',
                        'fecha_creacion' => date('Y-m-d H:i:s')
                    ];
                    
                    $batch[] = $cliente;
                    
                    // Procesar lote cuando alcance el tamaño
                    if (count($batch) >= $batchSize) {
                        $this->procesarLoteClientes($batch);
                        $clientesProcesados += count($batch);
                        $batch = [];
                        
                        // Para archivos grandes, hacer commit frecuente
                        if ($clientesProcesados % $commitFrequency === 0) {
                            $this->db->commit();
                            $this->db->beginTransaction();
                            error_log("Commit intermedio realizado: $clientesProcesados clientes procesados");
                        }
                        
                        // Liberar memoria
                        gc_collect_cycles();
                        
                        // Mostrar progreso cada 1000 registros
                        if ($clientesProcesados % 1000 === 0) {
                            error_log("Progreso: $clientesProcesados clientes procesados");
                        }
                    }
                    
                } catch (Exception $e) {
                    $errores[] = "Línea $linea: " . $e->getMessage();
                }
                
                $linea++;
            }
            
            // Procesar lote restante
            if (!empty($batch)) {
                $this->procesarLoteClientes($batch);
                $clientesProcesados += count($batch);
            }
            
            fclose($handle);
            
            // Confirmar transacción
            $this->db->commit();
            
            $mensaje = "Se procesaron exitosamente $clientesProcesados cliente(s)";
            if (!empty($errores)) {
                $mensaje .= ". Errores: " . count($errores);
            }
            
            $this->jsonResponse([
                'success' => true,
                'message' => $mensaje,
                'clientes_procesados' => $clientesProcesados,
                'errores' => $errores
            ]);
            
        } catch (Exception $e) {
            error_log("Error en procesarArchivo: " . $e->getMessage());
            error_log("Stack trace: " . $e->getTraceAsString());
            
            try {
                $this->db->rollback();
                error_log("Rollback de transacción completado");
            } catch (Exception $rollbackError) {
                error_log("Error en rollback: " . $rollbackError->getMessage());
            }
            
            if (isset($handle)) {
                fclose($handle);
                error_log("Archivo CSV cerrado");
            }
            
            $this->jsonResponse(['success' => false, 'error' => 'Error interno: ' . $e->getMessage()], 500);
        }
    }
    
    /**
     * Procesar lote de clientes para optimizar memoria
     */
    private function procesarLoteClientes($batch) {
        if (empty($batch)) return;
        
        $placeholders = str_repeat('(?, ?, ?, ?, ?, ?, ?),', count($batch));
        $placeholders = rtrim($placeholders, ',');
        
        $sql = "INSERT INTO estudiantes (nombre, celular, correo, direccion, ciudad, estado, fecha_creacion) VALUES $placeholders";
        
        $valores = [];
        foreach ($batch as $cliente) {
            $valores[] = $cliente['nombre'];
            $valores[] = $cliente['celular'];
            $valores[] = $cliente['correo'];
            $valores[] = $cliente['direccion'];
            $valores[] = $cliente['ciudad'];
            $valores[] = $cliente['estado'];
            $valores[] = $cliente['fecha_creacion'];
        }
        
        $this->db->query($sql, $valores);
    }
    
    /**
     * Gestionar tareas
     */
    public function tareas() {
        if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'coordinador') {
            header('Location: index.php?action=login');
            exit;
        }
        
        // Obtener estadísticas y datos necesarios para la vista
        $totalClientesCargados = $this->getTotalClientesCargados($_SESSION['user_id']);
        $totalClientesAsignados = $this->getTotalClientesAsignados($_SESSION['user_id']);
        $totalClientesDisponibles = $this->getTotalClientesDisponibles($_SESSION['user_id']);
        
        // Obtener asesores del coordinador
        $asesores = $this->getAsesoresDelCoordinador($_SESSION['user_id']);
        
        // Obtener clientes disponibles
        $clientesDisponibles = $this->getClientesDisponibles($_SESSION['user_id']);
        
        // Obtener estudiantes asignados
        $estudiantesAsignados = $this->getEstudiantesAsignados($_SESSION['user_id']);
        
        // Obtener todos los estudiantes del coordinador
        $todosEstudiantes = $this->getTodosEstudiantes($_SESSION['user_id']);
        
        include 'views/coordinador_tareas.php';
    }
    
    /**
     * Base de datos
     */
    public function baseDatos() {
        if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'coordinador') {
            header('Location: index.php?action=login');
            exit;
        }
        
        // Obtener información de la base de datos
        $nombreBaseDatos = $this->getNombreBaseDatos($_SESSION['user_id']);
        $totalCargues = $this->getTotalCargues($_SESSION['user_id']);
        $totalEstudiantes = $this->getTotalEstudiantes($_SESSION['user_id']);
        $estudiantesAsignados = $this->getTotalEstudiantesAsignados($_SESSION['user_id']);
        $estudiantesDisponibles = $this->getTotalEstudiantesDisponibles($_SESSION['user_id']);
        $estudiantesGestionados = $this->getTotalEstudiantesGestionados($_SESSION['user_id']);
        
        // Calcular porcentajes
        $porcentajeAsignados = $totalEstudiantes > 0 ? round(($estudiantesAsignados / $totalEstudiantes) * 100) : 0;
        $porcentajeGestionados = $totalEstudiantes > 0 ? round(($estudiantesGestionados / $totalEstudiantes) * 100) : 0;
        $porcentajeDisponibles = $totalEstudiantes > 0 ? round(($estudiantesDisponibles / $totalEstudiantes) * 100) : 0;
        
        // Obtener último cargue
        $ultimoCargue = $this->getUltimoCargue($_SESSION['user_id']);
        
        // Obtener historial de cargues
        $historialCargues = $this->getHistorialCargues($_SESSION['user_id']);
        
        include 'views/coordinador_base_datos.php';
    }
    
    /**
     * Transferir clientes
     */
    public function transferirClientes() {
        if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'coordinador') {
            header('Location: index.php?action=login');
            exit;
        }
        
        // Obtener asesores del coordinador
        $asesores = $this->getAsesoresDelCoordinador($_SESSION['user_id']);
        
        // Obtener estadísticas para mostrar
        $totalClientesCargados = $this->getTotalClientesCargados($_SESSION['user_id']);
        $totalClientesAsignados = $this->getTotalClientesAsignados($_SESSION['user_id']);
        $totalClientesDisponibles = $this->getTotalClientesDisponibles($_SESSION['user_id']);
        
        include 'views/coordinador_transferir_clientes.php';
    }
    
    /**
     * Descargar archivos
     */
    public function descargarArchivos() {
        if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'coordinador') {
            header('Location: index.php?action=login');
            exit;
        }
        
        include 'views/coordinador_descargar_archivos.php';
    }
    
    /**
     * Obtener detalles completos de un asesor
     */
    public function obtenerDetallesAsesor() {
        // Verificar sesión
        if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'coordinador') {
            $this->jsonResponse(['success' => false, 'error' => 'No autorizado'], 401);
            return;
        }
        
        $coordinadorId = $_SESSION['user_id'];
        $asesorId = $_GET['asesor_id'] ?? null;
        
        if (!$asesorId) {
            $this->jsonResponse(['success' => false, 'error' => 'ID de asesor requerido'], 400);
            return;
        }
        
        try {
            error_log("=== INICIO obtenerDetallesAsesor ===");
            error_log("Asesor ID: " . $asesorId);
            error_log("Coordinador ID: " . $coordinadorId);
            
            // Verificar que el asesor pertenece al coordinador
            $sql = "SELECT u.id, u.nombre_completo, u.usuario, u.estado
                    FROM usuarios u
                    WHERE u.id = ? AND u.coordinador_id = ? AND u.rol = 'asesor'";
            
            error_log("SQL Asesor: " . $sql);
            error_log("Parámetros: [" . $asesorId . ", " . $coordinadorId . "]");
            
            $asesor = $this->db->fetch($sql, [$asesorId, $coordinadorId]);
            
            error_log("Resultado asesor: " . print_r($asesor, true));
            
            if (!$asesor) {
                error_log("Asesor no encontrado o no autorizado");
                $this->jsonResponse(['success' => false, 'error' => 'Asesor no encontrado o no autorizado'], 404);
                return;
            }
            
            // Obtener estadísticas del asesor
            error_log("Obteniendo estadísticas del asesor...");
            $estadisticas = $this->getEstadisticasAsesor($asesorId);
            error_log("Estadísticas obtenidas: " . print_r($estadisticas, true));
            
            // Obtener clientes del asesor con información detallada
            error_log("Obteniendo clientes del asesor...");
            $clientes = $this->getClientesDelAsesor($asesorId);
            error_log("Clientes obtenidos: " . print_r($clientes, true));
            
            // Combinar información
            $asesorCompleto = array_merge($asesor, $estadisticas);
            error_log("Asesor completo: " . print_r($asesorCompleto, true));
            
            $this->jsonResponse([
                'success' => true,
                'asesor' => $asesorCompleto,
                'clientes' => $clientes
            ]);
            
        } catch (Exception $e) {
            error_log("Error en obtenerDetallesAsesor: " . $e->getMessage());
            error_log("Stack trace: " . $e->getTraceAsString());
            $this->jsonResponse(['success' => false, 'error' => 'Error interno del servidor'], 500);
        }
    }
    
    /**
     * Obtener asesores disponibles para transferencia
     */
    public function obtenerAsesoresDisponibles() {
        // Verificar sesión
        if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'coordinador') {
            $this->jsonResponse(['success' => false, 'error' => 'No autorizado'], 401);
            return;
        }
        
        $coordinadorId = $_SESSION['user_id'];
        
        try {
            // Obtener asesores del coordinador (excluyendo el asesor actual si se especifica)
            $sql = "SELECT u.id, u.nombre_completo, u.estado
                    FROM usuarios u
                    WHERE u.coordinador_id = ? AND u.rol = 'asesor' AND u.estado = 'Activo'
                    ORDER BY u.nombre_completo";
            
            $asesores = $this->db->fetchAll($sql, [$coordinadorId]);
            
            $this->jsonResponse([
                'success' => true,
                'asesores' => $asesores
            ]);
            
        } catch (Exception $e) {
            error_log("Error en obtenerAsesoresDisponibles: " . $e->getMessage());
            $this->jsonResponse(['success' => false, 'error' => 'Error interno del servidor'], 500);
        }
    }
    
    /**
     * Transferir cliente a otro asesor
     */
    public function transferirCliente() {
        // Verificar sesión
        if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'coordinador') {
            $this->jsonResponse(['success' => false, 'error' => 'No autorizado'], 401);
            return;
        }
        
        $coordinadorId = $_SESSION['user_id'];
        $clienteId = $_POST['cliente_id'] ?? null;
        $nuevoAsesorId = $_POST['nuevo_asesor_id'] ?? null;
        $motivo = $_POST['motivo'] ?? '';
        
        if (!$clienteId || !$nuevoAsesorId) {
            $this->jsonResponse(['success' => false, 'error' => 'Datos incompletos'], 400);
            return;
        }
        
        try {
            // Verificar que el cliente pertenece al coordinador
            $sql = "SELECT e.id, e.nombre as nombre_completo, e.asesor_id
                    FROM estudiantes e
                    INNER JOIN usuarios u ON e.asesor_id = u.id
                    WHERE e.id = ? AND u.coordinador_id = ?";
            
            $cliente = $this->db->fetch($sql, [$clienteId, $coordinadorId]);
            
            if (!$cliente) {
                $this->jsonResponse(['success' => false, 'error' => 'Cliente no encontrado o no autorizado'], 404);
                return;
            }
            
            // Verificar que el nuevo asesor pertenece al coordinador
            $sql = "SELECT u.id, u.nombre_completo
                    FROM usuarios u
                    WHERE u.id = ? AND u.coordinador_id = ? AND u.rol = 'asesor'";
            
            $nuevoAsesor = $this->db->fetch($sql, [$nuevoAsesorId, $coordinadorId]);
            
            if (!$nuevoAsesor) {
                $this->jsonResponse(['success' => false, 'error' => 'Nuevo asesor no válido'], 400);
                return;
            }
            
            // Iniciar transacción
            $this->db->beginTransaction();
            
            try {
                // Actualizar asesor del cliente
                $sql = "UPDATE estudiantes SET asesor_id = ? WHERE id = ?";
                $this->db->query($sql, [$nuevoAsesorId, $clienteId]);
                
                // Registrar la transferencia en historial
                $sql = "INSERT INTO historial_transferencias (
                    cliente_id, asesor_anterior_id, asesor_nuevo_id, 
                    coordinador_id, motivo, fecha_transferencia
                ) VALUES (?, ?, ?, ?, ?, NOW())";
                
                $this->db->query($sql, [
                    $clienteId, 
                    $cliente['asesor_id'], 
                    $nuevoAsesorId, 
                    $coordinadorId, 
                    $motivo
                ]);
                
                // Confirmar transacción
                $this->db->commit();
                
                $this->jsonResponse([
                    'success' => true,
                    'message' => 'Cliente transferido exitosamente',
                    'cliente' => $cliente['nombre_completo'],
                    'asesor_anterior' => $cliente['asesor_id'],
                    'asesor_nuevo' => $nuevoAsesor['nombre_completo']
                ]);
                
            } catch (Exception $e) {
                $this->db->rollback();
                throw $e;
            }
            
        } catch (Exception $e) {
            error_log("Error en transferirCliente: " . $e->getMessage());
            $this->jsonResponse(['success' => false, 'error' => 'Error interno del servidor'], 500);
        }
    }
    
    /**
     * Cerrar sesión del coordinador
     */
    public function cerrarSesion() {
        session_destroy();
        header('Location: index.php?action=login');
        exit;
    }
    
    /**
     * Liberar un cliente específico
     */
    public function liberarCliente() {
        // Verificar autorización
        if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'coordinador') {
            $this->jsonResponse(['success' => false, 'error' => 'No autorizado'], 403);
        }
        
        // Verificar método
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->jsonResponse(['success' => false, 'error' => 'Método no permitido'], 405);
        }
        
        $clienteId = $_POST['cliente_id'] ?? null;
        
        if (!$clienteId) {
            $this->jsonResponse(['success' => false, 'error' => 'ID de cliente requerido']);
        }
        
        try {
            // Liberar cliente (establecer estado a 'pendiente' y asesor_id a null)
            $sql = "UPDATE estudiantes SET estado = 'pendiente', asesor_id = NULL WHERE id = ?";
            $this->db->query($sql, [$clienteId]);
            
            $this->jsonResponse(['success' => true, 'message' => 'Cliente liberado exitosamente']);
            
        } catch (Exception $e) {
            error_log("Error en liberarCliente: " . $e->getMessage());
            $this->jsonResponse(['success' => false, 'error' => 'Error interno del servidor']);
        }
    }
    
    /**
     * Liberar todos los clientes de un asesor
     */
    public function liberarTodosClientesAsesor() {
        // Verificar autorización
        if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'coordinador') {
            $this->jsonResponse(['success' => false, 'error' => 'No autorizado'], 403);
        }
        
        // Verificar método
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->jsonResponse(['success' => false, 'error' => 'Método no permitido'], 405);
        }
        
        $asesorId = $_POST['asesor_id'] ?? null;
        
        if (!$asesorId) {
            $this->jsonResponse(['success' => false, 'error' => 'ID de asesor requerido']);
        }
        
        try {
            // Liberar todos los clientes del asesor
            $sql = "UPDATE estudiantes SET estado = 'pendiente', asesor_id = NULL WHERE asesor_id = ?";
            $this->db->query($sql, [$asesorId]);
            
            $this->jsonResponse(['success' => true, 'message' => 'Todos los clientes del asesor han sido liberados']);
            
        } catch (Exception $e) {
            error_log("Error en liberarTodosClientesAsesor: " . $e->getMessage());
            $this->jsonResponse(['success' => false, 'error' => 'Error interno del servidor']);
        }
    }
    
    /**
     * Obtener clientes de un asesor específico
     */
    public function getClientesAsesor() {
        // Verificar autorización
        if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'coordinador') {
            $this->jsonResponse(['success' => false, 'error' => 'No autorizado'], 403);
        }
        
        $asesorId = $_GET['asesor_id'] ?? null;
        
        if (!$asesorId) {
            $this->jsonResponse(['success' => false, 'error' => 'ID de asesor requerido']);
        }
        
        try {
            $sql = "SELECT id, nombre as nombre_completo, celular as cedula, celular as telefono, estado as estado_gestion FROM estudiantes WHERE asesor_id = ?";
            $clientes = $this->db->fetchAll($sql, [$asesorId]);
            
            $this->jsonResponse(['success' => true, 'clientes' => $clientes]);
            
        } catch (Exception $e) {
            error_log("Error en getClientesAsesor: " . $e->getMessage());
            $this->jsonResponse(['success' => false, 'error' => 'Error interno del servidor']);
        }
    }
    
    /**
     * Obtener estadísticas del coordinador
     */
    private function getEstadisticasCoordinador($coordinadorId) {
        $sql = "SELECT 
                    COUNT(DISTINCT e.id) as total_clientes,
                    COUNT(DISTINCT CASE WHEN e.estado = 'en_gestion' THEN e.id END) as clientes_asignados,
                    COUNT(DISTINCT CASE WHEN e.estado = 'pendiente' THEN e.id END) as clientes_disponibles,
                    COUNT(DISTINCT u.id) as total_asesores
                FROM usuarios u
                LEFT JOIN estudiantes e ON u.id = e.asesor_id
                WHERE u.coordinador_id = ? AND u.rol = 'asesor' AND u.estado = 'activo'";
        
        return $this->db->fetch($sql, [$coordinadorId]);
    }
    
    /**
     * Obtener total de clientes cargados por el coordinador
     */
    private function getTotalClientesCargados($coordinadorId) {
        // Contar todos los estudiantes disponibles (sin asignar o con estado pendiente)
        $sql = "SELECT COUNT(*) as total FROM estudiantes e 
                WHERE e.asesor_id IS NULL OR e.estado = 'pendiente'";
        $result = $this->db->fetch($sql);
        return $result['total'] ?? 0;
    }
    
    /**
     * Obtener total de clientes asignados
     */
    private function getTotalClientesAsignados($coordinadorId) {
        $sql = "SELECT COUNT(*) as total FROM estudiantes e 
                INNER JOIN usuarios u ON e.asesor_id = u.id 
                WHERE u.coordinador_id = ? AND e.estado = 'en_gestion'";
        $result = $this->db->fetch($sql, [$coordinadorId]);
        return $result['total'] ?? 0;
    }
    
    /**
     * Obtener total de clientes disponibles
     */
    private function getTotalClientesDisponibles($coordinadorId) {
        $sql = "SELECT COUNT(*) as total FROM estudiantes e 
                WHERE e.asesor_id IS NULL OR e.estado = 'pendiente'";
        $result = $this->db->fetch($sql);
        return $result['total'] ?? 0;
    }
    
    /**
     * Obtener estadísticas detalladas de asesores
     * Lógica corregida:
     * - Total Clientes: Solo clientes asignados actualmente
     * - Llamados: Solo clientes asignados actualmente que han sido llamados
     * - Pendientes: Solo clientes asignados actualmente sin llamadas
     */
    private function getEstadisticasDetalladasAsesores($coordinadorId) {
        $sql = "SELECT 
                    u.id as asesor_id,
                    u.nombre_completo as asesor_nombre,
                    -- Total de clientes (SOLO asignados actualmente)
                    COUNT(DISTINCT e.id) as total_clientes,
                    -- Clientes llamados (SOLO asignados actualmente con historial)
                    COUNT(DISTINCT CASE WHEN t.estudiante_id IS NOT NULL THEN e.id END) as clientes_llamados,
                    -- Clientes pendientes (asignados actualmente sin historial)
                    COUNT(DISTINCT CASE WHEN t.estudiante_id IS NULL THEN e.id END) as clientes_pendientes,
                    -- Porcentaje de progreso basado en clientes asignados actualmente
                    CASE 
                        WHEN COUNT(DISTINCT e.id) > 0 THEN 
                            ROUND((COUNT(DISTINCT CASE WHEN t.estudiante_id IS NOT NULL THEN e.id END) * 100.0 / COUNT(DISTINCT e.id)), 1)
                        ELSE 0 
                    END as porcentaje_progreso
                FROM usuarios u
                LEFT JOIN estudiantes e ON u.id = e.asesor_id
                LEFT JOIN tipificaciones t ON e.id = t.estudiante_id AND t.asesor_id = u.id
                WHERE u.coordinador_id = ? AND u.rol = 'asesor' AND u.estado = 'activo'
                GROUP BY u.id, u.nombre_completo
                ORDER BY u.nombre_completo";
        
        return $this->db->fetchAll($sql, [$coordinadorId]);
    }
    
    /**
     * Obtener asesores del coordinador
     */
    private function getAsesoresDelCoordinador($coordinadorId) {
        $sql = "SELECT id, nombre_completo FROM usuarios 
                WHERE coordinador_id = ? AND rol = 'asesor' AND estado = 'activo' 
                ORDER BY nombre_completo";
        return $this->db->fetchAll($sql, [$coordinadorId]);
    }
    
    /**
     * Obtener clientes disponibles del coordinador
     */
    private function getClientesDisponibles($coordinadorId) {
        $sql = "SELECT e.* FROM estudiantes e 
                WHERE e.asesor_id IS NULL OR e.estado = 'pendiente'
                ORDER BY e.fecha_creacion DESC";
        return $this->db->fetchAll($sql);
    }
    
    /**
     * Obtener clientes disponibles para asignación (limitado por cantidad)
     */
    private function getClientesDisponiblesParaAsignacion($coordinadorId, $cantidad) {
        $sql = "SELECT e.* FROM estudiantes e 
                WHERE e.asesor_id IS NULL OR e.estado = 'pendiente'
                ORDER BY e.fecha_creacion DESC 
                LIMIT ?";
        return $this->db->fetchAll($sql, [$cantidad]);
    }
    
    /**
     * Obtener estudiantes asignados a asesores
     */
    private function getEstudiantesAsignados($coordinadorId) {
        $sql = "SELECT e.*, u.nombre_completo as nombre_asesor, u.id as asesor_id 
                FROM estudiantes e 
                INNER JOIN usuarios u ON e.asesor_id = u.id 
                WHERE u.coordinador_id = ? AND e.asesor_id IS NOT NULL 
                ORDER BY e.fecha_creacion DESC";
        return $this->db->fetchAll($sql, [$coordinadorId]);
    }
    
    /**
     * Obtener todos los estudiantes del coordinador
     */
    private function getTodosEstudiantes($coordinadorId) {
        $sql = "SELECT e.*, 
                       CASE 
                           WHEN e.asesor_id IS NOT NULL THEN 'Asignado'
                           ELSE 'Disponible'
                       END as estado_asignacion,
                       u.nombre_completo as nombre_asesor
                FROM estudiantes e 
                LEFT JOIN usuarios u ON e.asesor_id = u.id 
                ORDER BY e.fecha_creacion DESC";
        return $this->db->fetchAll($sql);
    }
    
    /**
     * Asignar estudiante individual a un asesor
     */
    public function asignarEstudiante() {
        if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'coordinador') {
            $this->jsonResponse(['success' => false, 'error' => 'No autorizado'], 401);
            return;
        }
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->jsonResponse(['success' => false, 'error' => 'Método no permitido'], 405);
            return;
        }
        
        $estudianteId = $_POST['estudiante_id'] ?? null;
        $asesorId = $_POST['asesor_id'] ?? null;
        $observaciones = $_POST['observaciones'] ?? '';
        
        if (!$estudianteId || !$asesorId) {
            $this->jsonResponse(['success' => false, 'error' => 'Estudiante y asesor son requeridos'], 400);
            return;
        }
        
        // Verificar que el asesor pertenezca al coordinador
        $asesor = $this->verificarAsesorDelCoordinador($asesorId, $_SESSION['user_id']);
        if (!$asesor) {
            $this->jsonResponse(['success' => false, 'error' => 'Asesor no válido'], 400);
            return;
        }
        
        try {
            // Asignar estudiante al asesor
            $sql = "UPDATE estudiantes SET asesor_id = ?, estado = 'en_gestion', fecha_asignacion = NOW() WHERE id = ?";
            $resultado = $this->db->query($sql, [$asesorId, $estudianteId]);
            
            if ($resultado && $resultado->rowCount() > 0) {
                // Registrar observaciones si las hay
                if (!empty($observaciones)) {
                    $sqlObs = "UPDATE estudiantes SET observaciones = ? WHERE id = ?";
                    $this->db->query($sqlObs, [$observaciones, $estudianteId]);
                }
                
                $this->jsonResponse([
                    'success' => true, 
                    'message' => 'Estudiante asignado exitosamente al asesor'
                ]);
            } else {
                $this->jsonResponse(['success' => false, 'error' => 'No se pudo asignar el estudiante'], 400);
            }
            
        } catch (Exception $e) {
            error_log("Error asignando estudiante: " . $e->getMessage());
            $this->jsonResponse(['success' => false, 'error' => 'Error interno del servidor'], 500);
        }
    }
    
    /**
     * Asignar clientes a un asesor
     */
    public function asignarClientes() {
        if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'coordinador') {
            $this->jsonResponse(['success' => false, 'error' => 'No autorizado'], 401);
            return;
        }
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->jsonResponse(['success' => false, 'error' => 'Método no permitido'], 405);
            return;
        }
        
        $asesorId = $_POST['asesor_id'] ?? null;
        $cantidad = $_POST['cantidad'] ?? null;
        
        if (!$asesorId || !$cantidad) {
            $this->jsonResponse(['success' => false, 'error' => 'Datos incompletos'], 400);
            return;
        }
        
        $cantidad = (int)$cantidad;
        if ($cantidad <= 0) {
            $this->jsonResponse(['success' => false, 'error' => 'Cantidad debe ser mayor a 0'], 400);
            return;
        }
        
        // Verificar que el asesor pertenezca al coordinador
        $asesor = $this->verificarAsesorDelCoordinador($asesorId, $_SESSION['user_id']);
        if (!$asesor) {
            $this->jsonResponse(['success' => false, 'error' => 'Asesor no válido'], 400);
            return;
        }
        
        // Verificar que hay suficientes clientes disponibles
        $clientesDisponibles = $this->getClientesDisponiblesParaAsignacion($_SESSION['user_id'], $cantidad);
        if (count($clientesDisponibles) < $cantidad) {
            $this->jsonResponse(['success' => false, 'error' => 'No hay suficientes clientes disponibles'], 400);
            return;
        }
        
        try {
            $this->db->beginTransaction();
            
            $asignacionesExitosas = 0;
            $errores = [];
            
            // Tomar solo la cantidad solicitada
            $clientesAAsignar = array_slice($clientesDisponibles, 0, $cantidad);
            
            foreach ($clientesAAsignar as $cliente) {
                // Asignar estudiante al asesor
                $sql = "UPDATE estudiantes SET asesor_id = ?, estado = 'en_gestion', fecha_asignacion = NOW() WHERE id = ?";
                $resultado = $this->db->query($sql, [$asesorId, $cliente['id']]);
                
                if ($resultado && $resultado->rowCount() > 0) {
                    $asignacionesExitosas++;
                } else {
                    $errores[] = "Error al asignar estudiante ID {$cliente['id']}";
                }
            }
            
            if ($asignacionesExitosas > 0) {
                $this->db->commit();
                
                $mensaje = "Se asignaron exitosamente $asignacionesExitosas estudiante(s) al asesor.";
                if (!empty($errores)) {
                    $mensaje .= " Errores: " . implode(', ', $errores);
                }
                
                $this->jsonResponse([
                    'success' => true, 
                    'message' => $mensaje,
                    'asignaciones' => $asignacionesExitosas
                ]);
            } else {
                $this->db->rollback();
                $this->jsonResponse(['success' => false, 'error' => 'No se pudo asignar ningún estudiante'], 400);
            }
            
        } catch (Exception $e) {
            $this->db->rollback();
            error_log("Error en asignarClientes: " . $e->getMessage());
            $this->jsonResponse(['success' => false, 'error' => 'Error interno del servidor'], 500);
        }
    }
    
    /**
     * Verificar que el asesor pertenezca al coordinador
     */
    private function verificarAsesorDelCoordinador($asesorId, $coordinadorId) {
        $sql = "SELECT id FROM usuarios WHERE id = ? AND coordinador_id = ? AND rol = 'asesor' AND estado = 'activo'";
        return $this->db->fetch($sql, [$asesorId, $coordinadorId]);
    }
    
    /**
     * Verificar si ya existe una base de datos para el coordinador
     */
    private function verificarBaseExistente($coordinadorId) {
        // En la nueva estructura, los estudiantes no tienen coordinador_id directo
        // Los filtramos a través de los asesores del coordinador
        $sql = "SELECT COUNT(*) as total FROM estudiantes e 
                INNER JOIN usuarios u ON e.asesor_id = u.id 
                WHERE u.coordinador_id = ?";
        $result = $this->db->fetch($sql, [$coordinadorId]);
        return $result['total'] > 0;
    }
    
    /**
     * Obtener información de la base existente
     */
    private function obtenerInfoBaseExistente($coordinadorId) {
        $sql = "SELECT 
                    COUNT(*) as total_clientes,
                    MIN(fecha_creacion) as fecha_primera_carga,
                    MAX(fecha_creacion) as fecha_ultima_carga
                FROM estudiantes e
                INNER JOIN usuarios u ON e.asesor_id = u.id 
                WHERE u.coordinador_id = ?";
        return $this->db->fetch($sql, [$coordinadorId]);
    }
    
    /**
     * Verificar que el cliente esté disponible y pertenezca al coordinador
     */
    private function verificarClienteDisponible($clienteId, $coordinadorId) {
        $sql = "SELECT e.id FROM estudiantes e 
                INNER JOIN usuarios u ON e.asesor_id = u.id 
                WHERE e.id = ? AND u.coordinador_id = ? AND e.estado = 'pendiente'";
        return $this->db->fetch($sql, [$clienteId, $coordinadorId]);
    }
    
    /**
     * Registrar asignación en historial
     */
    private function registrarAsignacion($clienteId, $asesorId, $coordinadorId) {
        $sql = "INSERT INTO historial_asignaciones (cliente_id, asesor_id, coordinador_id, fecha_asignacion, estado) 
                VALUES (?, ?, ?, NOW(), 'Asignado')";
        $this->db->query($sql, [$clienteId, $asesorId, $coordinadorId]);
    }
    
    /**
     * Obtener estadísticas específicas de un asesor
     * Lógica corregida para el modal:
     * - Total Clientes: Solo asignados actualmente
     * - Gestionados: Solo asignados actualmente con historial
     * - Pendientes: Solo asignados actualmente sin historial
     */
    private function getEstadisticasAsesor($asesorId) {
        try {
            error_log("=== INICIO getEstadisticasAsesor ===");
            error_log("Asesor ID: " . $asesorId);
            
            // Total de clientes asignados actualmente
            $sql = "SELECT COUNT(*) as total FROM estudiantes WHERE asesor_id = ?";
            error_log("SQL Total: " . $sql);
            $resultTotal = $this->db->fetch($sql, [$asesorId]);
            $totalClientes = $resultTotal['total'];
            error_log("Total clientes asignados: " . $totalClientes);
            
            // Clientes gestionados (asignados actualmente con historial)
            $sql = "SELECT COUNT(DISTINCT e.id) as total
                    FROM estudiantes e
                    INNER JOIN tipificaciones t ON e.id = t.estudiante_id
                    WHERE e.asesor_id = ? AND t.asesor_id = ?";
            error_log("SQL Gestionados: " . $sql);
            $resultGestionados = $this->db->fetch($sql, [$asesorId, $asesorId]);
            $clientesGestionados = $resultGestionados['total'];
            error_log("Clientes gestionados: " . $clientesGestionados);
            
            // Clientes pendientes (asignados actualmente sin historial)
            $clientesPendientes = $totalClientes - $clientesGestionados;
            error_log("Clientes pendientes: " . $clientesPendientes);
            
            $estadisticas = [
                'total_clientes' => $totalClientes,
                'clientes_gestionados' => $clientesGestionados,
                'clientes_pendientes' => $clientesPendientes
            ];
            
            error_log("Estadísticas finales: " . print_r($estadisticas, true));
            return $estadisticas;
            
        } catch (Exception $e) {
            error_log("Error en getEstadisticasAsesor: " . $e->getMessage());
            error_log("Stack trace: " . $e->getTraceAsString());
            return [
                'total_clientes' => 0,
                'clientes_gestionados' => 0,
                'clientes_pendientes' => 0
            ];
        }
    }
    
    /**
     * Obtener clientes de un asesor con información detallada
     * Incluye tanto clientes asignados como clientes con historial de gestión
     */
    private function getClientesDelAsesor($asesorId) {
        try {
            error_log("=== INICIO getClientesDelAsesor ===");
            error_log("Asesor ID: " . $asesorId);
            
            // Consulta mejorada que incluye:
            // 1. Clientes actualmente asignados al asesor
            // 2. Clientes con historial de gestión del asesor (aunque no estén asignados actualmente)
            $sql = "SELECT DISTINCT
                        e.id,
                        e.nombre as nombre_completo,
                        e.celular as cedula,
                        e.celular as telefono,
                        e.estado as estado_gestion,
                        e.fecha_creacion as fecha_asignacion,
                        t.categoria as ultima_tipificacion,
                        t.fecha_llamada as ultima_gestion,
                        t.observaciones as ultima_observacion,
                        CASE 
                            WHEN e.asesor_id = ? THEN 'Asignado'
                            ELSE 'Con Historial'
                        END as estado_asignacion
                    FROM estudiantes e
                    LEFT JOIN (
                        SELECT 
                            t1.estudiante_id,
                            t1.categoria,
                            t1.fecha_llamada,
                            t1.observaciones
                        FROM tipificaciones t1
                        INNER JOIN (
                            SELECT 
                                estudiante_id,
                                MAX(fecha_llamada) as max_fecha
                            FROM tipificaciones
                            GROUP BY estudiante_id
                        ) t2 ON t1.estudiante_id = t2.estudiante_id 
                               AND t1.fecha_llamada = t2.max_fecha
                    ) t ON e.id = t.estudiante_id
                    WHERE e.asesor_id = ? 
                       OR e.id IN (
                           SELECT DISTINCT estudiante_id 
                           FROM tipificaciones 
                           WHERE asesor_id = ?
                       )
                    ORDER BY e.fecha_creacion DESC, t.fecha_llamada DESC";
            
            error_log("SQL Clientes Mejorado: " . $sql);
            error_log("Parámetros: [" . $asesorId . ", " . $asesorId . ", " . $asesorId . "]");
            
            $clientes = $this->db->fetchAll($sql, [$asesorId, $asesorId, $asesorId]);
            error_log("Clientes obtenidos: " . print_r($clientes, true));
            
            return $clientes;
            
        } catch (Exception $e) {
            error_log("Error en getClientesDelAsesor: " . $e->getMessage());
            error_log("Stack trace: " . $e->getTraceAsString());
            return [];
        }
    }
    
    /**
     * Exportar gestión de asesores a CSV
     */
    public function exportarGestionCSV() {
        // Verificar sesión
        if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'coordinador') {
            $this->jsonResponse(['success' => false, 'error' => 'No autorizado'], 401);
            return;
        }
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->jsonResponse(['success' => false, 'error' => 'Método no permitido'], 405);
            return;
        }
        
        $coordinadorId = $_SESSION['user_id'];
        $fechaInicio = $_POST['fecha_inicio'] ?? null;
        $fechaFin = $_POST['fecha_fin'] ?? null;
        
        if (!$fechaInicio || !$fechaFin) {
            $this->jsonResponse(['success' => false, 'error' => 'Fechas requeridas'], 400);
            return;
        }
        
        try {
            // Obtener datos de gestión de asesores en el rango de fechas
            $sql = "SELECT 
                        u.nombre_completo as asesor,
                        e.nombre as cliente,
                        e.celular as cedula,
                        e.celular as telefono,
                        e.correo as email,
                        e.direccion as direccion,
                        e.ciudad as ciudad,
                        t.categoria as tipo_gestion,
                        t.fecha_llamada as fecha_gestion,
                        t.observaciones,
                        e.estado as estado_gestion,
                        e.fecha_creacion as fecha_asignacion,
                        e.proxima_fecha as proxima_fecha_contacto
                    FROM tipificaciones t
                    INNER JOIN usuarios u ON t.asesor_id = u.id
                    INNER JOIN estudiantes e ON t.estudiante_id = e.id
                    WHERE u.coordinador_id = ? 
                      AND u.rol = 'asesor'
                      AND DATE(t.fecha_llamada) BETWEEN ? AND ?
                    ORDER BY t.fecha_llamada DESC, u.nombre_completo, e.nombre";
            
            $datos = $this->db->fetchAll($sql, [$coordinadorId, $fechaInicio, $fechaFin]);
            
            if (empty($datos)) {
                $this->jsonResponse(['success' => false, 'error' => 'No hay datos para exportar en el rango de fechas seleccionado'], 404);
                return;
            }
            
            // Configurar headers para descarga de CSV
            $filename = 'gestion_asesores_' . $fechaInicio . '_' . $fechaFin . '.csv';
            
            header('Content-Type: text/csv; charset=utf-8');
            header('Content-Disposition: attachment; filename="' . $filename . '"');
            header('Cache-Control: no-cache, must-revalidate');
            header('Expires: Sat, 26 Jul 1997 05:00:00 GMT');
            
            // Crear archivo CSV
            $output = fopen('php://output', 'w');
            
            // BOM para UTF-8 (evita problemas con caracteres especiales en Excel)
            fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));
            
            // Encabezados del CSV
            $headers = [
                'Asesor',
                'Cliente',
                'Cédula',
                'Teléfono',
                'Email',
                'Dirección',
                'Ciudad',
                'Tipo de Gestión',
                'Fecha de Gestión',
                'Observaciones',
                'Estado del Cliente',
                'Fecha de Asignación',
                'Próxima Fecha de Contacto'
            ];
            
            fputcsv($output, $headers);
            
            // Datos del CSV
            foreach ($datos as $row) {
                $csvRow = [
                    $row['asesor'],
                    $row['cliente'],
                    $row['cedula'],
                    $row['telefono'],
                    $row['email'],
                    $row['direccion'],
                    $row['ciudad'],
                    $row['tipo_gestion'],
                    $row['fecha_gestion'],
                    $row['observaciones'],
                    $row['estado_gestion'],
                    $row['fecha_asignacion'],
                    $row['proxima_fecha_contacto'] ? date('d/m/Y H:i', strtotime($row['proxima_fecha_contacto'])) : 'N/A'
                ];
                
                fputcsv($output, $csvRow);
            }
            
            fclose($output);
            exit;
            
        } catch (Exception $e) {
            error_log("Error en exportarGestionCSV: " . $e->getMessage());
            $this->jsonResponse(['success' => false, 'error' => 'Error interno del servidor'], 500);
        }
    }
    
    /**
     * Obtener nombre de la base de datos
     */
    private function getNombreBaseDatos($coordinadorId) {
        try {
            $sql = "SELECT nombre_base_datos FROM configuracion_coordinador WHERE coordinador_id = ? LIMIT 1";
            $result = $this->db->fetch($sql, [$coordinadorId]);
            return $result ? $result['nombre_base_datos'] : null;
        } catch (Exception $e) {
            error_log("Error obteniendo nombre base de datos: " . $e->getMessage());
            return null;
        }
    }
    
    /**
     * Obtener total de cargues realizados
     */
    private function getTotalCargues($coordinadorId) {
        try {
            $sql = "SELECT COUNT(*) as total FROM historial_cargues WHERE coordinador_id = ?";
            $result = $this->db->fetch($sql, [$coordinadorId]);
            return $result ? $result['total'] : 0;
        } catch (Exception $e) {
            error_log("Error obteniendo total cargues: " . $e->getMessage());
            return 0;
        }
    }
    
    /**
     * Obtener total de estudiantes
     */
    private function getTotalEstudiantes($coordinadorId) {
        try {
            $sql = "SELECT COUNT(*) as total FROM estudiantes WHERE coordinador_id = ?";
            $result = $this->db->fetch($sql, [$coordinadorId]);
            return $result ? $result['total'] : 0;
        } catch (Exception $e) {
            error_log("Error obteniendo total estudiantes: " . $e->getMessage());
            return 0;
        }
    }
    
    /**
     * Obtener total de estudiantes asignados
     */
    private function getTotalEstudiantesAsignados($coordinadorId) {
        try {
            $sql = "SELECT COUNT(*) as total FROM estudiantes e 
                    INNER JOIN usuarios u ON e.asesor_id = u.id 
                    WHERE u.coordinador_id = ? AND e.estado = 'asignado'";
            $result = $this->db->fetch($sql, [$coordinadorId]);
            return $result ? $result['total'] : 0;
        } catch (Exception $e) {
            error_log("Error obteniendo total estudiantes asignados: " . $e->getMessage());
            return 0;
        }
    }
    
    /**
     * Obtener total de estudiantes disponibles
     */
    private function getTotalEstudiantesDisponibles($coordinadorId) {
        try {
            $sql = "SELECT COUNT(*) as total FROM estudiantes WHERE coordinador_id = ? AND (estado = 'disponible' OR estado IS NULL)";
            $result = $this->db->fetch($sql, [$coordinadorId]);
            return $result ? $result['total'] : 0;
        } catch (Exception $e) {
            error_log("Error obteniendo total estudiantes disponibles: " . $e->getMessage());
            return 0;
        }
    }
    
    /**
     * Obtener total de estudiantes gestionados
     */
    private function getTotalEstudiantesGestionados($coordinadorId) {
        try {
            $sql = "SELECT COUNT(DISTINCT e.id) as total FROM estudiantes e 
                    INNER JOIN tipificaciones t ON e.id = t.estudiante_id 
                    INNER JOIN usuarios u ON t.asesor_id = u.id 
                    WHERE u.coordinador_id = ?";
            $result = $this->db->fetch($sql, [$coordinadorId]);
            return $result ? $result['total'] : 0;
        } catch (Exception $e) {
            error_log("Error obteniendo total estudiantes gestionados: " . $e->getMessage());
            return 0;
        }
    }
    
    /**
     * Obtener último cargue realizado
     */
    private function getUltimoCargue($coordinadorId) {
        try {
            $sql = "SELECT fecha_cargue FROM historial_cargues WHERE coordinador_id = ? ORDER BY fecha_cargue DESC LIMIT 1";
            $result = $this->db->fetch($sql, [$coordinadorId]);
            return $result ? date('d/m/Y', strtotime($result['fecha_cargue'])) : 'N/A';
        } catch (Exception $e) {
            error_log("Error obteniendo último cargue: " . $e->getMessage());
            return 'N/A';
        }
    }
    
    /**
     * Obtener historial de cargues
     */
    private function getHistorialCargues($coordinadorId) {
        try {
            $sql = "SELECT id, nombre_archivo, tamaño_archivo, estudiantes_cargados, estado, observaciones, fecha_cargue 
                    FROM historial_cargues 
                    WHERE coordinador_id = ? 
                    ORDER BY fecha_cargue DESC";
            return $this->db->fetchAll($sql, [$coordinadorId]);
        } catch (Exception $e) {
            error_log("Error obteniendo historial cargues: " . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Configurar nombre de la base de datos
     */
    public function configurarNombreBaseDatos() {
        if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'coordinador') {
            $this->jsonResponse(['success' => false, 'error' => 'No autorizado'], 401);
            return;
        }
        
        $coordinadorId = $_SESSION['user_id'];
        $nombreBaseDatos = $_POST['nombre_base_datos'] ?? '';
        
        if (empty($nombreBaseDatos)) {
            $this->jsonResponse(['success' => false, 'error' => 'Nombre de base de datos requerido'], 400);
            return;
        }
        
        try {
            // Verificar si ya existe configuración para este coordinador
            $sqlCheck = "SELECT id FROM configuracion_coordinador WHERE coordinador_id = ?";
            $existe = $this->db->fetch($sqlCheck, [$coordinadorId]);
            
            if ($existe) {
                // Actualizar configuración existente
                $sqlUpdate = "UPDATE configuracion_coordinador SET nombre_base_datos = ?, fecha_actualizacion = NOW() WHERE coordinador_id = ?";
                $this->db->query($sqlUpdate, [$nombreBaseDatos, $coordinadorId]);
            } else {
                // Crear nueva configuración
                $sqlInsert = "INSERT INTO configuracion_coordinador (coordinador_id, nombre_base_datos, fecha_creacion, fecha_actualizacion) VALUES (?, ?, NOW(), NOW())";
                $this->db->query($sqlInsert, [$coordinadorId, $nombreBaseDatos]);
            }
            
            $this->jsonResponse(['success' => true, 'message' => 'Nombre de base de datos configurado exitosamente']);
            
        } catch (Exception $e) {
            error_log("Error configurando nombre base de datos: " . $e->getMessage());
            $this->jsonResponse(['success' => false, 'error' => 'Error interno del servidor'], 500);
        }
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
}
?>
