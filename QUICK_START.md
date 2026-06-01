# 🚀 DÉMARRAGE RAPIDE - SYSTÈME D'AUTHENTIFICATION PDO

## 5 Minutes pour Démarrer

### Étape 1: Démarrer XAMPP (30 secondes)

```bash
# Windows
C:\xampp\xampp-control.exe

# Cliquer START:
✓ Apache
✓ MySQL
```

### Étape 2: Créer la Base de Données (2 minutes)

```bash
# Ouvrir http://localhost/phpmyadmin

# 1. Nouvelle base de données
   Nom: comind_v02
   Collation: utf8mb4_unicode_ci
   → Créer

# 2. Sélectionner comind_v02 → Importer

# 3. Parcourir → Sélectionner database.sql → Exécuter
```

### Étape 3: Copier les Fichiers (30 secondes)

```bash
# Copier tous les fichiers PHP dans:
C:\xampp\htdocs\comind_v02\

Fichiers requis:
✓ config.php
✓ register.php
✓ login.php
✓ logout.php
✓ api-session.php
✓ dashboard.php
✓ auth.html
```

### Étape 4: Tester (1 minute)

```bash
# Ouvrir: http://localhost/comind_v02/auth.html

# Inscription
1. Cliquer "Inscription"
2. Remplir le formulaire
3. Cliquer "S'inscrire"
4. ✅ "Inscription réussie"

# Connexion
1. Cliquer "Connexion"
2. Email + Mot de passe
3. Cliquer "Se connecter"
4. ✅ Redirection dashboard
```

---

## Fichiers PHP Fournis

| Fichier | Rôle | Statut |
|---------|------|--------|
| `config.php` | Configuration PDO + Fonctions | ✅ Prêt |
| `register.php` | Inscription | ✅ Prêt |
| `login.php` | Connexion | ✅ Prêt |
| `logout.php` | Déconnexion | ✅ Prêt |
| `api-session.php` | Vérification session | ✅ Prêt |
| `dashboard.php` | Page protégée (exemple) | ✅ Prêt |
| `database.sql` | Script BD | ✅ Prêt |

---

## Points Clés

✅ **Sécurité**:
- BCRYPT (Password Hashing)
- PDO (Anti SQL Injection)
- Sessions Côté Serveur
- Email UNIQUE

✅ **Fonctionnalités**:
- Inscription avec validation
- Connexion avec gestion session
- Redirection selon rôle (Apprenant/Formateur)
- Page protégée

✅ **Code**:
- Propre et commenté
- Structure modulaire
- Gestion d'erreurs complète
- Réponses JSON standardisées

---

## Structure XAMPP

```
C:\xampp\
├── htdocs\
│   └── comind_v02\          ← METTRE LES FICHIERS ICI
│       ├── config.php
│       ├── register.php
│       ├── login.php
│       ├── logout.php
│       ├── api-session.php
│       ├── dashboard.php
│       ├── auth.html
│       └── database.sql
├── apache\
├── mysql\
└── php\
```

---

## Accès URLs

| URL | Rôle |
|-----|------|
| `http://localhost/comind_v02/auth.html` | Formulaires |
| `http://localhost/comind_v02/dashboard.php` | Page protégée |
| `http://localhost/comind_v02/api-session.php` | API Session |
| `http://localhost/phpmyadmin` | Gestion BD |

---

## Configuration config.php

Adapter si nécessaire:

```php
define('DB_HOST', 'localhost');    // Serveur MySQL
define('DB_PORT', '3306');         // Port MySQL
define('DB_NAME', 'comind_v02');   // Nom BD
define('DB_USER', 'root');         // Utilisateur MySQL
define('DB_PASS', '');             // Pas de MDP par défaut
```

---

## Données de Test

**Apprenant**:
```
Email: jean@example.com
Password: password123
```

**Formateur**:
```
Email: marie@example.com
Password: password456
```

---

## Dépannage Rapide

| Problème | Solution |
|----------|----------|
| Erreur PDO | Vérifier config.php + MySQL démarré |
| 404 Not Found | Fichiers pas dans `C:\xampp\htdocs\comind_v02\` |
| Page blanche | Vérifier logs: `C:\xampp\apache\logs\error.log` |
| Email déjà utilisé | Utiliser un autre email |
| Mot de passe incorrect | Vérifier la casse |

---

## Prochaines Étapes

1. **Customiser**: Adapter HTML/CSS à vos besoins
2. **Ajouter Fonctionnalités**: Email, 2FA, OAuth
3. **Déployer**: Sur serveur web (OVH, etc.)
4. **Sécuriser**: HTTPS + Rate Limiting

---

## Documentation Complète

- **GUIDE_INSTALLATION.md** - Installation détaillée
- **API_REFERENCE.md** - Endpoints API
- **TEST_GUIDE.md** - Tests complets

---

**Besoin d'aide ?** Voir les fichiers .md correspondants.

**Bonne chance! 🎉**
