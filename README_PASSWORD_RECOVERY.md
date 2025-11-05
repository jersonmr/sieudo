# Sistema de Recuperación de Contraseña con Preguntas de Seguridad

## Características Implementadas

### E2.- Recuperación de Contraseña

Este sistema implementa un mecanismo completo de recuperación de contraseña mediante preguntas de seguridad, sin necesidad de servidor de email.

## Flujo de Recuperación de Contraseña

### 1. Ingreso de Cédula de Identidad
- El usuario accede desde la vista de login pulsando "¿Olvidó su contraseña?"
- Se solicita el número de Cédula de Identidad
- Se requiere completar el captcha de Google reCAPTCHA
- Si la cédula no existe, se muestra un mensaje de error
- Si el usuario ha alcanzado 5 intentos fallidos, se muestra pantalla de bloqueo

### 2. Preguntas de Seguridad
- Se muestran las 2 preguntas de seguridad configuradas durante el registro
- Se muestra un contador de intentos (X de 5)
- Las respuestas no distinguen entre mayúsculas y minúsculas
- Los intentos fallidos incrementan el contador `intento_recuperar` en la tabla `users`
- Al llegar a 5 intentos, la cuenta queda bloqueada para recuperación

### 3. Nueva Contraseña
- Si las respuestas son correctas, se permite establecer una nueva contraseña
- La contraseña debe tener al menos 8 caracteres
- Se requiere confirmación de la contraseña
- Al actualizar exitosamente, se reinicia el contador de intentos a 0

## Estructura de Base de Datos

### Tabla `users`
- `id`: Identificador único
- `name`: Nombre completo
- `cedula`: Cédula de identidad (único)
- `email`: Correo electrónico (único)
- `password`: Contraseña hasheada
- `intento_recuperar`: Contador de intentos de recuperación (default: 0)
- `timestamps`: Fechas de creación y actualización

### Tabla `preguntas`
- `id`: Identificador único
- `pregunta`: Texto de la pregunta de seguridad
- `timestamps`: Fechas de creación y actualización

### Tabla `respuestas`
- `id`: Identificador único
- `user_id`: Relación con usuario (foreign key)
- `pregunta_id`: Relación con pregunta (foreign key)
- `respuesta`: Respuesta del usuario (almacenada en minúsculas)
- `timestamps`: Fechas de creación y actualización

## Configuración

### 1. Base de Datos
```bash
# Ejecutar migraciones
php artisan migrate

# Ejecutar seeder de preguntas
php artisan db:seed --class=PreguntasSeeder
```

### 2. Configurar reCAPTCHA
Editar el archivo `.env` y agregar las claves de Google reCAPTCHA:

```env
RECAPTCHA_SITE_KEY=tu_clave_de_sitio_aqui
RECAPTCHA_SECRET_KEY=tu_clave_secreta_aqui
```

Para obtener las claves de reCAPTCHA:
1. Visitar https://www.google.com/recaptcha/admin
2. Registrar un nuevo sitio
3. Copiar las claves generadas

### 3. Configurar Base de Datos PostgreSQL
El proyecto está configurado para usar PostgreSQL. Verificar la configuración en `.env`:

```env
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=sieudo
DB_USERNAME=postgres
DB_PASSWORD=
```

## Rutas Implementadas

### Autenticación
- `GET /login` - Formulario de login
- `POST /login` - Procesar login
- `GET /register` - Formulario de registro
- `POST /register` - Procesar registro
- `POST /logout` - Cerrar sesión

### Recuperación de Contraseña
- `GET /password/recovery` - Formulario para ingresar cédula
- `POST /password/recovery/verify-cedula` - Verificar cédula y mostrar preguntas
- `POST /password/recovery/verify-questions` - Verificar respuestas
- `POST /password/recovery/update` - Actualizar contraseña

### Dashboard
- `GET /dashboard` - Panel de control (requiere autenticación)

## Vistas Implementadas

### Autenticación
- `resources/views/auth/login.blade.php` - Login con reCAPTCHA
- `resources/views/auth/register.blade.php` - Registro con preguntas de seguridad

### Recuperación de Contraseña
- `resources/views/auth/password-recovery/cedula.blade.php` - Ingreso de cédula
- `resources/views/auth/password-recovery/security-questions.blade.php` - Preguntas de seguridad
- `resources/views/auth/password-recovery/new-password.blade.php` - Nueva contraseña
- `resources/views/auth/password-recovery/error.blade.php` - Mensajes de error
- `resources/views/auth/password-recovery/blocked.blade.php` - Cuenta bloqueada
- `resources/views/auth/password-recovery/success.blade.php` - Contraseña actualizada

### Otras
- `resources/views/dashboard.blade.php` - Panel de control
- `resources/views/layouts/app.blade.php` - Layout base con Bootstrap 5

## Controladores

### LoginController
- Autenticación con cédula y contraseña
- Validación de reCAPTCHA
- Gestión de sesiones

### RegisterController
- Registro de nuevos usuarios
- Selección de 2 preguntas de seguridad diferentes
- Almacenamiento de respuestas en minúsculas

### PasswordRecoveryController
- Verificación de cédula con reCAPTCHA
- Validación de respuestas de seguridad
- Control de intentos (máximo 5)
- Actualización de contraseña
- Reinicio de contador de intentos

## Seguridad

### Medidas Implementadas
1. **reCAPTCHA**: Protección contra bots en login y recuperación
2. **Hash de contraseñas**: Bcrypt con 12 rounds
3. **Respuestas normalizadas**: Almacenadas en minúsculas para evitar problemas de case-sensitive
4. **Límite de intentos**: Máximo 5 intentos de recuperación
5. **Sesiones seguras**: Regeneración de sesiones después de login
6. **CSRF Protection**: Tokens CSRF en todos los formularios
7. **Validación de datos**: Validación robusta en servidor

## Uso del Sistema

### Registro de Usuario
1. Ir a `/register`
2. Completar datos personales (nombre, cédula, email)
3. Establecer contraseña (mínimo 8 caracteres)
4. Seleccionar 2 preguntas de seguridad diferentes
5. Responder las preguntas seleccionadas

### Login
1. Ir a `/login`
2. Ingresar cédula y contraseña
3. Completar reCAPTCHA
4. Click en "Iniciar Sesión"

### Recuperación de Contraseña
1. Desde login, click en "¿Olvidó su contraseña?"
2. Ingresar número de cédula
3. Completar reCAPTCHA
4. Responder las 2 preguntas de seguridad
5. Si las respuestas son correctas, establecer nueva contraseña
6. Confirmar la nueva contraseña
7. Iniciar sesión con la nueva contraseña

### Desbloqueo de Cuenta
Si un usuario alcanza 5 intentos fallidos:
- El usuario verá un mensaje de bloqueo
- Debe contactar al administrador del sistema
- El administrador puede resetear el contador ejecutando:
```sql
UPDATE users SET intento_recuperar = 0 WHERE cedula = 'CEDULA_DEL_USUARIO';
```

## Tecnologías Utilizadas

- **Laravel 12**: Framework PHP
- **PostgreSQL**: Base de datos
- **Bootstrap 5**: Framework CSS
- **Google reCAPTCHA v2**: Protección contra bots
- **Blade**: Motor de plantillas

## Preguntas de Seguridad Disponibles

1. ¿Cuál es el nombre de tu primera mascota?
2. ¿En qué ciudad naciste?
3. ¿Cuál es el nombre de tu mejor amigo de la infancia?
4. ¿Cuál es tu comida favorita?
5. ¿Cuál es el nombre de tu madre?
6. ¿Cuál es el nombre de tu padre?
7. ¿Cuál fue el nombre de tu primera escuela?
8. ¿Cuál es tu color favorito?
9. ¿Cuál es el nombre de tu película favorita?
10. ¿Cuál es tu libro favorito?

## Comandos Útiles

```bash
# Limpiar caches
php artisan config:clear
php artisan cache:clear
php artisan route:clear
php artisan view:clear

# Ver rutas
php artisan route:list

# Ejecutar migraciones
php artisan migrate

# Ejecutar seeders
php artisan db:seed --class=PreguntasSeeder

# Crear usuario de prueba (desde tinker)
php artisan tinker
>>> $user = User::create(['name' => 'Test User', 'cedula' => '12345678', 'email' => 'test@example.com', 'password' => Hash::make('password123'), 'intento_recuperar' => 0]);
>>> Respuesta::create(['user_id' => $user->id, 'pregunta_id' => 1, 'respuesta' => 'firulais']);
>>> Respuesta::create(['user_id' => $user->id, 'pregunta_id' => 2, 'respuesta' => 'caracas']);
```

## Notas Importantes

1. Las respuestas a las preguntas de seguridad se guardan en minúsculas para evitar problemas de case-sensitive
2. El contador de intentos se reinicia automáticamente cuando el usuario establece exitosamente una nueva contraseña
3. El sistema usa sesiones para mantener el estado durante el proceso de recuperación
4. Las claves de reCAPTCHA deben ser configuradas antes de usar el sistema en producción
5. Se recomienda usar HTTPS en producción para proteger las credenciales

## Autor

Sistema desarrollado con Laravel 12 para gestión de egresados con recuperación de contraseña mediante preguntas de seguridad.
