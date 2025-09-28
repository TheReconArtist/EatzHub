<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## EatzHub - Plataforma de Delivery de Comida

## Configuración del Sistema de Notificaciones en Tiempo Real

El sistema de notificaciones en tiempo real de EatzHub está diseñado para mantener informados a todos los usuarios de la plataforma sobre eventos importantes como nuevos pedidos, cambios de estado, etc.

### Requisitos

- Laravel 10+
- Base de datos MySQL/MariaDB
- Cuenta de Pusher (https://pusher.com)
- PHP 8.1+

### Configuración

1. Asegúrate de tener las credenciales de Pusher configuradas en tu archivo `.env`:

```
BROADCAST_DRIVER=pusher
PUSHER_APP_ID=tu_app_id
PUSHER_APP_KEY=tu_app_key
PUSHER_APP_SECRET=tu_app_secret
PUSHER_APP_CLUSTER=sa1
```

2. Configura la conexión de cola en el archivo `.env`:

```
QUEUE_CONNECTION=database
```

3. Ejecuta las migraciones para crear las tablas necesarias:

```
php artisan migrate
```

4. Asegúrate de que el directorio de sonidos tenga los permisos correctos:

```
chmod -R 777 public/sounds
```

5. Inicia el procesador de cola en segundo plano:

```
php artisan queue:auto-process --daemon
```

O configura un programador de tareas para que se ejecute cada minuto:

```
* * * * * cd /ruta/a/tu/proyecto && php artisan queue:auto-process
```

### Comandos de Prueba

- Probar notificaciones generales:
```
php artisan test:notification "Mensaje de prueba"
```

- Probar notificaciones de pedido:
```
php artisan test:order-notification [id_pedido]
```

### Solución de Problemas

Si las notificaciones no aparecen:

1. Comprueba que el procesador de cola esté en ejecución
2. Verifica las credenciales de Pusher
3. Limpia la caché de la aplicación: `php artisan optimize:clear`
4. Reinicia la cola: `php artisan queue:restart`

Para más información, consulta la documentación de Laravel sobre broadcasting:
https://laravel.com/docs/10.x/broadcasting

## EatzHub - Sistema de Gestión de Restaurantes

EatzHub es una plataforma de gestión de restaurantes que permite administrar pedidos, menús, y conectar restaurantes con clientes.

### Instalación y configuración

1. Clonar el repositorio
2. Instalar dependencias con Composer: `composer install`
3. Configurar el archivo `.env`
4. Ejecutar migraciones: `php artisan migrate`
5. Ejecutar seeders básicos: `php artisan db:seed`
6. Generar llave de la aplicación: `php artisan key:generate`
7. Enlazar el almacenamiento: `php artisan storage:link`

### Seeders de datos de ejemplo

Para crear restaurantes de ejemplo adicionales, puedes utilizar el siguiente comando:

```bash
php artisan seed:restaurants
```

Este comando creará:
- 12 nuevos restaurantes con información detallada
- Usuarios asociados a cada restaurante
- Imágenes de ejemplo para todos los restaurantes

### Usuarios de prueba

El sistema viene con los siguientes usuarios predefinidos:

- **Administrador**: admin@example.com / password123
- **Cliente**: customer@example.com / password123
- **Restaurante**: restaurant@example.com / password123
- **Vendedor**: seller@example.com / password123

## Acerca de Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework.

You may also try the [Laravel Bootcamp](https://bootcamp.laravel.com), where you will be guided through building a modern Laravel application from scratch.

If you don't feel like reading, [Laracasts](https://laracasts.com) can help. Laracasts contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

## Laravel Sponsors

We would like to extend our thanks to the following sponsors for funding Laravel development. If you are interested in becoming a sponsor, please visit the [Laravel Partners program](https://partners.laravel.com).

### Premium Partners

- **[Vehikl](https://vehikl.com)**
- **[Tighten Co.](https://tighten.co)**
- **[Kirschbaum Development Group](https://kirschbaumdevelopment.com)**
- **[64 Robots](https://64robots.com)**
- **[Curotec](https://www.curotec.com/services/technologies/laravel)**
- **[DevSquad](https://devsquad.com/hire-laravel-developers)**
- **[Redberry](https://redberry.international/laravel-development)**
- **[Active Logic](https://activelogic.com)**

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
