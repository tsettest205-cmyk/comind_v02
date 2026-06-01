# 🗂️ GUIDE ARCHIVAGE - Nettoyage des Doublons

## 🎯 Problème Identifié

Vous avez **2 copies** de chaque fichier :

```
❌ DOUBLE - À la racine (ANCIEN)    vs    ✅ NOUVEAU - Dans les dossiers
auth.html                           public/pages/auth.html
config.php                          backend/includes/config.php
styles.css                          public/css/styles.css
auth.js                             src/js/auth.js
assets/                             public/assets/
css/                                public/css/
js/                                 src/js/
login.php                           backend/api/login.php
register.php                         backend/api/register.php
... et plus
```

**Solution** : Archiver les fichiers à la racine vers `_OLD_FILES/`

---

## 🚀 Comment Archiver (3 Options)

### **Option 1 : Script PowerShell (RECOMMANDÉ - Facile)**

#### Windows 10/11 :

```powershell
1. Ouvrir PowerShell en Admin (Windowskey + X → Windows PowerShell (Admin))
2. Naviguer vers le projet :
   cd C:\xampp\htdocs\comind_v02

3. Exécuter le script :
   .\Archiver-AnciensFichiers.ps1

4. Appuyer sur Entrée quand demandé
```

✅ **Avantage** : Automatique, coloré, sûr

---

### **Option 2 : Script Batch (Windows)**

```batch
1. Ouvrir l'Explorateur de fichiers
2. Aller dans C:\xampp\htdocs\comind_v02
3. Double-cliquer sur ARCHIVER_ANCIENS_FICHIERS.bat
4. Appuyer sur une touche quand demandé
```

✅ **Avantage** : Simple, ne nécessite pas PowerShell

---

### **Option 3 : Manuel avec VS Code (Sûr - À faire si les scripts ne marchent pas)**

```
1. VS Code → Explorer (Ctrl+Shift+E)
2. À la racine de comind_v02/, créer nouveau dossier
   → Clic droit → New Folder → _OLD_FILES
3. Pour chaque fichier ancien :
   → Clic droit → Cut
   → Ouvrir _OLD_FILES/
   → Clic droit → Paste
```

**Fichiers à déplacer** (voir liste ci-dessous)

---

## 📋 Fichiers à Archiver (Liste Complète)

### HTML Files (13)
```
☐ auth.html
☐ index.html
☐ cours.html
☐ cours-detail.html
☐ dashboard.html
☐ diagnostic.html
☐ contact.html
☐ aide.html
☐ profil.html
☐ landing.html
☐ onboarding.html
☐ lecteur.html
☐ systeme-ui.html
```

### CSS & JavaScript (2)
```
☐ styles.css
☐ auth.js
```

### PHP (10)
```
☐ config.php
☐ login.php
☐ register.php
☐ logout.php
☐ api-session.php
☐ dashboard.php
☐ validation.php
☐ setup-test-user.php
☐ test-connection.php
☐ exemple-integration.php
```

### Dossiers (3)
```
☐ assets/    → _OLD_FILES/assets/
☐ css/       → _OLD_FILES/css_old/
☐ js/        → _OLD_FILES/js_old/
```

---

## 📊 Avant / Après

### ❌ AVANT (Mélange à la racine)
```
comind_v02/
├── auth.html           ← Ancien
├── config.php          ← Ancien
├── styles.css          ← Ancien
├── auth.js             ← Ancien
├── assets/             ← Ancien
├── css/                ← Ancien
├── js/                 ← Ancien
├── login.php           ← Ancien
├── register.php        ← Ancien
├── public/             ← Nouveau
├── src/                ← Nouveau
├── backend/            ← Nouveau
└── ... (CHAOS)
```

### ✅ APRÈS (Propre et organisé)
```
comind_v02/
├── public/              ← Nouveau - Pages HTML
├── src/                 ← Nouveau - JS frontend
├── backend/             ← Nouveau - PHP
├── database/            ← Documentation
├── docs/
├── .env                 ← Configuration
├── .gitignore
├── README.md
├── _OLD_FILES/          ← Anciens fichiers archivés
│   ├── auth.html
│   ├── config.php
│   ├── assets/
│   └── ... (tout ancien)
└── ... (docs)
```

---

## ✅ Étapes Complètes

### Étape 1 : Archiver les Anciens Fichiers
```
Choisir l'option qui vous convient :
[ ] Option 1 - PowerShell (recommandé)
[ ] Option 2 - Batch
[ ] Option 3 - Manuel VS Code
```

### Étape 2 : Vérifier le Résultat
```
☐ _OLD_FILES/ contient tous les anciens fichiers
☐ À la racine, plus d'auth.html, config.php, styles.css, etc.
☐ public/, src/, backend/ contiennent les nouveaux fichiers
```

### Étape 3 : Tester l'Application
```
☐ Ouvrir http://localhost/comind_v02/public/
☐ Vérifier que tout charge correctement
☐ Tester les liens, formulaires, API
```

### Étape 4 : Supprimer l'Ancien (Optionnel)
```
Après confirmation que tout fonctionne :
☐ Clic droit sur _OLD_FILES/
☐ Supprimer le dossier
```

---

## 🧪 Vérification Après Archivage

### À la racine (doit être **VIDE** de fichiers métier)
```
❌ PAS d'auth.html
❌ PAS d'config.php
❌ PAS d'styles.css
❌ PAS d'auth.js
❌ PAS d'assets/
❌ PAS d'css/
❌ PAS d'js/
```

### public/ (doit avoir)
```
✅ index.html
✅ pages/
✅ css/styles.css
✅ assets/
```

### backend/ (doit avoir)
```
✅ api/login.php
✅ api/register.php
✅ api/session.php
✅ api/logout.php
✅ includes/config.php
```

### src/ (doit avoir)
```
✅ js/auth.js
✅ js/navigation.js (s'il existe)
```

---

## 🐛 Troubleshooting

### PowerShell : "Cannot be loaded because running scripts is disabled"

**Solution** :
```powershell
# Exécuter une seule fois (en Admin) :
Set-ExecutionPolicy -ExecutionPolicy RemoteSigned -Scope CurrentUser

# Puis relancer le script
.\Archiver-AnciensFichiers.ps1
```

### Erreur "Access Denied" pendant l'archivage

**Cause** : Un fichier est ouvert dans VS Code ou le navigateur

**Solution** :
1. Fermer VS Code
2. Fermer les onglets du navigateur
3. Relancer le script

### Les chemins ne marchent plus après archivage

**Cause** : Les fichiers ont été archivés mais les includes PHP pointent aux anciens chemins

**Solution** : Vérifier les `require_once` dans backend/ :
```php
// Doit être comme ça maintenant :
require_once __DIR__ . '/../includes/config.php';
```

---

## 📞 Besoin d'Aide ?

Si les scripts ne marchent pas, vous pouvez :

1. **Utiliser VS Code** (Option 3) - Glisser/Déposer
2. **Utiliser l'Explorateur Windows** - Cut/Paste
3. **Consulter** : STRUCTURE_MIGRATION.md

---

## ⏱️ Temps Estimé

| Étape | Durée |
|-------|-------|
| Exécuter le script | 1-2 min |
| Vérifier le résultat | 2-3 min |
| Tester l'application | 5-10 min |
| **TOTAL** | **~10-15 min** |

---

## 📝 Résumé

**Avant** : Fichiers dupliqués (racine + dossiers)  
**Après** : Fichiers organisés + anciens archivés  
**Bénéfice** : Code propre, professionnel, prêt pour la production ✨

---

**Date** : 1er Juin 2026  
**Version** : 2.0
