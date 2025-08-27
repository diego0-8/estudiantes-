// Funciones comunes para el asesor
function getEstadoBadgeClass(estado) {
    switch (estado) {
        case 'pendiente': return 'warning';
        case 'en_gestion': return 'info';
        case 'gestionado': return 'success';
        case 'no_contactado': return 'danger';
        default: return 'secondary';
    }
}

function getPrioridadBadgeClass(prioridad) {
    switch (prioridad) {
        case 'alta': return 'danger';
        case 'media': return 'warning';
        case 'baja': return 'success';
        default: return 'secondary';
    }
}

function getCitaBadgeClass(estado) {
    switch (estado) {
        case 'programada': return 'info';
        case 'en_curso': return 'warning';
        case 'completada': return 'success';
        case 'cancelada': return 'danger';
        default: return 'secondary';
    }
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
