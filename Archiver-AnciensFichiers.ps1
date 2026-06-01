# ============================================================================
# SCRIPT ARCHIVAGE - CoMind Migration v2.0
# ============================================================================
# Ce script PowerShell déplace les anciens fichiers vers _OLD_FILES/
# À exécuter depuis c:\xampp\htdocs\comind_v02\
# ============================================================================

Write-Host "============================================================================" -ForegroundColor Cyan
Write-Host "ARCHIVAGE DES ANCIENS FICHIERS - CoMind v2.0" -ForegroundColor Cyan
Write-Host "============================================================================" -ForegroundColor Cyan
Write-Host ""
Write-Host "Ce script va déplacer les anciens fichiers vers _OLD_FILES/" -ForegroundColor Yellow
Write-Host ""
Read-Host "Appuyez sur Entrée pour continuer..."

# Créer le dossier s'il n'existe pas
if (-not (Test-Path "_OLD_FILES")) {
    New-Item -ItemType Directory -Path "_OLD_FILES" | Out-Null
    Write-Host "[✓] Dossier _OLD_FILES créé" -ForegroundColor Green
}

# ============================================================================
# FICHIERS HTML
# ============================================================================

Write-Host ""
Write-Host "Archivage des fichiers HTML..." -ForegroundColor Cyan

$htmlFiles = @(
    "auth.html",
    "index.html",
    "cours.html",
    "cours-detail.html",
    "dashboard.html",
    "diagnostic.html",
    "contact.html",
    "aide.html",
    "profil.html",
    "landing.html",
    "onboarding.html",
    "lecteur.html",
    "systeme-ui.html"
)

foreach ($file in $htmlFiles) {
    if (Test-Path $file) {
        Move-Item $file "_OLD_FILES\" -Force
        Write-Host "[✓] $file" -ForegroundColor Green
    }
}

# ============================================================================
# FICHIERS CSS
# ============================================================================

Write-Host ""
Write-Host "Archivage des fichiers CSS..." -ForegroundColor Cyan

if (Test-Path "styles.css") {
    Move-Item "styles.css" "_OLD_FILES\" -Force
    Write-Host "[✓] styles.css" -ForegroundColor Green
}

# ============================================================================
# FICHIERS JAVASCRIPT
# ============================================================================

Write-Host ""
Write-Host "Archivage des fichiers JavaScript..." -ForegroundColor Cyan

if (Test-Path "auth.js") {
    Move-Item "auth.js" "_OLD_FILES\" -Force
    Write-Host "[✓] auth.js" -ForegroundColor Green
}

# ============================================================================
# FICHIERS PHP
# ============================================================================

Write-Host ""
Write-Host "Archivage des fichiers PHP..." -ForegroundColor Cyan

$phpFiles = @(
    "config.php",
    "login.php",
    "register.php",
    "logout.php",
    "api-session.php",
    "dashboard.php",
    "validation.php",
    "setup-test-user.php",
    "test-connection.php",
    "exemple-integration.php"
)

foreach ($file in $phpFiles) {
    if (Test-Path $file) {
        Move-Item $file "_OLD_FILES\" -Force
        Write-Host "[✓] $file" -ForegroundColor Green
    }
}

# ============================================================================
# DOSSIERS
# ============================================================================

Write-Host ""
Write-Host "Archivage des dossiers..." -ForegroundColor Cyan

if (Test-Path "assets") {
    Move-Item "assets" "_OLD_FILES\" -Force
    Write-Host "[✓] assets/" -ForegroundColor Green
}

if (Test-Path "css") {
    Move-Item "css" "_OLD_FILES\css_old" -Force
    Write-Host "[✓] css/ (renommé en css_old)" -ForegroundColor Green
}

if (Test-Path "js") {
    Move-Item "js" "_OLD_FILES\js_old" -Force
    Write-Host "[✓] js/ (renommé en js_old)" -ForegroundColor Green
}

# ============================================================================
# RÉSUMÉ
# ============================================================================

Write-Host ""
Write-Host "============================================================================" -ForegroundColor Green
Write-Host "ARCHIVAGE TERMINÉ" -ForegroundColor Green
Write-Host "============================================================================" -ForegroundColor Green
Write-Host ""
Write-Host "Les anciens fichiers sont maintenant dans _OLD_FILES/" -ForegroundColor Yellow
Write-Host "Vous pouvez les supprimer si tout fonctionne correctement." -ForegroundColor Yellow
Write-Host ""

# Lister les fichiers archivés
Write-Host "Fichiers archivés:" -ForegroundColor Cyan
Get-ChildItem "_OLD_FILES" | ForEach-Object {
    Write-Host "  - $($_.Name)" -ForegroundColor Gray
}

Write-Host ""
Read-Host "Appuyez sur Entrée pour terminer..."
