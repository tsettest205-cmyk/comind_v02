<?php
/**
 * ============================================================================
 * EXEMPLE - INTÉGRATION DE L'API D'AUTHENTIFICATION DANS UNE PAGE EXISTANTE
 * Plateforme de Formation CoMind v02
 * ============================================================================
 * 
 * Ce fichier montre comment intégrer le système d'authentification
 * dans vos pages HTML/PHP existantes.
 */

require_once 'config.php';

// ============================================================================
// VÉRIFIER QUE L'UTILISATEUR EST CONNECTÉ (OPTIONNEL)
// ============================================================================

$user = null;
$is_logged_in = false;

if (isUserLoggedIn()) {
    $user = getCurrentUser();
    $is_logged_in = true;
}

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Page Exemple - Intégration Auth</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f5f5f5;
        }
        
        header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        header h1 {
            font-size: 24px;
        }
        
        .nav-actions {
            display: flex;
            gap: 15px;
            align-items: center;
        }
        
        .nav-actions a {
            color: white;
            text-decoration: none;
            padding: 10px 20px;
            border-radius: 5px;
            transition: background 0.3s;
        }
        
        .nav-actions a:hover {
            background: rgba(255, 255, 255, 0.2);
        }
        
        .user-info {
            display: flex;
            align-items: center;
            gap: 15px;
            background: rgba(255, 255, 255, 0.1);
            padding: 10px 20px;
            border-radius: 5px;
        }
        
        .user-badge {
            background: rgba(255, 255, 255, 0.3);
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 12px;
            text-transform: uppercase;
        }
        
        .content {
            max-width: 1200px;
            margin: 30px auto;
            padding: 20px;
        }
        
        .card {
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
        }
        
        .card h2 {
            color: #667eea;
            margin-bottom: 15px;
        }
        
        .code-block {
            background: #f9f9f9;
            padding: 15px;
            border-radius: 5px;
            border-left: 4px solid #667eea;
            overflow-x: auto;
            font-family: monospace;
            font-size: 13px;
            line-height: 1.5;
        }
        
        .alert {
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 15px;
        }
        
        .alert-info {
            background: #ecf0f1;
            border-left: 4px solid #3498db;
            color: #2c3e50;
        }
        
        .alert-success {
            background: #f1fef1;
            border-left: 4px solid #27ae60;
            color: #27ae60;
        }
    </style>
</head>
<body>
    <!-- En-tête avec Navigation Dynamique -->
    <header>
        <h1>🎓 CoMind - Page Exemple</h1>
        <nav class="nav-actions">
            <?php if ($is_logged_in && $user): ?>
                <!-- Utilisateur Connecté -->
                <div class="user-info">
                    <span><?php echo htmlspecialchars($user['prenom'] . ' ' . $user['nom']); ?></span>
                    <span class="user-badge"><?php echo htmlspecialchars($user['role']); ?></span>
                </div>
                <a href="logout.php">🚪 Déconnexion</a>
            <?php else: ?>
                <!-- Utilisateur Non Connecté -->
                <a href="auth.html">Se connecter</a>
                <a href="auth.html">S'inscrire</a>
            <?php endif; ?>
        </nav>
    </header>
    
    <!-- Contenu Principal -->
    <div class="content">
        <?php if ($is_logged_in && $user): ?>
            <!-- CONTENU POUR UTILISATEUR CONNECTÉ -->
            <div class="alert alert-success">
                ✓ Bienvenue <?php echo htmlspecialchars($user['prenom']); ?> ! 
                Vous êtes connecté en tant que <strong><?php echo htmlspecialchars($user['role']); ?></strong>.
            </div>
            
            <div class="card">
                <h2>Vos Informations</h2>
                <ul style="line-height: 2;">
                    <li><strong>Nom:</strong> <?php echo htmlspecialchars($user['nom']); ?></li>
                    <li><strong>Prénom:</strong> <?php echo htmlspecialchars($user['prenom']); ?></li>
                    <li><strong>Email:</strong> <?php echo htmlspecialchars($user['email']); ?></li>
                    <li><strong>Rôle:</strong> <?php echo htmlspecialchars($user['role']); ?></li>
                    <li><strong>Inscrit depuis:</strong> <?php echo date('d/m/Y', strtotime($user['date_creation'])); ?></li>
                </ul>
            </div>
            
            <!-- Contenu Adapté au Rôle -->
            <?php if ($user['role'] === 'formateur'): ?>
                <div class="card">
                    <h2>👨‍🏫 Espace Formateur</h2>
                    <p>Vous avez accès aux outils de création et de gestion des cours.</p>
                    <ul style="margin-top: 10px; margin-left: 20px;">
                        <li>Créer des cours</li>
                        <li>Gérer les apprenants</li>
                        <li>Consulter les statistiques</li>
                    </ul>
                </div>
            <?php else: ?>
                <div class="card">
                    <h2>📚 Espace Apprenant</h2>
                    <p>Accédez à tous les cours disponibles et suivez votre progression.</p>
                    <ul style="margin-top: 10px; margin-left: 20px;">
                        <li>Parcourir les cours</li>
                        <li>Suivre votre progression</li>
                        <li>Obtenir des certificats</li>
                    </ul>
                </div>
            <?php endif; ?>
            
        <?php else: ?>
            <!-- CONTENU POUR UTILISATEUR NON CONNECTÉ -->
            <div class="alert alert-info">
                ℹ️ Vous n'êtes pas connecté. 
                <a href="auth.html" style="color: #3498db; font-weight: bold;">Se connecter</a> 
                ou 
                <a href="auth.html" style="color: #3498db; font-weight: bold;">S'inscrire</a>
            </div>
        <?php endif; ?>
        
        <!-- Documentation -->
        <div class="card">
            <h2>📖 Comment Intégrer l'Authentification</h2>
            
            <h3 style="margin-top: 15px; margin-bottom: 10px;">1️⃣ Inclure le Fichier de Configuration</h3>
            <div class="code-block">
require_once 'config.php';
            </div>
            
            <h3 style="margin-top: 15px; margin-bottom: 10px;">2️⃣ Vérifier la Connexion</h3>
            <div class="code-block">
&lt;?php
if (isUserLoggedIn()) {
    $user = getCurrentUser();
    echo "Bonjour " . $user['prenom'];
} else {
    echo "Vous n'êtes pas connecté";
}
?&gt;
            </div>
            
            <h3 style="margin-top: 15px; margin-bottom: 10px;">3️⃣ Protéger une Page</h3>
            <div class="code-block">
&lt;?php
require_once 'config.php';

// Rediriger si non connecté
if (!isUserLoggedIn()) {
    header('Location: auth.html');
    exit;
}

// Rediriger si pas formateur
if (!hasRole('formateur')) {
    die('Accès réservé aux formateurs');
}
?&gt;
            </div>
            
            <h3 style="margin-top: 15px; margin-bottom: 10px;">4️⃣ Afficher la Navigation Dynamique</h3>
            <div class="code-block">
&lt;?php if (isUserLoggedIn()): ?&gt;
    Connecté en tant que &lt;?= $_SESSION['user_prenom'] ?&gt;
    &lt;a href="logout.php"&gt;Déconnexion&lt;/a&gt;
&lt;?php else: ?&gt;
    &lt;a href="auth.html"&gt;Se connecter&lt;/a&gt;
&lt;?php endif; ?&gt;
            </div>
        </div>
        
        <!-- Fonctions Utilitaires -->
        <div class="card">
            <h2>⚙️ Fonctions Disponibles</h2>
            
            <p><strong>isUserLoggedIn()</strong> - Retourne true/false</p>
            <div class="code-block" style="margin-bottom: 15px;">
if (isUserLoggedIn()) { ... }
            </div>
            
            <p><strong>getCurrentUser()</strong> - Retourne array utilisateur</p>
            <div class="code-block" style="margin-bottom: 15px;">
$user = getCurrentUser();
echo $user['prenom']; // Jean
            </div>
            
            <p><strong>hasRole($role)</strong> - Vérifie le rôle</p>
            <div class="code-block" style="margin-bottom: 15px;">
if (hasRole('formateur')) { ... }
            </div>
            
            <p><strong>logoutUser()</strong> - Déconnecte l'utilisateur</p>
            <div class="code-block" style="margin-bottom: 15px;">
logoutUser();
header('Location: index.html');
            </div>
            
            <p><strong>hashPassword($password)</strong> - Hashe un mot de passe</p>
            <div class="code-block" style="margin-bottom: 15px;">
$hash = hashPassword('monMDP123');
            </div>
            
            <p><strong>verifyPassword($password, $hash)</strong> - Vérifie un mot de passe</p>
            <div class="code-block">
if (verifyPassword($input, $hash)) { ... }
            </div>
        </div>
        
        <!-- Variables de Session -->
        <div class="card">
            <h2>🔑 Variables de Session</h2>
            
            <p>Après connexion, les variables suivantes sont disponibles:</p>
            <div class="code-block">
&lt;?php
// Accessibles via $_SESSION ou getCurrentUser()
$_SESSION['user_id']      // ID utilisateur
$_SESSION['user_email']    // Email
$_SESSION['user_prenom']   // Prénom
$_SESSION['user_nom']      // Nom
$_SESSION['user_role']     // Rôle (apprenant/formateur)
$_SESSION['login_time']    // Timestamp connexion
?&gt;
            </div>
        </div>
        
        <!-- Erreurs Courantes -->
        <div class="card">
            <h2>⚠️ Erreurs Courantes</h2>
            
            <h3 style="color: #e74c3c; margin-top: 15px;">❌ Erreur: "Undefined variable: pdo"</h3>
            <p><strong>Solution:</strong> Vérifier que config.php est inclus en haut du fichier</p>
            
            <h3 style="color: #e74c3c; margin-top: 15px;">❌ Erreur: Connexion impossible à la BD</h3>
            <p><strong>Solution:</strong> Vérifier les paramètres dans config.php (DB_HOST, DB_NAME, etc.)</p>
            
            <h3 style="color: #e74c3c; margin-top: 15px;">❌ Erreur: 404 Not Found</h3>
            <p><strong>Solution:</strong> Vérifier que les fichiers sont dans C:\xampp\htdocs\comind_v02\</p>
        </div>
    </div>
</body>
</html>
