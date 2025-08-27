# Sistema de Gestión de Tickets y Citas

Sistema web para la gestión de clientes, citas y seguimiento de asesores comerciales.

## 🚀 Características

- **Gestión de Usuarios**: Administrador, Coordinador y Asesor
- **Gestión de Clientes**: Asignación, seguimiento y tipificación
- **Sistema de Citas**: Programación y seguimiento de citas
- **Dashboard en Tiempo Real**: Estadísticas y métricas actualizadas
- **Sistema de Notificaciones**: Recordatorios y alertas automáticas
- **Interfaz Responsiva**: Diseño moderno y adaptable

## 📋 Requisitos del Sistema

- **Servidor Web**: Apache/Nginx
- **PHP**: 7.4 o superior
- **Base de Datos**: MySQL 5.7+ o MariaDB 10.2+
- **Extensiones PHP**: PDO, PDO_MySQL, JSON, mbstring

## 🛠️ Instalación

### 1. Clonar o Descargar el Proyecto

```bash
# Clonar desde Git (si tienes repositorio)
git clone [URL_DEL_REPOSITORIO]

# O descargar y extraer en tu directorio web
```

### 2. Configurar la Base de Datos

1. **Crear base de datos**:
```sql
CREATE DATABASE sistema_gestion CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

2. **Importar estructura**:
```bash
mysql -u root -p sistema_gestion < sistema_gestion.sql
```

3. **Ejecutar migración** (para agregar campos faltantes):
```bash
php migrate_database.php
```

### 3. Configurar la Aplicación

1. **Editar `config.php`**:
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'tu_usuario');
define('DB_PASS', 'tu_contraseña');
define('DB_NAME', 'sistema_gestion');
```

2. **Configurar permisos**:
```bash
chmod 755 uploads/
chmod 644 config.php
```

### 4. Acceder al Sistema

- **URL**: `http://tu-dominio/tickest1.2/`
- **Usuario por defecto**: `admin`
- **Contraseña por defecto**: `admin123`

## 👥 Roles de Usuario

### 🔧 Administrador
- Gestión completa de usuarios
- Asignación de asesores a coordinadores
- Estadísticas del sistema
- Configuración general

### 📊 Coordinador
- Carga masiva de clientes
- Asignación de clientes a asesores
- Transferencia de clientes entre asesores
- Reportes y exportaciones

### 💼 Asesor
- Gestión de clientes asignados
- Programación de citas
- Tipificación de contactos
- Seguimiento de gestiones

## 📁 Estructura del Proyecto

```
tickest1.2/
├── assets/                 # Recursos estáticos (CSS, JS, imágenes)
├── controllers/            # Controladores de la aplicación
├── models/                 # Modelos de datos
├── views/                  # Vistas y plantillas
├── uploads/                # Archivos subidos
├── config.php              # Configuración principal
├── index.php               # Punto de entrada
├── migrate_database.php    # Script de migración
└── README.md               # Este archivo
```

## 🔧 Configuración Avanzada

### Configuración de Archivos Grandes

El sistema está configurado para manejar hasta 1 millón de clientes:

```php
// En config.php
ini_set('upload_max_filesize', '1G');
ini_set('post_max_size', '1G');
ini_set('max_execution_time', 1800);
ini_set('memory_limit', '2G');
```

### Personalización de Estilos

Los estilos se encuentran en `assets/css/`:
- `liveagent-style.css` - Estilos principales
- `admin-dashboard.css` - Dashboard de administrador
- `asesor-dashboard.css` - Dashboard de asesor
- `coordinador-dashboard.css` - Dashboard de coordinador

## 🚨 Solución de Problemas

### Error de Conexión a Base de Datos
- Verificar credenciales en `config.php`
- Asegurar que MySQL esté ejecutándose
- Verificar permisos del usuario de base de datos

### Error de Permisos
- Verificar permisos de escritura en `uploads/`
- Verificar permisos de lectura en archivos PHP

### Error de Memoria
- Aumentar `memory_limit` en `php.ini`
- Verificar configuración en `config.php`

## 📊 Base de Datos

### Tablas Principales

- **usuarios**: Usuarios del sistema con roles
- **estudiantes**: Clientes/estudiantes del sistema
- **tipificaciones**: Historial de gestiones y contactos
- **asignaciones_masivas**: Asignaciones masivas de clientes
- **logs_sistema**: Registro de actividades del sistema

### Relaciones

- Un **Coordinador** puede tener múltiples **Asesores**
- Un **Asesor** puede tener múltiples **Estudiantes**
- Un **Estudiante** puede tener múltiples **Tipificaciones**

## 🔒 Seguridad

- **Autenticación**: Sistema de login seguro
- **Autorización**: Control de acceso por roles
- **Validación**: Validación de datos en frontend y backend
- **Logs**: Registro de todas las actividades del sistema

## 📈 Mantenimiento

### Respaldos
- Respaldar base de datos regularmente
- Respaldar archivos de configuración
- Respaldar directorio `uploads/`

### Actualizaciones
- Verificar compatibilidad de PHP
- Probar en entorno de desarrollo
- Respaldar antes de actualizar

## 🤝 Soporte

Para soporte técnico o reportar problemas:

1. Revisar este README
2. Verificar logs de error en `error.log`
3. Contactar al equipo de desarrollo

## 📝 Licencia

Este proyecto es de uso interno para la gestión de tickets y citas.

---

**Versión**: 1.2  
**Última actualización**: Agosto 2025  
**Desarrollado por**: Equipo de Desarrollo
