# Plataforma Ichtus — CMS Laravel

Panel de administración estilo Abba Chile para gestionar el sitio de Clínica Ichtus.

## URLs

| Recurso | URL |
|---------|-----|
| **Admin (login)** | http://localhost/ictus/plataforma-ictus/public/login |
| **Atajo login (301)** | http://localhost/ictus/login → misma pantalla con estilos |
| **Panel admin** | http://localhost/ictus/plataforma-ictus/public/admin |
| **Producción (atajo)** | https://clinicaichtus.cl/login → `/plataforma-ictus/public/login` |
| **Sitio público PHP** | http://localhost/ictus/index.php |
| **Convenios PHP** | http://localhost/ictus/convenios.php |

## Credenciales iniciales

- **Email:** `contacto@clinicaichtus.cl`
- **Contraseña:** `Ichtus2026!`

> Tras importar el SQL, ejecuta `php artisan db:seed` para regenerar el admin con la contraseña correcta, o cambia la clave desde el panel.

## Instalación (XAMPP)

### 1. Base de datos

Importa en phpMyAdmin:

```
plataforma-ictus/database/plataforma_ictus.sql
```

O por consola:

```bash
c:\xampp\mysql\bin\mysql.exe -u root < c:\xampp\htdocs\ictus\plataforma-ictus\database\plataforma_ictus.sql
```

### 2. Configuración Laravel

El archivo `.env` ya apunta a:

```
DB_DATABASE=plataforma_ictus
DB_USERNAME=root
DB_PASSWORD=
APP_URL=http://localhost/ictus/plataforma-ictus/public
```

En producción (hosting.cl):

```
APP_ENV=production
APP_DEBUG=false
APP_URL=https://clinicaichtus.cl/plataforma-ictus/public
DB_HOST=localhost
DB_DATABASE=clinic29_plataforma_ictus
DB_USERNAME=clinic29_xxxx
DB_PASSWORD="tu_clave_con_comillas_si_tiene_#_o_espacios"
CACHE_STORE=file
SESSION_DRIVER=database
```

**Host MySQL:** usa `localhost` (no IP pública). Es el valor que muestra cPanel en “MySQL® Databases”.

**Error `Table '...cache' doesn't exist` al login:** en `.env` pon `CACHE_STORE=file`, o importa/ejecuta `database/patch_cache_tables.sql` en phpMyAdmin.

**Error `Connection refused` (2002):** MySQL apagado (XAMPP) o `.env` con host/puerto incorrecto en el servidor.

**No ejecutes `php artisan migrate` después de importar el SQL completo** si ya existen tablas (`users already exists`). Usa el dump o solo migraciones pendientes; el patch de cache marca migraciones ya aplicadas.

El `.htaccess` en la raíz del sitio redirige `/login` y `/admin` (solo GET) al panel en `plataforma-ictus/public/`, donde viven CSS, JS y Vite.

Si prefieres migraciones en lugar del SQL:

```bash
cd c:\xampp\htdocs\ictus\plataforma-ictus
c:\xampp\php\php.exe artisan migrate --force
c:\xampp\php\php.exe artisan db:seed --force
```

### 3. Permisos de subida

Las imágenes subidas desde el admin se guardan en:

```
ictus/assets/img/uploads/
ictus/assets/img/banners/
ictus/assets/img/convenios/
```

## ¿HTML o PHP para el sitio público?

**Recomendación: PHP** (`.php`) para el sitio público.

| Enfoque | Ventaja | Desventaja |
|---------|---------|------------|
| **PHP + includes** ✅ | Los cambios del admin se ven al instante al recargar | Hay que migrar cada `.html` a `.php` |
| HTML estático | Más simple al inicio | Hay que regenerar o editar a mano cada cambio |

### Arquitectura

```
ictus/
├── plataforma-ictus/     ← Laravel (solo admin + BD)
├── includes/
│   ├── cms.php           ← Puente PDO (lee la misma BD)
│   ├── cms-config.php    ← Credenciales MySQL
│   └── partials/         ← Topbar, nav, footer dinámicos
├── index.php             ← Home dinámico (nav, hero, about)
├── convenios.php         ← Convenios 100% dinámico
└── *.html                ← Páginas legacy (conviven durante migración)
```

El menú del admin permite **crear nuevas pestañas** apuntando a `mi-pagina.php`. Luego creas esa página PHP usando los partials.

## Módulos del admin

- **Configuración global** — email, teléfonos, horarios, redes, mapas
- **Menú / Pestañas** — crear, ordenar, submenús
- **Páginas** — SEO + secciones de contenido (estilo Abba)
- **Banners inicio** — carrusel hero
- **Profesionales** — roster completo
- **Testimonios**
- **Convenios** — logos carrusel/grilla
- **Banners convenios** — slider superior
- **Planes** — promociones + Flow plan ID

## Migrar una página HTML → PHP

1. Copia `contacto.html` → `contacto.php`
2. Al inicio: `require_once __DIR__.'/includes/cms.php'; $cms = cms();`
3. Reemplaza topbar/nav/footer por los partials en `includes/partials/`
4. En el admin, crea o edita la pestaña con URL `contacto.php`
5. Opcional: carga meta SEO desde `$cms->page('contacto')`

## Desarrollo

```bash
cd plataforma-ictus
c:\xampp\php\php.exe artisan serve
# Admin en http://127.0.0.1:8000/login
```
