# 🎓 SYSTÈME D'AUTHENTIFICATION COMIND V02 - INDEX PRINCIPAL

## 📖 Documentation Rapide

Commencez par **lire dans cet ordre**:

### 1️⃣ **[QUICK_START.md](QUICK_START.md)** ⭐⭐⭐ (5 minutes)
Démarrage ultra rapide. À lire en premier!
- ✅ Installation XAMPP (30 sec)
- ✅ Création BD (2 min)
- ✅ Test du système (1 min)

### 2️⃣ **[GUIDE_INSTALLATION.md](GUIDE_INSTALLATION.md)** (Détaillé)
Guide complet avec dépannage.
- ✅ Prérequis
- ✅ Configuration XAMPP
- ✅ Tests complets
- ✅ FAQ et dépannage

### 3️⃣ **[API_REFERENCE.md](API_REFERENCE.md)** (Pour développeurs)
Documentation technique des endpoints.
- ✅ 5 endpoints détaillés
- ✅ Paramètres et réponses
- ✅ Exemples JavaScript/cURL
- ✅ Codes HTTP

### 4️⃣ **[FICHIERS_FOURNIS.md](FICHIERS_FOURNIS.md)** (Vue d'ensemble)
Résumé de tous les fichiers créés.
- ✅ Description chaque fichier
- ✅ 900+ lignes PHP
- ✅ Sécurité implémentée
- ✅ Structure complète

---

## 📁 Fichiers PHP à Utiliser

### Configuration
- **[config.php](config.php)** - À inclure dans tous les fichiers PHP
  ```php
  require_once 'config.php';  // OBLIGATOIRE
  ```

### Endpoints (API)
- **[register.php](register.php)** - Inscription utilisateur
- **[login.php](login.php)** - Connexion utilisateur  
- **[logout.php](logout.php)** - Déconnexion
- **[api-session.php](api-session.php)** - Vérifier la session (JSON)

### Pages Complètes
- **[dashboard.php](dashboard.php)** - Page protégée d'exemple
- **[exemple-integration.php](exemple-integration.php)** - Comment intégrer l'auth

### Diagnostic
- **[validation.php](validation.php)** - Vérifier la configuration

---

## 🌐 Formulaires HTML

- **[auth.html](auth.html)** - Formulaires inscription/connexion
  - Interface moderne
  - Validation côté client
  - Onglets dynamiques
  - Réponses visuelles

---

## 🗄️ Base de Données

- **[database.sql](database.sql)** - Script de création
  - À exécuter via phpMyAdmin
  - Une seule fois

---

## ⚡ Démarrage Ultra-Rapide

```bash
# 1. XAMPP
C:\xampp\xampp-control.exe
→ Apache START
→ MySQL START

# 2. Base de Données
http://localhost/phpmyadmin
→ Créer base: comind_v02
→ Importer: database.sql

# 3. Fichiers
Copier tous les fichiers vers:
C:\xampp\htdocs\comind_v02\

# 4. Tester
http://localhost/comind_v02/auth.html
```

---

## 🧪 Vérifier l'Installation

1. **Validation système**:
   ```
   http://localhost/comind_v02/validation.php
   ```
   
2. **Exemples d'intégration**:
   ```
   http://localhost/comind_v02/exemple-integration.php
   ```

3. **Formulaires d'authentification**:
   ```
   http://localhost/comind_v02/auth.html
   ```

---

## 🔧 Configuration

Adapter si nécessaire dans **config.php**:

```php
define('DB_HOST', 'localhost');    // Serveur MySQL
define('DB_PORT', '3306');         // Port MySQL
define('DB_NAME', 'comind_v02');   // Nom de la BD
define('DB_USER', 'root');         // Utilisateur
define('DB_PASS', '');             // Mot de passe
```

---

## 📚 Fonctions Disponibles

Après avoir inclus `config.php`:

```php
// Vérifier la connexion
if (isUserLoggedIn()) { ... }

// Récupérer l'utilisateur
$user = getCurrentUser();

// Vérifier le rôle
if (hasRole('formateur')) { ... }

// Déconnecter
logoutUser();

// Hasher un mot de passe
$hash = hashPassword($password);

// Vérifier un mot de passe
if (verifyPassword($input, $hash)) { ... }
```

---

## 🎯 Étapes pour Intégrer

### Intégration dans une Page Existante

1. **Inclure la config**:
   ```php
   <?php require_once 'config.php'; ?>
   ```

2. **Vérifier la connexion**:
   ```php
   <?php
   if (isUserLoggedIn()) {
       $user = getCurrentUser();
       echo "Connecté: " . $user['prenom'];
   }
   ?>
   ```

3. **Protéger une page**:
   ```php
   <?php
   if (!isUserLoggedIn()) {
       header('Location: auth.html');
       exit;
   }
   ?>
   ```

4. **Afficher le bouton déconnexion**:
   ```html
   <?php if (isUserLoggedIn()): ?>
       <a href="logout.php">Déconnexion</a>
   <?php endif; ?>
   ```

---

## 🚀 Endpoints API

### Inscription
```
POST /register.php
```

### Connexion
```
POST /login.php
```

### Vérifier Session
```
GET /api-session.php
```

### Déconnexion
```
GET /logout.php
```

Voir **[API_REFERENCE.md](API_REFERENCE.md)** pour détails complets.

---

## ✅ Checklist de Déploiement

- [ ] XAMPP démarré (Apache + MySQL)
- [ ] BD `comind_v02` créée
- [ ] Fichiers copiés dans `C:\xampp\htdocs\comind_v02\`
- [ ] `config.php` paramétré
- [ ] `validation.php` affiche VERT
- [ ] Inscription fonctionne
- [ ] Connexion fonctionne
- [ ] Redirection selon rôle OK
- [ ] Déconnexion OK
- [ ] Session persiste OK

---

## 🆘 Aide Rapide

| Problème | Solution |
|----------|----------|
| Erreur PDO | Voir GUIDE_INSTALLATION.md → Dépannage |
| 404 Not Found | Vérifier le chemin des fichiers |
| Page blanche | Consulter validation.php |
| Erreur BD | Vérifier phpMyAdmin |

---

## 📊 Fichiers Fournis

| Type | Nombre | Détails |
|------|--------|---------|
| PHP | 8 | config, register, login, logout, api-session, dashboard, validation, exemple |
| HTML | 1 | auth.html (inscr. + connexion) |
| SQL | 1 | database.sql |
| Documentation | 6 | quick-start, guide, api, fichiers, index (ce fichier), architecture |

---

## 📞 Support & Ressources

- **Documentation officielle**: [GUIDE_INSTALLATION.md](GUIDE_INSTALLATION.md)
- **Référence API**: [API_REFERENCE.md](API_REFERENCE.md)
- **Exemples**: [exemple-integration.php](exemple-integration.php)
- **Diagnostic**: [validation.php](validation.php)

---

## 🎓 Concepts Clés

### Sécurité
- ✅ BCRYPT (hachage mots de passe)
- ✅ PDO (prévention SQL Injection)
- ✅ Sessions serveur (pas de tokens)
- ✅ HttpOnly Cookies (XSS protection)
- ✅ Email UNIQUE

### Architecture
- ✅ Séparation config/code
- ✅ Fonctions réutilisables
- ✅ Gestion d'erreurs
- ✅ Réponses JSON standardisées
- ✅ Validation double (client+serveur)

---

## 🎯 Prochain Pas

1. Lire **[QUICK_START.md](QUICK_START.md)** (5 min) ⭐
2. Faire l'installation
3. Tester les formulaires
4. Consulter **[API_REFERENCE.md](API_REFERENCE.md)** pour intégration
5. Modifier à vos besoins

---

## 💡 Conseils Pro

✨ **Personnalisation**:
- Modifier HTML dans `auth.html` (CSS, couleurs, texte)
- Adapter les redirections dans `login.php`
- Ajouter des champs utilisateurs dans `database.sql`

✨ **Améliorations Futures**:
- Email de confirmation
- Mot de passe oublié
- Édition profil
- Avatar utilisateur
- 2FA
- OAuth (Google, GitHub)

---

## 📌 Résumé

✅ **Système complet** d'authentification avec rôles
✅ **Sécurisé** (BCRYPT + PDO + Sessions)
✅ **Documenté** (6 fichiers MD)
✅ **Prêt production** XAMPP
✅ **Facile à intégrer** dans projets existants
✅ **Extensible** pour futures fonctionnalités

---

**Status**: ✅ **PRÊT À DÉPLOYER**

**Démarrage**: Lire [QUICK_START.md](QUICK_START.md) →→→

---

*Version 2.0 - Juin 2026*
