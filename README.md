# Filmnanda

Aplicación web en Laravel para gestionar reservas, desarrollada en equipo de 3 para la UPEMOR (ene.–abr. 2026).

<!-- Agrega una captura de la pantalla de reservas -->

## Qué hace

- CRUD de reservas con vistas Blade.
- Registro e inicio de sesión mediante una API con autenticación por tokens.
- Rutas protegidas con middleware.
- Endpoints probados con Postman.

## Tecnologías

Laravel · PHP · Blade · MySQL

## Cómo ejecutarlo

```bash
git clone https://github.com/rpdo231339/Filmnanda.git
cd Filmnanda
composer install
npm install && npm run build
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan serve
```

## Autores

Daniel Reyes Pintor y equipo · UPEMOR
