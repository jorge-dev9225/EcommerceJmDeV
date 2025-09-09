# 🛒 CLP1 – E-commerce en Laravel

Proyecto desarrollado con **Laravel 12**, como práctica de programación backend.  
Se trata de un sistema de **tienda online** con gestión de usuarios, pedidos, roles y pasarela de pagos integrada con **Mercado Pago**.

---

## ✨ Características principales
- 🔐 **Autenticación de usuarios** con Laravel Auth.
- 👤 **Roles y permisos** implementados con [spatie/laravel-permission](https://spatie.be/docs/laravel-permission).
- 🛍️ **Carrito de compras** con persistencia en sesión.
- 📦 **Gestión de productos** (CRUD completo).
- 📑 **Pedidos** vinculados a usuarios logueados.
- 💳 **Pasarela de pagos Mercado Pago Checkout Pro** con redirección automática al carrito tras el pago.
- 🖥️ **Panel de administración** con menú lateral (basado en AdminLTE).
- 📱 **Frontend responsivo** con Bootstrap 5.

---

## 🚀 Instalación y configuración

### 1. Clonar el repositorio
```bash
git clone https://github.com/jorge-dev9225/ecommerce-laravel.git
cd ecommerce-laravel

## Instalar dependencias
composer install
npm install && npm run build

## Configurar el archivo .env
cp .env.example .env

APP_NAME=Ecommerce
APP_ENV=local
APP_KEY=
APP_DEBUG=true
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=clp1
DB_USERNAME=root
DB_PASSWORD=

MP_PUBLIC_KEY=   # tu public key de Mercado Pago
MP_ACCESS_TOKEN= # tu access token de Mercado Pago

## Generar la APP_KEY
Generar la APP_KEY

## Migrar y seedear la base de datos
php artisan migrate --seed

## Levantar el servidor
Levantar el servidor

## ngrok
ngrok

## Usuarios por defecto (seeder)

Administrador
Email: admin@demo.com
Password: password

Usuario
Email: user@demo.com
Password: password

## Seguridad

.env nunca se sube al repositorio.
Existe .env.example con placeholders para configuración.
Se recomienda en producción:
APP_ENV=production
APP_DEBUG=false
SESSION_SECURE_COOKIE=true

## Próximas mejoras

Webhook de Mercado Pago para validar pagos automáticamente.
Historial de pagos y facturación.
Notificaciones por correo electrónico.

## Licencia
Proyecto de práctica creado por Jorge Ulloa Montero.
Uso libre con fines educativos.