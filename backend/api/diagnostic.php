<?php
/**
 * ENDPOINT DIAGNOSTIC - Vérifier la configuration
 * GET /api/diagnostic.php
 * 
 * Chemin: backend/api/diagnostic.php
 */

require_once __DIR__ . '/../includes/config.php';

header('Content-Type: application/json');

$diagnostics = [
    'database_connection' => false,
    'tables_exist' => false,
    'users_count' => 0,
    'session_working' => false,
    'env_loaded' => false,
    'errors' => []
];

// 1. Vérifier la connexion BD
if ($pdo) {
    $diagnostics['database_connection'] = true;
    $diagnostics['env_loaded'] = true;
} else {
    $diagnostics['errors'][] = 'Impossible de se connecter à la base de données';
}

// 2. Vérifier les tables
try {
    $stmt = $pdo->query("SHOW TABLES LIKE 'utilisateurs'");
    if ($stmt->rowCount() > 0) {
        $diagnostics['tables_exist'] = true;
        
        // 3. Compter les utilisateurs
        $stmt = $pdo->query("SELECT COUNT(*) as count FROM utilisateurs");
        $row = $stmt->fetch();
        $diagnostics['users_count'] = $row['count'];
        
        // 4. Afficher les utilisateurs (sans les passwords)
        $stmt = $pdo->query("SELECT id, email, prenom, nom, role FROM utilisateurs");
        $diagnostics['users'] = $stmt->fetchAll();
    } else {
        $diagnostics['errors'][] = 'La table "utilisateurs" n\'existe pas';
    }
} catch (Exception $e) {
    $diagnostics['errors'][] = 'Erreur lors de la vérification des tables: ' . $e->getMessage();
}

// 5. Vérifier si la session fonctionne
$diagnostics['session_working'] = isset($_SESSION);

// 6. Ajouter la configuration active
$diagnostics['config'] = [
    'DB_HOST' => DB_HOST,
    'DB_PORT' => DB_PORT,
    'DB_NAME' => DB_NAME,
    'DB_USER' => DB_USER,
    'APP_ENV' => APP_ENV,
    'APP_DEBUG' => APP_DEBUG
];

echo json_encode($diagnostics, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
?>
