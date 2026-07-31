# Clínica Ichtus — Producción

Paquete listo para subir al hosting (`clinicaichtus.cl` / `/ictus/`).

## Contenido

- Sitio público PHP (`index.php`, `includes/`, `css/`, `js/`, `assets/`)
- Admin Laravel (`plataforma-ictus/`)
- Parches SQL (`clinic29_patch_*.sql`)

## Instalación

1. Copiar `includes/cms-config.example.php` → `includes/cms-config.php` (credenciales MySQL).
2. Copiar `plataforma-ictus/.env.example` → `plataforma-ictus/.env` y generar `APP_KEY` con `php artisan key:generate`.
3. En el hosting: `composer install --no-dev` dentro de `plataforma-ictus/`.
4. Ejecutar parches SQL en phpMyAdmin (ver `SQL-PATCHES-LEEME.txt`).

## Rama

`agenterd` — despliegue producción Clínica Ichtus.
