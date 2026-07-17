# Sistema de Login Bancolombia

Este es un sistema de login clonado de Bancolombia Sucursal Virtual Personas, recreado con la misma estructura y funcionalidad.

## Estructura de Archivos

```
bcbia/
├── login.php                 # Página de login principal
├── panel.php                 # Panel de administración
├── esperando.php             # Página de espera
├── estado.php                # Consulta estado de usuario
├── status.php                # Ping de actividad
├── updateAction.php          # Actualizar estado de usuario
├── autorizador.php           # Sistema de autorización
├── bcbia_token.php           # Validación de token
├── bcbia_final.php           # Redirección final
├── bcbia_error.php           # Página de error
├── config.php                # Configuración del sistema
├── inicializar_db.php        # Inicializar base de datos
├── autorizados.json          # Lista de IPs autorizadas
├── solicitudes.json          # Lista de solicitudes pendientes
└── usuarios.db               # Base de datos SQLite
```

## Funcionalidades

1. **Login.php**: Página de acceso donde el usuario ingresa su nombre
2. **Autorizador.php**: Sistema de autorización con usuario y contraseña
3. **Panel.php**: Panel de administración para ver usuarios capturados
4. **Esperando.php**: Página de espera mientras se procesa la solicitud
5. **Token.php**: Validación de token de 6 dígitos
6. **Base de datos**: Almacena usuarios, claves, tokens y estados

## Instalación

1. Clonar o descargar los archivos en la carpeta `bcbia/`
2. Ejecutar `inicializar_db.php` para crear la base de datos
3. Acceder a `login.php` desde el navegador

## Acceso al Panel

- **Usuario**: `coste`
- **Contraseña**: `elmaspro`

## Flujo del Sistema

1. Usuario accede a `login.php`
2. Ingresa su nombre y queda en espera
3. Administrador autoriza la IP desde `autorizador.php`
4. Usuario es redirigido a `panel.php`
5. Usuario ingresa credenciales bancarias
6. Sistema solicita token de verificación
7. Usuario ingresa token de 6 dígitos
8. Redirección final a Google

## Tecnologías

- PHP 7.4+
- SQLite
- JavaScript vanilla
- HTML5/CSS3

## Notas

- La base de datos se crea automáticamente al ejecutar el sistema
- Los archivos JSON almacenan solicitudes y IPs autorizadas
- El sistema incluye protección por IP (máximo 5 intentos por hora)