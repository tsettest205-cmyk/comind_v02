<?php
/**
 * ============================================================================
 * TEST DE CONNEXION INTERACTIF - Apprenants
 * ============================================================================
 * 
 * À ouvrir: http://localhost/comind_v02/tests/test-connexion-apprenant.php
 * 
 * Ce script permet de tester la connexion sans interface front-end
 */

require_once __DIR__ . '/../backend/includes/config.php';

$test_results = [];
$error_messages = [];

// Obtenir les informations du formulaire
$action = $_GET['action'] ?? $_POST['action'] ?? null;
$email = $_POST['email'] ?? '';
$password = $_POST['password'] ?? '';
$selected_user = $_GET['user_id'] ?? null;

// ============================================================================
// 1. RÉCUPÉRER TOUS LES UTILISATEURS APPRENANTS
// ============================================================================

$apprentis = [];
try {
    $stmt = $pdo->query("SELECT id, email, prenom, nom FROM utilisateurs WHERE role='apprenant' ORDER BY email");
    $apprentis = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    $error_messages[] = "Erreur lors de la récupération des apprentis: " . $e->getMessage();
}

// ============================================================================
// 2. TESTER LA CONNEXION
// ============================================================================

if ($action === 'test_login' && !empty($email) && !empty($password)) {
    $test_results[] = [
        'title' => 'Tentative de Connexion',
        'type' => 'info',
        'details' => [
            'Email' => $email,
            'Mot de passe' => '***' . substr($password, -2)
        ]
    ];
    
    // Vérifier les entrées
    if (empty($email)) {
        $test_results[] = [
            'title' => 'Validation Email',
            'type' => 'error',
            'message' => 'Email vide'
        ];
        $error_messages[] = 'Email vide';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $test_results[] = [
            'title' => 'Validation Email',
            'type' => 'error',
            'message' => 'Email invalide'
        ];
        $error_messages[] = 'Email invalide';
    } else {
        $test_results[] = [
            'title' => 'Validation Email',
            'type' => 'success',
            'message' => 'Email valide'
        ];
    }
    
    if (empty($password)) {
        $test_results[] = [
            'title' => 'Validation Mot de passe',
            'type' => 'error',
            'message' => 'Mot de passe vide'
        ];
        $error_messages[] = 'Mot de passe vide';
    } elseif (strlen($password) < 6) {
        $test_results[] = [
            'title' => 'Validation Mot de passe',
            'type' => 'error',
            'message' => 'Mot de passe trop court (moins de 6 caractères)'
        ];
        $error_messages[] = 'Mot de passe trop court';
    } else {
        $test_results[] = [
            'title' => 'Validation Mot de passe',
            'type' => 'success',
            'message' => 'Mot de passe valide'
        ];
    }
    
    // Chercher l'utilisateur
    if (empty($error_messages)) {
        try {
            $stmt = $pdo->prepare("SELECT id, email, prenom, nom, password, role, actif FROM utilisateurs WHERE email = ?");
            $stmt->execute([$email]);
            
            if ($stmt->rowCount() === 0) {
                $test_results[] = [
                    'title' => 'Recherche Utilisateur',
                    'type' => 'error',
                    'message' => 'Utilisateur non trouvé'
                ];
                $error_messages[] = 'Utilisateur non trouvé avec cet email';
            } else {
                $user = $stmt->fetch();
                
                $test_results[] = [
                    'title' => 'Recherche Utilisateur',
                    'type' => 'success',
                    'message' => 'Utilisateur trouvé',
                    'details' => [
                        'ID' => $user['id'],
                        'Prénom' => $user['prenom'],
                        'Nom' => $user['nom'],
                        'Rôle' => $user['role'],
                        'Actif' => $user['actif'] ? 'Oui' : 'Non'
                    ]
                ];
                
                // Vérifier si le compte est actif
                if (!$user['actif']) {
                    $test_results[] = [
                        'title' => 'Vérification du Compte',
                        'type' => 'error',
                        'message' => 'Compte désactivé'
                    ];
                    $error_messages[] = 'Compte désactivé';
                } else {
                    $test_results[] = [
                        'title' => 'Vérification du Compte',
                        'type' => 'success',
                        'message' => 'Compte actif'
                    ];
                }
                
                // Vérifier le rôle
                if ($user['role'] !== 'apprenant') {
                    $test_results[] = [
                        'title' => 'Vérification du Rôle',
                        'type' => 'warning',
                        'message' => "Compte de type '{$user['role']}' (pas apprenant)"
                    ];
                } else {
                    $test_results[] = [
                        'title' => 'Vérification du Rôle',
                        'type' => 'success',
                        'message' => 'Compte apprenant'
                    ];
                }
                
                // Vérifier le mot de passe
                if (verifyPassword($password, $user['password'])) {
                    $test_results[] = [
                        'title' => 'Vérification du Mot de Passe',
                        'type' => 'success',
                        'message' => 'Mot de passe correct'
                    ];
                    
                    // Simuler la connexion
                    $_SESSION['test_user_id'] = $user['id'];
                    $_SESSION['test_user_email'] = $user['email'];
                    $_SESSION['test_user_role'] = $user['role'];
                    
                    $test_results[] = [
                        'title' => 'Session Simulée',
                        'type' => 'success',
                        'message' => 'Session créée',
                        'details' => [
                            'user_id' => $user['id'],
                            'user_email' => $user['email'],
                            'user_role' => $user['role'],
                            'user_prenom' => $user['prenom'],
                            'user_nom' => $user['nom']
                        ]
                    ];
                    
                    $test_results[] = [
                        'title' => 'Résultat Final',
                        'type' => 'success',
                        'message' => '✓ Connexion réussie (simulation)',
                        'details' => [
                            'Utilisateur' => $user['prenom'] . ' ' . $user['nom'],
                            'Email' => $user['email'],
                            'Rôle' => $user['role'],
                            'Redirection' => $user['role'] === 'formateur' ? 'pages/dashboard.html' : 'index.html'
                        ]
                    ];
                } else {
                    $test_results[] = [
                        'title' => 'Vérification du Mot de Passe',
                        'type' => 'error',
                        'message' => 'Mot de passe incorrect',
                        'details' => [
                            'Hash stocké' => substr($user['password'], 0, 30) . '...',
                            'Algo' => 'BCRYPT'
                        ]
                    ];
                    $error_messages[] = 'Mot de passe incorrect';
                }
            }
        } catch (Exception $e) {
            $test_results[] = [
                'title' => 'Erreur',
                'type' => 'error',
                'message' => 'Erreur lors de la requête: ' . $e->getMessage()
            ];
            $error_messages[] = $e->getMessage();
        }
    }
}

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test Connexion Apprenants</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }
        
        .container {
            max-width: 1000px;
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
        
        .form-section {
            background: #f9f9f9;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 30px;
        }
        
        .form-section h2 {
            font-size: 18px;
            color: #333;
            margin-bottom: 15px;
        }
        
        .form-group {
            margin-bottom: 15px;
        }
        
        .form-group label {
            display: block;
            font-weight: bold;
            margin-bottom: 5px;
            color: #333;
        }
        
        .form-group input,
        .form-group select {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 14px;
        }
        
        .form-group input:focus,
        .form-group select:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 5px rgba(102, 126, 234, 0.3);
        }
        
        .form-actions {
            display: flex;
            gap: 10px;
            margin-top: 20px;
        }
        
        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            font-weight: bold;
            cursor: pointer;
            font-size: 14px;
            transition: all 0.3s ease;
        }
        
        .btn-primary {
            background: #667eea;
            color: white;
        }
        
        .btn-primary:hover {
            background: #5568d3;
        }
        
        .btn-secondary {
            background: #e0e0e0;
            color: #333;
        }
        
        .btn-secondary:hover {
            background: #d0d0d0;
        }
        
        .results-section {
            margin-top: 30px;
        }
        
        .results-section h2 {
            font-size: 18px;
            color: #333;
            margin-bottom: 15px;
        }
        
        .test-result {
            padding: 15px;
            margin-bottom: 15px;
            border-left: 4px solid #ccc;
            border-radius: 4px;
            background: #f9f9f9;
        }
        
        .test-result.success {
            border-left-color: #27ae60;
            background: #d5f4e6;
        }
        
        .test-result.error {
            border-left-color: #e74c3c;
            background: #fadbd8;
        }
        
        .test-result.warning {
            border-left-color: #f39c12;
            background: #fdebd0;
        }
        
        .test-result.info {
            border-left-color: #3498db;
            background: #d6eaf8;
        }
        
        .test-result h3 {
            font-size: 14px;
            color: #333;
            margin-bottom: 5px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .test-result .badge {
            display: inline-block;
            padding: 3px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: bold;
            text-transform: uppercase;
        }
        
        .test-result.success .badge {
            background: #27ae60;
            color: white;
        }
        
        .test-result.error .badge {
            background: #e74c3c;
            color: white;
        }
        
        .test-result.warning .badge {
            background: #f39c12;
            color: white;
        }
        
        .test-result.info .badge {
            background: #3498db;
            color: white;
        }
        
        .test-result p {
            font-size: 14px;
            color: #555;
            margin-bottom: 10px;
        }
        
        .test-result ul {
            margin-left: 20px;
            font-size: 13px;
            color: #666;
        }
        
        .test-result li {
            margin-bottom: 5px;
        }
        
        .users-list {
            background: #f0f0f0;
            border-radius: 4px;
            padding: 10px;
            margin-top: 10px;
        }
        
        .user-item {
            padding: 8px;
            background: white;
            border-radius: 4px;
            margin-bottom: 8px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .user-item input[type="radio"] {
            width: auto;
        }
        
        .user-item label {
            flex: 1;
            margin: 0;
            font-weight: normal;
            cursor: pointer;
        }
        
        .info-box {
            background: #e8f4f8;
            border-left: 4px solid #3498db;
            padding: 15px;
            border-radius: 4px;
            margin-bottom: 20px;
            color: #2c3e50;
        }
        
        .info-box strong {
            color: #1a5276;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🧪 Test de Connexion Apprenants</h1>
            <p>Testez la connexion sans interface front-end</p>
        </div>
        
        <div class="content">
            <!-- Message informatif -->
            <div class="info-box">
                <strong>ℹ️ Comment utiliser:</strong><br>
                1. Sélectionnez un compte apprenant ci-dessous<br>
                2. Entrez le mot de passe<br>
                3. Cliquez sur "Tester la Connexion"<br>
                4. Consultez les résultats détaillés
            </div>
            
            <!-- Formulaire de test -->
            <div class="form-section">
                <h2>📝 Formulaire de Test</h2>
                <form method="POST" action="?action=test_login">
                    <input type="hidden" name="action" value="test_login">
                    
                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" id="email" name="email" placeholder="Entrez l'email" value="<?php echo htmlspecialchars($email); ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="password">Mot de passe</label>
                        <input type="password" id="password" name="password" placeholder="Entrez le mot de passe" value="<?php echo htmlspecialchars($password); ?>" required>
                    </div>
                    
                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">🧪 Tester la Connexion</button>
                        <button type="reset" class="btn btn-secondary">Effacer</button>
                    </div>
                </form>
            </div>
            
            <!-- Liste des utilisateurs apprenants -->
            <?php if (!empty($apprentis)): ?>
                <div class="form-section">
                    <h2>👥 Comptes Apprenants Disponibles</h2>
                    <p style="margin-bottom: 10px; color: #666;">Cliquez sur un email pour le remplir automatiquement:</p>
                    <div class="users-list">
                        <?php foreach ($apprentis as $user): ?>
                            <div class="user-item">
                                <label style="cursor: pointer;">
                                    <strong><?php echo htmlspecialchars($user['prenom'] . ' ' . $user['nom']); ?></strong>
                                    (<?php echo htmlspecialchars($user['email']); ?>)
                                    <script>
                                        document.addEventListener('click', function() {
                                            document.getElementById('email').value = '<?php echo htmlspecialchars($user['email']); ?>';
                                            document.getElementById('password').focus();
                                        });
                                    </script>
                                    <span style="cursor: pointer; padding: 5px 10px; background: #e0e0e0; border-radius: 4px; margin-left: 10px;"
                                        onclick="document.getElementById('email').value = '<?php echo htmlspecialchars($user['email']); ?>'; document.getElementById('password').focus();">
                                        Utiliser cet email
                                    </span>
                                </label>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php else: ?>
                <div class="form-section" style="background: #fadbd8; border-color: #e74c3c;">
                    <strong style="color: #c0392b;">⚠️ Aucun compte apprenant trouvé!</strong><br>
                    <p style="color: #c0392b; margin-top: 10px;">Créez d'abord un compte apprenant dans la base de données.</p>
                </div>
            <?php endif; ?>
            
            <!-- Résultats des tests -->
            <?php if (!empty($test_results)): ?>
                <div class="results-section">
                    <h2>📊 Résultats des Tests</h2>
                    
                    <?php if (!empty($error_messages)): ?>
                        <div style="background: #fadbd8; border-left: 4px solid #e74c3c; padding: 15px; border-radius: 4px; margin-bottom: 15px;">
                            <strong style="color: #c0392b;">❌ Erreurs détectées:</strong>
                            <ul style="margin-top: 10px; margin-left: 20px; color: #c0392b;">
                                <?php foreach ($error_messages as $error): ?>
                                    <li><?php echo htmlspecialchars($error); ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>
                    
                    <?php foreach ($test_results as $result): ?>
                        <div class="test-result <?php echo $result['type']; ?>">
                            <h3>
                                <span class="badge"><?php echo ucfirst($result['type']); ?></span>
                                <?php echo htmlspecialchars($result['title']); ?>
                            </h3>
                            <p><?php echo htmlspecialchars($result['message'] ?? ''); ?></p>
                            
                            <?php if (!empty($result['details'])): ?>
                                <ul>
                                    <?php foreach ($result['details'] as $key => $value): ?>
                                        <li>
                                            <strong><?php echo htmlspecialchars($key); ?>:</strong>
                                            <?php if (is_array($value)): ?>
                                                <pre style="margin-top: 5px; padding: 5px; background: rgba(0,0,0,0.05); border-radius: 3px; overflow-x: auto;"><?php echo json_encode($value, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE); ?></pre>
                                            <?php else: ?>
                                                <?php echo htmlspecialchars($value); ?>
                                            <?php endif; ?>
                                        </li>
                                    <?php endforeach; ?>
                                </ul>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
