<?php
/**
 * ============================================================================
 * API - RÉCUPÉRATION SESSION UTILISATEUR
 * Plateforme de Formation CoMind v02
 * ============================================================================
 * 
 * Endpoint: GET /api-session.php
 * 
 * Retourne les informations de session en JSON
 * Utilisé par JavaScript côté client pour vérifier la connexion
 * 
 * Réponse:
 * {
 *   "logged_in": true/false,
 *   "user": {
 *     "id": 1,
 *     "email": "user@example.com",
 *     "prenom": "Jean",
 *     "nom": "Dupont",
 *     "role": "apprenant"
 *   }
 * }
 */

require_once 'config.php';

// ============================================================================
// VÉRIFIER SI L'UTILISATEUR EST CONNECTÉ
// ============================================================================

header('Content-Type: application/json; charset=utf-8');

if (!isUserLoggedIn()) {
    echo json_encode([
        'logged_in' => false,
        'user' => null
    ]);
    exit;
}

// ============================================================================
// RÉCUPÉRER LES INFOS DE L'UTILISATEUR CONNECTÉ
// ============================================================================

$user = getCurrentUser();

if (!$user) {
    // Erreur lors de la récupération, détruire la session
    logoutUser();
    echo json_encode([
        'logged_in' => false,
        'user' => null
    ]);
    exit;
}

// ============================================================================
// RETOURNER LES DONNÉES
// ============================================================================

echo json_encode([
    'logged_in' => true,
    'user' => $user
]);

// ============================================================================
// FIN DU FICHIER API-SESSION.PHP
// ============================================================================
?>
