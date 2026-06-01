# 📡 RÉFÉRENCE API - ENDPOINTS AUTHENTIFICATION

## Vue d'Ensemble

L'API d'authentification fournit 5 endpoints pour gérer l'inscription, la connexion et la gestion de session.

---

## 1. POST /register.php - Inscription Utilisateur

Crée un nouveau compte utilisateur avec validation complète.

### Request

**URL**: `http://localhost/comind_v02/register.php`

**Méthode**: `POST`

**Headers**:
```
Content-Type: application/json
```

**Body** (JSON):
```json
{
  "prenom": "Jean",
  "nom": "Dupont",
  "email": "jean.dupont@example.com",
  "password": "SecurePass123",
  "password_confirm": "SecurePass123",
  "role": "apprenant"
}
```

### Paramètres

| Paramètre | Type | Requis | Validation | Exemple |
|-----------|------|--------|-----------|---------|
| `prenom` | string | ✅ | 2-100 caractères | Jean |
| `nom` | string | ✅ | 2-100 caractères | Dupont |
| `email` | string | ✅ | Email valide, UNIQUE | jean@example.com |
| `password` | string | ✅ | 8-128 caractères | SecurePass123 |
| `password_confirm` | string | ✅ | Doit = password | SecurePass123 |
| `role` | string | ✅ | apprenant \| formateur | apprenant |

### Response - Succès (201)

```json
{
  "success": true,
  "message": "Inscription réussie ! Vous pouvez maintenant vous connecter.",
  "data": {
    "user_id": 1,
    "email": "jean.dupont@example.com",
    "role": "apprenant"
  }
}
```

### Response - Erreur (400)

```json
{
  "success": false,
  "message": "Les mots de passe ne correspondent pas"
}
```

### Codes HTTP

| Code | Signification |
|------|---------------|
| 201 | Inscription réussie |
| 400 | Données invalides |
| 409 | Email déjà utilisé |
| 405 | Méthode non autorisée |
| 500 | Erreur serveur |

### Exemples d'Utilisation

**JavaScript (Fetch)**:
```javascript
const data = {
  prenom: 'Jean',
  nom: 'Dupont',
  email: 'jean@example.com',
  password: 'password123',
  password_confirm: 'password123',
  role: 'apprenant'
};

fetch('http://localhost/comind_v02/register.php', {
  method: 'POST',
  headers: { 'Content-Type': 'application/json' },
  body: JSON.stringify(data)
})
.then(res => res.json())
.then(data => console.log(data));
```

**cURL**:
```bash
curl -X POST http://localhost/comind_v02/register.php \
  -H "Content-Type: application/json" \
  -d '{
    "prenom": "Jean",
    "nom": "Dupont",
    "email": "jean@example.com",
    "password": "password123",
    "password_confirm": "password123",
    "role": "apprenant"
  }'
```

**PowerShell**:
```powershell
$body = @{
    prenom = "Jean"
    nom = "Dupont"
    email = "jean@example.com"
    password = "password123"
    password_confirm = "password123"
    role = "apprenant"
} | ConvertTo-Json

Invoke-WebRequest -Uri "http://localhost/comind_v02/register.php" `
  -Method POST `
  -ContentType "application/json" `
  -Body $body
```

---

## 2. POST /login.php - Connexion Utilisateur

Authentifie un utilisateur et crée une session.

### Request

**URL**: `http://localhost/comind_v02/login.php`

**Méthode**: `POST`

**Headers**:
```
Content-Type: application/json
Cookie: PHPSESSID=xxxxx (optionnel si session existe)
```

**Body** (JSON):
```json
{
  "email": "jean.dupont@example.com",
  "password": "SecurePass123",
  "remember_me": false
}
```

### Paramètres

| Paramètre | Type | Requis | Validation | Exemple |
|-----------|------|--------|-----------|---------|
| `email` | string | ✅ | Email valide | jean@example.com |
| `password` | string | ✅ | 8-128 caractères | SecurePass123 |
| `remember_me` | boolean | ❌ | true \| false | false |

### Response - Succès (200)

```json
{
  "success": true,
  "message": "Connexion réussie. Redirection en cours...",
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

**Note**: La session est automatiquement créée côté serveur (cookie PHPSESSID)

### Response - Erreur (401)

```json
{
  "success": false,
  "message": "Email ou mot de passe incorrect"
}
```

### Codes HTTP

| Code | Signification |
|------|---------------|
| 200 | Connexion réussie |
| 400 | Données invalides |
| 401 | Authentification échouée |
| 403 | Compte désactivé |
| 405 | Méthode non autorisée |
| 500 | Erreur serveur |

### Redirection selon Rôle

```json
"redirect_url": "dashboard.html"  // Si rôle = "formateur"
```
ou
```json
"redirect_url": "index.html"      // Si rôle = "apprenant"
```

### Exemples d'Utilisation

**JavaScript (Fetch)**:
```javascript
async function login(email, password) {
  const response = await fetch('http://localhost/comind_v02/login.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    credentials: 'include',  // Inclure les cookies
    body: JSON.stringify({
      email: email,
      password: password,
      remember_me: false
    })
  });

  const data = await response.json();
  
  if (data.success) {
    window.location.href = data.data.redirect_url;
  } else {
    alert('Erreur: ' + data.message);
  }
}
```

**cURL**:
```bash
curl -X POST http://localhost/comind_v02/login.php \
  -H "Content-Type: application/json" \
  -c cookies.txt \
  -d '{
    "email": "jean@example.com",
    "password": "password123",
    "remember_me": false
  }'
```

---

## 3. GET /logout.php - Déconnexion

Détruit la session de l'utilisateur.

### Request

**URL**: `http://localhost/comind_v02/logout.php`

**Méthode**: `GET`

**Cookies**: Doit être connecté (PHPSESSID)

### Response

**Redirection**: `Location: index.html` (HTTP 302)

La session est supprimée et le cookie PHPSESSID est invalidé.

### Exemples d'Utilisation

**HTML**:
```html
<a href="logout.php">Déconnexion</a>
```

**JavaScript**:
```javascript
function logout() {
  window.location.href = 'logout.php';
}
```

**cURL**:
```bash
curl -X GET http://localhost/comind_v02/logout.php \
  -b cookies.txt
```

---

## 4. GET /api-session.php - Vérification Session

Retourne les informations de session actuelles en JSON.

**Utile pour**: Vérifier la connexion au chargement de la page, mettre à jour l'interface.

### Request

**URL**: `http://localhost/comind_v02/api-session.php`

**Méthode**: `GET`

**Cookies**: PHPSESSID (optionnel)

### Response - Connecté (200)

```json
{
  "logged_in": true,
  "user": {
    "id": 1,
    "prenom": "Jean",
    "nom": "Dupont",
    "email": "jean@example.com",
    "role": "apprenant",
    "date_creation": "2026-06-01 10:30:00"
  }
}
```

### Response - Non Connecté (200)

```json
{
  "logged_in": false,
  "user": null
}
```

### Exemples d'Utilisation

**JavaScript (Au chargement de la page)**:
```javascript
async function checkSession() {
  const response = await fetch('http://localhost/comind_v02/api-session.php');
  const data = await response.json();
  
  if (data.logged_in) {
    console.log('Connecté en tant que: ' + data.user.prenom);
    updateNavBar(data.user);
  } else {
    console.log('Non connecté');
    showLoginButton();
  }
}

// Au chargement
document.addEventListener('DOMContentLoaded', checkSession);
```

**Vue.js**:
```javascript
export default {
  async mounted() {
    const response = await fetch('/api-session.php');
    this.user = await response.json();
  },
  data() {
    return {
      user: null
    };
  }
}
```

---

## Gestion des Erreurs

### Erreur 400 - Données Invalides

```json
{
  "success": false,
  "message": "Champs manquants: prenom, email"
}
```

**À faire**: Vérifier que tous les champs requis sont présents et valides.

### Erreur 401 - Non Authentifié

```json
{
  "success": false,
  "message": "Email ou mot de passe incorrect"
}
```

**À faire**: Vérifier les identifiants saisis.

### Erreur 409 - Conflit (Email Déjà Utilisé)

```json
{
  "success": false,
  "message": "Cet email est déjà utilisé. Veuillez vous connecter ou utiliser un autre email."
}
```

**À faire**: Utiliser un autre email ou se connecter avec celui-ci.

### Erreur 500 - Erreur Serveur

```json
{
  "success": false,
  "message": "Erreur lors de la création du compte."
}
```

**À faire**:
1. Vérifier les logs PHP (`C:\xampp\apache\logs\error.log`)
2. Vérifier la connexion à la BD dans `config.php`
3. Vérifier que la BD existe

---

## Sécurité

### ✅ Mesures Implémentées

- **BCRYPT Hashing** (Cost: 10) pour les mots de passe
- **Requêtes Préparées** (PDO) contre SQL Injection
- **Sessions Côté Serveur** (pas de tokens dans les cookies)
- **Email UNIQUE** pour éviter les doublons
- **HttpOnly Cookies** protection XSS
- **Validation Double** (client + serveur)

### ⚠️ En Production

Ajouter:
1. **HTTPS** (Certificat SSL/TLS)
2. **CORS** (si API depuis autre domaine)
3. **Rate Limiting** (limiteur de requêtes)
4. **CSRF Protection** (tokens CSRF)
5. **Email Verification** (confirmation email)
6. **Password Reset** (réinitialisation)

### Exemple: Protéger une Page PHP

```php
<?php
require_once 'config.php';

// Vérifier la connexion
if (!isUserLoggedIn()) {
    http_response_code(401);
    die(json_encode(['error' => 'Non authentifié']));
}

// Vérifier le rôle (optionnel)
if (!hasRole('formateur')) {
    http_response_code(403);
    die(json_encode(['error' => 'Accès refusé']));
}

// Le reste du code...
?>
```

---

## Tests avec Postman

### Importer les Endpoints

1. Ouvrir Postman
2. **File** → **New** → **Collection**
3. Ajouter chaque endpoint:

#### Endpoint 1: Register
- **Name**: Register User
- **Method**: POST
- **URL**: `http://localhost/comind_v02/register.php`
- **Body** → **Raw** → **JSON**:
```json
{
  "prenom": "Test",
  "nom": "User",
  "email": "test@example.com",
  "password": "password123",
  "password_confirm": "password123",
  "role": "apprenant"
}
```

#### Endpoint 2: Login
- **Name**: Login User
- **Method**: POST
- **URL**: `http://localhost/comind_v02/login.php`
- **Body** → **Raw** → **JSON**:
```json
{
  "email": "test@example.com",
  "password": "password123"
}
```

#### Endpoint 3: Get Session
- **Name**: Get Session
- **Method**: GET
- **URL**: `http://localhost/comind_v02/api-session.php`

---

## Intégration Frontend

### Dans index.html

```html
<script>
  // Au chargement de la page
  fetch('api-session.php')
    .then(r => r.json())
    .then(data => {
      if (data.logged_in) {
        document.getElementById('nav-user').textContent = data.user.prenom;
        document.getElementById('btn-logout').style.display = 'block';
      }
    });
</script>
```

### Dans les Formulaires

```javascript
document.getElementById('login-form').addEventListener('submit', async (e) => {
  e.preventDefault();
  
  const response = await fetch('login.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({
      email: form.email.value,
      password: form.password.value
    })
  });
  
  const data = await response.json();
  if (data.success) {
    window.location = data.data.redirect_url;
  }
});
```

---

## Conclusion

L'API d'authentification offre une solution complète et sécurisée pour gérer les utilisateurs avec différents rôles.

**Support**: Voir GUIDE_INSTALLATION.md pour plus d'aide
