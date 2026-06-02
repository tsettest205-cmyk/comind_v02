<?php
/**
 * ENDPOINT API - Inscription
 * POST /api/register.php
 * 
 * Chemin: backend/api/register.php
 */

require_once __DIR__ . '/../includes/config.php';

// Accepter les requêtes POST avec JSON
header('Content-Type: application/json');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(false, 'Méthode non autorisée');
}

// Récupérer les données
$data = json_decode(file_get_contents('php://input'), true) ?? $_POST;

// Validation
$prenom = sanitize($data['prenom'] ?? '');
$nom = sanitize($data['nom'] ?? '');
$email = sanitize($data['email'] ?? '');
$password = $data['password'] ?? '';
$password_confirm = $data['password_confirm'] ?? '';
$role = sanitize($data['role'] ?? 'apprenant');

// Vérifications
if (empty($prenom) || empty($nom) || empty($email) || empty($password)) {
    jsonResponse(false, 'Tous les champs sont requis');
}

if (!isValidEmail($email)) {
    jsonResponse(false, 'Email invalide');
}

if (!isStrongPassword($password)) {
    jsonResponse(false, 'Le mot de passe doit contenir au moins 8 caractères');
}

if ($password !== $password_confirm) {
    jsonResponse(false, 'Les mots de passe ne correspondent pas');
}

if (!in_array($role, ['apprenant', 'formateur'])) {
    jsonResponse(false, 'Rôle invalide');
}

// Vérifier si email existe déjà
try {
    $stmt = $pdo->prepare("SELECT id FROM utilisateurs WHERE email = ?");
    $stmt->execute([$email]);
    
    if ($stmt->rowCount() > 0) {
        jsonResponse(false, 'Cet email est déjà utilisé');
    }
    
    // Créer l'utilisateur
    $hashedPassword = hashPassword($password);
    $stmt = $pdo->prepare("
        INSERT INTO utilisateurs (prenom, nom, email, password, role)
        VALUES (?, ?, ?, ?, ?)
    ");
    
    $stmt->execute([$prenom, $nom, $email, $hashedPassword, $role]);
    $userId = $pdo->lastInsertId();
    
    jsonResponse(true, 'Inscription réussie !', [
        'user_id' => $userId,
        'email' => $email,
        'role' => $role
    ]);
    
} catch (Exception $e) {
    if (APP_DEBUG) {
        jsonResponse(false, 'Erreur serveur: ' . $e->getMessage());
    } else {
        jsonResponse(false, 'Erreur lors de l\'inscription');
    }
}

?>
