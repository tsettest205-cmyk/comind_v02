<?php
/**
 * ENDPOINT API - Vérification de session
 * GET /api/session.php
 * 
 * Chemin: backend/api/session.php
 */

require_once __DIR__ . '/../includes/config.php';

header('Content-Type: application/json');

if (isUserLoggedIn()) {
    $user = getCurrentUser();
    
    echo json_encode([
        'logged_in' => true,
        'user' => $user
    ]);
} else {
    echo json_encode([
        'logged_in' => false,
        'user' => null
    ]);
}

?>
