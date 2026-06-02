<?php
/**
 * ============================================================================
 * DIAGNOSTIC COMPLET - Connexion Apprenants
 * ============================================================================
 * 
 * Script pour diagnostiquer les problèmes de connexion des comptes apprenant
 * À ouvrir: http://localhost/comind_v02/tests/diagnostic-login-apprenant.php
 */

require_once __DIR__ . '/../backend/includes/config.php';

$diagnostics = [];
$errors = [];
$warnings = [];

// ============================================================================
// 1. VÉRIFICATION DE LA BASE DE DONNÉES
// ============================================================================

$diagnostics['database'] = [
    'title' => 'Base de Données',
    'checks' => []
];

// Vérifier la connexion PDO
try {
    $test_stmt = $pdo->query("SELECT 1");
    $diagnostics['database']['checks']['connection'] = [
        'status' => 'success',
        'message' => 'Connexion PDO réussie'
    ];
} catch (Exception $e) {
    $diagnostics['database']['checks']['connection'] = [
        'status' => 'error',
        'message' => 'Erreur connexion PDO: ' . $e->getMessage()
    ];
    $errors[] = 'La connexion à la base de données a échoué';
}

// Vérifier la table utilisateurs
try {
    $check_table = $pdo->query("DESCRIBE utilisateurs");
    $columns = $check_table->fetchAll();
    
    $diagnostics['database']['checks']['table_exists'] = [
        'status' => 'success',
        'message' => 'Table "utilisateurs" existe'
    ];
} catch (Exception $e) {
    $diagnostics['database']['checks']['table_exists'] = [
        'status' => 'error',
        'message' => 'Table "utilisateurs" n\'existe pas'
    ];
    $errors[] = 'La table utilisateurs est manquante';
}

// Vérifier les colonnes requises
$required_columns = ['id', 'email', 'password', 'role', 'prenom', 'nom'];
try {
    $check_columns = $pdo->query("SELECT COLUMN_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_NAME='utilisateurs'");
    $existing_columns = array_column($check_columns->fetchAll(), 'COLUMN_NAME');
    
    $missing = array_diff($required_columns, $existing_columns);
    if (empty($missing)) {
        $diagnostics['database']['checks']['columns'] = [
            'status' => 'success',
            'message' => 'Toutes les colonnes requises existent',
            'data' => $required_columns
        ];
    } else {
        $diagnostics['database']['checks']['columns'] = [
            'status' => 'error',
            'message' => 'Colonnes manquantes: ' . implode(', ', $missing),
            'data' => $missing
        ];
        $errors[] = 'Colonnes manquantes dans la table utilisateurs';
    }
} catch (Exception $e) {
    $diagnostics['database']['checks']['columns'] = [
        'status' => 'error',
        'message' => 'Erreur lors de la vérification des colonnes'
    ];
}

// ============================================================================
// 2. VÉRIFICATION DES COMPTES UTILISATEURS
// ============================================================================

$diagnostics['users'] = [
    'title' => 'Comptes Utilisateurs',
    'checks' => []
];

try {
    $count_stmt = $pdo->query("SELECT COUNT(*) as total FROM utilisateurs");
    $result = $count_stmt->fetch();
    $total_users = $result['total'];
    
    $diagnostics['users']['checks']['total_count'] = [
        'status' => $total_users > 0 ? 'success' : 'warning',
        'message' => "Nombre total d'utilisateurs: {$total_users}",
        'data' => $total_users
    ];
    
    if ($total_users === 0) {
        $warnings[] = 'Aucun utilisateur trouvé dans la base de données';
    }
} catch (Exception $e) {
    $diagnostics['users']['checks']['total_count'] = [
        'status' => 'error',
        'message' => 'Erreur lors du comptage des utilisateurs'
    ];
}

// Vérifier les comptes apprenants
try {
    $stmt = $pdo->query("SELECT id, email, prenom, nom, role FROM utilisateurs WHERE role='apprenant'");
    $apprentis = $stmt->fetchAll();
    
    $diagnostics['users']['checks']['apprenant_count'] = [
        'status' => count($apprentis) > 0 ? 'success' : 'warning',
        'message' => 'Nombre de comptes apprenant: ' . count($apprentis),
        'data' => $apprentis
    ];
    
    if (count($apprentis) === 0) {
        $warnings[] = 'Aucun compte apprenant trouvé';
    }
} catch (Exception $e) {
    $diagnostics['users']['checks']['apprenant_count'] = [
        'status' => 'error',
        'message' => 'Erreur lors de la récupération des apprenants'
    ];
}

// Vérifier les comptes formateurs
try {
    $stmt = $pdo->query("SELECT id, email, prenom, nom, role FROM utilisateurs WHERE role='formateur'");
    $formateurs = $stmt->fetchAll();
    
    $diagnostics['users']['checks']['formateur_count'] = [
        'status' => count($formateurs) > 0 ? 'success' : 'warning',
        'message' => 'Nombre de comptes formateur: ' . count($formateurs),
        'data' => $formateurs
    ];
} catch (Exception $e) {
    $diagnostics['users']['checks']['formateur_count'] = [
        'status' => 'error',
        'message' => 'Erreur lors de la récupération des formateurs'
    ];
}

// ============================================================================
// 3. VÉRIFICATION DES FONCTIONS D'AUTHENTIFICATION
// ============================================================================

$diagnostics['auth_functions'] = [
    'title' => 'Fonctions d\'Authentification',
    'checks' => []
];

// Tester la fonction hashPassword
try {
    $test_hash = hashPassword('password123');
    if (!empty($test_hash) && strlen($test_hash) > 20) {
        $diagnostics['auth_functions']['checks']['hash_function'] = [
            'status' => 'success',
            'message' => 'Fonction hashPassword() fonctionne',
            'data' => ['hash_length' => strlen($test_hash)]
        ];
    } else {
        $diagnostics['auth_functions']['checks']['hash_function'] = [
            'status' => 'error',
            'message' => 'hashPassword() retourne une valeur invalide'
        ];
        $errors[] = 'La fonction hashPassword() ne fonctionne pas correctement';
    }
} catch (Exception $e) {
    $diagnostics['auth_functions']['checks']['hash_function'] = [
        'status' => 'error',
        'message' => 'Erreur: ' . $e->getMessage()
    ];
    $errors[] = 'Erreur dans la fonction hashPassword()';
}

// Tester la fonction verifyPassword
try {
    $password = 'test_password_123';
    $hash = hashPassword($password);
    $is_valid = verifyPassword($password, $hash);
    $is_invalid = verifyPassword('wrong_password', $hash);
    
    if ($is_valid && !$is_invalid) {
        $diagnostics['auth_functions']['checks']['verify_function'] = [
            'status' => 'success',
            'message' => 'Fonction verifyPassword() fonctionne correctement'
        ];
    } else {
        $diagnostics['auth_functions']['checks']['verify_function'] = [
            'status' => 'error',
            'message' => 'verifyPassword() ne valide pas correctement',
            'data' => ['valid_check' => $is_valid, 'invalid_check' => $is_invalid]
        ];
        $errors[] = 'La fonction verifyPassword() ne fonctionne pas correctement';
    }
} catch (Exception $e) {
    $diagnostics['auth_functions']['checks']['verify_function'] = [
        'status' => 'error',
        'message' => 'Erreur: ' . $e->getMessage()
    ];
}

// ============================================================================
// 4. VÉRIFICATION DES SESSIONS
// ============================================================================

$diagnostics['sessions'] = [
    'title' => 'Gestion des Sessions',
    'checks' => []
];

// Vérifier le statut de la session
$session_status = session_status();
$diagnostics['sessions']['checks']['session_status'] = [
    'status' => 'info',
    'message' => 'Statut de session: ' . ($session_status === PHP_SESSION_ACTIVE ? 'ACTIVE' : 'INACTIVE'),
    'data' => ['status_code' => $session_status]
];

// Vérifier la configuration des sessions
$diagnostics['sessions']['checks']['session_config'] = [
    'status' => 'info',
    'message' => 'Configuration des sessions',
    'data' => [
        'SESSION_NAME' => SESSION_NAME,
        'SESSION_TIMEOUT' => SESSION_TIMEOUT,
        'SESSION_HTTPONLY' => SESSION_HTTPONLY,
        'SESSION_SECURE' => SESSION_SECURE
    ]
];

// ============================================================================
// 5. TEST DE CONNEXION SIMULÉ
// ============================================================================

$diagnostics['login_test'] = [
    'title' => 'Test de Connexion Simulé',
    'checks' => []
];

if (!empty($apprentis)) {
    $test_user = $apprentis[0];
    $diagnostics['login_test']['checks']['test_user'] = [
        'status' => 'info',
        'message' => 'Utilisation du compte apprenant: ' . $test_user['email'],
        'data' => $test_user
    ];
    
    // Note: Nous ne testons pas avec un vrai mot de passe ici pour des raisons de sécurité
    $diagnostics['login_test']['checks']['note'] = [
        'status' => 'warning',
        'message' => 'Pour tester la connexion réelle, utilisez le formulaire d\'authentification'
    ];
} else {
    $diagnostics['login_test']['checks']['no_test_user'] = [
        'status' => 'error',
        'message' => 'Aucun compte apprenant pour faire le test'
    ];
}

// ============================================================================
// 6. VÉRIFICATION DES FICHIERS
// ============================================================================

$diagnostics['files'] = [
    'title' => 'Fichiers Requis',
    'checks' => []
];

$required_files = [
    'backend/api/login.php' => __DIR__ . '/../backend/api/login.php',
    'backend/api/session.php' => __DIR__ . '/../backend/api/session.php',
    'backend/includes/config.php' => __DIR__ . '/../backend/includes/config.php',
    'src/js/auth.js' => __DIR__ . '/../src/js/auth.js'
];

foreach ($required_files as $name => $path) {
    $exists = file_exists($path);
    $diagnostics['files']['checks'][$name] = [
        'status' => $exists ? 'success' : 'error',
        'message' => $exists ? "Fichier trouvé: $name" : "Fichier manquant: $name",
        'path' => $path
    ];
    
    if (!$exists) {
        $errors[] = "Fichier manquant: $name";
    }
}

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Diagnostic - Connexion Apprenants</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            background: white;
            border-radius: 10px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
            overflow: hidden;
        }
        
        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }
        
        .header h1 {
            font-size: 28px;
            margin-bottom: 10px;
        }
        
        .content {
            padding: 30px;
        }
        
        .section {
            margin-bottom: 40px;
        }
        
        .section h2 {
            font-size: 20px;
            color: #333;
            margin-bottom: 20px;
            border-bottom: 3px solid #667eea;
            padding-bottom: 10px;
        }
        
        .check-item {
            padding: 15px;
            margin-bottom: 15px;
            border-left: 4px solid #ccc;
            border-radius: 4px;
            background: #f9f9f9;
        }
        
        .check-item.success {
            border-left-color: #27ae60;
            background: #d5f4e6;
        }
        
        .check-item.error {
            border-left-color: #e74c3c;
            background: #fadbd8;
        }
        
        .check-item.warning {
            border-left-color: #f39c12;
            background: #fdebd0;
        }
        
        .check-item.info {
            border-left-color: #3498db;
            background: #d6eaf8;
        }
        
        .check-item h3 {
            font-size: 14px;
            color: #333;
            margin-bottom: 5px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .check-item .status-badge {
            display: inline-block;
            padding: 3px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
            text-transform: uppercase;
        }
        
        .check-item.success .status-badge {
            background: #27ae60;
            color: white;
        }
        
        .check-item.error .status-badge {
            background: #e74c3c;
            color: white;
        }
        
        .check-item.warning .status-badge {
            background: #f39c12;
            color: white;
        }
        
        .check-item.info .status-badge {
            background: #3498db;
            color: white;
        }
        
        .check-item p {
            font-size: 14px;
            color: #555;
            margin-bottom: 10px;
        }
        
        .check-item pre {
            background: #fff;
            padding: 10px;
            border-radius: 4px;
            overflow-x: auto;
            font-size: 12px;
            border: 1px solid #ddd;
        }
        
        .summary {
            padding: 20px;
            background: #ecf0f1;
            border-radius: 4px;
            margin-bottom: 30px;
        }
        
        .summary h3 {
            font-size: 16px;
            color: #333;
            margin-bottom: 15px;
        }
        
        .summary-item {
            display: flex;
            gap: 10px;
            align-items: center;
            font-size: 14px;
            margin-bottom: 10px;
        }
        
        .summary-item strong {
            min-width: 100px;
        }
        
        .alert {
            padding: 15px;
            border-radius: 4px;
            margin-bottom: 10px;
            display: flex;
            gap: 10px;
            align-items: center;
        }
        
        .alert.error {
            background: #fadbd8;
            border-left: 4px solid #e74c3c;
            color: #c0392b;
        }
        
        .alert.warning {
            background: #fdebd0;
            border-left: 4px solid #f39c12;
            color: #d68910;
        }
        
        .recommendations {
            background: #e8f4f8;
            border-left: 4px solid #3498db;
            padding: 20px;
            border-radius: 4px;
            margin-top: 30px;
        }
        
        .recommendations h3 {
            font-size: 16px;
            color: #2c3e50;
            margin-bottom: 15px;
        }
        
        .recommendations ol {
            margin-left: 20px;
        }
        
        .recommendations li {
            font-size: 14px;
            color: #34495e;
            margin-bottom: 10px;
            line-height: 1.6;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🔍 Diagnostic - Connexion Apprenants</h1>
            <p>Vérification complète du système d'authentification</p>
        </div>
        
        <div class="content">
            <!-- Résumé -->
            <div class="summary">
                <h3>📊 Résumé du Diagnostic</h3>
                <?php if (!empty($errors)): ?>
                    <div class="summary-item">
                        <strong>Erreurs:</strong>
                        <span style="color: #e74c3c; font-weight: bold;"><?php echo count($errors); ?></span>
                    </div>
                <?php endif; ?>
                <?php if (!empty($warnings)): ?>
                    <div class="summary-item">
                        <strong>Avertissements:</strong>
                        <span style="color: #f39c12; font-weight: bold;"><?php echo count($warnings); ?></span>
                    </div>
                <?php endif; ?>
                <div class="summary-item">
                    <strong>Statut global:</strong>
                    <span style="color: <?php echo empty($errors) ? '#27ae60' : '#e74c3c'; ?>; font-weight: bold;">
                        <?php echo empty($errors) ? '✓ Nominal' : '✗ Problèmes détectés'; ?>
                    </span>
                </div>
            </div>
            
            <!-- Alertes -->
            <?php if (!empty($errors)): ?>
                <div style="margin-bottom: 20px;">
                    <h3>❌ Erreurs Détectées</h3>
                    <?php foreach ($errors as $error): ?>
                        <div class="alert error">
                            <span>⚠️</span>
                            <span><?php echo htmlspecialchars($error); ?></span>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
            
            <?php if (!empty($warnings)): ?>
                <div style="margin-bottom: 20px;">
                    <h3>⚠️ Avertissements</h3>
                    <?php foreach ($warnings as $warning): ?>
                        <div class="alert warning">
                            <span>⚠️</span>
                            <span><?php echo htmlspecialchars($warning); ?></span>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
            
            <!-- Sections de diagnostic -->
            <?php foreach ($diagnostics as $section_key => $section): ?>
                <div class="section">
                    <h2><?php echo $section['title']; ?></h2>
                    
                    <?php foreach ($section['checks'] as $check_key => $check): ?>
                        <div class="check-item <?php echo $check['status']; ?>">
                            <h3>
                                <span class="status-badge"><?php echo ucfirst($check['status']); ?></span>
                                <?php echo htmlspecialchars($check['message']); ?>
                            </h3>
                            
                            <?php if (!empty($check['data'])): ?>
                                <p><strong>Détails:</strong></p>
                                <pre><?php echo json_encode($check['data'], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE); ?></pre>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endforeach; ?>
            
            <!-- Recommandations -->
            <div class="recommendations">
                <h3>💡 Recommandations</h3>
                <ol>
                    <li><strong>Vérifiez que la table utilisateurs est bien créée</strong> avec la commande:<br>
                        <code>mysql> DESCRIBE utilisateurs;</code>
                    </li>
                    <li><strong>Créez un compte apprenant de test</strong>:<br>
                        <code>mysql> INSERT INTO utilisateurs (prenom, nom, email, password, role) VALUES ('Test', 'Apprenant', 'test.apprenant@example.com', '$2y$10$...', 'apprenant');</code>
                    </li>
                    <li><strong>Testez la connexion</strong> avec les identifiants:<br>
                        Email: <code>test.apprenant@example.com</code><br>
                        Mot de passe: (celui que vous avez défini)
                    </li>
                    <li><strong>Vérifiez la console du navigateur</strong> (F12) pour voir les messages d'erreur détaillés.
                    </li>
                    <li><strong>Consultez les logs PHP</strong> à l'adresse:<br>
                        <code><?php echo php_ini_get('error_log') ?: 'Voir php.ini'; ?></code>
                    </li>
                </ol>
            </div>
        </div>
    </div>
</body>
</html>
