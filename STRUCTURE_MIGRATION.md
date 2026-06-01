# 📋 GUIDE DE RESTRUCTURATION - CoMind v2.0

## 🎯 Vue d'Ensemble

Ce guide explique la nouvelle structure du projet et comment utiliser les fichiers réorganisés.

---

## 📁 Nouvelle Structure

```
comind_v02/
│
├── 📂 public/                          # 🌐 Frontend - Racine web
│   ├── index.html                      # Page d'accueil
│   ├── 📂 pages/                       # Pages HTML métier
│   │   ├── auth.html
│   │   ├── cours.html
│   │   ├── dashboard.html
│   │   └── ...
│   ├── 📂 css/                         # Styles CSS
│   │   └── styles.css
│   └── 📂 assets/                      # Ressources statiques
│       ├── 📂 images/
│       ├── 📂 fonts/
│       └── 📂 videos/
│
├── 📂 src/                             # 🔧 Frontend JS
│   ├── 📂 js/
│   │   ├── auth.js
│   │   ├── navigation.js
│   │   └── 📂 components/
│   └── 📂 config/
│
├── 📂 backend/                         # ⚙️ Backend PHP
│   ├── 📂 api/                         # Endpoints
│   │   ├── login.php
│   │   ├── register.php
│   │   ├── session.php
│   │   └── logout.php
│   ├── 📂 includes/                    # Code partagé
│   │   └── config.php
│   ├── 📂 middleware/                  # Vérifications
│   ├── 📂 models/                      # Logique métier
│   └── 📂 controllers/                 # Contrôleurs
│
├── 📂 database/                        # 🗄️ Base de données
│   ├── database.sql
│   └── 📂 migrations/
│
├── 📂 docs/                            # 📚 Documentation
├── 📂 tests/                           # 🧪 Tests
│
├── 🔧 .env                             # Variables d'environnement (PRIVÉ)
├── .gitignore                          # Fichiers à ignorer
├── .vscode/                            # Configuration VS Code
│   ├── settings.json
│   └── extensions.json
│
└── README.md                           # Documentation racine
```

---

## 🚀 Migration - Fichiers Déplacés

### Pages HTML
```
ANCIEN                          →  NOUVEAU
auth.html                       →  public/pages/auth.html
cours.html                      →  public/pages/cours.html
dashboard.html                  →  public/pages/dashboard.html
diagnostic.html                 →  public/pages/diagnostic.html
contact.html                    →  public/pages/contact.html
aide.html                       →  public/pages/aide.html
profil.html                     →  public/pages/profil.html
index.html                      →  public/index.html
```

### Fichiers PHP
```
ANCIEN                          →  NOUVEAU
config.php                      →  backend/includes/config.php
login.php                       →  backend/api/login.php
register.php                    →  backend/api/register.php
logout.php                      →  backend/api/logout.php
api-session.php                 →  backend/api/session.php
validation.php                  →  backend/includes/validation.php
dashboard.php                   →  backend/pages/dashboard.php
```

### Fichiers CSS & JS
```
ANCIEN                          →  NOUVEAU
styles.css                      →  public/css/styles.css
auth.js                         →  src/js/auth.js
navigation.js                   →  src/js/navigation.js
```

### Assets
```
ANCIEN                          →  NOUVEAU
assets/                         →  public/assets/
```

---

## ⚙️ Configuration

### 1. Variables d'Environnement (.env)

Créé automatiquement avec les valeurs par défaut :

```env
DB_HOST=localhost
DB_PORT=3306
DB_NAME=comind_v02
DB_USER=root
DB_PASS=
```

**À FAIRE** : Adapter les valeurs à votre configuration XAMPP si nécessaire.

### 2. Configuration PHP (backend/includes/config.php)

Le fichier charge automatiquement les variables du `.env` :

```php
define('DB_HOST', $env['DB_HOST'] ?? 'localhost');
// ...
```

**Utilisez ce fichier dans tous les fichiers PHP** :

```php
<?php
require_once __DIR__ . '/../includes/config.php';
// Maintenant vous avez accès à $pdo et aux fonctions utilitaires
?>
```

### 3. VS Code

Deux fichiers sont créés dans `.vscode/` :

- **settings.json** : Configuration de l'éditeur
- **extensions.json** : Extensions recommandées

**À FAIRE** : Ouvrir `.vscode/extensions.json` et installer les extensions suggérées.

---

## 🔗 Chemins Relatifs Mis à Jour

### Dans HTML (public/pages/auth.html)
```html
<!-- Chemins mis à jour -->
<link rel="stylesheet" href="../css/styles.css">
<img src="../assets/images/logo.png" alt="Logo">
<script src="../../src/js/auth.js"></script>
```

### Dans PHP (backend/api/login.php)
```php
// Chemins mis à jour
require_once __DIR__ . '/../includes/config.php';
```

### Point d'Entrée Principal (index.php - Optionnel)
```php
<?php
// Rediriger vers public/
header('Location: public/');
?>
```

---

## 📊 Avant / Après Comparaison

### ❌ Ancien Appel API
```html
<form action="login.php" method="POST">
    <input name="email" type="email">
    <input name="password" type="password">
</form>
```

**Problème** : Le chemin `login.php` est ambigu (racine ou ailleurs ?)

### ✅ Nouveau Appel API
```javascript
fetch('../../backend/api/login.php', {
    method: 'POST',
    body: JSON.stringify({
        email: email,
        password: password
    })
})
```

**Avantage** : Chemin clair et explicite

---

## 🔧 Mise à Jour des Fichiers Existants

### Étape 1 : HTML Files
Si vous avez d'autres fichiers HTML à migrer :

```bash
# Déplacer vers public/pages/
mv votre-page.html public/pages/
```

Mettre à jour les liens internes :

```html
<!-- ANCIEN -->
<a href="index.html">Accueil</a>

<!-- NOUVEAU -->
<a href="../../index.html">Accueil</a>
<!-- Ou si dans public/ -->
<a href="index.html">Accueil</a>
```

### Étape 2 : PHP Files
Si vous avez d'autres fichiers PHP à migrer :

```bash
# Créer dans backend/api/ ou backend/pages/
# Mettre à jour les require_once
require_once __DIR__ . '/../includes/config.php';
```

### Étape 3 : JavaScript
Si vous avez du JS personnalisé :

```bash
# Déplacer vers src/js/
mv votre-script.js src/js/
```

Mettre à jour les chemins HTML :

```html
<script src="../../src/js/votre-script.js"></script>
```

---

## ✅ Checklist de Vérification

- [ ] Tous les fichiers .html sont dans `public/pages/` (sauf index.html)
- [ ] Tous les fichiers CSS sont dans `public/css/`
- [ ] Tous les fichiers JS frontend sont dans `src/js/`
- [ ] Tous les fichiers PHP sont dans `backend/`
- [ ] `.env` est créé et configuré
- [ ] `.gitignore` contient `.env`
- [ ] Les chemins relatifs sont corrects
- [ ] Les `require_once` pointent vers `backend/includes/config.php`
- [ ] Les assets sont dans `public/assets/`
- [ ] `.vscode/settings.json` est configuré

---

## 🐛 Dépannage

### Erreur : "Fichier non trouvé"
**Cause** : Chemin relatif incorrect
**Solution** : Vérifier le chemin avec `../` et le nombre de niveaux

### Erreur : "PDO undefined"
**Cause** : `config.php` non inclus
**Solution** : Ajouter `require_once __DIR__ . '/../includes/config.php';`

### Erreur : "Assets ne chargent pas"
**Cause** : Chemin CSS incorrect
**Solution** : Vérifier que CSS a `<link rel="stylesheet" href="../css/styles.css">`

---

## 📚 Fichiers Clés à Connaître

| Fichier | Rôle | Quand l'utiliser |
|---------|------|------------------|
| `backend/includes/config.php` | Configuration centrale | À inclure dans TOUS les fichiers PHP |
| `backend/api/login.php` | Endpoint connexion | Appelé par le formulaire login |
| `backend/api/register.php` | Endpoint inscription | Appelé par le formulaire register |
| `backend/api/session.php` | Vérifier la session | Appelé par le JS frontend |
| `public/index.html` | Page d'accueil | Point d'entrée |
| `.env` | Variables d'environnement | À adapter à votre système |

---

## 🚀 Démarrage Rapide

1. **Lancer XAMPP** : Apache + MySQL
2. **Créer la base** : `comind_v02` (via phpmyadmin)
3. **Importer SQL** : `database/database.sql`
4. **Accéder** : http://localhost/comind_v02/public/
5. **Tester** : Créer les utilisateurs test via `setup-test-user.php`

---

## 📞 Support

Pour toute question sur la nouvelle structure, consultez :
- **ARCHITECTURE.md** - Description complète
- **API_REFERENCE.md** - Documentation des endpoints
- **GUIDE_INSTALLATION.md** - Installation initiale

---

**Version** : 2.0  
**Date** : 1er Juin 2026  
**Maintenu par** : Équipe CoMind
