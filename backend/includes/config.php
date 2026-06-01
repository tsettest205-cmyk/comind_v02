<?php
/**
 * ============================================================================
 * CONFIGURATION CENTRALISÉE - CoMind v2.0
 * ============================================================================
 * 
 * Ce fichier contient :
 * - Chargement des variables d'environnement
 * - Configuration de la base de données PDO
 * - Démarrage de la session
 * - Fonctions utilitaires d'authentification
 * - Gestion des erreurs
 * 
 * Chemin: backend/includes/config.php
 */

// ============================================================================
// CHARGEMENT DES VARIABLES D'ENVIRONNEMENT
// ============================================================================

$envFile = __DIR__ . '/../../.env';
if (file_exists($envFile)) {
    $env = parse_ini_file($envFile);
} else {
    $env = [];
}

// ============================================================================
// CONFIGURATION DE LA BASE DE DONNÉES
// ============================================================================

define('DB_HOST', $env['DB_HOST'] ?? 'localhost');
define('DB_PORT', $env['DB_PORT'] ?? '3306');
define('DB_NAME', $env['DB_NAME'] ?? 'comind_v02');
define('DB_USER', $env['DB_USER'] ?? 'root');
define('DB_PASS', $env['DB_PASS'] ?? '');
define('DB_CHARSET', $env['DB_CHARSET'] ?? 'utf8mb4');

// ============================================================================
// CONFIGURATION DE L'APPLICATION
// ============================================================================

define('APP_ENV', $env['APP_ENV'] ?? 'development');
define('APP_DEBUG', $env['APP_DEBUG'] ?? false);
define('APP_URL', $env['APP_URL'] ?? 'http://localhost/comind_v02');
define('APP_NAME', $env['APP_NAME'] ?? 'CoMind');

// ============================================================================
// CONFIGURATION DE SESSION
// ============================================================================

define('SESSION_NAME', $env['SESSION_NAME'] ?? 'COMIND_SESSION');
define('SESSION_TIMEOUT', intval($env['SESSION_TIMEOUT'] ?? 3600));
define('SESSION_HTTPONLY', intval($env['SESSION_HTTPONLY'] ?? 1));
define('SESSION_SECURE', intval($env['SESSION_SECURE'] ?? 0));

// ============================================================================
// CONFIGURATION PHP
// ============================================================================

date_default_timezone_set($env['TIMEZONE'] ?? 'Europe/Paris');
ini_set('display_errors', APP_DEBUG ? 1 : 0);
ini_set('log_errors', 1);
error_reporting(E_ALL);

// ============================================================================
// DÉMARRAGE DE LA SESSION
// ============================================================================

session_name(SESSION_NAME);
session_start();

// Configuration de sécurité
ini_set('session.cookie_httponly', SESSION_HTTPONLY);
ini_set('session.use_strict_mode', 1);
ini_set('session.cookie_secure', SESSION_SECURE);
session_regenerate_id(true);

// ============================================================================
// INITIALISATION PDO
// ============================================================================

$pdo = null;

try {
    $dsn = "mysql:host=" . DB_HOST . ";port=" . DB_PORT . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
    
    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ];
    
    $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
    
} catch (PDOException $e) {
    http_response_code(500);
    die(json_encode([
        'success' => false,
        'message' => 'Erreur de connexion à la base de données.'
    ]));
}

// ============================================================================
// FONCTIONS UTILITAIRES
// ============================================================================

/**
 * Vérifier si utilisateur connecté
 */
function isUserLoggedIn() {
    return isset($_SESSION['user_id']) && isset($_SESSION['user_email']);
}

/**
 * Récupérer l'utilisateur connecté
 */
function getCurrentUser() {
    global $pdo;
    
    if (!isUserLoggedIn()) {
        return null;
    }
    
    try {
        $stmt = $pdo->prepare("SELECT id, email, prenom, nom, role FROM utilisateurs WHERE id = ?");
        $stmt->execute([$_SESSION['user_id']]);
        return $stmt->fetch();
    } catch (Exception $e) {
        return null;
    }
}

/**
 * Vérifier le rôle utilisateur
 */
function hasRole($role) {
    if (!isUserLoggedIn()) {
        return false;
    }
    return $_SESSION['user_role'] === $role;
}

/**
 * Hasher un mot de passe
 */
function hashPassword($password) {
    return password_hash($password, PASSWORD_BCRYPT);
}

/**
 * Vérifier un mot de passe
 */
function verifyPassword($password, $hash) {
    return password_verify($password, $hash);
}

/**
 * Déconnecter l'utilisateur
 */
function logoutUser() {
    session_destroy();
    header('Location: ' . APP_URL . '/index.html');
    exit;
}

/**
 * Réponse JSON standardisée
 */
function jsonResponse($success, $message, $data = null) {
    header('Content-Type: application/json');
    echo json_encode([
        'success' => $success,
        'message' => $message,
        'data' => $data
    ]);
    exit;
}

/**
 * Valider un email
 */
function isValidEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

/**
 * Valider la force du mot de passe
 */
function isStrongPassword($password) {
    return strlen($password) >= 8;
}

/**
 * Nettoyer une chaîne
 */
function sanitize($string) {
    return htmlspecialchars(trim($string), ENT_QUOTES, 'UTF-8');
}

?>
