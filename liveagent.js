/**
 * LiveAgent - Sistema de Gestión de Llamadas
 * Biblioteca JavaScript principal para la interfaz LiveAgent
 */

class LiveAgent {
    constructor() {
        this.init();
    }

    /**
     * Inicializar LiveAgent
     */
    init() {
        this.setupEventListeners();
        this.setupSidebar();
        this.setupUserMenu();
        this.setupNotifications();
    }

    /**
     * Configurar event listeners globales
     */
    setupEventListeners() {
        // Toggle sidebar en móviles
        document.addEventListener('click', (e) => {
            if (e.target.matches('.sidebar-toggle') || e.target.closest('.sidebar-toggle')) {
                this.toggleSidebar();
            }
        });

        // Cerrar dropdowns al hacer clic fuera
        document.addEventListener('click', (e) => {
            if (!e.target.closest('.user-menu')) {
                this.closeUserDropdown();
            }
        });

        // Cerrar modales al hacer clic fuera
        document.addEventListener('click', (e) => {
            if (e.target.matches('.modal')) {
                this.closeModal(e.target);
            }
        });

        // Tecla Escape para cerrar modales
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                this.closeAllModals();
            }
        });
    }

    /**
     * Configurar sidebar
     */
    setupSidebar() {
        const sidebar = document.querySelector('.sidebar');
        if (sidebar) {
            // Agregar botón toggle para móviles
            const header = document.querySelector('.main-header');
            if (header) {
                const toggleBtn = document.createElement('button');
                toggleBtn.className = 'sidebar-toggle';
                toggleBtn.innerHTML = `
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <line x1="3" y1="6" x2="21" y2="6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        <line x1="3" y1="12" x2="21" y2="12" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        <line x1="3" y1="18" x2="21" y2="18" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                `;
                header.querySelector('.header-left').appendChild(toggleBtn);
            }
        }
    }

    /**
     * Configurar menú de usuario
     */
    setupUserMenu() {
        const userMenuTrigger = document.querySelector('.user-menu-trigger');
        if (userMenuTrigger) {
            userMenuTrigger.addEventListener('click', (e) => {
                e.preventDefault();
                this.toggleUserDropdown();
            });
        }
    }

    /**
     * Configurar notificaciones
     */
    setupNotifications() {
        const notificationBtn = document.querySelector('.btn-icon[title="Notificaciones"]');
        if (notificationBtn) {
            notificationBtn.addEventListener('click', () => {
                this.showNotifications();
            });
        }
    }

    /**
     * Toggle sidebar
     */
    toggleSidebar() {
        const sidebar = document.querySelector('.sidebar');
        const mainContent = document.querySelector('.main-content');
        
        if (sidebar && mainContent) {
            sidebar.classList.toggle('collapsed');
            mainContent.classList.toggle('expanded');
        }
    }

    /**
     * Toggle dropdown de usuario
     */
    toggleUserDropdown() {
        const dropdown = document.querySelector('.user-dropdown');
        if (dropdown) {
            dropdown.classList.toggle('show');
        }
    }

    /**
     * Cerrar dropdown de usuario
     */
    closeUserDropdown() {
        const dropdown = document.querySelector('.user-dropdown');
        if (dropdown) {
            dropdown.classList.remove('show');
        }
    }

    /**
     * Mostrar notificaciones
     */
    showNotifications() {
        this.showToast('No hay notificaciones nuevas', 'info');
    }

    /**
     * Marcar enlace activo en sidebar
     */
    markActiveSidebarLink(currentUrl) {
        const navLinks = document.querySelectorAll('.nav-link');
        navLinks.forEach(link => {
            link.classList.remove('active');
            if (link.getAttribute('href') === currentUrl) {
                link.classList.add('active');
            }
        });
    }

    /**
     * Mostrar toast notification
     */
    showToast(message, type = 'info', duration = 5000) {
        // Crear toast
        const toast = document.createElement('div');
        toast.className = `toast toast-${type}`;
        toast.innerHTML = `
            <div class="toast-content">
                <svg class="toast-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    ${this.getToastIcon(type)}
                </svg>
                <span class="toast-message">${message}</span>
            </div>
            <button class="toast-close" onclick="this.parentElement.remove()">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <line x1="18" y1="6" x2="6" y2="18" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    <line x1="6" y1="6" x2="18" y2="18" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </button>
        `;

        // Agregar al DOM
        const toastContainer = this.getToastContainer();
        toastContainer.appendChild(toast);

        // Auto-remover
        setTimeout(() => {
            if (toast.parentElement) {
                toast.remove();
            }
        }, duration);

        // Animación de entrada
        setTimeout(() => toast.classList.add('show'), 100);
    }

    /**
     * Obtener icono del toast según el tipo
     */
    getToastIcon(type) {
        const icons = {
            success: '<path d="M22 11.08V12a10 10 0 1 1-5.93-9.14" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/><polyline points="22,4 12,14.01 9,11.01" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>',
            error: '<circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/><line x1="15" y1="9" x2="9" y2="15" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/><line x1="9" y1="9" x2="15" y2="15" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>',
            warning: '<path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/><line x1="12" y1="9" x2="12" y2="13" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/><line x1="12" y1="17" x2="12.01" y2="17" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>',
            info: '<circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/><line x1="12" y1="16" x2="12" y2="12" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/><line x1="12" y1="8" x2="12.01" y2="8" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>'
        };
        return icons[type] || icons.info;
    }

    /**
     * Obtener contenedor de toasts
     */
    getToastContainer() {
        let container = document.querySelector('.toast-container');
        if (!container) {
            container = document.createElement('div');
            container.className = 'toast-container';
            document.body.appendChild(container);
        }
        return container;
    }

    /**
     * Mostrar modal
     */
    showModal(modalId, options = {}) {
        const modal = document.getElementById(modalId);
        if (modal) {
            modal.classList.add('show');
            document.body.classList.add('modal-open');
            
            // Focus en el primer input
            const firstInput = modal.querySelector('input, select, textarea');
            if (firstInput) {
                firstInput.focus();
            }
        }
    }

    /**
     * Cerrar modal
     */
    closeModal(modal) {
        if (typeof modal === 'string') {
            modal = document.getElementById(modal);
        }
        
        if (modal) {
            modal.classList.remove('show');
            document.body.classList.remove('modal-open');
        }
    }

    /**
     * Cerrar todos los modales
     */
    closeAllModals() {
        const modals = document.querySelectorAll('.modal.show');
        modals.forEach(modal => this.closeModal(modal));
    }

    /**
     * Crear modal dinámico
     */
    createModal(options = {}) {
        const {
            id = 'dynamic-modal',
            title = 'Modal',
            content = '',
            size = 'medium',
            buttons = []
        } = options;

        // Crear modal
        const modal = document.createElement('div');
        modal.className = `modal modal-${size}`;
        modal.id = id;
        
        // Crear el contenido del modal paso a paso para evitar problemas
        const modalContent = document.createElement('div');
        modalContent.className = 'modal-content';
        
        // Header
        const header = document.createElement('div');
        header.className = 'modal-header';
        header.innerHTML = `
            <h3>${title}</h3>
            <button class="modal-close" onclick="liveAgent.closeModal('${id}')">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <line x1="18" y1="6" x2="6" y2="18" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    <line x1="6" y1="6" x2="18" y2="18" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </button>
        `;
        
        // Body
        const body = document.createElement('div');
        body.className = 'modal-body';
        body.innerHTML = content;
        
        // Footer con botones
        let footer = null;
        if (buttons.length > 0) {
            footer = document.createElement('div');
            footer.className = 'modal-footer';
            
            buttons.forEach((btn, index) => {
                const button = document.createElement('button');
                button.className = `btn btn-${btn.type || 'secondary'}`;
                button.id = `btn-${id}-${index}`;
                button.textContent = btn.text; // Usar textContent en lugar de innerHTML
                
                // Agregar event listener directamente
                if (btn.onclick) {
                    button.addEventListener('click', btn.onclick);
                }
                
                footer.appendChild(button);
            });
        }
        
        // Ensamblar modal
        modalContent.appendChild(header);
        modalContent.appendChild(body);
        if (footer) {
            modalContent.appendChild(footer);
        }
        
        modal.appendChild(modalContent);
        
        // Agregar al DOM
        document.body.appendChild(modal);
        
        // Mostrar modal
        this.showModal(id);
        
        return modal;
    }

    /**
     * Confirmar acción
     */
    confirm(message, onConfirm, onCancel) {
        // Crear modal simple y directo
        const modal = document.createElement('div');
        modal.className = 'modal modal-small show';
        modal.id = 'confirm-modal';
        
        modal.innerHTML = `
            <div class="modal-content">
                <div class="modal-header">
                    <h3>Confirmar</h3>
                    <button class="modal-close" onclick="this.closest('.modal').remove()">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <line x1="18" y1="6" x2="6" y2="18" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            <line x1="6" y1="6" x2="18" y2="18" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </button>
                </div>
                <div class="modal-body">
                    <p>${message}</p>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" id="btn-cancelar">
                        Cancelar
                    </button>
                    <button class="btn btn-primary" id="btn-confirmar">
                        Confirmar
                    </button>
                </div>
            </div>
        `;
        
        // Agregar al DOM
        document.body.appendChild(modal);
        document.body.classList.add('modal-open');
        
        // Agregar event listeners
        const btnCancelar = modal.querySelector('#btn-cancelar');
        const btnConfirmar = modal.querySelector('#btn-confirmar');
        
        btnCancelar.addEventListener('click', () => {
            modal.remove();
            document.body.classList.remove('modal-open');
            if (onCancel) onCancel();
        });
        
        btnConfirmar.addEventListener('click', () => {
            modal.remove();
            document.body.classList.remove('modal-open');
            if (onConfirm) onConfirm();
        });
        
        // Cerrar al hacer clic fuera del modal
        modal.addEventListener('click', (e) => {
            if (e.target === modal) {
                modal.remove();
                document.body.classList.remove('modal-open');
                if (onCancel) onCancel();
            }
        });
        
        // Cerrar con Escape
        const handleEscape = (e) => {
            if (e.key === 'Escape') {
                modal.remove();
                document.body.classList.remove('modal-open');
                document.removeEventListener('keydown', handleEscape);
                if (onCancel) onCancel();
            }
        };
        document.addEventListener('keydown', handleEscape);
        
        return modal;
    }

    /**
     * Mostrar loading
     */
    showLoading(message = 'Cargando...') {
        const loading = document.createElement('div');
        loading.className = 'loading-overlay';
        loading.innerHTML = `
            <div class="loading-content">
                <div class="loading-spinner"></div>
                <p>${message}</p>
            </div>
        `;
        
        document.body.appendChild(loading);
        return loading;
    }

    /**
     * Ocultar loading
     */
    hideLoading(loadingElement) {
        if (loadingElement && loadingElement.parentElement) {
            loadingElement.remove();
        }
    }

    /**
     * Formatear fecha
     */
    formatDate(date, format = 'dd/mm/yyyy') {
        const d = new Date(date);
        const day = String(d.getDate()).padStart(2, '0');
        const month = String(d.getMonth() + 1).padStart(2, '0');
        const year = d.getFullYear();
        
        return format
            .replace('dd', day)
            .replace('mm', month)
            .replace('yyyy', year);
    }

    /**
     * Formatear duración
     */
    formatDuration(seconds) {
        const hours = Math.floor(seconds / 3600);
        const minutes = Math.floor((seconds % 3600) / 60);
        const secs = seconds % 60;
        
        if (hours > 0) {
            return `${hours}:${String(minutes).padStart(2, '0')}:${String(secs).padStart(2, '0')}`;
        } else {
            return `${minutes}:${String(secs).padStart(2, '0')}`;
        }
    }

    /**
     * Validar formulario
     */
    validateForm(form) {
        const inputs = form.querySelectorAll('input[required], select[required], textarea[required]');
        let isValid = true;
        
        inputs.forEach(input => {
            if (!input.value.trim()) {
                input.classList.add('error');
                isValid = false;
            } else {
                input.classList.remove('error');
            }
        });
        
        return isValid;
    }

    /**
     * Limpiar formulario
     */
    clearForm(form) {
        const inputs = form.querySelectorAll('input, select, textarea');
        inputs.forEach(input => {
            input.value = '';
            input.classList.remove('error');
        });
    }

    /**
     * Hacer petición AJAX
     */
    async ajax(url, options = {}) {
        const defaultOptions = {
            method: 'GET',
            headers: {
                'Content-Type': 'application/json'
            }
        };

        const config = { ...defaultOptions, ...options };

        try {
            const response = await fetch(url, config);
            const data = await response.json();
            
            if (!response.ok) {
                throw new Error(data.message || 'Error en la petición');
            }
            
            return data;
        } catch (error) {
            this.showToast(error.message, 'error');
            throw error;
        }
    }

    /**
     * Subir archivo
     */
    async uploadFile(file, url, onProgress) {
        const formData = new FormData();
        formData.append('file', file);
        
        try {
            const response = await fetch(url, {
                method: 'POST',
                body: formData,
                onUploadProgress: (progressEvent) => {
                    if (onProgress) {
                        const percentCompleted = Math.round((progressEvent.loaded * 100) / progressEvent.total);
                        onProgress(percentCompleted);
                    }
                }
            });
            
            const data = await response.json();
            
            if (!response.ok) {
                throw new Error(data.message || 'Error al subir archivo');
            }
            
            return data;
        } catch (error) {
            this.showToast(error.message, 'error');
            throw error;
        }
    }
}

// Inicializar LiveAgent cuando el DOM esté listo
document.addEventListener('DOMContentLoaded', () => {
    window.liveAgent = new LiveAgent();
});

// Exportar para uso en módulos
if (typeof module !== 'undefined' && module.exports) {
    module.exports = LiveAgent;
}
