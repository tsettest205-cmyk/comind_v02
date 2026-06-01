<?php
/**
 * Test de Connexion PHP-MySQL
 * Vérifie la configuration et la connexion à la base de données
 */

// Récupérer la configuration
require_once 'config.php';

$results = [
    'php' => PHP_VERSION,
    'apache' => $_SERVER['SERVER_SOFTWARE'] ?? 'Unknown',
    'database' => [],
];

// Test 1: Vérifier la connexion PDO
try {
    $results['database']['connected'] = true;
    $results['database']['message'] = '✅ Connexion à la base de données réussie !';
    
    // Test 2: Vérifier la table utilisateurs
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM utilisateurs");
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    $results['database']['users_count'] = $row['count'];
    $results['database']['table'] = '✅ Table "utilisateurs" existe';
    
    // Test 3: Obtenir les informations de la base
    $stmt = $pdo->query("SELECT DATABASE() as db_name");
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    $results['database']['database_name'] = $row['db_name'];
    
} catch (PDOException $e) {
    $results['database']['connected'] = false;
    $results['database']['error'] = '❌ ' . $e->getMessage();
}

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test de Connexion PHP-MySQL</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .container {
            background: white;
            border-radius: 10px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
            padding: 40px;
            max-width: 600px;
            width: 100%;
        }

        h1 {
            color: #333;
            margin-bottom: 30px;
            text-align: center;
            font-size: 28px;
        }

        .section {
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 1px solid #eee;
        }

        .section:last-child {
            border-bottom: none;
        }

        .section-title {
            font-size: 16px;
            font-weight: 600;
            color: #667eea;
            margin-bottom: 15px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .info-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
            padding: 10px;
            background: #f5f5f5;
            border-radius: 5px;
        }

        .info-label {
            font-weight: 600;
            color: #555;
        }

        .info-value {
            color: #333;
            text-align: right;
        }

        .status {
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 10px;
        }

        .status.success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .status.error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        .status.warning {
            background: #fff3cd;
            color: #856404;
            border: 1px solid #ffeeba;
        }

        .footer {
            text-align: center;
            margin-top: 30px;
            color: #999;
            font-size: 12px;
        }

        .actions {
            display: flex;
            gap: 10px;
            justify-content: center;
            margin-top: 20px;
        }

        a {
            padding: 10px 20px;
            border-radius: 5px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s;
        }

        .btn-primary {
            background: #667eea;
            color: white;
        }

        .btn-primary:hover {
            background: #5568d3;
        }

        .btn-secondary {
            background: #f0f0f0;
            color: #333;
            border: 1px solid #ddd;
        }

        .btn-secondary:hover {
            background: #e0e0e0;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🔗 Test de Connexion PHP-MySQL</h1>

        <!-- PHP Section -->
        <div class="section">
            <div class="section-title">📦 Configuration PHP</div>
            <div class="info-row">
                <span class="info-label">Version PHP</span>
                <span class="info-value"><?php echo $results['php']; ?></span>
            </div>
            <div class="info-row">
                <span class="info-label">Serveur Web</span>
                <span class="info-value"><?php echo $results['apache']; ?></span>
            </div>
        </div>

        <!-- Database Section -->
        <div class="section">
            <div class="section-title">🗄️ Base de Données</div>
            
            <?php if ($results['database']['connected']): ?>
                <div class="status success">
                    ✅ <?php echo $results['database']['message']; ?>
                </div>
                
                <div class="info-row">
                    <span class="info-label">Base de Données</span>
                    <span class="info-value"><?php echo $results['database']['database_name'] ?? 'N/A'; ?></span>
                </div>

                <div class="info-row">
                    <span class="info-label">Table "utilisateurs"</span>
                    <span class="info-value"><?php echo $results['database']['table']; ?></span>
                </div>

                <div class="info-row">
                    <span class="info-label">Nombre d'utilisateurs</span>
                    <span class="info-value"><?php echo $results['database']['users_count'] ?? 0; ?></span>
                </div>

            <?php else: ?>
                <div class="status error">
                    ❌ Erreur de Connexion
                </div>
                <p style="color: #721c24; margin-top: 10px;">
                    <strong>Problème:</strong><br>
                    <?php echo $results['database']['error']; ?>
                </p>

                <div class="status warning" style="margin-top: 20px;">
                    <strong>Solutions à vérifier:</strong>
                    <ul style="margin-left: 20px; margin-top: 10px;">
                        <li>✓ XAMPP Apache est démarré</li>
                        <li>✓ XAMPP MySQL est démarré</li>
                        <li>✓ La base "comind_v02" existe dans MySQL</li>
                        <li>✓ Les paramètres dans config.php sont corrects</li>
                        <li>✓ Le fichier database.sql a été exécuté</li>
                    </ul>
                </div>
            <?php endif; ?>
        </div>

        <!-- Configuration Details -->
        <div class="section">
            <div class="section-title">⚙️ Configuration Détaillée</div>
            <div class="info-row">
                <span class="info-label">Host</span>
                <span class="info-value"><?php echo defined('DB_HOST') ? DB_HOST : 'N/A'; ?></span>
            </div>
            <div class="info-row">
                <span class="info-label">Port</span>
                <span class="info-value"><?php echo defined('DB_PORT') ? DB_PORT : 'N/A'; ?></span>
            </div>
            <div class="info-row">
                <span class="info-label">Base de Données</span>
                <span class="info-value"><?php echo defined('DB_NAME') ? DB_NAME : 'N/A'; ?></span>
            </div>
            <div class="info-row">
                <span class="info-label">Utilisateur</span>
                <span class="info-value"><?php echo defined('DB_USER') ? DB_USER : 'N/A'; ?></span>
            </div>
        </div>

        <!-- Actions -->
        <div class="actions">
            <a href="javascript:location.reload()" class="btn-primary">🔄 Rafraîchir</a>
            <a href="auth.html" class="btn-secondary">→ Aller à l'authentification</a>
        </div>

        <div class="footer">
            <p>Test de connexion - Système COMIND v2.0</p>
            <p>Assurez-vous que XAMPP (Apache + MySQL) est démarré</p>
        </div>
    </div>
</body>
</html>
