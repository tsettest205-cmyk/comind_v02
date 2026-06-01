@echo off
REM ============================================================================
REM SCRIPT ARCHIVAGE - CoMind Migration v2.0
REM ============================================================================
REM Ce script déplace les anciens fichiers vers _OLD_FILES/
REM À exécuter à partir de c:\xampp\htdocs\comind_v02\
REM ============================================================================

echo.
echo ============================================================================
echo ARCHIVAGE DES ANCIENS FICHIERS
echo ============================================================================
echo.
echo Ce script va déplacer les anciens fichiers vers _OLD_FILES/
echo.
pause

REM Créer le dossier s'il n'existe pas
if not exist "_OLD_FILES" mkdir _OLD_FILES

REM ============================================================================
REM FICHIERS HTML À ARCHIVER
REM ============================================================================

echo Archivage des fichiers HTML...
if exist "auth.html" (
    move auth.html _OLD_FILES\auth.html
    echo [✓] auth.html
)
if exist "index.html" (
    move index.html _OLD_FILES\index.html
    echo [✓] index.html
)
if exist "cours.html" (
    move cours.html _OLD_FILES\cours.html
    echo [✓] cours.html
)
if exist "cours-detail.html" (
    move cours-detail.html _OLD_FILES\cours-detail.html
    echo [✓] cours-detail.html
)
if exist "dashboard.html" (
    move dashboard.html _OLD_FILES\dashboard.html
    echo [✓] dashboard.html
)
if exist "diagnostic.html" (
    move diagnostic.html _OLD_FILES\diagnostic.html
    echo [✓] diagnostic.html
)
if exist "contact.html" (
    move contact.html _OLD_FILES\contact.html
    echo [✓] contact.html
)
if exist "aide.html" (
    move aide.html _OLD_FILES\aide.html
    echo [✓] aide.html
)
if exist "profil.html" (
    move profil.html _OLD_FILES\profil.html
    echo [✓] profil.html
)
if exist "landing.html" (
    move landing.html _OLD_FILES\landing.html
    echo [✓] landing.html
)
if exist "onboarding.html" (
    move onboarding.html _OLD_FILES\onboarding.html
    echo [✓] onboarding.html
)
if exist "lecteur.html" (
    move lecteur.html _OLD_FILES\lecteur.html
    echo [✓] lecteur.html
)
if exist "systeme-ui.html" (
    move systeme-ui.html _OLD_FILES\systeme-ui.html
    echo [✓] systeme-ui.html
)

echo.
echo Archivage des fichiers CSS...
if exist "styles.css" (
    move styles.css _OLD_FILES\styles.css
    echo [✓] styles.css
)

echo.
echo Archivage des fichiers JavaScript...
if exist "auth.js" (
    move auth.js _OLD_FILES\auth.js
    echo [✓] auth.js
)

echo.
echo Archivage des fichiers PHP...
if exist "config.php" (
    move config.php _OLD_FILES\config.php
    echo [✓] config.php
)
if exist "login.php" (
    move login.php _OLD_FILES\login.php
    echo [✓] login.php
)
if exist "register.php" (
    move register.php _OLD_FILES\register.php
    echo [✓] register.php
)
if exist "logout.php" (
    move logout.php _OLD_FILES\logout.php
    echo [✓] logout.php
)
if exist "api-session.php" (
    move api-session.php _OLD_FILES\api-session.php
    echo [✓] api-session.php
)
if exist "dashboard.php" (
    move dashboard.php _OLD_FILES\dashboard.php
    echo [✓] dashboard.php
)
if exist "validation.php" (
    move validation.php _OLD_FILES\validation.php
    echo [✓] validation.php
)
if exist "setup-test-user.php" (
    move setup-test-user.php _OLD_FILES\setup-test-user.php
    echo [✓] setup-test-user.php
)
if exist "test-connection.php" (
    move test-connection.php _OLD_FILES\test-connection.php
    echo [✓] test-connection.php
)
if exist "exemple-integration.php" (
    move exemple-integration.php _OLD_FILES\exemple-integration.php
    echo [✓] exemple-integration.php
)

echo.
echo Archivage des dossiers...
if exist "assets" (
    move assets _OLD_FILES\assets
    echo [✓] assets/
)
if exist "css" (
    move css _OLD_FILES\css_old
    echo [✓] css/ (renommé en css_old)
)
if exist "js" (
    move js _OLD_FILES\js_old
    echo [✓] js/ (renommé en js_old)
)

echo.
echo ============================================================================
echo ARCHIVAGE TERMINÉ
echo ============================================================================
echo.
echo Les anciens fichiers sont maintenant dans _OLD_FILES/
echo Vous pouvez les supprimer si tout fonctionne correctement.
echo.
pause
