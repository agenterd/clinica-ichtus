# Commits individuales con mensaje por archivo - rama agenterd
$ErrorActionPreference = 'Stop'
Set-Location $PSScriptRoot

function Get-FileCommitMessage {
    param([string]$Rel)
    $name = Split-Path $Rel -Leaf
    $dir = Split-Path $Rel -Parent
    if ($name -eq '.gitignore') { return 'Add .gitignore - Excluye credenciales, vendor, logs y cache' }
    if ($name -eq 'README.md') { return 'Add README.md - Documentacion del paquete de produccion' }
    if ($name -like 'cms-config.example.php') { return 'Add includes/cms-config.example.php - Plantilla BD sitio publico sin claves' }
    if ($name -eq '.env.example') { return 'Add plataforma-ictus/.env.example - Plantilla Laravel sin credenciales' }
    if ($name -like 'clinic29_patch_*.sql') { return "Add $Rel - Parche SQL para phpMyAdmin" }
    if ($name -like '*.sql') { return "Add $Rel - Script SQL base de datos" }
    if ($Rel -like 'css/*') { return "Add $Rel - Hoja de estilos sitio publico" }
    if ($Rel -like 'js/*') { return "Add $Rel - JavaScript sitio publico" }
    if ($Rel -like 'assets/*') { return "Add $Rel - Recurso estatico imagen o media" }
    if ($Rel -like 'includes/partials/*') { return "Add $Rel - Partial PHP reutilizable del sitio" }
    if ($Rel -like 'includes/*') { return "Add $Rel - Modulo PHP del CMS publico" }
    if ($name -like '*.php' -and $dir -eq '') { return "Add $Rel - Pagina publica del sitio" }
    if ($Rel -like 'plataforma-ictus/resources/views/components/admin/bot*') { return "Add $Rel - Componente bot asistente admin" }
    if ($Rel -like 'plataforma-ictus/resources/views/admin/bot/*') { return "Add $Rel - Vista CRUD ayuda del bot" }
    if ($Rel -like 'plataforma-ictus/resources/views/*') { return "Add $Rel - Vista Blade panel admin" }
    if ($Rel -like 'plataforma-ictus/app/Models/Bot.php') { return 'Add plataforma-ictus/app/Models/Bot.php - Modelo tabla bot FAQ asistente' }
    if ($Rel -like 'plataforma-ictus/app/Services/*') { return "Add $Rel - Servicio Laravel admin" }
    if ($Rel -like 'plataforma-ictus/app/Http/Controllers/Admin/*') { return "Add $Rel - Controlador admin Laravel" }
    if ($Rel -like 'plataforma-ictus/app/*') { return "Add $Rel - Codigo aplicacion Laravel" }
    if ($Rel -like 'plataforma-ictus/routes/*') { return "Add $Rel - Rutas Laravel" }
    if ($Rel -like 'plataforma-ictus/database/*') { return "Add $Rel - Migracion o seeder Laravel" }
    if ($Rel -like 'plataforma-ictus/public/css/*') { return "Add $Rel - Estilos panel administracion" }
    if ($Rel -like 'plataforma-ictus/public/js/*') { return "Add $Rel - Scripts panel administracion" }
    if ($Rel -like 'plataforma-ictus/public/*') { return "Add $Rel - Asset publico Laravel" }
    if ($Rel -like 'plataforma-ictus/*') { return "Add $Rel - Archivo plataforma Laravel" }
    if ($Rel -like 'scripts/*') { return "Add $Rel - Script utilitario de mantenimiento" }
    return "Add $Rel - Archivo produccion Clinica Ichtus"
}

if (-not (Test-Path '.git')) {
    git init | Out-Null
    git checkout -b agenterd 2>$null
    if ($LASTEXITCODE -ne 0) { git switch -c agenterd | Out-Null }
}

$excludePattern = '\\vendor\\|\\node_modules\\|\\.git\\|cms-config\.php$|\\\.env$|\.log$|bootstrap\\cache\\.*\.php$'

$files = Get-ChildItem -Recurse -File | Where-Object {
    $rel = $_.FullName.Substring($PWD.Path.Length + 1) -replace '\\', '/'
    $rel -notmatch $excludePattern -and $rel -ne 'git-commit-all.ps1'
} | Sort-Object FullName

$count = 0
foreach ($f in $files) {
    $rel = $f.FullName.Substring($PWD.Path.Length + 1) -replace '\\', '/'
    git add -- "$rel"
    $msg = Get-FileCommitMessage $rel
    git diff --cached --quiet
    if ($LASTEXITCODE -ne 0) {
        git commit -m $msg | Out-Null
        $count++
    }
}

Write-Host "Listo: $count commits en rama $(git branch --show-current)"
