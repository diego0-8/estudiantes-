<?php
/**
 * Modelo de Cliente
 * Maneja todas las operaciones relacionadas con clientes
 */

require_once 'Database.php';

class ClienteModel {
    private $db;
    
    public function __construct() {
        $this->db = new Database();
    }
    
    /**
     * Obtener cliente por ID
     */
    public function getClienteById($id) {
        $sql = "SELECT * FROM estudiantes WHERE id = ?";
        return $this->db->fetch($sql, [$id]);
    }
    
    /**
     * Obtener clientes por coordinador
     */
    public function getClientesPorCoordinador($coordinadorId) {
        // En tu estructura actual, los estudiantes no tienen coordinador_id directo
        // Los asesores sí tienen coordinador_id, así que filtramos por asesor
        $sql = "SELECT e.* FROM estudiantes e 
                INNER JOIN usuarios u ON e.asesor_id = u.id 
                WHERE u.coordinador_id = ? 
                ORDER BY e.fecha_creacion DESC";
        return $this->db->fetchAll($sql, [$coordinadorId]);
    }
    
    /**
     * Obtener clientes por asesor
     */
    public function getClientesPorAsesor($asesorId) {
        $sql = "SELECT * FROM estudiantes WHERE asesor_id = ? ORDER BY fecha_creacion DESC";
        return $this->db->fetchAll($sql, [$asesorId]);
    }
    
    /**
     * Obtener clientes disponibles
     */
    public function getClientesDisponibles($coordinadorId = null) {
        if ($coordinadorId) {
            $sql = "SELECT e.* FROM estudiantes e 
                    INNER JOIN usuarios u ON e.asesor_id = u.id 
                    WHERE e.estado = 'pendiente' AND u.coordinador_id = ? 
                    ORDER BY e.fecha_creacion DESC";
            return $this->db->fetchAll($sql, [$coordinadorId]);
        } else {
            $sql = "SELECT * FROM estudiantes WHERE estado = 'pendiente' ORDER BY fecha_creacion DESC";
            return $this->db->fetchAll($sql);
        }
    }
    
    /**
     * Crear nuevo cliente
     */
    public function createCliente($data) {
        $clienteData = [
            'nombre' => $data['nombre_completo'],
            'celular' => $data['telefono'] ?? null,
            'correo' => $data['email'] ?? null,
            'direccion' => $data['direccion'] ?? null,
            'ciudad' => $data['ciudad'] ?? null,
            'estado' => 'pendiente',
            'asesor_id' => $data['asesor_id'] ?? null
        ];
        
        return $this->db->insert('estudiantes', $clienteData);
    }
    
    /**
     * Actualizar cliente
     */
    public function updateCliente($id, $data) {
        return $this->db->update('clientes', $data, 'id = ?', [$id]);
    }
    
    /**
     * Asignar cliente a asesor
     */
    public function asignarClienteAAsesor($clienteId, $asesorId, $coordinadorId) {
        $data = [
            'asesor_id' => $asesorId,
            'estado' => 'en_gestion'
        ];
        
        return $this->db->update('estudiantes', $data, 'id = ?', [$clienteId]);
    }
    
    /**
     * Cambiar estado de gestión del cliente
     */
    public function cambiarEstadoGestion($clienteId, $estado) {
        $data = ['estado' => $estado];
        return $this->db->update('estudiantes', $data, 'id = ?', [$clienteId]);
    }
    
    /**
     * Obtener estadísticas de clientes por coordinador
     */
    public function getEstadisticasPorCoordinador($coordinadorId) {
        $sql = "SELECT 
                    COUNT(*) as total_clientes,
                    COUNT(CASE WHEN e.estado = 'pendiente' THEN 1 END) as disponibles,
                    COUNT(CASE WHEN e.estado = 'en_gestion' THEN 1 END) as asignados,
                    COUNT(CASE WHEN e.estado = 'gestionado' THEN 1 END) as en_proceso,
                    COUNT(CASE WHEN e.estado = 'gestionado' THEN 1 END) as citas_programadas,
                    COUNT(CASE WHEN e.estado = 'gestionado' THEN 1 END) as citas_completadas
                FROM estudiantes e
                INNER JOIN usuarios u ON e.asesor_id = u.id
                WHERE u.coordinador_id = ?";
        
        return $this->db->fetch($sql, [$coordinadorId]);
    }
    
    /**
     * Obtener estadísticas de clientes por asesor
     */
    public function getEstadisticasPorAsesor($asesorId) {
        $sql = "SELECT 
                    COUNT(*) as total_clientes,
                    COUNT(CASE WHEN estado = 'pendiente' THEN 1 END) as disponibles,
                    COUNT(CASE WHEN estado = 'en_gestion' THEN 1 END) as asignados,
                    COUNT(CASE WHEN estado = 'gestionado' THEN 1 END) as en_proceso,
                    COUNT(CASE WHEN estado = 'gestionado' THEN 1 END) as citas_programadas,
                    COUNT(CASE WHEN estado = 'gestionado' THEN 1 END) as citas_completadas
                FROM estudiantes 
                WHERE asesor_id = ?";
        
        return $this->db->fetch($sql, [$asesorId]);
    }
    
    /**
     * Buscar clientes
     */
    public function buscarClientes($termino, $coordinadorId = null) {
        if ($coordinadorId) {
            $sql = "SELECT e.* FROM estudiantes e
                    INNER JOIN usuarios u ON e.asesor_id = u.id 
                    WHERE u.coordinador_id = ? AND 
                    (e.nombre LIKE ? OR e.celular LIKE ? OR e.correo LIKE ?)
                    ORDER BY e.fecha_creacion DESC";
            $params = [$coordinadorId, "%$termino%", "%$termino%", "%$termino%"];
        } else {
            $sql = "SELECT * FROM estudiantes 
                    WHERE nombre LIKE ? OR celular LIKE ? OR correo LIKE ?
                    ORDER BY fecha_creacion DESC";
            $params = ["%$termino%", "%$termino%", "%$termino%"];
        }
        
        return $this->db->fetchAll($sql, $params);
    }
}
?>
