<?php
/**
 * ENDPOINT API - Déconnexion
 * GET /api/logout.php
 * 
 * Chemin: backend/api/logout.php
 */

require_once __DIR__ . '/../includes/config.php';

session_destroy();

header('Content-Type: application/json');
echo json_encode([
    'success' => true,
    'message' => 'Déconnexion réussie',
    'redirect' => '/comind_v02/index.html'
]);

?>
