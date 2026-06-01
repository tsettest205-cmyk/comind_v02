<?php
/**
 * ============================================================================
 * PAGE PROTÉGÉE - DASHBOARD
 * Plateforme de Formation CoMind v02
 * ============================================================================
 * 
 * Cette page montre comment protéger une page PHP et adapter le contenu
 * selon le rôle de l'utilisateur.
 * 
 * Elle peut être utilisée en lien après la connexion pour les formateurs.
 */

require_once 'config.php';

// ============================================================================
// VÉRIFIER LA CONNEXION
// ============================================================================

// Si l'utilisateur n'est pas connecté, le rediriger vers la page de connexion
if (!isUserLoggedIn()) {
    header('Location: auth.html');
    exit;
}

// Récupérer les données de l'utilisateur
$user = getCurrentUser();

if (!$user) {
    // Erreur lors de la récupération
    logoutUser();
    header('Location: auth.html');
    exit;
}

// ============================================================================
// DONNÉES POUR LA PAGE
// ============================================================================

$page_title = 'Dashboard - ' . htmlspecialchars($user['prenom'] . ' ' . $user['nom']);
$is_formateur = $user['role'] === 'formateur';
$is_apprenant = $user['role'] === 'apprenant';

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?></title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f5f5f5;
            padding: 20px;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            background-color: white;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            padding: 30px;
        }
        
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #f0f0f0;
            padding-bottom: 20px;
        }
        
        .header h1 {
            font-size: 28px;
            color: #333;
        }
        
        .user-info {
            display: flex;
            align-items: center;
            gap: 20px;
        }
        
        .user-badge {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 8px 16px;
            border-radius: 20px;
            font-size: 14px;
            font-weight: bold;
            text-transform: uppercase;
        }
        
        .logout-btn {
            background-color: #e74c3c;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
            transition: background-color 0.3s;
        }
        
        .logout-btn:hover {
            background-color: #c0392b;
        }
        
        .content-section {
            margin-bottom: 30px;
        }
        
        .content-section h2 {
            font-size: 22px;
            color: #333;
            margin-bottom: 15px;
            border-left: 4px solid #667eea;
            padding-left: 15px;
        }
        
        .info-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 15px;
        }
        
        .info-label {
            font-size: 12px;
            text-transform: uppercase;
            opacity: 0.8;
            margin-bottom: 5px;
        }
        
        .info-value {
            font-size: 18px;
            font-weight: bold;
        }
        
        .feature-list {
            list-style: none;
        }
        
        .feature-list li {
            padding: 12px;
            background-color: #f9f9f9;
            margin-bottom: 8px;
            border-left: 4px solid #667eea;
            border-radius: 4px;
        }
        
        .feature-list li:before {
            content: "✓ ";
            color: #667eea;
            font-weight: bold;
            margin-right: 10px;
        }
        
        .alert {
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 4px;
            border-left: 4px solid;
        }
        
        .alert-info {
            background-color: #ecf0f1;
            border-color: #3498db;
            color: #2c3e50;
        }
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 20px;
        }
        
        .stat-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px;
            border-radius: 8px;
            text-align: center;
        }
        
        .stat-number {
            font-size: 32px;
            font-weight: bold;
            margin-bottom: 10px;
        }
        
        .stat-label {
            font-size: 14px;
            opacity: 0.9;
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- En-tête -->
        <div class="header">
            <div>
                <h1>Bienvenue, <?php echo htmlspecialchars($user['prenom']); ?> 👋</h1>
            </div>
            <div class="user-info">
                <span class="user-badge"><?php echo htmlspecialchars($user['role']); ?></span>
                <button class="logout-btn" onclick="logout()">Déconnexion</button>
            </div>
        </div>
        
        <!-- Informations utilisateur -->
        <div class="content-section">
            <h2>Informations de Compte</h2>
            <div class="info-card">
                <div class="info-label">Email</div>
                <div class="info-value"><?php echo htmlspecialchars($user['email']); ?></div>
            </div>
            <div class="info-card">
                <div class="info-label">Nom Complet</div>
                <div class="info-value"><?php echo htmlspecialchars($user['prenom'] . ' ' . $user['nom']); ?></div>
            </div>
            <div class="info-card">
                <div class="info-label">Inscrit depuis</div>
                <div class="info-value"><?php echo date('d/m/Y', strtotime($user['date_creation'])); ?></div>
            </div>
        </div>
        
        <!-- Contenu adapté au rôle -->
        <?php if ($is_apprenant): ?>
            <!-- Section pour les APPRENANTS -->
            <div class="alert alert-info">
                <strong>Bienvenue Apprenant ! 📚</strong><br>
                Vous avez accès à tous les cours disponibles sur la plateforme.
            </div>
            
            <div class="content-section">
                <h2>Vos Cours</h2>
                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-number">4</div>
                        <div class="stat-label">Cours en cours</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-number">42h</div>
                        <div class="stat-label">Temps d'étude</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-number">78%</div>
                        <div class="stat-label">Progression moyenne</div>
                    </div>
                </div>
            </div>
            
            <div class="content-section">
                <h2>Fonctionnalités Disponibles</h2>
                <ul class="feature-list">
                    <li>Accès à tous les cours et formations</li>
                    <li>Consultation des ressources pédagogiques</li>
                    <li>Suivi de votre progression</li>
                    <li>Accès aux quiz et exercices</li>
                    <li>Certificats de formation</li>
                    <li>Support de l'équipe pédagogique</li>
                </ul>
            </div>
            
        <?php elseif ($is_formateur): ?>
            <!-- Section pour les FORMATEURS -->
            <div class="alert alert-info">
                <strong>Bienvenue Formateur ! 🎓</strong><br>
                Vous avez accès aux outils de gestion des cours et des apprenants.
            </div>
            
            <div class="content-section">
                <h2>Statistiques Enseignement</h2>
                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-number">8</div>
                        <div class="stat-label">Cours créés</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-number">245</div>
                        <div class="stat-label">Apprenants inscrits</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-number">3.8★</div>
                        <div class="stat-label">Note moyenne</div>
                    </div>
                </div>
            </div>
            
            <div class="content-section">
                <h2>Fonctionnalités Disponibles</h2>
                <ul class="feature-list">
                    <li>Création et gestion des cours</li>
                    <li>Gestion des apprenants inscrits</li>
                    <li>Consultation des statistiques d'engagement</li>
                    <li>Création de quiz et d'évaluations</li>
                    <li>Gestion des certifications</li>
                    <li>Messagerie avec les apprenants</li>
                </ul>
            </div>
            
        <?php endif; ?>
        
        <!-- Section générale -->
        <div class="content-section">
            <h2>Ressources Utiles</h2>
            <ul class="feature-list">
                <li><a href="index.html">Retour à l'accueil</a></li>
                <li><a href="aide.html">Centre d'aide</a></li>
                <li><a href="contact.html">Nous contacter</a></li>
            </ul>
        </div>
    </div>
    
    <!-- Script de déconnexion -->
    <script>
        function logout() {
            if (confirm('Êtes-vous sûr de vouloir vous déconnecter ?')) {
                window.location.href = 'logout.php';
            }
        }
    </script>
</body>
</html>

<?php
// ============================================================================
// FIN DU FICHIER DASHBOARD.PHP
// ============================================================================
?>
