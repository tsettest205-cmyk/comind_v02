<?php
/**
 * ENDPOINT API - Connexion
 * POST /api/login.php
 * 
 * Chemin: backend/api/login.php
 */

require_once __DIR__ . '/../includes/config.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(false, 'Méthode non autorisée');
}

$data = json_decode(file_get_contents('php://input'), true) ?? $_POST;

$email = sanitize($data['email'] ?? '');
$password = $data['password'] ?? '';

if (empty($email) || empty($password)) {
    jsonResponse(false, 'Email et mot de passe requis');
}

if (!isValidEmail($email)) {
    jsonResponse(false, 'Email ou mot de passe incorrect');
}

try {
    $stmt = $pdo->prepare("SELECT id, email, prenom, nom, password, role FROM utilisateurs WHERE email = ?");
    $stmt->execute([$email]);
    
    if ($stmt->rowCount() === 0) {
        jsonResponse(false, 'Email ou mot de passe incorrect');
    }
    
    $user = $stmt->fetch();
    
    if (!verifyPassword($password, $user['password'])) {
        jsonResponse(false, 'Email ou mot de passe incorrect');
    }
    
    // Connexion réussie - créer la session
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['user_email'] = $user['email'];
    $_SESSION['user_role'] = $user['role'];
    $_SESSION['user_prenom'] = $user['prenom'];
    $_SESSION['user_nom'] = $user['nom'];
    
    // Déterminer la page de redirection selon le rôle
    $redirect = ($user['role'] === 'formateur') ? 'pages/dashboard.html' : 'index.html';
    
    jsonResponse(true, 'Connexion réussie', [
        'user' => [
            'id' => $user['id'],
            'email' => $user['email'],
            'prenom' => $user['prenom'],
            'nom' => $user['nom'],
            'role' => $user['role']
        ],
        'redirect_url' => $redirect
    ]);
    
} catch (Exception $e) {
    jsonResponse(false, 'Erreur lors de la connexion');
}

?>
