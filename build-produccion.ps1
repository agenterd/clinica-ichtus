# Copia completa del sitio con config de produccion → carpeta produccion/
# Ejecutar: powershell -ExecutionPolicy Bypass -File c:\xampp\htdocs\ictus\build-produccion.ps1

$ErrorActionPreference = 'Stop'
$root = $PSScriptRoot
$dest = Join-Path $root 'produccion'
$staging = Join-Path $env:TEMP ('ictus-prod-staging-' + [guid]::NewGuid().ToString('n'))

Write-Host "Origen:  $root"
Write-Host "Staging: $staging"
Write-Host "Destino: $dest"

# Conservar configuración de BD de produccion (no usar includes/cms-config.php de desarrollo)
$preserveCms = Join-Path $dest 'includes\cms-config.php'
$preserveEnv = Join-Path $dest 'plataforma-ictus\.env'
$preserveTmp = Join-Path $env:TEMP ('ictus-prod-preserve-' + [guid]::NewGuid().ToString('n'))
$hasPreserve = $false
if (Test-Path $preserveCms) {
    New-Item -ItemType Directory -Path $preserveTmp -Force | Out-Null
    Copy-Item $preserveCms (Join-Path $preserveTmp 'cms-config.php') -Force
    $hasPreserve = $true
    Write-Host "Preservando: includes/cms-config.php de produccion"
}
if (Test-Path $preserveEnv) {
    if (-not (Test-Path $preserveTmp)) {
        New-Item -ItemType Directory -Path $preserveTmp -Force | Out-Null
    }
    Copy-Item $preserveEnv (Join-Path $preserveTmp '.env') -Force
    $hasPreserve = $true
    Write-Host "Preservando: plataforma-ictus/.env de produccion"
}

New-Item -ItemType Directory -Path $staging | Out-Null

robocopy $root $staging /E /R:1 /W:1 /XD produccion .git node_modules /XF *.log /NFL /NDL /NJH /NJS /nc /ns /np
if ($LASTEXITCODE -ge 8) { throw "robocopy fallo con codigo $LASTEXITCODE" }

$bc = Join-Path $staging 'plataforma-ictus\bootstrap\cache'
if (Test-Path $bc) {
    Get-ChildItem $bc -File -Filter '*.php' -ErrorAction SilentlyContinue | Remove-Item -Force
}
$logs = Join-Path $staging 'plataforma-ictus\storage\logs'
if (Test-Path $logs) {
    Get-ChildItem $logs -File -Filter '*.log' -ErrorAction SilentlyContinue | Remove-Item -Force
}

$cmsConfig = Join-Path $staging 'includes\cms-config.php'
$envPath = Join-Path $staging 'plataforma-ictus\.env'

if ($hasPreserve -and (Test-Path (Join-Path $preserveTmp 'cms-config.php'))) {
    Copy-Item (Join-Path $preserveTmp 'cms-config.php') $cmsConfig -Force
} else {
@'
<?php
/**
 * PRODUCCION - hosting.cl / clinicaichtus.cl (MySQL del mismo servidor = localhost)
 * Primera generacion: edita usuario/clave segun cPanel y vuelve a ejecutar build (se conservara).
 */
return [
    'db_host' => 'localhost',
    'db_port' => 3306,
    'db_name' => 'clinic29_plataforma_ictus',
    'db_user' => 'clinic29_user_plataforma_ictus',
    'db_pass' => ';2Cm8cDmpb[aZ0cK',
    'charset' => 'utf8mb4',
];
'@ | Set-Content -Path $cmsConfig -Encoding UTF8
}

if ($hasPreserve -and (Test-Path (Join-Path $preserveTmp '.env'))) {
    Copy-Item (Join-Path $preserveTmp '.env') $envPath -Force
} else {
@'
APP_NAME="Plataforma Ichtus"
APP_ENV=production
APP_KEY=base64:YszapTydcJwsNtqGxOSZFVm7/cyCvxZpYdeOCyfDjNo=
APP_DEBUG=false
APP_URL=https://clinicaichtus.cl/plataforma-ictus/public

APP_LOCALE=es
APP_FALLBACK_LOCALE=es
APP_FAKER_LOCALE=es_CL

APP_MAINTENANCE_DRIVER=file

BCRYPT_ROUNDS=12

LOG_CHANNEL=stack
LOG_STACK=single
LOG_DEPRECATIONS_CHANNEL=null
LOG_LEVEL=error

DB_CONNECTION=mysql
DB_HOST=localhost
DB_PORT=3306
DB_DATABASE=clinic29_plataforma_ictus
DB_USERNAME=clinic29_user_plataforma_ictus
DB_PASSWORD=";2Cm8cDmpb[aZ0cK"

SESSION_DRIVER=database
SESSION_LIFETIME=120
SESSION_EXPIRE_ON_CLOSE=true
SESSION_ENCRYPT=false
SESSION_PATH=/
SESSION_DOMAIN=null

BROADCAST_CONNECTION=log
FILESYSTEM_DISK=local
QUEUE_CONNECTION=sync

CACHE_STORE=file

MAIL_MAILER=log
MAIL_FROM_ADDRESS="contacto@clinicaichtus.cl"
MAIL_FROM_NAME="${APP_NAME}"

VITE_APP_NAME="${APP_NAME}"
'@ | Set-Content -Path $envPath -Encoding UTF8
}

@'
DirectoryIndex index.php index.html

AddDefaultCharset UTF-8

Options -Indexes

<IfModule mod_rewrite.c>
RewriteEngine On
RewriteBase /

RewriteRule ^ictus/?(.*)$ /$1 [R=301,L]

RewriteCond %{REQUEST_METHOD} !POST
RewriteRule ^login/?$ /plataforma-ictus/public/login [R=301,L]

RewriteCond %{REQUEST_METHOD} !POST
RewriteRule ^admin/?(.*)$ /plataforma-ictus/public/admin/$1 [R=301,L]

RewriteRule ^plataforma-ictus(?:/|$) - [L]
RewriteRule ^flow(?:/|$) - [L]

RewriteRule ^index\.html$ /index.php [R=301,L]

RewriteCond %{REQUEST_FILENAME} !-d
RewriteCond %{REQUEST_FILENAME} !-f
RewriteCond %{REQUEST_FILENAME}.php -f
RewriteRule ^(.+)\.html$ $1.php [R=301,L]
</IfModule>
'@ | Set-Content -Path (Join-Path $staging '.htaccess') -Encoding ASCII

$diagSrc = Join-Path $root 'produccion\diagnostico-ictus.php'
if (-not (Test-Path $diagSrc)) {
    $diagSrc = Join-Path $root 'produccion\diagnostico-ictus.php'
}
# Write diagnostico if missing in staging
$diagDest = Join-Path $staging 'diagnostico-ictus.php'
if (-not (Test-Path $diagDest)) {
    @'
<?php
header('Content-Type: text/plain; charset=utf-8');
echo "=== Diagnostico Clínica Ichtus (PRODUCCION) ===\n\n";
echo 'PHP: '.PHP_VERSION."\n";
echo 'Carpeta: '.__DIR__."\n\n";
foreach ([
    'index.php' => 'Home',
    'includes/cms-config.php' => 'BD sitio publico',
    'plataforma-ictus/.env' => 'Laravel',
    'plataforma-ictus/vendor/autoload.php' => 'Composer vendor',
    '.htaccess' => 'Apache',
] as $path => $label) {
    echo (is_file(__DIR__.'/'.$path) ? '[OK] ' : '[FALTA] ').$path.' — '.$label."\n";
}
'@ | Set-Content -Path $diagDest -Encoding UTF8
}

$sqlSrc = Join-Path $root 'clinic29_plataforma_ictus.sql'
if (Test-Path $sqlSrc) {
    Copy-Item $sqlSrc (Join-Path $staging 'clinic29_plataforma_ictus.sql') -Force
}
$patchSrc = Join-Path $root 'clinic29_patch_production_datos.sql'
if (Test-Path $patchSrc) {
    Copy-Item $patchSrc (Join-Path $staging 'clinic29_patch_production_datos.sql') -Force
}

@'
================================================================================
COPIA COMPLETA PARA HOSTING - clinicaichtus.cl
================================================================================
Generada con build-produccion.ps1. Todo en esta carpeta ya va en modo PRODUCCION.

COMO SUBIR (FileZilla / Administrador de archivos)
--------------------------------------------------
1) cPanel → Dominios → anota el "Directorio del documento" (ej. public_html).
2) Sube TODO el CONTENIDO de esta carpeta produccion/ a esa ruta:
      index.php, includes/, assets/, plataforma-ictus/, .htaccess, etc.
   NO subas la carpeta "produccion" como subcarpeta (evita .../public_html/produccion/index.php).

3) Base de datos PRODUCCION (phpMyAdmin, clinic29_plataforma_ictus):
   - Ver IMPORTAR-BD-PRODUCCION.txt en esta carpeta.
   - Patch (sitio ya en linea): clinic29_patch_production_datos.sql
   - Desde cero: clinic29_plataforma_ictus.sql

4) Permisos 755 o 775:
      plataforma-ictus/storage/
      plataforma-ictus/bootstrap/cache/
      assets/img/uploads/

5) PHP 8.2 en el dominio. Prueba:
      https://clinicaichtus.cl/diagnostico-ictus.php
      https://clinicaichtus.cl/
      https://clinicaichtus.cl/login

6) Borra diagnostico-ictus.php del servidor cuando funcione.

REGENERAR esta carpeta en tu PC:
   powershell -ExecutionPolicy Bypass -File c:\xampp\htdocs\ictus\build-produccion.ps1

Para actualizar SOLO codigo (recomendado dia a dia, sin mezclar BD):
   powershell -ExecutionPolicy Bypass -File c:\xampp\htdocs\ictus\sync-produccion-solo-codigo.ps1

Al regenerar, se CONSERVAN includes/cms-config.php y plataforma-ictus/.env
que ya existan en produccion/ (no se copia la BD de desarrollo con root).

La copia de desarrollo sigue en c:\xampp\htdocs\ictus\ (sin tocar).
================================================================================
'@ | Set-Content -Path (Join-Path $staging 'LEEME-SUBIR-A-HOSTING.txt') -Encoding UTF8

@'
*
!.gitignore
!LEEME-SUBIR-A-HOSTING.txt
'@ | Set-Content -Path (Join-Path $staging '.gitignore') -Encoding ASCII

if (Test-Path $dest) {
    Remove-Item $dest -Recurse -Force
}
New-Item -ItemType Directory -Path $dest | Out-Null
Get-ChildItem $staging -Force | ForEach-Object {
    Move-Item $_.FullName (Join-Path $dest $_.Name) -Force
}
Remove-Item $staging -Recurse -Force -ErrorAction SilentlyContinue
if (Test-Path $preserveTmp) {
    Remove-Item $preserveTmp -Recurse -Force -ErrorAction SilentlyContinue
}

Write-Host ""
Write-Host "OK - Copia completa en: $dest"
Write-Host "Lee LEEME-SUBIR-A-HOSTING.txt"
