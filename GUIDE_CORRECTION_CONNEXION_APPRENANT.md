# 🔧 Guide Complet - Correction Erreur Connexion Apprenants

## 📋 Table des matières
1. [Cause identifiée](#cause-identifiée)
2. [Vérifications backend](#vérifications-backend)
3. [Solutions possibles](#solutions-possibles)
4. [Tests et validation](#tests-et-validation)

---

## 🎯 Cause Identifiée

### Bug Principal: Incompatibilité Structure JSON

**Fichier**: `src/js/auth.js`  
**Lignes problématiques**: 151, 169

#### Avant (❌ ERREUR):
```javascript
const data = await response.json();

if (data.success) {
    localStorage.setItem('user', JSON.stringify(data.user));  // ❌ undefined
    
    setTimeout(() => {
        window.location.href = data.redirect;  // ❌ undefined
    }, 1500);
}
```

#### Après (✅ CORRECT):
```javascript
const data = await response.json();

if (data.success) {
    localStorage.setItem('user', JSON.stringify(data.data.user));  // ✅ correct
    
    setTimeout(() => {
        window.location.href = '/' + data.data.redirect_url.replace(/^\/+/, '');  // ✅ correct
    }, 1500);
}
```

### Pourquoi ça pose problème ?

L'API retourne une **structure imbriquée**:
```json
{
  "success": true,
  "message": "Connexion réussie",
  "data": {
    "user": {
      "id": 1,
      "email": "apprenant@example.com",
      "prenom": "Jean",
      "nom": "Dupont",
      "role": "apprenant"
    },
    "redirect_url": "index.html"
  }
}
```

Mais le JavaScript cherchait:
- `data.user` → ❌ N'existe pas
- `data.redirect` → ❌ N'existe pas

**Cette erreur silent** provoque une redirection vers `undefined`, ce qui affiche une page blanche ou génère l'erreur "Erreur lors de la connexion" vue par l'utilisateur.

---

## 🔍 Vérifications Backend Requises

### ✅ 1. Base de Données

#### Vérifier que la table existe:
```sql
SHOW TABLES;
DESCRIBE utilisateurs;
```

**Résultat attendu**:
```
+---------+--------------+------+-----+---------+----------------+
| Field   | Type         | Null | Key | Default | Extra          |
+---------+--------------+------+-----+---------+----------------+
| id      | int(11)      | NO   | PRI | NULL    | auto_increment |
| prenom  | varchar(100) | NO   |     | NULL    |                |
| nom     | varchar(100) | NO   |     | NULL    |                |
| email   | varchar(255) | NO   | UNI | NULL    |                |
| password| varchar(255) | NO   |     | NULL    |                |
| role    | enum(...)    | NO   |     | apprenant|                |
| ...     |              |      |     |         |                |
+---------+--------------+------+-----+---------+----------------+
```

#### Vérifier les colonnes requises:
```sql
SELECT COLUMN_NAME, COLUMN_TYPE FROM INFORMATION_SCHEMA.COLUMNS 
WHERE TABLE_NAME = 'utilisateurs' 
AND TABLE_SCHEMA = 'comind_v02';
```

**Colonnes requises**:
- ✅ `id` (INT, PRIMARY KEY, AUTO_INCREMENT)
- ✅ `email` (VARCHAR, UNIQUE)
- ✅ `password` (VARCHAR 255+)
- ✅ `role` (ENUM('apprenant', 'formateur'))
- ✅ `prenom` (VARCHAR)
- ✅ `nom` (VARCHAR)

---

### ✅ 2. Comptes Utilisateurs

#### Vérifier que des comptes apprenants existent:
```sql
SELECT id, email, prenom, nom, role FROM utilisateurs WHERE role = 'apprenant';
```

**Si la requête retourne 0 lignes** → Vous devez créer des comptes apprenants.

#### Créer un compte apprenant de test:
```sql
INSERT INTO utilisateurs (prenom, nom, email, password, role) 
VALUES ('Jean', 'Test', 'jean.test@example.com', '$2y$10$examplehashhere', 'apprenant');
```

⚠️ **IMPORTANT**: Le mot de passe DOIT être hashé avec `password_hash()` en PHP.

#### Générer un hash sécurisé (PHP):
```php
<?php
$password = 'VotreMotDePasse123!';
$hash = password_hash($password, PASSWORD_BCRYPT);
echo "Mot de passe: " . $password . "\n";
echo "Hash: " . $hash . "\n";
?>
```

Puis utiliser ce hash dans INSERT.

---

### ✅ 3. Fonction d'Authentification

**Fichier**: `backend/includes/config.php`

#### Vérifier que `verifyPassword()` existe:
```php
// Doit être présent:
function verifyPassword($password, $hash) {
    return password_verify($password, $hash);
}
```

**Cause possible d'erreur**:
- ❌ Utilisation de `md5()` au lieu de `password_verify()`
- ❌ Mauvais ordre d'arguments
- ❌ Fonction non définie

#### Tester la vérification:
```php
<?php
require_once 'backend/includes/config.php';

$password = 'test123';
$hash = '$2y$10$examplehashhere';

// Tester
echo verifyPassword($password, $hash) ? 'OK' : 'ERREUR';
?>
```

---

### ✅ 4. Gestion des Sessions

**Fichier**: `backend/includes/config.php`

#### Vérifier la configuration:
```php
// Doit être avant session_start():
session_name(SESSION_NAME);
session_start();

// Configuration de sécurité:
ini_set('session.cookie_httponly', SESSION_HTTPONLY);
ini_set('session.use_strict_mode', 1);
session_regenerate_id(true);
```

#### Vérifier que la session est bien créée dans login.php:
```php
$_SESSION['user_id'] = $user['id'];
$_SESSION['user_email'] = $user['email'];
$_SESSION['user_role'] = $user['role'];
$_SESSION['user_prenom'] = $user['prenom'];
$_SESSION['user_nom'] = $user['nom'];
```

**Si missing**: Ajoutez toutes ces sessions.

---

### ✅ 5. Gestion des Rôles (APPRENANT vs FORMATEUR)

**Fichier**: `backend/api/login.php`

#### Vérifier la détection du rôle:
```php
// Ligne ~53
$redirect = ($user['role'] === 'formateur') ? 'pages/dashboard.html' : 'index.html';
```

**Comportement attendu**:
- Si `role === 'formateur'` → Redirection vers `/dashboard.html`
- Si `role === 'apprenant'` → Redirection vers `/index.html` ✓

**Test**:
```sql
SELECT id, email, role FROM utilisateurs WHERE email = 'votre.email@example.com';
```

Vérifiez que la colonne `role` contient bien `'apprenant'` (pas `'apprenant '` avec espace, pas `'learner'`, etc.).

---

## 🔧 Solutions Possibles

### Solution 1: Corriger la Structure JSON (PRIORITÉ 1)

**Fichier**: `src/js/auth.js`  
**Ligne**: 151

```javascript
// AVANT
window.location.href = data.redirect;

// APRÈS
window.location.href = '/' + data.data.redirect_url.replace(/^\/+/, '');
```

✅ **État**: ✓ **DÉJÀ CORRIGÉ**

---

### Solution 2: Vérifier/Créer un Compte Apprenant

**Accédez à MySQL**:
```bash
mysql -u root -p
USE comind_v02;
SELECT * FROM utilisateurs WHERE role = 'apprenant';
```

Si aucun résultat → Créez un compte:

```sql
INSERT INTO utilisateurs (prenom, nom, email, password, role, actif) 
VALUES (
  'Jean', 
  'Dupont', 
  'jean.dupont@example.com', 
  '$2y$10$YourHashedPasswordHere', 
  'apprenant', 
  TRUE
);
```

Pour générer le hash, exécutez ce script PHP:
```php
<?php
$password = 'password123';
echo password_hash($password, PASSWORD_BCRYPT);
?>
```

---

### Solution 3: Vérifier les Logs d'Erreur

**Console du navigateur (F12)**:
1. Ouvrez la page `auth.html`
2. Appuyez sur **F12**
3. Allez à l'onglet **Console**
4. Essayez de vous connecter
5. Relevez tous les messages d'erreur rouge

**Logs PHP**:
```bash
# Sur Windows (XAMPP)
C:\xampp\apache\logs\error.log
C:\xampp\php\logs\php_errors.log

# Sur Linux
/var/log/apache2/error.log
tail -f /var/log/php_errors.log
```

---

### Solution 4: Tester avec le Diagnostic

Utilisez le script de diagnostic:
```
http://localhost/comind_v02/tests/diagnostic-login-apprenant.php
```

Ce script :
- ✅ Vérifie la connexion à la BD
- ✅ Vérifie les colonnes de la table
- ✅ Compte les utilisateurs
- ✅ Teste les fonctions hash
- ✅ Vérifie les sessions

---

## 🧪 Tests et Validation

### Test 1: Vérifier la Réponse API

Utilisez **Postman** ou **CURL**:

```bash
curl -X POST http://localhost/comind_v02/backend/api/login.php \
  -d "email=jean.dupont@example.com&password=password123" \
  -H "Content-Type: application/x-www-form-urlencoded"
```

**Résultat attendu**:
```json
{
  "success": true,
  "message": "Connexion réussie",
  "data": {
    "user": {
      "id": 1,
      "email": "jean.dupont@example.com",
      "prenom": "Jean",
      "nom": "Dupont",
      "role": "apprenant"
    },
    "redirect_url": "index.html"
  }
}
```

### Test 2: Vérifier la Redirection

1. Accédez à `/public/pages/auth.html`
2. Remplissez le formulaire avec les identifiants du compte apprenant
3. Cliquez sur "Se connecter"
4. **Résultat attendu**: Redirection vers `/index.html` avec affichage des données utilisateur

### Test 3: Vérifier la Session

Créez un fichier `test-session.php`:
```php
<?php
require_once 'backend/includes/config.php';

echo "Utilisateur connecté: " . (isUserLoggedIn() ? 'OUI' : 'NON') . "\n";

if (isUserLoggedIn()) {
    echo "ID: " . $_SESSION['user_id'] . "\n";
    echo "Email: " . $_SESSION['user_email'] . "\n";
    echo "Rôle: " . $_SESSION['user_role'] . "\n";
}
?>
```

Accédez à: `http://localhost/comind_v02/test-session.php`

---

## 📊 Checklist Complète

- [ ] ✅ Bug JSON corrigé dans `src/js/auth.js`
- [ ] ✅ Table `utilisateurs` existe avec toutes les colonnes
- [ ] ✅ Au moins un compte apprenant existe dans la BD
- [ ] ✅ Mot de passe du compte apprenant est hashé avec `password_hash()`
- [ ] ✅ Fonction `verifyPassword()` existe et utilise `password_verify()`
- [ ] ✅ Session est correctement démarrée et configurée
- [ ] ✅ Rôle `'apprenant'` est correctement défini dans la BD (sans espaces)
- [ ] ✅ Test avec le formulaire fonctionne
- [ ] ✅ Console du navigateur (F12) affiche aucune erreur
- [ ] ✅ Redirection vers `index.html` fonctionne

---

## 🆘 Si Vous Avez Toujours des Problèmes

1. **Vérifiez les logs**:
   - Console F12 du navigateur
   - Logs Apache/PHP

2. **Lancez le diagnostic**:
   ```
   http://localhost/comind_v02/tests/diagnostic-login-apprenant.php
   ```

3. **Testez avec CURL**:
   ```bash
   curl -X POST http://localhost/comind_v02/backend/api/login.php \
     -d "email=test@example.com&password=password123"
   ```

4. **Vérifiez que le .env existe**:
   ```
   DB_HOST=localhost
   DB_PORT=3306
   DB_NAME=comind_v02
   DB_USER=root
   DB_PASS=
   APP_ENV=development
   APP_DEBUG=true
   TIMEZONE=Europe/Paris
   ```

5. **Redémarrez les services**:
   ```bash
   # XAMPP
   Apache: Redémarrer
   MySQL: Redémarrer
   ```

---

**Dernière modification**: 2 juin 2026  
**Status**: ✅ Bug Principal Identifié et Corrigé
