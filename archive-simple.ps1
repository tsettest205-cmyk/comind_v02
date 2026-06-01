# Script d'archivage simplifié
$source = "C:\xampp\htdocs\comind_v02"
$dest = "$source\_OLD_FILES"

# Créer le dossier de destination
if (-not (Test-Path $dest)) {
    New-Item -ItemType Directory -Path $dest | Out-Null
    Write-Host "Dossier _OLD_FILES créé"
}

# Fichiers HTML
$htmlFiles = @("auth.html", "index.html", "cours.html", "cours-detail.html", "dashboard.html", "diagnostic.html", "contact.html", "aide.html", "profil.html", "landing.html", "onboarding.html", "lecteur.html", "systeme-ui.html")

Write-Host ""
Write-Host "Archivage des fichiers HTML..."
foreach ($file in $htmlFiles) {
    $path = Join-Path $source $file
    if (Test-Path $path) {
        Move-Item -Path $path -Destination $dest -Force
        Write-Host "[✓] $file"
    }
}

# Fichiers CSS & JS
Write-Host ""
Write-Host "Archivage des fichiers CSS et JS..."
$cssJsFiles = @("styles.css", "auth.js")
foreach ($file in $cssJsFiles) {
    $path = Join-Path $source $file
    if (Test-Path $path) {
        Move-Item -Path $path -Destination $dest -Force
        Write-Host "[✓] $file"
    }
}

# Fichiers PHP
Write-Host ""
Write-Host "Archivage des fichiers PHP..."
$phpFiles = @("config.php", "login.php", "register.php", "logout.php", "api-session.php", "dashboard.php", "validation.php", "setup-test-user.php", "test-connection.php", "exemple-integration.php")
foreach ($file in $phpFiles) {
    $path = Join-Path $source $file
    if (Test-Path $path) {
        Move-Item -Path $path -Destination $dest -Force
        Write-Host "[✓] $file"
    }
}

# Dossiers
Write-Host ""
Write-Host "Archivage des dossiers..."
if (Test-Path "$source\assets") {
    Move-Item -Path "$source\assets" -Destination "$dest\assets" -Force
    Write-Host "[✓] assets/"
}
if (Test-Path "$source\css") {
    Move-Item -Path "$source\css" -Destination "$dest\css_old" -Force
    Write-Host "[✓] css/ (renommé en css_old)"
}
if (Test-Path "$source\js") {
    Move-Item -Path "$source\js" -Destination "$dest\js_old" -Force
    Write-Host "[✓] js/ (renommé en js_old)"
}

Write-Host ""
Write-Host "============================================"
Write-Host "ARCHIVAGE TERMINÉ !"
Write-Host "============================================"
Write-Host ""
Write-Host "Les anciens fichiers ont été déplacés vers _OLD_FILES/"
Write-Host ""
Write-Host "Fichiers archivés:"
Get-ChildItem $dest | ForEach-Object {
    Write-Host "  - $($_.Name)"
}
