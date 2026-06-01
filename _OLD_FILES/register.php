<?php
/**
 * ============================================================================
 * FORMULAIRE D'INSCRIPTION - TRAITEMENT
 * Plateforme de Formation CoMind v02
 * ============================================================================
 * 
 * Endpoint: POST /register.php
 * 
 * Champs requis (JSON ou POST):
 * - prenom (string, 2-100 caractères)
 * - nom (string, 2-100 caractères)
 * - email (string, email valide)
 * - password (string, min 8 caractères)
 * - password_confirm (string, doit correspondre à password)
 * - role (string, 'apprenant' ou 'formateur')
 * 
 * Réponse: JSON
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

// Valider la présence de tous les champs
$required_fields = ['prenom', 'nom', 'email', 'password', 'password_confirm', 'role'];
$missing_fields = [];

foreach ($required_fields as $field) {
    if (empty($data[$field])) {
        $missing_fields[] = $field;
    }
}

if (!empty($missing_fields)) {
    jsonResponse(false, 'Champs manquants: ' . implode(', ', $missing_fields), [], 400);
}

// Récupérer les données avec trim()
$prenom = trim($data['prenom']);
$nom = trim($data['nom']);
$email = trim($data['email']);
$password = $data['password'];
$password_confirm = $data['password_confirm'];
$role = trim($data['role']);

// ============================================================================
// VALIDATIONS
// ============================================================================

$errors = [];

// Validation Prénom
if (strlen($prenom) < 2 || strlen($prenom) > 100) {
    $errors[] = 'Le prénom doit contenir entre 2 et 100 caractères';
}

// Validation Nom
if (strlen($nom) < 2 || strlen($nom) > 100) {
    $errors[] = 'Le nom doit contenir entre 2 et 100 caractères';
}

// Validation Email
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'Veuillez entrer une adresse email valide';
}

// Validation Mot de passe
if (strlen($password) < 8) {
    $errors[] = 'Le mot de passe doit contenir au minimum 8 caractères';
}

if (strlen($password) > 128) {
    $errors[] = 'Le mot de passe ne doit pas dépasser 128 caractères';
}

// Vérifier que les mots de passe correspondent
if ($password !== $password_confirm) {
    $errors[] = 'Les mots de passe ne correspondent pas';
}

// Validation Rôle
if (!in_array($role, ['apprenant', 'formateur'], true)) {
    $errors[] = 'Rôle invalide. Doit être "apprenant" ou "formateur"';
}

// Si des erreurs, retourner immédiatement
if (!empty($errors)) {
    jsonResponse(false, implode(' | ', $errors), [], 400);
}

// ============================================================================
// VÉRIFIER QUE L'EMAIL N'EXISTE PAS DÉJÀ
// ============================================================================

try {
    $stmt = $pdo->prepare("SELECT id FROM utilisateurs WHERE email = ?");
    $stmt->execute([$email]);
    
    if ($stmt->rowCount() > 0) {
        jsonResponse(false, 'Cet email est déjà utilisé. Veuillez vous connecter ou utiliser un autre email.', [], 409);
    }
} catch (PDOException $e) {
    error_log("Erreur lors de la vérification email: " . $e->getMessage());
    jsonResponse(false, 'Erreur lors de la vérification des données.', [], 500);
}

// ============================================================================
// HASHER LE MOT DE PASSE ET INSÉRER L'UTILISATEUR
// ============================================================================

try {
    // Hasher le mot de passe
    $password_hash = hashPassword($password);
    
    // Préparer la requête d'insertion
    $stmt = $pdo->prepare("
        INSERT INTO utilisateurs (prenom, nom, email, password, role)
        VALUES (?, ?, ?, ?, ?)
    ");
    
    // Exécuter l'insertion
    $stmt->execute([
        $prenom,
        $nom,
        $email,
        $password_hash,
        $role
    ]);
    
    // Récupérer l'ID de l'utilisateur créé
    $user_id = $pdo->lastInsertId();
    
    // Retourner une réponse de succès
    jsonResponse(
        true,
        'Inscription réussie ! Vous pouvez maintenant vous connecter.',
        [
            'user_id' => $user_id,
            'email' => $email,
            'role' => $role
        ],
        201
    );
    
} catch (PDOException $e) {
    error_log("Erreur lors de l'insertion utilisateur: " . $e->getMessage());
    jsonResponse(false, 'Erreur lors de la création du compte.', [], 500);
}

// ============================================================================
// FIN DU FICHIER REGISTER.PHP
// ============================================================================
?>
