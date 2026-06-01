# 📚 GUIDE COMPLET - SYSTÈME D'AUTHENTIFICATION POUR XAMPP

## 📋 TABLE DES MATIÈRES

1. [Installation & Configuration](#installation--configuration)
2. [Structure des Fichiers](#structure-des-fichiers)
3. [Fichiers Créés](#fichiers-créés)
4. [Configuration XAMPP](#configuration-xampp)
5. [Test du Système](#test-du-système)
6. [FAQ & Dépannage](#faq--dépannage)

---

## Installation & Configuration

### Prérequis

- XAMPP (PHP 7.4+ et MySQL)
- Un navigateur moderne (Chrome, Firefox, Edge)
- Un éditeur de code (VS Code)

### Étapes d'Installation

#### 1. **Démarrer XAMPP**

```bash
# Windows - Ouvrir XAMPP Control Panel
c:\xampp\xampp-control.exe

# Démarrer Apache et MySQL
- Cliquer sur "Start" pour Apache
- Cliquer sur "Start" pour MySQL
```

#### 2. **Créer le Dossier du Projet**

```bash
# Créer le dossier dans le DocumentRoot d'Apache
mkdir "C:\xampp\htdocs\comind_v02"

# Copier tous les fichiers PHP, HTML, CSS dans ce dossier
```

#### 3. **Créer la Base de Données**

```bash
# Option 1: Via phpMyAdmin
1. Aller sur http://localhost/phpmyadmin
2. Cliquer sur "Nouvelle base de données"
3. Nom: comind_v02
4. Collation: utf8mb4_unicode_ci
5. Cliquer "Créer"

# Option 2: Via MySQL Command Line
mysql -u root -p
CREATE DATABASE comind_v02 CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE comind_v02;
(Exécuter le contenu du fichier database.sql)
```

#### 4. **Exécuter le Script SQL**

```bash
# Dans phpMyAdmin:
1. Sélectionner la base comind_v02
2. Aller dans l'onglet "Importer"
3. Sélectionner le fichier database.sql
4. Cliquer "Exécuter"
```

#### 5. **Vérifier la Connexion PHP-MySQL**

Ouvrir [http://localhost/xampp/htdocs/comind_v02/test-connection.php](test-connection.php)

---

## Structure des Fichiers

```
C:\xampp\htdocs\comind_v02\
│
├── 📄 database.sql ..................... Script SQL de création BD
├── 📄 config.php ....................... Configuration PDO + fonctions
├── 📄 register.php ..................... Endpoint inscription
├── 📄 login.php ........................ Endpoint connexion
├── 📄 logout.php ....................... Déconnexion
├── 📄 api-session.php .................. API vérification session
├── 📄 dashboard.php .................... Page protégée (exemple)
├── 📄 auth.html ........................ Formulaires (nouveau - à créer)
│
├── 📚 DOCUMENTATION
│   ├── GUIDE_INSTALLATION.md ........... Ce fichier
│   ├── API_REFERENCE.md ............... Référence des endpoints
│   ├── TEST_GUIDE.md .................. Guide des tests
│
├── 🎨 ANCIEN PROJET
│   ├── index.html
│   ├── cours.html
│   ├── profil.html
│   └── ... (autres fichiers existants)
```

---

## Fichiers Créés

### 1. **database.sql** - Script SQL

Crée la base de données et la table utilisateurs avec:
- Champ `role` (ENUM: apprenant/formateur)
- Champ `password` pour BCRYPT
- Index sur email et rôle
- Timestamps automatiques

**À exécuter une seule fois** via phpMyAdmin ou MySQL CLI

### 2. **config.php** - Configuration Centrale

```php
// Contient:
- Configuration PDO (host, port, base, user)
- Démarrage de la session
- Fonctions utilitaires:
  * isUserLoggedIn()
  * getCurrentUser()
  * hasRole($role)
  * hashPassword($password)
  * verifyPassword($password, $hash)
  * logoutUser()
  * jsonResponse()
```

**À inclure dans tous les fichiers PHP**: `require_once 'config.php';`

### 3. **register.php** - Inscription

**Endpoint**: `POST /register.php`

**Paramètres requis** (JSON ou POST):
```json
{
  "prenom": "Jean",
  "nom": "Dupont",
  "email": "jean@example.com",
  "password": "password123",
  "password_confirm": "password123",
  "role": "apprenant"
}
```

**Validations**:
- ✅ Tous les champs requis
- ✅ Prénom/Nom: 2-100 caractères
- ✅ Email: format valide + UNIQUE
- ✅ Mot de passe: min 8 caractères
- ✅ Mots de passe identiques
- ✅ Rôle: apprenant|formateur

**Réponse**:
```json
{
  "success": true,
  "message": "Inscription réussie !",
  "data": {
    "user_id": 1,
    "email": "jean@example.com",
    "role": "apprenant"
  }
}
```

### 4. **login.php** - Connexion

**Endpoint**: `POST /login.php`

**Paramètres requis** (JSON ou POST):
```json
{
  "email": "jean@example.com",
  "password": "password123",
  "remember_me": false
}
```

**Validations**:
- ✅ Email et mot de passe requis
- ✅ Format email valide
- ✅ Compte actif

**Réponse**:
```json
{
  "success": true,
  "message": "Connexion réussie.",
  "data": {
    "user": {
      "id": 1,
      "email": "jean@example.com",
      "prenom": "Jean",
      "nom": "Dupont",
      "role": "apprenant"
    },
    "redirect_url": "index.html"
  }
}
```

**Redirection selon rôle**:
- Apprenant → `index.html`
- Formateur → `dashboard.html`

### 5. **logout.php** - Déconnexion

Détruit la session et redirige vers index.html

**Utilisation**: `<a href="logout.php">Déconnexion</a>`

### 6. **api-session.php** - Vérification Session

**Endpoint**: `GET /api-session.php`

**Réponse** (JSON):
```json
{
  "logged_in": true,
  "user": {
    "id": 1,
    "email": "jean@example.com",
    "prenom": "Jean",
    "nom": "Dupont",
    "role": "apprenant"
  }
}
```

**Utilisation**: Appelé par JavaScript côté client pour vérifier la connexion

### 7. **dashboard.php** - Page Protégée (Exemple)

Démontre:
- ✅ Vérification de session
- ✅ Redirection si non connecté
- ✅ Contenu adapté au rôle
- ✅ Affichage des informations utilisateur

**Accès**: Réservé aux utilisateurs connectés

### 8. **auth.html** - Formulaires

Contient:
- ✅ Formulaire de connexion
- ✅ Formulaire d'inscription
- ✅ Onglets basculables
- ✅ Validation côté client
- ✅ Appels AJAX vers les endpoints PHP
- ✅ Gestion des messages d'erreur/succès

---

## Configuration XAMPP

### Vérifier le DocumentRoot d'Apache

```bash
# Ouvrir le fichier de configuration Apache
C:\xampp\apache\conf\httpd.conf

# Chercher la ligne DocumentRoot
DocumentRoot "C:/xampp/htdocs"

# Vérifier que votre projet est dans ce dossier
C:\xampp\htdocs\comind_v02\
```

### Vérifier la Configuration PHP

Créer un fichier `info.php` dans le dossier du projet:

```php
<?php phpinfo(); ?>
```

Accès: [http://localhost/comind_v02/info.php](http://localhost/comind_v02/info.php)

Vérifier:
- ✅ PHP version 7.4+
- ✅ PDO support
- ✅ MySQL support

### Configuration config.php

Adapter les constantes au besoin:

```php
define('DB_HOST', 'localhost');      // Par défaut pour XAMPP
define('DB_PORT', '3306');           // Port MySQL
define('DB_NAME', 'comind_v02');     // Nom de la base
define('DB_USER', 'root');           // Utilisateur (root par défaut XAMPP)
define('DB_PASS', '');               // Pas de mot de passe par défaut
```

---

## Test du Système

### Test 1: Inscription

```bash
URL: http://localhost/comind_v02/auth.html

1. Cliquer sur l'onglet "Inscription"
2. Remplir les champs:
   - Prénom: Jean
   - Nom: Dupont
   - Email: jean@example.com
   - Mot de passe: password123
   - Confirmer: password123
   - Rôle: Apprenant
3. Cliquer "S'inscrire"
4. ✅ Message de succès

Vérification BD:
http://localhost/phpmyadmin
Aller dans comind_v02 > utilisateurs
Vérifier que l'utilisateur est créé ✅
```

### Test 2: Connexion - Apprenant

```bash
URL: http://localhost/comind_v02/auth.html

1. Onglet "Connexion" (par défaut)
2. Remplir les champs:
   - Email: jean@example.com
   - Mot de passe: password123
3. Cliquer "Se connecter"
4. ✅ Redirection vers index.html
5. ✅ Menu affiche le nom de l'utilisateur
```

### Test 3: Connexion - Formateur

```bash
1. S'inscrire en tant que Formateur (rôle: Formateur)
2. Se connecter avec ce compte
3. ✅ Redirection vers dashboard.html (pas index.html)
4. ✅ Affichage du contenu spécifique au formateur
```

### Test 4: Déconnexion

```bash
1. Être connecté
2. Cliquer "Déconnexion"
3. ✅ Session détruite
4. ✅ Redirection vers index.html
5. ✅ Menu reset (montre "Se connecter")
```

### Test 5: Protection des Pages

```bash
1. Accéder à http://localhost/comind_v02/dashboard.php
   - Non connecté → Redirection vers auth.html ✅
   - Connecté → Affichage du dashboard ✅

2. Accéder à http://localhost/comind_v02/api-session.php
   - Retourne JSON avec informations session ✅
```

### Test 6: Erreurs

```bash
# Email déjà utilisé
- S'inscrire 2x avec le même email
- ✅ Message d'erreur

# Mot de passe incorrect
- Connexion avec un mauvais mot de passe
- ✅ Message d'erreur

# Email invalide
- S'inscrire avec "aaa" (pas un email)
- ✅ Message d'erreur

# Mots de passe ne correspondent pas
- S'inscrire avec password1 et password2
- ✅ Message d'erreur
```

---

## FAQ & Dépannage

### Q: Je reçois l'erreur "SQLSTATE[HY000]: General error"

**A:** Vérifier la configuration config.php:
```php
// Vérifier les paramètres
DB_HOST = 'localhost'
DB_USER = 'root'
DB_PASS = ''  // Vide par défaut
DB_NAME = 'comind_v02'
```

### Q: La base de données n'existe pas

**A:** Créer manuellement:
```bash
# Ouvrir phpMyAdmin
http://localhost/phpmyadmin

# Créer une nouvelle base:
- Nom: comind_v02
- Collation: utf8mb4_unicode_ci
- Importer database.sql
```

### Q: Les fichiers PHP s'affichent en texte

**A:** Apache n'est pas démarré. Vérifier:
```bash
1. XAMPP Control Panel → Apache "Start"
2. Vérifier http://localhost/ → Accueil XAMPP
3. Redémarrer Apache si nécessaire
```

### Q: Les sessions ne persistent pas

**A:** Vérifier le dossier de session PHP:
```bash
C:\xampp\tmp\

# Doit être accessible en écriture
# Redémarrer Apache si nécessaire
```

### Q: Erreur "Undefined variable: pdo"

**A:** Vérifier que `config.php` est bien inclus:
```php
<?php
require_once 'config.php';  // ← Doit être présent
?>
```

### Q: Les mots de passe ne correspondent pas après connexion

**A:** Normal ! Les mots de passe sont hashés en BCRYPT, non réversibles.
- La vérification est effectuée avec `password_verify()`
- Le hash en BD commence par `$2y$10$`

### Q: Puis-je modifier le rôle après inscription ?

**A:** Non, le rôle est fixé. Pour modifier:

```php
// Ajouter dans config.php:
function updateUserRole($userId, $newRole) {
    global $pdo;
    if (!in_array($newRole, ['apprenant', 'formateur'])) {
        return false;
    }
    $stmt = $pdo->prepare("UPDATE utilisateurs SET role = ? WHERE id = ?");
    return $stmt->execute([$newRole, $userId]);
}
```

### Q: Comment protéger une page PHP ?

**A:** Ajouter au début du fichier:
```php
<?php
require_once 'config.php';

// Vérifier la connexion
if (!isUserLoggedIn()) {
    header('Location: auth.html');
    exit;
}

// Vérifier le rôle
if (!hasRole('formateur')) {
    die('Accès réservé aux formateurs');
}

// Le reste du code...
?>
```

### Q: Puis-je utiliser un autre serveur que XAMPP ?

**A:** Oui ! Le code fonctionne avec:
- WAMP
- LAMP (Linux)
- Hébergement partagé (OVH, Hostinger, etc.)
- Autres serveurs PHP 7.4+

Il suffit d'adapter la configuration `config.php`.

---

## Prochaines Étapes

### Court Terme
- ✅ Système authentification fonctionnel
- [ ] Email de confirmation
- [ ] Mot de passe oublié
- [ ] Édition du profil

### Moyen Terme
- [ ] Avatar utilisateur
- [ ] Différenciation complète apprenants/formateurs
- [ ] Système de notification
- [ ] Intégration courses (DB)

### Long Terme
- [ ] OAuth (Google, GitHub)
- [ ] 2FA (Authentification 2 facteurs)
- [ ] API REST complète
- [ ] Mobile app (React Native, Flutter)

---

## Support & Ressources

- **Documentation PHP**: https://www.php.net/manual/
- **PDO Manual**: https://www.php.net/manual/en/book.pdo.php
- **XAMPP Documentation**: https://www.apachefriends.org/
- **MySQL Documentation**: https://dev.mysql.com/doc/

---

## Licence

Ce code est libre d'utilisation pour les projets éducatifs et commerciaux.

**Date**: Juin 2026  
**Version**: 2.0  
**Auteur**: Expert Développement Web

---

**Dernière mise à jour**: 1er Juin 2026
