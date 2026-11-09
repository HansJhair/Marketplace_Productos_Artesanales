# Marketplace de Productos Artesanales

Plataforma web de comercio electrónico orientada a la
promoción y comercialización de productos artesanales.

## Tecnologías

- Laravel 12
- PHP 8.3
- MySQL 8
- Blade
- HTML
- CSS
- JavaScript

## Tipos de usuario

- Administrador
- Artesano
- Comprador

## Funcionalidades del Hito 1

- Registro e inicio de sesión
- Cierre de sesión
- Panel diferenciado por roles
- Navegación según tipo de usuario
- Formularios y tablas de ejemplo
- Protección de rutas mediante middleware
- Diseño visual del marketplace

## Instalación

1. Clonar el repositorio.
2. Ejecutar composer install.
3. Copiar .env.example como .env.
4. Configurar la conexión a MySQL.
5. Ejecutar php artisan key:generate.
6. Ejecutar php artisan migrate.
7. Ejecutar php artisan db:seed --class=UsuarioSeeder.
8. Ejecutar npm install.
9. Ejecutar npm run build.
10. Ejecutar php artisan serve.

## Usuarios de prueba

| Rol | Correo | Contraseña |
|---|---|---|
| Administrador | admin@marketplace.com | 12345678 |
| Artesano | artesano@marketplace.com | 12345678 |
| Comprador | comprador@marketplace.com | 12345678 |

## Autor

Hans Jhair