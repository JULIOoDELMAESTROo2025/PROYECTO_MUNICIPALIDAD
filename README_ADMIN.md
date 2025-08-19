# Sistema Administrativo - Municipalidad de Lambayeque

## 📋 Descripción
Sistema completo de administración para el sitio web de la Municipalidad Provincial de Lambayeque, que incluye gestión de trámites, mensajes, noticias y usuarios.

## 🚀 Características Principales

### ✅ Sistema de Autenticación
- Login y registro de administradores
- Gestión de roles (super_admin, admin, moderador)
- Sesiones seguras con timeout automático

### ✅ Dashboard Administrativo
- Panel principal con estadísticas en tiempo real
- Gestión completa de trámites de mesa de partes
- Sistema de mensajes de contacto
- Administración de noticias
- Gestión de usuarios del sistema
- Estadísticas con gráficos interactivos
- Configuración del sistema

### ✅ Integración con Formularios
- Formulario de mesa de partes conectado a la base de datos
- Sistema de seguimiento de trámites
- Formulario de contacto funcional
- Subida de archivos adjuntos

## 🛠️ Instalación

### 1. Requisitos Previos
- XAMPP (Apache + MySQL + PHP 7.4+)
- Navegador web moderno
- phpMyAdmin (incluido en XAMPP)

### 2. Configuración de la Base de Datos

1. **Iniciar XAMPP:**
   - Abrir XAMPP Control Panel
   - Iniciar Apache y MySQL

2. **Crear la Base de Datos:**
   - Abrir phpMyAdmin: `http://localhost/phpmyadmin`
   - Importar el archivo: `admin/database/database.sql`
   - O ejecutar el script SQL completo en phpMyAdmin

3. **Verificar la Conexión:**
   - Editar `admin/config/database.php` si es necesario
   - Configurar credenciales de MySQL (por defecto: root sin contraseña)

### 3. Configuración del Sistema

1. **Permisos de Archivos:**
   ```bash
   # Crear carpeta de uploads
   mkdir admin/uploads
   chmod 777 admin/uploads
   ```

2. **Acceso Inicial:**
   - URL del sitio: `http://localhost/perueskey/indexx.html`
   - URL admin: `http://localhost/perueskey/admin/auth/login.php`
   - **Usuario por defecto:**
     - Email: `admin@munilambayeque.gob.pe`
     - Contraseña: `admin123`

## 📁 Estructura del Proyecto

```
perueskey/
├── admin/                          # Sistema administrativo
│   ├── auth/                      # Autenticación
│   │   ├── login.php             # Página de login
│   │   ├── register.php          # Registro de usuarios
│   │   └── logout.php            # Cerrar sesión
│   ├── config/                   # Configuración
│   │   └── database.php          # Conexión a BD
│   ├── dashboard/                # Panel administrativo
│   │   ├── index.php            # Dashboard principal
│   │   ├── tramites.php         # Gestión de trámites
│   │   ├── mensajes.php         # Gestión de mensajes
│   │   ├── noticias.php         # Gestión de noticias
│   │   ├── usuarios.php         # Gestión de usuarios
│   │   ├── estadisticas.php     # Estadísticas y gráficos
│   │   └── configuracion.php    # Configuración del sistema
│   ├── assets/css/              # Estilos del admin
│   │   └── admin.css            # CSS principal
│   ├── database/                # Base de datos
│   │   └── database.sql         # Script de instalación
│   └── uploads/                 # Archivos subidos
├── IMG/                         # Imágenes del sitio
├── indexx.html                  # Página principal
├── mesapartee.html             # Mesa de partes
├── seguimiento.html            # Seguimiento de trámites
├── nosotross.html              # Página nosotros
├── styles.css                  # Estilos del sitio
├── procesar_mesa_partes.php    # Procesar trámites
├── procesar_contacto.php       # Procesar mensajes
├── procesar_seguimiento.php    # Buscar trámites
└── README_ADMIN.md             # Este archivo
```

## 🔧 Uso del Sistema

### Acceso Administrativo
1. Ir a: `http://localhost/perueskey/admin/auth/login.php`
2. Usar credenciales por defecto o registrar nuevo usuario
3. Navegar por las diferentes secciones del dashboard

### Funcionalidades Principales

#### 📊 Dashboard
- Estadísticas en tiempo real
- Últimos trámites y mensajes
- Acciones rápidas

#### 📝 Gestión de Trámites
- Ver todos los trámites
- Filtrar por estado o búsqueda
- Actualizar estado y agregar observaciones
- Asignar trámites a administradores

#### 💬 Gestión de Mensajes
- Ver mensajes de contacto
- Marcar como leídos
- Responder mensajes

#### 📰 Gestión de Noticias
- Crear nuevas noticias
- Activar/desactivar noticias
- Gestionar contenido del sitio

#### 👥 Gestión de Usuarios
- Ver todos los administradores
- Activar/desactivar usuarios
- Cambiar roles de usuario

#### 📈 Estadísticas
- Gráficos interactivos
- Análisis de trámites por estado
- Tendencias mensuales
- Tipos de documentos más comunes

#### ⚙️ Configuración
- Configurar datos del sitio
- Modo mantenimiento
- Información del sistema

## 🔒 Seguridad

### Características de Seguridad Implementadas
- Contraseñas hasheadas con `password_hash()`
- Validación de sesiones
- Protección contra SQL injection (PDO)
- Validación de formularios
- Control de acceso por roles
- Sanitización de datos de entrada

### Recomendaciones de Seguridad
1. **Cambiar credenciales por defecto** inmediatamente
2. **Usar HTTPS** en producción
3. **Configurar backup** regular de la base de datos
4. **Actualizar** PHP y MySQL regularmente
5. **Limitar acceso** a la carpeta `/admin/` por IP si es posible

## 🐛 Solución de Problemas

### Error de Conexión a Base de Datos
```php
// Verificar en admin/config/database.php
private $host = 'localhost';
private $db_name = 'municipalidad_admin';
private $username = 'root';
private $password = '';
```

### Error de Permisos de Archivos
```bash
# En la carpeta del proyecto
chmod 755 admin/uploads/
```

### Error 404 en URLs
- Verificar que Apache esté ejecutándose
- Confirmar que los archivos están en `htdocs/perueskey/`

## 📞 Soporte

Para soporte técnico o consultas:
- **Email:** 1506655@senati.pe
- **Teléfono:** +51 912 558 038

## 📄 Licencia

© 2025 Municipalidad Provincial de Lambayeque. Todos los derechos reservados.

---

**¡Sistema listo para usar!** 🎉

Recuerda cambiar las credenciales por defecto y configurar el sistema según tus necesidades específicas.
