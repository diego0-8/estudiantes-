<?php
/**
 * Modelo de Gestión
 * Maneja todas las operaciones relacionadas con las gestiones de clientes
 */

require_once 'Database.php';

class GestionModel {
    private $db;
    
    public function __construct() {
        $this->db = new Database();
    }
    
    /**
     * Crear nueva gestión
     */
    public function crearGestion($data) {
        $gestionData = [
            'estudiante_id' => $data['cliente_id'], // Cambiar a estudiante_id
            'asesor_id' => $data['asesor_id'],
            'tipo_llamada' => $data['tipo_contacto'], // Cambiar a tipo_llamada
            'categoria' => $data['categoria_principal'], // Cambiar a categoria
            'subcategoria' => $data['categoria_secundaria'] ?? null,
            'subsubcategoria' => $data['subcategoria'] ?? null, // Cambiar a subsubcategoria
            'observaciones' => $data['observaciones'],
            'fecha_llamada' => date('Y-m-d H:i:s'), // Cambiar a fecha_llamada
            'resultado' => $this->determinarResultado($data['categoria_principal']) // Agregar resultado
        ];
        
        return $this->db->insert('tipificaciones', $gestionData);
    }
    
    /**
     * Determinar el resultado basado en la categoría
     */
    private function determinarResultado($categoria) {
        if (strpos($categoria, 'No contesta') !== false || 
            strpos($categoria, 'Número incorrecto') !== false ||
            strpos($categoria, 'Buzón de voz') !== false) {
            return 'no_contesto';
        } elseif (strpos($categoria, 'Ingresará a clase') !== false) {
            return 'exitoso';
        } else {
            return 'exitoso';
        }
    }
    
    /**
     * Obtener historial de gestiones de un cliente
     */
    public function getHistorialGestion($clienteId) {
        $sql = "SELECT 
                    t.*,
                    u.nombre_completo as asesor_nombre,
                    DATE_FORMAT(t.fecha_llamada, '%d/%m/%Y %H:%i') as fecha_gestion_formateada
                FROM tipificaciones t
                LEFT JOIN usuarios u ON t.asesor_id = u.id
                WHERE t.estudiante_id = ?
                ORDER BY t.fecha_llamada DESC";
        
        return $this->db->fetchAll($sql, [$clienteId]);
    }
    
    /**
     * Obtener gestión por ID
     */
    public function getGestionById($id) {
        $sql = "SELECT 
                    t.*,
                    u.nombre_completo as asesor_nombre,
                    e.nombre as cliente_nombre
                FROM tipificaciones t
                LEFT JOIN usuarios u ON t.asesor_id = u.id
                LEFT JOIN estudiantes e ON t.estudiante_id = e.id
                WHERE t.id = ?";
        
        return $this->db->fetch($sql, [$id]);
    }
    
    /**
     * Obtener estadísticas de gestiones por asesor
     */
    public function getEstadisticasGestionesPorAsesor($asesorId, $fechaInicio = null, $fechaFin = null) {
        $whereConditions = ['t.asesor_id = ?'];
        $params = [$asesorId];
        
        if ($fechaInicio) {
            $whereConditions[] = 't.fecha_llamada >= ?';
            $params[] = $fechaInicio;
        }
        
        if ($fechaFin) {
            $whereConditions[] = 't.fecha_llamada <= ?';
            $params[] = $fechaFin;
        }
        
        $whereClause = implode(' AND ', $whereConditions);
        
        $sql = "SELECT 
                    COUNT(*) as total_gestiones,
                    COUNT(CASE WHEN t.tipo_llamada = 'outbound' THEN 1 END) as outbound,
                    COUNT(CASE WHEN t.tipo_llamada = 'inbound' THEN 1 END) as inbound,
                    COUNT(CASE WHEN t.categoria = 'Ingresará a clase' THEN 1 END) as ingresara_clase,
                    COUNT(CASE WHEN t.categoria = 'Volver a llamar' THEN 1 END) as volver_llamar,
                    COUNT(CASE WHEN t.categoria = 'Desiste' THEN 1 END) as desiste,
                    COUNT(CASE WHEN t.categoria = 'No contesta' THEN 1 END) as no_contesta,
                    COUNT(CASE WHEN t.categoria LIKE '%Solicitud%' THEN 1 END) as solicitudes,
                    COUNT(CASE WHEN t.categoria LIKE '%Incidente%' THEN 1 END) as incidentes
                FROM tipificaciones t
                WHERE $whereClause";
        
        return $this->db->fetch($sql, $params);
    }
    
    /**
     * Obtener gestiones por tipo de contacto
     */
    public function getGestionesPorTipoContacto($tipoContacto, $asesorId = null) {
        $whereConditions = ['t.tipo_llamada = ?'];
        $params = [$tipoContacto];
        
        if ($asesorId) {
            $whereConditions[] = 't.asesor_id = ?';
            $params[] = $asesorId;
        }
        
        $whereClause = implode(' AND ', $whereConditions);
        
        $sql = "SELECT 
                    t.*,
                    e.nombre as cliente_nombre,
                    e.celular as cliente_telefono,
                    u.nombre_completo as asesor_nombre
                FROM tipificaciones t
                LEFT JOIN estudiantes e ON t.estudiante_id = e.id
                LEFT JOIN usuarios u ON t.asesor_id = u.id
                WHERE $whereClause
                ORDER BY t.fecha_llamada DESC";
        
        return $this->db->fetchAll($sql, $params);
    }
    
    /**
     * Obtener gestiones por categoría
     */
    public function getGestionesPorCategoria($categoria, $asesorId = null) {
        $whereConditions = ['t.categoria = ?'];
        $params = [$categoria];
        
        if ($asesorId) {
            $whereConditions[] = 't.asesor_id = ?';
            $params[] = $asesorId;
        }
        
        $whereClause = implode(' AND ', $whereConditions);
        
        $sql = "SELECT 
                    t.*,
                    e.nombre as cliente_nombre,
                    e.celular as cliente_telefono,
                    u.nombre_completo as asesor_nombre
                FROM tipificaciones t
                LEFT JOIN estudiantes e ON t.estudiante_id = e.id
                LEFT JOIN usuarios u ON t.asesor_id = u.id
                WHERE $whereClause
                ORDER BY t.fecha_llamada DESC";
        
        return $this->db->fetchAll($sql, $params);
    }
    
    /**
     * Actualizar gestión
     */
    public function actualizarGestion($id, $data) {
        return $this->db->update('tipificaciones', $data, 'id = ?', [$id]);
    }
    
    /**
     * Eliminar gestión
     */
    public function eliminarGestion($id) {
        return $this->db->delete('tipificaciones', 'id = ?', [$id]);
    }
    
    /**
     * Obtener gestiones recientes
     */
    public function getGestionesRecientes($limite = 10, $asesorId = null) {
        $whereConditions = [];
        $params = [];
        
        if ($asesorId) {
            $whereConditions[] = 't.asesor_id = ?';
            $params[] = $asesorId;
        }
        
        $whereClause = !empty($whereConditions) ? 'WHERE ' . implode(' AND ', $whereConditions) : '';
        
        $sql = "SELECT 
                    t.*,
                    e.nombre as cliente_nombre,
                    e.celular as cliente_telefono,
                    u.nombre_completo as asesor_nombre
                FROM tipificaciones t
                LEFT JOIN estudiantes e ON t.estudiante_id = e.id
                LEFT JOIN usuarios u ON t.asesor_id = u.id
                $whereClause
                ORDER BY t.fecha_llamada DESC
                LIMIT ?";
        
        $params[] = $limite;
        
        return $this->db->fetchAll($sql, $params);
    }
    
    /**
     * Obtener resumen de gestiones por fecha
     */
    public function getResumenGestionesPorFecha($fecha, $asesorId = null) {
        $whereConditions = ['DATE(t.fecha_llamada) = ?'];
        $params = [$fecha];
        
        if ($asesorId) {
            $whereConditions[] = 't.asesor_id = ?';
            $params[] = $asesorId;
        }
        
        $whereClause = implode(' AND ', $whereConditions);
        
        $sql = "SELECT 
                    t.tipo_llamada,
                    t.categoria,
                    COUNT(*) as cantidad
                FROM tipificaciones t
                WHERE $whereClause
                GROUP BY t.tipo_llamada, t.categoria
                ORDER BY cantidad DESC";
        
        return $this->db->fetchAll($sql, $params);
    }
}
?>
