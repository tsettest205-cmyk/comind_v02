<?php
/**
 * ============================================================================
 * FORMULAIRE DE CONNEXION - TRAITEMENT
 * Plateforme de Formation CoMind v02
 * ============================================================================
 * 
 * Endpoint: POST /login.php
 * 
 * Champs requis (JSON ou POST):
 * - email (string, email valide)
 * - password (string, min 8 caractères)
 * - remember_me (boolean, optionnel) - garder la connexion plus longtemps
 * 
 * Réponse: JSON avec redirection selon le rôle
 */

require_once 'config.php';

// ============================================================================
// VÉRIFIER QUE C'EST UNE REQUÊTE POST
// ============================================================================

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(false, 'Méthode non autorisée', [], 405);
}

// ============================================================================
// RÉCUPÉRER ET VALIDER LES DONNÉES
// ============================================================================

// Récupérer les données (POST ou JSON)
$data = $_POST;
if (empty($_POST) && $_SERVER['CONTENT_TYPE'] === 'application/json') {
    $data = json_decode(file_get_contents('php://input'), true);
}

// Valider la présence des champs requis
if (empty($data['email']) || empty($data['password'])) {
    jsonResponse(false, 'Email et mot de passe requis', [], 400);
}

$email = trim($data['email']);
$password = $data['password'];
$remember_me = isset($data['remember_me']) ? (bool)$data['remember_me'] : false;

// ============================================================================
// VALIDATIONS DE FORMAT
// ============================================================================

// Validation Email
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    jsonResponse(false, 'Format email invalide', [], 400);
}

// Validation Mot de passe (vérifier la longueur)
if (strlen($password) < 8 || strlen($password) > 128) {
    jsonResponse(false, 'Email ou mot de passe incorrect', [], 401);
}

// ============================================================================
// RECHERCHER L'UTILISATEUR EN BASE DE DONNÉES
// ============================================================================

try {
    $stmt = $pdo->prepare("
        SELECT id, prenom, nom, email, password, role, actif
        FROM utilisateurs
        WHERE email = ?
    ");
    
    $stmt->execute([$email]);
    $user = $stmt->fetch();
    
    // Utilisateur non trouvé
    if (!$user) {
        // Ne pas révéler si l'email existe (sécurité)
        jsonResponse(false, 'Email ou mot de passe incorrect', [], 401);
    }
    
    // Vérifier que le compte est actif
    if (!$user['actif']) {
        jsonResponse(false, 'Ce compte a été désactivé. Veuillez contacter le support.', [], 403);
    }
    
} catch (PDOException $e) {
    error_log("Erreur lors de la recherche utilisateur: " . $e->getMessage());
    jsonResponse(false, 'Erreur lors de la connexion.', [], 500);
}

// ============================================================================
// VÉRIFIER LE MOT DE PASSE
// ============================================================================

if (!verifyPassword($password, $user['password'])) {
    // Mot de passe incorrect - ne pas révéler l'erreur
    jsonResponse(false, 'Email ou mot de passe incorrect', [], 401);
}

// ============================================================================
// CRÉER LA SESSION
// ============================================================================

// Régénérer l'ID de session après connexion (protection contre la fixation de session)
session_regenerate_id(true);

// Stocker les informations de l'utilisateur dans la session
$_SESSION['user_id'] = $user['id'];
$_SESSION['user_email'] = $user['email'];
$_SESSION['user_prenom'] = $user['prenom'];
$_SESSION['user_nom'] = $user['nom'];
$_SESSION['user_role'] = $user['role'];
$_SESSION['login_time'] = time();

// Gérer "Se souvenir de moi" - augmenter la durée de la session (30 jours)
if ($remember_me) {
    // Durée de la session: 30 jours
    ini_set('session.gc_maxlifetime', 30 * 24 * 60 * 60);
    setcookie(session_name(), session_id(), time() + (30 * 24 * 60 * 60), '/', '', false, true);
}

// ============================================================================
// DÉTERMINER LA PAGE DE REDIRECTION SELON LE RÔLE
// ============================================================================

$redirect_url = 'index.html'; // Page par défaut pour les apprenants

if ($user['role'] === 'formateur') {
    $redirect_url = 'dashboard.html'; // Dashboard spécial pour les formateurs
}

// ============================================================================
// RETOURNER LA RÉPONSE DE SUCCÈS
// ============================================================================

jsonResponse(
    true,
    'Connexion réussie. Redirection en cours...',
    [
        'user' => [
            'id' => $user['id'],
            'email' => $user['email'],
            'prenom' => $user['prenom'],
            'nom' => $user['nom'],
            'role' => $user['role']
        ],
        'redirect_url' => $redirect_url
    ],
    200
);

// ============================================================================
// FIN DU FICHIER LOGIN.PHP
// ============================================================================
?>
