<?php
/**
 * Créer un utilisateur de test pour les démonstrations
 */

require_once 'config.php';

// Données de test
$testUsers = [
    [
        'prenom' => 'Jean',
        'nom' => 'Dupont',
        'email' => 'jean@example.com',
        'password' => 'password123',
        'role' => 'apprenant'
    ],
    [
        'prenom' => 'Marie',
        'nom' => 'Martin',
        'email' => 'marie@example.com',
        'password' => 'password123',
        'role' => 'formateur'
    ]
];

$results = [];

try {
    foreach ($testUsers as $user) {
        // Vérifier si l'utilisateur existe déjà
        $checkStmt = $pdo->prepare("SELECT id FROM utilisateurs WHERE email = ?");
        $checkStmt->execute([$user['email']]);
        
        if ($checkStmt->rowCount() > 0) {
            $results[$user['email']] = [
                'status' => 'exists',
                'message' => 'Utilisateur déjà existant'
            ];
        } else {
            // Créer l'utilisateur
            $hashedPassword = password_hash($user['password'], PASSWORD_BCRYPT);
            
            $stmt = $pdo->prepare("
                INSERT INTO utilisateurs (prenom, nom, email, password, role)
                VALUES (?, ?, ?, ?, ?)
            ");
            
            if ($stmt->execute([
                $user['prenom'],
                $user['nom'],
                $user['email'],
                $hashedPassword,
                $user['role']
            ])) {
                $results[$user['email']] = [
                    'status' => 'created',
                    'message' => 'Utilisateur créé avec succès',
                    'password' => $user['password'],
                    'role' => $user['role']
                ];
            }
        }
    }
} catch (Exception $e) {
    $results['error'] = $e->getMessage();
}

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Configuration des Utilisateurs de Test</title>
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
            max-width: 700px;
            width: 100%;
        }

        h1 {
            color: #333;
            margin-bottom: 30px;
            text-align: center;
            font-size: 28px;
        }

        .status {
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
        }

        .status.error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        .user-card {
            border: 1px solid #eee;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 20px;
            background: #f9f9f9;
        }

        .user-card.created {
            border-left: 4px solid #28a745;
            background: #f0f8f4;
        }

        .user-card.exists {
            border-left: 4px solid #ffc107;
            background: #fffbf0;
        }

        .user-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
        }

        .user-name {
            font-size: 18px;
            font-weight: 600;
            color: #333;
        }

        .badge {
            display: inline-block;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
        }

        .badge.apprenant {
            background: #d1ecf1;
            color: #0c5460;
        }

        .badge.formateur {
            background: #d4edda;
            color: #155724;
        }

        .user-info {
            margin-bottom: 10px;
        }

        .info-row {
            display: flex;
            justify-content: space-between;
            padding: 8px 0;
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
        }

        .info-label {
            font-weight: 600;
            color: #666;
        }

        .info-value {
            color: #333;
            font-family: 'Courier New', monospace;
            background: white;
            padding: 4px 8px;
            border-radius: 3px;
        }

        .status-message {
            margin-top: 10px;
            padding: 8px 12px;
            border-radius: 4px;
            font-size: 14px;
        }

        .created-message {
            background: #d4edda;
            color: #155724;
        }

        .exists-message {
            background: #fff3cd;
            color: #856404;
        }

        .actions {
            display: flex;
            gap: 10px;
            justify-content: center;
            margin-top: 30px;
        }

        a {
            padding: 12px 24px;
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

        .copy-btn {
            background: #e9ecef;
            color: #333;
            border: 1px solid #ddd;
            padding: 4px 8px;
            border-radius: 3px;
            cursor: pointer;
            font-size: 12px;
            font-weight: 600;
        }

        .copy-btn:hover {
            background: #dee2e6;
        }

        .footer {
            text-align: center;
            margin-top: 30px;
            color: #999;
            font-size: 12px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>👥 Configuration des Utilisateurs de Test</h1>

        <?php if (isset($results['error'])): ?>
            <div class="status error">
                <strong>❌ Erreur:</strong> <?php echo $results['error']; ?>
            </div>
        <?php endif; ?>

        <div class="user-info" style="margin-bottom: 30px; padding: 15px; background: #e7f3ff; border-radius: 8px; border-left: 4px solid #0066cc;">
            <p style="color: #0066cc; font-weight: 600; margin-bottom: 10px;">💡 Les utilisateurs suivants sont maintenant disponibles:</p>
            <p style="color: #333; font-size: 14px;">Vous pouvez vous connecter avec n'importe quel compte ci-dessous</p>
        </div>

        <?php foreach ($results as $email => $result): ?>
            <?php if (is_array($result)): ?>
                <div class="user-card <?php echo $result['status']; ?>">
                    <div class="user-header">
                        <div class="user-name">
                            📧 <?php echo $email; ?>
                        </div>
                        <?php if (isset($result['role'])): ?>
                            <span class="badge <?php echo $result['role']; ?>">
                                <?php echo ucfirst($result['role']); ?>
                            </span>
                        <?php endif; ?>
                    </div>

                    <div class="user-info">
                        <div class="info-row">
                            <span class="info-label">Email</span>
                            <span class="info-value"><?php echo $email; ?></span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">Mot de passe</span>
                            <span class="info-value"><?php echo $result['password'] ?? '****'; ?></span>
                        </div>
                        <?php if (isset($result['role'])): ?>
                            <div class="info-row">
                                <span class="info-label">Rôle</span>
                                <span class="info-value"><?php echo ucfirst($result['role']); ?></span>
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="status-message <?php echo $result['status']; ?>-message">
                        ✅ <?php echo $result['message']; ?>
                    </div>
                </div>
            <?php endif; ?>
        <?php endforeach; ?>

        <div class="actions">
            <a href="auth.html" class="btn-primary">→ Aller à la Connexion</a>
            <a href="test-connection.php" class="btn-secondary">🔗 Tester la Connexion</a>
        </div>

        <div class="footer">
            <p>Utilisateurs de test créés - Système COMIND v2.0</p>
            <p>Copiez les identifiants ci-dessus pour tester l'authentification</p>
        </div>
    </div>

    <script>
        // Permettre la copie des informations au clic
        document.querySelectorAll('.info-value').forEach(element => {
            element.style.cursor = 'pointer';
            element.addEventListener('click', function() {
                const text = this.textContent;
                navigator.clipboard.writeText(text).then(() => {
                    const originalText = this.textContent;
                    this.textContent = '✓ Copié!';
                    setTimeout(() => {
                        this.textContent = originalText;
                    }, 1500);
                });
            });
        });
    </script>
</body>
</html>
