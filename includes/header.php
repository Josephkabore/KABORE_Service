<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title . ' - ' : ''; ?>KABORE Multitech Services</title>
    <meta name="description" content="KABORE MultiTech Services - Votre partenaire en technologie et innovation. Vente de smartphones, création de sites web, design et développement de logiciels.">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="<?php echo SITE_URL; ?>/css/style.css">
    <script>
        // Variable globale JavaScript pour SITE_URL
        const SITE_URL = '<?php echo SITE_URL; ?>';
        const AJAX_URL = SITE_URL + '/config/ajax.php';
    </script>
    <style>
        .user-dropdown {
            position: relative;
        }
        .user-dropdown-menu {
            position: absolute;
            top: 100%;
            right: 0;
            background: var(--white);
            border-radius: var(--radius);
            box-shadow: var(--shadow-lg);
            min-width: 200px;
            display: none;
            z-index: 100;
        }
        .user-dropdown-menu.active {
            display: block;
        }
        .user-dropdown-menu a {
            display: block;
            padding: 12px 20px;
            color: var(--text-dark);
            transition: var(--transition);
        }
        .user-dropdown-menu a:hover {
            background: var(--light-gray);
            color: var(--primary);
        }
        .user-dropdown-menu a:first-child {
            border-radius: var(--radius) var(--radius) 0 0;
        }
        .user-dropdown-menu a:last-child {
            border-radius: 0 0 var(--radius) var(--radius);
        }
    </style>
</head>
<body>
   <header class="header">
        <div class="header-top">
            <div class="container">
                <div>
                    <i class="fas fa-phone"></i> +226 74 11 40 04
                    <i class="fas fa-envelope" style="margin-left: 20px;"></i> josephkabore886@gmail.com
                </div>
                <div>
                    <a href="<?php echo SITE_URL; ?>/pages/contact.php"><i class="fas fa-headset"></i> Support</a>
                </div>
            </div>
        </div>
        <div class="header-main"> 
            <div class="container">
                <a href="<?php echo SITE_URL; ?>" class="logo">
                    <img src="<?php echo SITE_URL; ?>/assets/images/logo.jpeg" alt="KABORE Multitech Services" style="height: 70px; width: 70px;">
                </a>
                
                <form class="search-box" action="<?php echo SITE_URL; ?>/pages/boutique.php" method="GET">
                    <input type="text" name="search" placeholder="Rechercher un produit...">
                    <button type="submit"><i class="fas fa-search"></i></button>
                </form>
                
                <div class="header-actions">
                    <?php if (isLoggedIn()): ?>
                        <div class="user-dropdown">
                            <a href="#" onclick="event.preventDefault(); document.querySelector('.user-dropdown-menu').classList.toggle('active');">
                                <i class="fas fa-user-circle"></i>
                                <span><?php echo htmlspecialchars($_SESSION['user_nom']); ?></span>
                                <i class="fas fa-chevron-down" style="font-size: 12px;"></i>
                            </a>
                            <div class="user-dropdown-menu">
                                <?php if (isAdmin() || isGestionnaire()): ?>
                                    <a href="<?php echo SITE_URL; ?>/admin/dashboard.php"><i class="fas fa-tachometer-alt"></i> Tableau de bord</a>
                                <?php endif; ?>
                                <a href="<?php echo SITE_URL; ?>/utilisateur/profil.php"><i class="fas fa-user"></i> Mon profil</a>
                                <a href="<?php echo SITE_URL; ?>/utilisateur/commandes.php"><i class="fas fa-shopping-bag"></i> Mes commandes</a>
                                <a href="<?php echo SITE_URL; ?>/pages/deconnexion.php"><i class="fas fa-sign-out-alt"></i> Déconnexion</a>
                            </div>
                        </div>
                    <?php else: ?>
                        <a href="<?php echo SITE_URL; ?>/pages/connexion.php">
                            <i class="fas fa-user"></i>
                            <span>Connexion</span>
                        </a>
                    <?php endif; ?>
                    
                    <a href="<?php echo SITE_URL; ?>/pages/panier.php" class="cart-icon">
                        <i class="fas fa-shopping-cart"></i>
                        <?php $cart_count = getCartCount(); ?>
                        <?php if ($cart_count > 0): ?>
                            <span class="cart-badge"><?php echo $cart_count; ?></span>
                        <?php endif; ?>
                    </a>
                </div>
            </div>
        </div>
        <nav class="nav">
            <div class="container">
                <button class="mobile-menu-btn"><i class="fas fa-bars"></i></button>
                <ul>
                    <li><a href="<?php echo SITE_URL; ?>" <?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'class="active"' : ''; ?>>Accueil</a></li>
                    <li><a href="<?php echo SITE_URL; ?>/pages/services.php" <?php echo basename($_SERVER['PHP_SELF']) == 'services.php' ? 'class="active"' : ''; ?>>Services</a></li>
                    <li><a href="<?php echo SITE_URL; ?>/pages/boutique.php" <?php echo basename($_SERVER['PHP_SELF']) == 'boutique.php' ? 'class="active"' : ''; ?>>Boutique</a></li>
                    <li><a href="<?php echo SITE_URL; ?>/pages/apropos.php" <?php echo basename($_SERVER['PHP_SELF']) == 'apropos.php' ? 'class="active"' : ''; ?>>À propos</a></li>
                    <li><a href="<?php echo SITE_URL; ?>/pages/contact.php" <?php echo basename($_SERVER['PHP_SELF']) == 'contact.php' ? 'class="active"' : ''; ?>>Contact</a></li>
                </ul>
            </div>
        </nav>
    </header>
    
    <main>
