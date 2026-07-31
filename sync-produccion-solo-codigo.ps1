# Copia codigo + SQL a produccion/ — NO mezcla usuario/clave de BD
# Ejecutar: powershell -ExecutionPolicy Bypass -File c:\xampp\htdocs\ictus\sync-produccion-solo-codigo.ps1
#
# SI se copian: PHP, CSS, JS, assets, clinic29_patch_*.sql, etc.
# NO se copian desde XAMPP: includes/cms-config.php, plataforma-ictus/.env
#   (se conservan los de produccion/ con usuario/clave del hosting)

$ErrorActionPreference = 'Stop'
$root = $PSScriptRoot
$dest = Join-Path $root 'produccion'

if (-not (Test-Path $dest)) {
    throw "No existe carpeta produccion/. Ejecuta primero build-produccion.ps1 una vez."
}

$preserveCms = Join-Path $dest 'includes\cms-config.php'
$preserveEnv = Join-Path $dest 'plataforma-ictus\.env'
if (-not (Test-Path $preserveCms)) {
    Write-Warning "Falta produccion/includes/cms-config.php — no se sobrescribira desde desarrollo."
}
if (-not (Test-Path $preserveEnv)) {
    Write-Warning "Falta produccion/plataforma-ictus/.env — no se sobrescribira desde desarrollo."
}

$tmp = Join-Path $env:TEMP ('ictus-prod-cfg-' + [guid]::NewGuid().ToString('n'))
New-Item -ItemType Directory -Path $tmp | Out-Null
if (Test-Path $preserveCms) { Copy-Item $preserveCms (Join-Path $tmp 'cms-config.php') -Force }
if (Test-Path $preserveEnv) { Copy-Item $preserveEnv (Join-Path $tmp '.env') -Force }

Write-Host "Sincronizando codigo y SQL (solo excluye cms-config.php y .env de credenciales)..."

robocopy $root $dest /E /R:1 /W:1 `
    /XD produccion .git node_modules `
    /XF cms-config.php .env `
    /NFL /NDL /NJH /NJS /nc /ns /np
if ($LASTEXITCODE -ge 8) { throw "robocopy fallo con codigo $LASTEXITCODE" }

if (Test-Path (Join-Path $tmp 'cms-config.php')) {
    Copy-Item (Join-Path $tmp 'cms-config.php') $preserveCms -Force
    Write-Host "OK conservado: includes/cms-config.php (usuario/clave HOSTING)"
}
if (Test-Path (Join-Path $tmp '.env')) {
    Copy-Item (Join-Path $tmp '.env') $preserveEnv -Force
    Write-Host "OK conservado: plataforma-ictus/.env (usuario/clave HOSTING)"
}

Remove-Item $tmp -Recurse -Force -ErrorAction SilentlyContinue

@'
================================================================================
sync-produccion-solo-codigo.ps1
================================================================================
Copia a produccion/ todo el sitio para subir al hosting, INCLUIDOS los .sql:

  clinic29_patch_*.sql  → ejecutar en phpMyAdmin (BD clinic29_plataforma_ictus)
  clinic29_plataforma_ictus.sql, clinic29_patch_production_datos.sql, etc.

Lo UNICO que NO se mezcla son las CREDENCIALES de conexion:

  produccion/includes/cms-config.php     (sitio publico PHP)
  produccion/plataforma-ictus/.env       (Laravel admin)

Desarrollo (XAMPP) sigue con root / plataforma_ictus en la carpeta ictus/ raiz.

Sube al servidor el CONTENIDO de produccion/ (no la carpeta "produccion" anidada).
================================================================================
'@ | Set-Content -Path (Join-Path $dest 'SYNC-SOLO-CODIGO.txt') -Encoding UTF8

Write-Host ""
Write-Host "Listo: $dest"
Write-Host "SQL patches copiados. Credenciales BD del hosting intactas."
