<?php
/**
 * ============================================================================
 * CONFIGURATION - CONNEXION À LA BASE DE DONNÉES (PDO)
 * Plateforme de Formation CoMind v02
 * ============================================================================
 * 
 * Ce fichier contient :
 * - Configuration de la base de données PDO
 * - Démarrage de la session
 * - Fonctions utilitaires d'authentification
 * - Gestion des erreurs
 */

// ============================================================================
// CONFIGURATION DE LA BASE DE DONNÉES (À ADAPTER)
// ============================================================================

define('DB_HOST', 'localhost');           // Serveur MySQL
define('DB_PORT', '3306');                // Port MySQL
define('DB_NAME', 'comind_v02');          // Nom de la base de données
define('DB_USER', 'root');                // Utilisateur MySQL (par défaut XAMPP: root)
define('DB_PASS', '');                    // Mot de passe MySQL (par défaut XAMPP: vide)
define('DB_CHARSET', 'utf8mb4');          // Encodage UTF-8

// ============================================================================
// TIMEZONE ET CONFIGURATION PHP
// ============================================================================

date_default_timezone_set('Europe/Paris');
ini_set('display_errors', 0);             // Ne pas afficher les erreurs au client
ini_set('log_errors', 1);                 // Enregistrer les erreurs dans les logs
error_reporting(E_ALL);                   // Enregistrer toutes les erreurs

// ============================================================================
// DÉMARRAGE DE LA SESSION
// ============================================================================

session_start();

// Configuration de sécurité de la session
ini_set('session.cookie_httponly', 1);    // Protection contre XSS (JS ne peut pas accéder aux cookies)
ini_set('session.use_strict_mode', 1);    // Protection contre la fixation de session
session_regenerate_id(true);              // Régénérer l'ID de session à chaque connexion

// ============================================================================
// INITIALISATION DE LA CONNEXION PDO
// ============================================================================

$pdo = null;

try {
    // DSN (Data Source Name) pour PDO
    $dsn = "mysql:host=" . DB_HOST . ";port=" . DB_PORT . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
    
    // Options PDO de sécurité
    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,  // Lever les exceptions en cas d'erreur
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,        // Retourner les résultats sous forme de tableau associatif
        PDO::ATTR_EMULATE_PREPARES   => false,                   // Désactiver l'émulation des prepared statements
    ];
    
    // Créer la connexion
    $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
    
} catch (PDOException $e) {
    // Erreur de connexion à la base de données
    http_response_code(500);
    die(json_encode([
        'success' => false,
        'message' => 'Erreur de connexion à la base de données. Veuillez réessayer plus tard.'
    ]));
}

// ============================================================================
// FONCTIONS UTILITAIRES D'AUTHENTIFICATION
// ============================================================================

/**
 * Vérifier si un utilisateur est connecté
 * 
 * @return bool True si connecté, False sinon
 */
function isUserLoggedIn() {
    return isset($_SESSION['user_id']) && isset($_SESSION['user_email']);
}

/**
 * Récupérer les informations de l'utilisateur connecté
 * 
 * @global PDO $pdo
 * @return array|null Données de l'utilisateur ou null
 */
function getCurrentUser() {
    global $pdo;
    
    if (!isUserLoggedIn()) {
        return null;
    }
    
    try {
        $stmt = $pdo->prepare("SELECT id, prenom, nom, email, role, date_creation FROM utilisateurs WHERE id = ?");
        $stmt->execute([$_SESSION['user_id']]);
        return $stmt->fetch();
    } catch (PDOException $e) {
        error_log("Erreur lors de la récupération de l'utilisateur: " . $e->getMessage());
        return null;
    }
}

/**
 * Vérifier si l'utilisateur connecté a un rôle spécifique
 * 
 * @param string $role Le rôle à vérifier ('apprenant' ou 'formateur')
 * @return bool True si l'utilisateur a ce rôle
 */
function hasRole($role) {
    if (!isUserLoggedIn()) {
        return false;
    }
    return $_SESSION['user_role'] === $role;
}

/**
 * Hasher un mot de passe avec BCRYPT
 * 
 * @param string $password Le mot de passe à hasher
 * @return string Le mot de passe hashé
 */
function hashPassword($password) {
    return password_hash($password, PASSWORD_BCRYPT, ['cost' => 10]);
}

/**
 * Vérifier un mot de passe contre son hash BCRYPT
 * 
 * @param string $password Le mot de passe à vérifier
 * @param string $hash Le hash BCRYPT stocké en base
 * @return bool True si le mot de passe est correct
 */
function verifyPassword($password, $hash) {
    return password_verify($password, $hash);
}

/**
 * Déconnecter l'utilisateur (détruire la session)
 * 
 * @return bool True si la déconnexion a réussi
 */
function logoutUser() {
    // Détruire toutes les variables de session
    $_SESSION = [];
    
    // Supprimer le cookie de session
    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();
        setcookie(
            session_name(),
            '',
            time() - 42000,
            $params["path"],
            $params["domain"],
            $params["secure"],
            $params["httponly"]
        );
    }
    
    // Détruire la session
    session_destroy();
    
    return true;
}

/**
 * Retourner une réponse JSON standardisée
 * 
 * @param bool $success Succès ou erreur
 * @param string $message Message à afficher
 * @param array $data Données additionnelles
 * @param int $httpCode Code HTTP
 */
function jsonResponse($success = true, $message = '', $data = [], $httpCode = 200) {
    http_response_code($httpCode);
    
    $response = [
        'success' => $success,
        'message' => $message
    ];
    
    if (!empty($data)) {
        $response['data'] = $data;
    }
    
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($response, JSON_UNESCAPED_UNICODE);
    exit;
}

// ============================================================================
// FIN DU FICHIER CONFIG.PHP
// ============================================================================
?>
