# SGK Souvenir – Guide d'installation

## Prérequis
- PHP 8.0+
- MySQL 5.7+ ou MariaDB
- Serveur web : Apache / Nginx / XAMPP / WAMP / Laragon

---

## Installation

### 1. Copier les fichiers
Placez tous les fichiers dans votre dossier web (ex: `htdocs/sgk_souvenir/` ou `www/sgk_souvenir/`).

### 2. Configurer la base de données
Éditez `db.php` et modifiez selon votre configuration :
```php
$host = "localhost";
$db   = "sgk_souvenir";
$user = "root";      // votre utilisateur MySQL
$pass = "";          // votre mot de passe MySQL
```

### 3. Créer la base de données
Via phpMyAdmin ou MySQL CLI :
```sql
CREATE DATABASE sgk_souvenir CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### 4. Initialiser les tables et le compte admin
Accédez à : `http://localhost/sgk_souvenir/setup_admin.php`

Cela va :
- Créer les tables `users` et `files`
- Créer le compte administrateur
- Créer le dossier `uploads/`

**⚠️ Supprimez `setup_admin.php` après usage pour la sécurité !**

---

## Compte Admin

| Champ | Valeur |
|-------|--------|
| Utilisateur | `Enselmas` |
| Mot de passe | `Enselmas@2006` |
| URL Admin | `/admin.php` |

---

## Structure des fichiers

```
sgk_souvenir/
├── index.php           → Page d'accueil
├── index.html          → Redirection vers index.php
├── login.php           → Page de connexion
├── login_action.php    → Traitement connexion
├── register.php        → Page d'inscription
├── register_action.php → Traitement inscription
├── logout.php          → Déconnexion
├── dashboard.php       → Espace utilisateur
├── upload_action.php   → Upload de fichiers
├── download.php        → Téléchargement sécurisé
├── delete.php          → Suppression fichier
├── delete_multiple.php → Suppression multiple
├── delete_user.php     → Suppression utilisateur (admin)
├── admin.php           → Panneau d'administration
├── db.php              → Connexion base de données
├── setup_admin.php     → Script d'installation (à supprimer après)
├── style.css           → Styles globaux
├── script.js           → Scripts globaux
├── hom.png             → Image hero
└── uploads/            → Dossier des fichiers uploadés (créé automatiquement)
```

---

## Fonctionnalités

### Utilisateur
- ✅ Inscription / Connexion sécurisée
- ✅ Upload multiple par glisser-déposer ou clic
- ✅ Galerie avec aperçu images et vidéos
- ✅ Lecteur audio intégré
- ✅ Visualisation en modal plein écran
- ✅ Téléchargement de fichiers
- ✅ Suppression individuelle ou multiple (avec confirmation)
- ✅ Statistiques (nb images, vidéos, audios, autres)

### Admin (Enselmas)
- ✅ Tableau de bord avec statistiques
- ✅ Gestion des utilisateurs (liste, suppression)
- ✅ Vue de tous les fichiers de tous les utilisateurs
- ✅ Recherche dans les utilisateurs et fichiers
- ✅ Suppression de fichiers de n'importe quel utilisateur
- ✅ Suppression d'utilisateur (avec tous ses fichiers)

---

## Sécurité
- Mots de passe hashés avec `password_hash()` (bcrypt)
- Requêtes SQL paramétrées (PDO prepare)
- Vérification de session sur chaque page protégée
- Vérification de propriété avant suppression
- Régénération de session à la connexion
