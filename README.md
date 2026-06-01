# 🎯 README - CoMind v2.0

CoMind est une plateforme de formation en ligne moderne, scalable et sécurisée.

## 📌 Vue d'Ensemble

- **Framework** : HTML/CSS/JavaScript (Frontend) + PHP (Backend)
- **Base de Données** : MySQL avec PDO
- **Authentification** : Système de rôles (Apprenant/Formateur)
- **Architecture** : Structurée et professionnelle

## 🚀 Démarrage Rapide

### Prérequis
- XAMPP (PHP 7.4+, MySQL)
- VS Code (optionnel)
- Navigateur moderne

### Installation

```bash
# 1. Créer la base de données
# Ouvrir phpMyAdmin : http://localhost/phpmyadmin
# Créer une base "comind_v02" (utf8mb4_unicode_ci)

# 2. Importer le schéma
# Importer database/database.sql

# 3. Configurer .env
# Adapter les variables à votre système

# 4. Accéder à l'application
# http://localhost/comind_v02/public/
```

## 📁 Structure

```
public/           # Frontend statique
src/              # JavaScript métier
backend/          # Endpoints PHP
database/         # Schéma SQL
docs/             # Documentation
```

Voir **STRUCTURE_MIGRATION.md** pour plus de détails.

## 🔐 Authentification

### Créer des Utilisateurs de Test

```bash
http://localhost/comind_v02/setup-test-user.php
```

Utilisateurs créés :
- `jean@example.com` / `password123` (Apprenant)
- `marie@example.com` / `password123` (Formateur)

## 🔗 Endpoints API

| Endpoint | Méthode | Description |
|----------|---------|-------------|
| `backend/api/login.php` | POST | Connexion |
| `backend/api/register.php` | POST | Inscription |
| `backend/api/session.php` | GET | Vérifier session |
| `backend/api/logout.php` | GET | Déconnexion |

## 📚 Documentation

- [Guide Installation](GUIDE_INSTALLATION.md)
- [Structure Migration](STRUCTURE_MIGRATION.md)
- [Architecture](ARCHITECTURE.md)
- [API Reference](API_REFERENCE.md)

## 🛠️ Outils Recommandés

VS Code Extensions :
- Material Icon Theme
- Prettier (Formatage)
- PHP Intelephense
- Thunder Client (Tests API)

## 📞 Support

Pour toute question, consultez la documentation complète dans le dossier `docs/`.

---

**Version** : 2.0  
**Dernière mise à jour** : 1er Juin 2026
