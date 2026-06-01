# ✅ PROCHAINES ÉTAPES - Restructuration CoMind

## 📋 Ce qui a été fait

✅ **Structures créées** :
- `public/pages/` - Pages HTML à migrer
- `public/css/` - CSS à migrer
- `public/assets/` - Assets existants
- `src/js/` - JavaScript frontend
- `backend/api/` - Endpoints API
- `backend/includes/` - Code partagé
- `database/migrations/` - Migrations BD
- `docs/` - Documentation
- `.vscode/` - Configuration VS Code

✅ **Fichiers créés** :
- `.env` - Variables d'environnement
- `.gitignore` - Fichiers à ignorer
- `.vscode/settings.json` - Configuration éditeur
- `.vscode/extensions.json` - Extensions recommandées
- `backend/includes/config.php` - Configuration PHP
- `backend/api/login.php` - Endpoint connexion
- `backend/api/register.php` - Endpoint inscription
- `backend/api/session.php` - Endpoint session
- `backend/api/logout.php` - Endpoint déconnexion
- `STRUCTURE_MIGRATION.md` - Guide complet
- `README.md` - Documentation racine

---

## 🔄 Étapes Suivantes

### ÉTAPE 1 : Installer les Extensions VS Code
**Durée** : 5 minutes

```
Ouvrir VS Code → Extensions (Ctrl+Shift+X)
Chercher chaque extension dans .vscode/extensions.json :
- Material Icon Theme (PKief)
- Peacock (John Papa)
- PHP Intelephense (Ben Mewburn)
- Prettier (Prettier)
- Thunder Client (Ranga Vadhineni)
```

Ou : Menu Extensions → Recommandées (VS Code reconnaît les extensions du .vscode/extensions.json)

### ÉTAPE 2 : Configurer les Chemins
**Durée** : 15 minutes

**Archiver les anciens fichiers** (optionnel mais recommandé) :
```bash
# Créer un dossier OLD_FILES/
mkdir OLD_FILES/

# Déplacer les anciens fichiers
move auth.html OLD_FILES/
move config.php OLD_FILES/
move styles.css OLD_FILES/
# ... etc
```

**Copier les fichiers HTML vers public/pages/** :
- Ouvrir chaque fichier HTML (auth.html, cours.html, etc.)
- Les copier dans `public/pages/`
- Mettre à jour les chemins relatifs :

```html
<!-- ANCIEN -->
<link rel="stylesheet" href="styles.css">
<script src="auth.js"></script>

<!-- NOUVEAU -->
<link rel="stylesheet" href="../css/styles.css">
<script src="../../src/js/auth.js"></script>
```

**Copier CSS** :
```bash
# Copier styles.css vers public/css/
copy styles.css public/css/
```

**Copier JavaScript** :
```bash
# Copier JS vers src/js/
copy auth.js src/js/
copy navigation.js src/js/
```

### ÉTAPE 3 : Tester les Endpoints
**Durée** : 10 minutes

Utiliser **Thunder Client** (VS Code) :

```
1. Créer une requête POST
   URL: http://localhost/comind_v02/backend/api/session.php
   Méthode: GET
   → Doit retourner { logged_in: false }

2. Créer une requête POST
   URL: http://localhost/comind_v02/backend/api/register.php
   Contenu JSON:
   {
       "prenom": "Test",
       "nom": "User",
       "email": "test@example.com",
       "password": "password123",
       "password_confirm": "password123",
       "role": "apprenant"
   }
```

### ÉTAPE 4 : Vérifier les Chemins dans PHP
**Durée** : 10 minutes

Tous les fichiers PHP doivent avoir :

```php
<?php
require_once __DIR__ . '/../includes/config.php';
// OU (selon la localisation du fichier)
require_once __DIR__ . '/../../backend/includes/config.php';
?>
```

### ÉTAPE 5 : Tester l'Application
**Durée** : 10 minutes

```
1. Ouvrir http://localhost/comind_v02/public/
2. Voir si la page charge correctement
3. Tester la connexion
4. Tester l'inscription
5. Tester la déconnexion
```

### ÉTAPE 6 : Documenter les Chemins (Optionnel)
**Durée** : 5 minutes

Créer `PATHS.md` pour documenter tous les chemins :

```markdown
# Chemins Importants

## Frontend
- Public Root: /comind_v02/public/
- Pages: /comind_v02/public/pages/
- CSS: /comind_v02/public/css/
- Assets: /comind_v02/public/assets/
- JS: /comind_v02/src/js/

## Backend
- API: /comind_v02/backend/api/
- Config: /comind_v02/backend/includes/config.php
```

---

## 📋 Checklist de Finition

### Configuration
- [ ] `.env` vérifié et adapté
- [ ] Extensions VS Code installées
- [ ] `.vscode/settings.json` appliqué

### Fichiers
- [ ] Tous les HTML copiés vers `public/pages/`
- [ ] Index.html dans `public/`
- [ ] CSS copié vers `public/css/`
- [ ] JS copié vers `src/js/`
- [ ] Assets dans `public/assets/`
- [ ] PHP dans `backend/`

### Code
- [ ] Tous les chemins relatifs vérifiés
- [ ] Tous les `require_once` pointent vers `backend/includes/config.php`
- [ ] Pas d'erreurs JavaScript (F12 → Console)
- [ ] Pas d'erreurs PHP (Logs XAMPP)

### Tests
- [ ] Endpoint `/api/session.php` fonctionne
- [ ] Endpoint `/api/login.php` fonctionne
- [ ] Endpoint `/api/register.php` fonctionne
- [ ] Page d'accueil charge correctement
- [ ] Connexion/Inscription fonctionne

### Finalisation
- [ ] `.gitignore` comprend `.env`
- [ ] Anciens fichiers archivés ou supprimés
- [ ] Documentation mise à jour
- [ ] Commit initial : "refactor: migrate to new structure"

---

## 📊 Plan Détaillé des Chemins

### À partir de public/pages/auth.html

```
public/pages/auth.html
├── <link> → ../css/styles.css
├── <img> → ../assets/images/logo.png
└── <script> → ../../src/js/auth.js
```

### À partir de public/index.html

```
public/index.html
├── <link> → css/styles.css
├── <img> → assets/images/logo.png
└── <script> → ../src/js/navigation.js
```

### À partir de src/js/auth.js

```
src/js/auth.js
├── fetch('/comind_v02/backend/api/login.php')
├── fetch('/comind_v02/backend/api/register.php')
└── fetch('/comind_v02/backend/api/session.php')
```

### À partir de backend/api/login.php

```
backend/api/login.php
├── require_once __DIR__ . '/../includes/config.php'
└── utiliser $pdo et les fonctions
```

---

## ⚡ Raccourcis Utiles

### PowerShell (Windows)
```powershell
# Copier des fichiers
Copy-Item auth.html public/pages/
Copy-Item styles.css public/css/
Copy-Item auth.js src/js/

# Lister la structure
Tree /F
```

### VS Code
```
Ctrl+Shift+P → "Go to File" → Chercher et ouvrir n'importe quel fichier
Ctrl+P → Sélectionner rapidement un fichier
```

---

## 🆘 Dépannage Rapide

| Problème | Solution |
|----------|----------|
| "Module not found" | Vérifier le chemin avec `../` |
| PHP fatal error | Vérifier `require_once` vers config.php |
| CSS ne charge pas | Vérifier `<link>` href |
| JS ne charge pas | Vérifier `<script>` src |
| API ne répond pas | Vérifier l'URL et la méthode POST/GET |

---

## 📞 Besoin d'Aide ?

**Consultez** :
1. `STRUCTURE_MIGRATION.md` - Guide complet
2. `ARCHITECTURE.md` - Vue d'ensemble du projet
3. `API_REFERENCE.md` - Documentation des endpoints
4. Console développeur (F12) pour les erreurs JS
5. Logs XAMPP pour les erreurs PHP

---

## ✨ Prochains Projets (Après Migration)

Une fois la restructuration terminée, vous pouvez :

1. **Ajouter des Tests** : Dossier `tests/` prêt
2. **Créer des Modèles** : Dossier `backend/models/` prêt
3. **Développer des Contrôleurs** : Dossier `backend/controllers/` prêt
4. **Ajouter du Middleware** : Dossier `backend/middleware/` prêt
5. **Améliorer la Documentation** : Dossier `docs/` prêt

---

**Estimé** : 1-2 heures pour terminer complètement  
**Difficulté** : ⭐⭐ (Facile - surtout copier/coller)  
**Bénéfices** : Code professionnel, scalable, maintenable ✨

Commencez par **ÉTAPE 1** maintenant ! 🚀
