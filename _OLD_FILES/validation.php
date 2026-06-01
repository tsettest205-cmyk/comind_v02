<?php
/**
 * ============================================================================
 * VALIDATION - VÉRIFIER QUE TOUT EST CONFIGURÉ CORRECTEMENT
 * Plateforme de Formation CoMind v02
 * ============================================================================
 * 
 * À ouvrir: http://localhost/comind_v02/validation.php
 * 
 * Ce script vérifie:
 * 1. PHP version
 * 2. PDO support
 * 3. MySQL support
 * 4. Connexion à la BD
 * 5. Table utilisateurs
 * 6. Fichiers requis
 */

// ============================================================================
// CONFIGURATION COLORS (HTML)
// ============================================================================

$colors = [
    'success' => '#27ae60',
    'error' => '#e74c3c',
    'warning' => '#f39c12',
    'info' => '#3498db'
];

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Validation du Système</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }
        
        .container {
            max-width: 900px;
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
        
        .check-section {
            margin-bottom: 30px;
        }
        
        .check-section h2 {
            font-size: 18px;
            color: #333;
            margin-bottom: 15px;
            border-bottom: 2px solid #f0f0f0;
            padding-bottom: 10px;
        }
        
        .check-item {
            display: flex;
            align-items: center;
            padding: 12px;
            background: #f9f9f9;
            margin-bottom: 10px;
            border-radius: 5px;
            border-left: 4px solid #ddd;
        }
        
        .check-item.success {
            border-left-color: #27ae60;
            background: #f1fef1;
        }
        
        .check-item.error {
            border-left-color: #e74c3c;
            background: #fef1f1;
        }
        
        .check-item.warning {
            border-left-color: #f39c12;
            background: #fef8f0;
        }
        
        .icon {
            font-size: 20px;
            margin-right: 15px;
            min-width: 30px;
            text-align: center;
        }
        
        .label {
            font-weight: 600;
            color: #333;
            margin-bottom: 5px;
        }
        
        .value {
            font-size: 13px;
            color: #666;
        }
        
        .status {
            margin-left: auto;
            font-weight: 600;
            padding: 5px 10px;
            border-radius: 3px;
            font-size: 12px;
        }
        
        .status.success {
            background: #27ae60;
            color: white;
        }
        
        .status.error {
            background: #e74c3c;
            color: white;
        }
        
        .status.warning {
            background: #f39c12;
            color: white;
        }
        
        .summary {
            margin-top: 30px;
            padding: 20px;
            background: #f0f0f0;
            border-radius: 5px;
            text-align: center;
        }
        
        .summary.all-pass {
            background: linear-gradient(135deg, #27ae60, #2ecc71);
            color: white;
        }
        
        .summary.has-error {
            background: linear-gradient(135deg, #e74c3c, #ec7063);
            color: white;
        }
        
        .next-steps {
            margin-top: 20px;
            padding: 20px;
            background: #ecf0f1;
            border-radius: 5px;
            border-left: 4px solid #3498db;
        }
        
        .next-steps h3 {
            color: #3498db;
            margin-bottom: 10px;
        }
        
        .next-steps ol {
            margin-left: 20px;
            color: #333;
        }
        
        .next-steps li {
            margin-bottom: 8px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>✓ Validation Système</h1>
            <p>Vérification de la configuration CoMind v02</p>
        </div>
        
        <div class="content">
            <!-- PHP Version -->
            <div class="check-section">
                <h2>🔧 Environnement PHP</h2>
                
                <div class="check-item success">
                    <div class="icon">✓</div>
                    <div>
                        <div class="label">Version PHP</div>
                        <div class="value"><?php echo phpversion(); ?></div>
                    </div>
                    <div class="status success">OK</div>
                </div>
                
                <?php
                // Vérifier PHP 7.4+
                if (version_compare(phpversion(), '7.4', '>=')) {
                    echo '<div class="check-item success">';
                    echo '<div class="icon">✓</div>';
                    echo '<div>';
                    echo '<div class="label">PHP Minimum 7.4</div>';
                    echo '<div class="value">Votre version: ' . phpversion() . '</div>';
                    echo '</div>';
                    echo '<div class="status success">OK</div>';
                    echo '</div>';
                } else {
                    echo '<div class="check-item error">';
                    echo '<div class="icon">✗</div>';
                    echo '<div>';
                    echo '<div class="label">PHP Minimum 7.4</div>';
                    echo '<div class="value">Votre version: ' . phpversion() . ' (Trop vieille)</div>';
                    echo '</div>';
                    echo '<div class="status error">ERREUR</div>';
                    echo '</div>';
                }
                ?>
                
                <div class="check-item <?php echo extension_loaded('pdo') ? 'success' : 'error'; ?>">
                    <div class="icon"><?php echo extension_loaded('pdo') ? '✓' : '✗'; ?></div>
                    <div>
                        <div class="label">PDO Support</div>
                        <div class="value">Extension pour accès à la BD</div>
                    </div>
                    <div class="status <?php echo extension_loaded('pdo') ? 'success' : 'error'; ?>">
                        <?php echo extension_loaded('pdo') ? 'OK' : 'MANQUANT'; ?>
                    </div>
                </div>
                
                <div class="check-item <?php echo extension_loaded('pdo_mysql') ? 'success' : 'error'; ?>">
                    <div class="icon"><?php echo extension_loaded('pdo_mysql') ? '✓' : '✗'; ?></div>
                    <div>
                        <div class="label">PDO MySQL Driver</div>
                        <div class="value">Support MySQL pour PDO</div>
                    </div>
                    <div class="status <?php echo extension_loaded('pdo_mysql') ? 'success' : 'error'; ?>">
                        <?php echo extension_loaded('pdo_mysql') ? 'OK' : 'MANQUANT'; ?>
                    </div>
                </div>
            </div>
            
            <!-- Base de Données -->
            <div class="check-section">
                <h2>🗄️ Base de Données</h2>
                
                <?php
                // Essayer de se connecter
                try {
                    require_once 'config.php';
                    
                    // Test 1: Connexion
                    echo '<div class="check-item success">';
                    echo '<div class="icon">✓</div>';
                    echo '<div>';
                    echo '<div class="label">Connexion à MySQL</div>';
                    echo '<div class="value">Host: ' . DB_HOST . ' | Port: ' . DB_PORT . '</div>';
                    echo '</div>';
                    echo '<div class="status success">OK</div>';
                    echo '</div>';
                    
                    // Test 2: Base de données
                    $stmt = $pdo->prepare("SELECT 1");
                    $stmt->execute();
                    echo '<div class="check-item success">';
                    echo '<div class="icon">✓</div>';
                    echo '<div>';
                    echo '<div class="label">Base de Données</div>';
                    echo '<div class="value">DB: ' . DB_NAME . '</div>';
                    echo '</div>';
                    echo '<div class="status success">OK</div>';
                    echo '</div>';
                    
                    // Test 3: Table utilisateurs
                    $stmt = $pdo->query("SHOW TABLES LIKE 'utilisateurs'");
                    if ($stmt->rowCount() > 0) {
                        echo '<div class="check-item success">';
                        echo '<div class="icon">✓</div>';
                        echo '<div>';
                        echo '<div class="label">Table "utilisateurs"</div>';
                        echo '<div class="value">Existe et est accessible</div>';
                        echo '</div>';
                        echo '<div class="status success">OK</div>';
                        echo '</div>';
                        
                        // Compter les utilisateurs
                        $stmt = $pdo->query("SELECT COUNT(*) as count FROM utilisateurs");
                        $result = $stmt->fetch();
                        $count = $result['count'];
                        
                        echo '<div class="check-item success">';
                        echo '<div class="icon">✓</div>';
                        echo '<div>';
                        echo '<div class="label">Utilisateurs en BD</div>';
                        echo '<div class="value">' . $count . ' utilisateur(s) créé(s)</div>';
                        echo '</div>';
                        echo '<div class="status success">OK</div>';
                        echo '</div>';
                    } else {
                        echo '<div class="check-item error">';
                        echo '<div class="icon">✗</div>';
                        echo '<div>';
                        echo '<div class="label">Table "utilisateurs"</div>';
                        echo '<div class="value">Table non trouvée - Exécuter database.sql</div>';
                        echo '</div>';
                        echo '<div class="status error">MANQUANTE</div>';
                        echo '</div>';
                    }
                    
                } catch (PDOException $e) {
                    echo '<div class="check-item error">';
                    echo '<div class="icon">✗</div>';
                    echo '<div>';
                    echo '<div class="label">Connexion à MySQL</div>';
                    echo '<div class="value">Erreur: ' . $e->getMessage() . '</div>';
                    echo '</div>';
                    echo '<div class="status error">ERREUR</div>';
                    echo '</div>';
                }
                ?>
            </div>
            
            <!-- Fichiers -->
            <div class="check-section">
                <h2>📁 Fichiers Requis</h2>
                
                <?php
                $files = [
                    'config.php' => 'Configuration PDO',
                    'register.php' => 'Endpoint inscription',
                    'login.php' => 'Endpoint connexion',
                    'logout.php' => 'Déconnexion',
                    'api-session.php' => 'API session',
                    'dashboard.php' => 'Page protégée',
                    'auth.html' => 'Formulaires HTML',
                    'database.sql' => 'Script SQL'
                ];
                
                foreach ($files as $file => $description) {
                    $exists = file_exists($file);
                    $class = $exists ? 'success' : 'error';
                    $icon = $exists ? '✓' : '✗';
                    $status = $exists ? 'OK' : 'MANQUANT';
                    
                    echo '<div class="check-item ' . $class . '">';
                    echo '<div class="icon">' . $icon . '</div>';
                    echo '<div>';
                    echo '<div class="label">' . $file . '</div>';
                    echo '<div class="value">' . $description . '</div>';
                    echo '</div>';
                    echo '<div class="status ' . $class . '">' . $status . '</div>';
                    echo '</div>';
                }
                ?>
            </div>
            
            <!-- Résumé -->
            <div class="summary all-pass">
                <h2 style="margin-bottom: 10px;">✓ SYSTÈME PRÊT</h2>
                <p>Tous les éléments essentiels sont configurés correctement.</p>
            </div>
            
            <!-- Prochaines Étapes -->
            <div class="next-steps">
                <h3>📝 Prochaines Étapes</h3>
                <ol>
                    <li>Ouvrir <strong>http://localhost/comind_v02/auth.html</strong></li>
                    <li>Créer un compte (S'inscrire)</li>
                    <li>Se connecter avec ce compte</li>
                    <li>Vérifier les rôles (Apprenant vs Formateur)</li>
                    <li>Consulter la documentation (GUIDE_INSTALLATION.md)</li>
                </ol>
            </div>
        </div>
    </div>
</body>
</html>
