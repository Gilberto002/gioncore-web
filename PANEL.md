# Panel privado en Hostinger

Usa la aplicación Laravel con public como raíz web. La portada de emergencia sin Laravel no sirve /admin. Conserva la configuración privada, la APP_KEY y la base de datos entre despliegues. Usa HTTPS, APP_DEBUG=false, APP_ENV=production, SESSION_SECURE_COOKIE=true y APP_URL=https://gioncore.com. Verifica que los servicios de sesión y caché estén disponibles.

En la terminal de Hostinger, desde la raíz de Laravel, revisa la base de producción y las migraciones pendientes, respáldala y ejecuta:

```sh
php artisan migrate:status
php artisan migrate --force
php artisan gioncore:admin correo@dominio.com
```

Sustituye el correo por el del titular. El comando solicita una contraseña sin mostrarla. También permite renovarla. No hay credenciales predeterminadas.

Configura en el entorno privado de Hostinger las URL de las bases de datos con usuarios de solo lectura, acceso restringido y transporte cifrado. Nunca las guardes en Git.

- NOM35_DB_URL consulta subscriptions, companies y plans.
- ASISTENCIA_DB_URL necesita PDO PostgreSQL y consulta subscriptions, tenants y plans.
- MUNICIPAL_DB_URL consulta municipal_requests y municipal_notices. Omite solicitudes de demostración y ejemplo.

Usa el formato mysql://usuario:clave@host:3306/base o postgresql://usuario:clave@host:5432/base con credenciales codificadas para URL. Actualiza la caché de configuración al cambiar el entorno. Comprueba /admin sin sesión y después con el titular. Verifica los enlaces de los proyectos y completa el de Ventanilla municipal. Las fichas del directorio son independientes de las conexiones. Editarlas no cambia cobros ni contenido de otras aplicaciones.
