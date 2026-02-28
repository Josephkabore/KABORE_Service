# KABORE MultiTech Services - Site E-Commerce

![PHP](https://img.shields.io/badge/PHP-8.0+-777BB4?style=flat&logo=php)
![MySQL](https://img.shields.io/badge/MySQL-8.0-4479A1?style=flat&logo=mysql)
![Bootstrap](https://img.shields.io/badge/Bootstrap-5.3-7952B3?style=flat&logo=bootstrap)

## 📋 Présentation

KABORE MultiTech Services est une plateforme e-commerce complète développée en PHP/MySQL permettant la vente de produits technologiques et services. Le site dispose d'un système multi-utilisateurs avec gestion des rôles (Admin, Gestionnaire, Client).

**Slogan :** Votre Partenaire en Technologie & Innovation

## 🚀 Fonctionnalités

### Gestion des Utilisateurs
- 🔐 Inscription / Connexion sécurisée
- 🔒 Hachage des mots de passe (password_hash)
- 👥 Gestion des rôles (Admin, Gestionnaire, Client)
- ⚠️ Blocage/déblocage des comptes

### Boutique en Ligne
- 🛒 Panier d'achat
- 📦 Gestion des stocks
- 🏷️ Catégories de produits
- 🔍 Détails produit

### Administration
- 📊 Dashboard statistiques
- 👨‍💼 Gestion des utilisateurs
- 📦 Gestion des produits
- 📋 Gestion des commandes
- 🔔 Système de notifications

### Design
- 📱 Responsive (Mobile, Tablette, PC)
- 🎨 Design moderne et professionnel
- ✨ Animations JavaScript

## 🛠️ Technologies

| Frontend | Backend | Outils |
|----------|---------|--------|
| HTML5 | PHP 8.0+ | VS Code |
| CSS3 | MySQL | WAMP/XAMPP |
| JavaScript | Sessions PHP | phpMyAdmin |

## 📁 Structure du Projet

```
kKABORE_Services/
├── admin/              # Espace administrateur
│   ├── dashboard.php
│   ├── produits/
│   ├── utilisateurs/
│   ├── commandes/
│   └── notifications/
├── config/            # Configuration
│   ├── db.php
│   └── functions.php
├── includes/          # Composants réutilisables
│   ├── header.php
│   ├── footer.php
│   └── navbar.php
├── pages/             # Pages publiques
│   ├── index.php
│   ├── services.php
│   ├── boutique.php
│   ├── produit.php
│   ├── apropos.php
│   ├── contact.php
│   ├── inscription.php
│   └── connexion.php
├── utilisateur/       # Espace utilisateur
│   ├── dashboard.php
│   ├── commandes.php
│   └── profil.php
├── css/               # Styles
│   └── style.css
├── js/                # Scripts
│   └── main.js
├── assets/            # Images et médias
├── database.sql       # Base de données
└── README.md
```

## ⚙️ Installation

### 1. Prérequis
- WAMP Server ou XAMPP installé
- PHP 8.0 ou supérieur
- MySQL 8.0 ou supérieur

### 2. Étapes d'installation

1. **Copier le projet**
   ```
   Copiez le dossier kKABORE_Services dans le dossier www (WAMP) ou htdocs (XAMPP)
   ```

2. **Importer la base de données**
   - Ouvrez phpMyAdmin (http://localhost/phpmyadmin)
   - Créez une base de données `kabore_multitech_db`
   - Importez le fichier `database.sql`

3. **Initialiser le mot de passe admin**
   - Après l'import, ouvrez : http://localhost/kKABORE_Services/reset_admin.php
   - Cela va initialiser le mot de passe admin

4. **Configurer la connexion**
   - Vérifiez les paramètres dans `config/db.php`

5. **Accéder au site**
   - Site : http://localhost/kKABORE_Services
   - Admin : http://localhost/kKABORE_Services/admin

### 3. Compte administrateur par défaut
- **Email :** admin@kabore-multitech.com
- **Mot de passe :** admin123
- **Note :** Exécutez `/reset_admin.php` après l'import de la base de données

## 👥 Rôles et Permissions

| Rôle | Permissions |
|------|-------------|
| **Admin** | Gestion totale du système, utilisateurs, produits, commandes, notifications |
| **Gestionnaire** | Ajout/modification de ses produits, voir ses ventes, lire notifications |
| **Client** | Commander, voir ses commandes, modifier profil |
| **Visiteur** | Voir produits et services (inscription requise pour commander) |

## 🔧 Configuration

### Base de données (config/db.php)
```php
<?php
$host = 'localhost';
$dbname = 'kabore_multitech_db';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erreur de connexion: " . $e->getMessage());
}
?>
```

## 🎨 Couleurs du Site

- **Bleu foncé :** #1a365d
- **Bleu clair :** #3182ce
- **Orange :** #ed8936
- **Blanc :** #ffffff

## 📦 Base de données

Tables principales :
- `utilisateurs` - Gestion des utilisateurs
- `produits` - Catalogue produits
- `categories` - Catégories de produits
- `commandes` - Commandes clients
- `details_commandes` - Articles commandés
- `notifications` - Notifications système
- `notification_utilisateur` - Notifications par utilisateur
- `services` - Services proposés
- `messages` - Messages de contact

## 🔒 Sécurité

- ✅ Requêtes préparées (PDO)
- ✅ Hachage des mots de passes
- ✅ Sessions sécurisées
- ✅ Protection XSS et SQL Injection
- ✅ Vérification des rôles

## 📞 Support

Pour toute question ou problème :
- Email : contact@kabore-multitech.com
- Téléphone : +226 XX XX XX XX

## 📝 License

Copyright © 2024 KABORE MultiTech Services. Tous droits réservés.

---

Développé avec ❤️ par KABORE MultiTech Services
