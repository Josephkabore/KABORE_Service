-- =====================================================
-- KABORE MultiTech Services - Base de données
-- =====================================================

-- Création de la base de données
CREATE DATABASE IF NOT EXISTS kabore_multitech_db 
CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE kabore_multitech_db;

-- =====================================================
-- TABLE UTILISATEURS
-- =====================================================
CREATE TABLE IF NOT EXISTS utilisateurs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    telephone VARCHAR(20),
    mot_de_passe VARCHAR(255) NOT NULL,
    role ENUM('admin', 'gestionnaire', 'client') DEFAULT 'client',
    statut ENUM('actif', 'bloque') DEFAULT 'actif',
    date_creation DATETIME DEFAULT CURRENT_TIMESTAMP,
    avatar VARCHAR(255) DEFAULT NULL,
    INDEX idx_email (email),
    INDEX idx_role (role)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =====================================================
-- TABLE CATÉGORIES
-- =====================================================
CREATE TABLE IF NOT EXISTS categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    description TEXT,
    image VARCHAR(255) DEFAULT NULL,
    date_creation DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =====================================================
-- TABLE PRODUITS
-- =====================================================
CREATE TABLE IF NOT EXISTS produits (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(200) NOT NULL,
    description TEXT,
    prix DECIMAL(10,2) NOT NULL,
    image VARCHAR(255) DEFAULT 'default-product.jpg',
    categorie_id INT DEFAULT NULL,
    stock INT DEFAULT 0,
    id_vendeur INT DEFAULT NULL,
    date_ajout DATETIME DEFAULT CURRENT_TIMESTAMP,
    statut ENUM('actif', 'inactif') DEFAULT 'actif',
    FOREIGN KEY (categorie_id) REFERENCES categories(id) ON DELETE SET NULL,
    FOREIGN KEY (id_vendeur) REFERENCES utilisateurs(id) ON DELETE SET NULL,
    INDEX idx_categorie (categorie_id),
    INDEX idx_vendeur (id_vendeur)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =====================================================
-- TABLE COMMANDES
-- =====================================================
CREATE TABLE IF NOT EXISTS commandes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_client INT NOT NULL,
    date_commande DATETIME DEFAULT CURRENT_TIMESTAMP,
    total DECIMAL(10,2) NOT NULL,
    statut ENUM('en_attente', 'validee', 'livree', 'annulee') DEFAULT 'en_attente',
    adresse_livraison TEXT,
    telephone VARCHAR(20),
    notes TEXT,
    FOREIGN KEY (id_client) REFERENCES utilisateurs(id) ON DELETE CASCADE,
    INDEX idx_client (id_client),
    INDEX idx_statut (statut)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =====================================================
-- TABLE DÉTAILS COMMANDES
-- =====================================================
CREATE TABLE IF NOT EXISTS details_commandes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_commande INT NOT NULL,
    id_produit INT NOT NULL,
    quantite INT NOT NULL,
    prix DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (id_commande) REFERENCES commandes(id) ON DELETE CASCADE,
    FOREIGN KEY (id_produit) REFERENCES produits(id) ON DELETE CASCADE,
    INDEX idx_commande (id_commande),
    INDEX idx_produit (id_produit)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =====================================================
-- TABLE NOTIFICATIONS
-- =====================================================
CREATE TABLE IF NOT EXISTS notifications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titre VARCHAR(200) NOT NULL,
    message TEXT NOT NULL,
    type ENUM('commande', 'produit', 'promotion', 'statut', 'systeme') DEFAULT 'systeme',
    date_creation DATETIME DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_type (type)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =====================================================
-- TABLE NOTIFICATION UTILISATEUR
-- =====================================================
CREATE TABLE IF NOT EXISTS notification_utilisateur (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_notification INT NOT NULL,
    id_utilisateur INT NOT NULL,
    lu TINYINT(1) DEFAULT 0,
    date_lecture DATETIME DEFAULT NULL,
    FOREIGN KEY (id_notification) REFERENCES notifications(id) ON DELETE CASCADE,
    FOREIGN KEY (id_utilisateur) REFERENCES utilisateurs(id) ON DELETE CASCADE,
    UNIQUE KEY unique_notification_user (id_notification, id_utilisateur),
    INDEX idx_utilisateur (id_utilisateur),
    INDEX idx_lu (lu)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =====================================================
-- TABLE SERVICES
-- =====================================================
CREATE TABLE IF NOT EXISTS services (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(200) NOT NULL,
    description TEXT,
    icon VARCHAR(50),
    prix DECIMAL(10,2) DEFAULT 0,
    actif TINYINT(1) DEFAULT 1,
    date_creation DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =====================================================
-- TABLE MESSAGES
-- =====================================================
CREATE TABLE IF NOT EXISTS messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL,
    telephone VARCHAR(20),
    sujet VARCHAR(200),
    message TEXT NOT NULL,
    lu TINYINT(1) DEFAULT 0,
    date_envoi DATETIME DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_lu (lu)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =====================================================
-- DONNÉES INITIALES
-- =====================================================

INSERT INTO categories (nom, description) VALUES
('Smartphones', 'Telephones portables et accessoires'),
('Ordinateurs', 'PC portables et fixes'),
('Accessoires', 'Tous types daccessoires'),
('Services Web', 'Creation de sites et applications'),
('Design', 'Graphisme et publicite'),
('Logiciels', 'Developpement sur mesure');

INSERT INTO services (nom, description, icon, prix) VALUES
('Vente de Smartphones', 'Les dernieres generations de smartphones aux meilleurs prix', 'fa-mobile-alt', 0),
('Creation de Sites Web', 'Sites web professionnels, responsive et optimises SEO', 'fa-globe', 50000),
('Design et Publicite', 'Logos, affiches, cartes de visite et identites visuelles', 'fa-paint-brush', 25000),
('Developpement de Logiciels', 'Applications desktop et mobile sur mesure', 'fa-code', 150000),
('Reparation et Maintenance', 'Reparation de smartphones et ordinateurs', 'fa-tools', 10000),
('Formation et Conseil', 'Formation informatique et conseil en strategie digitale', 'fa-graduation-cap', 75000);

-- Mot de passe admin123 à initialiser via /reset_admin.php après l'import de la BD
INSERT INTO utilisateurs (nom, email, telephone, mot_de_passe, role, statut) VALUES
('Administrateur', 'admin@kabore-multitech.com', '+226 70 00 00 01', '', 'admin', 'actif');

INSERT INTO produits (nom, description, prix, image, categorie_id, stock, id_vendeur) VALUES
('iPhone 15 Pro', 'Smartphone Apple avec ecran Super Retina XDR, appareil photo pro et puce A17 Pro', 850000, 'iphone15pro.jpg', 1, 10, 1),
('Samsung Galaxy S24', 'Samsung Galaxy S24 avec ecran Dynamic AMOLED 2X et Galaxy AI', 680000, 'samsung-s24.jpg', 1, 15, 1),
('MacBook Air M3', 'Ordinateur portable Apple avec puce M3, autonomgie exceptionnelle', 950000, 'macbook-air.jpg', 2, 5, 1),
('Dell XPS 15', 'PC portable Dell XPS 15 avec ecran 4K et process Intel Core i7', 750000, 'dell-xps.jpg', 2, 8, 1),
('AirPods Pro 2', 'AirPods Pro 2 avec reduction de bruit active et audio spatial', 185000, 'airpods-pro.jpg', 3, 25, 1),
('Chargeur Rapide 65W', 'Chargeur universel rapide avec cable USB-C', 25000, 'chargeur.jpg', 3, 50, 1),
('Coque Premium iPhone', 'Coque de protection premium transparente', 15000, 'coque.jpg', 3, 100, 1),
('Clavier Mecanique RGB', 'Clavier gaming mecanique avec retroeclairage RGB', 45000, 'clavier.jpg', 3, 20, 1),
('Souris Sans Fil', 'Souris ergonomique sans fil precision', 18000, 'souris.jpg', 3, 35, 1),
('Montre Connectee', 'Montre intelligente avec GPS et monitorage sante', 120000, 'montre.jpg', 3, 12, 1);

INSERT INTO notifications (titre, message, type) VALUES
('Bienvenue sur KABORE MultiTech Services', 'Bienvenue sur votre plateforme e-commerce. Commencez a explorer nos produits et services!', 'systeme'),
('Nouveaux produits disponibles', 'De nouveaux produits sont disponibles dans notre boutique.', 'produit');

INSERT INTO notification_utilisateur (id_notification, id_utilisateur, lu) 
SELECT n.id, u.id, 0 FROM notifications n, utilisateurs u WHERE u.role = 'admin';
